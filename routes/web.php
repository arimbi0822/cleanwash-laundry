<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\ProsesLaundryController;
use App\Http\Controllers\KompensasiController;
use App\Http\Controllers\PelunasanController;
use App\Http\Controllers\PengantaranController;
use App\Http\Controllers\MasterDataController;
use App\Http\Controllers\BerandaController;
use App\Http\Middleware\EnsureAuthenticatedOrDemo;

// Halaman Publik: Beranda Pembeli & Lacak Cucian
Route::get('/beranda', [BerandaController::class, 'index'])->name('beranda');
Route::post('/lacak-pesanan', [BerandaController::class, 'index'])->name('lacak.post');

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/switch-role', [AuthController::class, 'switchRole'])->name('switch-role');

// Root redirect (Jika sudah login ke dashboard/halaman role, jika publik ke beranda pembeli)
Route::get('/', function (\Illuminate\Http\Request $request) {
    if (\Illuminate\Support\Facades\Auth::check() && !$request->has('guest')) {
        if (\Illuminate\Support\Facades\Auth::user()->role === 'kurir') {
            return redirect()->route('pengantaran.kurir');
        }
        if (\Illuminate\Support\Facades\Auth::user()->role === 'produksi') {
            return redirect()->route('proses.index');
        }
        return redirect()->route('dashboard');
    }
    return redirect()->route('beranda');
});

// Protected routes (dengan auto-fallback ke demo user jika session belum ada, memudahkan testing)
Route::middleware(['web', EnsureAuthenticatedOrDemo::class])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // UC-01, UC-02, UC-03, UC-04, UC-05, UC-06, UC-10: Transaksi
    Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
    Route::get('/transaksi/baru', [TransaksiController::class, 'create'])->name('transaksi.create');
    Route::post('/transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');
    Route::get('/transaksi/{id}', [TransaksiController::class, 'show'])->name('transaksi.show');
    Route::get('/transaksi/{id}/print', [TransaksiController::class, 'printNota'])->name('transaksi.print');
    Route::post('/transaksi/{id}/timbang-ulang', [TransaksiController::class, 'timbangUlang'])->name('transaksi.timbang-ulang');
    Route::post('/transaksi/{id}/ubah-layanan', [TransaksiController::class, 'ubahLayanan'])->name('transaksi.ubah-layanan');
    Route::post('/transaksi/{id}/batal', [TransaksiController::class, 'batalkanTransaksi'])->name('transaksi.batal');

    // UC-07: Proses Laundry (Produksi)
    Route::get('/proses-laundry', [ProsesLaundryController::class, 'index'])->name('proses.index');
    Route::post('/proses-laundry/{id}/lanjut', [ProsesLaundryController::class, 'lanjutTahap'])->name('proses.lanjut');

    // UC-08: Laporan Kerusakan & Kompensasi
    Route::get('/kompensasi', [KompensasiController::class, 'index'])->name('kompensasi.index');
    Route::get('/kompensasi/buat', [KompensasiController::class, 'create'])->name('kompensasi.create');
    Route::post('/kompensasi', [KompensasiController::class, 'store'])->name('kompensasi.store');
    Route::get('/kompensasi/{id}', [KompensasiController::class, 'show'])->name('kompensasi.show');
    Route::get('/kompensasi/{id}/print', [KompensasiController::class, 'printLaporan'])->name('kompensasi.print');

    // UC-09: Pelunasan dan Pengambilan Pakaian
    Route::get('/pelunasan', [PelunasanController::class, 'index'])->name('pelunasan.index');
    Route::post('/pelunasan/{id}/proses', [PelunasanController::class, 'proses'])->name('pelunasan.proses');
    Route::get('/pelunasan/{id}/bukti', [PelunasanController::class, 'cetakBukti'])->name('pelunasan.bukti');

    // UC-11, UC-12, UC-13: Pengantaran
    Route::get('/pengantaran', [PengantaranController::class, 'index'])->name('pengantaran.index');
    Route::get('/pengantaran/jadwalkan', [PengantaranController::class, 'create'])->name('pengantaran.create');
    Route::post('/pengantaran', [PengantaranController::class, 'store'])->name('pengantaran.store');
    Route::get('/pengantaran/{id}', [PengantaranController::class, 'show'])->name('pengantaran.show');
    Route::get('/pengantaran-saya', [PengantaranController::class, 'kurirIndex'])->name('pengantaran.kurir');
    Route::post('/pengantaran/ambil-cepat/{transaksiId}', [PengantaranController::class, 'ambilCepat'])->name('pengantaran.ambil-cepat');
    Route::post('/pengantaran/{id}/update-status', [PengantaranController::class, 'updateStatus'])->name('pengantaran.update-status');
    Route::post('/pengantaran/jadwal-ulang/{detailId}', [PengantaranController::class, 'jadwalkanUlang'])->name('pengantaran.jadwal-ulang');

    // Master Data
    Route::get('/master/pelanggan', [MasterDataController::class, 'indexPelanggan'])->name('master.pelanggan');
    Route::post('/master/pelanggan', [MasterDataController::class, 'storePelanggan'])->name('master.pelanggan.store');
    Route::put('/master/pelanggan/{id}', [MasterDataController::class, 'updatePelanggan'])->name('master.pelanggan.update');
    Route::delete('/master/pelanggan/{id}', [MasterDataController::class, 'destroyPelanggan'])->name('master.pelanggan.destroy');
    Route::get('/master/layanan', [MasterDataController::class, 'indexLayanan'])->name('master.layanan');
    Route::post('/master/layanan', [MasterDataController::class, 'storeLayanan'])->name('master.layanan.store');
    Route::put('/master/layanan/{id}', [MasterDataController::class, 'updateLayanan'])->name('master.layanan.update');
    Route::get('/master/voucher', [MasterDataController::class, 'indexVoucher'])->name('master.voucher');
    Route::post('/master/voucher', [MasterDataController::class, 'storeVoucher'])->name('master.voucher.store');
    Route::get('/master/kompensasi', [MasterDataController::class, 'indexKompensasi'])->name('master.kompensasi');
    Route::put('/master/kompensasi/{id}', [MasterDataController::class, 'updateKompensasi'])->name('master.kompensasi.update');
});
