@extends('layouts.app')

@section('title', 'Proses Cuci')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h3 class="mb-0 fw-bold" style="font-size: 32px; color: #143d3d; font-family: Georgia, 'Times New Roman', serif;">Antrean & Proses Cuci Laundry</h3>
        <small class="text-muted">Pembaruan status pengerjaan pakaian (Diterima &rarr; Dicuci &rarr; Dikeringkan &rarr; Disetrika &rarr; Selesai)</small>
    </div>
    <a href="{{ route('kompensasi.create') }}" class="btn btn-outline-danger btn-sm">
        <i class="bi bi-flag me-1"></i> Lapor Kerusakan / Hilang
    </a>
</div>

<!-- FILTER STATUS PENGERJAAN -->
<div class="card mb-4 shadow-sm border-0">
    <div class="card-body p-2">
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('proses.index') }}" class="btn btn-sm {{ !request('status') ? 'btn-primary' : 'btn-outline-secondary' }} px-3 py-2 fw-semibold">Semua Cucian</a>
            <a href="{{ route('proses.index', ['status' => 'Diterima']) }}" class="btn btn-sm {{ request('status') === 'Diterima' ? 'btn-primary' : 'btn-outline-secondary' }} px-3 py-2">Menunggu Cuci</a>
            <a href="{{ route('proses.index', ['status' => 'Dicuci']) }}" class="btn btn-sm {{ request('status') === 'Dicuci' ? 'btn-primary' : 'btn-outline-secondary' }} px-3 py-2">Sedang Dicuci</a>
            <a href="{{ route('proses.index', ['status' => 'Dikeringkan']) }}" class="btn btn-sm {{ request('status') === 'Dikeringkan' ? 'btn-primary' : 'btn-outline-secondary' }} px-3 py-2">Pengeringan</a>
            <a href="{{ route('proses.index', ['status' => 'Disetrika']) }}" class="btn btn-sm {{ request('status') === 'Disetrika' ? 'btn-primary' : 'btn-outline-secondary' }} px-3 py-2">Penyetrikaan</a>
            <a href="{{ route('proses.index', ['status' => 'Selesai']) }}" class="btn btn-sm {{ request('status') === 'Selesai' ? 'btn-primary' : 'btn-outline-secondary' }} px-3 py-2">Selesai (Siap Ambil)</a>
        </div>
    </div>
</div>

<!-- DAFTAR KARTU KERJA CUCI -->
<div class="row g-3">
    @forelse ($transaksis as $t)
        @php
            $nextStage = $t->getNextStatus();
        @endphp
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 mb-0">
                <div class="card-header d-flex justify-content-between align-items-center py-2">
                    <strong>{{ $t->nomor_nota }}</strong>
                    <span class="badge bg-secondary">{{ $t->status_proses }}</span>
                </div>
                <div class="card-body small">
                    <div class="mb-1"><strong>Pelanggan:</strong> {{ $t->pelanggan->nama }}</div>
                    <div class="text-muted mb-2">Tgl Masuk: {{ $t->tanggal_terima->format('d/m/Y H:i') }}</div>

                    <div class="border rounded p-2 bg-light mb-2">
                        <strong class="d-block mb-1">Rincian Pakaian:</strong>
                        <ul class="mb-0 ps-3">
                            @foreach ($t->detailPakaian as $dp)
                                <li>
                                    {{ $dp->nama_pakaian }} ({{ $dp->kuantitas_berat }} {{ $dp->layanan->satuan_hitung }})<br>
                                    <small class="text-muted">{{ $dp->layanan->nama_layanan }}</small>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <div class="card-footer bg-white d-flex gap-1 py-2">
                    @if ($nextStage)
                        <form action="{{ route('proses.lanjut', $t->id) }}" method="POST" class="flex-fill m-0">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-sm w-100">
                                Lanjut: {{ $nextStage }} &rarr;
                            </button>
                        </form>
                    @else
                        <span class="badge bg-success w-100 py-2">Selesai Diproses</span>
                    @endif

                    <a href="{{ route('kompensasi.create', ['transaksi_id' => $t->id]) }}" class="btn btn-outline-danger btn-sm" title="Laporkan Kerusakan">
                        <i class="bi bi-flag"></i>
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card p-4 text-center text-muted mb-0">
                Tidak ada antrean cucian pada status ini.
            </div>
        </div>
    @endforelse
</div>

@if ($transaksis->hasPages())
    <div class="mt-3">
        {{ $transaksis->links() }}
    </div>
@endif
@endsection
