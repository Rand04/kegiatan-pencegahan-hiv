<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelaksanaan extends Model
{
    protected $table = 'pelaksanaan';

    protected $fillable = [
        'wilayah_id',
        'kegiatan_id',
        'user_id',
        'frekuensi',
        'jumlah_sasaran',
        'tanggal_pelaksanaan',
        'tahun',
        'bulan',
        'keterangan',
    ];

    // Relasi: pelaksanaan belongs to wilayah
    public function wilayah()
    {
        return $this->belongsTo(Wilayah::class);
    }

    // Relasi: pelaksanaan belongs to kegiatan
    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class);
    }

    // Relasi: pelaksanaan belongs to user (petugas)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
