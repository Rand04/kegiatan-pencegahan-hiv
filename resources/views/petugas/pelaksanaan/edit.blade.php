@extends('layouts.app')

@section('title', 'Edit Pelaksanaan')
@section('page-title', 'Edit Data Pelaksanaan')

@section('content')
    <div class="page-header">
        <h1>Edit Data Pelaksanaan</h1>
        <p>Ubah data realisasi kegiatan pencegahan HIV</p>
    </div>

    <div class="card" style="max-width:650px">
        <form method="POST" action="{{ route('petugas.pelaksanaan.update', $pelaksanaan->id) }}">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label class="form-label">Wilayah</label>
                <select name="wilayah_id" class="form-control" required>
                    <option value="">-- Pilih Wilayah --</option>
                    @foreach($wilayah as $w)
                        <option value="{{ $w->id }}"
                            {{ old('wilayah_id', $pelaksanaan->wilayah_id) == $w->id ? 'selected' : '' }}>
                            {{ $w->nama_wilayah }} - {{ $w->kecamatan }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Jenis Kegiatan</label>
                <select name="kegiatan_id" class="form-control" required>
                    <option value="">-- Pilih Kegiatan --</option>
                    @foreach($kegiatan as $k)
                        <option value="{{ $k->id }}"
                            {{ old('kegiatan_id', $pelaksanaan->kegiatan_id) == $k->id ? 'selected' : '' }}>
                            {{ $k->nama_kegiatan }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px">
                <div class="form-group">
                    <label class="form-label">Frekuensi Kegiatan</label>
                    <input type="number" name="frekuensi" class="form-control"
                        value="{{ old('frekuensi', $pelaksanaan->frekuensi) }}" min="1" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Jumlah Sasaran</label>
                    <input type="number" name="jumlah_sasaran" class="form-control"
                        value="{{ old('jumlah_sasaran', $pelaksanaan->jumlah_sasaran) }}" min="1" required>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Tanggal Pelaksanaan</label>
                <input type="date" name="tanggal_pelaksanaan" class="form-control"
                    value="{{ old('tanggal_pelaksanaan', $pelaksanaan->tanggal_pelaksanaan) }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Keterangan <span style="color:var(--text-muted)">(opsional)</span></label>
                <textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan', $pelaksanaan->keterangan) }}</textarea>
            </div>
            <div style="display:flex; gap:10px; margin-top:8px">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg"></i> Update
                </button>
                <a href="{{ route('petugas.pelaksanaan.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection