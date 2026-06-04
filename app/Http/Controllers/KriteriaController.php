<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use Illuminate\Http\Request;

class KriteriaController extends Controller
{
    public function index()
    {
        $kriteria = Kriteria::all();
        return view('admin.kriteria.index', compact('kriteria'));
    }

    public function create()
    {
        return view('admin.kriteria.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_kriteria' => 'required|string|max:10|unique:kriteria',
            'nama_kriteria' => 'required|string|max:255',
            'tipe'          => 'required|in:benefit,cost',
            'keterangan'    => 'nullable|string',
        ]);

        Kriteria::create($request->all());

        return redirect()->route('admin.kriteria.index')
                         ->with('success', 'Kriteria berhasil ditambahkan.');
    }

    public function edit(Kriteria $kriteria)
    {
        return view('admin.kriteria.edit', compact('kriteria'));
    }

    public function update(Request $request, Kriteria $kriteria)
    {
        $request->validate([
            'kode_kriteria' => 'required|string|max:10|unique:kriteria,kode_kriteria,' . $kriteria->id,
            'nama_kriteria' => 'required|string|max:255',
            'tipe'          => 'required|in:benefit,cost',
            'keterangan'    => 'nullable|string',
        ]);

        $kriteria->update($request->all());

        return redirect()->route('admin.kriteria.index')
                         ->with('success', 'Kriteria berhasil diupdate.');
    }

    public function destroy(Kriteria $kriteria)
    {
        $kriteria->delete();
        return redirect()->route('admin.kriteria.index')
                         ->with('success', 'Kriteria berhasil dihapus.');
    }
}