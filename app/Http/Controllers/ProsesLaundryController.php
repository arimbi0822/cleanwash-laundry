<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\TransaksiLaundry;
use App\Models\RiwayatStatus;

class ProsesLaundryController extends Controller
{
    /**
     * UC-07: Tampilkan daftar transaksi aktif untuk tim produksi
     */
    public function index(Request $request)
    {
        $query = TransaksiLaundry::with(['pelanggan', 'detailPakaian.layanan'])
            ->whereNotIn('status_proses', ['Dibatalkan']);

        if ($request->filled('status')) {
            $query->where('status_proses', $request->status);
        } else {
            // Default tampilkan yang masih dalam proses pengerjaan
            $query->whereIn('status_proses', ['Diterima', 'Dicuci', 'Dikeringkan', 'Disetrika']);
        }

        $transaksis = $query->orderBy('tanggal_terima', 'asc')->paginate(12)->withQueryString();

        return view('proses.index', compact('transaksis'));
    }

    /**
     * UC-07: Maju ke tahap berikutnya
     */
    public function lanjutTahap(Request $request, $id)
    {
        $transaksi = TransaksiLaundry::with('detailPakaian.layanan')->findOrFail($id);

        // Skenario Alternatif: Tolak jika sudah dibatalkan
        if ($transaksi->status_proses === 'Dibatalkan') {
            return back()->with('error', 'Transaksi sudah dibatalkan, status tidak dapat diubah.');
        }

        if ($transaksi->status_proses === 'Selesai') {
            return back()->with('info', 'Transaksi ini sudah selesai.');
        }

        // Tentukan tahap berikutnya sesuai tahap proses masing-masing layanan (Analisis Q3 & UC-07)
        $nextStatus = $transaksi->getNextStatus();

        if (!$nextStatus) {
            return back()->with('error', 'Tidak ada tahap lanjutan yang valid.');
        }

        $keterangan = $request->input('keterangan', "Status diperbarui dari {$transaksi->status_proses} ke {$nextStatus} oleh petugas produksi.");

        $transaksi->update([
            'status_proses' => $nextStatus,
        ]);

        // Simpan ke RiwayatStatus (waktu dan petugas)
        RiwayatStatus::create([
            'transaksi_id' => $transaksi->id,
            'status' => $nextStatus,
            'user_id' => Auth::id() ?? 1,
            'waktu' => now(),
            'keterangan' => $keterangan,
        ]);

        $msg = "Proses transaksi {$transaksi->nomor_nota} berhasil dimajukan ke tahap: {$nextStatus}.";
        if ($nextStatus === 'Selesai') {
            $msg .= " Pakaian telah SELESAI dan siap diambil di kasir atau diantar kurir!";
        }

        return back()->with('success', $msg);
    }
}
