<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Pelanggan;
use App\Models\Layanan;
use App\Models\TahapProses;
use App\Models\TingkatKecepatan;
use App\Models\TarifLayanan;
use App\Models\Voucher;
use App\Models\KebijakanKompensasi;
use App\Models\TransaksiLaundry;
use App\Models\DetailPakaian;
use App\Models\RiwayatStatus;
use App\Models\Pembayaran;
use App\Models\LaporanKerusakan;
use App\Models\Pengantaran;
use App\Models\DetailPengantaran;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Users
        $admin = User::create([
            'name' => 'Budi Pengelola (Admin)',
            'email' => 'admin@cleanwash.com',
            'role' => 'admin',
            'no_hp' => '081122334455',
            'password' => Hash::make('password'),
        ]);

        $kasir = User::create([
            'name' => 'Siti Kasir',
            'email' => 'kasir@cleanwash.com',
            'role' => 'kasir',
            'no_hp' => '082233445566',
            'password' => Hash::make('password'),
        ]);

        $produksi = User::create([
            'name' => 'Rian Produksi',
            'email' => 'produksi@cleanwash.com',
            'role' => 'produksi',
            'no_hp' => '083344556677',
            'password' => Hash::make('password'),
        ]);

        $kurir = User::create([
            'name' => 'Doni Kurir',
            'email' => 'kurir@cleanwash.com',
            'role' => 'kurir',
            'no_hp' => '084455667788',
            'password' => Hash::make('password'),
        ]);

        // 2. Pelanggan (Termasuk data mahasiswi Zoya)
        $p1 = Pelanggan::create([
            'kode_pelanggan' => 'CUST-001',
            'nama' => 'Zoya Candara Arimbi',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Pahlawan No. 45, Mojoroto, Kota Kediri',
            'fasilitas_bayar_setelah_ambil' => true,
        ]);

        $p2 = Pelanggan::create([
            'kode_pelanggan' => 'CUST-002',
            'nama' => 'Ahmad Fauzi',
            'no_hp' => '081398765432',
            'alamat' => 'Jl. Dhoho No. 12, Kota Kediri',
            'fasilitas_bayar_setelah_ambil' => false,
        ]);

        $p3 = Pelanggan::create([
            'kode_pelanggan' => 'CUST-003',
            'nama' => 'Anita Rahmawati',
            'no_hp' => '081512344321',
            'alamat' => 'Perum Griya Indah Blok B2, Kediri',
            'fasilitas_bayar_setelah_ambil' => true,
        ]);

        $p4 = Pelanggan::create([
            'kode_pelanggan' => 'CUST-004',
            'nama' => 'Bima Prakoso',
            'no_hp' => '085712398765',
            'alamat' => 'Jl. Veteran No. 8, Kediri',
            'fasilitas_bayar_setelah_ambil' => false,
        ]);

        // 3. Layanan & Tahap Proses (Sesuai Pertanyaan Desain 3 & 4)
        // Cuci Komplit (KG) - tahap lengkap
        $lKomplit = Layanan::create([
            'kode_layanan' => 'L-CKP',
            'nama_layanan' => 'Cuci Komplit (Cuci + Kering + Setrika)',
            'satuan_hitung' => 'KG',
            'deskripsi' => 'Pencucian pakaian menyeluruh, dikeringkan, dan disetrika rapi wangi.',
        ]);
        foreach (['Diterima', 'Dicuci', 'Dikeringkan', 'Disetrika', 'Selesai'] as $idx => $tahap) {
            TahapProses::create(['layanan_id' => $lKomplit->id, 'nama_tahap' => $tahap, 'urutan' => $idx + 1]);
        }

        // Cuci Kering (KG) - tanpa setrika
        $lKering = Layanan::create([
            'kode_layanan' => 'L-CKR',
            'nama_layanan' => 'Cuci Kering Lipat',
            'satuan_hitung' => 'KG',
            'deskripsi' => 'Pencucian pakaian dan pengeringan mesin lalu dilipat rapi.',
        ]);
        foreach (['Diterima', 'Dicuci', 'Dikeringkan', 'Selesai'] as $idx => $tahap) {
            TahapProses::create(['layanan_id' => $lKering->id, 'nama_tahap' => $tahap, 'urutan' => $idx + 1]);
        }

        // Setrika Saja (KG)
        $lSetrika = Layanan::create([
            'kode_layanan' => 'L-STR',
            'nama_layanan' => 'Setrika Saja (Steam Iron)',
            'satuan_hitung' => 'KG',
            'deskripsi' => 'Penyetrikaan uap rapi untuk pakaian yang sudah dicuci sendiri.',
        ]);
        foreach (['Diterima', 'Disetrika', 'Selesai'] as $idx => $tahap) {
            TahapProses::create(['layanan_id' => $lSetrika->id, 'nama_tahap' => $tahap, 'urutan' => $idx + 1]);
        }

        // Cuci Sepatu (PCS) - Contoh di dokumen UTS: TIDAK memiliki tahap Disetrika!
        $lSepatu = Layanan::create([
            'kode_layanan' => 'L-SPT',
            'nama_layanan' => 'Cuci Sepatu Premium',
            'satuan_hitung' => 'PCS',
            'deskripsi' => 'Deep cleaning sepatu sneakers, kulit, atau canvas (tidak disetrika).',
        ]);
        foreach (['Diterima', 'Dicuci', 'Dikeringkan', 'Selesai'] as $idx => $tahap) {
            TahapProses::create(['layanan_id' => $lSepatu->id, 'nama_tahap' => $tahap, 'urutan' => $idx + 1]);
        }

        // Bedcover / Selimut (PCS)
        $lBedcover = Layanan::create([
            'kode_layanan' => 'L-BDC',
            'nama_layanan' => 'Cuci Bedcover & Selimut Tebal',
            'satuan_hitung' => 'PCS',
            'deskripsi' => 'Pencucian higienis antibakteri bedcover ukuran single/king.',
        ]);
        foreach (['Diterima', 'Dicuci', 'Dikeringkan', 'Disetrika', 'Selesai'] as $idx => $tahap) {
            TahapProses::create(['layanan_id' => $lBedcover->id, 'nama_tahap' => $tahap, 'urutan' => $idx + 1]);
        }

        // 4. Tingkat Kecepatan
        $kReguler = TingkatKecepatan::create(['nama_kecepatan' => 'Reguler', 'durasi_jam' => 48, 'keterangan' => 'Proses 2 Hari']);
        $kKilat = TingkatKecepatan::create(['nama_kecepatan' => 'Kilat', 'durasi_jam' => 24, 'keterangan' => 'Proses 1 Hari (24 Jam)']);
        $kExpress = TingkatKecepatan::create(['nama_kecepatan' => 'Express', 'durasi_jam' => 6, 'keterangan' => 'Proses Super Cepat 6 Jam']);

        // 5. Tarif Layanan (Sesuai Pertanyaan Desain 4 & UC-02)
        $tarifs = [
            // Cuci Komplit (KG)
            [$lKomplit->id, $kReguler->id, 7000],
            [$lKomplit->id, $kKilat->id, 10000],
            [$lKomplit->id, $kExpress->id, 15000],
            // Cuci Kering (KG)
            [$lKering->id, $kReguler->id, 5000],
            [$lKering->id, $kKilat->id, 8000],
            [$lKering->id, $kExpress->id, 12000],
            // Setrika Saja (KG)
            [$lSetrika->id, $kReguler->id, 4000],
            [$lSetrika->id, $kKilat->id, 6000],
            [$lSetrika->id, $kExpress->id, 9000],
            // Cuci Sepatu (PCS)
            [$lSepatu->id, $kReguler->id, 25000],
            [$lSepatu->id, $kKilat->id, 35000],
            [$lSepatu->id, $kExpress->id, 50000],
            // Bedcover (PCS)
            [$lBedcover->id, $kReguler->id, 20000],
            [$lBedcover->id, $kKilat->id, 30000],
            [$lBedcover->id, $kExpress->id, 45000],
        ];

        foreach ($tarifs as [$layananId, $kecepatanId, $tarif]) {
            TarifLayanan::create([
                'layanan_id' => $layananId,
                'tingkat_kecepatan_id' => $kecepatanId,
                'tarif_per_satuan' => $tarif,
                'berlaku_sejak' => now()->subMonths(6)->toDateString(),
            ]);
        }

        // 6. Voucher (Sesuai Pertanyaan Desain 5 & UC-03)
        $v1 = Voucher::create([
            'nomor_voucher' => 'BERSIH10K',
            'nilai' => 10000,
            'masa_berlaku' => now()->addMonths(3)->toDateString(),
            'status_penggunaan' => 'Tersedia',
        ]);

        $v2 = Voucher::create([
            'nomor_voucher' => 'DISKON20K',
            'nilai' => 20000,
            'masa_berlaku' => now()->addMonths(3)->toDateString(),
            'status_penggunaan' => 'Tersedia',
        ]);

        $v3 = Voucher::create([
            'nomor_voucher' => 'EXPIRED5K',
            'nilai' => 5000,
            'masa_berlaku' => now()->subDays(10)->toDateString(),
            'status_penggunaan' => 'Kedaluwarsa', // Untuk uji skenario alternatif
        ]);

        $v4 = Voucher::create([
            'nomor_voucher' => 'SUDAHPAKAI',
            'nilai' => 10000,
            'masa_berlaku' => now()->addMonths(1)->toDateString(),
            'status_penggunaan' => 'Terpakai', // Untuk uji skenario alternatif
        ]);

        // 7. Kebijakan Kompensasi (UC-08)
        KebijakanKompensasi::create([
            'jenis_kasus' => 'Rusak',
            'jenis_pakaian' => 'Semua',
            'faktor_pengali' => 5.00, // 5x harga cuci satuan
            'batas_maksimal' => 150000,
            'keterangan' => 'Ganti rugi pakaian rusak standar 5x tarif cuci (maks Rp 150.000)',
        ]);

        KebijakanKompensasi::create([
            'jenis_kasus' => 'Hilang',
            'jenis_pakaian' => 'Semua',
            'faktor_pengali' => 10.00, // 10x harga cuci satuan
            'batas_maksimal' => 300000,
            'keterangan' => 'Ganti rugi pakaian hilang standar 10x tarif cuci (maks Rp 300.000)',
        ]);

        KebijakanKompensasi::create([
            'jenis_kasus' => 'Rusak',
            'jenis_pakaian' => 'Sepatu',
            'faktor_pengali' => 4.00,
            'batas_maksimal' => 250000,
            'keterangan' => 'Kompensasi kerusakan cuci sepatu premium (maks Rp 250.000)',
        ]);

        // 8. CONTOH TRANSAKSI AWAL UNTUK MENDUKUNG SELURUH USE CASE

        // Transaksi 1: Baru diterima, ada Uang Muka (UC-01, UC-02, UC-04)
        $t1 = TransaksiLaundry::create([
            'nomor_nota' => 'CW-20261118-001',
            'pelanggan_id' => $p1->id,
            'kasir_id' => $kasir->id,
            'jenis_penerimaan' => 'langsung',
            'tanggal_terima' => now()->subHours(3),
            'tanggal_selesai_estimasi' => now()->addHours(45),
            'status_proses' => 'Diterima',
            'total_harga' => 35000,
            'voucher_id' => null,
            'diskon_voucher' => 0,
            'total_setelah_diskon' => 35000,
            'total_kompensasi' => 0,
            'total_dibayar' => 15000,
            'sisa_bayar' => 20000,
            'status_pembayaran' => 'Uang Muka',
            'catatan' => 'Pakaian kantor, jangan dicampur pemutih',
        ]);
        DetailPakaian::create([
            'transaksi_id' => $t1->id,
            'layanan_id' => $lKomplit->id,
            'tingkat_kecepatan_id' => $kReguler->id,
            'jenis_pakaian' => 'Kemeja & Celana Katun',
            'nama_pakaian' => 'Kemeja Putih dan Celana Bahan',
            'kuantitas_berat' => 5.0,
            'kuantitas_awal' => 5.0,
            'harga_satuan' => 7000,
            'subtotal' => 35000,
            'catatan_khusus' => 'Kerah kemeja ekstra bersih',
            'kondisi' => 'Normal',
        ]);
        RiwayatStatus::create([
            'transaksi_id' => $t1->id,
            'status' => 'Diterima',
            'user_id' => $kasir->id,
            'waktu' => now()->subHours(3),
            'keterangan' => 'Pakaian diterima di kasir',
        ]);
        Pembayaran::create([
            'transaksi_id' => $t1->id,
            'user_id' => $kasir->id,
            'jenis_pembayaran' => 'Uang Muka',
            'jumlah' => 15000,
            'metode_pembayaran' => 'Tunai',
            'waktu_bayar' => now()->subHours(3),
            'catatan' => 'Uang muka awal',
        ]);

        // Transaksi 2: Sedang Dicuci (UC-07)
        $t2 = TransaksiLaundry::create([
            'nomor_nota' => 'CW-20261118-002',
            'pelanggan_id' => $p2->id,
            'kasir_id' => $kasir->id,
            'jenis_penerimaan' => 'antar-jemput',
            'tanggal_terima' => now()->subHours(8),
            'tanggal_selesai_estimasi' => now()->addHours(16),
            'status_proses' => 'Dicuci',
            'total_harga' => 30000,
            'voucher_id' => null,
            'diskon_voucher' => 0,
            'total_setelah_diskon' => 30000,
            'total_kompensasi' => 0,
            'total_dibayar' => 0,
            'sisa_bayar' => 30000,
            'status_pembayaran' => 'Belum Bayar',
            'catatan' => 'Layanan Kilat 24 Jam',
        ]);
        DetailPakaian::create([
            'transaksi_id' => $t2->id,
            'layanan_id' => $lKomplit->id,
            'tingkat_kecepatan_id' => $kKilat->id,
            'jenis_pakaian' => 'Pakaian Harian Campur',
            'nama_pakaian' => 'Kaos dan Celana Pendek',
            'kuantitas_berat' => 3.0,
            'kuantitas_awal' => 3.0,
            'harga_satuan' => 10000,
            'subtotal' => 30000,
            'catatan_khusus' => 'Warna merah hati dipisah',
            'kondisi' => 'Normal',
        ]);
        RiwayatStatus::create([
            'transaksi_id' => $t2->id,
            'status' => 'Diterima',
            'user_id' => $kasir->id,
            'waktu' => now()->subHours(8),
            'keterangan' => 'Pakaian diterima',
        ]);
        RiwayatStatus::create([
            'transaksi_id' => $t2->id,
            'status' => 'Dicuci',
            'user_id' => $produksi->id,
            'waktu' => now()->subHours(2),
            'keterangan' => 'Sedang dalam mesin cuci #02',
        ]);

        // Transaksi 3: Layanan Sepatu (Tidak ada Disetrika) -> Siap Selesai (Analisis Q3)
        $t3 = TransaksiLaundry::create([
            'nomor_nota' => 'CW-20261118-003',
            'pelanggan_id' => $p3->id,
            'kasir_id' => $kasir->id,
            'jenis_penerimaan' => 'langsung',
            'tanggal_terima' => now()->subDay(),
            'tanggal_selesai_estimasi' => now()->subHours(2),
            'status_proses' => 'Dikeringkan',
            'total_harga' => 50000,
            'voucher_id' => null,
            'diskon_voucher' => 0,
            'total_setelah_diskon' => 50000,
            'total_kompensasi' => 0,
            'total_dibayar' => 50000,
            'sisa_bayar' => 0,
            'status_pembayaran' => 'Lunas',
            'catatan' => 'Sneakers Nike Air Max 2 pasang',
        ]);
        DetailPakaian::create([
            'transaksi_id' => $t3->id,
            'layanan_id' => $lSepatu->id,
            'tingkat_kecepatan_id' => $kReguler->id,
            'jenis_pakaian' => 'Sepatu',
            'nama_pakaian' => 'Nike Air Max Putih & Converse Hitam',
            'kuantitas_berat' => 2.0, // PCS
            'kuantitas_awal' => 2.0,
            'harga_satuan' => 25000,
            'subtotal' => 50000,
            'catatan_khusus' => 'Bahan suede di samping sepatu',
            'kondisi' => 'Normal',
        ]);
        RiwayatStatus::create(['transaksi_id' => $t3->id, 'status' => 'Diterima', 'user_id' => $kasir->id, 'waktu' => now()->subDay(), 'keterangan' => 'Diterima di kasir']);
        RiwayatStatus::create(['transaksi_id' => $t3->id, 'status' => 'Dicuci', 'user_id' => $produksi->id, 'waktu' => now()->subHours(18), 'keterangan' => 'Cuci manual sneaker']);
        RiwayatStatus::create(['transaksi_id' => $t3->id, 'status' => 'Dikeringkan', 'user_id' => $produksi->id, 'waktu' => now()->subHours(5), 'keterangan' => 'Pengeringan UV shoe dryer']);
        Pembayaran::create([
            'transaksi_id' => $t3->id,
            'user_id' => $kasir->id,
            'jenis_pembayaran' => 'Pelunasan',
            'jumlah' => 50000,
            'metode_pembayaran' => 'QRIS',
            'waktu_bayar' => now()->subDay(),
            'catatan' => 'Lunas di awal lewat QRIS',
        ]);

        // Transaksi 4: Selesai, Belum Lunas - Siap Uji Pelunasan & Pengambilan (UC-09)
        $t4 = TransaksiLaundry::create([
            'nomor_nota' => 'CW-20261118-004',
            'pelanggan_id' => $p4->id,
            'kasir_id' => $kasir->id,
            'jenis_penerimaan' => 'langsung',
            'tanggal_terima' => now()->subDays(2),
            'tanggal_selesai_estimasi' => now()->subHours(4),
            'status_proses' => 'Selesai',
            'total_harga' => 42000,
            'voucher_id' => null,
            'diskon_voucher' => 0,
            'total_setelah_diskon' => 42000,
            'total_kompensasi' => 0,
            'total_dibayar' => 0,
            'sisa_bayar' => 42000,
            'status_pembayaran' => 'Belum Bayar',
            'catatan' => 'Pakaian selesai di rak A-03',
        ]);
        DetailPakaian::create([
            'transaksi_id' => $t4->id,
            'layanan_id' => $lKomplit->id,
            'tingkat_kecepatan_id' => $kReguler->id,
            'jenis_pakaian' => 'Pakaian Campur',
            'nama_pakaian' => 'Pakaian Harian',
            'kuantitas_berat' => 6.0,
            'kuantitas_awal' => 6.0,
            'harga_satuan' => 7000,
            'subtotal' => 42000,
            'catatan_khusus' => 'Packing plastik gantung',
            'kondisi' => 'Normal',
        ]);
        RiwayatStatus::create(['transaksi_id' => $t4->id, 'status' => 'Diterima', 'user_id' => $kasir->id, 'waktu' => now()->subDays(2), 'keterangan' => 'Diterima']);
        RiwayatStatus::create(['transaksi_id' => $t4->id, 'status' => 'Dicuci', 'user_id' => $produksi->id, 'waktu' => now()->subDays(1), 'keterangan' => 'Selesai cuci']);
        RiwayatStatus::create(['transaksi_id' => $t4->id, 'status' => 'Dikeringkan', 'user_id' => $produksi->id, 'waktu' => now()->subHours(12), 'keterangan' => 'Selesai kering']);
        RiwayatStatus::create(['transaksi_id' => $t4->id, 'status' => 'Disetrika', 'user_id' => $produksi->id, 'waktu' => now()->subHours(6), 'keterangan' => 'Selesai setrika']);
        RiwayatStatus::create(['transaksi_id' => $t4->id, 'status' => 'Selesai', 'user_id' => $produksi->id, 'waktu' => now()->subHours(2), 'keterangan' => 'Pakaian siap diambil di kasir']);

        // Transaksi 5: Antar-Jemput Selesai -> Siap Dijadwalkan Pengantaran (UC-11)
        $t5 = TransaksiLaundry::create([
            'nomor_nota' => 'CW-20261118-005',
            'pelanggan_id' => $p1->id,
            'kasir_id' => $kasir->id,
            'jenis_penerimaan' => 'antar-jemput',
            'tanggal_terima' => now()->subDays(2),
            'tanggal_selesai_estimasi' => now()->subHours(1),
            'status_proses' => 'Selesai',
            'total_harga' => 28000,
            'voucher_id' => null,
            'diskon_voucher' => 0,
            'total_setelah_diskon' => 28000,
            'total_kompensasi' => 0,
            'total_dibayar' => 28000,
            'sisa_bayar' => 0,
            'status_pembayaran' => 'Lunas',
            'catatan' => 'Minta diantar sore hari ke alamat Mojoroto',
        ]);
        DetailPakaian::create([
            'transaksi_id' => $t5->id,
            'layanan_id' => $lKomplit->id,
            'tingkat_kecepatan_id' => $kReguler->id,
            'jenis_pakaian' => 'Pakaian Kerja',
            'nama_pakaian' => 'Kemeja & Celana Formal',
            'kuantitas_berat' => 4.0,
            'kuantitas_awal' => 4.0,
            'harga_satuan' => 7000,
            'subtotal' => 28000,
            'catatan_khusus' => null,
            'kondisi' => 'Normal',
        ]);
        RiwayatStatus::create(['transaksi_id' => $t5->id, 'status' => 'Diterima', 'user_id' => $kasir->id, 'waktu' => now()->subDays(2), 'keterangan' => 'Diterima']);
        RiwayatStatus::create(['transaksi_id' => $t5->id, 'status' => 'Selesai', 'user_id' => $produksi->id, 'waktu' => now()->subHours(1), 'keterangan' => 'Siap diantar']);
        Pembayaran::create([
            'transaksi_id' => $t5->id,
            'user_id' => $kasir->id,
            'jenis_pembayaran' => 'Pelunasan',
            'jumlah' => 28000,
            'metode_pembayaran' => 'Transfer',
            'waktu_bayar' => now()->subDays(2),
            'catatan' => 'Transfer BCA',
        ]);

        // Transaksi 6 & 7: Pengantaran Sedang Berjalan & Pengantaran Gagal untuk Uji UC-12 & UC-13
        $t6 = TransaksiLaundry::create([
            'nomor_nota' => 'CW-20261118-006',
            'pelanggan_id' => $p3->id,
            'kasir_id' => $kasir->id,
            'jenis_penerimaan' => 'antar-jemput',
            'tanggal_terima' => now()->subDays(2),
            'status_proses' => 'Selesai',
            'total_harga' => 40000,
            'total_setelah_diskon' => 40000,
            'total_dibayar' => 40000,
            'sisa_bayar' => 0,
            'status_pembayaran' => 'Lunas',
            'catatan' => 'Bedcover',
        ]);
        DetailPakaian::create([
            'transaksi_id' => $t6->id,
            'layanan_id' => $lBedcover->id,
            'tingkat_kecepatan_id' => $kReguler->id,
            'jenis_pakaian' => 'Bedcover',
            'nama_pakaian' => 'Bedcover King Size',
            'kuantitas_berat' => 2.0,
            'kuantitas_awal' => 2.0,
            'harga_satuan' => 20000,
            'subtotal' => 40000,
            'kondisi' => 'Normal',
        ]);
        RiwayatStatus::create(['transaksi_id' => $t6->id, 'status' => 'Selesai', 'user_id' => $produksi->id, 'waktu' => now()->subHours(3), 'keterangan' => 'Siap diantar']);

        $t7 = TransaksiLaundry::create([
            'nomor_nota' => 'CW-20261118-007',
            'pelanggan_id' => $p2->id,
            'kasir_id' => $kasir->id,
            'jenis_penerimaan' => 'antar-jemput',
            'tanggal_terima' => now()->subDays(3),
            'status_proses' => 'Selesai',
            'total_harga' => 21000,
            'total_setelah_diskon' => 21000,
            'total_dibayar' => 21000,
            'sisa_bayar' => 0,
            'status_pembayaran' => 'Lunas',
            'catatan' => 'Antar kembali',
        ]);
        DetailPakaian::create([
            'transaksi_id' => $t7->id,
            'layanan_id' => $lKomplit->id,
            'tingkat_kecepatan_id' => $kReguler->id,
            'jenis_pakaian' => 'Pakaian',
            'nama_pakaian' => 'Kemeja & Celana',
            'kuantitas_berat' => 3.0,
            'harga_satuan' => 7000,
            'subtotal' => 21000,
            'kondisi' => 'Normal',
        ]);
        RiwayatStatus::create(['transaksi_id' => $t7->id, 'status' => 'Selesai', 'user_id' => $produksi->id, 'waktu' => now()->subDays(1), 'keterangan' => 'Siap diantar']);

        // Data Pengantaran (1 Pengantaran membawa 2 transaksi pelanggan berbeda - Q7)
        $pengantaran1 = Pengantaran::create([
            'nomor_pengantaran' => 'DEL-20261118-001',
            'kurir_id' => $kurir->id,
            'tanggal' => now()->toDateString(),
            'arah' => 'antar',
            'status' => 'Dalam Perjalanan',
            'catatan' => 'Rute Area Mojoroto dan sekitarnya',
        ]);

        DetailPengantaran::create([
            'pengantaran_id' => $pengantaran1->id,
            'transaksi_id' => $t6->id,
            'arah' => 'antar',
            'status' => 'Dalam Perjalanan',
            'percobaan_ke' => 1,
        ]);

        // Detail t7 pengantaran gagal (rumah kosong) -> siap dijadwalkan ulang oleh kasir (UC-13)!
        DetailPengantaran::create([
            'pengantaran_id' => $pengantaran1->id,
            'transaksi_id' => $t7->id,
            'arah' => 'antar',
            'status' => 'Gagal',
            'percobaan_ke' => 1,
            'alasan_gagal' => 'Pelanggan sedang tidak berada di rumah (pagar terkunci)',
            'jadwal_ulang' => true,
        ]);

        // Transaksi 8: Ada contoh Laporan Kerusakan & Kompensasi yang memotong tagihan (UC-08)
        $t8 = TransaksiLaundry::create([
            'nomor_nota' => 'CW-20261118-008',
            'pelanggan_id' => $p4->id,
            'kasir_id' => $kasir->id,
            'jenis_penerimaan' => 'langsung',
            'tanggal_terima' => now()->subDays(2),
            'status_proses' => 'Dicuci',
            'total_harga' => 50000,
            'voucher_id' => null,
            'diskon_voucher' => 0,
            'total_setelah_diskon' => 50000,
            'total_kompensasi' => 35000, // Kompensasi dihitung otomatis 5x tarif cuci 7000 = 35.000
            'total_dibayar' => 0,
            'sisa_bayar' => 15000, // 50.000 - 35.000 = 15.000
            'status_pembayaran' => 'Belum Bayar',
            'catatan' => 'Ditemukan robek pada kain kemeja saat dicuci',
        ]);
        $dp8 = DetailPakaian::create([
            'transaksi_id' => $t8->id,
            'layanan_id' => $lKomplit->id,
            'tingkat_kecepatan_id' => $kReguler->id,
            'jenis_pakaian' => 'Kemeja',
            'nama_pakaian' => 'Kemeja Sutra Biru',
            'kuantitas_berat' => 1.0,
            'harga_satuan' => 7000,
            'subtotal' => 7000,
            'kondisi' => 'Rusak',
            'catatan_khusus' => 'Ada robekan kecil di lengan kiri',
        ]);
        DetailPakaian::create([
            'transaksi_id' => $t8->id,
            'layanan_id' => $lKomplit->id,
            'tingkat_kecepatan_id' => $kReguler->id,
            'jenis_pakaian' => 'Celana Jeans',
            'nama_pakaian' => 'Celana Jeans Denim',
            'kuantitas_berat' => 6.14,
            'harga_satuan' => 7000,
            'subtotal' => 43000,
            'kondisi' => 'Normal',
        ]);
        RiwayatStatus::create(['transaksi_id' => $t8->id, 'status' => 'Diterima', 'user_id' => $kasir->id, 'waktu' => now()->subDays(2), 'keterangan' => 'Diterima']);
        RiwayatStatus::create(['transaksi_id' => $t8->id, 'status' => 'Dicuci', 'user_id' => $produksi->id, 'waktu' => now()->subHours(6), 'keterangan' => 'Ditemukan pakaian robek saat pencucian']);
        LaporanKerusakan::create([
            'transaksi_id' => $t8->id,
            'detail_pakaian_id' => $dp8->id,
            'user_id' => $produksi->id,
            'jenis_kasus' => 'Rusak',
            'deskripsi' => 'Robekan pada lengan jahitan saat proses pencucian halus.',
            'nilai_kompensasi' => 35000,
            'status_persetujuan' => 'Disetujui',
            'tanggal_laporan' => now()->subHours(5),
        ]);
    }
}
