<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\TransaksiLaundry;
use App\Models\DetailPakaian;
use App\Models\KebijakanKompensasi;
use App\Models\LaporanKerusakan;
use App\Models\RiwayatStatus;

class KompensasiController extends Controller
{
    /**
     * Tampilkan daftar laporan kompensasi kerusakan/kehilangan
     */
    public function index(Request $request)
    {
        $laporans = LaporanKerusakan::with(['transaksi.pelanggan', 'detailPakaian', 'pelapor'])
            ->latest('tanggal_laporan')
            ->paginate(15);

        $transaksiAktif = TransaksiLaundry::with(['pelanggan', 'detailPakaian.layanan'])
            ->whereNotIn('status_proses', ['Dibatalkan'])
            ->latest()
            ->get();

        $kebijakans = KebijakanKompensasi::all();
        $selectedTransaksiId = $request->query('transaksi_id');

        return view('kompensasi.index', compact('laporans', 'transaksiAktif', 'kebijakans', 'selectedTransaksiId'));
    }

    /**
     * UC-08: Form buat laporan kerusakan/kehilangan
     */
    public function create(Request $request)
    {
        return redirect()->route('kompensasi.index', array_filter([
            'open_modal' => 1,
            'transaksi_id' => $request->query('transaksi_id'),
        ]));
    }

    /**
     * UC-08: Simpan laporan kerusakan/kehilangan
     */
    public function store(Request $request)
    {
        $request->validate([
            'transaksi_id' => 'required|exists:transaksi_laundries,id',
            'detail_pakaian_id' => 'required|exists:detail_pakaians,id',
            'jenis_kasus' => 'required|in:Rusak,Hilang,Tertukar',
            'jumlah_barang' => 'required|integer|min:1',
            'deskripsi' => 'required|string|max:1000',
            'kompensasi_manual' => 'nullable|numeric|min:0',
        ]);

        $transaksi = TransaksiLaundry::findOrFail($request->transaksi_id);
        $detail = DetailPakaian::where('transaksi_id', $transaksi->id)
            ->where('id', $request->detail_pakaian_id)
            ->firstOrFail();

        $jumlahBarang = intval($request->jumlah_barang);

        // Cari kebijakan kompensasi (cek jenis pakaian spesifik dulu, lalu fallback ke 'Semua')
        $kebijakan = KebijakanKompensasi::where('jenis_kasus', $request->jenis_kasus)
            ->where(function ($q) use ($detail) {
                $q->where('jenis_pakaian', $detail->jenis_pakaian)
                  ->orWhere('jenis_pakaian', 'Semua');
            })
            ->orderByRaw("CASE WHEN jenis_pakaian = '{$detail->jenis_pakaian}' THEN 0 ELSE 1 END")
            ->first();

        $nilaiKompensasi = 0;
        $statusPersetujuan = 'Disetujui';

        if ($request->filled('kompensasi_manual') && floatval($request->kompensasi_manual) > 0) {
            // Nominal manual ditentukan berdasarkan jumlah barang dan jenis kasus
            $nilaiKompensasi = floatval($request->kompensasi_manual);
            $statusPersetujuan = 'Perlu Persetujuan';
        } elseif ($kebijakan) {
            // Nilai per item = subtotal item * faktor_pengali (dibatasi batas_maksimal), dikali jumlah_barang
            $kalkulasi = floatval($detail->subtotal) * floatval($kebijakan->faktor_pengali);
            $perBarang = min($kalkulasi, floatval($kebijakan->batas_maksimal));
            $nilaiKompensasi = $perBarang * $jumlahBarang;
        } else {
            // Kebijakan tidak ditemukan (misal Tertukar) -> nilai manual
            $nilaiKompensasi = floatval($request->input('kompensasi_manual', 0));
            $statusPersetujuan = 'Perlu Persetujuan';
        }

        // Simpan laporan
        $laporan = LaporanKerusakan::create([
            'transaksi_id' => $transaksi->id,
            'detail_pakaian_id' => $detail->id,
            'user_id' => Auth::id() ?? 1,
            'jenis_kasus' => $request->jenis_kasus,
            'jumlah_barang' => $jumlahBarang,
            'deskripsi' => $request->deskripsi,
            'nilai_kompensasi' => $nilaiKompensasi,
            'status_persetujuan' => $statusPersetujuan,
            'tanggal_laporan' => now(),
        ]);

        // Update kondisi item di detail pakaian
        $detail->update([
            'kondisi' => $request->jenis_kasus,
        ]);

        // Kurangi tagihan dan sisa bayar transaksi
        $transaksi->recalculateTotals();

        // Catat di riwayat
        RiwayatStatus::create([
            'transaksi_id' => $transaksi->id,
            'status' => $transaksi->status_proses,
            'user_id' => Auth::id() ?? 1,
            'waktu' => now(),
            'keterangan' => "Laporan {$request->jenis_kasus} ({$jumlahBarang} barang) pada '{$detail->nama_pakaian}'. Kompensasi: Rp " . number_format($nilaiKompensasi, 0, ',', '.') . " ({$statusPersetujuan}). Tagihan disesuaikan.",
        ]);

        return redirect()->route('kompensasi.show', $laporan->id)
            ->with('success', "Laporan kerusakan/kehilangan berhasil dibuat. Kompensasi sebesar Rp " . number_format($nilaiKompensasi, 0, ',', '.') . " telah dipotongkan dari tagihan pelanggan.");
    }

    /**
     * Tampilkan detail laporan
     */
    public function show($id)
    {
        $laporan = LaporanKerusakan::with(['transaksi.pelanggan', 'detailPakaian.layanan', 'pelapor'])
            ->findOrFail($id);

        return view('kompensasi.show', compact('laporan'));
    }

    /**
     * Cetak Laporan Kompensasi Kerusakan / Kehilangan
     */
    public function printLaporan($id)
    {
        $laporan = LaporanKerusakan::with(['transaksi.pelanggan', 'detailPakaian.layanan', 'pelapor'])
            ->findOrFail($id);

        return view('kompensasi.print', compact('laporan'));
    }
}
