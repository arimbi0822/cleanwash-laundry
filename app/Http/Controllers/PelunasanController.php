<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\TransaksiLaundry;
use App\Models\Pembayaran;
use App\Models\RiwayatStatus;

class PelunasanController extends Controller
{
    /**
     * UC-09: Halaman pencarian & pelunasan / pengambilan pakaian
     */
    public function index(Request $request)
    {
        // Transaksi yang statusnya Selesai dan belum diambil
        $siapAmbil = TransaksiLaundry::with('pelanggan')
            ->where('status_proses', 'Selesai')
            ->whereNull('tanggal_diambil')
            ->latest()
            ->get();

        $selectedTransaksi = null;
        if ($request->filled('nomor_nota')) {
            $selectedTransaksi = TransaksiLaundry::with([
                'pelanggan',
                'detailPakaian.layanan',
                'laporanKerusakan',
                'pembayaran',
            ])->where('nomor_nota', trim($request->nomor_nota))->first();
        } elseif ($siapAmbil->isNotEmpty()) {
            $selectedTransaksi = TransaksiLaundry::with([
                'pelanggan',
                'detailPakaian.layanan',
                'laporanKerusakan',
                'pembayaran',
            ])->find($siapAmbil->first()->id);
        } else {
            // Ketika semua cucian sudah selesai diserahkan, biarkan null agar menampilkan status bersih (selesai semua)
            $selectedTransaksi = null;
        }

        // Dropdown navigasi HANYA menampilkan transaksi yang masih aktif menunggu diambil
        $allNavTransaksi = $siapAmbil;

        return view('pelunasan.index', compact('selectedTransaksi', 'siapAmbil', 'allNavTransaksi'));
    }

    /**
     * UC-09: Proses Pelunasan dan/atau Pengambilan Pakaian
     */
    public function proses(Request $request, $id)
    {
        $transaksi = TransaksiLaundry::with('pelanggan')->findOrFail($id);

        if ($transaksi->status_proses === 'Dibatalkan') {
            return back()->with('error', 'Transaksi ini telah dibatalkan.');
        }

        if ($transaksi->tanggal_diambil) {
            return back()->with('info', 'Pakaian dari transaksi ini sudah diambil pada ' . $transaksi->tanggal_diambil->format('d/m/Y H:i'));
        }

        // Opsi 1: Pelunasan Normal (Bayar sisa bayar hingga lunas)
        if ($request->input('action') === 'lunasi') {
            $jumlahBayar = floatval($request->input('jumlah_bayar', $transaksi->sisa_bayar));

            if ($jumlahBayar < $transaksi->sisa_bayar) {
                return back()->with('error', 'Jumlah pelunasan tidak boleh kurang dari sisa tagihan (Rp ' . number_format($transaksi->sisa_bayar, 0, ',', '.') . '). Jika pelanggan ingin mencicil atau ambil dulu, gunakan opsi khusus.');
            }

            // Simpan pembayaran pelunasan
            Pembayaran::create([
                'transaksi_id' => $transaksi->id,
                'user_id' => Auth::id() ?? 1,
                'jenis_pembayaran' => 'Pelunasan',
                'jumlah' => $transaksi->sisa_bayar,
                'metode_pembayaran' => $request->input('metode_pembayaran', 'Tunai'),
                'waktu_bayar' => now(),
                'catatan' => 'Pelunasan saat pengambilan pakaian',
            ]);

            // Update transaksi
            $transaksi->update([
                'status_pembayaran' => 'Lunas',
                'sisa_bayar' => 0,
                'tanggal_diambil' => now(),
            ]);

            $transaksi->recalculateTotals();

            // Catat di riwayat
            RiwayatStatus::create([
                'transaksi_id' => $transaksi->id,
                'status' => 'Selesai & Diambil',
                'user_id' => Auth::id() ?? 1,
                'waktu' => now(),
                'keterangan' => 'Pelunasan diterima dan pakaian diserahkan kepada pelanggan.',
            ]);

            return redirect()->route('pelunasan.index')
                ->with('success', "Pelunasan berhasil diproses! Pakaian nota {$transaksi->nomor_nota} telah diserahkan kepada pelanggan.");
        }

        // Opsi 2: Pengambilan pakaian yang sudah lunas sebelumnya
        if ($request->input('action') === 'ambil_lunas') {
            if ($transaksi->sisa_bayar > 0) {
                return back()->with('error', 'Transaksi masih memiliki sisa bayar. Silakan lakukan pelunasan terlebih dahulu.');
            }

            $transaksi->update([
                'tanggal_diambil' => now(),
            ]);

            RiwayatStatus::create([
                'transaksi_id' => $transaksi->id,
                'status' => 'Diambil',
                'user_id' => Auth::id() ?? 1,
                'waktu' => now(),
                'keterangan' => 'Pakaian diserahkan kepada pelanggan (sebelumnya sudah lunas).',
            ]);

            return redirect()->route('pelunasan.index')
                ->with('success', "Pakaian nota {$transaksi->nomor_nota} berhasil diserahkan kepada pelanggan.");
        }

        // Opsi 3: Skenario Alternatif Ambil Tanpa Lunas (Pelanggan Berfasilitas Bayar Setelah Ambil)
        if ($request->input('action') === 'ambil_tanpa_lunas') {
            // Periksa fasilitas pelanggan (Skenario Alternatif UC-09)
            if (!$transaksi->pelanggan->fasilitas_bayar_setelah_ambil) {
                return back()->with('error', 'Pengambilan ditolak! Pelanggan tidak memiliki fasilitas "Bayar Setelah Ambil". Pelanggan wajib melunasi tagihan terlebih dahulu sebelum membawa pakaian.');
            }

            $request->validate([
                'tanggal_jatuh_tempo' => 'required|date|after_or_equal:today',
            ]);

            $transaksi->update([
                'status_pembayaran' => 'Belum Lunas',
                'tanggal_diambil' => now(),
                'tanggal_jatuh_tempo' => $request->tanggal_jatuh_tempo,
            ]);

            RiwayatStatus::create([
                'transaksi_id' => $transaksi->id,
                'status' => 'Diambil (Tempo)',
                'user_id' => Auth::id() ?? 1,
                'waktu' => now(),
                'keterangan' => "Pakaian diambil menggunakan fasilitas 'Bayar Setelah Ambil'. Sisa piutang: Rp " . number_format($transaksi->sisa_bayar, 0, ',', '.') . ", Jatuh Tempo: {$request->tanggal_jatuh_tempo}",
            ]);

            return redirect()->route('pelunasan.bukti', $transaksi->id)
                ->with('warning', "Pakaian diserahkan kepada pelanggan. Status transaksi: Belum Lunas (Piutang Tercatat). Jatuh tempo: {$request->tanggal_jatuh_tempo}.");
        }

        return back()->with('error', 'Aksi tidak dikenal.');
    }

    /**
     * Cetak Bukti Pelunasan / Pengambilan
     */
    public function cetakBukti($id)
    {
        $transaksi = TransaksiLaundry::with([
            'pelanggan',
            'kasir',
            'pembayaran',
            'detailPakaian.layanan',
            'laporanKerusakan',
        ])->findOrFail($id);

        return view('pelunasan.bukti', compact('transaksi'));
    }
}
