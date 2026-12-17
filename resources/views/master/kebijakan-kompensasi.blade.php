@extends('layouts.app')

@section('title', 'Kebijakan Kompensasi')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h5 class="mb-0 fw-bold">Kebijakan Kompensasi & Ganti Rugi</h5>
        <small class="text-muted">Ketentuan batas ganti rugi jika terjadi kerusakan atau kehilangan pakaian</small>
    </div>
</div>

<div class="row g-3">
    @foreach ($kebijakans as $k)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 mb-0">
                <div class="card-header d-flex justify-content-between align-items-center py-2">
                    <strong>Kasus: {{ $k->jenis_kasus }}</strong>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-secondary">Kategori: {{ $k->jenis_pakaian }}</span>
                        <button type="button" class="btn btn-sm text-white py-1 px-2" style="background-color: #1a4f4f; font-size: 12px;" data-bs-toggle="modal" data-bs-target="#modalEditKompensasi-{{ $k->id }}">
                            <i class="bi bi-pencil-square me-1"></i> Edit
                        </button>
                    </div>
                </div>
                <div class="card-body small">
                    <div class="p-2 border rounded bg-light mb-2">
                        <div>Rumus: <strong>{{ $k->faktor_pengali }}x Biaya Cuci Satuan</strong></div>
                        <div class="text-danger fw-semibold">Batas Maks: Rp {{ number_format($k->batas_maksimal, 0, ',', '.') }}</div>
                    </div>
                    <div class="text-muted">{{ $k->keterangan }}</div>
                </div>
            </div>
        </div>

        <!-- MODAL EDIT KEBIJAKAN KOMPENSASI -->
        <div class="modal fade" id="modalEditKompensasi-{{ $k->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <form action="{{ route('master.kompensasi.update', $k->id) }}" method="POST" class="modal-content border-0 shadow" style="border-radius: 16px;">
                    @csrf
                    @method('PUT')
                    <div class="modal-header border-bottom" style="border-color: #f2ede2 !important;">
                        <h6 class="modal-title fw-bold" style="color: #143d3d;">Edit Kebijakan Kompensasi</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Jenis Kasus</label>
                            <input type="text" name="jenis_kasus" class="form-control" value="{{ $k->jenis_kasus }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Kategori Pakaian</label>
                            <input type="text" name="jenis_pakaian" class="form-control" value="{{ $k->jenis_pakaian }}" required>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label small fw-bold">Faktor Pengali (x)</label>
                                <input type="number" name="faktor_pengali" class="form-control" value="{{ $k->faktor_pengali }}" min="0" step="0.5" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-bold">Batas Maksimal (Rp)</label>
                                <input type="number" name="batas_maksimal" class="form-control" value="{{ (int) $k->batas_maksimal }}" min="0" step="5000" required>
                            </div>
                        </div>
                        <div class="mb-0">
                            <label class="form-label small fw-bold">Keterangan</label>
                            <textarea name="keterangan" class="form-control" rows="2">{{ $k->keterangan }}</textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-top" style="border-color: #f2ede2 !important;">
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-sm text-white fw-semibold px-3" style="background-color: #1a4f4f;">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach
</div>
@endsection
