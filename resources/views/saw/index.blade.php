@extends('layouts.app')

@section('title', 'Evaluasi Kegiatan')
@section('page-title', 'Evaluasi Kegiatan Pencegahan HIV')

@section('content')
    <div class="page-header">
        <h1>Evaluasi Kegiatan</h1>
        <p>Tingkat keaktifan kegiatan pencegahan HIV per wilayah</p>
    </div>

    {{-- Filter --}}
    <div class="card" style="margin-bottom:20px">
        <form method="GET" action="{{ request()->routeIs('admin.*') ? route('admin.saw') : route('kepala.saw') }}">
            <div style="display:flex; align-items:end; gap:16px; flex-wrap:wrap">
                <div class="form-group" style="margin-bottom:0">
                    <label class="form-label">Bulan</label>
                    <select name="bulan" class="form-control">
                        @foreach($bulanList as $num => $nama)
                            <option value="{{ $num }}" {{ $bulan == $num ? 'selected' : '' }}>
                                {{ $nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group" style="margin-bottom:0">
                    <label class="form-label">Tahun</label>
                    <select name="tahun" class="form-control">
                        @foreach([2023, 2024, 2025, 2026] as $thn)
                            <option value="{{ $thn }}" {{ $tahun == $thn ? 'selected' : '' }}>
                                {{ $thn }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary" style="margin-bottom:0">
                    <i class="bi bi-search"></i> Tampilkan Evaluasi
                </button>
            </div>
        </form>
    </div>

    {{-- Error --}}
    @if($error)
        <div class="alert alert-danger">
            <i class="bi bi-exclamation-circle-fill"></i>
            {{ $error }}
        </div>
    @else

    {{-- Ringkasan --}}
    @if(count($hasil) > 0)
    <div class="stats-grid" style="margin-bottom:20px">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="bi bi-map-fill"></i></div>
            <div class="stat-info">
                <h3>{{ count($hasil) }}</h3>
                <p>Total Wilayah Dievaluasi</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green"><i class="bi bi-check-circle-fill"></i></div>
            <div class="stat-info">
                <h3>{{ collect($hasil)->where('kategori', 'Aktif')->count() }}</h3>
                <p>Wilayah Aktif</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon orange"><i class="bi bi-exclamation-circle-fill"></i></div>
            <div class="stat-info">
                <h3>{{ collect($hasil)->where('kategori', 'Cukup')->count() }}</h3>
                <p>Wilayah Cukup</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon red"><i class="bi bi-x-circle-fill"></i></div>
            <div class="stat-info">
                <h3>{{ collect($hasil)->where('kategori', 'Perlu Ditingkatkan')->count() }}</h3>
                <p>Perlu Ditingkatkan</p>
            </div>
        </div>
    </div>
    @endif

    {{-- Rekomendasi Utama --}}
    @if(count($hasil) > 0)
    <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:20px">
        <div style="padding:20px; background:#dcfce7; border-radius:12px; border:1px solid #bbf7d0">
            <div style="font-size:11px; font-weight:700; color:#15803d; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:8px">
                <i class="bi bi-trophy-fill"></i> Wilayah Paling Aktif
            </div>
            <div style="font-size:18px; font-weight:800; color:#15803d">
                {{ $hasil[0]['wilayah']->nama_wilayah }}
            </div>
            <div style="font-size:12px; color:#16a34a; margin-top:4px">
                Tingkat keaktifan: {{ $hasil[0]['persen'] }}%
            </div>
            <div style="font-size:12px; color:#15803d; margin-top:8px; font-style:italic">
                {{ $hasil[0]['saran'] }}
            </div>
        </div>
        <div style="padding:20px; background:#fee2e2; border-radius:12px; border:1px solid #fecaca">
            <div style="font-size:11px; font-weight:700; color:#dc2626; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:8px">
                <i class="bi bi-exclamation-triangle-fill"></i> Perlu Diprioritaskan
            </div>
            <div style="font-size:18px; font-weight:800; color:#dc2626">
                {{ end($hasil)['wilayah']->nama_wilayah }}
            </div>
            <div style="font-size:12px; color:#dc2626; margin-top:4px">
                Tingkat keaktifan: {{ end($hasil)['persen'] }}%
            </div>
            <div style="font-size:12px; color:#dc2626; margin-top:8px; font-style:italic">
                {{ end($hasil)['saran'] }}
            </div>
        </div>
    </div>
    @endif

    {{-- Tabel Hasil --}}
    <div class="card" style="margin-bottom:20px">
        <div style="margin-bottom:16px">
            <h3 style="font-size:15px; font-weight:700">
                Tingkat Keaktifan Wilayah — {{ $bulanList[$bulan] }} {{ $tahun }}
            </h3>
            <p style="font-size:12px; color:var(--text-muted); margin-top:4px">
                Diurutkan dari wilayah paling aktif
            </p>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Peringkat</th>
                        <th>Wilayah</th>
                        <th>Jumlah Kegiatan</th>
                        <th>Jenis Kegiatan</th>
                        <th>Total Sasaran</th>
                        <th>Tingkat Keaktifan</th>
                        <th>Status</th>
                        <th>Saran</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($hasil as $i => $h)
                    <tr>
                        <td style="text-align:center; font-size:18px">
                            @if($i === 0) 🥇
                            @elseif($i === 1) 🥈
                            @elseif($i === 2) 🥉
                            @else <strong>{{ $i + 1 }}</strong>
                            @endif
                        </td>
                        <td>
                            <strong>{{ $h['wilayah']->nama_wilayah }}</strong><br>
                            <small style="color:var(--text-muted)">{{ $h['wilayah']->kecamatan }}</small>
                        </td>
                        <td>{{ $h['C1'] }}x</td>
                        <td>{{ $h['C2'] }} jenis</td>
                        <td>{{ $h['C3'] }} orang</td>
                        <td>
                            <div style="display:flex; align-items:center; gap:8px">
                                <div style="flex:1; background:#e2e8f0; border-radius:99px; height:8px">
                                    <div style="width:{{ $h['persen'] }}%; background:
                                        @if($h['kategori'] === 'Aktif') #16a34a
                                        @elseif($h['kategori'] === 'Cukup') #ea580c
                                        @else #dc2626
                                        @endif; height:8px; border-radius:99px">
                                    </div>
                                </div>
                                <span style="font-size:12px; font-weight:700; min-width:36px">
                                    {{ $h['persen'] }}%
                                </span>
                            </div>
                        </td>
                        <td>
                            <span class="badge {{ $h['warna'] }}">
                                <i class="bi {{ $h['ikon'] }}" style="margin-right:4px"></i>
                                {{ $h['kategori'] }}
                            </span>
                        </td>
                        <td style="font-size:12px; color:var(--text-muted); max-width:200px">
                            {{ $h['saran'] }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" style="text-align:center; color:var(--text-muted); padding:32px">
                            Tidak ada data kegiatan untuk periode ini
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Detail Perhitungan (hanya admin) --}}
    @if(request()->routeIs('admin.*') && count($hasil) > 0)
    <div class="card">
        <div style="margin-bottom:16px">
            <h3 style="font-size:15px; font-weight:700">Detail Perhitungan</h3>
            <p style="font-size:12px; color:var(--text-muted); margin-top:4px">
                Tabel normalisasi dan skor akhir — hanya terlihat oleh admin
            </p>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Wilayah</th>
                        <th>Normalisasi C1</th>
                        <th>Normalisasi C2</th>
                        <th>Normalisasi C3</th>
                        <th>Skor Akhir</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($hasil as $h)
                    <tr>
                        <td>{{ $h['wilayah']->nama_wilayah }}</td>
                        <td>{{ $h['r1'] }}</td>
                        <td>{{ $h['r2'] }}</td>
                        <td>{{ $h['r3'] }}</td>
                        <td><strong>{{ $h['skor'] }}</strong></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    @endif
@endsection