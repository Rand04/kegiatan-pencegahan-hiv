@extends('layouts.app')

@section('title', 'Aspek Penilaian')
@section('page-title', 'Aspek Penilaian Kegiatan')

@section('content')
    <div class="page-header">
        <h1>Aspek Penilaian</h1>
        <p>Kelola aspek penilaian kegiatan pencegahan HIV</p>
    </div>

    <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px">
            <h3 style="font-size:15px; font-weight:700">Daftar Aspek Penilaian</h3>
            <a href="{{ route('admin.kriteria.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Tambah Aspek
            </a>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Aspek</th>
                        <th>Sifat</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kriteria as $k)
                    <tr>
                        <td><span class="badge badge-blue">{{ $k->kode_kriteria }}</span></td>
                        <td>{{ $k->nama_kriteria }}</td>
                        <td>
                            @if($k->tipe === 'benefit')
                                <span class="badge badge-green">Makin Besar Makin Baik</span>
                            @else
                                <span class="badge badge-orange">Makin Kecil Makin Baik</span>
                            @endif
                        </td>
                        <td>{{ $k->keterangan ?? '-' }}</td>
                        <td style="display:flex; gap:8px">
                            <a href="{{ route('admin.kriteria.edit', $k->id) }}" class="btn btn-secondary">
                                <i class="bi bi-pencil-fill"></i> Edit
                            </a>
                            <form method="POST" action="{{ route('admin.kriteria.destroy', $k->id) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger"
                                    onclick="return confirm('Yakin hapus aspek penilaian ini?')">
                                    <i class="bi bi-trash-fill"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="text-align:center; color:var(--text-muted); padding:32px">
                            Belum ada aspek penilaian — tambahkan setelah wawancara dengan Puskesmas
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection