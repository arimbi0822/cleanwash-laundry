<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TransaksiLaundry;
use App\Models\Layanan;

class BerandaController extends Controller
{
    /**
     * Halaman Beranda Publik untuk Pelanggan / Pembeli
     */
    public function index(Request $request)
    {
        $nomorNota = trim($request->input('nomor_nota', ''));
        $trackedTransaksi = null;
        $searchPerformed = false;

        if (!empty($nomorNota)) {
            $searchPerformed = true;
            $trackedTransaksi = TransaksiLaundry::with([
                'pelanggan',
                'detailPakaian.layanan',
                'detailPakaian.tingkatKecepatan',
                'riwayatStatus'
            ])
            ->where('nomor_nota', 'like', "%{$nomorNota}%")
            ->orWhereHas('pelanggan', function ($q) use ($nomorNota) {
                $q->where('no_hp', 'like', "%{$nomorNota}%");
            })
            ->latest()
            ->first();
        }

        $layanans = Layanan::with(['tahapProses', 'tarifLayanan.tingkatKecepatan'])->get();

        return view('beranda', compact('layanans', 'trackedTransaksi', 'nomorNota', 'searchPerformed'));
    }
}
