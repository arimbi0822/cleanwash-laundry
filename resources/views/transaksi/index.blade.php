@extends('layouts.app')

@section('title', 'Daftar Transaksi')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0" style="font-size: 32px; color: #143d3d; font-family: Georgia, 'Times New Roman', serif;">
            Daftar Transaksi Laundry
        </h3>
    </div>
    <div class="mt-2 mt-sm-0">
        <a href="{{ route('transaksi.create') }}" class="btn btn-primary px-4 py-2 fw-bold shadow-sm" style="font-size: 16px; background-color: #1a4f4f; border-color: #1a4f4f; border-radius: 10px;">
            <i class="bi bi-plus-lg me-1"></i> Transaksi Baru
        </a>
    </div>
</div>

<!-- FILTER PENCARIAN -->
<div class="card mb-4 shadow-sm border-0">
    <div class="card-body p-3">
        <form action="{{ route('transaksi.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-white text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Cari nama pelanggan / no. nota..." value="{{ request('search') }}">
                </div>
            </div>

            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">Semua Status Pengerjaan</option>
                    <option value="Diterima" {{ request('status') === 'Diterima' ? 'selected' : '' }}>Diterima (Antrean)</option>
                    <option value="Dicuci" {{ request('status') === 'Dicuci' ? 'selected' : '' }}>Sedang Dicuci</option>
                    <option value="Dikeringkan" {{ request('status') === 'Dikeringkan' ? 'selected' : '' }}>Dikeringkan</option>
                    <option value="Disetrika" {{ request('status') === 'Disetrika' ? 'selected' : '' }}>Disetrika</option>
                    <option value="Selesai" {{ request('status') === 'Selesai' ? 'selected' : '' }}>Selesai (Siap Ambil)</option>
                    <option value="Dibatalkan" {{ request('status') === 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
            </div>

            <div class="col-md-3">
                <select name="pembayaran" class="form-select">
                    <option value="">Semua Status Bayar</option>
                    <option value="Belum Bayar" {{ request('pembayaran') === 'Belum Bayar' ? 'selected' : '' }}>Belum Bayar</option>
                    <option value="Uang Muka" {{ request('pembayaran') === 'Uang Muka' ? 'selected' : '' }}>Uang Muka (DP)</option>
                    <option value="Lunas" {{ request('pembayaran') === 'Lunas' ? 'selected' : '' }}>Lunas</option>
                    <option value="Belum Lunas" {{ request('pembayaran') === 'Belum Lunas' ? 'selected' : '' }}>Bayar Saat Ambil</option>
                </select>
            </div>

            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Cari</button>
            </div>
        </form>
    </div>
</div>

<!-- TABEL TRANSAKSI -->
<div class="card shadow-sm border">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No. Nota</th>
                    <th>Pelanggan</th>
                    <th>Tgl Masuk</th>
                    <th>Total Biaya</th>
                    <th>Sisa Bayar</th>
                    <th>Status Pengerjaan</th>
                    <th>Status Bayar</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transaksis as $t)
                    <tr>
                        <td class="fw-bold">
                            <a href="{{ route('transaksi.show', $t->id) }}" class="text-decoration-none fw-bold" style="color: #143d3d;" title="Lihat Detail Nota">
                                {{ $t->nomor_nota }}
                            </a>
                            <small class="text-muted d-block" style="font-size: 13px;">({{ ucfirst($t->jenis_penerimaan) }})</small>
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $t->pelanggan->nama }}</div>
                            <small class="text-muted">{{ $t->pelanggan->no_hp }}</small>
                        </td>
                        <td>{{ $t->tanggal_terima->format('d/m/Y H:i') }}</td>
                        <td class="fw-semibold">Rp {{ number_format($t->total_setelah_diskon, 0, ',', '.') }}</td>
                        <td>
                            @if ($t->sisa_bayar > 0)
                                <span class="text-danger fw-bold">Rp {{ number_format($t->sisa_bayar, 0, ',', '.') }}</span>
                            @else
                                <span class="badge bg-success">Lunas</span>
                            @endif
                        </td>
                        <td>
                            @php
                                $badgeStyle = match($t->status_proses) {
                                    'Diterima' => 'background-color: #64748b; color: #ffffff;',
                                    'Dicuci' => 'background-color: #0284c7; color: #ffffff;',
                                    'Dikeringkan' => 'background-color: #d97706; color: #ffffff;',
                                    'Disetrika' => 'background-color: #0d9488; color: #ffffff;',
                                    'Selesai' => 'background-color: #16a34a; color: #ffffff;',
                                    'Dibatalkan' => 'background-color: #dc2626; color: #ffffff;',
                                    default => 'background-color: #64748b; color: #ffffff;'
                                };
                            @endphp
                            <span class="badge fw-semibold shadow-sm" style="{{ $badgeStyle }} border-radius: 6px; padding: 6px 12px; font-size: 12px; letter-spacing: 0.3px;">
                                {{ $t->status_proses }}
                            </span>
                        </td>
                        <td>
                            @if ($t->status_pembayaran === 'Lunas')
                                <span class="badge fw-semibold shadow-sm" style="background-color: #16a34a; color: #ffffff; border-radius: 6px; padding: 6px 12px; font-size: 12px;">
                                    Lunas
                                </span>
                            @elseif ($t->status_pembayaran === 'Uang Muka')
                                <span class="badge fw-semibold shadow-sm" style="background-color: #ea580c; color: #ffffff; border-radius: 6px; padding: 6px 12px; font-size: 12px;">
                                    Uang Muka
                                </span>
                            @elseif ($t->status_pembayaran === 'Belum Lunas')
                                <span class="badge fw-semibold shadow-sm" style="background-color: #dc2626; color: #ffffff; border-radius: 6px; padding: 6px 12px; font-size: 12px;">
                                    Belum Lunas
                                </span>
                            @else
                                <span class="badge fw-semibold shadow-sm" style="background-color: #64748b; color: #ffffff; border-radius: 6px; padding: 6px 12px; font-size: 12px;">
                                    Belum Bayar
                                </span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center align-items-center gap-2">
                                <a href="{{ route('transaksi.show', $t->id) }}" class="btn btn-sm fw-semibold text-white px-3 py-1 shadow-sm" style="background-color: #1a4f4f; border-radius: 6px; font-size: 13px;" title="Lihat Detail Nota">
                                    <i class="bi bi-receipt me-1"></i> Lihat Nota
                                </a>

                                @if (!in_array($t->status_proses, ['Dibatalkan']) && !($t->status_proses === 'Selesai' && $t->tanggal_diambil))
                                    <button type="button" class="btn btn-sm fw-semibold text-white px-3 py-1 shadow-sm" style="background-color: #dc2626; border-radius: 6px; font-size: 13px;" data-bs-toggle="modal" data-bs-target="#modalBatal_{{ $t->id }}" title="Batalkan Transaksi">
                                        Batalkan
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-3 text-muted">
                            Data transaksi tidak ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($transaksis->hasPages())
        <div class="card-footer py-2">
            {{ $transaksis->links() }}
        </div>
    @endif
</div>

<!-- MODAL BATALKAN TRANSAKSI UNTUK SETIAP TRANSAKSI -->
@foreach ($transaksis as $t)
    @if (!in_array($t->status_proses, ['Dibatalkan']) && !($t->status_proses === 'Selesai' && $t->tanggal_diambil))
    <div class="modal fade" id="modalBatal_{{ $t->id }}" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 440px;">
            <form action="{{ route('transaksi.batal', $t->id) }}" method="POST" class="modal-content text-start p-4" style="border-radius: 16px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.15); background: #ffffff;">
                @csrf
                <div class="mx-auto mb-3" style="width: 58px; height: 58px; border-radius: 50%; background-color: #fee2e2; color: #dc2626; display: flex; align-items: center; justify-content: center; font-size: 26px;">
                    <i class="bi bi-x-circle"></i>
                </div>
                <h5 class="fw-bold mb-2 text-center" style="color: #143d3d; font-size: 18px;">Batalkan Transaksi?</h5>
                <p class="text-muted mb-3 text-center" style="font-size: 13.5px;">
                    Nomor Nota: <strong>{{ $t->nomor_nota }}</strong> &bull; Pelanggan: <strong>{{ $t->pelanggan->nama }}</strong>
                </p>
                <div class="mb-3">
                    <label class="form-label small fw-bold text-dark">Alasan Pembatalan:</label>
                    <textarea name="alasan_batal" class="form-control" rows="2" required placeholder="Contoh: Dibatalkan atas permintaan pelanggan / salah pilih paket" style="border-radius: 8px; font-size: 13.5px;"></textarea>
                </div>
                <div class="d-flex justify-content-center gap-2">
                    <button type="button" class="btn text-white fw-semibold px-4 py-2" style="background-color: #64748b; border: none; border-radius: 8px; font-size: 14px;" data-bs-dismiss="modal">
                        Tutup
                    </button>
                    <button type="submit" class="btn text-white fw-semibold px-4 py-2 shadow-sm" style="background-color: #dc2626; border: none; border-radius: 8px; font-size: 14px;">
                        Ya, Batalkan
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif
@endforeach
@endsection
