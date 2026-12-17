<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_layanan',
        'nama_layanan',
        'satuan_hitung',
        'deskripsi',
    ];

    public function tahapProses()
    {
        return $this->hasMany(TahapProses::class)->orderBy('urutan');
    }

    public function tarifLayanan()
    {
        return $this->hasMany(TarifLayanan::class);
    }
}
