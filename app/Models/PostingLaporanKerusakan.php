<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PostingLaporanKerusakan extends Model
{
    protected $table = 'posting_laporan_kerusakan';
    protected $fillable = [
        'keterangan_posting',
        'posting_image',
        'posting_vidio',
        'id_lokasi',
        'id_pemeliharaan',
        'id_bidang',
        'id_jenis_kerusakan',
        'nominal_biaya',
        'tanggal_perawatan_selesai',
        'status_laporan',
        'create_date',
        'user_id',
    ];
    public $timestamps = false;

    protected $casts = [
        'nominal_biaya' => 'decimal:2',
        'create_date' => 'datetime',
    ];

    public function lokasi()
    {
        return $this->belongsTo(Lokasi::class, 'id_lokasi');
    }

    public function pemeliharaan()
    {
        return $this->belongsTo(Pemeliharaan::class, 'id_pemeliharaan');
    }

    public function bidang()
    {
        return $this->belongsTo(Bidang::class, 'id_bidang');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function jenisKerusakan()
    {
        return $this->belongsTo(JenisKerusakan::class, 'id_jenis_kerusakan');
    }
}
