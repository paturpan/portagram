<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bidang extends Model
{
    protected $table = 'bidangs';
    protected $fillable = ['nama_bidang'];
    public $timestamps = false;

    public function reports()
    {
        return $this->hasMany(PostingLaporanKerusakan::class, 'id_bidang');
    }
}
