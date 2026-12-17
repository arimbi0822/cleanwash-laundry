<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KebijakanKompensasi extends Model
{
    use HasFactory;

    protected $table = 'kebijakan_kompensasis';

    protected $fillable = [
        'jenis_kasus',
        'jenis_pakaian',
        'faktor_pengali',
        'batas_maksimal',
        'keterangan',
    ];

    protected $casts = [
        'faktor_pengali' => 'decimal:2',
        'batas_maksimal' => 'decimal:2',
    ];
}
