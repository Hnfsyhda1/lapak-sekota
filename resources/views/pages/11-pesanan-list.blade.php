@extends('layouts.app')
@section('title', 'Pesanan Masuk | Lapak Sekota')
@section('tabbar', 'pesanan')

@section('content')
@php $isPenjual = auth()->user()->role === 'penjual'; @endphp

<h1>{{ $isPenjual ? 'Pesanan Masuk' : 'Pesanan Saya' }}</h1>
<p class="sub">{{ $isPenjual ? 'Kelola pesanan pelanggan hari ini' : 'Klik pesanan untuk lacak & hubungi kurir' }}</p>

{{-- Filter Tabs Sesuai Mockup 2 --}}
<div style="margin-bottom:12px">
    @foreach(['Baru', 'Disiapkan', 'Dijemput', 'Selesai'] as $st)
        <a href="{{ route('pesanan.list', ['status' => $statusFilter === $st ? 'Semua' : $st]) }}"
           class="chip {{ $statusFilter === $st ? 'green-on' : '' }}">
            {{ $st }} {{ $counts[$st] > 0 ? $counts[$st] : '' }}
        </a>
    @endforeach
</div>

@forelse($orders as $order)
    @php
        $pillClass = match($order->status_pesanan) {
            'Baru' => 'pill-baru',
            'Disiapkan' => 'pill-siap',
            'Dijemput' => 'pill-jemput',
            default => 'pill-selesai',
        };
        $first = $order->items->first();
    @endphp
    <a href="{{ route('pesanan-dibuat', $order->nomor_pesanan) }}" class="order-card-link">
        <div class="card row">
            <div>
                <b>{{ $order->nomor_pesanan }} {{ $order->nama_penerima }}</b><br>
                <small>
                    @if($first)
                        {{ $first->qty }} {{ $first->product->nama_produk }}, Rp{{ number_format($order->total_bayar, 0, ',', '.') }}
                    @else
                        Rp{{ number_format($order->total_bayar, 0, ',', '.') }}
                    @endif
                </small><br>
                <small style="color:{{ $order->status_pesanan === 'Dijemput' ? '#15803D' : '#1D4ED8' }};font-weight:600">
                    {{ $order->jadwal_jemput ?? 'Jemput siang 12.00' }}
                </small>
            </div>
            <span class="{{ $pillClass }}">{{ $order->status_pesanan }}</span>
        </div>
    </a>
@empty
    <div class="card" style="text-align:center;padding:24px 16px">
        <small>Belum ada pesanan pada kategori ini.</small>
    </div>
@endforelse
@endsection