<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransaksiLaundry extends Model
{
    use HasFactory;

    protected $table = 'transaksi_laundries';

    protected $fillable = [
        'nomor_nota',
        'pelanggan_id',
        'kasir_id',
        'jenis_penerimaan',
        'tanggal_terima',
        'tanggal_selesai_estimasi',
        'status_proses',
        'total_harga',
        'biaya_antar',
        'voucher_id',
        'diskon_voucher',
        'total_setelah_diskon',
        'total_kompensasi',
        'total_dibayar',
        'sisa_bayar',
        'status_pembayaran',
        'tanggal_diambil',
        'tanggal_jatuh_tempo',
        'alasan_batal',
        'biaya_proses_batal',
        'uang_kembali_batal',
        'catatan',
    ];

    protected $casts = [
        'tanggal_terima' => 'datetime',
        'tanggal_selesai_estimasi' => 'datetime',
        'tanggal_diambil' => 'datetime',
        'tanggal_jatuh_tempo' => 'date',
        'total_harga' => 'decimal:2',
        'biaya_antar' => 'decimal:2',
        'diskon_voucher' => 'decimal:2',
        'total_setelah_diskon' => 'decimal:2',
        'total_kompensasi' => 'decimal:2',
        'total_dibayar' => 'decimal:2',
        'sisa_bayar' => 'decimal:2',
        'biaya_proses_batal' => 'decimal:2',
        'uang_kembali_batal' => 'decimal:2',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }

    public function kasir()
    {
        return $this->belongsTo(User::class, 'kasir_id');
    }

    public function voucher()
    {
        return $this->belongsTo(Voucher::class);
    }

    public function detailPakaian()
    {
        return $this->hasMany(DetailPakaian::class, 'transaksi_id');
    }

    public function riwayatStatus()
    {
        return $this->hasMany(RiwayatStatus::class, 'transaksi_id')->orderBy('waktu', 'desc');
    }

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class, 'transaksi_id')->orderBy('waktu_bayar', 'asc');
    }

    public function laporanKerusakan()
    {
        return $this->hasMany(LaporanKerusakan::class, 'transaksi_id');
    }

    public function detailPengantaran()
    {
        return $this->hasMany(DetailPengantaran::class, 'transaksi_id');
    }

    /**
     * Recalculate totals, discount, compensation, and remaining balance.
     * Sesuai Analisis Desain Q2, UC-02, UC-03, UC-04, UC-05, UC-08
     */
    public function recalculateTotals(): void
    {
        // Total dari detail pakaian
        $this->total_harga = $this->detailPakaian()->sum('subtotal');

        // Diskon voucher
        $discount = 0;
        if ($this->voucher_id && $this->voucher) {
            $discount = min($this->voucher->nilai, $this->total_harga);
        }
        $this->diskon_voucher = $discount;
        $this->total_setelah_diskon = max(0, $this->total_harga - $discount) + floatval($this->biaya_antar);

        // Total kompensasi kerusakan/kehilangan
        $this->total_kompensasi = $this->laporanKerusakan()->sum('nilai_kompensasi');

        // Total yang sudah dibayarkan (Uang Muka + Pelunasan)
        $paid = $this->pembayaran()->whereIn('jenis_pembayaran', ['Uang Muka', 'Pelunasan'])->sum('jumlah');
        $refunded = $this->pembayaran()->where('jenis_pembayaran', 'Pengembalian')->sum('jumlah');
        $netPaid = $paid - $refunded;
        $this->total_dibayar = $netPaid;

        // Tagihan netto setelah kompensasi
        $tagihanNetto = max(0, $this->total_setelah_diskon - $this->total_kompensasi);

        // Sisa bayar
        $sisa = $tagihanNetto - $netPaid;
        $this->sisa_bayar = max(0, $sisa);

        // Status Pembayaran
        if ($this->status_proses === 'Dibatalkan') {
            // tetap Dibatalkan
        } elseif ($netPaid >= $tagihanNetto && $tagihanNetto > 0) {
            $this->status_pembayaran = 'Lunas';
        } elseif ($netPaid > 0) {
            $this->status_pembayaran = 'Uang Muka';
        } elseif ($this->tanggal_diambil && $this->sisa_bayar > 0) {
            $this->status_pembayaran = 'Belum Lunas';
        } else {
            $this->status_pembayaran = 'Belum Bayar';
        }

        $this->save();
    }

    /**
     * Dapatkan tahap proses berikutnya yang berlaku untuk transaksi ini
     * Memperhitungkan layanan-layanan di dalamnya (misal Sepatu tidak ada Disetrika)
     * Sesuai Analisis Desain Q3 & UC-07
     */
    public function getNextStatus(): ?string
    {
        $current = $this->status_proses;
        if ($current === 'Selesai' || $current === 'Dibatalkan') {
            return null;
        }

        // Kumpulkan semua tahap yang valid dari layanan pakaian di transaksi ini
        $layananIds = $this->detailPakaian()->pluck('layanan_id')->unique();
        $tahapList = TahapProses::whereIn('layanan_id', $layananIds)
            ->orderBy('urutan')
            ->pluck('nama_tahap')
            ->unique()
            ->values()
            ->toArray();

        if (empty($tahapList)) {
            $standardFlow = ['Diterima', 'Dicuci', 'Dikeringkan', 'Disetrika', 'Selesai'];
            $idx = array_search($current, $standardFlow);
            return ($idx !== false && isset($standardFlow[$idx + 1])) ? $standardFlow[$idx + 1] : null;
        }

        $idx = array_search($current, $tahapList);
        if ($idx !== false && isset($tahapList[$idx + 1])) {
            return $tahapList[$idx + 1];
        }

        // Jika current belum masuk list atau di ujung list sebelum Selesai
        if ($current !== 'Selesai') {
            return 'Selesai';
        }

        return null;
    }
}
