@extends('layouts.app')

@section('title', 'Tambah Kegiatan')
@section('page-title', 'Tambah Kegiatan')

@section('content')
    <div class="page-header">
        <h1>Tambah Kegiatan</h1>
        <p>Tambah jenis kegiatan pencegahan HIV</p>
    </div>

    <div class="card" style="max-width:600px">
        <form method="POST" action="{{ route('admin.kegiatan.store') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Nama Kegiatan</label>
                <input type="text" name="nama_kegiatan" class="form-control"
                    value="{{ old('nama_kegiatan') }}" required
                    placeholder="contoh: Penyuluhan HIV/AIDS">
            </div>
            <div class="form-group">
                <label class="form-label">Deskripsi <span style="color:var(--text-muted)">(opsional)</span></label>
                <textarea name="deskripsi" class="form-control" rows="4"
                    placeholder="Deskripsi singkat kegiatan...">{{ old('deskripsi') }}</textarea>
            </div>
            <div style="display:flex; gap:10px; margin-top:8px">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg"></i> Simpan
                </button>
                <a href="{{ route('admin.kegiatan.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection