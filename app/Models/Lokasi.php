<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lokasi extends Model
{
    protected $table = 'lokasis';
    protected $fillable = ['nama_lokasi'];
    public $timestamps = false;

    public function reports()
    {
        return $this->hasMany(PostingLaporanKerusakan::class, 'id_lokasi');
    }
}
