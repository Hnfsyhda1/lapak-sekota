@extends('layouts.app')
@section('title', 'Rapor Usaha | Lapak Sekota')
@section('tabbar', 'rapor')

@section('content')
<div class="row" style="margin-bottom:12px">
    <div>
        <h1 style="margin:0">Rapor Usaha</h1>
        <small>{{ $umkm->nama_usaha }}</small>
    </div>
    <span class="{{ $hasActivity ? 'pill-selesai' : 'pill-baru' }}">
        {{ $hasActivity ? 'Aktif' : 'Baru' }}
    </span>
</div>

@if(!$hasActivity)
    <div class="alert-warn" style="margin-bottom:12px">
        <b style="font-size:13px">Belum ada data transaksi</b><br>
        <small style="color:#92400E">Rapor omzet, grafik mingguan, dan skor kelayakan akan terisi otomatis setelah lapak menerima pesanan pertama.</small>
    </div>
@endif

{{-- Ringkasan Metrik Utama (2x2) --}}
<div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:12px">
    <div class="card" style="margin:0">
        <small>Omzet bulan ini</small>
        <div style="font-size:18px;font-weight:800;margin-top:4px;color:var(--g)">
            Rp{{ number_format($omzetBulanIni, 0, ',', '.') }}
        </div>
        <small style="color:var(--mute)">{{ $pertumbuhan }} dari bulan lalu</small>
    </div>
    <div class="card" style="margin:0">
        <small>Total transaksi</small>
        <div style="font-size:18px;font-weight:800;margin-top:4px">
            {{ $totalTransaksi }} pesanan
        </div>
        <small style="color:var(--mute)">Pelanggan ulang {{ $pelangganUlang }}</small>
    </div>
</div>

{{-- Grafik Omzet 4 Minggu Terakhir --}}
<div class="card">
    <div class="row" style="margin-bottom:12px">
        <b>Grafik Omzet Mingguan</b>
        <small>4 minggu terakhir</small>
    </div>

    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:10px;align-items:end;height:120px;padding-top:10px;border-bottom:1px solid var(--line)">
        @foreach($grafik as $idx => $nilai)
            @php
                $tinggi = max(4, min(100, (int) $nilai));
                $isAktif = $nilai > 0;
            @endphp
            <div style="display:flex;flex-direction:column;align-items:center;height:100%;justify-content:flex-end">
                <small style="font-size:10px;margin-bottom:4px;color:var(--mute)">{{ $nilai }}%</small>
                <div style="width:100%;max-width:36px;height:{{ $tinggi }}%;background:{{ $isAktif ? 'var(--g)' : '#E5E7EB' }};border-radius:8px 8px 0 0;transition:height .3s"></div>
            </div>
        @endforeach
    </div>
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:10px;text-align:center;margin-top:6px">
        <small>Mgg 1</small>
        <small>Mgg 2</small>
        <small>Mgg 3</small>
        <small>Mgg 4</small>
    </div>
</div>

{{-- Skor Kelayakan Kredit Mikro --}}
<div class="card">
    <div class="row" style="margin-bottom:6px">
        <b>Skor Kelayakan Kredit Mikro</b>
        <b style="color:var(--g)">{{ $skorKelayakan }} / 100</b>
    </div>
    <div style="width:100%;height:10px;background:#E5E7EB;border-radius:99px;overflow:hidden;margin-bottom:8px">
        <div style="width:{{ $skorKelayakan }}%;height:100%;background:var(--g);border-radius:99px"></div>
    </div>
    <small>
        @if($skorKelayakan >= 75)
            Catatan transaksi konsisten — siap diajukan untuk pembiayaan mikro UMKM.
        @elseif($skorKelayakan > 0)
            Terus tingkatkan transaksi harian untuk menaikkan skor kelayakan usaha.
        @else
            Belum ada riwayat penjualan untuk dinilai. Mulai terima pesanan untuk membangun skor usaha.
        @endif
    </small>
</div>

{{-- Akses Bank Daerah --}}
<div class="card">
    <div class="row">
        <div class="grow" style="padding-right:10px">
            <b>Izinkan akses Bank Daerah</b><br>
            <small>Bagikan ringkasan arus kas terverifikasi untuk pengajuan KUR mikro tanpa agunan.</small>
        </div>
        <form method="POST" action="{{ action([\App\Http\Controllers\LapakSekotaController::class, 'toggleBankAccess']) }}">
            @csrf
            <label class="switch">
                <input type="checkbox" {{ $umkm->izinkan_bank ? 'checked' : '' }} onchange="this.form.submit()">
                <span class="slider"></span>
            </label>
        </form>
    </div>

    <div style="margin-top:12px">
        <form method="POST" action="{{ action([\App\Http\Controllers\LapakSekotaController::class, 'kirimRapor']) }}">
            @csrf
            <button type="submit" class="btn btn-green"
                {{ (!$hasActivity || !$umkm->izinkan_bank || $umkm->status_bank === 'ditinjau') ? 'disabled' : '' }}
                style="{{ (!$hasActivity || !$umkm->izinkan_bank || $umkm->status_bank === 'ditinjau') ? 'opacity:.55;cursor:not-allowed' : '' }}">
                @if($umkm->status_bank === 'ditinjau')
                    Rapor Sedang Ditinjau Bank Daerah
                @elseif(!$hasActivity)
                    Belum Ada Transaksi untuk Dibagikan
                @else
                    Bagikan Rapor ke Bank Daerah
                @endif
            </button>
        </form>
    </div>
</div>
@endsection
