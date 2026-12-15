@extends('layouts.app')
@section('title', auth()->user()->role === 'penjual' ? 'Kelola Pesanan | Lapak Sekota' : 'Pesanan Saya | Lapak Sekota')
@section('tabbar', 'pesanan')

@section('content')
@php
    $isPenjual = auth()->user()->role === 'penjual';
    $tabs = ['Semua', 'Baru', 'Disiapkan', 'Dijemput', 'Selesai'];
@endphp

<div class="row" style="margin-bottom:12px">
    <h1 style="margin:0">{{ $isPenjual ? 'Kelola Pesanan' : 'Pesanan Saya' }}</h1>
    <small>{{ $orders->count() }} pesanan</small>
</div>

{{-- Filter Status --}}
<div style="margin-bottom:12px;overflow-x:auto;white-space:nowrap">
    @foreach($tabs as $st)
        @php
            $cnt = $st === 'Semua' ? null : ($counts[$st] ?? 0);
            $activeClass = $statusFilter === $st ? ($isPenjual ? 'green-on' : 'on') : '';
        @endphp
        <a href="{{ route('pesanan.list', ['status' => $st]) }}" class="chip {{ $activeClass }}">
            {{ $st }}@if($cnt !== null && $cnt > 0) ({{ $cnt }})@endif
        </a>
    @endforeach
</div>

@if($orders->isEmpty())
    <div class="card" style="text-align:center;padding:24px 16px">
        <i data-lucide="clipboard-list" style="width:32px;height:32px;color:var(--mute);margin-bottom:8px"></i>
        <div class="b">Belum ada pesanan{{ $statusFilter !== 'Semua' ? ' dengan status ' . $statusFilter : '' }}</div>
        <small style="display:block;margin-top:4px">
            {{ $isPenjual ? 'Pesanan baru dari pembeli akan otomatis muncul di sini.' : 'Pesanan yang kamu checkout akan tampil di halaman ini.' }}
        </small>
    </div>
@else
    @foreach($orders as $ord)
        @php
            $pillClass = match($ord->status_pesanan) {
                'Baru' => 'pill-baru',
                'Disiapkan' => 'pill-siap',
                'Dijemput' => 'pill-jemput',
                default => 'pill-selesai',
            };
            $firstItem = $ord->items->first();
            $prod = $firstItem?->product;
            $fotoSrc = ($prod && $prod->foto)
                ? (str_starts_with($prod->foto, 'data:') ? $prod->foto : asset($prod->foto))
                : '';
        @endphp

        <div class="card">
            <div class="row" style="margin-bottom:10px">
                <div>
                    <b>{{ $ord->nomor_pesanan }}</b> · <small>{{ $ord->nama_penerima }}</small>
                </div>
                <span class="{{ $pillClass }}">{{ $ord->status_pesanan }}</span>
            </div>

            <div class="row" style="gap:10px;align-items:flex-start;margin-bottom:10px">
                <span class="foto {{ $prod->warna_kartu ?? 'c2' }}" style="width:54px;height:54px;border-radius:12px;flex-shrink:0;overflow:hidden">
                    @if($fotoSrc)
                        <img src="{{ $fotoSrc }}" alt="{{ $prod->nama_produk ?? 'Produk' }}" style="width:100%;height:100%;object-fit:cover" onerror="this.remove()">
                    @endif
                </span>

                <div class="grow">
                    @foreach($ord->items as $it)
                        <div style="font-size:13px">
                            <b>{{ $it->qty }}x</b> {{ $it->product->nama_produk ?? 'Produk' }}
                        </div>
                    @endforeach
                    <small style="display:block;margin-top:3px">
                        {{ $ord->metode_pengiriman }} · {{ $ord->metode_pembayaran }}
                    </small>
                    <div class="price-amber" style="margin-top:2px">
                        Total Rp{{ number_format($ord->total_bayar, 0, ',', '.') }}
                    </div>
                </div>
            </div>

            {{-- Tombol Aksi --}}
            @if($isPenjual)
                <div style="display:flex;gap:8px;flex-wrap:wrap">
                    <a href="{{ route('pesanan-dibuat', $ord->nomor_pesanan) }}" class="btn s o" style="margin:0;flex:1;text-align:center">Detail</a>

                    @if($ord->status_pesanan === 'Baru')
                        <form method="POST" action="{{ action([\App\Http\Controllers\LapakSekotaController::class, 'updateStatusPesanan'], $ord->nomor_pesanan) }}" style="flex:2">
                            @csrf
                            <input type="hidden" name="status_pesanan" value="Disiapkan">
                            <button type="submit" class="btn s btn-green" style="margin:0;width:100%">Terima & Siapkan</button>
                        </form>
                    @elseif($ord->status_pesanan === 'Disiapkan')
                        <form method="POST" action="{{ action([\App\Http\Controllers\LapakSekotaController::class, 'updateStatusPesanan'], $ord->nomor_pesanan) }}" style="flex:2">
                            @csrf
                            <input type="hidden" name="status_pesanan" value="Dijemput">
                            <button type="submit" class="btn s btn-green" style="margin:0;width:100%">Serahkan ke Kurir</button>
                        </form>
                    @elseif($ord->status_pesanan === 'Dijemput')
                        <form method="POST" action="{{ action([\App\Http\Controllers\LapakSekotaController::class, 'updateStatusPesanan'], $ord->nomor_pesanan) }}" style="flex:2">
                            @csrf
                            <input type="hidden" name="status_pesanan" value="Selesai">
                            <button type="submit" class="btn s btn-green" style="margin:0;width:100%">Tandai Selesai</button>
                        </form>
                    @endif
                </div>
            @else
                <div style="display:flex;gap:8px">
                    <a href="{{ route('pesanan-dibuat', $ord->nomor_pesanan) }}" class="btn s y" style="margin:0;flex:1;text-align:center">Lacak Pesanan</a>
                    @if($ord->status_pesanan === 'Baru')
                        <form method="POST" action="{{ action([\App\Http\Controllers\LapakSekotaController::class, 'batalkanPesanan'], $ord->nomor_pesanan) }}">
                            @csrf
                            <button type="submit" class="btn s o" style="margin:0">Batalkan</button>
                        </form>
                    @endif
                </div>
            @endif
        </div>
    @endforeach
@endif
@endsection
