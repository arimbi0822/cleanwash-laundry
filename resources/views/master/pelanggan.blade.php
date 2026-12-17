@extends('layouts.app')

@section('title', 'Data Pelanggan')

@section('content')
<div class="page-header d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div>
        <h3 class="mb-0 fw-bold" style="font-size: 32px; color: #143d3d; font-family: Georgia, 'Times New Roman', serif;">Data Pelanggan</h3>
    </div>
    <button type="button" class="btn btn-primary px-3 py-2 fw-semibold shadow-sm" style="background-color: #1a4f4f; border-color: #1a4f4f; border-radius: 8px;" data-bs-toggle="modal" data-bs-target="#modalTambahPelanggan">
        + Tambah Pelanggan
    </button>
</div>

<div class="card border-0 shadow-sm mb-4" style="border-radius: 16px;">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 text-center">
            <thead>
                <tr>
                    <th class="text-center">Kode</th>
                    <th class="text-center">Nama Pelanggan</th>
                    <th class="text-center">No. HP</th>
                    <th class="text-center">Alamat</th>
                    <th class="text-center">Total Cucian</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pelanggans as $p)
                    <tr>
                        <td class="fw-bold text-center" style="color: #143d3d;">{{ $p->kode_pelanggan }}</td>
                        <td class="text-center fw-semibold text-dark">{{ $p->nama }}</td>
                        <td class="text-center">{{ $p->no_hp }}</td>
                        <td class="text-center">{{ $p->alamat ?: '-' }}</td>
                        <td class="text-center fw-semibold">{{ $p->transaksi_count }} Kali</td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <button type="button" class="btn btn-sm fw-semibold text-white px-3 py-1 shadow-sm" style="background-color: #1a4f4f; border: 1px solid #1a4f4f; border-radius: 6px; font-size: 13px;" data-bs-toggle="modal" data-bs-target="#modalEditPelanggan_{{ $p->id }}" title="Edit Data Pelanggan">
                                    <i class="bi bi-pencil-square me-1"></i> Edit
                                </button>
                                <button type="button" class="btn btn-sm fw-semibold text-white px-3 py-1 shadow-sm" style="background-color: #dc2626; border: 1px solid #dc2626; border-radius: 6px; font-size: 13px;" data-bs-toggle="modal" data-bs-target="#modalHapusPelanggan_{{ $p->id }}" title="Hapus Pelanggan">
                                    <i class="bi bi-trash3 me-1"></i> Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Belum ada data pelanggan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($pelanggans->hasPages())
        <div class="card-footer py-2 bg-white" style="border-top: 1px solid #f2ede2;">
            {{ $pelanggans->links() }}
        </div>
    @endif
</div>

<!-- MODAL TAMBAH PELANGGAN -->
<div class="modal fade" id="modalTambahPelanggan" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('master.pelanggan.store') }}" method="POST" class="modal-content" style="border-radius: 14px;">
            @csrf
            <div class="modal-header py-3 px-4" style="border-bottom: 1px solid #f2ede2;">
                <h6 class="modal-title fw-bold" style="color: #143d3d;">Tambah Pelanggan Baru</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Nama Lengkap:</label>
                    <input type="text" name="nama" class="form-control" required style="border-radius: 8px;" placeholder="Contoh: Budi Santoso">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">No. HP / WhatsApp:</label>
                    <input type="text" name="no_hp" class="form-control" required style="border-radius: 8px;" placeholder="Contoh: 081234567890">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Alamat Lengkap:</label>
                    <textarea name="alamat" class="form-control" rows="2" style="border-radius: 8px;" placeholder="Alamat rumah / domisili"></textarea>
                </div>
            </div>
            <div class="modal-footer py-3 px-4" style="border-top: 1px solid #f2ede2;">
                <button type="button" class="btn text-white fw-semibold px-4 py-2" style="background-color: #64748b; border: none; border-radius: 8px; font-size: 14px;" data-bs-dismiss="modal">Tutup</button>
                <button type="submit" class="btn text-white fw-semibold px-4 py-2 shadow-sm" style="background-color: #1a4f4f; border: none; border-radius: 8px; font-size: 14px;">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT PELANGGAN UNTUK SETIAP PELANGGAN -->
@foreach ($pelanggans as $p)
<div class="modal fade" id="modalEditPelanggan_{{ $p->id }}" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('master.pelanggan.update', $p->id) }}" method="POST" class="modal-content" style="border-radius: 14px;">
            @csrf
            @method('PUT')
            <div class="modal-header py-3 px-4" style="border-bottom: 1px solid #f2ede2;">
                <h6 class="modal-title fw-bold" style="color: #143d3d;">Edit Data Pelanggan ({{ $p->kode_pelanggan }})</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4 text-start">
                <div class="mb-3">
                    <label class="form-label small fw-bold text-dark">Nama Lengkap:</label>
                    <input type="text" name="nama" class="form-control" value="{{ $p->nama }}" required style="border-radius: 8px;">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold text-dark">No. HP / WhatsApp:</label>
                    <input type="text" name="no_hp" class="form-control" value="{{ $p->no_hp }}" required style="border-radius: 8px;">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold text-dark">Alamat Lengkap:</label>
                    <textarea name="alamat" class="form-control" rows="2" style="border-radius: 8px;">{{ $p->alamat }}</textarea>
                </div>
            </div>
            <div class="modal-footer py-3 px-4" style="border-top: 1px solid #f2ede2;">
                <button type="button" class="btn text-white fw-semibold px-4 py-2" style="background-color: #64748b; border: none; border-radius: 8px; font-size: 14px;" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn text-white fw-semibold px-4 py-2 shadow-sm" style="background-color: #1a4f4f; border: none; border-radius: 8px; font-size: 14px;">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL KONFIRMASI HAPUS PELANGGAN -->
<div class="modal fade" id="modalHapusPelanggan_{{ $p->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 440px;">
        <div class="modal-content text-center p-4" style="border-radius: 16px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.15); background: #ffffff;">
            <div class="mx-auto mb-3" style="width: 58px; height: 58px; border-radius: 50%; background-color: #fee2e2; color: #dc2626; display: flex; align-items: center; justify-content: center; font-size: 26px;">
                <i class="bi bi-trash3"></i>
            </div>
            <h5 class="fw-bold mb-2" style="color: #143d3d; font-size: 18px;">Hapus Data Pelanggan?</h5>
            <p class="text-muted mb-4" style="font-size: 14px; line-height: 1.5;">
                Apakah Anda yakin ingin menghapus data <strong>{{ $p->nama }}</strong> ({{ $p->kode_pelanggan }})? Tindakan ini tidak dapat dibatalkan.
            </p>
            <div class="d-flex justify-content-center gap-2">
                <button type="button" class="btn text-white fw-semibold px-4 py-2" style="background-color: #64748b; border: none; border-radius: 8px; font-size: 14px;" data-bs-dismiss="modal">
                    Batal
                </button>
                <form action="{{ route('master.pelanggan.destroy', $p->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn text-white fw-semibold px-4 py-2 shadow-sm" style="background-color: #dc2626; border: none; border-radius: 8px; font-size: 14px;">
                        Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach
@endsection
