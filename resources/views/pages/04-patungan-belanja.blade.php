@extends('layouts.app')
@section('title', 'Patungan Belanja | Lapak Sekota')
@section('tabbar', 'patungan')

@section('content')
<h1><i data-lucide="users" class="icon-inline g" style="width:20px;height:20px"></i> Patungan Belanja</h1>
<p class="sub">Gabung pesanan, harga turun 10% saat target penuh</p>

@foreach($groupBuys as $gb)
    <div class="card">
        <div class="row">
            <span class="foto {{ $gb->product->warna_kartu }}">
                @if($gb->product->foto)
                    <img src="{{ asset($gb->product->foto) }}" alt="" onerror="this.remove()">
                @endif
            </span>
            <div class="grow">
                <b>{{ $gb->product->nama_produk }}</b><br>
                <small>{{ $gb->product->umkm->nama_usaha }} · Rp{{ number_format($gb->harga_normal, 0, ',', '.') }} jadi Rp{{ number_format($gb->harga_patungan, 0, ',', '.') }}</small>
            </div>
        </div>
        <div class="bar"><i style="width:{{ $gb->persen }}%"></i></div>
        <small><i data-lucide="user-check" style="width:12px;height:12px;vertical-align:-2px"></i> {{ $gb->peserta_saat_ini }} dari {{ $gb->target_peserta }} orang · ongkir Rp{{ number_format($gb->ongkir_per_orang, 0, ',', '.') }} per orang</small><br>

        <form method="POST" action="{{ route('patungan-belanja.gabung', $gb->id) }}">
            @csrf
            <button type="submit" class="btn s y"><i data-lucide="user-plus" class="icon-inline"></i> Gabung patungan</button>
        </form>
    </div>
@endforeach

<div class="card">
    <h2><i data-lucide="plus-circle" class="icon-inline g"></i>Mulai patungan baru</h2>
    <form method="POST" action="{{ route('patungan-belanja.store') }}">
        @csrf
        <select name="product_id" required>
            <option value="">Pilih produk</option>
            @foreach($products as $p)
                <option value="{{ $p->id }}">{{ $p->nama_produk }} (Rp{{ number_format($p->harga, 0, ',', '.') }})</option>
            @endforeach
        </select>
        <input type="number" name="target_peserta" placeholder="4 orang" value="4" min="2" required>
        <button type="submit" class="btn y"><i data-lucide="users" class="icon-inline"></i> Mulai patungan</button>
    </form>
</div>
@endsection