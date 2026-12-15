@extends('layouts.app')
@section('title', 'Keranjang | Lapak Sekota')
@section('tabbar', 'keranjang')

@section('content')
<div class="row" style="margin-bottom:12px">
    <h1 style="margin:0">Keranjang Belanja</h1>
    <small>{{ $items->sum('qty') }} item</small>
</div>

@if($items->isEmpty())
    <div class="card" style="text-align:center;padding:24px 16px">
        <i data-lucide="shopping-bag" style="width:32px;height:32px;color:var(--mute);margin-bottom:8px"></i>
        <div class="b">Keranjangmu masih kosong</div>
        <small style="display:block;margin:4px 0 14px">Yuk pilih produk UMKM lokal di sekitar kamu.</small>
        <a href="{{ route('beranda') }}" class="btn y">Mulai Belanja</a>
    </div>
@else
    @foreach($items as $item)
        @php
            $prod = $item->product;
            $fotoSrc = ($prod && $prod->foto)
                ? (str_starts_with($prod->foto, 'data:') ? $prod->foto : asset($prod->foto))
                : '';
        @endphp
        <div class="card row" style="gap:10px">
            <span class="foto {{ $prod->warna_kartu ?? 'c2' }}" style="width:54px;height:54px;border-radius:12px;flex-shrink:0;overflow:hidden">
                @if($fotoSrc)
                    <img src="{{ $fotoSrc }}" alt="{{ $prod->nama_produk ?? 'Produk' }}" style="width:100%;height:100%;object-fit:cover" onerror="this.remove()">
                @endif
            </span>

            <div class="grow">
                <small>{{ $prod->umkm->nama_usaha ?? 'UMKM Lokal' }}</small>
                <div class="b">{{ $prod->nama_produk ?? 'Produk' }}</div>
                @if($item->catatan_varian)
                    <small style="color:var(--g);display:block">{{ $item->catatan_varian }}</small>
                @endif
                <div class="price-amber">Rp{{ number_format($item->harga_satuan * $item->qty, 0, ',', '.') }}</div>
            </div>

            <div style="display:flex;align-items:center;gap:6px">
                <form method="POST" action="{{ action([\App\Http\Controllers\LapakSekotaController::class, 'updateQty'], $item->id) }}">
                    @csrf
                    <input type="hidden" name="action" value="dec">
                    <button type="submit" class="chip" style="margin:0;padding:4px 10px;font-weight:800">-</button>
                </form>
                <b style="min-width:18px;text-align:center">{{ $item->qty }}</b>
                <form method="POST" action="{{ action([\App\Http\Controllers\LapakSekotaController::class, 'updateQty'], $item->id) }}">
                    @csrf
                    <input type="hidden" name="action" value="inc">
                    <button type="submit" class="chip" style="margin:0;padding:4px 10px;font-weight:800">+</button>
                </form>
            </div>
        </div>
    @endforeach

    {{-- Form Voucher --}}
    <div class="card">
        <form method="GET" action="{{ route('keranjang') }}" class="row" style="gap:8px">
            <input name="voucher" value="{{ $kodeVoucher }}" placeholder="Masukkan kode voucher (mis. HEMAT5)" style="margin:0">
            <button type="submit" class="btn s o" style="margin:0;white-space:nowrap">Pakai</button>
        </form>
        @if(!empty($voucherError))
            <small style="color:#C0392B;display:block;margin-top:6px">{{ $voucherError }}</small>
        @elseif($kodeVoucher && $potongan > 0)
            <div class="row" style="margin-top:8px">
                <small style="color:var(--g);font-weight:700">Voucher {{ $kodeVoucher }} aktif (-Rp{{ number_format($potongan, 0, ',', '.') }})</small>
                <a href="{{ route('keranjang', ['voucher' => '']) }}" style="font-size:11px;color:#C0392B;text-decoration:none">Hapus</a>
            </div>
        @endif
    </div>

    {{-- Ringkasan Total --}}
    <div class="card">
        <div class="row" style="margin-bottom:6px">
            <small>Subtotal produk</small>
            <b>Rp{{ number_format($subtotal, 0, ',', '.') }}</b>
        </div>
        @if($potongan > 0)
            <div class="row" style="margin-bottom:6px;color:var(--g)">
                <small>Potongan voucher ({{ $kodeVoucher }})</small>
                <b>-Rp{{ number_format($potongan, 0, ',', '.') }}</b>
            </div>
        @endif
        <div class="row" style="padding-top:8px;border-top:1px solid var(--line);margin-bottom:12px">
            <b>Total Belanja</b>
            <b style="font-size:16px;color:var(--g)">Rp{{ number_format($total, 0, ',', '.') }}</b>
        </div>
        <a href="{{ route('checkout', $kodeVoucher ? ['voucher' => $kodeVoucher] : []) }}" class="btn y">Lanjut ke Checkout</a>
    </div>
@endif
@endsection
