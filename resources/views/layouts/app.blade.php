<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Informasi Laundry') - CleanWash</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --sidebar-width: 260px;
            --sidebar-bg: #143d3d;
            --sidebar-brand-bg: #0e3030;
            --sidebar-color: #d1e5e0;
            --sidebar-hover-bg: #1d4d4d;
            --sidebar-active-bg: #276262;
            --topbar-height: 64px;
            --primary-color: #1a4f4f;
            --primary-hover: #123d3d;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background-color: #f6f4ee;
            color: #1e3636;
            font-size: 15px;
            line-height: 1.5;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        /* SIDEBAR STYLING - LITHE FOREST TEAL & WARM IVORY */
        #sidebar-wrapper {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            width: var(--sidebar-width);
            background-color: var(--sidebar-bg);
            z-index: 1040;
            display: flex;
            flex-direction: column;
            transition: transform 0.25s ease-in-out;
            box-shadow: 2px 0 12px rgba(20, 61, 61, 0.2);
        }

        .sidebar-brand {
            min-height: 72px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 16px 12px 20px;
            background-color: var(--sidebar-brand-bg);
            border-bottom: 1px solid #1a4a4a;
            color: #ffffff;
            text-decoration: none;
        }

        .sidebar-brand:hover {
            color: #ffffff;
        }

        .sidebar-brand button:hover {
            background-color: #1d4d4d;
        }

        .sidebar-nav {
            flex: 1;
            overflow-y: auto;
            padding: 14px 0;
        }

        .nav-header {
            padding: 14px 22px 6px 22px;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #8fb9b0;
            font-weight: 700;
        }

        .sidebar-nav .nav-link {
            color: var(--sidebar-color);
            padding: 10px 16px;
            margin: 3px 12px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            font-size: 14.5px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.15s ease;
        }

        .sidebar-nav .nav-link i {
            font-size: 18px;
            width: 24px;
            text-align: center;
            margin-right: 12px;
            color: #a3cdc3;
            transition: color 0.15s ease;
        }

        .sidebar-nav .nav-link:hover {
            color: #ffffff;
            background-color: var(--sidebar-hover-bg);
        }

        .sidebar-nav .nav-link:hover i {
            color: #ffffff;
        }

        .sidebar-nav .nav-link.active {
            color: #ffffff;
            background-color: var(--sidebar-active-bg);
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        }

        .sidebar-nav .nav-link.active i {
            color: #ffffff;
        }

        /* MAIN CONTENT & TOPBAR */
        #content-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.25s ease-in-out;
            font-size: 16px;
        }

        .top-navbar {
            height: var(--topbar-height);
            background-color: #ffffff;
            border-bottom: 1px solid #ebe5d8;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
            position: sticky;
            top: 0;
            z-index: 1020;
            font-size: 16px;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.02);
        }

        .main-content {
            flex: 1;
            padding: 24px;
            font-size: 16px;
        }

        .footer {
            background-color: #ffffff;
            border-top: 1px solid #ebe5d8;
            padding: 16px 24px;
            color: #5d7572;
            font-size: 14px;
        }

        /* CARD & COMPONENT STYLING (ORGANIC WARM PASTEL) */
        .page-header {
            margin-bottom: 22px;
        }

        .page-header h5 {
            font-size: 23px;
            font-weight: 700;
            color: #143d3d;
            font-family: Georgia, "Times New Roman", serif;
        }

        .card {
            border: 1px solid #ebe5d8;
            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(20, 61, 61, 0.03);
            background-color: #ffffff;
        }

        .hover-shadow {
            transition: all 0.2s ease;
        }

        .hover-shadow:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(20, 61, 61, 0.07) !important;
            border-color: #d8cfbe;
        }

        .card-header {
            background-color: #ffffff;
            border-bottom: 1px solid #f2ede2;
            font-weight: 700;
            font-size: 16.5px;
            padding: 15px 20px;
            color: #143d3d;
        }

        .card-body {
            padding: 20px;
        }

        .table {
            font-size: 15px;
            color: #143d3d;
            border-color: #dbe8e0;
        }

        .table th {
            background-color: #e3f0e8 !important;
            color: #143d3d !important;
            font-weight: 700;
            font-size: 14.5px;
            border-bottom: 2px solid #b8dac7 !important;
            padding: 12px 16px;
            text-align: center;
            vertical-align: middle;
        }

        .table td {
            padding: 12px 16px;
            font-size: 15px;
            border-bottom: 1px solid #edf4ef;
            text-align: center;
            vertical-align: middle;
        }

        .table-hover tbody tr:hover {
            background-color: #f1f8f4 !important;
        }

        .table-sm th, .table-sm td {
            padding: 8px 12px;
            font-size: 14.5px;
        }

        .btn {
            font-size: 15px;
            border-radius: 8px;
            padding: 8px 18px;
            font-weight: 500;
        }

        .btn-sm {
            font-size: 14px;
            padding: 5px 14px;
            border-radius: 6px;
        }

        .btn-primary {
            background-color: #1a4f4f;
            border-color: #1a4f4f;
            color: #ffffff;
        }

        .btn-primary:hover {
            background-color: #123d3d;
            border-color: #123d3d;
            color: #ffffff;
        }

        .btn-outline-primary {
            color: #1a4f4f;
            border-color: #1a4f4f;
        }

        .btn-outline-primary:hover {
            background-color: #1a4f4f;
            border-color: #1a4f4f;
            color: #ffffff;
        }

        .form-control, .form-select {
            font-size: 15px;
            padding: 8px 12px;
            border-radius: 8px;
            border-color: #d8cfbe;
            background-color: #ffffff;
        }

        .form-control:focus, .form-select:focus {
            border-color: #276262;
            box-shadow: 0 0 0 3px rgba(26, 79, 79, 0.15);
        }

        .form-control-sm, .form-select-sm {
            font-size: 14px;
            padding: 5px 10px;
            border-radius: 6px;
        }

        .form-label {
            font-size: 15px;
            font-weight: 600;
            margin-bottom: 5px;
            color: #143d3d;
        }

        .badge {
            font-size: 12.5px;
            font-weight: 600;
            padding: 5px 10px;
            border-radius: 8px;
        }

        .small, small {
            font-size: 14px;
        }

        .alert {
            font-size: 15px;
            border-radius: 10px;
        }

        .modal-title {
            font-size: 18px;
        }

        /* RESPONSIVE & DESKTOP TOGGLE */
        @media (min-width: 992px) {
            body.sidebar-toggled #sidebar-wrapper {
                transform: translateX(-100%);
            }
            body.sidebar-toggled #content-wrapper {
                margin-left: 0;
            }
            .topbar-sidebar-toggle {
                display: none !important;
            }
            body.sidebar-toggled .topbar-sidebar-toggle {
                display: inline-flex !important;
            }
        }

        @media (max-width: 991.98px) {
            #sidebar-wrapper {
                transform: translateX(-100%);
            }
            #content-wrapper {
                margin-left: 0;
            }
            body.sidebar-toggled #sidebar-wrapper {
                transform: translateX(0);
            }
            body.sidebar-toggled #content-wrapper {
                margin-left: 0;
            }
            .topbar-sidebar-toggle {
                display: inline-flex !important;
            }
            .sidebar-overlay {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background-color: rgba(0,0,0,0.5);
                z-index: 1030;
            }
            body.sidebar-toggled .sidebar-overlay {
                display: block;
            }
        }
    </style>
    @yield('styles')
</head>
<body>

@php
    $userRole = Auth::user()->role ?? 'admin';
    $siapAmbilSidebarCount = in_array($userRole, ['admin', 'kasir']) 
        ? \App\Models\TransaksiLaundry::where('status_proses', 'Selesai')->whereNull('tanggal_diambil')->count() 
        : 0;
    $brandRoute = match($userRole) {
        'kurir' => route('pengantaran.kurir'),
        'produksi' => route('proses.index'),
        default => route('dashboard'),
    };
@endphp

@if ($userRole !== 'kurir')
    <!-- OVERLAY UNTUK MOBILE -->
    <div class="sidebar-overlay" onclick="toggleSidebar()"></div>

    <!-- SIDEBAR NAVIGASI (GAYA ADMIN KAMPUS KLASIK) -->
    <aside id="sidebar-wrapper">
        <div class="sidebar-brand">
            <a href="{{ $brandRoute }}" class="d-flex align-items-center text-decoration-none">
                <i class="bi bi-water me-2" style="font-size: 32px; color: #a3cdc3 !important; line-height: 1;"></i>
                <div>
                    <strong class="d-block text-white" style="font-size: 21px; font-weight: 800; line-height: 1.1; letter-spacing: 0.5px;">CleanWash</strong>
                    <small style="color: #a3cdc3; font-size: 13.5px; font-weight: 500;">Laundry Management</small>
                </div>
            </a>
            <button class="btn btn-outline-secondary btn-sm border-0 text-white-50 p-1" type="button" onclick="toggleSidebar()" title="Sembunyikan / Buka Sidebar">
                <i class="bi bi-list fs-3" style="color: #a3cdc3 !important;"></i>
            </button>
        </div>

        <!-- MENU ITEMS -->
        <div class="sidebar-nav">
            @if (!in_array($userRole, ['kurir', 'produksi']))
                <div class="nav-header">Menu Utama</div>
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                @if (in_array($userRole, ['admin', 'kasir']))
                    <a href="{{ route('transaksi.index') }}" class="nav-link {{ request()->routeIs('transaksi.*') ? 'active' : '' }}">
                        <i class="bi bi-receipt"></i> Data Transaksi
                    </a>
                @endif
            @endif

            <div class="nav-header">Operasional</div>
            @if (in_array($userRole, ['admin', 'produksi']))
                <a href="{{ route('proses.index') }}" class="nav-link {{ request()->routeIs('proses.*') ? 'active' : '' }}">
                    <i class="bi bi-hourglass-split"></i> Antrean Cuci
                </a>
            @endif

            @if (in_array($userRole, ['admin', 'kasir']))
                <a href="{{ route('pelunasan.index') }}" class="nav-link d-flex justify-content-between align-items-center {{ request()->routeIs('pelunasan.*') ? 'active' : '' }}">
                    <span><i class="bi bi-cash-stack"></i> Pelunasan & Ambil</span>
                    @if ($siapAmbilSidebarCount > 0)
                        <span class="badge bg-warning text-dark fw-bold rounded-pill" style="font-size: 11px;">{{ $siapAmbilSidebarCount }}</span>
                    @endif
                </a>
            @endif

            @if (in_array($userRole, ['admin', 'kurir']))
                <a href="{{ $userRole === 'kurir' ? route('pengantaran.kurir') : route('pengantaran.index') }}" class="nav-link {{ request()->routeIs('pengantaran.*') ? 'active' : '' }}">
                    <i class="bi bi-truck"></i> Pengantaran Kurir
                </a>
            @endif

            @if (in_array($userRole, ['admin', 'kasir', 'produksi']))
                <a href="{{ route('kompensasi.index') }}" class="nav-link {{ request()->routeIs('kompensasi.*') ? 'active' : '' }}">
                    <i class="bi bi-shield-exclamation"></i> Laporan Kerusakan
                </a>
            @endif

            @if (in_array($userRole, ['admin', 'kasir']))
                <div class="nav-header">Master Data</div>
                <a href="{{ route('master.pelanggan') }}" class="nav-link {{ request()->routeIs('master.pelanggan') ? 'active' : '' }}">
                    <i class="bi bi-people"></i> Data Pelanggan
                </a>
                @if ($userRole === 'admin')
                    <a href="{{ route('master.layanan') }}" class="nav-link {{ request()->routeIs('master.layanan') ? 'active' : '' }}">
                        <i class="bi bi-tags"></i> Layanan & Tarif
                    </a>
                @endif
            @endif
        </div>
    </aside>
@endif

    <!-- CONTENT WRAPPER -->
    <div id="content-wrapper" style="{{ $userRole === 'kurir' ? 'margin-left: 0 !important;' : '' }}">
        <!-- TOP NAVBAR -->
        <header class="top-navbar">
            <div class="d-flex align-items-center gap-2">
                @if ($userRole === 'kurir')
                    <a href="{{ route('pengantaran.kurir') }}" class="d-flex align-items-center text-decoration-none">
                        <i class="bi bi-water me-2" style="font-size: 26px; color: #1a4f4f; line-height: 1;"></i>
                        <div>
                            <strong class="d-block" style="font-size: 18px; font-weight: 800; line-height: 1.1; color: #143d3d;">CleanWash</strong>
                            <small style="color: #5d7572; font-size: 12px; font-weight: 500;">Kurir Pengantaran</small>
                        </div>
                    </a>
                @else
                    <button class="btn btn-outline-secondary btn-sm border-0 topbar-sidebar-toggle" type="button" onclick="toggleSidebar()" title="Buka Sidebar">
                        <i class="bi bi-list fs-4"></i>
                    </button>
                @endif
            </div>

            <div class="d-flex align-items-center gap-3">
                @if (in_array($userRole, ['admin', 'kasir']))
                    @php
                        $notifCount = \App\Models\TransaksiLaundry::where('status_proses', 'Selesai')->whereNull('tanggal_diambil')->count();
                        $notifItems = \App\Models\TransaksiLaundry::with('pelanggan')->where('status_proses', 'Selesai')->whereNull('tanggal_diambil')->latest()->take(5)->get();
                    @endphp
                    <!-- NOTIFIKASI CUCIAN SELESAI SIAP AMBIL -->
                    <div class="dropdown">
                        <button class="btn btn-light position-relative p-2 rounded-circle shadow-sm border" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Pemberitahuan Kasir: Cucian Selesai" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; background-color: #ffffff;">
                            <i class="bi bi-bell-fill fs-5" style="color: {{ $notifCount > 0 ? '#10b981' : '#64748b' }};"></i>
                            @if ($notifCount > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 10px; padding: 4px 6px;">
                                    {{ $notifCount }}
                                    <span class="visually-hidden">cucian siap diambil</span>
                                </span>
                            @endif
                        </button>
                        <div class="dropdown-menu dropdown-menu-end shadow-lg p-0" style="width: 320px; border-radius: 14px; border: 1px solid #ebe5d8; overflow: hidden;">
                            <div class="p-3 text-white d-flex justify-content-between align-items-center" style="background-color: #1a4f4f;">
                                <div class="fw-bold" style="font-size: 14.5px;">
                                    <i class="bi bi-bell me-1"></i> Pemberitahuan Kasir
                                </div>
                                <span class="badge bg-white text-dark fw-semibold" style="font-size: 11px;">
                                    {{ $notifCount }} Siap Diambil
                                </span>
                            </div>
                            <div class="p-2" style="max-height: 280px; overflow-y: auto;">
                                @forelse ($notifItems as $ni)
                                    <a href="{{ route('pelunasan.index', ['nomor_nota' => $ni->nomor_nota]) }}" class="d-block p-2 text-decoration-none rounded-2 mb-1" style="color: #143d3d; border-bottom: 1px solid #f1f5f9;">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <strong style="font-size: 13px; color: #1a4f4f;">{{ $ni->nomor_nota }}</strong>
                                            <span class="badge bg-success" style="font-size: 10px;">Selesai</span>
                                        </div>
                                        <div class="small text-muted">{{ $ni->pelanggan->nama }} &bull; Sisa: Rp {{ number_format($ni->sisa_bayar, 0, ',', '.') }}</div>
                                    </a>
                                @empty
                                    <div class="text-center py-4 text-muted small">
                                        <i class="bi bi-check-circle fs-3 d-block mb-1 text-success"></i>
                                        Belum ada cucian yang siap diambil.
                                    </div>
                                @endforelse
                            </div>
                            @if ($notifCount > 0)
                                <div class="p-2 bg-light text-center border-top">
                                    <a href="{{ route('pelunasan.index') }}" class="btn btn-sm w-100 fw-semibold text-white" style="background-color: #1a4f4f; font-size: 12.5px;">
                                        Buka Pelunasan & Serah Terima &rarr;
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- USER DROPDOWN & DEMO SWITCHER -->
                <div class="dropdown">
                    <button class="btn btn-outline-secondary dropdown-toggle d-flex align-items-center gap-2 py-1 px-3" type="button" data-bs-toggle="dropdown" style="font-size: 14.5px;">
                        <i class="bi bi-person-circle fs-5"></i>
                        <span>{{ Auth::user()->name }}</span>
                        <span class="badge bg-secondary text-uppercase ms-1" style="font-size: 11px;">{{ Auth::user()->role }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="min-width: 250px; font-size: 14px;">
                        <li class="px-3 py-2 bg-light border-bottom">
                            <strong class="d-block">{{ Auth::user()->name }}</strong>
                            <small class="text-muted">{{ Auth::user()->email }}</small><br>
                            <span class="badge bg-primary text-uppercase mt-1" style="font-size: 11px;">Role: {{ Auth::user()->role }}</span>
                        </li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger py-2">
                                    <i class="bi bi-box-arrow-right me-1"></i> Keluar (Logout)
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- MAIN PAGE CONTENT -->
        <main class="main-content">
            <!-- NOTIFIKASI FLOATING TOAST (TAMPIL BEBERAPA DETIK) -->
            @if (session('success') || session('error') || session('warning') || session('info'))
                <div id="flash-toast-box" class="shadow-sm" style="position: fixed; top: 24px; left: 50%; transform: translateX(-50%); z-index: 9999; min-width: 320px; max-width: 520px; background: #ffffff; border-radius: 12px; border: 1px solid rgba(0,0,0,0.08); padding: 12px 18px; display: flex; align-items: center; justify-content: space-between; gap: 14px; box-shadow: 0 10px 30px rgba(0,0,0,0.12) !important; transition: opacity 0.35s ease, transform 0.35s ease;">
                    <div class="d-flex align-items-center gap-3">
                        @if (session('success'))
                            <div style="width: 34px; height: 34px; min-width: 34px; border-radius: 50%; background: #e6f4ea; color: #16a34a; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                                <i class="bi bi-check2"></i>
                            </div>
                            <div style="font-size: 14px; font-weight: 600; color: #143d3d;">
                                {{ session('success') }}
                            </div>
                        @elseif (session('error'))
                            <div style="width: 34px; height: 34px; min-width: 34px; border-radius: 50%; background: #fee2e2; color: #dc2626; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                                <i class="bi bi-exclamation-triangle"></i>
                            </div>
                            <div style="font-size: 14px; font-weight: 600; color: #991b1b;">
                                {{ session('error') }}
                            </div>
                        @elseif (session('warning'))
                            <div style="width: 34px; height: 34px; min-width: 34px; border-radius: 50%; background: #fef3c7; color: #d97706; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                                <i class="bi bi-exclamation-circle"></i>
                            </div>
                            <div style="font-size: 14px; font-weight: 600; color: #92400e;">
                                {{ session('warning') }}
                            </div>
                        @elseif (session('info'))
                            <div style="width: 34px; height: 34px; min-width: 34px; border-radius: 50%; background: #e0f2fe; color: #0284c7; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                                <i class="bi bi-info-circle"></i>
                            </div>
                            <div style="font-size: 14px; font-weight: 600; color: #075985;">
                                {{ session('info') }}
                            </div>
                        @endif
                    </div>
                    <button type="button" class="btn-close" style="font-size: 11px; margin-left: 8px;" onclick="closeFlashToast()" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSidebar() {
            document.body.classList.toggle('sidebar-toggled');
        }

        function closeFlashToast() {
            const toast = document.getElementById('flash-toast-box');
            if (toast) {
                toast.style.opacity = '0';
                toast.style.transform = 'translateX(-50%) translateY(-15px)';
                setTimeout(() => toast.remove(), 350);
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const toast = document.getElementById('flash-toast-box');
            if (toast) {
                setTimeout(closeFlashToast, 3500); // Tampil 3.5 detik lalu hilang otomatis
            }
        });
    </script>
    @yield('scripts')
</body>
</html>
