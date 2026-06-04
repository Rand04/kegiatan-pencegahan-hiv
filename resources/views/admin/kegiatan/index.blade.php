@extends('layouts.app')

@section('title', 'Data Kegiatan')
@section('page-title', 'Data Kegiatan')

@section('content')
    <div class="page-header">
        <h1>Data Kegiatan</h1>
        <p>Kelola jenis kegiatan pencegahan HIV</p>
    </div>

    <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px">
            <h3 style="font-size:15px; font-weight:700">Daftar Kegiatan</h3>
            <a href="{{ route('admin.kegiatan.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Tambah Kegiatan
            </a>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kegiatan</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kegiatan as $index => $k)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $k->nama_kegiatan }}</td>
                        <td>{{ $k->deskripsi ?? '-' }}</td>
                        <td style="display:flex; gap:8px">
                            <a href="{{ route('admin.kegiatan.edit', $k->id) }}" class="btn btn-secondary">
                                <i class="bi bi-pencil-fill"></i> Edit
                            </a>
                            <form method="POST" action="{{ route('admin.kegiatan.destroy', $k->id) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger"
                                    onclick="return confirm('Yakin hapus kegiatan ini?')">
                                    <i class="bi bi-trash-fill"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align:center; color:var(--text-muted); padding:32px">
                            Belum ada data kegiatan
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection