@extends('layouts.app')

@section('title', 'Layanan & Tarif')

@section('content')
<div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
        <h3 class="mb-0 fw-bold" style="font-size: 32px; color: #143d3d; font-family: Georgia, 'Times New Roman', serif;">Daftar Paket Layanan & Tarif</h3>
        <small class="text-muted">Master paket layanan, tarif per satuan, dan urutan tahap proses cuci</small>
    </div>
    <button type="button" class="btn text-white fw-semibold shadow-sm" style="background-color: #1a4f4f; border-radius: 8px; font-size: 14px;" data-bs-toggle="modal" data-bs-target="#modalTambahLayanan">
        <i class="bi bi-plus-lg me-1"></i> Tambah Paket Layanan
    </button>
</div>

<div class="row g-3">
    @foreach ($layanans as $lay)
        <div class="col-lg-6">
            <div class="card h-100 mb-0">
                <div class="card-header d-flex justify-content-between align-items-center py-2">
                    <strong>{{ $lay->kode_layanan }} - {{ $lay->nama_layanan }}</strong>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-secondary">Satuan: {{ $lay->satuan_hitung }}</span>
                        <button type="button" class="btn btn-sm text-white py-1 px-2" style="background-color: #1a4f4f; font-size: 12px;" data-bs-toggle="modal" data-bs-target="#modalEditLayanan-{{ $lay->id }}">
                            <i class="bi bi-pencil-square me-1"></i> Edit
                        </button>
                    </div>
                </div>
                <div class="card-body small">
                    <p class="text-muted mb-2">{{ $lay->deskripsi }}</p>

                    <div class="mb-2 p-2 bg-light border rounded">
                        <strong>Urutan Tahap Pengerjaan:</strong>
                        <div class="mt-1">
                            @foreach ($lay->tahapProses as $tp)
                                <span class="badge bg-white text-dark border">{{ $tp->urutan }}. {{ $tp->nama_tahap }}</span>
                                @if (!$loop->last) &rarr; @endif
                            @endforeach
                        </div>
                    </div>

                    <strong>Daftar Tarif:</strong>
                    <table class="table table-bordered table-sm mt-1 mb-0">
                        <thead>
                            <tr>
                                <th>Kecepatan</th>
                                <th>Durasi</th>
                                <th>Tarif / {{ $lay->satuan_hitung }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($lay->tarifLayanan as $tl)
                                <tr>
                                    <td>{{ $tl->tingkatKecepatan->nama_kecepatan }}</td>
                                    <td>{{ $tl->tingkatKecepatan->durasi_jam }} Jam</td>
                                    <td class="fw-bold">Rp {{ number_format($tl->tarif_per_satuan, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- MODAL EDIT LAYANAN & TARIF -->
        <div class="modal fade" id="modalEditLayanan-{{ $lay->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <form action="{{ route('master.layanan.update', $lay->id) }}" method="POST" class="modal-content border-0 shadow" style="border-radius: 16px;">
                    @csrf
                    @method('PUT')
                    <div class="modal-header border-bottom" style="border-color: #f2ede2 !important;">
                        <h6 class="modal-title fw-bold" style="color: #143d3d;">Edit Paket Layanan: {{ $lay->kode_layanan }}</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="row g-3 mb-3">
                            <div class="col-md-8">
                                <label class="form-label small fw-bold">Nama Paket Layanan</label>
                                <input type="text" name="nama_layanan" class="form-control" value="{{ $lay->nama_layanan }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Satuan Hitung</label>
                                <select name="satuan_hitung" class="form-select" required>
                                    <option value="KG" {{ $lay->satuan_hitung === 'KG' ? 'selected' : '' }}>KG</option>
                                    <option value="PCS" {{ $lay->satuan_hitung === 'PCS' ? 'selected' : '' }}>PCS</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="2">{{ $lay->deskripsi }}</textarea>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label small fw-bold mb-0">Urutan Tahap Pengerjaan</label>
                                <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" onclick="addTahapRow('tahap-container-edit-{{ $lay->id }}')">
                                    <i class="bi bi-plus"></i> Tambah Tahap
                                </button>
                            </div>
                            <div id="tahap-container-edit-{{ $lay->id }}" class="d-grid gap-2">
                                @foreach ($lay->tahapProses as $tp)
                                    <div class="input-group input-group-sm tahap-row">
                                        <span class="input-group-text fw-bold tahap-num" style="min-width: 36px; justify-content: center; background-color: #faf7f2;">{{ $loop->iteration }}</span>
                                        <input type="text" name="tahap[]" class="form-control" value="{{ $tp->nama_tahap }}" placeholder="Nama tahap (mis. Dicuci)" required>
                                        <button type="button" class="btn btn-outline-secondary" onclick="moveTahapRow(this, -1)" title="Geser Naik"><i class="bi bi-arrow-up"></i></button>
                                        <button type="button" class="btn btn-outline-secondary" onclick="moveTahapRow(this, 1)" title="Geser Turun"><i class="bi bi-arrow-down"></i></button>
                                        <button type="button" class="btn btn-outline-danger" onclick="removeTahapRow(this)" title="Hapus Tahap"><i class="bi bi-trash"></i></button>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <label class="form-label small fw-bold mb-2">Tarif per Tingkat Kecepatan (Rp)</label>
                        @foreach ($lay->tarifLayanan as $tl)
                            <div class="input-group input-group-sm mb-2">
                                <span class="input-group-text" style="min-width: 150px; background-color: #faf7f2;">
                                    {{ $tl->tingkatKecepatan->nama_kecepatan }} ({{ $tl->tingkatKecepatan->durasi_jam }} Jam)
                                </span>
                                <input type="number" name="tarifs[{{ $tl->id }}]" class="form-control" value="{{ (int) $tl->tarif_per_satuan }}" min="0" step="500" required>
                            </div>
                        @endforeach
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

<!-- MODAL TAMBAH PAKET LAYANAN & TARIF -->
<div class="modal fade" id="modalTambahLayanan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <form action="{{ route('master.layanan.store') }}" method="POST" class="modal-content border-0 shadow" style="border-radius: 16px;">
            @csrf
            <div class="modal-header border-bottom" style="border-color: #f2ede2 !important;">
                <h6 class="modal-title fw-bold" style="color: #143d3d;">Tambah Paket Layanan & Tarif Baru</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3 mb-3">
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Kode Layanan</label>
                        <input type="text" name="kode_layanan" class="form-control" value="{{ $nextKode }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Nama Paket Layanan</label>
                        <input type="text" name="nama_layanan" class="form-control" placeholder="Contoh: Cuci Bedcover / Selimut" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Satuan Hitung</label>
                        <select name="satuan_hitung" class="form-select" required>
                            <option value="KG" selected>KG</option>
                            <option value="PCS">PCS</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="2" placeholder="Keterangan singkat paket layanan..."></textarea>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="form-label small fw-bold mb-0">Urutan Tahap Pengerjaan</label>
                        <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" onclick="addTahapRow('tahap-container-tambah')">
                            <i class="bi bi-plus"></i> Tambah Tahap
                        </button>
                    </div>
                    <div id="tahap-container-tambah" class="d-grid gap-2">
                        @foreach (['Dicuci', 'Dikeringkan', 'Disetrika'] as $defaultTahap)
                            <div class="input-group input-group-sm tahap-row">
                                <span class="input-group-text fw-bold tahap-num" style="min-width: 36px; justify-content: center; background-color: #faf7f2;">{{ $loop->iteration }}</span>
                                <input type="text" name="tahap[]" class="form-control" value="{{ $defaultTahap }}" placeholder="Nama tahap" required>
                                <button type="button" class="btn btn-outline-secondary" onclick="moveTahapRow(this, -1)" title="Geser Naik"><i class="bi bi-arrow-up"></i></button>
                                <button type="button" class="btn btn-outline-secondary" onclick="moveTahapRow(this, 1)" title="Geser Turun"><i class="bi bi-arrow-down"></i></button>
                                <button type="button" class="btn btn-outline-danger" onclick="removeTahapRow(this)" title="Hapus Tahap"><i class="bi bi-trash"></i></button>
                            </div>
                        @endforeach
                    </div>
                </div>

                <label class="form-label small fw-bold mb-2">Tarif per Tingkat Kecepatan (Rp)</label>
                @foreach ($kecepatans as $kec)
                    <div class="input-group input-group-sm mb-2">
                        <span class="input-group-text" style="min-width: 150px; background-color: #faf7f2;">
                            {{ $kec->nama_kecepatan }} ({{ $kec->durasi_jam }} Jam)
                        </span>
                        <input type="number" name="tarifs[{{ $kec->id }}]" class="form-control" value="7000" min="0" step="500" required>
                    </div>
                @endforeach
            </div>
            <div class="modal-footer border-top" style="border-color: #f2ede2 !important;">
                <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm text-white fw-semibold px-3" style="background-color: #1a4f4f;">Simpan Paket Baru</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function renumberTahap(container) {
        container.querySelectorAll('.tahap-row .tahap-num').forEach((el, idx) => {
            el.textContent = idx + 1;
        });
    }

    function addTahapRow(containerId) {
        const container = document.getElementById(containerId);
        const row = document.createElement('div');
        row.className = 'input-group input-group-sm tahap-row';
        row.innerHTML = `
            <span class="input-group-text fw-bold tahap-num" style="min-width: 36px; justify-content: center; background-color: #faf7f2;"></span>
            <input type="text" name="tahap[]" class="form-control" placeholder="Nama tahap baru" required>
            <button type="button" class="btn btn-outline-secondary" onclick="moveTahapRow(this, -1)" title="Geser Naik"><i class="bi bi-arrow-up"></i></button>
            <button type="button" class="btn btn-outline-secondary" onclick="moveTahapRow(this, 1)" title="Geser Turun"><i class="bi bi-arrow-down"></i></button>
            <button type="button" class="btn btn-outline-danger" onclick="removeTahapRow(this)" title="Hapus Tahap"><i class="bi bi-trash"></i></button>
        `;
        container.appendChild(row);
        renumberTahap(container);
    }

    function removeTahapRow(btn) {
        const container = btn.closest('[id^="tahap-container-"]');
        if (container.querySelectorAll('.tahap-row').length <= 1) {
            alert('Minimal harus ada 1 tahap pengerjaan.');
            return;
        }
        btn.closest('.tahap-row').remove();
        renumberTahap(container);
    }

    function moveTahapRow(btn, dir) {
        const row = btn.closest('.tahap-row');
        const container = row.parentElement;
        if (dir === -1 && row.previousElementSibling) {
            container.insertBefore(row, row.previousElementSibling);
        } else if (dir === 1 && row.nextElementSibling) {
            container.insertBefore(row.nextElementSibling, row);
        }
        renumberTahap(container);
    }
</script>
@endsection
