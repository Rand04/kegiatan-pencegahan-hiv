@extends('layouts.app')

@section('title', 'Tambah Wilayah')
@section('page-title', 'Tambah Wilayah')

@section('content')
    <div class="page-header">
        <h1>Tambah Wilayah</h1>
        <p>Tambah data wilayah kerja Puskesmas</p>
    </div>

    <div class="card" style="max-width:600px">
        <form method="POST" action="{{ route('admin.wilayah.store') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Nama Wilayah</label>
                <input type="text" name="nama_wilayah" class="form-control"
                    value="{{ old('nama_wilayah') }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Kecamatan</label>
                <input type="text" name="kecamatan" class="form-control"
                    value="{{ old('kecamatan') }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Latitude <span style="color:var(--text-muted)">(opsional)</span></label>
                <input type="text" name="latitude" class="form-control"
                    value="{{ old('latitude') }}" placeholder="contoh: -7.524">
            </div>
            <div class="form-group">
                <label class="form-label">Longitude <span style="color:var(--text-muted)">(opsional)</span></label>
                <input type="text" name="longitude" class="form-control"
                    value="{{ old('longitude') }}" placeholder="contoh: 110.601">
            </div>
            <div style="display:flex; gap:10px; margin-top:8px">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg"></i> Simpan
                </button>
                <a href="{{ route('admin.wilayah.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection