<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;

class CleanWashTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->actingAs(User::where('role', 'kasir')->first());
    }

    public function test_root_redirects_to_dashboard(): void
    {
        $response = $this->get('/');
        $response->assertRedirect('/dashboard');
    }

    public function test_dashboard_can_be_rendered(): void
    {
        $response = $this->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSee('CleanWash');
        $response->assertSee('Zoya Candara Arimbi');
    }

    public function test_transaksi_list_can_be_rendered(): void
    {
        $response = $this->get('/transaksi');
        $response->assertStatus(200);
    }

    public function test_create_transaksi_form_can_be_rendered(): void
    {
        $response = $this->get('/transaksi/baru');
        $response->assertStatus(200);
        $response->assertSee('Transaksi');
    }

    public function test_proses_laundry_can_be_rendered(): void
    {
        $response = $this->get('/proses-laundry');
        $response->assertStatus(200);
        $response->assertSee('Proses Cuci');
    }

    public function test_kompensasi_index_can_be_rendered(): void
    {
        $response = $this->get('/kompensasi');
        $response->assertStatus(200);
        $response->assertSee('Laporan');
    }

    public function test_pelunasan_can_be_rendered(): void
    {
        $response = $this->get('/pelunasan');
        $response->assertStatus(200);
        $response->assertSee('Pelunasan');
    }

    public function test_pengantaran_can_be_rendered(): void
    {
        $response = $this->get('/pengantaran');
        $response->assertStatus(200);
        $response->assertSee('Pengantaran');
    }

    public function test_role_based_menu_access(): void
    {
        // 1. Kurir (tidak menggunakan sidebar, langsung halaman penuh)
        $kurir = User::where('role', 'kurir')->first();
        $response = $this->actingAs($kurir)->get('/pengantaran-saya');
        $response->assertSee('Pengantaran Saya - Kurir');
        $response->assertDontSee('id="sidebar-wrapper"', false);
        $response->assertDontSee('Antrean Cuci');
        $response->assertDontSee('Layanan & Tarif');

        // 2. Produksi (tidak memiliki Menu Utama / Dashboard)
        $prod = User::where('role', 'produksi')->first();
        $this->actingAs($prod)->get('/dashboard')->assertRedirect(route('proses.index'));
        $response = $this->actingAs($prod)->get('/proses-laundry');
        $response->assertSee('Antrean Cuci');
        $response->assertDontSee('Menu Utama');
        $response->assertDontSee('bi-speedometer2');
        $response->assertDontSee('Pengantaran Kurir');
        $response->assertDontSee('Layanan & Tarif');

        // 3. Admin
        $admin = User::where('role', 'admin')->first();
        $response = $this->actingAs($admin)->get('/dashboard');
        $response->assertSee('Antrean Cuci');
        $response->assertSee('Pengantaran Kurir');
        $response->assertSee('Layanan');
        $response->assertSee('Data Transaksi');
    }

    public function test_transaksi_antar_jemput_adds_ongkir_kediri(): void
    {
        $pelanggan = \App\Models\Pelanggan::first(); // beralamat di Kota Kediri
        $layanan = \App\Models\Layanan::first();
        $kecepatan = \App\Models\TingkatKecepatan::first();

        $response = $this->post('/transaksi', [
            'nomor_nota' => 'CW-TEST-ONGKIR-01',
            'pelanggan_id' => $pelanggan->id,
            'jenis_penerimaan' => 'antar-jemput',
            'tanggal_terima' => now()->format('Y-m-d H:i:s'),
            'items' => [
                [
                    'layanan_id' => $layanan->id,
                    'tingkat_kecepatan_id' => $kecepatan->id,
                    'jenis_pakaian' => 'Campur',
                    'nama_pakaian' => 'Pakaian Sehari-hari',
                    'kuantitas_berat' => 2,
                ],
            ],
            'uang_muka' => 0,
        ]);

        $response->assertSessionHasNoErrors();
        $trx = \App\Models\TransaksiLaundry::where('nomor_nota', 'CW-TEST-ONGKIR-01')->first();
        $this->assertNotNull($trx);
        $this->assertEquals(5000, $trx->biaya_antar);
        $this->assertEquals($trx->total_harga + 5000, $trx->total_setelah_diskon);
    }

    public function test_transaksi_antar_jemput_rejects_non_kediri_address(): void
    {
        $pelangganLuar = \App\Models\Pelanggan::create([
            'kode_pelanggan' => 'CUST-LUAR',
            'nama' => 'Budi Luar Kota',
            'no_hp' => '0899999999',
            'alamat' => 'Jl. Pemuda No. 10, Surabaya',
        ]);
        $layanan = \App\Models\Layanan::first();
        $kecepatan = \App\Models\TingkatKecepatan::first();

        $response = $this->post('/transaksi', [
            'nomor_nota' => 'CW-TEST-ONGKIR-02',
            'pelanggan_id' => $pelangganLuar->id,
            'jenis_penerimaan' => 'antar-jemput',
            'tanggal_terima' => now()->format('Y-m-d H:i:s'),
            'items' => [
                [
                    'layanan_id' => $layanan->id,
                    'tingkat_kecepatan_id' => $kecepatan->id,
                    'jenis_pakaian' => 'Campur',
                    'nama_pakaian' => 'Pakaian Sehari-hari',
                    'kuantitas_berat' => 2,
                ],
            ],
            'uang_muka' => 0,
        ]);

        $response->assertSessionHas('error');
        $this->assertDatabaseMissing('transaksi_laundries', ['nomor_nota' => 'CW-TEST-ONGKIR-02']);
    }

    public function test_pelunasan_shows_empty_state_when_all_orders_handed_over(): void
    {
        \App\Models\TransaksiLaundry::where('status_proses', 'Selesai')->update(['tanggal_diambil' => now()]);

        $response = $this->get('/pelunasan');
        $response->assertStatus(200);
        $response->assertSee('Semua Cucian Telah Diserahkan');
        $response->assertDontSee('pop-serah-terima');
    }

    public function test_pelunasan_completed_order_view_does_not_show_payment_form(): void
    {
        $trx = \App\Models\TransaksiLaundry::whereNotNull('tanggal_diambil')->first();
        if (!$trx) {
            $trx = \App\Models\TransaksiLaundry::first();
            $trx->update(['status_proses' => 'Selesai', 'tanggal_diambil' => now()]);
        }

        $response = $this->get('/pelunasan?nomor_nota=' . $trx->nomor_nota);
        $response->assertStatus(200);
        $response->assertSee('Sudah Diserahkan');
        $response->assertSee('Selesai Penuh');
        $response->assertDontSee('pop-serah-terima');
        $response->assertDontSee('Bayar Lunas & Serahkan Pakaian');
    }

    public function test_halaman_kurir_menampilkan_rute_tugas_pengantaran(): void
    {
        $kurir = \App\Models\User::where('role', 'kurir')->first();
        if ($kurir) {
            $this->actingAs($kurir);
        }

        $response = $this->get('/pengantaran-saya');
        $response->assertStatus(200);
        $response->assertSee('Pengantaran Saya - Kurir');
        $response->assertDontSee('Rute & Tugas Pengantaran Saya', false);
    }

    public function test_kurir_tidak_memiliki_dashboard_dan_hanya_menu_pengantaran(): void
    {
        $kurir = \App\Models\User::where('role', 'kurir')->first();
        if ($kurir) {
            $this->actingAs($kurir);
        }

        // Akses dashboard dialihkan langsung ke pengantaran kurir
        $responseDash = $this->get('/dashboard');
        $responseDash->assertRedirect(route('pengantaran.kurir'));

        // Sidebar tidak dirender untuk kurir
        $responseKurir = $this->get('/pengantaran-saya');
        $responseKurir->assertStatus(200);
        $responseKurir->assertDontSee('id="sidebar-wrapper"', false);
        $responseKurir->assertDontSee('Menu Utama');
        $responseKurir->assertDontSee('bi-speedometer2');
        $responseKurir->assertSee('Kurir Pengantaran');
    }

    public function test_kurir_menyembunyikan_pengantaran_yang_sudah_selesai(): void
    {
        $kurir = \App\Models\User::where('role', 'kurir')->first();
        if ($kurir) {
            $this->actingAs($kurir);
        }

        // Pengantaran Selesai ditaruh di dropdown Riwayat Pengantaran Selesai di bawah
        $selesai = \App\Models\Pengantaran::where('status', 'Selesai')->first();
        if ($selesai) {
            $response = $this->get('/pengantaran-saya');
            $response->assertStatus(200);
            $response->assertSee('Riwayat Pengantaran Selesai');
            $response->assertSee('pesanan selesai)');
            $response->assertSee('id="collapseRiwayatSelesai"', false);
            $response->assertSee($selesai->nomor_pengantaran);
        }
        // Admin tidak melihat menu Voucher Diskon & Kebijakan Ganti Rugi dan dapat mengedit Layanan & Tarif
        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin)->get('/dashboard')
            ->assertDontSee('Voucher Diskon')
            ->assertDontSee('Kebijakan Ganti Rugi');

        $layanan = \App\Models\Layanan::with('tarifLayanan')->first();
        $firstTarif = $layanan->tarifLayanan->first();
        $oldName = $layanan->nama_layanan;
        $oldTarif = $firstTarif->tarif_per_satuan;

        $this->put("/master/layanan/{$layanan->id}", [
            'nama_layanan' => $oldName . ' Updated',
            'satuan_hitung' => $layanan->satuan_hitung,
            'deskripsi' => $layanan->deskripsi,
            'tahap' => ['Sortir', 'Dicuci', 'Dikeringkan'],
            'tarifs' => [$firstTarif->id => 9500],
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('layanans', ['id' => $layanan->id, 'nama_layanan' => $oldName . ' Updated']);
        $this->assertDatabaseHas('tarif_layanans', ['id' => $firstTarif->id, 'tarif_per_satuan' => 9500]);
        $this->assertDatabaseHas('tahap_proses', ['layanan_id' => $layanan->id, 'nama_tahap' => 'Sortir', 'urutan' => 1]);

        // Restore original layanan values & stages
        $layanan->update(['nama_layanan' => $oldName]);
        $firstTarif->update(['tarif_per_satuan' => $oldTarif]);
        $layanan->tahapProses()->delete();
        foreach (['Dicuci', 'Dikeringkan', 'Disetrika'] as $idx => $st) {
            \App\Models\TahapProses::create(['layanan_id' => $layanan->id, 'nama_tahap' => $st, 'urutan' => $idx + 1]);
        }

        // Test tambah paket layanan baru
        $kecepatan = \App\Models\TingkatKecepatan::first();
        $this->post('/master/layanan', [
            'kode_layanan' => 'LYN-TEST-99',
            'nama_layanan' => 'Cuci Test Paket',
            'satuan_hitung' => 'PCS',
            'deskripsi' => 'Paket uji coba',
            'tahap' => ['Dicuci', 'Dikeringkan'],
            'tarifs' => [$kecepatan->id => 12000],
        ])->assertSessionHas('success');

        $newLay = \App\Models\Layanan::where('kode_layanan', 'LYN-TEST-99')->first();
        $this->assertNotNull($newLay);
        $this->assertDatabaseHas('tahap_proses', ['layanan_id' => $newLay->id, 'nama_tahap' => 'Dikeringkan', 'urutan' => 2]);
        $this->assertDatabaseHas('tarif_layanans', ['layanan_id' => $newLay->id, 'tarif_per_satuan' => 12000]);
        $newLay->delete();

        $kebijakan = \App\Models\KebijakanKompensasi::first();
        $oldBatas = $kebijakan->batas_maksimal;
        $this->put("/master/kompensasi/{$kebijakan->id}", [
            'jenis_kasus' => $kebijakan->jenis_kasus,
            'jenis_pakaian' => $kebijakan->jenis_pakaian,
            'faktor_pengali' => $kebijakan->faktor_pengali,
            'batas_maksimal' => 250000,
            'keterangan' => $kebijakan->keterangan,
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('kebijakan_kompensasis', ['id' => $kebijakan->id, 'batas_maksimal' => 250000]);
        $kebijakan->update(['batas_maksimal' => $oldBatas]);
    }

    public function test_laporan_kerusakan_tertukar_jumlah_barang_dan_heading_32px(): void
    {
        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin);

        // 1. Cek ukuran teks heading 32px
        $this->get('/proses-laundry')->assertSee('font-size: 32px', false);
        $this->get('/pengantaran')->assertSee('font-size: 32px', false);
        $this->get('/master/layanan')->assertSee('font-size: 32px', false);

        // 2. Cek dropdown jenis kasus, item pakaian otomatis (tanpa dropdown), & input angka nominal manual
        $this->get('/kompensasi')
            ->assertSee('<option value="Rusak">Rusak</option>', false)
            ->assertSee('<option value="Hilang">Hilang</option>', false)
            ->assertSee('<option value="Tertukar">Tertukar</option>', false)
            ->assertDontSee('id="modalDetailSelect"', false)
            ->assertSee('id="modalDetailDisplay"', false)
            ->assertSee('inputmode="numeric"', false);

        // 3. Cek simpan laporan dengan jenis kasus Tertukar, jumlah_barang, dan nominal manual
        $detail = \App\Models\DetailPakaian::first();
        $this->post('/kompensasi', [
            'transaksi_id' => $detail->transaksi_id,
            'detail_pakaian_id' => $detail->id,
            'jenis_kasus' => 'Tertukar',
            'jumlah_barang' => 2,
            'kompensasi_manual' => 45000,
            'deskripsi' => 'Tertukar 2 pcs dengan pelanggan lain',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('laporan_kerusakans', [
            'transaksi_id' => $detail->transaksi_id,
            'detail_pakaian_id' => $detail->id,
            'jenis_kasus' => 'Tertukar',
            'jumlah_barang' => 2,
            'nilai_kompensasi' => 45000,
            'status_persetujuan' => 'Perlu Persetujuan',
        ]);

        // 4. Cek halaman Nota Transaksi tidak memiliki tombol Kembali ke Daftar Transaksi, Rincian Tagihan & Pembayaran, & Catatan Pembayaran, serta Riwayat Status dropdown
        $this->get("/transaksi/{$detail->transaksi_id}")
            ->assertStatus(200)
            ->assertSee('Cetak Struk Nota')
            ->assertSee('id="collapseRiwayatStatus"', false)
            ->assertDontSee('Kembali ke Daftar Transaksi')
            ->assertDontSee('Rincian Tagihan &amp; Pembayaran', false)
            ->assertDontSee('Rincian Tagihan & Pembayaran', false)
            ->assertDontSee('Catatan Pembayaran');
    }

    public function test_login_manual_username_dan_hapus_akun_demo(): void
    {
        auth()->logout();

        // 1. Beranda tidak memiliki tombol ikon person di sebelah Login
        $this->get('/beranda')
            ->assertStatus(200)
            ->assertSee('Login')
            ->assertDontSee('title="Login Petugas"', false);

        // 2. Halaman login tidak memiliki Akun Demo Pengujian & punya toggle lihat password serta keterangan role
        $this->get('/login')
            ->assertStatus(200)
            ->assertDontSee('Akun Demo Pengujian')
            ->assertDontSee('Username atau Email')
            ->assertSee('Masukkan username')
            ->assertSee('Masuk sebagai: admin, kasir, produksi, atau kurir')
            ->assertSee('togglePasswordBtn', false);

        // 3. Login manual menggunakan username semua role dan password ("password")
        foreach (['admin', 'produksi', 'kurir', 'kasir'] as $roleUsername) {
            auth()->logout();
            $this->post('/login', [
                'email' => $roleUsername,
                'password' => 'password',
            ])->assertRedirect(route('dashboard'));
            $this->assertEquals($roleUsername, auth()->user()->role);
        }

        // 4. Dropdown akun tidak memiliki Ganti Akun Demo
        $this->get('/dashboard')
            ->assertStatus(200)
            ->assertDontSee('Ganti Akun Demo');
    }
}
