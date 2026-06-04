<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bobot extends Model
{
    protected $table = 'bobot';

    protected $fillable = [
        'kriteria_id',
        'bobot',
        'tahun',
    ];

    // Bobot milik satu kriteria
    public function kriteria()
    {
        return $this->belongsTo(Kriteria::class);
    }
}