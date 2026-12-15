@extends('layouts.app')
@section('title', 'Sekitar Saya | Lapak Sekota')
@section('tabbar', 'sekitar')

@push('head')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endpush

@section('content')
<div class="row">
    <div>
        <h1>Sekitar Saya</h1>
        <p class="sub" style="margin-bottom:8px">UMKM terdekat dari lokasimu</p>
    </div>
    <button type="button" class="btn s y" onclick="ambilGps()" id="btnGps">
        <i data-lucide="locate-fixed" class="icon-inline"></i> GPS Saya
    </button>
</div>

<div class="note" id="gpsStatus" style="font-size:11px">
    @if($userLat && $userLng)
        <i data-lucide="map-pin" class="icon-inline"></i> GPS aktif: {{ number_format($userLat, 5) }}, {{ number_format($userLng, 5) }}
    @else
        <i data-lucide="radar" class="icon-inline"></i> Mengambil titik GPS perangkat...
    @endif
</div>

@foreach([500 => '500 m', 1000 => '1 km', 2000 => '2 km', 5000 => '5 km'] as $val => $label)
    <a class="chip {{ $radius === $val ? 'on' : '' }}"
       href="{{ route('sekitar-saya', ['radius' => $val, 'lat' => $userLat, 'lng' => $userLng]) }}">{{ $label }}</a>
@endforeach

<div id="gpsMap"></div>

@forelse($umkms as $umkm)
    <div class="card row">
        <div>
            <b><i data-lucide="store" class="icon-inline g"></i>{{ $umkm->nama_usaha }}</b><br>
            <small>
                <i data-lucide="footprints" style="width:12px;height:12px;vertical-align:-2px"></i>
                {{ $umkm->jarak_label }} · jalan kaki {{ $umkm->estimasi_menit }} menit
            </small>
        </div>
        <a class="btn s y" href="{{ route('beranda') }}">Lihat produk</a>
    </div>
@empty
    <div class="card">
        <small>Belum ada UMKM dalam radius {{ $radius < 1000 ? $radius.' m' : ($radius/1000).' km' }}. Coba perbesar radius jarak.</small>
    </div>
@endforelse

@php
    $umkmPoints = $umkms->map(function ($u) {
        return [
            'nama' => $u->nama_usaha,
            'jarak' => $u->jarak_label,
            'lat' => (float) $u->live_lat,
            'lng' => (float) $u->live_lng,
        ];
    })->values();
@endphp

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    const userLat = {{ $userLat ?? -6.3465 }};
    const userLng = {{ $userLng ?? 106.7395 }};
    const hasLiveGps = {{ ($userLat && $userLng) ? 'true' : 'false' }};
    const radiusMeter = {{ $radius }};
    const umkmPoints = @json($umkmPoints);

    const map = L.map('gpsMap', { zoomControl: false }).setView([userLat, userLng], 14);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap'
    }).addTo(map);

    L.circle([userLat, userLng], {
        color: '#0E6B5C',
        fillColor: '#0E6B5C',
        fillOpacity: 0.12,
        radius: radiusMeter
    }).addTo(map);

    L.marker([userLat, userLng]).addTo(map)
        .bindPopup('<b>Kamu</b><br>Titik lokasimu saat ini').openPopup();

    umkmPoints.forEach(u => {
        L.circleMarker([u.lat, u.lng], {
            radius: 8,
            fillColor: '#F5B800',
            color: '#12302B',
            weight: 2,
            fillOpacity: 1
        }).addTo(map).bindPopup(`<b>${u.nama}</b><br>${u.jarak}`);
    });

    function ambilGps() {
        const statusEl = document.getElementById('gpsStatus');
        if (!navigator.geolocation) {
            statusEl.textContent = 'Browser tidak mendukung GPS.';
            return;
        }
        statusEl.textContent = 'Mendeteksi lokasi GPS perangkat (Mobile/Web)...';

        navigator.geolocation.getCurrentPosition(
            (pos) => {
                const lat = pos.coords.latitude.toFixed(6);
                const lng = pos.coords.longitude.toFixed(6);
                const url = new URL(window.location.href);
                url.searchParams.set('lat', lat);
                url.searchParams.set('lng', lng);
                url.searchParams.set('radius', radiusMeter);
                window.location.href = url.toString();
            },
            (err) => {
                statusEl.innerHTML = 'Izin lokasi ditolak / tidak tersedia (' + err.message + '). Pastikan izin Lokasi aktif di browser.';
            },
            { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
        );
    }

    if (!hasLiveGps) {
        ambilGps();
    }
</script>
@endpush
@endsection