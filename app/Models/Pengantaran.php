<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengantaran extends Model
{
    use HasFactory;

    protected $table = 'pengantarans';

    protected $fillable = [
        'nomor_pengantaran',
        'kurir_id',
        'tanggal',
        'arah',
        'status',
        'catatan',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function kurir()
    {
        return $this->belongsTo(User::class, 'kurir_id');
    }

    public function details()
    {
        return $this->hasMany(DetailPengantaran::class, 'pengantaran_id');
    }

    /**
     * Update overall status pengantaran berdasarkan status semua detail
     * Sesuai Skenario UC-12: bila semua detail Diterima, status pengantaran menjadi Diterima/Selesai
     */
    public function syncOverallStatus(): void
    {
        $allDetails = $this->details;
        if ($allDetails->isEmpty()) {
            return;
        }

        $allDiterima = $allDetails->every(fn($d) => $d->status === 'Diterima');
        if ($allDiterima) {
            $this->status = 'Selesai';
            $this->save();
            return;
        }

        $hasInDelivery = $allDetails->contains(fn($d) => in_array($d->status, ['Diambil', 'Dalam Perjalanan']));
        if ($hasInDelivery) {
            $this->status = 'Dalam Perjalanan';
            $this->save();
        }
    }
}
