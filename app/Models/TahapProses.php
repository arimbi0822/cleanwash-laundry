<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TahapProses extends Model
{
    use HasFactory;

    protected $table = 'tahap_proses';

    protected $fillable = [
        'layanan_id',
        'nama_tahap',
        'urutan',
    ];

    public function layanan()
    {
        return $this->belongsTo(Layanan::class);
    }
}
