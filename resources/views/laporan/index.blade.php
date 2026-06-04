@extends('layouts.app')

@section('title', 'Laporan Pelaksanaan')
@section('page-title', 'Laporan Pelaksanaan Kegiatan')

@section('content')
    <div class="page-header">
        <h1>Laporan Pelaksanaan Kegiatan</h1>
        <p>Rekap data kegiatan pencegahan HIV per wilayah</p>
    </div>

    {{-- Filter --}}
    <div class="card" style="margin-bottom:20px">
        <form method="GET" action="{{ request()->routeIs('admin.*') ? route('admin.laporan') : route('kepala.laporan') }}">
            <div style="display:grid; grid-template-columns:1fr 1fr 1fr auto; gap:16px; align-items:end">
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
                <div class="form-group" style="margin-bottom:0">
                    <label class="form-label">Wilayah</label>
                    <select name="wilayah_id" class="form-control">
                        <option value="">Semua Wilayah</option>
                        @foreach($wilayah as $w)
                            <option value="{{ $w->id }}" {{ $wilayahId == $w->id ? 'selected' : '' }}>
                                {{ $w->nama_wilayah }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary" style="margin-bottom:0">
                    <i class="bi bi-search"></i> Filter
                </button>
            </div>
        </form>
    </div>

    {{-- Summary --}}
    <div class="stats-grid" style="margin-bottom:20px">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="bi bi-clipboard2-check-fill"></i></div>
            <div class="stat-info">
                <h3>{{ $totalPelaksanaan }}</h3>
                <p>Total Kegiatan</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green"><i class="bi bi-arrow-repeat"></i></div>
            <div class="stat-info">
                <h3>{{ $totalFrekuensi }}</h3>
                <p>Total Frekuensi</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon orange"><i class="bi bi-people-fill"></i></div>
            <div class="stat-info">
                <h3>{{ $totalSasaran }}</h3>
                <p>Total Sasaran</p>
            </div>
        </div>
    </div>

    {{-- Tabel --}}
    <div class="card">
        <div style="margin-bottom:16px">
            <h3 style="font-size:15px; font-weight:700">
                Detail Pelaksanaan — {{ $bulanList[$bulan] }} {{ $tahun }}
            </h3>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Wilayah</th>
                        <th>Kegiatan</th>
                        <th>Tanggal</th>
                        <th>Frekuensi</th>
                        <th>Jumlah Sasaran</th>
                        <th>Petugas</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pelaksanaan as $index => $p)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $p->wilayah->nama_wilayah }}</td>
                        <td>{{ $p->kegiatan->nama_kegiatan }}</td>
                        <td>{{ \Carbon\Carbon::parse($p->tanggal_pelaksanaan)->format('d/m/Y') }}</td>
                        <td>{{ $p->frekuensi }}x</td>
                        <td>{{ $p->jumlah_sasaran }} orang</td>
                        <td>{{ $p->user->name }}</td>
                        <td>{{ $p->keterangan ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" style="text-align:center; color:var(--text-muted); padding:32px">
                            Tidak ada data untuk periode ini
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection