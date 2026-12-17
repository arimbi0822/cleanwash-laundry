<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPakaian extends Model
{
    use HasFactory;

    protected $table = 'detail_pakaians';

    protected $fillable = [
        'transaksi_id',
        'layanan_id',
        'tingkat_kecepatan_id',
        'jenis_pakaian',
        'nama_pakaian',
        'kuantitas_berat',
        'kuantitas_awal',
        'harga_satuan',
        'subtotal',
        'catatan_khusus',
        'kondisi',
        'alasan_timbang_ulang',
    ];

    protected $casts = [
        'kuantitas_berat' => 'decimal:2',
        'kuantitas_awal' => 'decimal:2',
        'harga_satuan' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    public function transaksi()
    {
        return $this->belongsTo(TransaksiLaundry::class, 'transaksi_id');
    }

    public function layanan()
    {
        return $this->belongsTo(Layanan::class);
    }

    public function tingkatKecepatan()
    {
        return $this->belongsTo(TingkatKecepatan::class);
    }

    public function laporanKerusakan()
    {
        return $this->hasOne(LaporanKerusakan::class, 'detail_pakaian_id');
    }
}
