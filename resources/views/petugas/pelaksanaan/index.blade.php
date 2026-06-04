@extends('layouts.app')

@section('title', 'Data Pelaksanaan')
@section('page-title', 'Data Pelaksanaan Kegiatan')

@section('content')
    <div class="page-header">
        <h1>Data Pelaksanaan Kegiatan</h1>
        <p>Input dan kelola data realisasi kegiatan pencegahan HIV</p>
    </div>

    <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px">
            <h3 style="font-size:15px; font-weight:700">Daftar Pelaksanaan</h3>
            <a href="{{ route('petugas.pelaksanaan.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Tambah Data
            </a>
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
                        <th>Diinput Oleh</th>
                        <th>Aksi</th>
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
                        <td style="display:flex; gap:8px">
                            <a href="{{ route('petugas.pelaksanaan.edit', $p->id) }}" class="btn btn-secondary">
                                <i class="bi bi-pencil-fill"></i> Edit
                            </a>
                            <form method="POST" action="{{ route('petugas.pelaksanaan.destroy', $p->id) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger"
                                    onclick="return confirm('Yakin hapus data ini?')">
                                    <i class="bi bi-trash-fill"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" style="text-align:center; color:var(--text-muted); padding:32px">
                            Belum ada data pelaksanaan
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection