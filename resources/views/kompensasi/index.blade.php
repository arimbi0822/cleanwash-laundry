@extends('layouts.app')

@section('title', 'Laporan Kerusakan & Kehilangan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0" style="font-size: 32px; color: #143d3d; font-family: Georgia, 'Times New Roman', serif;">
            Laporan Kerusakan & Kehilangan Pakaian
        </h3>
    </div>
    <div class="mt-2 mt-sm-0">
        <button type="button" class="btn btn-primary px-3 py-2 fw-semibold shadow-sm" style="background-color: #1a4f4f; border-color: #1a4f4f; border-radius: 8px;" data-bs-toggle="modal" data-bs-target="#modalTambahKerusakan">
            <i class="bi bi-plus-lg me-1"></i> Buat Laporan Baru
        </button>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-bordered table-hover table-striped align-middle mb-0 small">
            <thead>
                <tr>
                    <th>Tgl Laporan</th>
                    <th>No. Nota</th>
                    <th>Pelanggan</th>
                    <th>Item Pakaian</th>
                    <th>Kasus</th>
                    <th>Nilai Ganti Rugi</th>
                    <th>Status</th>
                    <th>Pelapor</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($laporans as $lap)
                    <tr>
                        <td>{{ $lap->tanggal_laporan->format('d/m/Y H:i') }}</td>
                        <td>
                            <a href="{{ route('transaksi.show', $lap->transaksi_id) }}" class="fw-bold text-decoration-none">
                                {{ $lap->transaksi->nomor_nota }}
                            </a>
                        </td>
                        <td>{{ $lap->transaksi->pelanggan->nama }}</td>
                        <td>
                            {{ $lap->detailPakaian->nama_pakaian }}
                            <span class="text-muted">({{ $lap->jumlah_barang ?? 1 }} barang)</span>
                        </td>
                        <td>
                            @php
                                $kasusBadge = match($lap->jenis_kasus) {
                                    'Rusak' => 'bg-warning text-dark',
                                    'Tertukar' => 'bg-info text-dark',
                                    default => 'bg-danger',
                                };
                            @endphp
                            <span class="badge {{ $kasusBadge }}">
                                {{ $lap->jenis_kasus }}
                            </span>
                        </td>
                        <td class="fw-bold text-danger">Rp {{ number_format($lap->nilai_kompensasi, 0, ',', '.') }}</td>
                        <td><span class="badge bg-secondary">{{ $lap->status_persetujuan }}</span></td>
                        <td>{{ $lap->pelapor->name ?? '-' }}</td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('kompensasi.show', $lap->id) }}" class="btn btn-outline-secondary py-0">Lihat</a>
                                <a href="{{ route('kompensasi.print', $lap->id) }}" target="_blank" class="btn btn-outline-secondary py-0"><i class="bi bi-printer"></i></a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-3">Belum ada laporan kerusakan/kehilangan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($laporans->hasPages())
        <div class="card-footer py-2">
            {{ $laporans->links() }}
        </div>
    @endif
</div>

<!-- MODAL TAMBAH LAPORAN KERUSAKAN -->
<div class="modal fade" id="modalTambahKerusakan" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('kompensasi.store') }}" method="POST" class="modal-content" style="border-radius: 14px;">
            @csrf
            <div class="modal-header py-3 px-4" style="border-bottom: 1px solid #f2ede2;">
                <h6 class="modal-title fw-bold" style="color: #143d3d;">Tambah Laporan Kerusakan Baru</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Pilih Transaksi Laundry:</label>
                    <select name="transaksi_id" id="modalTrxSelect" class="form-select" required onchange="loadDetailPakaianModal(this.value)" style="border-radius: 8px;">
                        <option value="">-- Pilih Transaksi --</option>
                        @foreach ($transaksiAktif as $trx)
                            <option value="{{ $trx->id }}" {{ ($selectedTransaksiId == $trx->id) ? 'selected' : '' }}>
                                {{ $trx->nomor_nota }} - Pelanggan: {{ $trx->pelanggan->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Item Pakaian (Otomatis sesuai Paket Pesanan):</label>
                    <input type="hidden" name="detail_pakaian_id" id="modalDetailId" required>
                    <input type="text" id="modalDetailDisplay" class="form-control bg-light fw-semibold" readonly placeholder="-- Pilih Transaksi Terlebih Dahulu --" style="border-radius: 8px; color: #143d3d;">
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-md-5">
                        <label class="form-label small fw-bold">Jenis Kasus:</label>
                        <select name="jenis_kasus" id="modalJenisKasus" class="form-select" required onchange="calculateKompensasiPreviewModal()" style="border-radius: 8px;">
                            <option value="Rusak">Rusak</option>
                            <option value="Hilang">Hilang</option>
                            <option value="Tertukar">Tertukar</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Jumlah Barang:</label>
                        <input type="number" name="jumlah_barang" id="modalJumlahBarang" class="form-control" value="1" min="1" required oninput="calculateKompensasiPreviewModal()" style="border-radius: 8px;">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Estimasi Ganti Rugi:</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light fw-bold" style="border-radius: 8px 0 0 8px;">Rp</span>
                            <input type="text" id="modalPreviewKompensasi" class="form-control bg-light fw-bold text-danger" value="0" readonly style="border-radius: 0 8px 8px 0;">
                        </div>
                        <small id="modalKebijakanNote" class="text-muted d-block mt-1" style="font-size: 11px;"></small>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-dark mb-1">
                        Nominal Manual (Menentukan sesuai jumlah barang & jenis kasus):
                    </label>
                    <input type="text" name="kompensasi_manual" id="modalNominalManual" class="form-control" inputmode="numeric" pattern="[0-9]*" placeholder="Masukkan angka nominal ganti rugi..." oninput="this.value = this.value.replace(/[^0-9]/g, ''); calculateKompensasiPreviewModal();" style="border-radius: 8px;">
                    <small id="modalManualHint" class="text-muted d-block mt-1" style="font-size: 11px;">Laporan manual akan berstatus 'Perlu Persetujuan'.</small>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Deskripsi / Kronologi:</label>
                    <textarea name="deskripsi" class="form-control" rows="3" required placeholder="Jelaskan kondisi kerusakan atau penyebab kehilangan..." style="border-radius: 8px;"></textarea>
                </div>
            </div>
            <div class="modal-footer py-3 px-4" style="border-top: 1px solid #f2ede2;">
                <button type="button" class="btn text-white fw-semibold px-4 py-2" style="background-color: #64748b; border: none; border-radius: 8px; font-size: 14px;" data-bs-dismiss="modal">Tutup</button>
                <button type="submit" class="btn text-white fw-semibold px-4 py-2 shadow-sm" style="background-color: #1a4f4f; border: none; border-radius: 8px; font-size: 14px;">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const transaksisModal = @json($transaksiAktif);
    const kebijakansModal = @json($kebijakans);

    function loadDetailPakaianModal(trxId) {
        const detailIdInput = document.getElementById('modalDetailId');
        const detailDisplay = document.getElementById('modalDetailDisplay');
        detailIdInput.value = '';
        detailIdInput.removeAttribute('data-jenis');
        detailIdInput.removeAttribute('data-subtotal');
        detailDisplay.value = '';

        if (!trxId) {
            calculateKompensasiPreviewModal();
            return;
        }

        const trx = transaksisModal.find(t => t.id == trxId);
        if (trx && trx.detail_pakaian && trx.detail_pakaian.length > 0) {
            const dp = trx.detail_pakaian[0];
            const namaPaket = dp.layanan ? `${dp.layanan.nama_layanan} - ` : '';
            detailIdInput.value = dp.id;
            detailIdInput.setAttribute('data-jenis', dp.jenis_pakaian);
            detailIdInput.setAttribute('data-subtotal', dp.subtotal);
            detailDisplay.value = `${namaPaket}${dp.nama_pakaian} (${dp.jenis_pakaian}) - Rp ${parseFloat(dp.subtotal).toLocaleString('id-ID')}`;
        }
        calculateKompensasiPreviewModal();
    }

    function calculateKompensasiPreviewModal() {
        const detailIdInput = document.getElementById('modalDetailId');
        const jenisKasus = document.getElementById('modalJenisKasus').value;
        const jumlahBarang = Math.max(1, parseInt(document.getElementById('modalJumlahBarang').value) || 1);
        const manualVal = parseFloat(document.getElementById('modalNominalManual').value);
        const previewInput = document.getElementById('modalPreviewKompensasi');
        const noteEl = document.getElementById('modalKebijakanNote');
        const manualHint = document.getElementById('modalManualHint');

        if (!isNaN(manualVal) && manualVal > 0) {
            previewInput.value = manualVal.toLocaleString('id-ID');
            noteEl.innerText = `Nominal manual (${jumlahBarang} barang, kasus ${jenisKasus})`;
            manualHint.innerText = `Nominal manual Rp ${manualVal.toLocaleString('id-ID')} untuk ${jumlahBarang} barang (${jenisKasus}). Status: 'Perlu Persetujuan'.`;
            return;
        }

        manualHint.innerText = `Jika diisi, nominal ini berlaku untuk ${jumlahBarang} barang (${jenisKasus}) dan berstatus 'Perlu Persetujuan'.`;

        if (!detailIdInput || !detailIdInput.value) {
            previewInput.value = '0';
            noteEl.innerText = '';
            return;
        }

        const subtotal = parseFloat(detailIdInput.getAttribute('data-subtotal')) || 0;
        const jenisPakaian = detailIdInput.getAttribute('data-jenis') || 'Semua';

        let kebijakan = kebijakansModal.find(k => k.jenis_kasus === jenisKasus && k.jenis_pakaian === jenisPakaian);
        if (!kebijakan) {
            kebijakan = kebijakansModal.find(k => k.jenis_kasus === jenisKasus && k.jenis_pakaian === 'Semua');
        }

        if (kebijakan) {
            const faktor = parseFloat(kebijakan.faktor_pengali);
            const batas = parseFloat(kebijakan.batas_maksimal);
            const perBarang = Math.min(subtotal * faktor, batas);
            const kalkulasi = perBarang * jumlahBarang;

            previewInput.value = kalkulasi.toLocaleString('id-ID');
            noteEl.innerText = `${faktor}x biaya cuci x ${jumlahBarang} barang (maks. Rp ${batas.toLocaleString('id-ID')}/brg)`;
        } else {
            previewInput.value = 'Manual';
            noteEl.innerText = `Kasus ${jenisKasus} (${jumlahBarang} barang): isi nominal manual.`;
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const selectedTrxId = "{{ $selectedTransaksiId }}";
        const shouldOpenModal = {{ (request('open_modal') || $selectedTransaksiId) ? 'true' : 'false' }};

        if (selectedTrxId) {
            document.getElementById('modalTrxSelect').value = selectedTrxId;
            loadDetailPakaianModal(selectedTrxId);
        }

        if (shouldOpenModal) {
            const modalEl = document.getElementById('modalTambahKerusakan');
            if (modalEl) {
                const modal = new bootstrap.Modal(modalEl);
                modal.show();
            }
        }
    });
</script>
@endsection
