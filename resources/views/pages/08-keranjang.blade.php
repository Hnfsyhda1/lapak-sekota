@extends('layouts.app')
@section('title', 'Keranjang | Lapak Sekota')
@section('tabbar', 'keranjang')

@section('content')
<h1><i data-lucide="shopping-cart" class="icon-inline g" style="width:20px;height:20px"></i> Keranjang</h1>
<p class="sub">{{ $items->count() }} produk siap di-checkout</p>

@forelse($items as $item)
    <div class="card row">
        <span class="foto {{ $item->product->warna_kartu }}">
            @if($item->product->foto)
                <img src="{{ asset($item->product->foto) }}" alt="" onerror="this.remove()">
            @endif
        </span>
        <div class="grow">
            <b>{{ $item->product->nama_produk }}</b><br>
            <small>{{ $item->product->umkm->nama_usaha }} · Rp{{ number_format($item->harga_satuan, 0, ',', '.') }}{{ $item->is_patungan ? ' · patungan' : '' }}</small>
        </div>
        <span>
            <form method="POST" action="{{ route('keranjang.qty', $item->id) }}" style="display:inline">
                @csrf
                <input type="hidden" name="action" value="dec">
                <button type="submit" class="qty-btn">-</button>
            </form>
            <b style="margin:0 4px">{{ $item->qty }}</b>
            <form method="POST" action="{{ route('keranjang.qty', $item->id) }}" style="display:inline">
                @csrf
                <input type="hidden" name="action" value="inc">
                <button type="submit" class="qty-btn">+</button>
            </form>
        </span>
    </div>
@empty
    <div class="card" style="text-align:center;padding:24px 16px">
        <i data-lucide="shopping-bag" style="width:32px;height:32px;color:var(--mute);margin-bottom:8px"></i>
        <div class="b">Keranjangmu masih kosong</div>
        <small>Yuk pilih produk UMKM lokal di beranda!</small>
        <a class="btn y" href="{{ route('beranda') }}">Mulai Belanja</a>
    </div>
@endforelse

@if($items->isNotEmpty())
    <div class="card">
        <h2><i data-lucide="ticket" class="icon-inline g"></i>Kode Voucher</h2>
        <form method="GET" action="{{ route('keranjang') }}" class="row">
            <input name="voucher" value="{{ $kodeVoucher }}" placeholder="Coba: SEKOTA5K" style="margin:0">
            <button type="submit" class="btn s o" style="margin:0">Pakai</button>
        </form>
    </div>

    <div class="card">
        <div class="row"><small>Subtotal</small><b>Rp{{ number_format($subtotal, 0, ',', '.') }}</b></div>
        <div class="row"><small>Potongan Voucher</small><b class="g">-Rp{{ number_format($potongan, 0, ',', '.') }}</b></div>
        <div class="row" style="border-top:1px solid var(--line);padding-top:8px">
            <b>Total Belanja</b><b style="font-size:15px">Rp{{ number_format($total, 0, ',', '.') }}</b>
        </div>
        <a class="btn" href="{{ route('checkout') }}" style="margin-top:12px">
            <i data-lucide="arrow-right" class="icon-inline"></i> Lanjut ke Checkout
        </a>
    </div>
@endif
@endsection