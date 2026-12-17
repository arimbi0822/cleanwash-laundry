<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    use HasFactory;

    protected $fillable = [
        'nomor_voucher',
        'nilai',
        'masa_berlaku',
        'status_penggunaan',
        'transaksi_id',
        'tanggal_dipakai',
    ];

    protected $casts = [
        'nilai' => 'decimal:2',
        'masa_berlaku' => 'date',
        'tanggal_dipakai' => 'datetime',
    ];

    public function transaksi()
    {
        return $this->belongsTo(TransaksiLaundry::class, 'transaksi_id');
    }

    public function isExpired(): bool
    {
        return now()->toDateString() > $this->masa_berlaku->toDateString();
    }

    public function isValidForUse(): bool
    {
        return $this->status_penggunaan === 'Tersedia' && !$this->isExpired();
    }
}
