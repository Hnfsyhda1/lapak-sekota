<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title', 'Lapak Sekota')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @stack('head')
</head>
<body>
<main class="app">
    @if(session('msg'))
        <div class="note"><i data-lucide="check-circle-2" class="icon-inline"></i> {{ session('msg') }}</div>
    @endif

    @if($errors->any())
        <div class="note" style="background:#FDECEA;color:#C0392B"><i data-lucide="alert-circle" class="icon-inline"></i> {{ $errors->first() }}</div>
    @endif

    @yield('content')
</main>

@hasSection('tabbar')
    @php
        $on = trim($__env->yieldContent('tabbar'));
        $isPenjual = auth()->check() && auth()->user()->role === 'penjual';
        $navCartCount = (auth()->check() && !$isPenjual)
            ? \App\Models\Cart::where('user_id', auth()->id())->sum('qty')
            : 0;
        $navOrderCount = 0;
        if ($isPenjual && auth()->user()->umkm_id) {
            $umkmId = auth()->user()->umkm_id;
            $navOrderCount = \App\Models\Order::where('status_pesanan', 'Baru')
                ->whereHas('items.product', fn($q) => $q->where('umkm_id', $umkmId))
                ->count();
        }
    @endphp
    <nav class="tabbar" id="tabbar">
        @if($isPenjual)
            <a href="{{ route('beranda') }}" class="{{ $on === 'beranda' ? 'on' : '' }}">
                <i data-lucide="layout-grid"></i>
                <span>Ringkasan</span>
            </a>
            <a href="{{ route('pesanan.list') }}" class="{{ $on === 'pesanan' ? 'on' : '' }}">
                @if($navOrderCount > 0)<span class="tab-badge">{{ $navOrderCount }}</span>@endif
                <i data-lucide="clipboard-list"></i>
                <span>Pesanan</span>
            </a>
            <a href="{{ route('produk.list') }}" class="{{ $on === 'produk' ? 'on' : '' }}">
                <i data-lucide="package"></i>
                <span>Produk</span>
            </a>
            <a href="{{ route('rapor-usaha') }}" class="{{ $on === 'rapor' ? 'on' : '' }}">
                <i data-lucide="bar-chart-3"></i>
                <span>Rapor</span>
            </a>
        @else
            <a href="{{ route('beranda') }}" class="{{ $on === 'beranda' ? 'on' : '' }}">
                <i data-lucide="home"></i>
                <span>Beranda</span>
            </a>
            <a href="{{ route('keranjang') }}" class="{{ $on === 'keranjang' ? 'on' : '' }}">
                @if($navCartCount > 0)<span class="tab-badge">{{ $navCartCount }}</span>@endif
                <i data-lucide="shopping-cart"></i>
                <span>Keranjang</span>
            </a>
            <a href="{{ route('pesanan.list') }}" class="{{ $on === 'pesanan' ? 'on' : '' }}">
                <i data-lucide="truck"></i>
                <span>Pesanan</span>
            </a>
            <a href="{{ route('akun') }}" class="{{ $on === 'akun' ? 'on' : '' }}">
                <i data-lucide="user"></i>
                <span>Akun</span>
            </a>
        @endif
    </nav>
@endif

<script src="https://unpkg.com/lucide@latest"></script>
<script>
    lucide.createIcons();
</script>
@stack('scripts')
</body>
</html>
