<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\TransaksiLaundry;
use App\Models\Pelanggan;
use App\Models\Pengantaran;
use App\Models\DetailPengantaran;
use App\Models\LaporanKerusakan;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Kurir dan produksi tidak memiliki dashboard, langsung diarahkan ke halaman tugas masing-masing
        if ($user && $user->role === 'kurir') {
            return redirect()->route('pengantaran.kurir');
        }
        if ($user && $user->role === 'produksi') {
            return redirect()->route('proses.index');
        }

        // Statistik umum
        $stats = [
            'total_transaksi' => TransaksiLaundry::count(),
            'transaksi_aktif' => TransaksiLaundry::whereNotIn('status_proses', ['Selesai', 'Dibatalkan'])->count(),
            'transaksi_selesai' => TransaksiLaundry::where('status_proses', 'Selesai')->count(),
            'transaksi_dibatalkan' => TransaksiLaundry::where('status_proses', 'Dibatalkan')->count(),
            'total_pelanggan' => Pelanggan::count(),
            'pengantaran_hari_ini' => Pengantaran::whereDate('tanggal', now()->toDateString())->count(),
            'laporan_kerusakan' => LaporanKerusakan::count(),
            'total_pendapatan' => TransaksiLaundry::whereIn('status_pembayaran', ['Lunas', 'Uang Muka'])->sum('total_dibayar'),
            'total_piutang' => TransaksiLaundry::where('status_pembayaran', 'Belum Lunas')->sum('sisa_bayar'),
        ];

        // Breakdown per status proses laundry
        $statusCounts = [
            'Diterima' => TransaksiLaundry::where('status_proses', 'Diterima')->count(),
            'Dicuci' => TransaksiLaundry::where('status_proses', 'Dicuci')->count(),
            'Dikeringkan' => TransaksiLaundry::where('status_proses', 'Dikeringkan')->count(),
            'Disetrika' => TransaksiLaundry::where('status_proses', 'Disetrika')->count(),
            'Selesai' => TransaksiLaundry::where('status_proses', 'Selesai')->count(),
        ];

        // Transaksi terbaru
        $recentTransactions = TransaksiLaundry::with(['pelanggan', 'kasir'])
            ->latest()
            ->take(6)
            ->get();

        // Pengantaran gagal yang perlu dijadwalkan ulang (UC-13)
        $deliveryFailures = DetailPengantaran::with(['transaksi.pelanggan', 'pengantaran.kurir'])
            ->where('status', 'Gagal')
            ->where('jadwal_ulang', true)
            ->take(5)
            ->get();

        // Tugas kurir jika login sebagai kurir
        $myDeliveries = [];
        if ($user->isKurir()) {
            $myDeliveries = Pengantaran::with(['details.transaksi.pelanggan'])
                ->where('kurir_id', $user->id)
                ->whereDate('tanggal', now()->toDateString())
                ->get();
        }

        return view('dashboard.index', compact('stats', 'statusCounts', 'recentTransactions', 'deliveryFailures', 'myDeliveries'));
    }
}
