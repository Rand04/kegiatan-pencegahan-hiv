@extends('layouts.app')

@section('title', 'Dashboard Kepala Puskesmas')
@section('page-title', 'Dashboard')

@section('content')
    <div class="page-header">
        <h1>Selamat Datang, {{ auth()->user()->name }}</h1>
        <p>Pantau hasil evaluasi kegiatan pencegahan HIV di wilayah Puskesmas Banyudono 1</p>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="bi bi-map-fill"></i></div>
            <div class="stat-info">
                <h3>{{ $totalWilayah }}</h3>
                <p>Total Wilayah</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green"><i class="bi bi-clipboard2-pulse-fill"></i></div>
            <div class="stat-info">
                <h3>{{ $totalKegiatan }}</h3>
                <p>Total Kegiatan</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon orange"><i class="bi bi-activity"></i></div>
            <div class="stat-info">
                <h3>{{ $pelaksanaanBulanIni }}</h3>
                <p>Pelaksanaan Bulan Ini</p>
            </div>
        </div>
    </div>

    <div class="card">
        <p style="color:var(--text-muted); font-size:13.5px">
            <i class="bi bi-info-circle"></i>
            Hasil evaluasi SAW akan tersedia setelah data kegiatan diinput oleh petugas.
        </p>
    </div>
@endsection