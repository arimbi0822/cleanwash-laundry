<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota Transaksi {{ $transaksi->nomor_nota }} - CleanWash Laundry</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            background-color: #f1f5f9;
            color: #000;
            margin: 0;
            padding: 20px;
            font-size: 13px;
        }
        .receipt {
            background: #fff;
            max-width: 380px;
            margin: 0 auto;
            padding: 24px;
            border: 1px dashed #94a3b8;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .bold { font-weight: bold; }
        .divider {
            border-top: 1px dashed #000;
            margin: 10px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }
        td, th {
            padding: 4px 0;
            vertical-align: top;
        }
        .btn-print {
            display: block;
            margin: 15px auto;
            padding: 8px 16px;
            background: #0284c7;
            color: white;
            border: none;
            border-radius: 4px;
            font-family: sans-serif;
            cursor: pointer;
            font-weight: bold;
        }
        @media print {
            body { background: #fff; padding: 0; }
            .receipt { border: none; box-shadow: none; max-width: 100%; }
            .btn-print { display: none; }
        }
    </style>
</head>
<body>

<button class="btn-print" onclick="window.print()">Cetak Nota Sekarang</button>

<div class="receipt">
    <div class="text-center">
        <h2 style="margin: 0; font-size: 20px;">CLEANWASH LAUNDRY</h2>
        <div style="font-size: 11px;">Jl. Pahlawan No. 45, Kota Kediri</div>
        <div style="font-size: 11px;">Telp / WA: 0812-3456-7890</div>
        <div class="divider"></div>
        <div class="bold" style="font-size: 14px;">NOTA TRANSAKSI LAUNDRY</div>
        <div style="font-size: 11px;">{{ $transaksi->nomor_nota }}</div>
    </div>

    <div class="divider"></div>

    <table>
        <tr>
            <td>Tanggal Terima</td>
            <td>: {{ $transaksi->tanggal_terima->format('d/m/Y H:i') }}</td>
        </tr>
        <tr>
            <td>Estimasi Selesai</td>
            <td>: {{ $transaksi->tanggal_selesai_estimasi ? $transaksi->tanggal_selesai_estimasi->format('d/m/Y H:i') : '-' }}</td>
        </tr>
        <tr>
            <td>Kasir</td>
            <td>: {{ $transaksi->kasir->name }}</td>
        </tr>
        <tr>
            <td>Pelanggan</td>
            <td>: {{ $transaksi->pelanggan->nama }} ({{ $transaksi->pelanggan->kode_pelanggan }})</td>
        </tr>
        <tr>
            <td>No. HP</td>
            <td>: {{ $transaksi->pelanggan->no_hp }}</td>
        </tr>
        <tr>
            <td>Layanan Antar</td>
            <td>: {{ $transaksi->jenis_penerimaan === 'antar-jemput' ? 'Diantar Kurir (Khusus Kediri)' : 'Ambil di Toko' }}</td>
        </tr>
    </table>

    <div class="divider"></div>

    <table>
        <thead>
            <tr style="border-bottom: 1px dashed #000;">
                <th style="text-align: left;">Item / Layanan</th>
                <th class="text-right">Qty</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($transaksi->detailPakaian as $dp)
                <tr>
                    <td colspan="3" class="bold" style="padding-top: 6px;">{{ $dp->nama_pakaian }}</td>
                </tr>
                <tr>
                    <td style="font-size: 11px; padding-left: 8px;">
                        {{ $dp->layanan->nama_layanan }} ({{ $dp->tingkatKecepatan->nama_kecepatan }})<br>
                        @ {{ number_format($dp->harga_satuan, 0, ',', '.') }}
                    </td>
                    <td class="text-right">{{ $dp->kuantitas_berat }} {{ $dp->layanan->satuan_hitung }}</td>
                    <td class="text-right">Rp {{ number_format($dp->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="divider"></div>

    <table>
        <tr>
            <td>Total Item</td>
            <td class="text-right bold">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>
        </tr>
        @if ($transaksi->diskon_voucher > 0)
            <tr>
                <td>Diskon Voucher ({{ $transaksi->voucher->nomor_voucher ?? '' }})</td>
                <td class="text-right bold" style="color: green;">- Rp {{ number_format($transaksi->diskon_voucher, 0, ',', '.') }}</td>
            </tr>
        @endif
        @if ($transaksi->total_kompensasi > 0)
            <tr>
                <td>Kompensasi Ganti Rugi</td>
                <td class="text-right bold" style="color: red;">- Rp {{ number_format($transaksi->total_kompensasi, 0, ',', '.') }}</td>
            </tr>
        @endif
        @if ($transaksi->biaya_antar > 0)
            <tr>
                <td>Ongkir (Khusus Kediri)</td>
                <td class="text-right bold">+ Rp {{ number_format($transaksi->biaya_antar, 0, ',', '.') }}</td>
            </tr>
        @endif
        <tr style="font-size: 14px;">
            <td class="bold">TOTAL TAGIHAN</td>
            <td class="text-right bold">Rp {{ number_format(max(0, $transaksi->total_setelah_diskon - $transaksi->total_kompensasi), 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Uang Muka / Terbayar</td>
            <td class="text-right bold">Rp {{ number_format($transaksi->total_dibayar, 0, ',', '.') }}</td>
        </tr>
        <tr style="font-size: 14px; border-top: 1px dashed #000;">
            <td class="bold">SISA BAYAR</td>
            <td class="text-right bold">Rp {{ number_format($transaksi->sisa_bayar, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Status Pembayaran</td>
            <td class="text-right bold text-uppercase">{{ $transaksi->status_pembayaran }}</td>
        </tr>
    </table>

    <div class="divider"></div>

    <div class="text-center" style="font-size: 11px;">
        <div>Terima kasih atas kepercayaan Anda!</div>
        <div style="margin-top: 4px;">Pakaian yang tidak diambil lebih dari 30 hari di luar tanggung jawab laundry.</div>
        <div style="margin-top: 8px;" class="bold">Harap simpan nota ini saat pengambilan pakaian.</div>
    </div>
</div>

</body>
</html>
