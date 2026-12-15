@extends('layouts.app')
@section('title', 'Akun Saya | Lapak Sekota')
@section('tabbar', 'akun')

@section('content')
@php $isPenjual = $user->role === 'penjual'; @endphp

<h1><i data-lucide="user-circle" class="icon-inline g" style="width:20px;height:20px"></i> Akun Saya</h1>
<p class="sub">Pengaturan profil & fitur komunitas Lapak Sekota</p>

{{-- Kartu Profil --}}
<div class="card row">
    <div class="avatar-circle">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
    <div class="grow">
        <b>{{ $user->name }}</b><br>
        <small>{{ $user->email }}</small>
    </div>
    <span class="badge-role {{ $isPenjual ? 'seller' : '' }}">{{ ucfirst($user->role) }}</span>
</div>

{{-- Ringkasan Cepat --}}
<div class="stat-row" style="grid-template-columns:1fr 1fr">
    <div class="stat-box">
        <b>{{ $isPenjual ? ($umkm->skor_rapor ?? 82) : $totalPoin }}</b>
        <small>{{ $isPenjual ? 'Skor Rapor Usaha' : 'Poin Belanja Lokal' }}</small>
    </div>
    <div class="stat-box">
        <b>{{ $totalPesanan }}</b>
        <small>Total Transaksi</small>
    </div>
</div>

{{-- Menu Fitur Utama sesuai Peran --}}
<div class="card">
    <h2>{{ $isPenjual ? 'Fitur UMKM & Komunitas' : 'Fitur Warga & Rewards' }}</h2>

    @if($isPenjual)
        <a href="{{ route('rapor-usaha') }}" class="menu-item">
            <div class="menu-left">
                <span class="menu-icon"><i data-lucide="bar-chart-3" style="width:16px;height:16px"></i></span>
                <div><b>Rapor Usaha & Plafon Bank</b><br><small>Skor kelayakan & omzet bulanan</small></div>
            </div>
            <b class="g">›</b>
        </a>
        <a href="{{ route('cerita-umkm') }}" class="menu-item">
            <div class="menu-left">
                <span class="menu-icon"><i data-lucide="book-open" style="width:16px;height:16px"></i></span>
                <div><b>Cerita UMKM</b><br><small>Bagikan kisah & aktivitas dapur usahamu</small></div>
            </div>
            <b class="g">›</b>
        </a>
        <a href="{{ route('request-warga') }}" class="menu-item">
            <div class="menu-left">
                <span class="menu-icon"><i data-lucide="megaphone" style="width:16px;height:16px"></i></span>
                <div><b>Request Produk Warga</b><br><small>Tawarkan produk untuk permintaan sekitar</small></div>
            </div>
            <b class="g">›</b>
        </a>
    @else
        <a href="{{ route('sekitar-saya') }}" class="menu-item">
            <div class="menu-left">
                <span class="menu-icon"><i data-lucide="map-pin" style="width:16px;height:16px"></i></span>
                <div><b>UMKM Sekitar Saya (GPS)</b><br><small>Cari lapak terdekat dari titik lokasimu</small></div>
            </div>
            <b class="g">›</b>
        </a>
        <a href="{{ route('poin-belanja') }}" class="menu-item">
            <div class="menu-left">
                <span class="menu-icon"><i data-lucide="award" style="width:16px;height:16px"></i></span>
                <div><b>Poin Belanja & Voucher</b><br><small>Tukar {{ $totalPoin }} poin dengan diskon</small></div>
            </div>
            <b class="g">›</b>
        </a>
        <a href="{{ route('patungan-belanja') }}" class="menu-item">
            <div class="menu-left">
                <span class="menu-icon"><i data-lucide="users" style="width:16px;height:16px"></i></span>
                <div><b>Patungan Belanja</b><br><small>Beli bareng tetangga hemat 10%</small></div>
            </div>
            <b class="g">›</b>
        </a>
        <a href="{{ route('request-warga') }}" class="menu-item">
            <div class="menu-left">
                <span class="menu-icon"><i data-lucide="megaphone" style="width:16px;height:16px"></i></span>
                <div><b>Request Produk Warga</b><br><small>Ajukan kebutuhan produk ke UMKM lokal</small></div>
            </div>
            <b class="g">›</b>
        </a>
        <a href="{{ route('cerita-umkm') }}" class="menu-item">
            <div class="menu-left">
                <span class="menu-icon"><i data-lucide="book-open" style="width:16px;height:16px"></i></span>
                <div><b>Cerita UMKM</b><br><small>Kenali kisah di balik tetangga penjual</small></div>
            </div>
            <b class="g">›</b>
        </a>
    @endif
</div>

{{-- Tombol Keluar / Ganti Peran --}}
<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="btn danger">
        <i data-lucide="log-out" class="icon-inline"></i> Keluar / Ganti Peran ({{ $isPenjual ? 'Ke Pembeli' : 'Ke Penjual' }})
    </button>
</form>
@endsection