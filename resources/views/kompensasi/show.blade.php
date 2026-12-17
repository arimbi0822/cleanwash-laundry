@extends('layouts.app')

@section('title', 'Detail Laporan Kompensasi #' . $laporan->id)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="fw-bold mb-0">Laporan Ganti Rugi #{{ $laporan->id }}</h5>
        <small class="text-muted">Nota: {{ $laporan->transaksi->nomor_nota }} &bull; Pelanggan: {{ $laporan->transaksi->pelanggan->nama }}</small>
    </div>
    <div class="d-flex gap-1">
        <a href="{{ route('kompensasi.print', $laporan->id) }}" target="_blank" class="btn btn-secondary btn-sm">
            <i class="bi bi-printer me-1"></i> Cetak Dokumen
        </a>
        <a href="{{ route('kompensasi.index') }}" class="btn btn-outline-secondary btn-sm">
            &larr; Kembali
        </a>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">
                Rincian Kasus
            </div>
            <div class="card-body small">
                <div class="mb-2">
                    <span class="text-muted d-block">Jenis Kasus:</span>
                    <span class="badge {{ $laporan->jenis_kasus === 'Rusak' ? 'bg-warning text-dark' : 'bg-danger' }}">
                        {{ $laporan->jenis_kasus }}
                    </span>
                </div>
                <div class="mb-2">
                    <span class="text-muted d-block">Item Pakaian:</span>
                    <strong>{{ $laporan->detailPakaian->nama_pakaian }}</strong> ({{ $laporan->detailPakaian->jenis_pakaian }})
                    <div class="text-muted">Biaya Cuci Satuan: Rp {{ number_format($laporan->detailPakaian->subtotal, 0, ',', '.') }}</div>
                </div>
                <div class="mb-2">
                    <span class="text-muted d-block">Kronologi:</span>
                    <div class="p-2 bg-light border rounded">{{ $laporan->deskripsi }}</div>
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <span class="text-muted d-block">Waktu:</span>
                        <span>{{ $laporan->tanggal_laporan->format('d/m/Y H:i') }}</span>
                    </div>
                    <div class="col-6">
                        <span class="text-muted d-block">Pelapor:</span>
                        <span>{{ $laporan->pelapor->name ?? '-' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card">
            <div class="card-header">
                Status Ganti Rugi
            </div>
            <div class="card-body text-center">
                <div class="text-muted small">Nilai Ganti Rugi (Kompensasi):</div>
                <h4 class="text-danger fw-bold my-2">Rp {{ number_format($laporan->nilai_kompensasi, 0, ',', '.') }}</h4>
                <div class="badge bg-secondary mb-3">{{ $laporan->status_persetujuan }}</div>

                <div class="border rounded p-2 bg-light small text-start">
                    <div class="d-flex justify-content-between mb-1">
                        <span>Nota:</span>
                        <a href="{{ route('transaksi.show', $laporan->transaksi_id) }}" class="fw-bold">{{ $laporan->transaksi->nomor_nota }}</a>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span>Sisa Bayar Saat Ini:</span>
                        <span class="text-danger fw-bold">Rp {{ number_format($laporan->transaksi->sisa_bayar, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
