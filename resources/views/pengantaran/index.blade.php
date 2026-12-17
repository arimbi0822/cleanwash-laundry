@extends('layouts.app')

@section('title', 'Data Pengantaran')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h3 class="mb-0 fw-bold" style="font-size: 32px; color: #143d3d; font-family: Georgia, 'Times New Roman', serif;">Data Pengantaran & Layanan Antar-Jemput</h3>
        <small class="text-muted">Jadwal pengiriman dan penjemputan cucian oleh kurir</small>
    </div>
    <div class="d-flex gap-1">
        <a href="{{ route('pengantaran.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Jadwalkan Pengantaran
        </a>
        <a href="{{ route('pengantaran.kurir') }}" class="btn btn-outline-secondary btn-sm">
            Halaman Kurir
        </a>
    </div>
</div>

<!-- GAGAL ANTAR PERLU JADWAL ULANG -->
@if ($gagalList->isNotEmpty())
    <div class="card border-danger mb-3">
        <div class="card-header bg-danger text-white py-2">
            Pengantaran Gagal - Perlu Jadwal Ulang
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-sm mb-0 small">
                <thead>
                    <tr>
                        <th>No. Nota</th>
                        <th>Pelanggan</th>
                        <th>Alamat</th>
                        <th>Percobaan</th>
                        <th>Alasan Gagal</th>
                        <th class="text-center">Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($gagalList as $fail)
                        <tr>
                            <td class="fw-bold">{{ $fail->transaksi->nomor_nota }}</td>
                            <td>{{ $fail->transaksi->pelanggan->nama }}</td>
                            <td>{{ $fail->transaksi->pelanggan->alamat }}</td>
                            <td>Ke-{{ $fail->percobaan_ke }} / 3</td>
                            <td class="text-danger">{{ $fail->alasan_gagal }}</td>
                            <td class="text-center">
                                @if ($fail->percobaan_ke < 3)
                                    <button type="button" class="btn btn-sm btn-outline-danger py-0" data-bs-toggle="modal" data-bs-target="#modalReschedule-{{ $fail->id }}">
                                        Jadwalkan Ulang
                                    </button>
                                @else
                                    <span class="badge bg-secondary">Batas 3x Habis (Ambil Sendiri)</span>
                                @endif
                            </td>
                        </tr>

                        <!-- MODAL JADWAL ULANG -->
                        <div class="modal fade" id="modalReschedule-{{ $fail->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <form action="{{ route('pengantaran.jadwal-ulang', $fail->id) }}" method="POST" class="modal-content">
                                    @csrf
                                    <div class="modal-header">
                                        <h6 class="modal-title fw-bold">Jadwalkan Ulang (Percobaan Ke-{{ $fail->percobaan_ke + 1 }})</h6>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body small">
                                        <div class="mb-2">
                                            <label class="form-label">Tanggal Baru:</label>
                                            <input type="date" name="tanggal_baru" class="form-control form-control-sm" value="{{ now()->addDay()->toDateString() }}" min="{{ now()->toDateString() }}" required>
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label">Pilih Kurir:</label>
                                            <select name="kurir_id" class="form-select form-select-sm" required>
                                                @foreach (\App\Models\User::whereIn('role', ['kurir', 'admin'])->get() as $k)
                                                    <option value="{{ $k->id }}">{{ $k->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label">Catatan Tambahan:</label>
                                            <textarea name="catatan" class="form-control form-control-sm" rows="2" placeholder="Catatan untuk kurir..."></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer py-1">
                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                                        <button type="submit" class="btn btn-danger btn-sm">Simpan Jadwal</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif

<!-- DAFTAR PENGANTARAN -->
<div class="card mb-0">
    <div class="card-header">
        Daftar Jadwal Pengantaran Kurir
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-hover table-striped align-middle mb-0 small">
            <thead>
                <tr>
                    <th>No. Pengantaran</th>
                    <th>Kurir</th>
                    <th>Tanggal</th>
                    <th>Arah</th>
                    <th>Jumlah Paket</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pengantarans as $p)
                    <tr>
                        <td class="fw-bold">{{ $p->nomor_pengantaran }}</td>
                        <td>{{ $p->kurir->name }}</td>
                        <td>{{ $p->tanggal->format('d/m/Y') }}</td>
                        <td>{{ ucfirst($p->arah) }}</td>
                        <td>{{ $p->details->count() }} Paket</td>
                        <td><span class="badge bg-secondary">{{ $p->status }}</span></td>
                        <td class="text-center">
                            <a href="{{ route('pengantaran.show', $p->id) }}" class="btn btn-outline-secondary btn-sm py-0">
                                Rincian Paket
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-3">Belum ada jadwal pengantaran.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($pengantarans->hasPages())
        <div class="card-footer py-2">
            {{ $pengantarans->links() }}
        </div>
    @endif
</div>
@endsection
