@extends('layouts.app')

@section('title', 'Pengantaran Saya - Kurir')

@section('content')
<div class="page-header d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div>
        <h3 class="mb-0 fw-bold" style="font-size: 32px; color: #143d3d; font-family: Georgia, 'Times New Roman', serif;">
            Pengantaran Saya - Kurir
        </h3>
        <p class="text-muted small mb-0 mt-1">Kelola penjemputan paket dari outlet dan pengantaran ke alamat pelanggan di wilayah Kediri.</p>
    </div>
</div>

<!-- BAGIAN 1: CUCIAN SELESAI SIAP DIANTAR (BELUM DIAMBIL KURIR) -->
@if (isset($cucianSiapDiantar) && $cucianSiapDiantar->isNotEmpty())
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 14px; overflow: hidden; border-left: 5px solid #1a4f4f !important; border: 1px solid #ebe5d8;">
        <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center" style="border-bottom: 1px solid #f2ede2;">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-box-seam fs-5" style="color: #1a4f4f;"></i>
                <span class="fw-bold" style="font-size: 15.5px; color: #143d3d;">
                    Cucian Selesai Siap Diantar (Khusus Wilayah Kediri)
                </span>
            </div>
            <span class="badge rounded-pill fw-semibold px-3 py-1" style="background-color: #d1fae5; color: #065f46; font-size: 12px;">
                {{ $cucianSiapDiantar->count() }} Paket Siap Diambil
            </span>
        </div>
        <div class="card-body p-4">
            <div class="row g-3">
                @foreach ($cucianSiapDiantar as $cs)
                    <div class="col-lg-6">
                        <div class="p-3 rounded-3 h-100 d-flex flex-column justify-content-between" style="background-color: #faf7f2; border: 1px solid #ebe5d8;">
                            <div>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <strong style="color: #1a4f4f; font-size: 15px;">{{ $cs->nomor_nota }}</strong>
                                    <span class="badge fw-semibold" style="background-color: #16a34a; color: #ffffff; border-radius: 6px; padding: 4px 10px; font-size: 11px;">
                                        Selesai Dicuci
                                    </span>
                                </div>
                                <div class="fw-semibold text-dark mb-1">{{ $cs->pelanggan->nama }} &bull; {{ $cs->pelanggan->no_hp }}</div>
                                <div class="text-muted small mb-2">
                                    <i class="bi bi-geo-alt me-1 text-danger"></i> {{ $cs->pelanggan->alamat }}
                                </div>
                                <div class="d-flex justify-content-between align-items-center small py-2 px-3 bg-white rounded border mb-3">
                                    <span>Ongkir Kediri: <strong>Rp {{ number_format($cs->biaya_antar, 0, ',', '.') }}</strong></span>
                                    <span>
                                        Status Bayar: 
                                        @if ($cs->sisa_bayar <= 0)
                                            <span class="badge bg-success">Lunas</span>
                                        @else
                                            <span class="badge bg-warning text-dark">Tagih COD: Rp {{ number_format($cs->sisa_bayar, 0, ',', '.') }}</span>
                                        @endif
                                    </span>
                                </div>
                            </div>
                            <form action="{{ route('pengantaran.ambil-cepat', $cs->id) }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="btn text-white fw-semibold w-100 py-2 shadow-sm" style="background-color: #1a4f4f; border-radius: 8px; font-size: 13.5px;">
                                    <i class="bi bi-bicycle me-1"></i> Ambil Paket & Mulai Antar Sekarang
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endif

<!-- BAGIAN 2: DAFTAR RUTE & TUGAS PENGANTARAN SAYA -->
<div class="row g-4">
    @forelse ($pengantarans as $p)
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="border-radius: 14px; overflow: hidden; border: 1px solid #ebe5d8;">
                <div class="card-header bg-white py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2" style="border-bottom: 1px solid #f2ede2;">
                    <div>
                        <strong class="text-dark" style="font-size: 15.5px;">{{ $p->nomor_pengantaran }}</strong>
                        <span class="text-muted small ms-2">&bull; {{ $p->tanggal->format('d/m/Y') }}</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        @php
                            $badgeStatusStyle = match($p->status) {
                                'Menunggu' => 'background-color: #f1f5f9; color: #475569; border: 1px solid #cbd5e1;',
                                'Diambil' => 'background-color: #fef3c7; color: #92400e; border: 1px solid #fde68a;',
                                'Dalam Perjalanan' => 'background-color: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd;',
                                'Selesai' => 'background-color: #d1fae5; color: #065f46; border: 1px solid #a7f3d0;',
                                default => 'background-color: #f1f5f9; color: #475569;'
                            };
                        @endphp
                        <span class="badge fw-semibold px-3 py-1" style="{{ $badgeStatusStyle }}; border-radius: 6px; font-size: 12px;">
                            {{ $p->status }}
                        </span>

                        @if ($p->status === 'Menunggu')
                            <form action="{{ route('pengantaran.update-status', $p->id) }}" method="POST" class="m-0">
                                @csrf
                                <input type="hidden" name="action" value="ambil">
                                <button type="submit" class="btn btn-sm text-white fw-semibold px-3 shadow-sm" style="background-color: #d97706; border-radius: 6px; font-size: 13px;">
                                    <i class="bi bi-box-arrow-in-right me-1"></i> Ambil Paket di Outlet
                                </button>
                            </form>
                        @elseif ($p->status === 'Diambil')
                            <form action="{{ route('pengantaran.update-status', $p->id) }}" method="POST" class="m-0">
                                @csrf
                                <input type="hidden" name="action" value="dalam_perjalanan">
                                <button type="submit" class="btn btn-sm text-white fw-semibold px-3 shadow-sm" style="background-color: #0284c7; border-radius: 6px; font-size: 13px;">
                                    <i class="bi bi-bicycle me-1"></i> Mulai Perjalanan Antar
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

                <div class="card-body p-4">
                    <div class="row g-3">
                        @foreach ($p->details->where('status', '!=', 'Diterima') as $d)
                            <div class="col-md-6">
                                <div class="p-3 rounded-3 h-100 d-flex flex-column justify-content-between shadow-sm" style="background-color: #faf7f2; border: 1px solid #ebe5d8;">
                                    <div>
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <strong style="color: #1a4f4f; font-size: 14.5px;">{{ $d->transaksi->nomor_nota }}</strong>
                                            <span class="badge bg-secondary" style="font-size: 11px;">Percobaan ke-{{ $d->percobaan_ke }}</span>
                                        </div>
                                        <div class="fw-semibold text-dark mb-1">{{ $d->transaksi->pelanggan->nama }} ({{ $d->transaksi->pelanggan->no_hp }})</div>
                                        <div class="text-muted small mb-2">
                                            <i class="bi bi-geo-alt me-1 text-danger"></i> {{ $d->transaksi->pelanggan->alamat }}
                                        </div>

                                        <div class="d-flex justify-content-between align-items-center small py-2 px-3 bg-white rounded border mb-3">
                                            <span>
                                                Status:
                                                @php
                                                    $clsD = match($d->status) {
                                                        'Diterima' => 'bg-success',
                                                        'Gagal' => 'bg-danger',
                                                        'Dalam Perjalanan' => 'bg-primary',
                                                        'Diambil' => 'bg-warning text-dark',
                                                        default => 'bg-secondary'
                                                    };
                                                @endphp
                                                <span class="badge {{ $clsD }}">{{ $d->status }}</span>
                                            </span>
                                            <span>
                                                @if ($d->transaksi->sisa_bayar > 0)
                                                    <strong class="text-danger">Tagih COD: Rp {{ number_format($d->transaksi->sisa_bayar, 0, ',', '.') }}</strong>
                                                @else
                                                    <span class="text-success fw-bold">Sudah Lunas</span>
                                                @endif
                                            </span>
                                        </div>

                                        @if ($d->alasan_gagal)
                                            <div class="alert alert-danger py-1 px-2 small mb-2">
                                                Alasan Gagal: {{ $d->alasan_gagal }}
                                            </div>
                                        @endif
                                    </div>

                                    @if (in_array($d->status, ['Menunggu', 'Diambil', 'Dalam Perjalanan']))
                                        <div class="d-flex gap-2">
                                            <form action="{{ route('pengantaran.update-status', $p->id) }}" method="POST" class="flex-fill m-0">
                                                @csrf
                                                <input type="hidden" name="action" value="update_detail">
                                                <input type="hidden" name="detail_id" value="{{ $d->id }}">
                                                <input type="hidden" name="detail_status" value="Diterima">
                                                <button type="submit" class="btn text-white fw-semibold w-100 py-2 shadow-sm" style="background-color: #16a34a; border-radius: 6px; font-size: 13px;" onclick="return confirm('Konfirmasi: Pakaian telah diserahkan dan diterima oleh pelanggan?')">
                                                    <i class="bi bi-check2-circle me-1"></i> Diterima Pelanggan
                                                </button>
                                            </form>

                                            <button type="button" class="btn btn-outline-danger fw-semibold px-3 py-2 shadow-sm" style="border-radius: 6px; font-size: 13px;" data-bs-toggle="modal" data-bs-target="#modalGagal-{{ $d->id }}">
                                                Gagal Antar
                                            </button>
                                        </div>

                                        <!-- MODAL GAGAL -->
                                        <div class="modal fade" id="modalGagal-{{ $d->id }}" tabindex="-1">
                                            <div class="modal-dialog modal-dialog-centered" style="max-width: 440px;">
                                                <form action="{{ route('pengantaran.update-status', $p->id) }}" method="POST" class="modal-content p-4 border-0 shadow" style="border-radius: 16px;">
                                                    @csrf
                                                    <input type="hidden" name="action" value="update_detail">
                                                    <input type="hidden" name="detail_id" value="{{ $d->id }}">
                                                    <input type="hidden" name="detail_status" value="Gagal">

                                                    <h6 class="fw-bold mb-3 text-dark">Lapor Pengantaran Gagal</h6>
                                                    <div class="mb-3">
                                                        <label class="form-label small fw-bold">Pilih Alasan Umum:</label>
                                                        <select class="form-select form-select-sm mb-2" onchange="document.getElementById('txtAlasan-{{ $d->id }}').value = this.value">
                                                            <option value="">-- Pilih Alasan --</option>
                                                            <option value="Pelanggan tidak ada di rumah (rumah kosong)">Rumah kosong / tidak ada orang</option>
                                                            <option value="Pagar terkunci dan nomor telepon tidak diangkat">Pagar terkunci, telepon tidak diangkat</option>
                                                            <option value="Pelanggan meminta dijadwalkan ulang besok">Pelanggan meminta tunda besok</option>
                                                        </select>
                                                        <textarea name="alasan_gagal" id="txtAlasan-{{ $d->id }}" class="form-control" rows="2" required placeholder="Tuliskan keterangan detail alasan gagal antar..."></textarea>
                                                    </div>
                                                    <div class="d-flex justify-content-end gap-2">
                                                        <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-danger btn-sm px-3">Simpan Gagal</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    @else
                                        <div class="p-2 bg-white rounded border text-center small text-success fw-semibold">
                                            <i class="bi bi-check-circle-fill me-1"></i> Pengantaran selesai pada {{ $d->waktu_diterima ? $d->waktu_diterima->format('d/m/Y H:i') : '-' }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @empty
        @if (!isset($cucianSiapDiantar) || $cucianSiapDiantar->isEmpty())
            <div class="col-12">
                <div class="card border-0 shadow-sm p-5 text-center text-muted" style="border-radius: 14px; border: 1px solid #ebe5d8;">
                    <i class="bi bi-bicycle fs-1 text-muted mb-2"></i>
                    <h5 class="fw-bold text-dark">Belum Ada Tugas Pengantaran</h5>
                    <p class="mb-0">Saat ini belum ada pesanan cucian antar-jemput yang siap diantar.</p>
                </div>
            </div>
        @endif
    @endforelse
</div>

<!-- BAGIAN 3: DROPDOWN RIWAYAT PENGANTARAN SELESAI (DI TARUH PALING BAWAH) -->
@if (isset($pengantaransSelesai) && $pengantaransSelesai->isNotEmpty())
    <div class="mt-4 pt-2">
        <div class="card border-0 shadow-sm" style="border-radius: 14px; overflow: hidden; border: 1px solid #ebe5d8;">
            <button class="btn w-100 bg-white py-3 px-4 d-flex justify-content-between align-items-center text-start border-0" type="button" data-bs-toggle="collapse" data-bs-target="#collapseRiwayatSelesai" aria-expanded="false" aria-controls="collapseRiwayatSelesai">
                <div class="d-flex align-items-center gap-2">
                    <span class="fw-bold" style="font-size: 15.5px; color: #143d3d;">
                        Riwayat Pengantaran Selesai
                    </span>
                    <span class="text-muted" style="font-size: 14px;">
                        ({{ $totalPesananSelesai }} pesanan selesai)
                    </span>
                </div>
                <i class="bi bi-chevron-down text-muted fs-5"></i>
            </button>

            <div class="collapse" id="collapseRiwayatSelesai">
                <div class="card-body p-4 pt-2 border-top" style="border-color: #f2ede2 !important; background-color: #faf7f2;">
                    <div class="row g-3">
                        @foreach ($pengantaransSelesai as $ps)
                            <div class="col-12">
                                <div class="card border-0 shadow-sm" style="border-radius: 12px; border: 1px solid #ebe5d8;">
                                    <div class="card-header bg-white py-2 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2" style="border-bottom: 1px solid #f2ede2;">
                                        <div>
                                            <strong class="text-dark" style="font-size: 14.5px;">{{ $ps->nomor_pengantaran }}</strong>
                                            <span class="text-muted small ms-2">&bull; {{ $ps->tanggal->format('d/m/Y') }}</span>
                                        </div>
                                        <span class="badge fw-semibold px-3 py-1" style="background-color: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; border-radius: 6px; font-size: 12px;">
                                            Selesai
                                        </span>
                                    </div>
                                    <div class="card-body p-3">
                                        <div class="row g-3">
                                            @foreach ($ps->details as $ds)
                                                <div class="col-md-6">
                                                    <div class="p-3 rounded-3 h-100 d-flex flex-column justify-content-between" style="background-color: #faf7f2; border: 1px solid #ebe5d8;">
                                                        <div>
                                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                                <strong style="color: #1a4f4f; font-size: 14px;">{{ $ds->transaksi->nomor_nota }}</strong>
                                                                <span class="badge bg-secondary" style="font-size: 11px;">Percobaan ke-{{ $ds->percobaan_ke }}</span>
                                                            </div>
                                                            <div class="fw-semibold text-dark mb-1 small">{{ $ds->transaksi->pelanggan->nama }} ({{ $ds->transaksi->pelanggan->no_hp }})</div>
                                                            <div class="text-muted small mb-2">
                                                                <i class="bi bi-geo-alt me-1 text-danger"></i> {{ $ds->transaksi->pelanggan->alamat }}
                                                            </div>
                                                        </div>
                                                        <div class="p-2 bg-white rounded border text-center small text-success fw-semibold">
                                                            <i class="bi bi-check-circle-fill me-1"></i> Pengantaran selesai pada {{ $ds->waktu_diterima ? $ds->waktu_diterima->format('d/m/Y H:i') : '-' }}
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection
