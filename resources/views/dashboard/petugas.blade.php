@extends('layouts.app')

@section('title', 'Dashboard Petugas')
@section('page-title', 'Dashboard')

@section('content')
    <div class="page-header">
        <h1>Selamat Datang, {{ auth()->user()->name }}</h1>
        <p>Input dan pantau data kegiatan pencegahan HIV</p>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="bi bi-clipboard2-check-fill"></i></div>
            <div class="stat-info">
                <h3>{{ $totalPelaksanaan }}</h3>
                <p>Total Pelaksanaan</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green"><i class="bi bi-calendar-check-fill"></i></div>
            <div class="stat-info">
                <h3>{{ $pelaksanaanBulanIni }}</h3>
                <p>Pelaksanaan Bulan Ini</p>
            </div>
        </div>
    </div>

    <div class="card">
        <p style="color:var(--text-muted); font-size:13.5px">
            <i class="bi bi-info-circle"></i>
            Gunakan menu <strong>Data Pelaksanaan</strong> untuk menginput realisasi kegiatan.
        </p>
    </div>
@endsection