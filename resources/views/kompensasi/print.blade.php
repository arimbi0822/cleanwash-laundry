<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Bukti Kompensasi #{{ $laporan->id }} - CleanWash</title>
    <style>
        body { font-family: 'Times New Roman', Times, serif; padding: 40px; font-size: 14px; line-height: 1.6; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
        .header h2 { margin: 0; font-size: 22px; text-transform: uppercase; }
        .table { width: 100%; border-collapse: collapse; margin-top: 15px; margin-bottom: 20px; }
        .table th, .table td { border: 1px solid #333; padding: 8px; text-align: left; }
        .table th { background-color: #f2f2f2; }
        .signatures { margin-top: 50px; display: flex; justify-content: space-between; }
        .signature-box { text-align: center; width: 220px; }
        .signature-space { height: 70px; }
        .btn-print { padding: 8px 16px; background: #0284c7; color: white; border: none; cursor: pointer; border-radius: 4px; font-family: sans-serif; margin-bottom: 20px; }
        @media print { .btn-print { display: none; } }
    </style>
</head>
<body>

<button class="btn-print" onclick="window.print()"><i class="bi bi-printer"></i> Cetak Dokumen</button>

<div class="header">
    <h2>CLEANWASH LAUNDRY</h2>
    <div>Jl. Pahlawan No. 45, Mojoroto, Kota Kediri &bull; Telp: 0812-3456-7890</div>
    <div style="font-size: 16px; font-weight: bold; margin-top: 10px;">SURAT BUKTI KESEPAKATAN GANTI RUGI (KOMPENSASI)</div>
    <div style="font-size: 12px;">Nomor: KOMP/{{ date('Ymd') }}/{{ str_pad($laporan->id, 4, '0', STR_PAD_LEFT) }}</div>
</div>

<p>Pada hari ini, bertempat di CleanWash Laundry, telah disepakati laporan penyelesaian kasus sebagai berikut:</p>

<table class="table">
    <tr>
        <th style="width: 30%;">Nomor Nota Transaksi</th>
        <td>{{ $laporan->transaksi->nomor_nota }}</td>
    </tr>
    <tr>
        <th>Nama Pelanggan</th>
        <td>{{ $laporan->transaksi->pelanggan->nama }} ({{ $laporan->transaksi->pelanggan->no_hp }})</td>
    </tr>
    <tr>
        <th>Item Pakaian</th>
        <td>{{ $laporan->detailPakaian->nama_pakaian }} ({{ $laporan->detailPakaian->jenis_pakaian }})</td>
    </tr>
    <tr>
        <th>Jenis Kasus</th>
        <td><strong>{{ $laporan->jenis_kasus }}</strong></td>
    </tr>
    <tr>
        <th>Keterangan / Kronologi</th>
        <td>{{ $laporan->deskripsi }}</td>
    </tr>
    <tr>
        <th>Nilai Kompensasi</th>
        <td style="font-size: 16px; font-weight: bold; color: #b91c1c;">
            Rp {{ number_format($laporan->nilai_kompensasi, 0, ',', '.') }}
        </td>
    </tr>
    <tr>
        <th>Status Persetujuan</th>
        <td>{{ $laporan->status_persetujuan }}</td>
    </tr>
</table>

<p>Nilai kompensasi tersebut di atas telah dipotongkan secara langsung dari total tagihan transaksi laundry pelanggan bersangkutan.</p>

<div class="signatures">
    <div class="signature-box">
        <div>Kediri, {{ $laporan->tanggal_laporan->format('d F Y') }}</div>
        <div>Petugas Kasir / Pelapor,</div>
        <div class="signature-space"></div>
        <div>( <strong>{{ $laporan->pelapor->name ?? 'Petugas CleanWash' }}</strong> )</div>
    </div>
    <div class="signature-box">
        <div>&nbsp;</div>
        <div>Pelanggan Yang Bersangkutan,</div>
        <div class="signature-space"></div>
        <div>( <strong>{{ $laporan->transaksi->pelanggan->nama }}</strong> )</div>
    </div>
</div>

</body>
</html>
