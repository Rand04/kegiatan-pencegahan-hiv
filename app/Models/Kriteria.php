<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kriteria extends Model
{
    protected $table = 'kriteria';

    protected $primaryKey = 'id';
    
    public function getRouteKeyName()
    {
        return 'id';
    }


    protected $fillable = [
        'kode_kriteria',
        'nama_kriteria',
        'tipe',
        'keterangan',
    ];

    // Satu kriteria punya banyak bobot
    public function bobot()
    {
        return $this->hasMany(Bobot::class);
    }
}