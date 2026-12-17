# CleanWash Laundry Berbasis Web (Laravel)

Proyek Aplikasi Web Sistem Informasi Laundry dikembangkan sebagai tindak lanjut tugas Ujian Tengah Semester (UTS) mata kuliah **Sistem Informasi**.

---

### Identitas Pengembang & Laporan UTS
- **Nama Mahasiswa:** Zoya Candara Arimbi
- **NIM / Kelas:** 243107030050 / 3C
- **Program Studi:** D3 Manajemen Informatika
- **Institusi:** PSDKU Politeknik Negeri Malang di Kota Kediri (2026)
- **Dosen Pengampu:** Bonifacius Vicky Indriyono, S.Kom., M.Kom.

---

## Ringkasan Pemetaan Analisis Desain UTS ke Aplikasi

### 1. 8 Analisis Keputusan Desain Sistem
1. **Pelanggan sebagai Aktor & Entity:**
   - Sebagai Aktor eksternal (sekunder) pada transaksi, pelunasan, voucher, dan pengambilan pakaian.
   - Sebagai Entity pada model `Pelanggan` (tabel `pelanggans`) yang menyimpan identitas, nomor HP, alamat antar-jemput, dan status `fasilitas_bayar_setelah_ambil`.
2. **Pemisahan TransaksiLaundry (Header) & DetailPakaian (1-ke-Banyak):**
   - Transaksi header (`transaksi_laundries`) dan detail pakaian (`detail_pakaians`).
   - Menyimpan `harga_satuan` sebagai snapshot saat transaksi agar tidak terpengaruh fluktuasi perubahan tarif layanan di kemudian hari.
3. **Status Proses Laundry & Tahap Dinamis:**
   - Status saat ini bertipe enumerasi (`Diterima`, `Dicuci`, `Dikeringkan`, `Disetrika`, `Selesai`, `Dibatalkan`).
   - Riwayat audit trail tersimpan pada class `RiwayatStatus` (`riwayat_statuses`).
   - Tahap tiap layanan dikonfigurasi melalui class `TahapProses` (`tahap_proses`), memungkinkan layanan seperti **Cuci Sepatu secara otomatis melewati tahap Disetrika**.
4. **Pembedaan Satuan Berat & Jumlah:**
   - Kolom `satuan_hitung` (`KG` atau `PCS`) pada model `Layanan`.
   - Mengalikan kuantitas dengan tarif per unit dari class `TarifLayanan` (kombinasi layanan & tingkat kecepatan: Reguler, Kilat, Express).
5. **Pemodelan Class Voucher:**
   - Class `Voucher` (`vouchers`) dengan relasi 0..1 ke 0..1 terhadap transaksi.
   - Validasi status penggunaan (`Tersedia`, `Terpakai`, `Kedaluwarsa`) dan masa aktif.
6. **Hubungan Many-to-Many Transaksi dengan Pengantaran:**
   - Class asosiasi `DetailPengantaran` (`detail_pengantarans`) dengan atribut arah, status, percobaanKe, alasanGagal, jadwalUlang, dan waktuDiterima.
7. **Satu Pengantaran Memuat Banyak Transaksi:**
   - Class `Pengantaran` (`pengantarans`) dapat membawa pakaian dari beberapa pelanggan sekaligus oleh satu Kurir.
8. **Penanganan 9 Kondisi Khusus Operasional:**
   - Seluruh 9 kondisi khusus telah diimplementasikan lengkap (Timbang Ulang UC-05, Ubah Layanan UC-06, Voucher Kedaluwarsa UC-03, Pakaian Rusak & Hilang UC-08, Bayar Tempo UC-09, Pengantaran Gagal & Jadwal Ulang UC-12 & UC-13, Pembatalan Transaksi UC-10, Snapshot Tarif UC-02).

---

## Pemetaan 13 Use Case
- **UC-01:** Mencatat Transaksi Laundry (No Nota otomatis, pilih pelanggan/tambah baru, jenis antar/langsung, tanggal terima)
- **UC-02 (include):** Hitung Harga (per satuan KG/PCS dan kecepatan)
- **UC-03 (extend):** Gunakan Voucher Diskon (validasi tanggal & status sekali pakai)
- **UC-04 (extend):** Bayar Uang Muka (validasi tidak melebihi tagihan & catat sisa bayar)
- **UC-05:** Timbang Ulang Pakaian (update kuantitas, simpan riwayat berat awal, hitung ulang selisih tagihan/kelebihan bayar)
- **UC-06:** Ubah Layanan (validasi tahapan yang belum terlewati, penyesuaian tarif)
- **UC-07:** Ubah Status Proses (Diterima &rarr; Dicuci &rarr; Dikeringkan &rarr; Disetrika &rarr; Selesai)
- **UC-08:** Buat Laporan Kerusakan/Kehilangan (hitung kompensasi otomatis kebijakan & pemotongan langsung sisa bayar)
- **UC-09:** Pelunasan dan Pengambilan Pakaian (serah terima, pelunasan sisa bayar, serta fasilitas tempo 'Bayar Setelah Ambil')
- **UC-10:** Batalkan Transaksi (cek status: uang muka kembali penuh jika belum dicuci; penanggungan biaya proses jika sudah berjalan)
- **UC-11:** Jadwalkan Pengantaran (multi-transaksi, validasi alamat & status selesai)
- **UC-12:** Update Status Pengantaran (Kurir: Menunggu &rarr; Diambil &rarr; Dalam Perjalanan &rarr; Diterima / Lapor Gagal)
- **UC-13 (extend):** Jadwalkan Ulang Pengantaran (jadwalkan ulang percobaan ke-n+1, maks 3 kali)

---

## Akun Demo & Fitur Quick Role Switcher
Sistem dilengkapi fitur **Quick Role Switcher** di bagian atas navbar, memungkinkan penguji berganti peran seketika:
- **Petugas Kasir:** `kasir@cleanwash.com` (password: `password`)
- **Petugas Produksi:** `produksi@cleanwash.com` (password: `password`)
- **Kurir:** `kurir@cleanwash.com` (password: `password`)
- **Admin / Pengelola:** `admin@cleanwash.com` (password: `password`)

---

## Menjalankan Aplikasi
1. Buka terminal di direktori proyek:
   ```bash
   php artisan serve
   ```
2. Buka peramban (browser) di: `http://localhost:8000`
3. Kunjungi menu **Dokumen UTS & UML** pada bilah navigasi untuk melihat laporan lengkap pemetaan tugas UTS ke kode.
