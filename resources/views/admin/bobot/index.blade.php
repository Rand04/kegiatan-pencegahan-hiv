@extends('layouts.app')

@section('title', 'Bobot Penilaian')
@section('page-title', 'Bobot Penilaian Kegiatan')

@section('content')
    <div class="page-header">
        <h1>Bobot Penilaian</h1>
        <p>Kelola tingkat kepentingan tiap aspek penilaian kegiatan per tahun</p>
    </div>

    {{-- Filter Tahun --}}
    <div class="card" style="margin-bottom:20px">
        <form method="GET" action="{{ route('admin.bobot.index') }}">
            <div style="display:flex; align-items:end; gap:16px">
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
                    <i class="bi bi-search"></i> Tampilkan
                </button>
            </div>
        </form>
    </div>

    <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px">

        {{-- Tabel Bobot --}}
        <div class="card">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px">
                <h3 style="font-size:15px; font-weight:700">Bobot Penilaian Tahun {{ $tahun }}</h3>
                @if($totalBobot > 0)
                    <span class="badge {{ $totalBobot == 1 ? 'badge-green' : 'badge-orange' }}">
                        Total: {{ $totalBobot * 100 }}%
                    </span>
                @endif
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Aspek Penilaian</th>
                            <th>Nilai Bobot</th>
                            <th>Persentase</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bobot as $b)
                        <tr>
                            <td>
                                <span class="badge badge-blue">{{ $b->kriteria->kode_kriteria }}</span>
                                {{ $b->kriteria->nama_kriteria }}
                            </td>
                            <td>{{ $b->bobot }}</td>
                            <td>{{ $b->bobot * 100 }}%</td>
                            <td>
                                <form method="POST" action="{{ route('admin.bobot.destroy', $b->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger"
                                        onclick="return confirm('Yakin hapus bobot ini?')">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" style="text-align:center; color:var(--text-muted); padding:32px">
                                Belum ada bobot penilaian untuk tahun {{ $tahun }}
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($totalBobot > 0 && $totalBobot != 1)
                <div class="alert alert-danger" style="margin-top:16px">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    Total bobot harus 100%. Saat ini: {{ $totalBobot * 100 }}%
                </div>
            @endif

            @if($totalBobot == 1)
                <div class="alert alert-success" style="margin-top:16px">
                    <i class="bi bi-check-circle-fill"></i>
                    Total bobot sudah tepat 100% — siap digunakan untuk perhitungan
                </div>
            @endif
        </div>

        {{-- Form Tambah Bobot --}}
        <div class="card">
            <h3 style="font-size:15px; font-weight:700; margin-bottom:16px">Tambah / Ubah Bobot</h3>

            @if($kriteria->isEmpty())
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    Tambahkan aspek penilaian dulu sebelum mengisi bobot.
                </div>
            @else
                <form method="POST" action="{{ route('admin.bobot.store') }}">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Aspek Penilaian</label>
                        <select name="kriteria_id" class="form-control" required>
                            <option value="">-- Pilih Aspek Penilaian --</option>
                            @foreach($kriteria as $k)
                                <option value="{{ $k->id }}">
                                    {{ $k->kode_kriteria }} — {{ $k->nama_kriteria }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Bobot</label>
                        <input type="number" name="bobot" class="form-control"
                            step="0.01" min="0.01" max="1" required
                            placeholder="contoh: 0.30 untuk 30%">
                        <small style="color:var(--text-muted); font-size:12px">
                            Masukkan dalam format desimal. Contoh: 30% = 0.30
                        </small>
                    </div>
                    <input type="hidden" name="tahun" value="{{ $tahun }}">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg"></i> Simpan
                    </button>
                </form>
            @endif
        </div>

    </div>
@endsection