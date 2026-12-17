<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Pelanggan
        Schema::create('pelanggans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pelanggan')->unique();
            $table->string('nama');
            $table->string('no_hp');
            $table->text('alamat')->nullable();
            $table->boolean('fasilitas_bayar_setelah_ambil')->default(false);
            $table->timestamps();
        });

        // 2. Layanan
        Schema::create('layanans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_layanan')->unique();
            $table->string('nama_layanan');
            $table->enum('satuan_hitung', ['KG', 'PCS'])->default('KG'); // Sesuai Pertanyaan Desain 4
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        // 3. Tahap Proses (Tahap tiap layanan didefinisikan di sini - Pertanyaan Desain 3 & UC-07)
        Schema::create('tahap_proses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('layanan_id')->constrained('layanans')->cascadeOnDelete();
            $table->string('nama_tahap');
            $table->integer('urutan')->default(1);
            $table->timestamps();
        });

        // 4. Tingkat Kecepatan
        Schema::create('tingkat_kecepatans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kecepatan'); // Reguler, Kilat, Express
            $table->integer('durasi_jam')->default(48);
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });

        // 5. Tarif Layanan (Per layanan dan tingkat kecepatan - Pertanyaan Desain 4 & UC-02)
        Schema::create('tarif_layanans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('layanan_id')->constrained('layanans')->cascadeOnDelete();
            $table->foreignId('tingkat_kecepatan_id')->constrained('tingkat_kecepatans')->cascadeOnDelete();
            $table->decimal('tarif_per_satuan', 12, 2);
            $table->date('berlaku_sejak')->default(now());
            $table->timestamps();
        });

        // 6. Voucher (Pertanyaan Desain 5 & UC-03)
        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_voucher')->unique();
            $table->decimal('nilai', 12, 2);
            $table->date('masa_berlaku');
            $table->enum('status_penggunaan', ['Tersedia', 'Terpakai', 'Kedaluwarsa'])->default('Tersedia');
            $table->unsignedBigInteger('transaksi_id')->nullable();
            $table->timestamp('tanggal_dipakai')->nullable();
            $table->timestamps();
        });

        // 7. Kebijakan Kompensasi (UC-08)
        Schema::create('kebijakan_kompensasis', function (Blueprint $table) {
            $table->id();
            $table->enum('jenis_kasus', ['Rusak', 'Hilang']);
            $table->string('jenis_pakaian')->default('Semua');
            $table->decimal('faktor_pengali', 8, 2)->default(5.00); // 5x harga cuci atau persentase
            $table->decimal('batas_maksimal', 12, 2)->default(250000.00);
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });

        // 8. Transaksi Laundry (Header - Pertanyaan Desain 2, 3)
        Schema::create('transaksi_laundries', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_nota')->unique(); // e.g. NOTA-20261118-001
            $table->foreignId('pelanggan_id')->constrained('pelanggans');
            $table->foreignId('kasir_id')->constrained('users');
            $table->enum('jenis_penerimaan', ['langsung', 'antar-jemput'])->default('langsung');
            $table->dateTime('tanggal_terima');
            $table->dateTime('tanggal_selesai_estimasi')->nullable();
            $table->enum('status_proses', ['Diterima', 'Dicuci', 'Dikeringkan', 'Disetrika', 'Selesai', 'Dibatalkan'])->default('Diterima');
            $table->decimal('total_harga', 12, 2)->default(0);
            $table->foreignId('voucher_id')->nullable()->constrained('vouchers')->nullOnDelete();
            $table->decimal('diskon_voucher', 12, 2)->default(0);
            $table->decimal('total_setelah_diskon', 12, 2)->default(0);
            $table->decimal('total_kompensasi', 12, 2)->default(0);
            $table->decimal('total_dibayar', 12, 2)->default(0);
            $table->decimal('sisa_bayar', 12, 2)->default(0);
            $table->enum('status_pembayaran', ['Belum Bayar', 'Uang Muka', 'Lunas', 'Belum Lunas'])->default('Belum Bayar');
            $table->dateTime('tanggal_diambil')->nullable();
            $table->date('tanggal_jatuh_tempo')->nullable(); // Untuk pelanggan dengan fasilitas bayar setelah ambil
            $table->text('alasan_batal')->nullable();
            $table->decimal('biaya_proses_batal', 12, 2)->default(0);
            $table->decimal('uang_kembali_batal', 12, 2)->default(0);
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        // Update foreign key voucher -> transaksi_id jika diperlukan
        Schema::table('vouchers', function (Blueprint $table) {
            $table->foreign('transaksi_id')->references('id')->on('transaksi_laundries')->nullOnDelete();
        });

        // 9. Detail Pakaian (1 Transaksi ke Banyak Detail - Pertanyaan Desain 2)
        Schema::create('detail_pakaians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaksi_id')->constrained('transaksi_laundries')->cascadeOnDelete();
            $table->foreignId('layanan_id')->constrained('layanans');
            $table->foreignId('tingkat_kecepatan_id')->constrained('tingkat_kecepatans');
            $table->string('jenis_pakaian'); // Kemeja, Kaos, Celana, Selimut, Sepatu, dll.
            $table->string('nama_pakaian');
            $table->decimal('kuantitas_berat', 8, 2)->default(1); // KG atau PCS
            $table->decimal('kuantitas_awal', 8, 2)->nullable(); // Simpan riwayat jika timbang ulang
            $table->decimal('harga_satuan', 12, 2); // Snapshot harga saat transaksi (Pertanyaan Desain 2)
            $table->decimal('subtotal', 12, 2);
            $table->text('catatan_khusus')->nullable();
            $table->enum('kondisi', ['Normal', 'Rusak', 'Hilang'])->default('Normal'); // UC-08
            $table->text('alasan_timbang_ulang')->nullable(); // UC-05
            $table->timestamps();
        });

        // 10. Riwayat Status (Pertanyaan Desain 3 & UC-07)
        Schema::create('riwayat_statuses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaksi_id')->constrained('transaksi_laundries')->cascadeOnDelete();
            $table->string('status');
            $table->foreignId('user_id')->constrained('users'); // Petugas
            $table->dateTime('waktu');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        // 11. Pembayaran (Uang Muka, Pelunasan, Pengembalian - UC-04, UC-09, UC-10)
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaksi_id')->constrained('transaksi_laundries')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users'); // Kasir
            $table->enum('jenis_pembayaran', ['Uang Muka', 'Pelunasan', 'Pengembalian']);
            $table->decimal('jumlah', 12, 2);
            $table->string('metode_pembayaran')->default('Tunai'); // Tunai, Transfer, QRIS
            $table->dateTime('waktu_bayar');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        // 12. Laporan Kerusakan / Kehilangan (UC-08)
        Schema::create('laporan_kerusakans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaksi_id')->constrained('transaksi_laundries')->cascadeOnDelete();
            $table->foreignId('detail_pakaian_id')->constrained('detail_pakaians')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users'); // Pelapor (Produksi/Kasir)
            $table->enum('jenis_kasus', ['Rusak', 'Hilang']);
            $table->text('deskripsi');
            $table->decimal('nilai_kompensasi', 12, 2)->default(0);
            $table->enum('status_persetujuan', ['Disetujui', 'Perlu Persetujuan'])->default('Disetujui');
            $table->dateTime('tanggal_laporan');
            $table->timestamps();
        });

        // 13. Pengantaran (Pertanyaan Desain 6, 7 & UC-11)
        Schema::create('pengantarans', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_pengantaran')->unique(); // e.g. DEL-20261118-001
            $table->foreignId('kurir_id')->constrained('users');
            $table->date('tanggal');
            $table->enum('arah', ['jemput', 'antar'])->default('antar');
            $table->enum('status', ['Menunggu', 'Diambil', 'Dalam Perjalanan', 'Selesai'])->default('Menunggu');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        // 14. Detail Pengantaran (Class Asosiasi Many-to-Many - Pertanyaan Desain 6 & UC-11, UC-12, UC-13)
        Schema::create('detail_pengantarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengantaran_id')->constrained('pengantarans')->cascadeOnDelete();
            $table->foreignId('transaksi_id')->constrained('transaksi_laundries')->cascadeOnDelete();
            $table->enum('arah', ['jemput', 'antar'])->default('antar');
            $table->enum('status', ['Menunggu', 'Diambil', 'Dalam Perjalanan', 'Diterima', 'Gagal'])->default('Menunggu');
            $table->integer('percobaan_ke')->default(1);
            $table->text('alasan_gagal')->nullable();
            $table->boolean('jadwal_ulang')->default(false);
            $table->dateTime('waktu_diterima')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_pengantarans');
        Schema::dropIfExists('pengantarans');
        Schema::dropIfExists('laporan_kerusakans');
        Schema::dropIfExists('pembayarans');
        Schema::dropIfExists('riwayat_statuses');
        Schema::dropIfExists('detail_pakaians');
        Schema::table('vouchers', function (Blueprint $table) {
            $table->dropForeign(['transaksi_id']);
        });
        Schema::dropIfExists('transaksi_laundries');
        Schema::dropIfExists('kebijakan_kompensasis');
        Schema::dropIfExists('vouchers');
        Schema::dropIfExists('tarif_layanans');
        Schema::dropIfExists('tingkat_kecepatans');
        Schema::dropIfExists('tahap_proses');
        Schema::dropIfExists('layanans');
        Schema::dropIfExists('pelanggans');
    }
};
