@extends('layouts.app')
@section('title', 'Lacak Pesanan ' . $order->nomor_pesanan . ' | Lapak Sekota')
@section('tabbar', 'pesanan')

@section('content')
@php
    $isPenjual = auth()->check() && auth()->user()->role === 'penjual';
    $steps = ['Baru', 'Disiapkan', 'Dijemput', 'Selesai'];
    $currentIdx = array_search($order->status_pesanan, $steps);
    $pillClass = match($order->status_pesanan) {
        'Baru' => 'pill-baru',
        'Disiapkan' => 'pill-siap',
        'Dijemput' => 'pill-jemput',
        default => 'pill-selesai',
    };
@endphp

<div class="row" style="margin-bottom:12px">
    <div>
        <h1 style="margin:0">Lacak Pesanan</h1>
        <small>{{ $order->nomor_pesanan }}</small>
    </div>
    <a href="{{ route('pesanan.list') }}" class="chip" style="margin:0">Daftar Pesanan</a>
</div>

{{-- Status & Progres Pelacakan --}}
<div class="card">
    <div class="row" style="margin-bottom:12px">
        <b>Status Terkini</b>
        <span class="{{ $pillClass }}">{{ $order->status_pesanan }}</span>
    </div>

    @if($order->status_pesanan === 'Dibatalkan')
        <div class="note" style="background:#FDECEA;color:#C0392B;margin:0">
            Pesanan ini telah dibatalkan.
        </div>
    @else
        <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:6px;text-align:center;margin-bottom:10px">
            @foreach($steps as $idx => $step)
                @php
                    $done = $currentIdx !== false && $idx <= $currentIdx;
                @endphp
                <div>
                    <div style="height:6px;border-radius:99px;background:{{ $done ? 'var(--g)' : '#E5E7EB' }};margin-bottom:6px"></div>
                    <small style="font-size:11px;font-weight:{{ $done ? '700' : '400' }};color:{{ $done ? 'var(--g)' : 'var(--mute)' }}">
                        {{ $step }}
                    </small>
                </div>
            @endforeach
        </div>
        <small style="display:block;color:var(--mute)">
            <i data-lucide="clock" style="width:12px;height:12px;vertical-align:-2px"></i>
            Jadwal: {{ $order->jadwal_jemput ?? 'Segera diproses lapak' }}
        </small>
    @endif
</div>

{{-- Info Pengiriman & Kurir --}}
<div class="card">
    <div class="b" style="margin-bottom:6px">Info Pengiriman</div>
    <div style="font-size:13px;margin-bottom:4px">
        <b>{{ $order->nama_penerima }}</b> · {{ $order->no_hp }}
    </div>
    <small style="display:block;margin-bottom:8px">{{ $order->alamat }}</small>

    <div class="row" style="padding-top:8px;border-top:1px solid var(--line)">
        <div>
            <small style="display:block">Metode: <b>{{ $order->metode_pengiriman }}</b></small>
            @if($order->metode_pengiriman !== 'Ambil di toko')
                <small>Kurir: <b>{{ $order->nama_kurir ?? 'Kurir Agus' }}</b></small>
            @endif
        </div>
        @if($order->metode_pengiriman !== 'Ambil di toko' && $order->hp_kurir)
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $order->hp_kurir) }}" target="_blank" class="chip green-on" style="margin:0">
                <i data-lucide="message-circle" style="width:12px;height:12px;vertical-align:-2px"></i> Hubungi Kurir
            </a>
        @endif
    </div>
</div>

{{-- Daftar Produk dengan Foto --}}
<div class="card">
    <div class="b" style="margin-bottom:10px">Produk Dipesan</div>

    @foreach($order->items as $item)
        @php
            $prod = $item->product;
            $fotoSrc = ($prod && $prod->foto)
                ? (str_starts_with($prod->foto, 'data:') ? $prod->foto : asset($prod->foto))
                : '';
        @endphp
        <div class="row" style="gap:10px;align-items:center;{{ !$loop->last ? 'padding-bottom:10px;margin-bottom:10px;border-bottom:1px solid var(--line)' : '' }}">
            <span class="foto {{ $prod->warna_kartu ?? 'c2' }}" style="width:54px;height:54px;border-radius:12px;flex-shrink:0;overflow:hidden">
                @if($fotoSrc)
                    <img src="{{ $fotoSrc }}" alt="{{ $prod->nama_produk ?? 'Produk' }}" style="width:100%;height:100%;object-fit:cover" onerror="this.remove()">
                @endif
            </span>

            <div class="grow">
                <small>{{ $prod->umkm->nama_usaha ?? 'UMKM Lokal' }}</small>
                <div class="b">{{ $prod->nama_produk ?? 'Produk' }}</div>
                @if($item->keterangan)
                    <small style="color:var(--g);display:block">{{ $item->keterangan }}</small>
                @endif
                <small>{{ $item->qty }} x Rp{{ number_format($item->harga_satuan, 0, ',', '.') }}</small>
            </div>

            <div class="price-amber">
                Rp{{ number_format($item->qty * $item->harga_satuan, 0, ',', '.') }}
            </div>
        </div>
    @endforeach
</div>

{{-- Rincian Pembayaran --}}
<div class="card">
    <div class="row" style="margin-bottom:6px">
        <small>Metode pembayaran</small>
        <b>{{ $order->metode_pembayaran }}</b>
    </div>
    <div class="row" style="margin-bottom:6px">
        <small>Subtotal produk</small>
        <b>Rp{{ number_format($order->subtotal, 0, ',', '.') }}</b>
    </div>
    @if(($order->potongan_voucher ?? 0) > 0)
        <div class="row" style="margin-bottom:6px;color:var(--g)">
            <small>Potongan voucher</small>
            <b>-Rp{{ number_format($order->potongan_voucher, 0, ',', '.') }}</b>
        </div>
    @endif
    <div class="row" style="margin-bottom:6px">
        <small>Ongkos kirim</small>
        <b>{{ $order->ongkir == 0 ? 'Gratis' : 'Rp' . number_format($order->ongkir, 0, ',', '.') }}</b>
    </div>
    <div class="row" style="padding-top:8px;border-top:1px solid var(--line);margin-bottom:6px">
        <b>Total Bayar</b>
        <b style="font-size:16px;color:var(--g)">Rp{{ number_format($order->total_bayar, 0, ',', '.') }}</b>
    </div>
    @if(!$isPenjual && ($order->poin_didapat ?? 0) > 0)
        <small style="color:var(--g)">Poin didapat dari pesanan ini: <b>+{{ $order->poin_didapat }} poin</b></small>
    @endif
</div>

{{-- Tombol Aksi Penjual / Pembeli --}}
@if($isPenjual)
    @if($order->status_pesanan === 'Baru')
        <form method="POST" action="{{ action([\App\Http\Controllers\LapakSekotaController::class, 'updateStatusPesanan'], $order->nomor_pesanan) }}">
            @csrf
            <input type="hidden" name="status_pesanan" value="Disiapkan">
            <button type="submit" class="btn btn-green">Terima & Siapkan Pesanan</button>
        </form>
    @elseif($order->status_pesanan === 'Disiapkan')
        <form method="POST" action="{{ action([\App\Http\Controllers\LapakSekotaController::class, 'updateStatusPesanan'], $order->nomor_pesanan) }}">
            @csrf
            <input type="hidden" name="status_pesanan" value="Dijemput">
            <button type="submit" class="btn btn-green">Serahkan ke Kurir</button>
        </form>
    @elseif($order->status_pesanan === 'Dijemput')
        <form method="POST" action="{{ action([\App\Http\Controllers\LapakSekotaController::class, 'updateStatusPesanan'], $order->nomor_pesanan) }}">
            @csrf
            <input type="hidden" name="status_pesanan" value="Selesai">
            <button type="submit" class="btn btn-green">Tandai Pesanan Selesai</button>
        </form>
    @endif
@else
    <a href="{{ route('beranda') }}" class="btn y" style="text-align:center">Belanja Lagi</a>
    @if($order->status_pesanan === 'Baru')
        <form method="POST" action="{{ action([\App\Http\Controllers\LapakSekotaController::class, 'batalkanPesanan'], $order->nomor_pesanan) }}">
            @csrf
            <button type="submit" class="btn o">Batalkan Pesanan</button>
        </form>
    @endif
@endif
@endsection
