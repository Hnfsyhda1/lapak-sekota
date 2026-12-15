@extends('layouts.app')
@section('title', auth()->user()->role === 'penjual' ? 'Ringkasan | Lapak Sekota' : 'Beranda | Lapak Sekota')
@section('tabbar', 'beranda')

@section('content')
@php
    $user = auth()->user();
    $isPenjual = $user->role === 'penjual';
@endphp

@if($isPenjual)
    {{-- ==================== RINGKASAN PENJUAL ==================== --}}
    <div class="row" style="margin-bottom:14px">
        <div>
            <small>Halo,</small>
            <h1>{{ $umkm->nama_usaha }}</h1>
        </div>
        <form method="POST" action="{{ route('toko.toggle') }}">
            @csrf
            <button type="submit" class="pill-open {{ $umkm->is_open ? '' : 'closed' }}">
                {{ $umkm->is_open ? 'Buka' : 'Tutup' }}
            </button>
        </form>
    </div>

    {{-- 2 Kartu Statistik --}}
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:12px">
        <div class="card" style="margin:0">
            <small>Pesanan hari ini</small>
            <div style="font-size:24px;font-weight:800;margin-top:4px">{{ $pesananHariIni }}</div>
        </div>
        <div class="card" style="margin:0">
            <small>Pemasukan</small>
            <div style="font-size:24px;font-weight:800;margin-top:4px">Rp{{ number_format($pemasukanHariIni / 1000, 0) }}rb</div>
        </div>
    </div>

    {{-- Banner Peringatan Stok Menipis --}}
    <a href="{{ route('produk.list', ['tab' => 'tayang']) }}" class="alert-warn">
        <b style="font-size:13px">{{ $lowStockCount }} produk stok menipis</b><br>
        <small style="color:#92400E">Perbarui lewat WhatsApp</small>
    </a>

    {{-- Pesanan Masuk Terbaru --}}
    <div class="row" style="margin-bottom:10px">
        <h2 style="margin:0">Pesanan masuk</h2>
        <a href="{{ route('pesanan.list') }}" style="font-size:11px;color:var(--mute);text-decoration:none">Lihat semua</a>
    </div>

    @foreach($recentOrders as $ord)
        @php
            $pillClass = match($ord->status_pesanan) {
                'Baru' => 'pill-baru',
                'Disiapkan' => 'pill-siap',
                'Dijemput' => 'pill-jemput',
                default => 'pill-selesai',
            };
            $firstItem = $ord->items->first();
        @endphp
        <a href="{{ route('pesanan-dibuat', $ord->nomor_pesanan) }}" class="order-card-link">
            <div class="card row">
                <div>
                    <b>{{ $ord->nomor_pesanan }} {{ $ord->nama_penerima }}</b><br>
                    <small>
                        @if($firstItem)
                            {{ $firstItem->qty }} {{ $firstItem->product->nama_produk }}, Rp{{ number_format($ord->total_bayar, 0, ',', '.') }}
                        @else
                            Rp{{ number_format($ord->total_bayar, 0, ',', '.') }}
                        @endif
                    </small>
                </div>
                <span class="{{ $pillClass }}">{{ $ord->status_pesanan }}</span>
            </div>
        </a>
    @endforeach

    {{-- Tombol KELUAR --}}
    <div style="text-align:center;margin-top:28px">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-pill">KELUAR</button>
        </form>
    </div>

@else
    {{-- ==================== BERANDA PEMBELI ==================== --}}
    @php
        $katIcons = ['Semua' => 'layout-grid', 'Makanan' => 'utensils', 'Minuman' => 'coffee', 'Fashion' => 'shirt'];
    @endphp
    <div class="row" style="margin-bottom:10px">
        <a href="{{ route('beranda') }}" style="text-decoration:none"><x-logo size="28" /></a>
        <div style="display:flex;align-items:center;gap:6px">
            <a class="chip" style="margin:0" href="{{ route('keranjang') }}">
                <i data-lucide="shopping-bag" class="icon-inline"></i>{{ $cartCount }}
            </a>
            <form method="POST" action="{{ route('logout') }}" style="display:inline">
                @csrf
                <button type="submit" class="chip" style="margin:0" title="Keluar">
                    <i data-lucide="log-out" style="width:13px;height:13px;vertical-align:-2px"></i>
                </button>
            </form>
        </div>
    </div>

    <form method="GET" action="{{ route('beranda') }}">
        <input name="q" value="{{ $q }}" placeholder="Cari nasi liwet, kopi, keripik...">
        @if($kategori !== 'Semua')
            <input type="hidden" name="kategori" value="{{ $kategori }}">
        @endif
    </form>

    <div class="hero">
        Belanja dari tetangga, tumbuh bareng sekota.<br>
        <a class="btn s y" href="{{ route('sekitar-saya') }}">
            <i data-lucide="navigation" class="icon-inline"></i> Cari produk sekitar
        </a>
    </div>

    @foreach($katIcons as $kat => $ico)
        <a class="chip {{ $kategori === $kat ? 'on' : '' }}"
           href="{{ route('beranda', ['kategori' => $kat, 'q' => $q]) }}">
           <i data-lucide="{{ $ico }}" style="width:12px;height:12px;vertical-align:-2px;margin-right:3px"></i>{{ $kat }}
        </a>
    @endforeach
    <a class="chip" href="{{ route('cerita-umkm') }}">Cerita UMKM</a>
    <a class="chip" href="{{ route('request-warga') }}">Request</a>

    <div class="grid">
        @foreach($products as $product)
            @php
                $fotoSrc = $product->foto
                    ? (str_starts_with($product->foto, 'data:') ? $product->foto : asset($product->foto))
                    : '';
            @endphp
            <div class="card">
                <span class="foto l {{ $product->warna_kartu }}">
                    @if($fotoSrc)
                        <img src="{{ $fotoSrc }}" alt="{{ $product->nama_produk }}" onerror="this.remove()">
                    @endif
                </span>
                <small><i data-lucide="store" style="width:11px;height:11px;vertical-align:-1px"></i> {{ $product->umkm->nama_usaha }}</small>
                <div class="b">{{ $product->nama_produk }}</div>
                <div class="b">Rp{{ number_format($product->harga, 0, ',', '.') }}</div>
                <form method="POST" action="{{ route('keranjang.tambah') }}">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <button type="submit" class="btn y">
                        <i data-lucide="plus" class="icon-inline"></i> Tambah
                    </button>
                </form>
            </div>
        @endforeach
    </div>
@endif
@endsection
