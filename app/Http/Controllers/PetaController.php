<?php

namespace App\Http\Controllers;

use App\Models\Wilayah;
use Illuminate\Http\Request;

class PetaController extends Controller
{
    
    public function index()
    {
        $wilayah = Wilayah::whereNotNull('latitude')
                          ->whereNotNull('longitude')
                          ->get();

        // Tentukan view berdasarkan role
        if (auth()->user()->isKepala()) {
            return view('kepala.peta', compact('wilayah'));
        }

        return view('admin.peta', compact('wilayah'));
    }
}
