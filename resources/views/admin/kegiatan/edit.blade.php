@extends('layouts.app')

@section('title', 'Edit Kegiatan')
@section('page-title', 'Edit Kegiatan')

@section('content')
    <div class="page-header">
        <h1>Edit Kegiatan</h1>
        <p>Ubah data jenis kegiatan pencegahan HIV</p>
    </div>

    <div class="card" style="max-width:600px">
        <form method="POST" action="{{ route('admin.kegiatan.update', $kegiatan->id) }}">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label class="form-label">Nama Kegiatan</label>
                <input type="text" name="nama_kegiatan" class="form-control"
                    value="{{ old('nama_kegiatan', $kegiatan->nama_kegiatan) }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Deskripsi <span style="color:var(--text-muted)">(opsional)</span></label>
                <textarea name="deskripsi" class="form-control" rows="4">{{ old('deskripsi', $kegiatan->deskripsi) }}</textarea>
            </div>
            <div style="display:flex; gap:10px; margin-top:8px">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg"></i> Update
                </button>
                <a href="{{ route('admin.kegiatan.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection