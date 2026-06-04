@extends('layouts.app')

@section('title', 'Peta Wilayah')
@section('page-title', 'Peta Wilayah')

@section('content')
    <div class="page-header">
        <h1>Peta Wilayah Kerja</h1>
        <p>Visualisasi sebaran wilayah kegiatan pencegahan HIV</p>
    </div>

    <div class="card">
        <div style="margin-bottom:16px; display:flex; align-items:center; gap:12px">
            <i class="bi bi-info-circle" style="color:var(--primary)"></i>
            <span style="font-size:13.5px; color:var(--text-muted)">
                Marker pada peta menunjukkan wilayah kerja Puskesmas Banyudono 1.
                Klik marker untuk melihat detail wilayah.
            </span>
        </div>

        <div id="map" style="height:500px; border-radius:12px; z-index:1"></div>
    </div>

    <script>
        const wilayahData = @json($wilayah);
    </script>
@endsection

@push('scripts')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        const map = L.map('map').setView([-7.5248, 110.6010], 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        wilayahData.forEach(function(w) {
            if (w.latitude && w.longitude) {
                const marker = L.marker([w.latitude, w.longitude]).addTo(map);
                marker.bindPopup(`
                    <div style="font-family: 'Plus Jakarta Sans', sans-serif; min-width:180px">
                        <strong style="font-size:14px">${w.nama_wilayah}</strong><br>
                        <span style="color:#64748b; font-size:12px">Kecamatan ${w.kecamatan}</span>
                    </div>
                `);
            }
        });
    </script>
@endpush