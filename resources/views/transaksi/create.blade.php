@extends('layouts.app')

@section('title', 'Transaksi Baru')

@section('content')
<div class="page-header d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div>
        <h5 class="mb-1 fw-bold" style="font-size: 24px; color: #143d3d; font-family: Georgia, 'Times New Roman', serif;">
            Form Transaksi Laundry Baru
        </h5>
        <span class="text-muted" style="font-size: 14.5px;">
            Pencatatan cucian masuk pelanggan, rincian pakaian, dan pembayaran nota.
        </span>
    </div>
    <a href="{{ route('transaksi.index') }}" class="btn px-3 py-2 fw-bold shadow-sm" style="background-color: #1a4f4f; color: #ffffff; border-radius: 8px; font-size: 14.5px;">
        &larr; Kembali ke Daftar Transaksi
    </a>
</div>

<form action="{{ route('transaksi.store') }}" method="POST" id="formTransaksi">
    @csrf

    <div class="row g-4">
        <!-- KOLOM KIRI (LEBIH LEBAR): DATA PELANGGAN & DAFTAR PAKAIAN -->
        <div class="col-lg-8">
            <!-- LANGKAH 1: DATA PELANGGAN & PENERIMAAN -->
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px;">
                <div class="card-header bg-white py-3 px-4 d-flex align-items-center gap-2" style="border-bottom: 1px solid #f2ede2;">
                    <span class="badge rounded-circle text-white" style="background-color: #1a4f4f; width: 28px; height: 28px; display: inline-flex; align-items: center; justify-content: center; font-size: 13px;">1</span>
                    <span class="fw-bold" style="font-size: 16px; color: #143d3d;">Data Pelanggan & Penerimaan</span>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark">Nomor Nota (Otomatis):</label>
                            <input type="text" name="nomor_nota" class="form-control bg-light fw-bold text-success border" value="{{ $autoNomorNota }}" readonly style="border-radius: 8px;">
                            <small class="text-muted" style="font-size: 12px;">Dibuat otomatis oleh sistem CleanWash.</small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark">Tanggal & Jam Terima:</label>
                            <input type="datetime-local" name="tanggal_terima" id="inputTanggalTerima" class="form-control" value="{{ now()->timezone('Asia/Jakarta')->format('Y-m-d\TH:i') }}" required style="border-radius: 8px;">
                            <small class="text-muted" style="font-size: 12px;">Waktu cucian diserahkan ke outlet (otomatis real-time).</small>
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-bold text-dark">Pilih Pelanggan:</label>
                            <select name="pelanggan_id" id="pelangganSelect" class="form-select" required onchange="toggleNewPelanggan(this.value)" style="border-radius: 8px;">
                                <option value="">-- Pilih Nama Pelanggan --</option>
                                <option value="new" class="fw-bold text-primary" style="background-color: #e0f2fe;">+ Tambah Pelanggan Baru...</option>
                                @foreach ($pelanggans as $p)
                                    <option value="{{ $p->id }}" {{ old('pelanggan_id') == $p->id ? 'selected' : '' }}>
                                        {{ $p->nama }} &bull; {{ $p->no_hp }} {{ $p->alamat ? '('.$p->alamat.')' : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- FORM TAMBAH PELANGGAN BARU (JIKA DIPILIH) -->
                        <div class="col-12" id="newPelangganBox" style="display: none;">
                            <div class="p-3 border rounded-3" style="background-color: #f0fdf4; border-color: #bbf7d0 !important;">
                                <div class="fw-bold text-success mb-2" style="font-size: 14px;">
                                    Pendaftaran Pelanggan Baru:
                                </div>
                                <div class="row g-2">
                                    <div class="col-md-6">
                                        <input type="text" name="new_pelanggan_nama" class="form-control form-control-sm" placeholder="Nama Lengkap Pelanggan">
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" name="new_pelanggan_hp" class="form-control form-control-sm" placeholder="Nomor WhatsApp / HP (Contoh: 08123456789)">
                                    </div>
                                    <div class="col-12">
                                        <textarea name="new_pelanggan_alamat" class="form-control form-control-sm" rows="2" placeholder="Alamat Rumah / Tempat Tinggal"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-bold text-dark">Cara Penyerahan Cucian:</label>
                            <select name="jenis_penerimaan" id="jenisPenerimaan" class="form-select" required onchange="handleJenisPenerimaanChange()" style="border-radius: 8px;">
                                <option value="langsung">Ambil Langsung di Toko (Bebas Ongkir)</option>
                                <option value="antar-jemput">Diantar Kurir (Khusus Wilayah Kediri &bull; Ongkir Flat Rp 5.000)</option>
                            </select>
                            <div id="boxInfoOngkir" class="mt-2 p-3 rounded-3" style="display: none; background-color: #e0f2fe; border: 1px solid #bae6fd; font-size: 13px; color: #0369a1;">
                                <i class="bi bi-truck me-1 fs-6"></i>
                                Layanan pengantaran kurir berlaku <strong>khusus Wilayah Kediri</strong> dengan ongkos kirim flat <strong>Rp 5.000</strong>. Pastikan alamat pelanggan berada di wilayah Kediri.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- LANGKAH 2: RINCIAN PAKAIAN CUCIAN -->
            <div class="card border-0 shadow-sm" style="border-radius: 16px;">
                <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center" style="border-bottom: 1px solid #f2ede2;">
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge rounded-circle text-white" style="background-color: #1a4f4f; width: 28px; height: 28px; display: inline-flex; align-items: center; justify-content: center; font-size: 13px;">2</span>
                        <span class="fw-bold" style="font-size: 16px; color: #143d3d;">Rincian Pakaian yang Dicuci</span>
                    </div>
                    <button type="button" class="btn btn-sm text-white fw-semibold px-3 py-1 shadow-sm" style="background-color: #1a4f4f; border-radius: 8px;" onclick="addRow()">
                        + Tambah Item Cucian
                    </button>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="tableItems">
                            <thead style="background-color: #faf7f2;">
                                <tr>
                                    <th class="text-center" style="width: 46%;">Paket Layanan</th>
                                    <th class="text-center" style="width: 24%;">Berat / Jumlah</th>
                                    <th class="text-center" style="width: 18%;">Total Biaya</th>
                                    <th class="text-center" style="width: 12%;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="itemsContainer">
                                <!-- Baris cucian ditambahkan secara dinamis -->
                            </tbody>
                        </table>
                    </div>
                    <div class="p-3 text-muted small border-top" style="background-color: #fcfbfa;">
                        Klik tombol <strong>+ Tambah Item Cucian</strong> di atas jika pelanggan memiliki lebih dari satu jenis paket cucian.
                    </div>
                </div>
            </div>
        </div>

        <!-- KOLOM KANAN: RINGKASAN PEMBAYARAN -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm sticky-top" style="border-radius: 16px; top: 90px;">
                <div class="card-header bg-white py-3 px-4 d-flex align-items-center gap-2" style="border-bottom: 1px solid #f2ede2;">
                    <span class="badge rounded-circle text-white" style="background-color: #1a4f4f; width: 28px; height: 28px; display: inline-flex; align-items: center; justify-content: center; font-size: 13px;">3</span>
                    <span class="fw-bold" style="font-size: 16px; color: #143d3d;">Pembayaran & Kasir</span>
                </div>
                <div class="card-body p-4">
                    <!-- KOTAK TOTAL TAGIHAN UTAMA -->
                    <div class="p-3 rounded-3 mb-3 shadow-sm" style="background-color: #faf7f2; border: 1px solid #ebe5d8;">
                        <div class="d-flex justify-content-between text-muted small mb-1">
                            <span>Subtotal Cucian:</span>
                            <span class="fw-bold text-dark" id="labelSubtotalCucian">Rp 0</span>
                        </div>
                        <div class="d-flex justify-content-between text-muted small mb-2" id="rowOngkir" style="display: none;">
                            <span>Ongkir (Khusus Kediri):</span>
                            <span class="fw-bold text-primary" id="labelOngkir">Rp 0</span>
                        </div>
                        <div class="border-top pt-2 mt-1" style="border-color: #ebe5d8 !important;">
                            <span class="text-muted small fw-bold text-uppercase d-block mb-1" style="letter-spacing: 0.5px;">Total Tagihan</span>
                            <div class="fs-1 fw-bold text-center" id="labelTotalHarga" style="color: #143d3d; font-family: Georgia, serif;">Rp 0</div>
                        </div>
                        <input type="hidden" id="labelTagihanNettoVal" value="0">
                        <input type="hidden" name="biaya_antar" id="inputBiayaAntar" value="0">
                    </div>

                    <!-- METODE PEMBAYARAN: HANYA TUNAI & QRIS -->
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">Cara Pembayaran:</label>
                        <select name="metode_pembayaran" class="form-select" style="border-radius: 8px;">
                            <option value="Tunai">Tunai / Uang Pas (Cash)</option>
                            <option value="QRIS">QRIS (Scan Barcode)</option>
                        </select>
                        <small class="text-muted" style="font-size: 12px;">Pilih cara pembayaran yang digunakan pelanggan.</small>
                    </div>

                    <!-- UANG MUKA / BAYAR SEKARANG -->
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">Jumlah Dibayar Sekarang (Rp):</label>
                        <div class="input-group mb-2">
                            <span class="input-group-text bg-light fw-bold">Rp</span>
                            <input type="number" name="uang_muka" id="inputUangMuka" class="form-control fw-bold" min="0" value="0" oninput="calculateGrandTotal()" style="font-size: 16px;">
                        </div>

                        <!-- TOMBOL CEPAT BAYAR: BAYAR LUNAS & DP 50% -->
                        <div class="d-flex gap-2">
                            <button type="button" class="btn flex-fill fw-bold py-2 shadow-sm text-white" onclick="setBayarPenuh()" style="background-color: #059669; border: none; border-radius: 8px; font-size: 14px;">
                                Bayar Lunas Penuh
                            </button>
                            <button type="button" class="btn flex-fill fw-bold py-2 shadow-sm text-white" onclick="setDp50()" style="background-color: #d97706; border: none; border-radius: 8px; font-size: 14px;">
                                DP 50%
                            </button>
                        </div>
                        <small class="text-muted d-block mt-1" style="font-size: 12px;">
                            Bisa bayar penuh langsung atau bayar DP.
                        </small>
                    </div>

                    <!-- SISA TAGIHAN -->
                    <div class="p-3 rounded-3 mb-4 d-flex justify-content-between align-items-center" style="background-color: #ffffff; border: 1px dashed #d8cfbe;">
                        <span class="fw-semibold text-dark" style="font-size: 14.5px;">Sisa Tagihan:</span>
                        <div id="labelSisaBayar" class="fw-bold fs-5 text-danger">Rp 0</div>
                    </div>

                    <!-- TOMBOL SIMPAN TRANSAKSI -->
                    <button type="submit" class="btn btn-primary w-100 py-3 fw-bold fs-6 shadow-sm" style="background-color: #1a4f4f; border-color: #1a4f4f; border-radius: 10px;">
                        Simpan Transaksi & Cetak Nota
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@section('scripts')
<script>
    const layanans = @json($layanans);
    const kecepatans = @json($kecepatans);
    const tarifs = @json($tarifs);

    // Ambil default kecepatan (Reguler)
    const defaultKecepatanId = (kecepatans.length > 0) ? kecepatans[0].id : 1;

    let rowCount = 0;

    function toggleNewPelanggan(val) {
        document.getElementById('newPelangganBox').style.display = (val === 'new') ? 'block' : 'none';
    }

    function getTarif(layananId, kecepatanId) {
        const found = tarifs.find(t => t.layanan_id == layananId && t.tingkat_kecepatan_id == kecepatanId);
        return found ? parseFloat(found.tarif_per_satuan) : 0;
    }

    // Notifikasi Toast Halus & Modern (Menggantikan alert bawaan browser)
    function showToastNotification(message) {
        let toast = document.getElementById('customToastBox');
        if (!toast) {
            toast = document.createElement('div');
            toast.id = 'customToastBox';
            toast.style.cssText = 'position: fixed; top: 25px; left: 50%; transform: translateX(-50%); z-index: 9999; background: #143d3d; color: #ffffff; padding: 12px 24px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.2); font-size: 14.5px; font-weight: 500; transition: all 0.3s ease; opacity: 0; pointer-events: none; display: flex; align-items: center; gap: 8px;';
            document.body.appendChild(toast);
        }
        toast.innerHTML = `<i class="bi bi-info-circle-fill" style="color: #5eead4;"></i> <span>${message}</span>`;
        toast.style.opacity = '1';
        toast.style.transform = 'translateX(-50%) translateY(0)';
        clearTimeout(window.__toastTimeout);
        window.__toastTimeout = setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateX(-50%) translateY(-10px)';
        }, 2500);
    }

    function addRow() {
        const idx = rowCount++;
        const tr = document.createElement('tr');
        tr.id = `row-${idx}`;

        let layananOptions = layanans.map(l => `<option value="${l.id}" data-satuan="${l.satuan_hitung}">${l.nama_layanan} (${l.satuan_hitung})</option>`).join('');

        tr.innerHTML = `
            <td class="py-3 px-3">
                <select name="items[${idx}][layanan_id]" class="form-select" onchange="updateRowTarif(${idx})" required style="border-radius: 8px; font-weight: 500;">
                    ${layananOptions}
                </select>
                <input type="hidden" name="items[${idx}][tingkat_kecepatan_id]" value="${defaultKecepatanId}">
                <input type="hidden" name="items[${idx}][nama_pakaian]" value="Pakaian Cucian">
                <input type="hidden" name="items[${idx}][jenis_pakaian]" value="Pakaian Campur">
                <small class="text-muted d-block mt-1 ps-1" id="tarif-info-${idx}" style="font-size: 12.5px;">Tarif: Rp 0</small>
            </td>
            <td class="py-3 px-2 text-center">
                <div class="input-group" style="max-width: 160px; margin: 0 auto;">
                    <input type="number" step="0.1" min="0.1" name="items[${idx}][kuantitas_berat]" id="qty-${idx}" class="form-control text-center fw-bold" value="1.0" oninput="calculateRowSubtotal(${idx})" required style="border-radius: 8px 0 0 8px; font-size: 15px;">
                    <span class="input-group-text px-2 fw-semibold bg-light" id="unit-label-${idx}" style="font-size: 13px; border-radius: 0 8px 8px 0;">KG</span>
                </div>
            </td>
            <td class="py-3 px-2 text-center">
                <span class="fw-bold fs-6" id="subtotal-label-${idx}" style="color: #143d3d;">Rp 0</span>
                <input type="hidden" id="subtotal-val-${idx}" value="0">
            </td>
            <td class="py-3 px-2 text-center">
                <button type="button" class="btn btn-sm fw-semibold text-white px-3 py-1 shadow-sm" onclick="removeRow(${idx})" style="background-color: #dc2626; border: 1px solid #dc2626; border-radius: 6px; font-size: 13px;" title="Hapus item cucian">
                    <i class="bi bi-trash3 me-1"></i> Hapus
                </button>
            </td>
        `;

        document.getElementById('itemsContainer').appendChild(tr);
        updateRowTarif(idx);
    }

    function removeRow(idx) {
        const container = document.getElementById('itemsContainer');
        if (container.children.length <= 1) {
            showToastNotification('Minimal harus ada 1 item cucian.');
            return;
        }
        const el = document.getElementById(`row-${idx}`);
        if (el) {
            el.remove();
            calculateGrandTotal();
        }
    }

    function updateRowTarif(idx) {
        const row = document.getElementById(`row-${idx}`);
        if (!row) return;

        const layananSelect = row.querySelector(`select[name="items[${idx}][layanan_id]"]`);
        const unitLabel = document.getElementById(`unit-label-${idx}`);
        const tarifInfo = document.getElementById(`tarif-info-${idx}`);

        const selectedLayanan = layanans.find(l => l.id == layananSelect.value);
        if (selectedLayanan) {
            unitLabel.innerText = selectedLayanan.satuan_hitung;
        }

        const tarifVal = getTarif(layananSelect.value, defaultKecepatanId);
        tarifInfo.innerText = `Tarif: Rp ${tarifVal.toLocaleString('id-ID')} / ${unitLabel.innerText}`;

        calculateRowSubtotal(idx);
    }

    function calculateRowSubtotal(idx) {
        const row = document.getElementById(`row-${idx}`);
        if (!row) return;

        const layananSelect = row.querySelector(`select[name="items[${idx}][layanan_id]"]`);
        const qtyInput = document.getElementById(`qty-${idx}`);

        const tarifVal = getTarif(layananSelect.value, defaultKecepatanId);
        const qty = parseFloat(qtyInput.value) || 0;
        const subtotal = Math.round(tarifVal * qty);

        document.getElementById(`subtotal-label-${idx}`).innerText = `Rp ${subtotal.toLocaleString('id-ID')}`;
        document.getElementById(`subtotal-val-${idx}`).value = subtotal;

        calculateGrandTotal();
    }

    function handleJenisPenerimaanChange() {
        const val = document.getElementById('jenisPenerimaan').value;
        const boxInfo = document.getElementById('boxInfoOngkir');
        const rowOngkir = document.getElementById('rowOngkir');
        const inputBiayaAntar = document.getElementById('inputBiayaAntar');

        if (val === 'antar-jemput') {
            boxInfo.style.display = 'block';
            rowOngkir.style.display = 'flex';
            inputBiayaAntar.value = 5000;
            document.getElementById('labelOngkir').innerText = '+ Rp 5.000';
        } else {
            boxInfo.style.display = 'none';
            rowOngkir.style.display = 'none';
            inputBiayaAntar.value = 0;
            document.getElementById('labelOngkir').innerText = 'Rp 0';
        }
        calculateGrandTotal();
    }

    function calculateGrandTotal() {
        let totalItems = 0;
        document.querySelectorAll('[id^="subtotal-val-"]').forEach(el => {
            totalItems += parseFloat(el.value) || 0;
        });

        const biayaAntar = parseFloat(document.getElementById('inputBiayaAntar').value) || 0;
        const grandTotal = totalItems + biayaAntar;

        document.getElementById('labelSubtotalCucian').innerText = `Rp ${totalItems.toLocaleString('id-ID')}`;

        let uangMukaInput = document.getElementById('inputUangMuka');
        let uangMuka = parseFloat(uangMukaInput.value) || 0;

        if (uangMuka > grandTotal) {
            uangMuka = grandTotal;
            uangMukaInput.value = uangMuka;
        }

        let sisaBayar = Math.max(0, grandTotal - uangMuka);

        document.getElementById('labelTotalHarga').innerText = `Rp ${grandTotal.toLocaleString('id-ID')}`;
        document.getElementById('labelTagihanNettoVal').value = grandTotal;

        const sisaEl = document.getElementById('labelSisaBayar');
        if (sisaBayar === 0 && grandTotal > 0) {
            sisaEl.innerHTML = `<span class="badge bg-success px-3 py-2 fw-bold">LUNAS (Rp 0)</span>`;
        } else if (uangMuka > 0) {
            sisaEl.innerHTML = `<span class="text-warning-emphasis fw-bold">Rp ${sisaBayar.toLocaleString('id-ID')}</span>`;
        } else {
            sisaEl.innerHTML = `<span class="text-danger fw-bold">Rp ${sisaBayar.toLocaleString('id-ID')}</span>`;
        }
    }

    function setBayarPenuh() {
        let grandTotal = parseFloat(document.getElementById('labelTagihanNettoVal').value) || 0;
        document.getElementById('inputUangMuka').value = grandTotal;
        calculateGrandTotal();
    }

    function setDp50() {
        let grandTotal = parseFloat(document.getElementById('labelTagihanNettoVal').value) || 0;
        let dp50 = Math.round(grandTotal * 0.5);
        document.getElementById('inputUangMuka').value = dp50;
        calculateGrandTotal();
    }

    // SINKRONISASI REAL-TIME TANGGAL & JAM TERIMA
    let isTanggalTerimaManuallySet = false;

    function updateTanggalTerimaRealtime() {
        const input = document.getElementById('inputTanggalTerima');
        if (!input || isTanggalTerimaManuallySet) return;

        const now = new Date();
        const year = now.getFullYear();
        const month = String(now.getMonth() + 1).padStart(2, '0');
        const day = String(now.getDate()).padStart(2, '0');
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');

        input.value = `${year}-${month}-${day}T${hours}:${minutes}`;
    }

    document.addEventListener('DOMContentLoaded', function () {
        addRow();
        handleJenisPenerimaanChange();

        const tglInput = document.getElementById('inputTanggalTerima');
        if (tglInput) {
            tglInput.addEventListener('input', () => { isTanggalTerimaManuallySet = true; });
            tglInput.addEventListener('change', () => { isTanggalTerimaManuallySet = true; });
        }

        updateTanggalTerimaRealtime();
        setInterval(updateTanggalTerimaRealtime, 1000);
    });
</script>
@endsection
