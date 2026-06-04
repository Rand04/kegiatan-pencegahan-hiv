<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    protected $table = 'kegiatan';

    protected $fillable = [
        'nama_kegiatan',
        'deskripsi',
    ];

    // Relasi: satu kegiatan punya banyak pelaksanaan
    public function pelaksanaan()
    {
        return $this->hasMany(Pelaksanaan::class);
    }
}
