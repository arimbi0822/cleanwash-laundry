<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bukti Pelunasan & Serah Terima - {{ $transaksi->nomor_nota }}</title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; padding: 20px; font-size: 13px; background: #f8fafc; }
        .receipt { max-width: 420px; margin: 0 auto; background: white; padding: 25px; border: 1px dashed #333; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .bold { font-weight: bold; }
        .divider { border-top: 1px dashed #000; margin: 10px 0; }
        table { width: 100%; border-collapse: collapse; font-size: 12px; }
        td, th { padding: 4px 0; }
        .btn-print { display: block; margin: 15px auto; padding: 8px 16px; background: #0284c7; color: white; border: none; cursor: pointer; border-radius: 4px; font-weight: bold; font-family: sans-serif; }
        @media print { body { background: #fff; padding: 0; } .receipt { border: none; } .btn-print { display: none; } }
    </style>
</head>
<body>

<button class="btn-print" onclick="window.print()">Cetak Bukti Pelunasan / Ambil</button>

<div class="receipt">
    <div class="text-center">
        <h2 style="margin: 0; font-size: 20px;">CLEANWASH LAUNDRY</h2>
        <div style="font-size: 11px;">Jl. Pahlawan No. 45, Kota Kediri &bull; 0812-3456-7890</div>
        <div class="divider"></div>
        <div class="bold" style="font-size: 14px;">BUKTI SERAH TERIMA & PELUNASAN</div>
        <div style="font-size: 11px;">Nomor Nota: {{ $transaksi->nomor_nota }}</div>
    </div>

    <div class="divider"></div>

    <table>
        <tr>
            <td>Waktu Pengambilan</td>
            <td>: {{ $transaksi->tanggal_diambil ? $transaksi->tanggal_diambil->format('d/m/Y H:i') : now()->format('d/m/Y H:i') }}</td>
        </tr>
        <tr>
            <td>Nama Pelanggan</td>
            <td>: {{ $transaksi->pelanggan->nama }}</td>
        </tr>
        <tr>
            <td>Status Transaksi</td>
            <td class="bold">: SELESAI & TELAH DISERAHKAN</td>
        </tr>
        <tr>
            <td>Status Pembayaran</td>
            <td class="bold">: {{ strtoupper($transaksi->status_pembayaran) }}</td>
        </tr>
        @if ($transaksi->status_pembayaran === 'Belum Lunas')
            <tr style="color: red;">
                <td class="bold">Jatuh Tempo (Tempo)</td>
                <td class="bold">: {{ $transaksi->tanggal_jatuh_tempo ? \Carbon\Carbon::parse($transaksi->tanggal_jatuh_tempo)->format('d/m/Y') : '-' }}</td>
            </tr>
        @endif
    </table>

    <div class="divider"></div>

    <table>
        <thead>
            <tr style="border-bottom: 1px dashed #000;">
                <th style="text-align: left;">Item Cucian</th>
                <th class="text-right">Qty</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($transaksi->detailPakaian as $dp)
                <tr>
                    <td>{{ $dp->nama_pakaian }}</td>
                    <td class="text-right">{{ $dp->kuantitas_berat }} {{ $dp->layanan->satuan_hitung }}</td>
                    <td class="text-right">Rp {{ number_format($dp->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="divider"></div>

    <table>
        <tr>
            <td>Total Tagihan</td>
            <td class="text-right bold">Rp {{ number_format($transaksi->total_setelah_diskon, 0, ',', '.') }}</td>
        </tr>
        @if ($transaksi->biaya_antar > 0)
            <tr>
                <td>Ongkir (Khusus Kediri)</td>
                <td class="text-right bold">+ Rp {{ number_format($transaksi->biaya_antar, 0, ',', '.') }}</td>
            </tr>
        @endif
        @if ($transaksi->total_kompensasi > 0)
            <tr>
                <td>Kompensasi Ganti Rugi</td>
                <td class="text-right bold" style="color: red;">- Rp {{ number_format($transaksi->total_kompensasi, 0, ',', '.') }}</td>
            </tr>
        @endif
        <tr>
            <td>Total Terbayar</td>
            <td class="text-right bold" style="color: green;">Rp {{ number_format($transaksi->total_dibayar, 0, ',', '.') }}</td>
        </tr>
        <tr style="border-top: 1px dashed #000; font-size: 13px;">
            <td class="bold">SISA TAGIHAN</td>
            <td class="text-right bold {{ $transaksi->sisa_bayar > 0 ? 'text-danger' : 'text-success' }}">
                Rp {{ number_format($transaksi->sisa_bayar, 0, ',', '.') }}
            </td>
        </tr>
    </table>

    <div class="divider"></div>

    <div style="display: flex; justify-content: space-between; margin-top: 25px; text-align: center; font-size: 11px;">
        <div>
            <div>Penerima / Pelanggan,</div>
            <div style="height: 45px;"></div>
            <div>( {{ $transaksi->pelanggan->nama }} )</div>
        </div>
        <div>
            <div>Petugas Kasir,</div>
            <div style="height: 45px;"></div>
            <div>( {{ Auth::user()->name ?? 'Kasir' }} )</div>
        </div>
    </div>
</div>

</body>
</html>
