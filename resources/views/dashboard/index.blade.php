@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
@php
    $role = Auth::user()->role ?? 'admin';
    $totalActive = max(1, $stats['transaksi_aktif'] + $stats['transaksi_selesai']);
@endphp

<!-- HEADER DASHBOARD UTAMA (GAYA GAMBAR 1 - LITHE) -->
<div class="page-header d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div>
        <h3 class="mb-0 fw-bold" style="font-size: 32px; color: #143d3d; font-family: Georgia, 'Times New Roman', serif;">
            Dashboard Operasional
        </h3>
    </div>
    @if ($role === 'produksi')
        <div class="mt-2 mt-sm-0 d-flex gap-2">
            <a href="{{ route('proses.index') }}" class="btn btn-primary px-3 py-2 fw-semibold shadow-sm" style="background-color: #1a4f4f; border-color: #1a4f4f; border-radius: 8px;">
                <i class="bi bi-hourglass-split me-1"></i> Buka Antrean Produksi
            </a>
        </div>
    @elseif ($role === 'kurir')
        <div class="mt-2 mt-sm-0 d-flex gap-2">
            <a href="{{ route('pengantaran.kurir') }}" class="btn btn-primary px-3 py-2 fw-semibold shadow-sm" style="background-color: #1a4f4f; border-color: #1a4f4f; border-radius: 8px;">
                <i class="bi bi-truck me-1"></i> Pengantaran Saya
            </a>
        </div>
    @endif
</div>

<!-- 4 KARTU STATISTIK PASTEL (PERSIS GAMBAR 1 - LITHE) -->
<div class="row g-3 mb-4">
    <!-- KARTU 1: SAGE GREEN (ACTIVE PROJECTS) -->
    <div class="col-xl-3 col-sm-6">
        <div class="card h-100 border-0 shadow-sm p-2" style="background-color: #e3f0e8; border-radius: 16px;">
            <div class="card-body p-3">
                <div class="mb-2">
                    <span class="small fw-bold text-uppercase" style="color: #234d36; letter-spacing: 0.5px;">Cucian Diproses</span>
                </div>
                <div class="fs-1 fw-bold my-1" style="color: #143d3d; font-family: Georgia, serif;">{{ $stats['transaksi_aktif'] }}</div>
                <small style="color: #2e6244; font-weight: 500;">
                    Sedang antre cuci / setrika
                </small>
            </div>
        </div>
    </div>

    <!-- KARTU 2: CORAL / PEACH (OPEN TASKS) -->
    <div class="col-xl-3 col-sm-6">
        <div class="card h-100 border-0 shadow-sm p-2" style="background-color: #fdeae6; border-radius: 16px;">
            <div class="card-body p-3">
                <div class="mb-2">
                    <span class="small fw-bold text-uppercase" style="color: #8f3a2c; letter-spacing: 0.5px;">Cucian Selesai</span>
                </div>
                <div class="fs-1 fw-bold my-1" style="color: #72271c; font-family: Georgia, serif;">{{ $stats['transaksi_selesai'] }}</div>
                <small style="color: #8f3a2c; font-weight: 500;">
                    Siap diambil atau diantar
                </small>
            </div>
        </div>
    </div>

    <!-- KARTU 3: SOFT LAVENDER (TEAM CAPACITY) -->
    <div class="col-xl-3 col-sm-6">
        <div class="card h-100 border-0 shadow-sm p-2" style="background-color: #eeeaf8; border-radius: 16px;">
            <div class="card-body p-3">
                <div class="mb-2">
                    <span class="small fw-bold text-uppercase" style="color: #4c4273; letter-spacing: 0.5px;">Total Pemasukan</span>
                </div>
                <div class="fs-3 fw-bold my-1" style="color: #3b325c; font-family: Georgia, serif;">Rp {{ number_format($stats['total_pendapatan'], 0, ',', '.') }}</div>
                <small style="color: #5c5285; font-weight: 500;">
                    Kas masuk dari DP & pelunasan
                </small>
            </div>
        </div>
    </div>

    <!-- KARTU 4: WARM BUTTERCUP / HONEY (COMPLETED THIS WEEK) -->
    <div class="col-xl-3 col-sm-6">
        <div class="card h-100 border-0 shadow-sm p-2" style="background-color: #fdf1d6; border-radius: 16px;">
            <div class="card-body p-3">
                <div class="mb-2">
                    <span class="small fw-bold text-uppercase" style="color: #7c5617; letter-spacing: 0.5px;">Tagihan Belum Lunas</span>
                </div>
                <div class="fs-3 fw-bold my-1" style="color: #63430c; font-family: Georgia, serif;">Rp {{ number_format($stats['total_piutang'], 0, ',', '.') }}</div>
                <small style="color: #8c6721; font-weight: 500;">
                    Dilunasi saat serah terima
                </small>
            </div>
        </div>
    </div>
</div>

<!-- BARIS 1: PROGRES TAHAPAN CUCIAN (WORKFLOW PIPELINE) -->
<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm" style="border-radius: 16px;">
            <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center" style="border-bottom: 1px solid #f2ede2;">
                <span class="fw-bold" style="font-size: 16.5px; color: #143d3d;">
                    Pengerjaan Cucian
                </span>
                @if (in_array($role, ['admin', 'produksi']))
                    <a href="{{ route('proses.index') }}" class="small text-decoration-none fw-semibold" style="color: #1a4f4f;">
                        Buka Antrean Produksi &rarr;
                    </a>
                @endif
            </div>
            <div class="card-body p-4">
                @php
                    $stages = [
                        [
                            'step' => '1',
                            'title' => 'Menunggu Cuci',
                            'count' => $statusCounts['Diterima'],
                            'icon' => 'bi-inbox-fill',
                            'color' => '#475569',
                            'bg' => '#f1f5f9',
                            'border' => '#e2e8f0',
                            'bar' => '#64748b'
                        ],
                        [
                            'step' => '2',
                            'title' => 'Sedang Dicuci',
                            'count' => $statusCounts['Dicuci'],
                            'icon' => 'bi-water',
                            'color' => '#0369a1',
                            'bg' => '#e0f2fe',
                            'border' => '#bae6fd',
                            'bar' => '#0284c7'
                        ],
                        [
                            'step' => '3',
                            'title' => 'Pengeringan',
                            'count' => $statusCounts['Dikeringkan'],
                            'icon' => 'bi-sun-fill',
                            'color' => '#b45309',
                            'bg' => '#fef3c7',
                            'border' => '#fde68a',
                            'bar' => '#d97706'
                        ],
                        [
                            'step' => '4',
                            'title' => 'Penyetrikaan',
                            'count' => $statusCounts['Disetrika'],
                            'icon' => 'bi-magic',
                            'color' => '#0f766e',
                            'bg' => '#ccfbf1',
                            'border' => '#99f6e4',
                            'bar' => '#0d9488'
                        ],
                        [
                            'step' => '5',
                            'title' => 'Siap Diambil',
                            'count' => $statusCounts['Selesai'],
                            'icon' => 'bi-bag-check-fill',
                            'color' => '#15803d',
                            'bg' => '#dcfce7',
                            'border' => '#bbf7d0',
                            'bar' => '#16a34a'
                        ],
                    ];
                @endphp

                <div class="row g-3">
                    @foreach ($stages as $st)
                        @php
                            $pct = min(100, round(($st['count'] / $totalActive) * 100));
                        @endphp
                        <div class="col-12 col-sm-6 col-lg" style="flex: 1 0 0%;">
                            <div class="h-100 p-3 rounded-3" style="background-color: {{ $st['bg'] }}; border: 1px solid {{ $st['border'] }}; transition: transform 0.15s ease;">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge rounded-pill fw-bold" style="background-color: #ffffff; color: {{ $st['color'] }}; font-size: 11px; border: 1px solid {{ $st['border'] }};">
                                        {{ $st['step'] }}
                                    </span>
                                    <i class="bi {{ $st['icon'] }} fs-5" style="color: {{ $st['color'] }};"></i>
                                </div>
                                <div class="fw-bold text-dark mb-1" style="font-size: 14.5px;">{{ $st['title'] }}</div>
                                <div class="fs-2 fw-bold my-1" style="color: {{ $st['color'] }}; font-family: Georgia, serif; line-height: 1.1;">
                                    {{ $st['count'] }}
                                    <span style="font-size: 12px; font-weight: 500; font-family: system-ui, sans-serif; color: #64748b;">Nota</span>
                                </div>
                                <div class="progress mt-2" style="height: 6px; border-radius: 4px; background-color: rgba(255, 255, 255, 0.7);">
                                    <div class="progress-bar" role="progressbar" style="width: {{ max(6, $pct) }}%; background-color: {{ $st['bar'] }}; border-radius: 4px;"></div>
                                </div>
                                <div class="text-end mt-1">
                                    <small class="text-muted" style="font-size: 11px;">{{ $pct }}% dari antrean</small>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

@if ($deliveryFailures->isNotEmpty())
    <!-- PENGANTARAN GAGAL -->
    <div class="card border-0 shadow-sm mb-4" style="background-color: #fdeae6; border-radius: 16px; border: 1px solid #fbc9c0 !important;">
        <div class="card-header py-3 px-4 d-flex justify-content-between align-items-center" style="background-color: transparent; border-bottom: 1px solid #fbc9c0;">
            <span class="fw-bold" style="color: #8f3a2c;"><i class="bi bi-exclamation-triangle me-1"></i> Pengantaran Gagal Perlu Ditindaklanjuti</span>
            <span class="badge rounded-pill bg-danger">{{ count($deliveryFailures) }}</span>
        </div>
        <div class="card-body p-3">
            <ul class="list-group list-group-flush small">
                @foreach ($deliveryFailures as $fail)
                    <li class="list-group-item px-2 py-2 bg-transparent border-0 d-flex justify-content-between align-items-center">
                        <div>
                            <strong style="color: #72271c;">{{ $fail->transaksi->nomor_nota }}</strong> &bull;
                            <span class="text-muted">{{ $fail->transaksi->pelanggan->nama }}</span>:
                            <span class="text-danger ms-1">{{ $fail->alasan_gagal }}</span>
                        </div>
                        <a href="{{ route('pengantaran.index') }}" class="btn btn-sm py-1 px-3 fw-semibold" style="background: #ffffff; color: #8f3a2c; border: 1px solid #fbc9c0;">Atur Pengantaran</a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
@endif

<!-- BARIS 2: DAFTAR TRANSAKSI CUCIAN TERKINI -->
<div class="row g-4">
    <!-- DAFTAR TRANSAKSI CUCIAN TERBARU -->
    <div class="col-12">
        <div class="card border-0 shadow-sm" style="border-radius: 16px;">
            <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center" style="border-bottom: 1px solid #f2ede2;">
                <span class="fw-bold" style="font-size: 16.5px; color: #143d3d;">
                    Daftar Cucian Terkini
                </span>
                <a href="{{ route('transaksi.index') }}" class="btn btn-primary px-3 py-2 fw-semibold shadow-sm" style="background-color: #1a4f4f; border-color: #1a4f4f; border-radius: 8px;">
                    Semua Transaksi &rarr;
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-center">
                    <thead>
                        <tr>
                            <th class="text-center">No. Nota</th>
                            <th class="text-center">Pelanggan</th>
                            <th class="text-center">Tgl Masuk</th>
                            <th class="text-center">Status Cucian</th>
                            <th class="text-center">Pembayaran</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentTransactions as $t)
                            <tr>
                                <td class="text-center fw-bold">
                                    <a href="{{ route('transaksi.show', $t->id) }}" class="text-decoration-none fw-bold" style="color: #1a4f4f;" title="Lihat Detail Nota">
                                        {{ $t->nomor_nota }}
                                    </a>
                                </td>
                                <td class="text-center">
                                    <div class="fw-semibold text-dark">{{ $t->pelanggan->nama }}</div>
                                    <small class="text-muted">{{ $t->pelanggan->no_hp }}</small>
                                </td>
                                <td class="text-center">{{ $t->tanggal_terima->format('d/m/Y H:i') }}</td>
                                <td class="text-center">
                                    @php
                                        $badgeStyle = match($t->status_proses) {
                                            'Diterima' => 'background-color: #64748b; color: #ffffff;',
                                            'Dicuci' => 'background-color: #0284c7; color: #ffffff;',
                                            'Dikeringkan' => 'background-color: #d97706; color: #ffffff;',
                                            'Disetrika' => 'background-color: #0d9488; color: #ffffff;',
                                            'Selesai' => 'background-color: #16a34a; color: #ffffff;',
                                            'Dibatalkan' => 'background-color: #dc2626; color: #ffffff;',
                                            default => 'background-color: #64748b; color: #ffffff;'
                                        };
                                    @endphp
                                    <span class="badge fw-semibold shadow-sm" style="{{ $badgeStyle }} border-radius: 6px; padding: 6px 12px; font-size: 12px; letter-spacing: 0.3px;">
                                        {{ $t->status_proses }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    @if ($t->status_pembayaran === 'Lunas')
                                         <span class="badge fw-semibold shadow-sm" style="background-color: #16a34a; color: #ffffff; border-radius: 6px; padding: 6px 12px; font-size: 12px;">
                                            Lunas
                                         </span>
                                    @elseif ($t->status_pembayaran === 'Uang Muka')
                                        <span class="badge fw-semibold shadow-sm" style="background-color: #ea580c; color: #ffffff; border-radius: 6px; padding: 6px 12px; font-size: 12px;">
                                            DP (Uang Muka)
                                        </span>
                                    @elseif ($t->status_pembayaran === 'Belum Lunas')
                                        <span class="badge fw-semibold shadow-sm" style="background-color: #dc2626; color: #ffffff; border-radius: 6px; padding: 6px 12px; font-size: 12px;">
                                            Belum Lunas
                                        </span>
                                    @else
                                        <span class="badge fw-semibold shadow-sm" style="background-color: #64748b; color: #ffffff; border-radius: 6px; padding: 6px 12px; font-size: 12px;">
                                            Belum Bayar
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('transaksi.show', $t->id) }}" class="btn btn-sm px-2 py-1 fw-semibold text-white shadow-sm" style="background-color: #1a4f4f; border-radius: 6px; font-size: 12.5px;" title="Lihat Detail Nota">
                                        <i class="bi bi-receipt me-1"></i> Lihat Nota
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">Belum ada transaksi cucian hari ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</div>
@endsection
