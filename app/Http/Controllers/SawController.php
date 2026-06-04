<?php

namespace App\Http\Controllers;

use App\Models\Wilayah;
use App\Models\Kriteria;
use App\Models\Bobot;
use App\Models\Pelaksanaan;
use Illuminate\Http\Request;

class SawController extends Controller
{
    public function index(Request $request)
    {
        $tahun = $request->tahun ?? now()->year;
        $bulan = $request->bulan ?? now()->month;

        $kriteria = Kriteria::all();
        $bobot    = Bobot::where('tahun', $tahun)->get()->keyBy('kriteria_id');

        // Validasi bobot
        $totalBobot = $bobot->sum('bobot');
        if ($kriteria->isEmpty() || $bobot->isEmpty() || round($totalBobot, 2) != 1.00) {
            return view('saw.index', [
                'error'    => 'Aspek penilaian atau bobot belum lengkap. Pastikan total bobot sudah 100%.',
                'hasil'    => [],
                'tahun'    => $tahun,
                'bulan'    => $bulan,
                'bulanList'=> $this->bulanList(),
                'kriteria' => $kriteria,
            ]);
        }

        $wilayah = Wilayah::all();

        if ($wilayah->isEmpty()) {
            return view('saw.index', [
                'error'    => 'Belum ada data wilayah.',
                'hasil'    => [],
                'tahun'    => $tahun,
                'bulan'    => $bulan,
                'bulanList'=> $this->bulanList(),
                'kriteria' => $kriteria,
            ]);
        }

        // Hitung nilai tiap kriteria per wilayah
        $nilaiPerWilayah = [];

        foreach ($wilayah as $w) {
            $pelaksanaan = Pelaksanaan::where('wilayah_id', $w->id)
                                      ->where('bulan', $bulan)
                                      ->where('tahun', $tahun)
                                      ->get();

            $nilaiPerWilayah[$w->id] = [
                'wilayah' => $w,
                'C1'      => $pelaksanaan->sum('frekuensi'),
                'C2'      => $pelaksanaan->pluck('kegiatan_id')->unique()->count(),
                'C3'      => $pelaksanaan->sum('jumlah_sasaran'),
            ];
        }

        // Nilai maksimum tiap kriteria
        $maxC1 = max(array_column($nilaiPerWilayah, 'C1')) ?: 1;
        $maxC2 = max(array_column($nilaiPerWilayah, 'C2')) ?: 1;
        $maxC3 = max(array_column($nilaiPerWilayah, 'C3')) ?: 1;

        // Ambil bobot
        $w1 = optional($bobot->get($kriteria->where('kode_kriteria', 'C1')->first()?->id))->bobot ?? 0;
        $w2 = optional($bobot->get($kriteria->where('kode_kriteria', 'C2')->first()?->id))->bobot ?? 0;
        $w3 = optional($bobot->get($kriteria->where('kode_kriteria', 'C3')->first()?->id))->bobot ?? 0;

        // Normalisasi dan hitung skor
        $hasil = [];

        foreach ($nilaiPerWilayah as $id => $data) {
            $r1   = $maxC1 > 0 ? $data['C1'] / $maxC1 : 0;
            $r2   = $maxC2 > 0 ? $data['C2'] / $maxC2 : 0;
            $r3   = $maxC3 > 0 ? $data['C3'] / $maxC3 : 0;
            $skor = ($w1 * $r1) + ($w2 * $r2) + ($w3 * $r3);

            // Tentukan kategori dengan bahasa awam
            if ($skor >= 0.7) {
                $kategori = 'Aktif';
                $warna    = 'badge-green';
                $ikon     = 'bi-check-circle-fill';
                $saran    = 'Pertahankan konsistensi kegiatan di wilayah ini.';
            } elseif ($skor >= 0.4) {
                $kategori = 'Cukup';
                $warna    = 'badge-orange';
                $ikon     = 'bi-exclamation-circle-fill';
                $saran    = 'Tingkatkan frekuensi atau jangkauan kegiatan.';
            } else {
                $kategori = 'Perlu Ditingkatkan';
                $warna    = 'badge-red';
                $ikon     = 'bi-x-circle-fill';
                $saran    = 'Wilayah ini membutuhkan perhatian lebih. Prioritaskan kegiatan di sini.';
            }

            $hasil[] = [
                'wilayah'  => $data['wilayah'],
                'C1'       => $data['C1'],
                'C2'       => $data['C2'],
                'C3'       => $data['C3'],
                'r1'       => round($r1, 4),
                'r2'       => round($r2, 4),
                'r3'       => round($r3, 4),
                'skor'     => round($skor, 4),
                'persen'   => round($skor * 100, 1),
                'kategori' => $kategori,
                'warna'    => $warna,
                'ikon'     => $ikon,
                'saran'    => $saran,
            ];
        }

        // Urutkan dari skor tertinggi
        usort($hasil, fn($a, $b) => $b['skor'] <=> $a['skor']);

        return view('saw.index', compact(
            'hasil', 'tahun', 'bulan', 'kriteria', 'bobot', 'totalBobot'
        ) + ['bulanList' => $this->bulanList(), 'error' => null]);
    }

    private function bulanList()
    {
        return [
            1=>'Januari', 2=>'Februari', 3=>'Maret',  4=>'April',
            5=>'Mei',     6=>'Juni',     7=>'Juli',    8=>'Agustus',
            9=>'September',10=>'Oktober',11=>'November',12=>'Desember'
        ];
    }
}