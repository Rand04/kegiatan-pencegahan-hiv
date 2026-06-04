@extends('layouts.app')

@section('title', 'Tambah Aspek Penilaian')
@section('page-title', 'Tambah Aspek Penilaian')

@section('content')
    <div class="page-header">
        <h1>Tambah Aspek Penilaian</h1>
        <p>Tambah aspek penilaian kegiatan pencegahan HIV</p>
    </div>

    <div class="card" style="max-width:600px">
        <form method="POST" action="{{ route('admin.kriteria.store') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Kode Aspek</label>
                <input type="text" name="kode_kriteria" class="form-control"
                    value="{{ old('kode_kriteria') }}" required
                    placeholder="contoh: C1, C2, C3">
            </div>
            <div class="form-group">
                <label class="form-label">Nama Aspek</label>
                <input type="text" name="nama_kriteria" class="form-control"
                    value="{{ old('nama_kriteria') }}" required
                    placeholder="contoh: Frekuensi Kegiatan">
            </div>
            <div class="form-group">
                <label class="form-label">Sifat Penilaian</label>
                <select name="tipe" class="form-control" required>
                    <option value="benefit" {{ old('tipe') == 'benefit' ? 'selected' : '' }}>
                        Makin Besar Makin Baik
                    </option>
                    <option value="cost" {{ old('tipe') == 'cost' ? 'selected' : '' }}>
                        Makin Kecil Makin Baik
                    </option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Keterangan <span style="color:var(--text-muted)">(opsional)</span></label>
                <textarea name="keterangan" class="form-control" rows="3"
                    placeholder="Penjelasan singkat aspek penilaian ini...">{{ old('keterangan') }}</textarea>
            </div>
            <div style="display:flex; gap:10px; margin-top:8px">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg"></i> Simpan
                </button>
                <a href="{{ route('admin.kriteria.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection