<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pelanggan;
use App\Models\Layanan;
use App\Models\TahapProses;
use App\Models\TingkatKecepatan;
use App\Models\TarifLayanan;
use App\Models\Voucher;
use App\Models\KebijakanKompensasi;
use App\Models\User;

class MasterDataController extends Controller
{
    // Pelanggan
    public function indexPelanggan()
    {
        $pelanggans = Pelanggan::withCount('transaksi')->latest()->paginate(15);
        return view('master.pelanggan', compact('pelanggans'));
    }

    public function storePelanggan(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'nullable|string',
            'fasilitas_bayar_setelah_ambil' => 'nullable|boolean',
        ]);

        $lastP = Pelanggan::latest('id')->first();
        $code = 'CUST-' . str_pad(($lastP ? $lastP->id + 1 : 1), 3, '0', STR_PAD_LEFT);

        Pelanggan::create([
            'kode_pelanggan' => $code,
            'nama' => $request->nama,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
            'fasilitas_bayar_setelah_ambil' => $request->boolean('fasilitas_bayar_setelah_ambil'),
        ]);

        return back()->with('success', "Pelanggan baru {$request->nama} berhasil didaftarkan.");
    }

    public function updatePelanggan(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'nullable|string',
            'fasilitas_bayar_setelah_ambil' => 'nullable|boolean',
        ]);

        $pelanggan = Pelanggan::findOrFail($id);
        $pelanggan->update([
            'nama' => $request->nama,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
            'fasilitas_bayar_setelah_ambil' => $request->boolean('fasilitas_bayar_setelah_ambil'),
        ]);

        return back()->with('success', "Perubahan data pelanggan {$pelanggan->nama} berhasil disimpan.");
    }

    public function destroyPelanggan($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);

        if ($pelanggan->transaksi()->exists()) {
            return back()->with('error', "Pelanggan {$pelanggan->nama} tidak dapat dihapus karena memiliki riwayat transaksi.");
        }

        $nama = $pelanggan->nama;
        $pelanggan->delete();

        return back()->with('success', "Data pelanggan {$nama} telah berhasil dihapus.");
    }

    // Layanan & Tarif
    public function indexLayanan()
    {
        $layanans = Layanan::with(['tahapProses', 'tarifLayanan.tingkatKecepatan'])->get();
        $kecepatans = TingkatKecepatan::all();
        $nextKode = 'LYN-' . str_pad($layanans->count() + 1, 2, '0', STR_PAD_LEFT);
        return view('master.layanan', compact('layanans', 'kecepatans', 'nextKode'));
    }

    public function storeLayanan(Request $request)
    {
        $request->validate([
            'kode_layanan' => 'required|string|max:20|unique:layanans,kode_layanan',
            'nama_layanan' => 'required|string|max:255',
            'satuan_hitung' => 'required|in:KG,PCS',
            'deskripsi' => 'nullable|string',
            'tahap' => 'required|array|min:1',
            'tahap.*' => 'required|string|max:100',
            'tarifs' => 'required|array',
            'tarifs.*' => 'required|numeric|min:0',
        ]);

        $layanan = Layanan::create([
            'kode_layanan' => strtoupper(trim($request->kode_layanan)),
            'nama_layanan' => $request->nama_layanan,
            'satuan_hitung' => $request->satuan_hitung,
            'deskripsi' => $request->deskripsi,
        ]);

        $this->syncTahapProses($layanan, $request->tahap);

        foreach ($request->tarifs as $kecepatanId => $nominal) {
            TarifLayanan::create([
                'layanan_id' => $layanan->id,
                'tingkat_kecepatan_id' => $kecepatanId,
                'tarif_per_satuan' => $nominal,
                'berlaku_sejak' => now()->toDateString(),
            ]);
        }

        return back()->with('success', "Paket layanan baru {$layanan->nama_layanan} berhasil ditambahkan.");
    }

    public function updateLayanan(Request $request, $id)
    {
        $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'satuan_hitung' => 'required|in:KG,PCS',
            'deskripsi' => 'nullable|string',
            'tahap' => 'nullable|array',
            'tahap.*' => 'required|string|max:100',
            'tarifs' => 'nullable|array',
            'tarifs.*' => 'required|numeric|min:0',
        ]);

        $layanan = Layanan::findOrFail($id);
        $layanan->update([
            'nama_layanan' => $request->nama_layanan,
            'satuan_hitung' => $request->satuan_hitung,
            'deskripsi' => $request->deskripsi,
        ]);

        if ($request->filled('tahap')) {
            $this->syncTahapProses($layanan, $request->tahap);
        }

        if ($request->filled('tarifs')) {
            foreach ($request->tarifs as $tarifId => $nominal) {
                TarifLayanan::where('id', $tarifId)
                    ->where('layanan_id', $layanan->id)
                    ->update(['tarif_per_satuan' => $nominal]);
            }
        }

        return back()->with('success', "Paket layanan {$layanan->nama_layanan} dan tarif berhasil diperbarui.");
    }

    private function syncTahapProses(Layanan $layanan, array $tahapList): void
    {
        $layanan->tahapProses()->delete();
        $urutan = 1;
        foreach ($tahapList as $namaTahap) {
            $clean = trim((string) $namaTahap);
            if ($clean !== '') {
                TahapProses::create([
                    'layanan_id' => $layanan->id,
                    'nama_tahap' => $clean,
                    'urutan' => $urutan++,
                ]);
            }
        }
    }

    // Voucher
    public function indexVoucher()
    {
        $vouchers = Voucher::with('transaksi')->latest()->get();
        return view('master.voucher', compact('vouchers'));
    }

    public function storeVoucher(Request $request)
    {
        $request->validate([
            'nomor_voucher' => 'required|string|unique:vouchers,nomor_voucher',
            'nilai' => 'required|numeric|min:1000',
            'masa_berlaku' => 'required|date|after_or_equal:today',
        ]);

        Voucher::create([
            'nomor_voucher' => strtoupper(trim($request->nomor_voucher)),
            'nilai' => $request->nilai,
            'masa_berlaku' => $request->masa_berlaku,
            'status_penggunaan' => 'Tersedia',
        ]);

        return back()->with('success', 'Voucher baru berhasil diterbitkan!');
    }

    // Kebijakan Kompensasi
    public function indexKompensasi()
    {
        $kebijakans = KebijakanKompensasi::all();
        return view('master.kebijakan-kompensasi', compact('kebijakans'));
    }

    public function updateKompensasi(Request $request, $id)
    {
        $request->validate([
            'jenis_kasus' => 'required|string|max:100',
            'jenis_pakaian' => 'required|string|max:100',
            'faktor_pengali' => 'required|numeric|min:0',
            'batas_maksimal' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
        ]);

        $kebijakan = KebijakanKompensasi::findOrFail($id);
        $kebijakan->update([
            'jenis_kasus' => $request->jenis_kasus,
            'jenis_pakaian' => $request->jenis_pakaian,
            'faktor_pengali' => $request->faktor_pengali,
            'batas_maksimal' => $request->batas_maksimal,
            'keterangan' => $request->keterangan,
        ]);

        return back()->with('success', "Kebijakan kompensasi {$kebijakan->jenis_kasus} ({$kebijakan->jenis_pakaian}) berhasil diperbarui.");
    }
}
