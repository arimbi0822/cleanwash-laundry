@extends('layouts.app')

@section('title', 'Master Voucher')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h5 class="mb-0 fw-bold">Master Voucher Diskon</h5>
        <small class="text-muted">Daftar kode voucher potongan harga untuk transaksi pelanggan</small>
    </div>
    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahVoucher">
        + Terbitkan Voucher Baru
    </button>
</div>

<div class="card mb-0">
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover mb-0 small align-middle">
            <thead>
                <tr>
                    <th>Nomor Voucher</th>
                    <th>Nilai Potongan</th>
                    <th>Masa Berlaku</th>
                    <th>Status</th>
                    <th>Digunakan Pada Nota</th>
                    <th>Waktu Pakai</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($vouchers as $v)
                    <tr>
                        <td class="fw-bold">{{ $v->nomor_voucher }}</td>
                        <td class="text-success fw-bold">Rp {{ number_format($v->nilai, 0, ',', '.') }}</td>
                        <td>{{ $v->masa_berlaku->format('d/m/Y') }}</td>
                        <td>
                            @php
                                $cls = match($v->status_penggunaan) {
                                    'Tersedia' => 'bg-success',
                                    'Terpakai' => 'bg-secondary',
                                    'Kedaluwarsa' => 'bg-danger',
                                    default => 'bg-secondary'
                                };
                            @endphp
                            <span class="badge {{ $cls }}">{{ $v->status_penggunaan }}</span>
                        </td>
                        <td>
                            @if ($v->transaksi)
                                <a href="{{ route('transaksi.show', $v->transaksi_id) }}">{{ $v->transaksi->nomor_nota }}</a>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>{{ $v->tanggal_dipakai ? $v->tanggal_dipakai->format('d/m/Y H:i') : '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL TAMBAH VOUCHER -->
<div class="modal fade" id="modalTambahVoucher" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('master.voucher.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Terbitkan Voucher Baru</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body small">
                <div class="mb-2">
                    <label class="form-label">Nomor / Kode Voucher:</label>
                    <input type="text" name="nomor_voucher" class="form-control form-control-sm text-uppercase" required placeholder="Contoh: PROMO15K">
                </div>
                <div class="mb-2">
                    <label class="form-label">Nilai Potongan (Rp):</label>
                    <input type="number" step="1000" min="1000" name="nilai" class="form-control form-control-sm" required placeholder="15000">
                </div>
                <div class="mb-2">
                    <label class="form-label">Masa Berlaku Hingga:</label>
                    <input type="date" name="masa_berlaku" class="form-control form-control-sm" value="{{ now()->addMonths(1)->toDateString() }}" required>
                </div>
            </div>
            <div class="modal-footer py-1">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
