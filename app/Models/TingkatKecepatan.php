<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TingkatKecepatan extends Model
{
    use HasFactory;

    protected $table = 'tingkat_kecepatans';

    protected $fillable = [
        'nama_kecepatan',
        'durasi_jam',
        'keterangan',
    ];

    public function tarifLayanan()
    {
        return $this->hasMany(TarifLayanan::class);
    }
}
