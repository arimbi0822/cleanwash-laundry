@extends('layouts.app')

@section('title', 'Buat Laporan Kompensasi')

@section('content')
<div class="modal-dialog modal-dialog-centered my-0" style="max-width: 600px; margin: 1.5rem auto;">
    <form action="{{ route('kompensasi.store') }}" method="POST" class="modal-content shadow" style="border-radius: 14px; background: #fff;">
        @csrf
        <div class="modal-header d-flex justify-content-between align-items-center py-3 px-4" style="border-bottom: 1px solid #f2ede2;">
            <h6 class="modal-title fw-bold mb-0" style="color: #143d3d;">Tambah Laporan Kerusakan Baru</h6>
            <a href="{{ route('kompensasi.index') }}" class="btn-close" aria-label="Close"></a>
        </div>
        <div class="modal-body p-4">
            <div class="mb-3">
                <label class="form-label small fw-bold">Pilih Transaksi Laundry:</label>
                <select name="transaksi_id" id="transaksiSelect" class="form-select" required onchange="loadDetailPakaian(this.value)" style="border-radius: 8px;">
                    <option value="">-- Pilih Transaksi --</option>
                    @foreach ($transaksiAktif as $trx)
                        <option value="{{ $trx->id }}" {{ ($selectedTransaksi && $selectedTransaksi->id == $trx->id) ? 'selected' : '' }}>
                            {{ $trx->nomor_nota }} - Pelanggan: {{ $trx->pelanggan->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold">Pilih Item Pakaian:</label>
                <select name="detail_pakaian_id" id="detailSelect" class="form-select" required onchange="calculateKompensasiPreview()" style="border-radius: 8px;">
                    <option value="">-- Pilih Transaksi Terlebih Dahulu --</option>
                </select>
            </div>

            <div class="row g-2 mb-3">
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Jenis Kasus:</label>
                    <select name="jenis_kasus" id="jenisKasus" class="form-select" required onchange="calculateKompensasiPreview()" style="border-radius: 8px;">
                        <option value="Rusak">Pakaian Rusak / Robek</option>
                        <option value="Hilang">Pakaian Hilang</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-bold">Estimasi Ganti Rugi:</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light fw-bold" style="border-radius: 8px 0 0 8px;">Rp</span>
                        <input type="text" id="previewKompensasi" class="form-control bg-light fw-bold text-danger" value="0" readonly style="border-radius: 0 8px 8px 0;">
                    </div>
                    <small id="kebijakanNote" class="text-muted d-block mt-1" style="font-size: 11px;"></small>
                </div>
            </div>

            <div class="mb-3 p-3 rounded" style="background-color: #faf7f2; border: 1px solid #ebe5d8;">
                <label class="form-label small fw-bold text-dark mb-1">
                    Nominal Manual (Jika di luar batas kebijakan standar):
                </label>
                <input type="number" name="kompensasi_manual" class="form-control" placeholder="Masukkan angka jika ada nominal khusus..." style="border-radius: 8px;">
                <small class="text-muted d-block mt-1" style="font-size: 11px;">Laporan manual akan berstatus 'Perlu Persetujuan'.</small>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold">Deskripsi / Kronologi:</label>
                <textarea name="deskripsi" class="form-control" rows="3" required placeholder="Jelaskan kondisi kerusakan atau penyebab kehilangan..." style="border-radius: 8px;"></textarea>
            </div>
        </div>

        <div class="modal-footer py-3 px-4" style="border-top: 1px solid #f2ede2;">
            <a href="{{ route('kompensasi.index') }}" class="btn text-white fw-semibold px-4 py-2" style="background-color: #64748b; border: none; border-radius: 8px; font-size: 14px;">Tutup</a>
            <button type="submit" class="btn text-white fw-semibold px-4 py-2 shadow-sm" style="background-color: #1a4f4f; border: none; border-radius: 8px; font-size: 14px;">Simpan</button>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
    const transaksis = @json($transaksiAktif);
    const kebijakans = @json($kebijakans);
    const preSelected = @json($selectedTransaksi);

    function loadDetailPakaian(trxId) {
        const select = document.getElementById('detailSelect');
        select.innerHTML = '<option value="">-- Pilih Item Pakaian --</option>';

        if (!trxId) return;

        const trx = transaksis.find(t => t.id == trxId) || preSelected;
        if (trx && trx.detail_pakaian) {
            trx.detail_pakaian.forEach(dp => {
                const opt = document.createElement('option');
                opt.value = dp.id;
                opt.setAttribute('data-jenis', dp.jenis_pakaian);
                opt.setAttribute('data-subtotal', dp.subtotal);
                opt.textContent = `${dp.nama_pakaian} (${dp.jenis_pakaian}) - Biaya: Rp ${parseFloat(dp.subtotal).toLocaleString('id-ID')}`;
                select.appendChild(opt);
            });
        }
        calculateKompensasiPreview();
    }

    function calculateKompensasiPreview() {
        const detailSelect = document.getElementById('detailSelect');
        const selectedOpt = detailSelect.options[detailSelect.selectedIndex];
        const jenisKasus = document.getElementById('jenisKasus').value;
        const previewInput = document.getElementById('previewKompensasi');
        const noteEl = document.getElementById('kebijakanNote');

        if (!selectedOpt || !selectedOpt.value) {
            previewInput.value = '0';
            noteEl.innerText = '';
            return;
        }

        const subtotal = parseFloat(selectedOpt.getAttribute('data-subtotal')) || 0;
        const jenisPakaian = selectedOpt.getAttribute('data-jenis') || 'Semua';

        let kebijakan = kebijakans.find(k => k.jenis_kasus === jenisKasus && k.jenis_pakaian === jenisPakaian);
        if (!kebijakan) {
            kebijakan = kebijakans.find(k => k.jenis_kasus === jenisKasus && k.jenis_pakaian === 'Semua');
        }

        if (kebijakan) {
            const faktor = parseFloat(kebijakan.faktor_pengali);
            const batas = parseFloat(kebijakan.batas_maksimal);
            const kalkulasi = Math.min(subtotal * faktor, batas);

            previewInput.value = kalkulasi.toLocaleString('id-ID');
            noteEl.innerText = `${faktor}x biaya cuci (maks. Rp ${batas.toLocaleString('id-ID')})`;
        } else {
            previewInput.value = 'Manual';
            noteEl.innerText = 'Kebijakan tidak ditemukan, isi manual.';
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const initialTrxId = document.getElementById('transaksiSelect').value;
        if (initialTrxId) {
            loadDetailPakaian(initialTrxId);
        }
    });
</script>
@endsection
