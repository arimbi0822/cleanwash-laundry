@extends('layouts.app')

@section('title', 'Jadwalkan Pengantaran')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h5 class="mb-0 fw-bold">Jadwalkan Pengantaran Baru</h5>
        <small class="text-muted">Pilih kurir, tanggal, dan paket cucian selesai yang akan diantar</small>
    </div>
    <a href="{{ route('pengantaran.index') }}" class="btn btn-outline-secondary btn-sm">
        &larr; Kembali ke Daftar
    </a>
</div>

<form action="{{ route('pengantaran.store') }}" method="POST">
    @csrf

    <div class="row g-3">
        <div class="col-lg-4">
            <div class="card mb-0">
                <div class="card-header">
                    Data Pengantaran
                </div>
                <div class="card-body small">
                    <div class="mb-2">
                        <label class="form-label">No. Pengantaran:</label>
                        <input type="text" name="nomor_pengantaran" class="form-control form-control-sm bg-light fw-bold" value="{{ $autoNomor }}" readonly>
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Kurir Petugas:</label>
                        <select name="kurir_id" class="form-select form-select-sm" required>
                            <option value="">-- Pilih Kurir --</option>
                            @foreach ($kurirs as $k)
                                <option value="{{ $k->id }}">{{ $k->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Tanggal Pengantaran:</label>
                        <input type="date" name="tanggal" class="form-control form-control-sm" value="{{ now()->toDateString() }}" min="{{ now()->toDateString() }}" required>
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Arah Operasional:</label>
                        <select name="arah" class="form-select form-select-sm" required>
                            <option value="antar">Antar (Kirim ke Pelanggan)</option>
                            <option value="jemput">Jemput (Ambil Cucian)</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Catatan Rute:</label>
                        <textarea name="catatan" class="form-control form-control-sm" rows="2" placeholder="Catatan jalan..."></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary btn-sm w-100 py-2">
                        Simpan Jadwal Pengantaran
                    </button>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card mb-0">
                <div class="card-header">
                    Pilih Cucian Selesai untuk Diantar
                </div>
                <div class="card-body p-0">
                    @if ($transaksiSiapAntar->isEmpty())
                        <div class="text-center text-muted p-4 small">
                            Tidak ada transaksi antar-jemput yang siap dijadwalkan saat ini.
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm mb-0 small align-middle">
                                <thead>
                                    <tr>
                                        <th style="width: 5%;" class="text-center">Pilih</th>
                                        <th>No. Nota</th>
                                        <th>Pelanggan</th>
                                        <th>Alamat Tujuan</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($transaksiSiapAntar as $item)
                                        <tr>
                                            <td class="text-center">
                                                <input type="checkbox" name="transaksi_ids[]" value="{{ $item->id }}" class="form-check-input" checked>
                                            </td>
                                            <td class="fw-bold">{{ $item->nomor_nota }}</td>
                                            <td>{{ $item->pelanggan->nama }}</td>
                                            <td>{{ $item->pelanggan->alamat ?: 'Alamat kosong' }}</td>
                                            <td><span class="badge bg-success">{{ $item->status_proses }}</span></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
