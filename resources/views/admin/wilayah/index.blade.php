@extends('layouts.app')

@section('title', 'Data Wilayah')
@section('page-title', 'Data Wilayah')

@section('content')
    <div class="page-header">
        <h1>Data Wilayah</h1>
        <p>Kelola data wilayah kerja Puskesmas</p>
    </div>

    <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px">
            <h3 style="font-size:15px; font-weight:700">Daftar Wilayah</h3>
            <a href="{{ route('admin.wilayah.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Tambah Wilayah
            </a>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Wilayah</th>
                        <th>Kecamatan</th>
                        <th>Latitude</th>
                        <th>Longitude</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($wilayah as $index => $w)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $w->nama_wilayah }}</td>
                        <td>{{ $w->kecamatan }}</td>
                        <td>{{ $w->latitude ?? '-' }}</td>
                        <td>{{ $w->longitude ?? '-' }}</td>
                        <td style="display:flex; gap:8px">
                            <a href="{{ route('admin.wilayah.edit', $w->id) }}" class="btn btn-secondary">
                                <i class="bi bi-pencil-fill"></i> Edit
                            </a>
                            <form method="POST" action="{{ route('admin.wilayah.destroy', $w->id) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger"
                                    onclick="return confirm('Yakin hapus wilayah ini?')">
                                    <i class="bi bi-trash-fill"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align:center; color:var(--text-muted); padding:32px">
                            Belum ada data wilayah
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection