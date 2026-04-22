<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemeliharaan extends Model
{
    protected $table = 'pemeliharaans';
    protected $fillable = ['jenis_pemeliharaan'];
    public $timestamps = false;

    public function reports()
    {
        return $this->hasMany(PostingLaporanKerusakan::class, 'id_pemeliharaan');
    }
}
