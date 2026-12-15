@extends('layouts.app')
@section('title', 'Cerita UMKM | Lapak Sekota')
@section('tabbar', auth()->user()->role === 'penjual' ? 'cerita' : 'beranda')

@section('content')
@php $isPenjual = auth()->user()->role === 'penjual'; @endphp

<h1><i data-lucide="book-open" class="icon-inline g" style="width:20px;height:20px"></i> Cerita UMKM</h1>
<p class="sub">{{ $isPenjual ? 'Bagikan kisah & aktivitas dapur usahamu ke warga' : 'Kenali orang di balik produkmu' }}</p>

@if($isPenjual)
    <div class="card" style="border-color:var(--g)">
        <b><i data-lucide="pen-line" class="icon-inline g"></i>Ceritakan usahamu hari ini</b>
        <form method="POST" action="{{ route('cerita-umkm.store') }}" style="margin-top:8px">
            @csrf
            <input name="cerita" placeholder="Hari ini kami sedang menyangrai biji kopi baru..." required>
            <button type="submit" class="btn s y"><i data-lucide="send" class="icon-inline"></i> Bagikan ke Warga</button>
        </form>
    </div>
@endif

@foreach($stories as $story)
    <div class="card">
        <div class="row">
            <span class="foto {{ $story->warna_kartu }}">
                @if($story->foto)
                    <img src="{{ asset($story->foto) }}" alt="" onerror="this.remove()">
                @endif
            </span>
            <div class="grow">
                <b>{{ $story->nama_umkm }}</b><br>
                <small>{{ $story->subjudul }}</small>
            </div>
        </div>
        <p style="margin:10px 0">{{ $story->cerita }}</p>
        <small>● {{ $story->poin_1 }}<br>● {{ $story->poin_2 }}</small>
        @if(!$isPenjual)
            <a class="btn y" href="{{ route('beranda') }}"><i data-lucide="shopping-bag" class="icon-inline"></i> Belanja dari toko ini</a>
        @endif
    </div>
@endforeach
@endsection