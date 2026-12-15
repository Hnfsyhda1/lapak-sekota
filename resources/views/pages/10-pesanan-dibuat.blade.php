@extends('layouts.app')
@section('title', 'Lacak Pesanan | Lapak Sekota')
@section('tabbar', 'pesanan')

@section('content')
@php
    $isPenjual = auth()->user()->role === 'penjual';
    $steps = ['Baru', 'Disiapkan', 'Dijemput', 'Selesai'];
    $currentIdx = array_search($order->status_pesanan, $steps);
    $waText = urlencode("Halo {$order->nama_kurir}, saya ingin menanyakan pesanan Lapak Sekota nomor {$order->nomor_pesanan}.");
@endphp

<h1><a class="back" href="{{ route('pesanan.list') }}">‹</a><i data-lucide="navigation" class="icon-inline g" style="width:20px;height:20px"></i> {{ $isPenjual ? 'Kelola Pesanan' : 'Lacak Pesanan' }}</h1>
<p class="sub g">{{ $order->status_pesanan === 'Dibatalkan' ? 'Pesanan dibatalkan' : ($order->status_pesanan === 'Tiba' ? 'Pesanan sudah sampai tujuan' : 'Estimasi tiba hari ini, 1 - 3 jam') }}</p>

{{-- Timeline Pelacakan --}}
<div class="card step">
    @foreach($steps as $i => $st)
        <span class="{{ ($currentIdx !== false && $i <= $currentIdx) ? 'on' : '' }}">
            {{ ($currentIdx !== false && $i <= $currentIdx) ? '●' : '○' }} {{ $st }}
        </span>
    @endforeach
</div>

{{-- Kartu Kurir & Tombol Hubungi Kurir --}}
@if($order->metode_pengiriman === 'Kurir lokal' && $order->status_pesanan !== 'Dibatalkan')
    <div class="courier-box">
        <div class="row">
            <div class="avatar-circle"><i data-lucide="bike"></i></div>
            <div class="grow">
                <b>{{ $order->nama_kurir ?? 'Bang Rudi (Kurir Sekota)' }}</b><br>
                <small>Kurir Lokal Terverifikasi · Plat B 4821 KTA</small>
            </div>
        </div>
        @if(!$isPenjual)
            <div class="btn-row">
                <a class="btn" href="https://wa.me/{{ $order->hp_kurir ?? '6281234567890' }}?text={{ $waText }}" target="_blank">
                    <i data-lucide="message-circle" class="icon-inline"></i> Chat Kurir (WA)
                </a>
                <a class="btn o" href="tel:+{{ $order->hp_kurir ?? '6281234567890' }}">
                    <i data-lucide="phone" class="icon-inline"></i> Telepon
                </a>
            </div>
        @endif
    </div>
@endif

{{-- Panel Update Status Khusus Penjual --}}
@if($isPenjual && $order->status_pesanan !== 'Dibatalkan')
    <div class="card" style="background:var(--sel);border-color:var(--g)">
        <h2><i data-lucide="truck" class="icon-inline g"></i>Perbarui Status Pesanan</h2>
        <form method="POST" action="{{ route('pesanan-dibuat.status', $order->nomor_pesanan) }}" class="row">
            @csrf
            <select name="status_pesanan" style="margin:0">
                @foreach($steps as $st)
                    <option value="{{ $st }}" {{ $order->status_pesanan === $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn s" style="margin:0">Update</button>
        </form>
    </div>
@endif

{{-- Alamat Tujuan --}}
<div class="card">
    <b><i data-lucide="map-pin" class="icon-inline g"></i>{{ $order->nama_penerima }} · {{ $order->no_hp }}</b><br>
    <small>{{ $order->alamat }}</small>
    @if($order->latitude && $order->longitude)
        <br><a href="https://www.google.com/maps?q={{ $order->latitude }},{{ $order->longitude }}" target="_blank" style="font-size:11px;color:var(--g);font-weight:700;text-decoration:none">
            <i data-lucide="external-link" style="width:11px;height:11px;vertical-align:-1px"></i> Buka titik koordinat di Maps
        </a>
    @endif
</div>

{{-- Detail Barang --}}
@foreach($order->items as $item)
    <div class="card">
        <div class="row">
            <b><i data-lucide="store" class="icon-inline g"></i>{{ $item->product->umkm->nama_usaha }}</b>
            <small>{{ $item->product->umkm->jarak_label }}</small>
        </div>
        <div class="row">
            <span class="foto {{ $item->product->warna_kartu }}">
                @if($item->product->foto)
                    <img src="{{ asset($item->product->foto) }}" alt="" onerror="this.remove()">
                @endif
            </span>
            <div class="grow">
                <b>{{ $item->product->nama_produk }}</b><br>
                <small>{{ $item->qty }}x · {{ $item->keterangan ?? 'Pesanan reguler' }}</small>
            </div>
            <b>Rp{{ number_format($item->harga_satuan * $item->qty, 0, ',', '.') }}</b>
        </div>
    </div>
@endforeach

<div class="card">
    <div class="row"><small>Nomor pesanan</small><b>{{ $order->nomor_pesanan }}</b></div>
    <div class="row"><small>Pengiriman</small><b>{{ $order->metode_pengiriman }}</b></div>
    <div class="row"><b>{{ $order->metode_pembayaran }}</b><b>Total: Rp{{ number_format($order->total_bayar, 0, ',', '.') }}</b></div>
</div>

@if(!$isPenjual && !in_array($order->status_pesanan, ['Tiba', 'Dibatalkan']))
    <a class="btn o" href="https://wa.me/6281234567890?text={{ urlencode('Halo Penjual Lapak Sekota, saya bertanya soal pesanan '.$order->nomor_pesanan) }}" target="_blank">
        <i data-lucide="store" class="icon-inline"></i> Hubungi Penjual
    </a>
    <form method="POST" action="{{ route('pesanan-dibuat.batal', $order->nomor_pesanan) }}" onsubmit="return confirm('Batalkan pesanan ini?')">
        @csrf
        <button type="submit" class="btn danger">Batalkan pesanan</button>
    </form>
@endif
@endsection