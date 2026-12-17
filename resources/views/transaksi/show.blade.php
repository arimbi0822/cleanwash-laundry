@extends('layouts.app')

@section('title', 'Detail Transaksi ' . $transaksi->nomor_nota)

@section('content')
<div class="page-header d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div>
        <h3 class="mb-0 fw-bold" style="font-size: 32px; color: #143d3d; font-family: Georgia, 'Times New Roman', serif;">
            Nota Transaksi: {{ $transaksi->nomor_nota }}
        </h3>
    </div>
    <div class="mt-2 mt-sm-0">
        <a href="{{ route('transaksi.print', $transaksi->id) }}" target="_blank" class="btn text-white px-3 py-2 fw-semibold" style="background-color: #1a4f4f; border-color: #1a4f4f; border-radius: 8px;">
            <i class="bi bi-printer me-1"></i> Cetak Struk Nota
        </a>
    </div>
</div>

<!-- KARTU UTAMA: INFORMASI PELANGGAN & NOTA + RINCIAN ITEM PAKAIAN -->
<div class="card border-0 shadow-sm mb-4" style="border-radius: 14px; overflow: hidden; border: 1px solid #ebe5d8;">
    <div class="card-header bg-white py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2" style="border-bottom: 1px solid #f2ede2;">
        <div class="d-flex align-items-center gap-2">
            <span class="fw-bold" style="font-size: 16px; color: #143d3d;">
                Informasi Pelanggan & Rincian Item Pakaian
            </span>
            @php
                $badgeStyle = match($transaksi->status_proses) {
                    'Diterima' => 'background-color: #64748b; color: #ffffff;',
                    'Dicuci' => 'background-color: #0284c7; color: #ffffff;',
                    'Dikeringkan' => 'background-color: #d97706; color: #ffffff;',
                    'Disetrika' => 'background-color: #0d9488; color: #ffffff;',
                    'Selesai' => 'background-color: #16a34a; color: #ffffff;',
                    'Dibatalkan' => 'background-color: #dc2626; color: #ffffff;',
                    default => 'background-color: #64748b; color: #ffffff;'
                };
            @endphp
            <span class="badge fw-semibold" style="{{ $badgeStyle }} border-radius: 6px; padding: 5px 10px; font-size: 11.5px;">
                {{ $transaksi->status_proses }}
            </span>
        </div>
        @if ($transaksi->status_proses !== 'Dibatalkan')
            <a href="{{ route('kompensasi.index', ['open_modal' => 1, 'transaksi_id' => $transaksi->id]) }}" class="btn btn-sm fw-semibold text-white px-3 py-1" style="background-color: #dc2626; border: none; border-radius: 6px; font-size: 13px;">
                <i class="bi bi-shield-exclamation me-1"></i> Lapor Rusak / Hilang
            </a>
        @endif
    </div>

    <div class="card-body p-4">
        <div class="row g-3 mb-4" style="font-size: 14px;">
            <div class="col-md-6">
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <td class="text-muted py-1" style="width: 36%;">Nama Pelanggan</td>
                        <td class="py-1"><strong class="text-dark">{{ $transaksi->pelanggan->nama }}</strong></td>
                    </tr>
                    <tr>
                        <td class="text-muted py-1">No. HP / WA</td>
                        <td class="py-1 text-dark">{{ $transaksi->pelanggan->no_hp }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted py-1">Alamat</td>
                        <td class="py-1 text-dark">{{ $transaksi->pelanggan->alamat ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted py-1">Catatan</td>
                        <td class="py-1 text-dark">{{ $transaksi->catatan ?: '-' }}</td>
                    </tr>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <td class="text-muted py-1" style="width: 38%;">Penerimaan</td>
                        <td class="py-1 text-dark">
                            @if ($transaksi->jenis_penerimaan === 'antar-jemput')
                                Diantar Kurir (Wilayah Kediri)
                            @else
                                Ambil Sendiri di Toko
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted py-1">Tgl Diterima</td>
                        <td class="py-1 text-dark">{{ $transaksi->tanggal_terima->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted py-1">Estimasi Selesai</td>
                        <td class="py-1 text-dark">{{ $transaksi->tanggal_selesai_estimasi ? $transaksi->tanggal_selesai_estimasi->format('d/m/Y H:i') : '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="table-responsive rounded border" style="border-color: #ebe5d8 !important;">
            <table class="table table-hover align-middle mb-0" style="font-size: 13.5px;">
                <thead style="background-color: #e3f0e8; color: #143d3d;">
                    <tr>
                        <th class="py-3 px-3 text-center" style="width: 50px;">No</th>
                        <th class="py-3 px-3">Layanan & Kecepatan</th>
                        <th class="py-3 px-3">Pakaian</th>
                        <th class="py-3 px-3 text-center">Kuantitas</th>
                        <th class="py-3 px-3 text-center">Tarif Satuan</th>
                        <th class="py-3 px-3 text-center">Subtotal</th>
                        <th class="py-3 px-3 text-center">Kondisi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($transaksi->detailPakaian as $idx => $item)
                        <tr>
                            <td class="text-center fw-semibold px-3">{{ $idx + 1 }}</td>
                            <td class="px-3">
                                <strong class="text-dark">{{ $item->layanan->nama_layanan }}</strong>
                                <div class="text-muted small">{{ $item->tingkatKecepatan->nama_kecepatan }}</div>
                            </td>
                            <td class="px-3">
                                <div class="fw-semibold text-dark">{{ $item->nama_pakaian }}</div>
                                <small class="text-muted">{{ $item->jenis_pakaian }}</small>
                            </td>
                            <td class="text-center px-3">
                                {{ $item->kuantitas_berat }} {{ $item->layanan->satuan_hitung }}
                                @if ($item->kuantitas_awal && $item->kuantitas_awal != $item->kuantitas_berat)
                                    <small class="text-muted d-block">(Awal: {{ $item->kuantitas_awal }})</small>
                                @endif
                            </td>
                            <td class="text-center px-3">Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                            <td class="text-center px-3 fw-bold" style="color: #143d3d;">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            <td class="text-center px-3">
                                @php
                                    $kondisiStyle = match($item->kondisi) {
                                        'Normal' => 'background-color: #16a34a; color: #ffffff;',
                                        'Rusak' => 'background-color: #ea580c; color: #ffffff;',
                                        'Tertukar' => 'background-color: #0284c7; color: #ffffff;',
                                        default => 'background-color: #dc2626; color: #ffffff;',
                                    };
                                @endphp
                                <span class="badge fw-semibold" style="{{ $kondisiStyle }} border-radius: 6px; padding: 5px 10px; font-size: 11.5px;">{{ $item->kondisi }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- RIWAYAT PERUBAHAN STATUS PROSES (DROPDOWN) -->
<div class="card border-0 shadow-sm" style="border-radius: 14px; overflow: hidden; border: 1px solid #ebe5d8;">
    <button class="btn w-100 bg-white py-3 px-4 d-flex justify-content-between align-items-center text-start border-0" type="button" data-bs-toggle="collapse" data-bs-target="#collapseRiwayatStatus" aria-expanded="false" aria-controls="collapseRiwayatStatus">
        <div class="d-flex align-items-center gap-2">
            <span class="fw-bold" style="font-size: 15.5px; color: #143d3d;">
                Riwayat Perubahan Status Proses
            </span>
            <span class="text-muted" style="font-size: 14px;">
                ({{ $transaksi->riwayatStatus->count() }} riwayat)
            </span>
        </div>
        <i class="bi bi-chevron-down text-muted fs-5"></i>
    </button>
    <div class="collapse" id="collapseRiwayatStatus">
        <div class="card-body p-0 border-top" style="border-color: #f2ede2 !important;">
            <ul class="list-group list-group-flush" style="font-size: 13.5px;">
                @forelse ($transaksi->riwayatStatus as $r)
                    <li class="list-group-item d-flex justify-content-between align-items-start py-3 px-4" style="border-color: #f2ede2;">
                        <div>
                            <strong style="color: #143d3d;">{{ $r->status }}</strong>
                            <span class="text-muted small ms-2">{{ $r->waktu->format('d/m/Y H:i') }}</span>
                            <div class="text-muted small mt-1">{{ $r->keterangan }}</div>
                        </div>
                        <span class="text-muted small text-nowrap ms-3">{{ $r->user->name ?? 'Sistem' }}</span>
                    </li>
                @empty
                    <li class="list-group-item text-muted text-center py-3 border-0">Belum ada riwayat proses.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
