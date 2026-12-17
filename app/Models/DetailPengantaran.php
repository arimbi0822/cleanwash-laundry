<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPengantaran extends Model
{
    use HasFactory;

    protected $table = 'detail_pengantarans';

    protected $fillable = [
        'pengantaran_id',
        'transaksi_id',
        'arah',
        'status',
        'percobaan_ke',
        'alasan_gagal',
        'jadwal_ulang',
        'waktu_diterima',
    ];

    protected $casts = [
        'jadwal_ulang' => 'boolean',
        'waktu_diterima' => 'datetime',
        'percobaan_ke' => 'integer',
    ];

    public function pengantaran()
    {
        return $this->belongsTo(Pengantaran::class);
    }

    public function transaksi()
    {
        return $this->belongsTo(TransaksiLaundry::class, 'transaksi_id');
    }
}
