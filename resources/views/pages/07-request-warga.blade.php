@extends('layouts.app')
@section('title', 'Request Warga | Lapak Sekota')
@section('tabbar', auth()->user()->role === 'penjual' ? 'request' : 'beranda')

@section('content')
@php $isPenjual = auth()->user()->role === 'penjual'; @endphp

<h1><i data-lucide="megaphone" class="icon-inline g" style="width:20px;height:20px"></i> Request Produk Warga</h1>
<p class="sub">{{ $isPenjual ? 'Lihat kebutuhan warga sekitar dan kirim penawaranmu' : 'Cari yang belum ada? UMKM sekitar bisa menawarkan' }}</p>

@if(!$isPenjual)
    <div class="card">
        <form method="POST" action="{{ route('request-warga.store') }}">
            @csrf
            <input name="judul_request" placeholder="mis. kue ulang tahun, keranjang bambu" required>
            <input type="number" name="budget" placeholder="Budget Rp" required>
            <button type="submit" class="btn y"><i data-lucide="send" class="icon-inline"></i> Ajukan</button>
        </form>
    </div>
@endif

@foreach($requests as $req)
    <div class="card">
        <div class="row">
            <b>{{ $req->judul_request }}</b>
            <span class="chip {{ $req->status === 'Terbuka' ? 'on' : '' }}">{{ $req->status }}</span>
        </div>
        <small><i data-lucide="user" style="width:11px;height:11px;vertical-align:-1px"></i> {{ $req->pemohon }} · budget Rp{{ number_format($req->budget, 0, ',', '.') }}</small>

        @foreach($req->offers as $offer)
            <div class="card" style="margin:10px 0 0;background:var(--sel);border-color:var(--g)">
                <b><i data-lucide="store" class="icon-inline g"></i>{{ $offer->nama_umkm }} · Rp{{ number_format($offer->harga_tawaran, 0, ',', '.') }}</b><br>
                <small>{{ $offer->catatan }}</small>
            </div>
        @endforeach

        @if($isPenjual && $req->status === 'Terbuka')
            <form method="POST" action="{{ route('request-warga.tawar', $req->id) }}" style="margin-top:10px">
                @csrf
                <div style="display:grid;grid-template-columns:1fr 1.4fr;gap:6px">
                    <input type="number" name="harga_tawaran" placeholder="Harga Rp" required>
                    <input name="catatan" placeholder="Catatan (mis. Bisa H-1)">
                </div>
                <button type="submit" class="btn y" style="margin-top:0">
                    <i data-lucide="tag" class="icon-inline"></i> Kirim Penawaran Produk
                </button>
            </form>
        @elseif(!$isPenjual && $req->status === 'Terbuka' && ($req->pemohon === 'Kamu' || $req->pemohon === auth()->user()->name))
            <form method="POST" action="{{ route('request-warga.tutup', $req->id) }}">
                @csrf
                <button type="submit" class="btn o"><i data-lucide="x-circle" class="icon-inline"></i> Tutup permintaan</button>
            </form>
        @endif
    </div>
@endforeach
@endsection