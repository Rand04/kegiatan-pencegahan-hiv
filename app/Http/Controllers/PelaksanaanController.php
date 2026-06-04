<?php

namespace App\Http\Controllers;

use App\Models\Pelaksanaan;
use App\Models\Wilayah;
use App\Models\Kegiatan;
use Illuminate\Http\Request;

class PelaksanaanController extends Controller
{
    public function index()
    {
        $pelaksanaan = Pelaksanaan::with(['wilayah', 'kegiatan', 'user'])->latest()->get();
        return view('petugas.pelaksanaan.index', compact('pelaksanaan'));
    }

    public function create()
    {
        $wilayah  = Wilayah::all();
        $kegiatan = Kegiatan::all();
        return view('petugas.pelaksanaan.create', compact('wilayah', 'kegiatan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'wilayah_id'          => 'required|exists:wilayah,id',
            'kegiatan_id'         => 'required|exists:kegiatan,id',
            'frekuensi'           => 'required|integer|min:1',
            'jumlah_sasaran'      => 'required|integer|min:1',
            'tanggal_pelaksanaan' => 'required|date',
            'keterangan'          => 'nullable|string',
        ]);

        Pelaksanaan::create([
            'wilayah_id'          => $request->wilayah_id,
            'kegiatan_id'         => $request->kegiatan_id,
            'frekuensi'           => $request->frekuensi,
            'jumlah_sasaran'      => $request->jumlah_sasaran,
            'tanggal_pelaksanaan' => $request->tanggal_pelaksanaan,
            'bulan'               => date('n', strtotime($request->tanggal_pelaksanaan)),
            'tahun'               => date('Y', strtotime($request->tanggal_pelaksanaan)),
            'keterangan'          => $request->keterangan,
            'user_id'             => auth()->id(),
        ]);

        return redirect()->route('petugas.pelaksanaan.index')
                         ->with('success', 'Data pelaksanaan berhasil ditambahkan.');
    }

    public function edit(Pelaksanaan $pelaksanaan)
    {
        $wilayah  = Wilayah::all();
        $kegiatan = Kegiatan::all();
        return view('petugas.pelaksanaan.edit', compact('pelaksanaan', 'wilayah', 'kegiatan'));
    }

    public function update(Request $request, Pelaksanaan $pelaksanaan)
    {
        $request->validate([
            'wilayah_id'          => 'required|exists:wilayah,id',
            'kegiatan_id'         => 'required|exists:kegiatan,id',
            'frekuensi'           => 'required|integer|min:1',
            'jumlah_sasaran'      => 'required|integer|min:1',
            'tanggal_pelaksanaan' => 'required|date',
            'keterangan'          => 'nullable|string',
        ]);

        $pelaksanaan->update([
            'wilayah_id'          => $request->wilayah_id,
            'kegiatan_id'         => $request->kegiatan_id,
            'frekuensi'           => $request->frekuensi,
            'jumlah_sasaran'      => $request->jumlah_sasaran,
            'tanggal_pelaksanaan' => $request->tanggal_pelaksanaan,
            'bulan'               => date('n', strtotime($request->tanggal_pelaksanaan)),
            'tahun'               => date('Y', strtotime($request->tanggal_pelaksanaan)),
            'keterangan'          => $request->keterangan,
        ]);

        return redirect()->route('petugas.pelaksanaan.index')
                         ->with('success', 'Data pelaksanaan berhasil diupdate.');
    }

    public function destroy(Pelaksanaan $pelaksanaan)
    {
        $pelaksanaan->delete();
        return redirect()->route('petugas.pelaksanaan.index')
                         ->with('success', 'Data pelaksanaan berhasil dihapus.');
    }
}