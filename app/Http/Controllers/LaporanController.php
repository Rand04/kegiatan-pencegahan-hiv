<?php

namespace App\Http\Controllers;

use App\Models\Pelaksanaan;
use App\Models\Wilayah;
use App\Models\Kegiatan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $bulan    = $request->bulan ?? now()->month;
        $tahun    = $request->tahun ?? now()->year;
        $wilayahId = $request->wilayah_id ?? null;

        $query = Pelaksanaan::with(['wilayah', 'kegiatan', 'user'])
                            ->whereMonth('tanggal_pelaksanaan', $bulan)
                            ->whereYear('tanggal_pelaksanaan', $tahun);

        if ($wilayahId) {
            $query->where('wilayah_id', $wilayahId);
        }

        $pelaksanaan  = $query->get();
        $wilayah      = Wilayah::all();
        $totalFrekuensi    = $pelaksanaan->sum('frekuensi');
        $totalSasaran      = $pelaksanaan->sum('jumlah_sasaran');
        $totalPelaksanaan  = $pelaksanaan->count();

        $bulanList = [
            1=>'Januari', 2=>'Februari', 3=>'Maret', 4=>'April',
            5=>'Mei', 6=>'Juni', 7=>'Juli', 8=>'Agustus',
            9=>'September', 10=>'Oktober', 11=>'November', 12=>'Desember'
        ];

        return view('laporan.index', compact(
            'pelaksanaan',
            'wilayah',
            'bulan',
            'tahun',
            'wilayahId',
            'totalFrekuensi',
            'totalSasaran',
            'totalPelaksanaan',
            'bulanList'
        ));
    }
}