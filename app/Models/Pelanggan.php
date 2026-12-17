<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_pelanggan',
        'nama',
        'no_hp',
        'alamat',
        'fasilitas_bayar_setelah_ambil',
    ];

    protected $casts = [
        'fasilitas_bayar_setelah_ambil' => 'boolean',
    ];

    public function transaksi()
    {
        return $this->hasMany(TransaksiLaundry::class);
    }
}
