@extends('layouts.app')

@section('title', 'Peta Wilayah')
@section('page-title', 'Peta Wilayah')

@section('content')
    <div class="page-header">
        <h1>Peta Wilayah Kerja</h1>
        <p>Visualisasi sebaran wilayah kegiatan pencegahan HIV</p>
    </div>

    <div class="card">
        {{-- Filter --}}
        <div style="margin-bottom:16px; display:flex; align-items:center; gap:12px">
            <i class="bi bi-info-circle" style="color:var(--primary)"></i>
            <span style="font-size:13.5px; color:var(--text-muted)">
                Wilayah yang belum memiliki koordinat tidak akan muncul di peta.
                Isi latitude dan longitude di menu <strong>Data Wilayah</strong>.
            </span>
        </div>

        {{-- Peta --}}
        <div id="map" style="height:500px; border-radius:12px; z-index:1"></div>
    </div>

    {{-- Data wilayah untuk JavaScript --}}
    <script>
        const wilayahData = @json($wilayah);
    </script>
@endsection

@push('scripts')
    {{-- Leaflet CSS & JS --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        // Inisialisasi peta — koordinat awal di Banyudono, Boyolali
        const map = L.map('map').setView([-7.5248, 110.6010], 13);

        // Layer peta dari OpenStreetMap
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        // Tambahkan marker untuk setiap wilayah yang punya koordinat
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