<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Pengantaran;
use App\Models\DetailPengantaran;
use App\Models\TransaksiLaundry;
use App\Models\User;
use App\Models\RiwayatStatus;

class PengantaranController extends Controller
{
    /**
     * Tampilkan semua daftar pengantaran
     */
    public function index(Request $request)
    {
        $query = Pengantaran::with(['kurir', 'details.transaksi.pelanggan']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        $pengantarans = $query->latest('tanggal')->paginate(10)->withQueryString();

        // Pengantaran gagal yang menunggu dijadwalkan ulang (UC-13)
        $gagalList = DetailPengantaran::with(['transaksi.pelanggan', 'pengantaran.kurir'])
            ->where('status', 'Gagal')
            ->where('jadwal_ulang', true)
            ->get();

        return view('pengantaran.index', compact('pengantarans', 'gagalList'));
    }

    /**
     * UC-11: Form Jadwalkan Pengantaran Baru
     */
    public function create()
    {
        // Transaksi antar-jemput yang belum dijadwalkan
        $transaksiSiapAntar = TransaksiLaundry::with('pelanggan')
            ->where('jenis_penerimaan', 'antar-jemput')
            ->where('status_proses', 'Selesai')
            ->whereDoesntHave('detailPengantaran', function ($q) {
                $q->whereIn('status', ['Menunggu', 'Diambil', 'Dalam Perjalanan', 'Diterima']);
            })
            ->get();

        $kurirs = User::where('role', 'kurir')->orWhere('role', 'admin')->get();

        // Nomor pengantaran otomatis: DEL-YYYYMMDD-XXX
        $prefix = 'DEL-' . date('Ymd') . '-';
        $lastDel = Pengantaran::where('nomor_pengantaran', 'like', "{$prefix}%")->latest('id')->first();
        $nextSeq = 1;
        if ($lastDel) {
            $parts = explode('-', $lastDel->nomor_pengantaran);
            $nextSeq = intval(end($parts)) + 1;
        }
        $autoNomor = $prefix . str_pad($nextSeq, 3, '0', STR_PAD_LEFT);

        return view('pengantaran.create', compact('transaksiSiapAntar', 'kurirs', 'autoNomor'));
    }

    /**
     * UC-11: Simpan Jadwal Pengantaran
     */
    public function store(Request $request)
    {
        $request->validate([
            'nomor_pengantaran' => 'required|unique:pengantarans,nomor_pengantaran',
            'kurir_id' => 'required|exists:users,id',
            'tanggal' => 'required|date|after_or_equal:today',
            'arah' => 'required|in:jemput,antar',
            'transaksi_ids' => 'required|array|min:1',
            'catatan' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($request) {
            // Validasi tiap transaksi: harus memiliki alamat & status harus Selesai untuk arah 'antar'
            foreach ($request->transaksi_ids as $tId) {
                $trx = TransaksiLaundry::with('pelanggan')->findOrFail($tId);

                // Skenario Alternatif UC-11: Alamat Pelanggan Kosong
                if (empty(trim($trx->pelanggan->alamat ?? ''))) {
                    return back()->withInput()->with('error', "Penjadwalan gagal: Alamat pelanggan untuk nota {$trx->nomor_nota} belum diisi. Mohon lengkapi alamat pelanggan terlebih dahulu.");
                }

                // Skenario Alternatif UC-11: Transaksi Belum Selesai (jika pengantaran pakaian bersih)
                if ($request->arah === 'antar' && $trx->status_proses !== 'Selesai') {
                    return back()->withInput()->with('error', "Penjadwalan gagal: Transaksi {$trx->nomor_nota} belum berstatus 'Selesai'. Pengantaran hanya untuk pakaian yang sudah selesai diproses.");
                }
            }

            // Simpan Pengantaran (Header)
            $pengantaran = Pengantaran::create([
                'nomor_pengantaran' => $request->nomor_pengantaran,
                'kurir_id' => $request->kurir_id,
                'tanggal' => $request->tanggal,
                'arah' => $request->arah,
                'status' => 'Menunggu',
                'catatan' => $request->catatan,
            ]);

            // Simpan DetailPengantaran (Many-to-Many - Q6 & Q7)
            foreach ($request->transaksi_ids as $tId) {
                DetailPengantaran::create([
                    'pengantaran_id' => $pengantaran->id,
                    'transaksi_id' => $tId,
                    'arah' => $request->arah,
                    'status' => 'Menunggu',
                    'percobaan_ke' => 1,
                ]);

                RiwayatStatus::create([
                    'transaksi_id' => $tId,
                    'status' => 'Dijadwalkan Pengantaran',
                    'user_id' => Auth::id() ?? 1,
                    'waktu' => now(),
                    'keterangan' => "Pengantaran dijadwalkan (#{$pengantaran->nomor_pengantaran}) pada {$request->tanggal} oleh Kurir.",
                ]);
            }

            return redirect()->route('pengantaran.index')
                ->with('success', "Pengantaran {$pengantaran->nomor_pengantaran} berhasil dijadwalkan dengan " . count($request->transaksi_ids) . " transaksi.");
        });
    }

    /**
     * Tampilkan detail satu rute pengantaran
     */
    public function show($id)
    {
        $pengantaran = Pengantaran::with(['kurir', 'details.transaksi.pelanggan'])->findOrFail($id);
        return view('pengantaran.show', compact('pengantaran'));
    }

    /**
     * UC-12: Halaman khusus Kurir (Pengantaran Saya)
     */
    public function kurirIndex()
    {
        $user = Auth::user();

        // 1. Pengantaran aktif yang belum selesai dikirim
        $pengantarans = Pengantaran::with(['kurir', 'details.transaksi.pelanggan'])
            ->where('status', '!=', 'Selesai')
            ->whereHas('details', function ($q) {
                $q->where('status', '!=', 'Diterima');
            })
            ->where(function ($q) use ($user) {
                if ($user->role === 'kurir') {
                    $q->where('kurir_id', $user->id);
                }
            })
            ->latest('tanggal')
            ->paginate(10);

        // 1b. Riwayat pengantaran yang sudah selesai dikirim (untuk dropdown di bagian bawah)
        $pengantaransSelesai = Pengantaran::with(['kurir', 'details.transaksi.pelanggan'])
            ->where('status', 'Selesai')
            ->where(function ($q) use ($user) {
                if ($user->role === 'kurir') {
                    $q->where('kurir_id', $user->id);
                }
            })
            ->latest('tanggal')
            ->get();

        $totalPesananSelesai = $pengantaransSelesai->sum(function ($p) {
            return $p->details->where('status', 'Diterima')->count();
        });

        // 2. Cucian selesai dengan layanan antar-jemput yang siap diambil kurir (belum ditugaskan)
        $cucianSiapDiantar = TransaksiLaundry::with('pelanggan')
            ->where('jenis_penerimaan', 'antar-jemput')
            ->where('status_proses', 'Selesai')
            ->whereNull('tanggal_diambil')
            ->whereDoesntHave('detailPengantaran', function ($q) {
                $q->whereIn('status', ['Menunggu', 'Diambil', 'Dalam Perjalanan', 'Diterima']);
            })
            ->get();

        return view('pengantaran.kurir', compact('pengantarans', 'pengantaransSelesai', 'totalPesananSelesai', 'cucianSiapDiantar'));
    }

    /**
     * Ambil / Tugaskan Cepat Transaksi Antar-Jemput ke Kurir
     */
    public function ambilCepat(Request $request, $transaksiId)
    {
        $trx = TransaksiLaundry::with('pelanggan')->findOrFail($transaksiId);

        if ($trx->jenis_penerimaan !== 'antar-jemput') {
            return back()->with('error', 'Transaksi ini bukan layanan antar-jemput.');
        }

        if ($trx->status_proses !== 'Selesai') {
            return back()->with('error', 'Cucian belum selesai diproses oleh bagian produksi.');
        }

        // Tentukan kurir yang bertugas
        $kurirId = (Auth::check() && Auth::user()->role === 'kurir') 
            ? Auth::id() 
            : (User::where('role', 'kurir')->first()->id ?? Auth::id());

        // Cari apakah sudah ada pengantaran aktif hari ini untuk kurir ini
        $pengantaran = Pengantaran::where('kurir_id', $kurirId)
            ->whereDate('tanggal', now())
            ->whereIn('status', ['Menunggu', 'Diambil', 'Dalam Perjalanan'])
            ->latest()
            ->first();

        if (!$pengantaran) {
            $prefix = 'DEL-' . date('Ymd') . '-';
            $lastDel = Pengantaran::where('nomor_pengantaran', 'like', "{$prefix}%")->latest('id')->first();
            $nextSeq = 1;
            if ($lastDel) {
                $parts = explode('-', $lastDel->nomor_pengantaran);
                $nextSeq = intval(end($parts)) + 1;
            }
            $autoNomor = $prefix . str_pad($nextSeq, 3, '0', STR_PAD_LEFT);

            $pengantaran = Pengantaran::create([
                'nomor_pengantaran' => $autoNomor,
                'kurir_id' => $kurirId,
                'tanggal' => now(),
                'arah' => 'antar',
                'status' => 'Diambil',
                'catatan' => 'Pengantaran langsung ke alamat pelanggan',
            ]);
        }

        // Buat DetailPengantaran jika belum ada
        $detail = DetailPengantaran::where('transaksi_id', $trx->id)->latest()->first();
        if (!$detail || in_array($detail->status, ['Gagal'])) {
            DetailPengantaran::create([
                'pengantaran_id' => $pengantaran->id,
                'transaksi_id' => $trx->id,
                'arah' => 'antar',
                'status' => 'Diambil',
                'percobaan_ke' => $detail ? $detail->percobaan_ke + 1 : 1,
            ]);

            RiwayatStatus::create([
                'transaksi_id' => $trx->id,
                'status' => 'Diambil Kurir',
                'user_id' => Auth::id() ?? 1,
                'waktu' => now(),
                'keterangan' => "Paket cucian telah diambil oleh Kurir ({$pengantaran->kurir->name}) dan siap diantar ke alamat pelanggan.",
            ]);
        }

        return redirect()->route('pengantaran.kurir')
            ->with('success', "Paket cucian {$trx->nomor_nota} berhasil diambil dan masuk ke daftar rute pengantaran kurir.");
    }

    /**
     * UC-12: Update Status Pengantaran oleh Kurir
     * Alur: Menunggu -> Diambil -> Dalam Perjalanan -> Diterima (per detail)
     */
    public function updateStatus(Request $request, $id)
    {
        $pengantaran = Pengantaran::findOrFail($id);
        $action = $request->input('action');

        if ($action === 'ambil') {
            $pengantaran->update(['status' => 'Diambil']);
            $pengantaran->details()->where('status', 'Menunggu')->update(['status' => 'Diambil']);
            return back()->with('success', 'Paket laundry telah diambil dari outlet. Status: Diambil.');
        }

        if ($action === 'dalam_perjalanan') {
            $pengantaran->update(['status' => 'Dalam Perjalanan']);
            $pengantaran->details()->whereIn('status', ['Menunggu', 'Diambil'])->update(['status' => 'Dalam Perjalanan']);
            return back()->with('success', 'Kurir sedang dalam perjalanan menuju lokasi pelanggan.');
        }

        if ($action === 'update_detail') {
            $detailId = $request->input('detail_id');
            $detailStatus = $request->input('detail_status');
            $detail = DetailPengantaran::where('pengantaran_id', $pengantaran->id)->where('id', $detailId)->firstOrFail();

            if ($detailStatus === 'Diterima') {
                $detail->update([
                    'status' => 'Diterima',
                    'waktu_diterima' => now(),
                    'jadwal_ulang' => false,
                ]);

                // Update juga transaksi status jika belum diambil
                $detail->transaksi->update([
                    'tanggal_diambil' => now(),
                ]);

                // Jika masih ada sisa tagihan, catat pelunasan COD yang diterima oleh kurir
                if ($detail->transaksi->sisa_bayar > 0) {
                    \App\Models\Pembayaran::create([
                        'transaksi_id' => $detail->transaksi_id,
                        'user_id' => Auth::id() ?? 1,
                        'jenis_pembayaran' => 'Pelunasan',
                        'jumlah' => $detail->transaksi->sisa_bayar,
                        'metode_pembayaran' => 'Tunai',
                        'waktu_bayar' => now(),
                        'catatan' => 'Pelunasan COD diterima oleh Kurir saat penyerahan pakaian',
                    ]);
                    $detail->transaksi->hitungUlangTagihan();
                }

                RiwayatStatus::create([
                    'transaksi_id' => $detail->transaksi_id,
                    'status' => 'Diterima Pelanggan',
                    'user_id' => Auth::id() ?? 1,
                    'waktu' => now(),
                    'keterangan' => 'Pakaian telah diserahkan dan diterima oleh pelanggan.',
                ]);
            } elseif ($detailStatus === 'Gagal') {
                // Skenario Alternatif UC-12: Pelanggan tidak berada di tempat
                $request->validate(['alasan_gagal' => 'required|string|max:500']);

                $detail->update([
                    'status' => 'Gagal',
                    'alasan_gagal' => $request->alasan_gagal,
                    'jadwal_ulang' => true, // Menandai perlu dijadwalkan ulang (UC-13)
                ]);

                RiwayatStatus::create([
                    'transaksi_id' => $detail->transaksi_id,
                    'status' => 'Pengantaran Gagal',
                    'user_id' => Auth::id() ?? 1,
                    'waktu' => now(),
                    'keterangan' => "Pengantaran percobaan ke-{$detail->percobaan_ke} gagal. Alasan: {$request->alasan_gagal}. Menunggu jadwal ulang.",
                ]);
            }

            // Sinkronkan status pengantaran keseluruhan
            $pengantaran->syncOverallStatus();

            return back()->with('success', 'Status transaksi pengantaran berhasil diperbarui.');
        }

        return back()->with('error', 'Aksi kurir tidak dikenali.');
    }

    /**
     * UC-13: Form & Proses Jadwalkan Ulang Pengantaran (Extend)
     */
    public function jadwalkanUlang(Request $request, $detailId)
    {
        $detailGagal = DetailPengantaran::with(['transaksi.pelanggan', 'pengantaran'])->findOrFail($detailId);

        // Batas maksimal percobaan: 3 kali (Skenario Alternatif UC-13)
        $BATAS_MAKSIMAL_PERCOBAAN = 3;
        if ($detailGagal->percobaan_ke >= $BATAS_MAKSIMAL_PERCOBAAN) {
            return back()->with('error', "Peringatan: Batas percobaan pengantaran ({$BATAS_MAKSIMAL_PERCOBAAN}x) telah terlampaui. Pelanggan wajib mengambil sendiri pakaian di outlet laundry.");
        }

        $request->validate([
            'tanggal_baru' => 'required|date|after_or_equal:today',
            'kurir_id' => 'required|exists:users,id',
            'catatan' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($request, $detailGagal) {
            // Cari atau buat Pengantaran baru pada tanggal & kurir tersebut
            $pengantaranBaru = Pengantaran::firstOrCreate(
                [
                    'kurir_id' => $request->kurir_id,
                    'tanggal' => $request->tanggal_baru,
                    'arah' => $detailGagal->arah,
                    'status' => 'Menunggu',
                ],
                [
                    'nomor_pengantaran' => 'DEL-' . date('Ymd', strtotime($request->tanggal_baru)) . '-' . rand(100, 999),
                    'catatan' => $request->catatan ?? 'Jadwal ulang pengantaran gagal',
                ]
            );

            // Buat DetailPengantaran baru (percobaan_ke = n + 1, status Menunggu)
            $percobaanBaru = $detailGagal->percobaan_ke + 1;
            DetailPengantaran::create([
                'pengantaran_id' => $pengantaranBaru->id,
                'transaksi_id' => $detailGagal->transaksi_id,
                'arah' => $detailGagal->arah,
                'status' => 'Menunggu',
                'percobaan_ke' => $percobaanBaru,
                'alasan_gagal' => null,
                'jadwal_ulang' => false,
            ]);

            // Tandai detail lama sudah diproses jadwal ulangnya
            $detailGagal->update([
                'jadwal_ulang' => false,
            ]);

            RiwayatStatus::create([
                'transaksi_id' => $detailGagal->transaksi_id,
                'status' => 'Dijadwalkan Ulang',
                'user_id' => Auth::id() ?? 1,
                'waktu' => now(),
                'keterangan' => "Pengantaran dijadwalkan ulang (Percobaan ke-{$percobaanBaru}) ke tanggal {$request->tanggal_baru}.",
            ]);

            return redirect()->route('pengantaran.index')
                ->with('success', "Pengantaran transaksi {$detailGagal->transaksi->nomor_nota} berhasil dijadwalkan ulang (Percobaan ke-{$percobaanBaru}).");
        });
    }
}
