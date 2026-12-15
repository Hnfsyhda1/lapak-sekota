@extends('layouts.app')
@section('title', 'Rapor Usaha | Lapak Sekota')
@section('tabbar', 'rapor')

@section('content')
<a href="{{ route('beranda') }}" style="font-size:12px;color:var(--g);font-weight:700;text-decoration:none;display:inline-block;margin-bottom:6px">‹ Kembali</a>
<h1>Rapor Usaha</h1>
<p class="sub">Oktober 2026, dirangkum otomatis dari transaksi</p>

{{-- 2 Kartu Ringkasan Rapor --}}
<div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:12px">
    <div class="card" style="margin:0">
        <small>Total pesanan</small>
        <div style="font-size:24px;font-weight:800;margin-top:4px">48</div>
    </div>
    <div class="card" style="margin:0">
        <small>Pemasukan</small>
        <div style="font-size:24px;font-weight:800;margin-top:4px">Rp3,6 jt</div>
    </div>
</div>

{{-- Grafik Batang Penjualan Per Minggu --}}
<div class="card">
    <div class="row">
        <h2 style="margin:0">Penjualan per minggu</h2>
        <span class="pill-jemput">+12%</span>
    </div>
    <div class="bar-figma">
        <i style="height:45%"></i>
        <i style="height:65%"></i>
        <i style="height:95%"></i>
        <i style="height:50%"></i>
    </div>
</div>

{{-- Sakelar Izinkan Bank Daerah Melihat Rapor --}}
<div class="card row">
    <div class="grow">
        <b>Izinkan Bank Daerah melihat rapor</b><br>
        <small>Kamu yang memutuskan, bisa dicabut kapan saja</small>
    </div>
    <form method="POST" action="{{ route('rapor-usaha.toggle') }}">
        @csrf
        <label class="switch">
            <input type="checkbox" {{ $umkm->izinkan_bank ? 'checked' : '' }} onchange="this.form.submit()">
            <span class="slider"></span>
        </label>
    </form>
</div>

{{-- Tombol Utama Biru Sesuai Mockup 4 --}}
<form method="POST" action="{{ route('rapor-usaha.kirim') }}" style="margin-top:24px">
    @csrf
    <button type="submit" class="btn btn-blue">Bagikan ke Bank Daerah</button>
</form>
@endsection