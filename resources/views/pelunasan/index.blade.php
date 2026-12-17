@extends('layouts.app')

@section('title', 'Pelunasan & Serah Terima Cucian')

@section('content')
<div class="page-header d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div>
        <h3 class="mb-0 fw-bold" style="font-size: 32px; color: #143d3d; font-family: Georgia, 'Times New Roman', serif;">
            Pelunasan & Serah Terima Cucian
        </h3>
    </div>
    @if (!empty($allNavTransaksi) && $allNavTransaksi->isNotEmpty())
        <div class="d-flex align-items-center gap-2 mt-2 mt-sm-0">
            <span class="small fw-semibold text-muted text-nowrap">Pilih Nota Cucian:</span>
            <form action="{{ route('pelunasan.index') }}" method="GET" class="m-0">
                <select name="nomor_nota" class="form-select form-select-sm fw-semibold shadow-sm" style="border-radius: 8px; border: 1px solid #1a4f4f; min-width: 270px; color: #143d3d; padding: 6px 12px; font-size: 13.5px;" onchange="this.form.submit()">
                    @foreach ($allNavTransaksi as $item)
                        <option value="{{ $item->nomor_nota }}" {{ optional($selectedTransaksi)->id === $item->id ? 'selected' : '' }}>
                            {{ $item->nomor_nota }} &bull; {{ $item->pelanggan->nama }} ({{ $item->status_proses }})
                        </option>
                    @endforeach
                </select>
            </form>
        </div>
    @endif
</div>

@if ($selectedTransaksi)
    <div class="row g-4 mb-4">
        <!-- RINCIAN NOTA & DATA PELANGGAN -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 16px; overflow: hidden;">
                <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center" style="border-bottom: 1px solid #f2ede2;">
                    <span class="fw-bold" style="font-size: 16px; color: #143d3d;">
                        Nota: {{ $selectedTransaksi->nomor_nota }}
                    </span>
                    @if ($selectedTransaksi->tanggal_diambil)
                        <span class="badge fw-semibold shadow-sm" style="background-color: #16a34a; color: #ffffff; border-radius: 6px; padding: 5px 12px; font-size: 12px;">
                            Sudah Diserahkan
                        </span>
                    @else
                        @php
                            $badgeStyle = match($selectedTransaksi->status_proses) {
                                'Diterima' => 'background-color: #64748b; color: #ffffff;',
                                'Dicuci' => 'background-color: #0284c7; color: #ffffff;',
                                'Dikeringkan' => 'background-color: #d97706; color: #ffffff;',
                                'Disetrika' => 'background-color: #0d9488; color: #ffffff;',
                                'Selesai' => 'background-color: #16a34a; color: #ffffff;',
                                'Dibatalkan' => 'background-color: #dc2626; color: #ffffff;',
                                default => 'background-color: #64748b; color: #ffffff;'
                            };
                        @endphp
                        <span class="badge fw-semibold shadow-sm" style="{{ $badgeStyle }} border-radius: 6px; padding: 5px 12px; font-size: 12px;">
                            {{ $selectedTransaksi->status_proses }}
                        </span>
                    @endif
                </div>
                <div class="card-body p-4">
                    <!-- INFORMASI PELANGGAN -->
                    <div class="p-3 rounded-3 mb-4" style="background-color: #faf7f2; border: 1px solid #ebe5d8;">
                        <div class="row g-2" style="font-size: 13.5px;">
                            <div class="col-sm-6">
                                <small class="text-muted d-block">Nama Pelanggan:</small>
                                <span class="fw-bold text-dark">{{ $selectedTransaksi->pelanggan->nama }}</span>
                            </div>
                            <div class="col-sm-6">
                                <small class="text-muted d-block">No. HP / WhatsApp:</small>
                                <span class="fw-bold text-dark">{{ $selectedTransaksi->pelanggan->no_hp }}</span>
                            </div>
                            <div class="col-12 mt-2">
                                <small class="text-muted d-block">Alamat:</small>
                                <span class="text-dark">{{ $selectedTransaksi->pelanggan->alamat ?: '-' }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- RINCIAN PAKAIAN -->
                    <div class="table-responsive mb-0">
                        <table class="table table-hover align-middle mb-0" style="font-size: 13.5px;">
                            <thead style="background-color: #e3f0e8; color: #143d3d;">
                                <tr>
                                    <th class="py-2 px-3">Item Cucian</th>
                                    <th class="py-2 px-3">Paket Layanan</th>
                                    <th class="py-2 px-3 text-center">Berat / Qty</th>
                                    <th class="py-2 px-3 text-center">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($selectedTransaksi->detailPakaian as $dp)
                                    <tr>
                                        <td class="px-3 fw-semibold text-dark">{{ $dp->nama_pakaian }}</td>
                                        <td class="px-3">{{ $dp->layanan->nama_layanan }}</td>
                                        <td class="text-center px-3">{{ $dp->kuantitas_berat }} {{ $dp->layanan->satuan_hitung }}</td>
                                        <td class="text-center px-3 fw-bold" style="color: #143d3d;">Rp {{ number_format($dp->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        @if ($selectedTransaksi->tanggal_diambil)
            <!-- TAMPILAN JIKA TRANSAKSI SUDAH DISERAHKAN (SELESAI PENUH) -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 16px; overflow: hidden;">
                    <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center" style="border-bottom: 1px solid #f2ede2;">
                        <span class="fw-bold" style="font-size: 16px; color: #143d3d;">
                            Status Serah Terima
                        </span>
                        <span class="badge" style="background-color: #16a34a; color: #ffffff; border-radius: 6px; padding: 5px 12px; font-size: 12px;">
                            Selesai Penuh
                        </span>
                    </div>
                    <div class="card-body p-4 d-flex flex-column justify-content-between">
                        <div>
                            <!-- BANNER INFORMASI SUDAH DIAMBIL -->
                            <div class="p-4 rounded-3 mb-4 text-center" style="background-color: #e6f4ea; border: 1px solid #bbf7d0;">
                                <div class="mb-2 mx-auto" style="width: 52px; height: 52px; border-radius: 50%; background: #ffffff; color: #16a34a; display: flex; align-items: center; justify-content: center; font-size: 26px; box-shadow: 0 2px 8px rgba(22, 163, 74, 0.15);">
                                    <i class="bi bi-check-lg"></i>
                                </div>
                                <h5 class="fw-bold mb-1" style="color: #143d3d;">Pakaian Sudah Diserahkan</h5>
                                <p class="small mb-0" style="color: #047857;">
                                    Diserahkan pada <strong>{{ $selectedTransaksi->tanggal_diambil->format('d/m/Y H:i') }}</strong>
                                </p>
                            </div>

                            <!-- RINGKASAN TAGIHAN & PEMBAYARAN -->
                            <div class="p-3 rounded-3 mb-4 shadow-sm" style="background-color: #faf7f2; border: 1px solid #ebe5d8; font-size: 13.5px;">
                                <div class="d-flex justify-content-between text-muted mb-2">
                                    <span>Total Tagihan Cucian:</span>
                                    <span class="fw-bold text-dark">Rp {{ number_format(max(0, $selectedTransaksi->total_setelah_diskon - $selectedTransaksi->total_kompensasi), 0, ',', '.') }}</span>
                                </div>
                                @if ($selectedTransaksi->biaya_antar > 0)
                                    <div class="d-flex justify-content-between text-muted mb-2">
                                        <span>Ongkos Kirim (Kediri):</span>
                                        <span class="fw-bold text-primary">+ Rp {{ number_format($selectedTransaksi->biaya_antar, 0, ',', '.') }}</span>
                                    </div>
                                @endif
                                <div class="d-flex justify-content-between text-muted mb-2">
                                    <span>Total Telah Dibayar:</span>
                                    <span class="fw-bold text-success">Rp {{ number_format($selectedTransaksi->total_dibayar, 0, ',', '.') }}</span>
                                </div>
                                <div class="border-top pt-2 mt-2 d-flex justify-content-between align-items-center" style="border-color: #ebe5d8 !important;">
                                    <span class="fw-bold" style="color: #143d3d;">Status Pembayaran:</span>
                                    <span class="badge fw-semibold" style="background-color: #16a34a; color: #ffffff; border-radius: 6px; padding: 5px 12px; font-size: 12px;">
                                        LUNAS
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2 pt-2">
                            <a href="{{ route('pelunasan.bukti', $selectedTransaksi->id) }}" target="_blank" class="btn text-white fw-semibold py-2 px-3 shadow-sm" style="background-color: #1a4f4f; border-radius: 8px; font-size: 14.5px;">
                                <i class="bi bi-printer me-1"></i> Cetak Bukti Serah Terima
                            </a>
                            <a href="{{ route('transaksi.index') }}" class="btn btn-outline-secondary fw-semibold py-2 px-3 shadow-sm" style="border-radius: 8px; font-size: 14px;">
                                <i class="bi bi-arrow-left me-1"></i> Kembali ke Data Transaksi
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <!-- FORM KASIR PELUNASAN & SERAH TERIMA (UNTUK YANG SEDANG MENUNGGU DIAMBIL) -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 16px; overflow: hidden;">
                    <div class="card-header bg-white py-3 px-4" style="border-bottom: 1px solid #f2ede2;">
                        <span class="fw-bold" style="font-size: 16px; color: #143d3d;">
                            Kasir Pelunasan & Serah Terima
                        </span>
                    </div>
                    <div class="card-body p-4 d-flex flex-column justify-content-between">
                        <div>
                            <!-- KOTAK RINGKASAN TAGIHAN -->
                            <div class="p-3 rounded-3 mb-4 shadow-sm text-center" style="background-color: #faf7f2; border: 1px solid #ebe5d8;">
                                <div class="d-flex justify-content-between text-muted small mb-2">
                                    <span>Total Tagihan Cucian:</span>
                                    <span class="fw-bold text-dark">Rp {{ number_format(max(0, $selectedTransaksi->total_setelah_diskon - $selectedTransaksi->total_kompensasi), 0, ',', '.') }}</span>
                                </div>
                                <div class="d-flex justify-content-between text-muted small mb-2">
                                    <span>Sudah Dibayar (Uang Muka):</span>
                                    <span class="fw-bold text-success">Rp {{ number_format($selectedTransaksi->total_dibayar, 0, ',', '.') }}</span>
                                </div>
                                @if ($selectedTransaksi->biaya_antar > 0)
                                    <div class="d-flex justify-content-between text-muted small mb-2">
                                        <span>Ongkos Kirim (Khusus Kediri):</span>
                                        <span class="fw-bold text-primary">+ Rp {{ number_format($selectedTransaksi->biaya_antar, 0, ',', '.') }}</span>
                                    </div>
                                @endif
                                <div class="border-top pt-3 mt-2" style="border-color: #ebe5d8 !important;">
                                    <span class="text-muted small fw-bold text-uppercase d-block mb-1" style="letter-spacing: 0.5px;">Sisa yang Wajib Dibayar</span>
                                    @if ($selectedTransaksi->sisa_bayar > 0)
                                        <div class="fs-2 fw-bold text-danger my-1" style="font-family: Georgia, serif;">
                                            Rp {{ number_format($selectedTransaksi->sisa_bayar, 0, ',', '.') }}
                                        </div>
                                        <span class="badge fw-semibold" style="background-color: #ea580c; color: #ffffff; border-radius: 6px; padding: 4px 10px; font-size: 11.5px;">
                                            Status: Perlu Pelunasan
                                        </span>
                                    @else
                                        <div class="fs-2 fw-bold text-success my-1" style="font-family: Georgia, serif;">
                                            Rp 0
                                        </div>
                                        <span class="badge fw-semibold" style="background-color: #16a34a; color: #ffffff; border-radius: 6px; padding: 5px 12px; font-size: 12px;">
                                            LUNAS PENUH
                                        </span>
                                    @endif
                                </div>
                            </div>

                            @if ($selectedTransaksi->status_proses !== 'Selesai')
                                <div class="alert border-0 p-3 rounded-3 mb-0" style="background-color: #fef3c7; border-left: 4px solid #f59e0b !important; color: #92400e; font-size: 13.5px;">
                                    <div class="d-flex gap-2">
                                        <i class="bi bi-exclamation-triangle-fill fs-5 text-warning"></i>
                                        <div>
                                            <strong>Pengerjaan Belum Selesai</strong>
                                            <div class="mt-1">Cucian ini masih dalam status <strong>{{ $selectedTransaksi->status_proses }}</strong>. Pakaian belum dapat diserahkan hingga tahapan produksi selesai.</div>
                                        </div>
                                    </div>
                                </div>
                            @elseif ($selectedTransaksi->jenis_penerimaan === 'antar-jemput')
                                <!-- LAYANAN DIANTAR KURIR -->
                                @php
                                    $detailPengantaran = $selectedTransaksi->detailPengantaran()->latest()->first();
                                @endphp

                                <div class="p-3 rounded-3 mb-3 text-start" style="background-color: #e0f2fe; border: 1px solid #bae6fd; font-size: 13.5px; color: #0369a1;">
                                    <div class="d-flex align-items-center gap-2 mb-1">
                                        <i class="bi bi-truck fs-5"></i>
                                        <strong style="font-size: 14px;">Metode: Diantar Kurir (Wilayah Kediri)</strong>
                                    </div>
                                    <div>Alamat Pengantaran: <strong>{{ $selectedTransaksi->pelanggan->alamat }}</strong></div>
                                </div>

                                @if ($detailPengantaran && in_array($detailPengantaran->status, ['Diambil', 'Dalam Perjalanan']))
                                    <div class="alert alert-info py-3 text-center rounded-3 mb-3">
                                        <i class="bi bi-bicycle fs-3 d-block mb-1 text-primary"></i>
                                        <strong>Sedang Dalam Pengantaran Kurir</strong>
                                        <div class="small mt-1">Kurir: {{ $detailPengantaran->pengantaran->kurir->name ?? 'Kurir' }} (Status: {{ $detailPengantaran->status }})</div>
                                    </div>
                                @else
                                    <div class="alert alert-warning py-3 text-center rounded-3 mb-3">
                                        <i class="bi bi-box-seam fs-3 d-block mb-1 text-warning"></i>
                                        <strong>Siap Diantar Kurir</strong>
                                        <div class="small mt-1">Cucian sudah selesai dicuci. Klik tombol di bawah untuk menugaskan kurir, atau kurir dapat mengambilnya langsung di menu <strong>Pengantaran Kurir</strong>.</div>
                                    </div>

                                    <form action="{{ route('pengantaran.ambil-cepat', $selectedTransaksi->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn text-white fw-semibold py-2 px-3 w-100 shadow-sm" style="background-color: #1a4f4f; border-radius: 8px; font-size: 14.5px;">
                                            <i class="bi bi-truck me-1"></i> Tugaskan ke Kurir Sekarang &rarr;
                                        </button>
                                    </form>
                                @endif
                            @else
                                <!-- AMBIL LANGSUNG DI TOKO -->
                                @if ($selectedTransaksi->sisa_bayar > 0)
                                    <!-- FORM PELUNASAN SISANYA -->
                                    <form action="{{ route('pelunasan.proses', $selectedTransaksi->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="action" value="lunasi">
                                        <input type="hidden" name="jumlah_bayar" value="{{ $selectedTransaksi->sisa_bayar }}">

                                        <div class="mb-3 text-start">
                                            <label class="form-label small fw-bold text-dark">Pilih Metode Pembayaran Pelunasan:</label>
                                            <select name="metode_pembayaran" class="form-select" required style="border-radius: 8px; font-size: 14px; padding: 10px 14px;">
                                                <option value="Tunai">Tunai / Uang Pas (Cash)</option>
                                                <option value="QRIS">QRIS / Pembayaran Digital</option>
                                            </select>
                                        </div>

                                        <button type="submit" class="btn text-white fw-semibold py-2 px-3 w-100 shadow-sm" style="background-color: #1a4f4f; border-radius: 8px; font-size: 14.5px;">
                                            <i class="bi bi-check2-circle me-1"></i> Bayar Lunas & Serahkan Pakaian
                                        </button>
                                    </form>
                                @else
                                    <!-- SUDAH LUNAS PENUH -->
                                    <div class="text-center py-2">
                                        <p class="text-muted small mb-3">Tagihan cucian sudah lunas. Klik tombol di bawah untuk menyerahkan pakaian kepada pelanggan di kasir.</p>
                                        <form action="{{ route('pelunasan.proses', $selectedTransaksi->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="action" value="ambil_lunas">
                                            <button type="submit" class="btn text-white fw-semibold py-2 px-3 w-100 shadow-sm" style="background-color: #1a4f4f; border-radius: 8px; font-size: 14.5px;">
                                                <i class="bi bi-box-arrow-right me-1"></i> Serahkan Pakaian ke Pelanggan
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
@else
    <!-- STATE BERSIH KETIKA TIDAK ADA CUCIAN MENUNGGU DIAMBIL -->
    <div class="card border-0 shadow-sm p-5 text-center my-4" style="border-radius: 16px; background-color: #ffffff; border: 1px solid #ebe5d8;">
        <h4 class="fw-bold mb-2" style="color: #143d3d; font-family: Georgia, 'Times New Roman', serif;">
            Semua Cucian Telah Diserahkan
        </h4>
        <p class="text-muted mx-auto mb-4" style="max-width: 520px; font-size: 14.5px;">
            Tidak ada antrean cucian yang menunggu pelunasan atau pengambilan saat ini. Semua cucian yang telah selesai diproduksi sudah diserahkan kepada pelanggan atau diantar oleh kurir.
        </p>
        <div class="d-flex justify-content-center gap-3">
            <a href="{{ route('transaksi.index') }}" class="btn text-white fw-semibold px-4 py-2 shadow-sm" style="background-color: #1a4f4f; border-radius: 8px;">
                <i class="bi bi-receipt me-1"></i> Buka Data Transaksi
            </a>
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary fw-semibold px-4 py-2 shadow-sm" style="border-radius: 8px;">
                <i class="bi bi-speedometer2 me-1"></i> Dashboard
            </a>
        </div>
    </div>
@endif
@endsection
