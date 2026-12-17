<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaksi_id',
        'user_id',
        'jenis_pembayaran',
        'jumlah',
        'metode_pembayaran',
        'waktu_bayar',
        'catatan',
    ];

    protected $casts = [
        'jumlah' => 'decimal:2',
        'waktu_bayar' => 'datetime',
    ];

    public function transaksi()
    {
        return $this->belongsTo(TransaksiLaundry::class, 'transaksi_id');
    }

    public function kasir()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
