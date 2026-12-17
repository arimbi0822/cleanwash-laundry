@extends('layouts.app')

@section('title', 'Detail Pengantaran')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="fw-bold mb-0">Rincian Pengantaran: {{ $pengantaran->nomor_pengantaran }}</h5>
        <small class="text-muted">Kurir: {{ $pengantaran->kurir->name }} &bull; Tanggal: {{ $pengantaran->tanggal->format('d/m/Y') }} &bull; Arah: {{ ucfirst($pengantaran->arah) }}</small>
    </div>
    <div>
        <a href="{{ route('pengantaran.index') }}" class="btn btn-outline-secondary btn-sm">
            &larr; Kembali
        </a>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header">
        Daftar Paket Pelanggan dalam Pengantaran Ini
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-sm mb-0 small align-middle">
            <thead>
                <tr>
                    <th>No. Nota</th>
                    <th>Pelanggan</th>
                    <th>No. HP</th>
                    <th>Alamat</th>
                    <th>Percobaan</th>
                    <th>Status</th>
                    <th>Keterangan / Waktu Diterima</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pengantaran->details as $d)
                    <tr>
                        <td class="fw-bold">
                            <a href="{{ route('transaksi.show', $d->transaksi_id) }}">{{ $d->transaksi->nomor_nota }}</a>
                        </td>
                        <td>{{ $d->transaksi->pelanggan->nama }}</td>
                        <td>{{ $d->transaksi->pelanggan->no_hp }}</td>
                        <td>{{ $d->transaksi->pelanggan->alamat }}</td>
                        <td>Ke-{{ $d->percobaan_ke }}</td>
                        <td>
                            @php
                                $cls = match($d->status) {
                                    'Diterima' => 'bg-success',
                                    'Gagal' => 'bg-danger',
                                    'Dalam Perjalanan' => 'bg-primary',
                                    'Diambil' => 'bg-warning text-dark',
                                    default => 'bg-secondary'
                                };
                            @endphp
                            <span class="badge {{ $cls }}">{{ $d->status }}</span>
                        </td>
                        <td>
                            @if ($d->status === 'Diterima')
                                <span class="text-success">{{ $d->waktu_diterima ? $d->waktu_diterima->format('d/m/Y H:i') : 'Diterima' }}</span>
                            @elseif ($d->status === 'Gagal')
                                <span class="text-danger">{{ $d->alasan_gagal }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
