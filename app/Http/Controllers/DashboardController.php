<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Wilayah;
use App\Models\Kegiatan;
use App\Models\Pelaksanaan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function admin()
    {
        $totalUser        = User::where('role', '!=', 'admin')->count();
        $totalWilayah     = Wilayah::count();
        $totalKegiatan    = Kegiatan::count();
        $totalPelaksanaan = Pelaksanaan::whereMonth('tanggal_pelaksanaan', now()->month)
                                       ->whereYear('tanggal_pelaksanaan', now()->year)
                                       ->count();

        return view('dashboard.admin', compact(
            'totalUser',
            'totalWilayah',
            'totalKegiatan',
            'totalPelaksanaan'
        ));
    }

    public function petugas()
    {
        $totalPelaksanaan = Pelaksanaan::where('user_id', auth()->id())->count();
        $pelaksanaanBulanIni = Pelaksanaan::where('user_id', auth()->id())
                                          ->whereMonth('tanggal_pelaksanaan', now()->month)
                                          ->whereYear('tanggal_pelaksanaan', now()->year)
                                          ->count();

        return view('dashboard.petugas', compact(
            'totalPelaksanaan',
            'pelaksanaanBulanIni'
        ));
    }

    public function kepala()
    {
        $totalWilayah        = Wilayah::count();
        $totalKegiatan       = Kegiatan::count();
        $pelaksanaanBulanIni = Pelaksanaan::whereMonth('tanggal_pelaksanaan', now()->month)
                                           ->whereYear('tanggal_pelaksanaan', now()->year)
                                           ->count();

        return view('dashboard.kepala', compact(
            'totalWilayah',
            'totalKegiatan',
            'pelaksanaanBulanIni'
        ));
    }
}