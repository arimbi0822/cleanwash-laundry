<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\TransaksiLaundry;
use App\Models\DetailPakaian;
use App\Models\Pelanggan;
use App\Models\Layanan;
use App\Models\TingkatKecepatan;
use App\Models\TarifLayanan;
use App\Models\Voucher;
use App\Models\Pembayaran;
use App\Models\RiwayatStatus;

class TransaksiController extends Controller
{
    /**
     * Tampilkan daftar transaksi dengan filter
     */
    public function index(Request $request)
    {
        $query = TransaksiLaundry::with(['pelanggan', 'kasir', 'detailPakaian.layanan']);

        if ($request->filled('status')) {
            $query->where('status_proses', $request->status);
        }

        if ($request->filled('pembayaran')) {
            $query->where('status_pembayaran', $request->pembayaran);
        }

        if ($request->filled('jenis')) {
            $query->where('jenis_penerimaan', $request->jenis);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('nomor_nota', 'like', "%{$s}%")
                  ->orWhereHas('pelanggan', function ($pq) use ($s) {
                      $pq->where('nama', 'like', "%{$s}%")
                         ->orWhere('no_hp', 'like', "%{$s}%");
                  });
            });
        }

        $transaksis = $query->latest()->paginate(10)->withQueryString();

        return view('transaksi.index', compact('transaksis'));
    }

    /**
     * UC-01: Form Transaksi Baru
     */
    public function create()
    {
        // Generate nomor nota otomatis: CW-YYYYMMDD-XXX
        $todayPrefix = 'CW-' . date('Ymd') . '-';
        $lastOrder = TransaksiLaundry::where('nomor_nota', 'like', "{$todayPrefix}%")
            ->orderBy('id', 'desc')
            ->first();

        $nextSeq = 1;
        if ($lastOrder) {
            $parts = explode('-', $lastOrder->nomor_nota);
            $nextSeq = intval(end($parts)) + 1;
        }
        $autoNomorNota = $todayPrefix . str_pad($nextSeq, 3, '0', STR_PAD_LEFT);

        $pelanggans = Pelanggan::orderBy('nama')->get();
        $layanans = Layanan::with(['tarifLayanan.tingkatKecepatan'])->get();
        $kecepatans = TingkatKecepatan::all();
        $vouchers = Voucher::where('status_penggunaan', 'Tersedia')
            ->whereDate('masa_berlaku', '>=', now()->toDateString())
            ->get();

        // Semua tarif layanan untuk kalkulasi instan di UI
        $tarifs = TarifLayanan::with(['layanan', 'tingkatKecepatan'])->get();

        return view('transaksi.create', compact('autoNomorNota', 'pelanggans', 'layanans', 'kecepatans', 'vouchers', 'tarifs'));
    }

    /**
     * UC-01, UC-02, UC-03, UC-04: Simpan Transaksi Baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'nomor_nota' => 'required|unique:transaksi_laundries,nomor_nota',
            'pelanggan_id' => 'required',
            'jenis_penerimaan' => 'required|in:langsung,antar-jemput',
            'tanggal_terima' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.layanan_id' => 'required|exists:layanans,id',
            'items.*.tingkat_kecepatan_id' => 'required|exists:tingkat_kecepatans,id',
            'items.*.jenis_pakaian' => 'required|string',
            'items.*.nama_pakaian' => 'required|string',
            'items.*.kuantitas_berat' => 'required|numeric|gt:0', // Skenario alternatif berat/jumlah > 0
            'nomor_voucher' => 'nullable|string',
            'uang_muka' => 'nullable|numeric|min:0',
            'metode_pembayaran' => 'nullable|string',
            'catatan' => 'nullable|string',
        ], [
            'items.*.kuantitas_berat.gt' => 'Berat atau jumlah pakaian harus lebih dari 0.',
        ]);

        return DB::transaction(function () use ($request) {
            // Tangani jika ada pelanggan baru langsung ditambahkan
            $pelangganId = $request->pelanggan_id;
            if ($request->pelanggan_id === 'new') {
                $request->validate([
                    'new_pelanggan_nama' => 'required|string|max:255',
                    'new_pelanggan_hp' => 'required|string|max:20',
                    'new_pelanggan_alamat' => 'nullable|string',
                ]);
                $lastP = Pelanggan::latest('id')->first();
                $custCode = 'CUST-' . str_pad(($lastP ? $lastP->id + 1 : 1), 3, '0', STR_PAD_LEFT);
                $newPelanggan = Pelanggan::create([
                    'kode_pelanggan' => $custCode,
                    'nama' => $request->new_pelanggan_nama,
                    'no_hp' => $request->new_pelanggan_hp,
                    'alamat' => $request->new_pelanggan_alamat,
                    'fasilitas_bayar_setelah_ambil' => $request->boolean('new_fasilitas_bayar'),
                ]);
                $pelangganId = $newPelanggan->id;
            }

            // Validasi alamat jika jenis penerimaan antar-jemput (UC-11 & khusus wilayah Kediri)
            $pelanggan = Pelanggan::findOrFail($pelangganId);
            $biayaAntar = 0;
            if ($request->jenis_penerimaan === 'antar-jemput') {
                if (empty(trim($pelanggan->alamat))) {
                    return back()->withInput()->with('error', 'Alamat pelanggan belum diisi. Pengantaran kurir (khusus wilayah Kediri) memerlukan alamat lengkap pelanggan.');
                }
                if (!preg_match('/kediri/i', $pelanggan->alamat)) {
                    return back()->withInput()->with('error', 'Layanan pengantaran kurir saat ini hanya melayani khusus Wilayah Kediri. Pastikan alamat pelanggan mencantumkan wilayah Kediri.');
                }
                $biayaAntar = 5000; // Tarif ongkir flat khusus wilayah Kediri
            }

            // Hitung estimasi waktu selesai dari kecepatan tercepat di item
            $maxHours = 48;
            $itemsData = [];
            $totalHarga = 0;

            foreach ($request->items as $item) {
                // UC-02: Ambil tarif layanan yang berlaku
                $tarif = TarifLayanan::where('layanan_id', $item['layanan_id'])
                    ->where('tingkat_kecepatan_id', $item['tingkat_kecepatan_id'])
                    ->first();

                if (!$tarif) {
                    return back()->withInput()->with('error', "Tarif untuk layanan ID {$item['layanan_id']} dan kecepatan ID {$item['tingkat_kecepatan_id']} belum tersedia.");
                }

                $kecepatan = TingkatKecepatan::find($item['tingkat_kecepatan_id']);
                if ($kecepatan && $kecepatan->durasi_jam < $maxHours) {
                    $maxHours = $kecepatan->durasi_jam;
                }

                $subtotal = round(floatval($item['kuantitas_berat']) * floatval($tarif->tarif_per_satuan), 2);
                $totalHarga += $subtotal;

                $itemsData[] = [
                    'layanan_id' => $item['layanan_id'],
                    'tingkat_kecepatan_id' => $item['tingkat_kecepatan_id'],
                    'jenis_pakaian' => $item['jenis_pakaian'],
                    'nama_pakaian' => $item['nama_pakaian'],
                    'kuantitas_berat' => $item['kuantitas_berat'],
                    'kuantitas_awal' => $item['kuantitas_berat'], // Simpan kuantitas awal (Q2 & UC-05)
                    'harga_satuan' => $tarif->tarif_per_satuan, // Snapshot harga satuan (Q2 & UC-02)
                    'subtotal' => $subtotal,
                    'catatan_khusus' => $item['catatan_khusus'] ?? null,
                    'kondisi' => 'Normal',
                ];
            }

            // UC-03: Validasi & Potong Voucher
            $voucherId = null;
            $diskonVoucher = 0;
            if ($request->filled('nomor_voucher')) {
                $voucher = Voucher::where('nomor_voucher', trim($request->nomor_voucher))->first();

                if (!$voucher) {
                    return back()->withInput()->with('error', 'Nomor voucher tidak ditemukan.');
                }

                if ($voucher->status_penggunaan === 'Terpakai') {
                    return back()->withInput()->with('error', 'Voucher sudah digunakan dan tidak dapat dipakai kembali.');
                }

                if ($voucher->isExpired() || $voucher->status_penggunaan === 'Kedaluwarsa') {
                    $voucher->update(['status_penggunaan' => 'Kedaluwarsa']);
                    return back()->withInput()->with('error', 'Voucher sudah kedaluwarsa.');
                }

                $voucherId = $voucher->id;
                $diskonVoucher = min($voucher->nilai, $totalHarga);
            }

            $totalSetelahDiskon = max(0, $totalHarga - $diskonVoucher) + $biayaAntar;

            // UC-04: Validasi Uang Muka
            $uangMuka = floatval($request->input('uang_muka', 0));
            if ($uangMuka > $totalSetelahDiskon) {
                return back()->withInput()->with('error', 'Uang muka tidak boleh melebihi total tagihan (Maksimal Rp ' . number_format($totalSetelahDiskon, 0, ',', '.') . ').');
            }

            $sisaBayar = max(0, $totalSetelahDiskon - $uangMuka);
            $statusBayar = 'Belum Bayar';
            if ($uangMuka >= $totalSetelahDiskon && $totalSetelahDiskon > 0) {
                $statusBayar = 'Lunas';
            } elseif ($uangMuka > 0) {
                $statusBayar = 'Uang Muka';
            }

            $tglTerima = \Carbon\Carbon::parse($request->tanggal_terima);
            $tglEstimasi = (clone $tglTerima)->addHours($maxHours);

            // Simpan Transaksi Laundry
            $transaksi = TransaksiLaundry::create([
                'nomor_nota' => $request->nomor_nota,
                'pelanggan_id' => $pelangganId,
                'kasir_id' => Auth::id() ?? 1,
                'jenis_penerimaan' => $request->jenis_penerimaan,
                'tanggal_terima' => $tglTerima,
                'tanggal_selesai_estimasi' => $tglEstimasi,
                'status_proses' => 'Diterima',
                'total_harga' => $totalHarga,
                'biaya_antar' => $biayaAntar,
                'voucher_id' => $voucherId,
                'diskon_voucher' => $diskonVoucher,
                'total_setelah_diskon' => $totalSetelahDiskon,
                'total_kompensasi' => 0,
                'total_dibayar' => $uangMuka,
                'sisa_bayar' => $sisaBayar,
                'status_pembayaran' => $statusBayar,
                'catatan' => $request->catatan,
            ]);

            // Simpan Detail Pakaian
            foreach ($itemsData as $row) {
                $row['transaksi_id'] = $transaksi->id;
                DetailPakaian::create($row);
            }

            // Tandai Voucher Terpakai
            if ($voucherId) {
                Voucher::where('id', $voucherId)->update([
                    'status_penggunaan' => 'Terpakai',
                    'transaksi_id' => $transaksi->id,
                    'tanggal_dipakai' => now(),
                ]);
            }

            // Catat Riwayat Status Awal: Diterima
            RiwayatStatus::create([
                'transaksi_id' => $transaksi->id,
                'status' => 'Diterima',
                'user_id' => Auth::id() ?? 1,
                'waktu' => now(),
                'keterangan' => 'Pakaian diterima di kasir dengan total ' . count($itemsData) . ' item',
            ]);

            // Simpan Pembayaran Uang Muka jika ada
            if ($uangMuka > 0) {
                Pembayaran::create([
                    'transaksi_id' => $transaksi->id,
                    'user_id' => Auth::id() ?? 1,
                    'jenis_pembayaran' => 'Uang Muka',
                    'jumlah' => $uangMuka,
                    'metode_pembayaran' => $request->input('metode_pembayaran', 'Tunai'),
                    'waktu_bayar' => now(),
                    'catatan' => 'Uang muka saat pendaftaran transaksi',
                ]);
            }

            return redirect()->route('transaksi.show', $transaksi->id)
                ->with('success', "Transaksi {$transaksi->nomor_nota} berhasil disimpan!");
        });
    }

    /**
     * Tampilkan detail transaksi lengkap
     */
    public function show($id)
    {
        $transaksi = TransaksiLaundry::with([
            'pelanggan',
            'kasir',
            'voucher',
            'detailPakaian.layanan',
            'detailPakaian.tingkatKecepatan',
            'detailPakaian.laporanKerusakan',
            'riwayatStatus.user',
            'pembayaran.kasir',
            'laporanKerusakan.pelapor',
            'detailPengantaran.pengantaran.kurir',
        ])->findOrFail($id);

        $layanans = Layanan::all();
        $kecepatans = TingkatKecepatan::all();

        return view('transaksi.show', compact('transaksi', 'layanans', 'kecepatans'));
    }

    /**
     * Cetak Nota Transaksi (Cetak thermal / form kasir)
     */
    public function printNota($id)
    {
        $transaksi = TransaksiLaundry::with([
            'pelanggan',
            'kasir',
            'voucher',
            'detailPakaian.layanan',
            'detailPakaian.tingkatKecepatan',
            'pembayaran',
        ])->findOrFail($id);

        return view('transaksi.print-nota', compact('transaksi'));
    }

    /**
     * UC-05: Timbang Ulang Pakaian
     */
    public function timbangUlang(Request $request, $id)
    {
        $transaksi = TransaksiLaundry::findOrFail($id);

        // Skenario alternatif: Tolak jika sudah Selesai atau Dibatalkan
        if (in_array($transaksi->status_proses, ['Selesai', 'Dibatalkan'])) {
            return back()->with('error', "Transaksi sudah {$transaksi->status_proses}, berat tidak dapat diubah.");
        }

        $request->validate([
            'detail_id' => 'required|exists:detail_pakaians,id',
            'berat_baru' => 'required|numeric|gt:0',
            'alasan' => 'required|string|max:500',
        ]);

        $detail = DetailPakaian::where('transaksi_id', $transaksi->id)
            ->where('id', $request->detail_id)
            ->firstOrFail();

        $beratLama = $detail->kuantitas_berat;
        $beratBaru = floatval($request->berat_baru);

        // Update detail
        $subtotalBaru = round($beratBaru * floatval($detail->harga_satuan), 2);
        $detail->update([
            'kuantitas_berat' => $beratBaru,
            'subtotal' => $subtotalBaru,
            'alasan_timbang_ulang' => $request->alasan . " (Berat sebelumnya: {$beratLama})",
        ]);

        // Hitung ulang tagihan transaksi
        $transaksi->recalculateTotals();

        // Cek jika uang muka melebihi tagihan baru (Skenario Alternatif UC-05)
        $kelebihanBayar = 0;
        if ($transaksi->total_dibayar > $transaksi->total_setelah_diskon) {
            $kelebihanBayar = $transaksi->total_dibayar - $transaksi->total_setelah_diskon;
        }

        // Catat di riwayat status
        RiwayatStatus::create([
            'transaksi_id' => $transaksi->id,
            'status' => $transaksi->status_proses,
            'user_id' => Auth::id() ?? 1,
            'waktu' => now(),
            'keterangan' => "Timbang ulang item '{$detail->nama_pakaian}': dari {$beratLama} menjadi {$beratBaru}. Alasan: {$request->alasan}",
        ]);

        $msg = "Berat berhasil diperbarui dari {$beratLama} menjadi {$beratBaru}. Total tagihan diperbarui menjadi Rp " . number_format($transaksi->total_setelah_diskon, 0, ',', '.');
        if ($kelebihanBayar > 0) {
            $msg .= ". PERHATIAN: Uang muka melebihi tagihan baru! Ada kelebihan bayar sebesar Rp " . number_format($kelebihanBayar, 0, ',', '.') . " yang harus dikembalikan kepada pelanggan.";
        }

        return redirect()->route('transaksi.show', $transaksi->id)->with('success', $msg);
    }

    /**
     * UC-06: Ubah Layanan
     */
    public function ubahLayanan(Request $request, $id)
    {
        $transaksi = TransaksiLaundry::findOrFail($id);

        if (in_array($transaksi->status_proses, ['Selesai', 'Dibatalkan'])) {
            return back()->with('error', "Transaksi sudah {$transaksi->status_proses}, layanan tidak dapat diubah.");
        }

        $request->validate([
            'detail_id' => 'required|exists:detail_pakaians,id',
            'layanan_id' => 'required|exists:layanans,id',
            'tingkat_kecepatan_id' => 'required|exists:tingkat_kecepatans,id',
            'alasan' => 'nullable|string',
        ]);

        $detail = DetailPakaian::where('transaksi_id', $transaksi->id)
            ->where('id', $request->detail_id)
            ->firstOrFail();

        // Cek tahap yang sudah dilalui: misal transaksi sudah di tahap 'Disetrika', tapi layanan baru cuma 'Cuci Kering'
        $layananBaru = Layanan::with('tahapProses')->findOrFail($request->layanan_id);
        $tahapTersedia = $layananBaru->tahapProses->pluck('nama_tahap')->toArray();

        if ($transaksi->status_proses !== 'Diterima' && !in_array($transaksi->status_proses, $tahapTersedia)) {
            return back()->with('error', "Proses sudah melewati tahap '{$transaksi->status_proses}' yang tidak terdapat pada layanan '{$layananBaru->nama_layanan}'. Silakan buat transaksi baru.");
        }

        // Ambil tarif layanan baru
        $tarif = TarifLayanan::where('layanan_id', $request->layanan_id)
            ->where('tingkat_kecepatan_id', $request->tingkat_kecepatan_id)
            ->first();

        if (!$tarif) {
            return back()->with('error', "Tarif untuk kombinasi layanan dan kecepatan baru belum tersedia.");
        }

        $subtotalBaru = round($detail->kuantitas_berat * $tarif->tarif_per_satuan, 2);
        $layananLamaNama = $detail->layanan->nama_layanan;

        $detail->update([
            'layanan_id' => $request->layanan_id,
            'tingkat_kecepatan_id' => $request->tingkat_kecepatan_id,
            'harga_satuan' => $tarif->tarif_per_satuan,
            'subtotal' => $subtotalBaru,
        ]);

        $transaksi->recalculateTotals();

        RiwayatStatus::create([
            'transaksi_id' => $transaksi->id,
            'status' => $transaksi->status_proses,
            'user_id' => Auth::id() ?? 1,
            'waktu' => now(),
            'keterangan' => "Ubah layanan item '{$detail->nama_pakaian}' dari {$layananLamaNama} ke {$layananBaru->nama_layanan}. Subtotal baru: Rp " . number_format($subtotalBaru, 0, ',', '.'),
        ]);

        return redirect()->route('transaksi.show', $transaksi->id)
            ->with('success', "Layanan item berhasil diubah ke {$layananBaru->nama_layanan}. Tagihan telah disesuaikan!");
    }

    /**
     * UC-10: Batalkan Transaksi
     */
    public function batalkanTransaksi(Request $request, $id)
    {
        $transaksi = TransaksiLaundry::findOrFail($id);

        if ($transaksi->status_proses === 'Dibatalkan') {
            return back()->with('error', 'Transaksi ini sudah dibatalkan sebelumnya.');
        }

        if ($transaksi->status_proses === 'Selesai' && $transaksi->tanggal_diambil) {
            return back()->with('error', 'Pakaian sudah diambil pelanggan, transaksi tidak dapat dibatalkan.');
        }

        $request->validate([
            'alasan_batal' => 'required|string|max:500',
        ]);

        $biayaProses = 0;
        $uangKembali = 0;

        // Cek apakah pencucian sudah dimulai (status Dicuci, Dikeringkan, Disetrika, atau Selesai)
        if ($transaksi->status_proses === 'Diterima') {
            // Belum dicuci: uang muka dikembalikan penuh (Skenario Utama UC-10)
            $biayaProses = 0;
            $uangKembali = $transaksi->total_dibayar;
        } else {
            // Sudah dicuci atau lebih lanjut: pelanggan menanggung biaya proses yang sudah berjalan (Skenario Alternatif UC-10)
            // Kebijakan: jika sudah Dicuci, biaya proses 50%; jika Dikeringkan/Disetrika, biaya proses 75%
            $persentase = in_array($transaksi->status_proses, ['Dikeringkan', 'Disetrika', 'Selesai']) ? 0.75 : 0.50;
            $biayaProses = round($transaksi->total_setelah_diskon * $persentase, 2);

            if ($transaksi->total_dibayar >= $biayaProses) {
                $uangKembali = $transaksi->total_dibayar - $biayaProses;
            } else {
                $uangKembali = 0;
            }
        }

        $transaksi->update([
            'status_proses' => 'Dibatalkan',
            'alasan_batal' => $request->alasan_batal,
            'biaya_proses_batal' => $biayaProses,
            'uang_kembali_batal' => $uangKembali,
        ]);

        // Jika ada pengembalian uang muka, catat transaksi pembayaran pengembalian
        if ($uangKembali > 0) {
            Pembayaran::create([
                'transaksi_id' => $transaksi->id,
                'user_id' => Auth::id() ?? 1,
                'jenis_pembayaran' => 'Pengembalian',
                'jumlah' => $uangKembali,
                'metode_pembayaran' => 'Tunai',
                'waktu_bayar' => now(),
                'catatan' => 'Pengembalian dana pembatalan transaksi (Alasan: ' . $request->alasan_batal . ')',
            ]);
        }

        // Catat riwayat pembatalan
        RiwayatStatus::create([
            'transaksi_id' => $transaksi->id,
            'status' => 'Dibatalkan',
            'user_id' => Auth::id() ?? 1,
            'waktu' => now(),
            'keterangan' => "Transaksi Dibatalkan. Alasan: {$request->alasan_batal}. Biaya proses berjalan: Rp " . number_format($biayaProses, 0, ',', '.') . ", Pengembalian dana: Rp " . number_format($uangKembali, 0, ',', '.'),
        ]);

        return back()
            ->with('info', "Transaksi {$transaksi->nomor_nota} berhasil dibatalkan.");
    }
}
