<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CleanWash Laundry - Layanan Cuci Bersih & Wangi Kota Kediri</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --cream-bg: #f6f3eb;
            --ivory-card: #faf7f0;
            --pine-teal: #1a4f4f;
            --pine-dark: #143d3d;
            --sage-green: #e3f0e8;
            --sage-dark: #234d36;
            --border-warm: #ebe5d8;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background-color: #ffffff;
            color: #1e3636;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        /* TOP NAVBAR */
        .top-bar {
            background-color: var(--cream-bg);
            border-bottom: 1px solid var(--border-warm);
            padding: 14px 0;
        }

        .brand-logo {
            color: var(--pine-dark);
            font-weight: 800;
            font-size: 18px;
            line-height: 1.1;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .nav-center a {
            color: #2f4847;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            padding: 6px 12px;
            border-radius: 6px;
            transition: color 0.15s ease;
        }

        .nav-center a:hover {
            color: var(--pine-teal);
        }

        /* HERO SECTION */
        .hero-banner {
            position: relative;
            background: url('{{ asset("images/hero-laundry.jpg") }}') center center / cover no-repeat;
            min-height: 470px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 70px 20px 100px 20px;
        }

        .hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(16, 40, 40, 0.56) 0%, rgba(16, 40, 40, 0.42) 60%, rgba(16, 40, 40, 0.62) 100%);
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 720px;
            margin: 0 auto;
        }

        .hero-heading {
            font-size: 46px;
            font-weight: 800;
            color: #ffffff;
            line-height: 1.15;
            margin-bottom: 14px;
            text-shadow: 0 2px 12px rgba(0, 0, 0, 0.25);
        }

        .hero-sub {
            font-size: 15.5px;
            color: rgba(255, 255, 255, 0.92);
            max-width: 560px;
            margin: 0 auto 28px auto;
            line-height: 1.6;
        }

        .hero-search-pill {
            background: #ffffff;
            border-radius: 50px;
            padding: 6px 6px 6px 22px;
            display: flex;
            align-items: center;
            max-width: 560px;
            margin: 0 auto;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.18);
        }

        .hero-search-pill input {
            border: none;
            outline: none;
            flex: 1;
            font-size: 14.5px;
            color: #1e3636;
            background: transparent;
        }

        .hero-search-pill button {
            background-color: var(--pine-teal);
            color: #ffffff;
            border: none;
            border-radius: 50px;
            padding: 10px 24px;
            font-size: 14px;
            font-weight: 600;
            white-space: nowrap;
        }

        .hero-search-pill button:hover {
            background-color: var(--pine-dark);
        }

        /* FLOATING FEATURE BAR */
        .floating-bar-wrap {
            position: relative;
            z-index: 5;
            margin-top: -42px;
        }

        .floating-bar {
            background-color: var(--ivory-card);
            border: 1px solid var(--border-warm);
            border-radius: 18px;
            padding: 18px 26px;
            box-shadow: 0 10px 30px rgba(20, 61, 61, 0.08);
        }

        .feature-icon-circle {
            width: 36px;
            height: 36px;
            min-width: 36px;
            border-radius: 50%;
            background-color: var(--pine-dark);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
        }

        /* SHOWCASE & SERVICE CARDS */
        .showcase-img {
            width: 100%;
            height: 270px;
            object-fit: cover;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(20, 61, 61, 0.08);
        }

        .service-thumb-card {
            background: #ffffff;
            border: 1px solid var(--border-warm);
            border-radius: 16px;
            padding: 20px;
            height: 100%;
            box-shadow: 0 4px 16px rgba(20, 61, 61, 0.04);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .service-thumb-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 26px rgba(20, 61, 61, 0.08);
        }

        /* BOTTOM CREAM SECTION */
        .bottom-cream-section {
            background-color: var(--cream-bg);
            padding: 64px 0;
            border-top: 1px solid var(--border-warm);
        }

        /* STEP TIMELINE FOR TRACKING RESULT */
        .step-timeline {
            display: flex;
            justify-content: space-between;
            position: relative;
            margin: 24px 0;
        }

        .step-timeline::before {
            content: '';
            position: absolute;
            top: 18px;
            left: 5%;
            right: 5%;
            height: 3px;
            background: #e2e8f0;
            z-index: 1;
        }

        .step-item {
            position: relative;
            z-index: 2;
            text-align: center;
            flex: 1;
        }

        .step-icon-circle {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #ffffff;
            border: 3px solid #cbd5e1;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 6px auto;
            font-weight: 700;
            font-size: 13px;
            color: #64748b;
        }

        .step-item.active .step-icon-circle {
            background: var(--pine-teal);
            border-color: var(--pine-teal);
            color: #ffffff;
        }

        .step-item.completed .step-icon-circle {
            background: #16a34a;
            border-color: #16a34a;
            color: #ffffff;
        }

        .step-label {
            font-size: 12.5px;
            font-weight: 600;
            color: #64748b;
        }

        .step-item.active .step-label,
        .step-item.completed .step-label {
            color: var(--pine-dark);
        }

        @media (max-width: 768px) {
            .hero-heading { font-size: 32px; }
            .nav-center { display: none; }
        }
    </style>
</head>
<body>

    <!-- TOP NAVBAR -->
    <header class="top-bar">
        <div class="container d-flex justify-content-between align-items-center" style="max-width: 1120px;">
            <a href="{{ route('beranda') }}" class="brand-logo">
                <i class="bi bi-water fs-4" style="color: var(--pine-teal);"></i>
                <span>CLEANWASH<br><small class="fw-normal text-muted" style="font-size: 10px; letter-spacing: 1px;">LAUNDRY KEDIRI</small></span>
            </a>

            <nav class="nav-center d-none d-md-flex align-items-center gap-2">
                <a href="#beranda">Beranda</a>
                <a href="#layanan">Layanan & Tarif</a>
                <a href="#lacak">Lacak Cucian</a>
                <a href="#kontak">Kontak</a>
            </nav>

            <div class="d-flex align-items-center gap-2">
                @if (Auth::check())
                    <a href="{{ route('dashboard') }}" class="btn btn-sm text-white fw-semibold rounded-pill px-4 py-2" style="background-color: var(--pine-teal);">
                        <i class="bi bi-speedometer2 me-1"></i> Panel Petugas
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-sm text-white fw-semibold rounded-pill px-4 py-2" style="background-color: var(--pine-teal);">
                        Login
                    </a>
                @endif
            </div>
        </div>
    </header>

    <!-- HERO SECTION -->
    <section class="hero-banner" id="beranda">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <h1 class="hero-heading">Cuci Bersih, Rapi &<br>Wangi Tanpa Repot</h1>
            <p class="hero-sub">
                Layanan laundry higienis 1 mesin per pelanggan di Kota Kediri. Pantau status pengerjaan cucian Anda secara online kapan saja.
            </p>

            <form action="{{ route('beranda') }}#lacak" method="GET" class="hero-search-pill">
                <input type="text" name="nomor_nota" placeholder="Masukkan No. Nota (mis. CW-20261118-001) atau No. HP..." value="{{ $nomorNota }}" required>
                <button type="submit">Lacak Cucian</button>
            </form>
        </div>
    </section>

    <!-- FLOATING FEATURE BAR -->
    <div class="container floating-bar-wrap" style="max-width: 1060px;">
        <div class="floating-bar">
            <div class="row g-3 align-items-center">
                <div class="col-6 col-lg">
                    <div class="d-flex align-items-center gap-2">
                        <div class="feature-icon-circle"><i class="bi bi-droplet"></i></div>
                        <div>
                            <strong class="d-block" style="font-size: 13px; color: var(--pine-dark);">1 Mesin 1 Pelanggan</strong>
                            <small class="text-muted" style="font-size: 11.5px;">Cuci higienis terpisah</small>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg">
                    <div class="d-flex align-items-center gap-2">
                        <div class="feature-icon-circle"><i class="bi bi-truck"></i></div>
                        <div>
                            <strong class="d-block" style="font-size: 13px; color: var(--pine-dark);">Antar-Jemput Kediri</strong>
                            <small class="text-muted" style="font-size: 11.5px;">Ongkir flat Rp 5.000</small>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg">
                    <div class="d-flex align-items-center gap-2">
                        <div class="feature-icon-circle"><i class="bi bi-clock-history"></i></div>
                        <div>
                            <strong class="d-block" style="font-size: 13px; color: var(--pine-dark);">Reguler & Ekspres</strong>
                            <small class="text-muted" style="font-size: 11.5px;">Selesai tepat waktu</small>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg">
                    <div class="d-flex align-items-center gap-2">
                        <div class="feature-icon-circle"><i class="bi bi-search"></i></div>
                        <div>
                            <strong class="d-block" style="font-size: 13px; color: var(--pine-dark);">Pantau Real-Time</strong>
                            <small class="text-muted" style="font-size: 11.5px;">Cek status dari rumah</small>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-auto text-lg-end">
                    <a href="#layanan" class="btn text-white fw-semibold rounded-pill px-4 py-2" style="background-color: var(--pine-teal); font-size: 13.5px;">
                        Daftar Tarif
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- HASIL PELACAKAN (JIKA PELANGGAN MENCARI NOTA) -->
    @if ($searchPerformed)
        <section class="container my-5" id="lacak" style="max-width: 1060px;">
            @if ($trackedTransaksi)
                <div class="p-4 rounded-4 shadow-sm" style="background-color: var(--ivory-card); border: 1px solid var(--border-warm);">
                    <div class="d-flex flex-wrap justify-content-between align-items-center pb-3 border-bottom" style="border-color: var(--border-warm) !important;">
                        <div>
                            <span class="badge px-3 py-1 fw-semibold rounded-pill mb-1" style="background-color: var(--sage-green); color: var(--sage-dark);">Nota Ditemukan</span>
                            <h4 class="fw-bold mb-0" style="color: var(--pine-dark);">{{ $trackedTransaksi->nomor_nota }}</h4>
                            <small class="text-muted">Pelanggan: <strong>{{ $trackedTransaksi->pelanggan->nama }}</strong></small>
                        </div>
                        <div class="text-end mt-2 mt-sm-0">
                            <span class="d-block small text-muted">Status Saat Ini:</span>
                            <span class="badge fs-6 px-3 py-1 rounded-pill" style="background-color: var(--pine-teal); color: #ffffff;">
                                {{ $trackedTransaksi->status_proses }}
                            </span>
                        </div>
                    </div>

                    @php
                        $allStages = ['Diterima', 'Dicuci', 'Dikeringkan', 'Disetrika', 'Selesai'];
                        $currentIdx = array_search($trackedTransaksi->status_proses, $allStages);
                        if ($currentIdx === false && $trackedTransaksi->status_proses === 'Dibatalkan') {
                            $currentIdx = -1;
                        }
                    @endphp

                    <div class="step-timeline">
                        @foreach ($allStages as $idx => $stName)
                            @php
                                $isCompleted = ($currentIdx !== false && $idx < $currentIdx);
                                $isActive = ($currentIdx !== false && $idx === $currentIdx);
                                $itemClass = $isCompleted ? 'completed' : ($isActive ? 'active' : '');
                            @endphp
                            <div class="step-item {{ $itemClass }}">
                                <div class="step-icon-circle">
                                    @if ($isCompleted)
                                        <i class="bi bi-check-lg"></i>
                                    @else
                                        {{ $idx + 1 }}
                                    @endif
                                </div>
                                <div class="step-label">{{ $stName }}</div>
                            </div>
                        @endforeach
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="p-3 bg-white rounded-3 border" style="border-color: var(--border-warm) !important;">
                                <strong class="d-block mb-2" style="color: var(--pine-teal);">Informasi Pengerjaan</strong>
                                <table class="table table-sm table-borderless mb-0 small">
                                    <tr>
                                        <td class="text-muted" style="width: 40%;">Waktu Masuk</td>
                                        <td><strong>{{ $trackedTransaksi->tanggal_terima->format('d F Y, H:i') }} WIB</strong></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Estimasi Selesai</td>
                                        <td><strong>{{ $trackedTransaksi->tanggal_selesai_estimasi ? $trackedTransaksi->tanggal_selesai_estimasi->format('d F Y, H:i') . ' WIB' : 'Sedang Diproses' }}</strong></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Penerimaan</td>
                                        <td>{{ ucfirst($trackedTransaksi->jenis_penerimaan) }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 bg-white rounded-3 border" style="border-color: var(--border-warm) !important;">
                                <strong class="d-block mb-2" style="color: var(--pine-teal);">Rincian Tagihan</strong>
                                <table class="table table-sm table-borderless mb-0 small">
                                    <tr>
                                        <td class="text-muted" style="width: 40%;">Total Biaya</td>
                                        <td><strong>Rp {{ number_format($trackedTransaksi->total_setelah_diskon, 0, ',', '.') }}</strong></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Status Bayar</td>
                                        <td>
                                            @if ($trackedTransaksi->status_pembayaran === 'Lunas')
                                                <span class="badge bg-success rounded-pill">Lunas</span>
                                            @elseif ($trackedTransaksi->status_pembayaran === 'Uang Muka')
                                                <span class="badge bg-warning text-dark rounded-pill">Uang Muka (Sisa Rp {{ number_format($trackedTransaksi->sisa_bayar, 0, ',', '.') }})</span>
                                            @else
                                                <span class="badge bg-danger rounded-pill">Bayar Saat Ambil</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Daftar Cucian</td>
                                        <td>
                                            @foreach ($trackedTransaksi->detailPakaian as $item)
                                                <div>{{ $item->nama_pakaian }} ({{ $item->kuantitas_berat }} {{ $item->layanan->satuan_hitung }})</div>
                                            @endforeach
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="alert border-0 p-4 rounded-4 text-center" style="background-color: #fdeae6; color: #8f3a2c;">
                    <i class="bi bi-exclamation-circle fs-3 d-block mb-2"></i>
                    <h5 class="fw-bold mb-1">Nomor Nota atau HP Tidak Ditemukan</h5>
                    <p class="mb-0 small">
                        Pastikan nomor nota yang Anda masukkan sesuai dengan struk (contoh: <code>CW-20261118-001</code>).
                    </p>
                </div>
            @endif
        </section>
    @else
        <div id="lacak"></div>
    @endif

    <!-- WHITE SECTION: SHOWCASE + 3-COLUMN PACKAGES -->
    <section class="container py-5 my-3" id="layanan" style="max-width: 1060px;">
        <!-- TOP SPLIT: IMAGE LEFT, TEXT RIGHT -->
        <div class="row g-4 align-items-center mb-5">
            <div class="col-md-5">
                <img src="{{ asset('images/laundry-showcase.jpg') }}" alt="Perawatan Pakaian CleanWash" class="showcase-img">
            </div>
            <div class="col-md-7 ps-md-4">
                <h2 class="fw-bold mb-3" style="color: var(--pine-dark); font-size: 30px; line-height: 1.25;">
                    Perawatan Pakaian Higienis &amp; Terpercaya
                </h2>
                <p class="text-muted mb-0" style="font-size: 15px; line-height: 1.7;">
                    Setiap cucian pelanggan diproses secara terpisah menggunakan 1 mesin per nota dengan deterjen dan pewangi ramah serat kain. Mulai dari pakaian harian hingga bedcover, kami pastikan bersih maksimal, rapi, dan siap pakai tepat waktu.
                </p>
            </div>
        </div>

        <!-- BOTTOM GRID: PAKET LAYANAN & TARIF -->
        <div class="row g-4">
            @foreach ($layanans as $lay)
                <div class="col-md-4">
                    <div class="service-thumb-card d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h5 class="fw-bold mb-0" style="color: var(--pine-dark);">{{ $lay->nama_layanan }}</h5>
                                <span class="badge" style="background-color: var(--sage-green); color: var(--sage-dark);">Per {{ $lay->satuan_hitung }}</span>
                            </div>
                            <p class="text-muted small mb-3">{{ $lay->deskripsi }}</p>
                        </div>
                        <div class="pt-2 border-top" style="border-color: var(--border-warm) !important;">
                            @foreach ($lay->tarifLayanan as $tl)
                                <div class="d-flex justify-content-between align-items-center small py-1">
                                    <span class="text-muted">{{ $tl->tingkatKecepatan->nama_kecepatan }} ({{ $tl->tingkatKecepatan->durasi_jam }} Jam)</span>
                                    <strong style="color: var(--pine-teal);">Rp {{ number_format($tl->tarif_per_satuan, 0, ',', '.') }}</strong>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- BOTTOM CREAM SECTION: DELIVERY & OUTLET INFO -->
    <section class="bottom-cream-section" id="kontak">
        <div class="container" style="max-width: 1060px;">
            <div class="row g-4 align-items-center">
                <div class="col-md-5">
                    <img src="{{ asset('images/laundry-delivery.jpg') }}" alt="Layanan Antar Jemput CleanWash Kediri" class="showcase-img">
                </div>
                <div class="col-md-7 ps-md-4">
                    <h2 class="fw-bold mb-3" style="color: var(--pine-dark); font-size: 30px; line-height: 1.25;">
                        Layanan Antar-Jemput<br>Khusus Wilayah Kediri
                    </h2>
                    <p class="text-muted mb-4" style="font-size: 15px; line-height: 1.7;">
                        Tidak sempat ke outlet? Kurir kami siap mengantar cucian bersih Anda langsung ke alamat tujuan di Kota dan Kabupaten Kediri dengan tarif flat Rp 5.000. Outlet kami buka setiap hari pukul 07.00 &ndash; 21.00 WIB di Mojoroto, Kota Kediri.
                    </p>
                    <a href="#beranda" class="btn text-white fw-semibold rounded-pill px-4 py-2" style="background-color: var(--pine-teal); font-size: 14px;">
                        Lacak Cucian Sekarang
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="py-4 bg-white border-top" style="border-color: var(--border-warm) !important;">
        <div class="container d-flex flex-wrap justify-content-between align-items-center small text-muted" style="max-width: 1060px;">
            <span>&copy; {{ date('Y') }} <strong>CleanWash Laundry</strong> &ndash; Kota Kediri</span>
            <span>WhatsApp: 0812-3456-7890 &bull; Jl. Veteran No. 18, Mojoroto, Kediri</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
