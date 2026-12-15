@extends('layouts.app')
@section('title', 'Poin Belanja | Lapak Sekota')
@section('tabbar', 'poin')

@section('content')
<h1><i data-lucide="award" class="icon-inline g" style="width:20px;height:20px"></i> Poin Belanja Lokal</h1>
<p class="sub">Belanja dari tetangga, dapat poin</p>

<div class="card row">
    <div class="big">{{ $totalPoin }}</div>
    <small class="grow">poin kamu<br>1 poin tiap Rp1.000 belanja.<br>2x lipat jika toko dalam radius 1 km.</small>
</div>

<h2><i data-lucide="ticket" class="icon-inline g"></i>Tukar voucher</h2>
@foreach($vouchers as $v)
    @php $persen = min(100, (int) round(($totalPoin / max(1, $v->poin_dibutuhkan)) * 100)); @endphp
    <div class="card">
        <div class="row">
            <b>{{ $v->nama_voucher }}</b>
            <form method="POST" action="{{ route('poin-belanja.tukar', $v->id) }}">
                @csrf
                <button type="submit" class="btn s {{ $totalPoin >= $v->poin_dibutuhkan ? 'y' : 'o' }}">
                    <i data-lucide="gift" class="icon-inline"></i> Tukar
                </button>
            </form>
        </div>
        <div class="bar"><i style="width:{{ $persen }}%"></i></div>
        <small>{{ $v->poin_dibutuhkan }} poin ({{ $v->kode_voucher }})</small>
    </div>
@endforeach

<div class="card">
    <h2><i data-lucide="history" class="icon-inline g"></i>Riwayat poin</h2>
    @foreach($histories as $h)
        <div class="row">
            <small>{{ $h->keterangan }}</small>
            @if($h->perubahan >= 0)
                <b class="g">+{{ $h->perubahan }}</b>
            @else
                <b style="color:#C0392B">{{ $h->perubahan }}</b>
            @endif
        </div>
    @endforeach
</div>
@endsection