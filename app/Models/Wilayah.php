<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wilayah extends Model
{
    protected $table = 'wilayah';

    protected $fillable = [
        'nama_wilayah',
        'kecamatan',
        'latitude',
        'longitude',
    ];

    // Relasi: satu wilayah punya banyak pelaksanaan kegiatan
    public function pelaksanaan()
    {
        return $this->hasMany(Pelaksanaan::class);
    }
}
