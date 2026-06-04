@extends('layouts.app')

@section('title', 'Edit Wilayah')
@section('page-title', 'Edit Wilayah')

@section('content')
    <div class="page-header">
        <h1>Edit Wilayah</h1>
        <p>Ubah data wilayah kerja Puskesmas</p>
    </div>

    <div class="card" style="max-width:600px">
        <form method="POST" action="{{ route('admin.wilayah.update', $wilayah->id) }}">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label class="form-label">Nama Wilayah</label>
                <input type="text" name="nama_wilayah" class="form-control"
                    value="{{ old('nama_wilayah', $wilayah->nama_wilayah) }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Kecamatan</label>
                <input type="text" name="kecamatan" class="form-control"
                    value="{{ old('kecamatan', $wilayah->kecamatan) }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Latitude <span style="color:var(--text-muted)">(opsional)</span></label>
                <input type="text" name="latitude" class="form-control"
                    value="{{ old('latitude', $wilayah->latitude) }}"
                    placeholder="contoh: -7.524">
            </div>
            <div class="form-group">
                <label class="form-label">Longitude <span style="color:var(--text-muted)">(opsional)</span></label>
                <input type="text" name="longitude" class="form-control"
                    value="{{ old('longitude', $wilayah->longitude) }}"
                    placeholder="contoh: 110.601">
            </div>
            <div style="display:flex; gap:10px; margin-top:8px">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg"></i> Update
                </button>
                <a href="{{ route('admin.wilayah.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection