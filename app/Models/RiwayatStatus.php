<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiwayatStatus extends Model
{
    use HasFactory;

    protected $table = 'riwayat_statuses';

    protected $fillable = [
        'transaksi_id',
        'status',
        'user_id',
        'waktu',
        'keterangan',
    ];

    protected $casts = [
        'waktu' => 'datetime',
    ];

    public function transaksi()
    {
        return $this->belongsTo(TransaksiLaundry::class, 'transaksi_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
