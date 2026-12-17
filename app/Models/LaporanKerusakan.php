<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaporanKerusakan extends Model
{
    use HasFactory;

    protected $table = 'laporan_kerusakans';

    protected $fillable = [
        'transaksi_id',
        'detail_pakaian_id',
        'user_id',
        'jenis_kasus',
        'jumlah_barang',
        'deskripsi',
        'nilai_kompensasi',
        'status_persetujuan',
        'tanggal_laporan',
    ];

    protected $casts = [
        'nilai_kompensasi' => 'decimal:2',
        'tanggal_laporan' => 'datetime',
    ];

    public function transaksi()
    {
        return $this->belongsTo(TransaksiLaundry::class, 'transaksi_id');
    }

    public function detailPakaian()
    {
        return $this->belongsTo(DetailPakaian::class, 'detail_pakaian_id');
    }

    public function pelapor()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
