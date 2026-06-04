<?php

namespace App\Http\Controllers;

use App\Models\Bobot;
use App\Models\Kriteria;
use Illuminate\Http\Request;

class BobotController extends Controller
{
    public function index()
    {
        $tahun        = request('tahun', now()->year);
        $bobot        = Bobot::with('kriteria')->where('tahun', $tahun)->get();
        $totalBobot   = $bobot->sum('bobot');
        $kriteria     = Kriteria::all();

        return view('admin.bobot.index', compact('bobot', 'tahun', 'totalBobot', 'kriteria'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kriteria_id' => 'required|exists:kriteria,id',
            'bobot'       => 'required|numeric|min:0.01|max:1',
            'tahun'       => 'required|integer',
        ]);

        // Cek apakah kriteria sudah punya bobot di tahun ini
        $existing = Bobot::where('kriteria_id', $request->kriteria_id)
                         ->where('tahun', $request->tahun)
                         ->first();

        if ($existing) {
            $existing->update(['bobot' => $request->bobot]);
            $message = 'Bobot berhasil diupdate.';
        } else {
            Bobot::create($request->all());
            $message = 'Bobot berhasil ditambahkan.';
        }

        return redirect()->route('admin.bobot.index', ['tahun' => $request->tahun])
                         ->with('success', $message);
    }

    public function destroy(Bobot $bobot)
    {
        $bobot->delete();
        return redirect()->route('admin.bobot.index')
                         ->with('success', 'Bobot berhasil dihapus.');
    }
}