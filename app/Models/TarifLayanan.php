<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TarifLayanan extends Model
{
    use HasFactory;

    protected $table = 'tarif_layanans';

    protected $fillable = [
        'layanan_id',
        'tingkat_kecepatan_id',
        'tarif_per_satuan',
        'berlaku_sejak',
    ];

    protected $casts = [
        'tarif_per_satuan' => 'decimal:2',
        'berlaku_sejak' => 'date',
    ];

    public function layanan()
    {
        return $this->belongsTo(Layanan::class);
    }

    public function tingkatKecepatan()
    {
        return $this->belongsTo(TingkatKecepatan::class);
    }
}
