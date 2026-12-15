@extends('layouts.app')
@section('title', 'Checkout | Lapak Sekota')

@section('content')
<h1><a class="back" href="{{ route('keranjang') }}">‹</a>Checkout</h1>
<p class="sub">{{ $items->count() }} produk dari {{ $jumlahToko }} toko</p>

<form method="POST" action="{{ route('checkout.proses') }}" id="checkoutForm">
    @csrf
    <input type="hidden" name="metode_pengiriman" id="inputPengiriman" value="Kurir lokal">
    <input type="hidden" name="metode_pembayaran" id="inputPembayaran" value="QRIS">
    <input type="hidden" name="latitude" id="inputLat">
    <input type="hidden" name="longitude" id="inputLng">

    {{-- Tentukan Lokasi Pengiriman --}}
    <div class="card">
        <div class="row" style="margin-bottom:8px">
            <h2 style="margin:0"><i data-lucide="map-pin" class="icon-inline g"></i>Lokasi Pengiriman</h2>
            <button type="button" class="btn s y" style="margin:0" onclick="deteksiLokasiCheckout()" id="btnGpsCheckout">
                <i data-lucide="locate-fixed" class="icon-inline"></i> Titik GPS
            </button>
        </div>

        <input name="nama_penerima" value="{{ auth()->user()->name }}" placeholder="Nama penerima" required>
        <input name="no_hp" value="0812-8890-4412" placeholder="Nomor HP / WhatsApp" required>
        <input name="alamat" id="inputAlamat" value="Jl. Surya Kencana No. 12, Pamulang, Tangerang Selatan" placeholder="Alamat lengkap / patokan rumah" required>
        <small id="gpsCheckoutInfo" class="g"></small>
    </div>

    {{-- Pilihan Pengiriman --}}
    <div class="card">
        <h2><i data-lucide="truck" class="icon-inline g"></i>Metode Pengiriman</h2>
        <div class="opt on" data-ship="Kurir lokal" data-ongkir="5000" onclick="pilihOngkir(this)">
            <div class="grow"><b>Kurir lokal Sekota</b><br><small>Tiba hari ini, estimasi 1 - 3 jam</small></div>
            <b>Rp5.000</b>
        </div>
        <div class="opt" data-ship="Ambil di toko" data-ongkir="0" onclick="pilihOngkir(this)">
            <div class="grow"><b>Ambil sendiri di toko</b><br><small>Gratis ongkir, langsung ambil ke lapak</small></div>
            <b>Rp0</b>
        </div>
    </div>

    {{-- Pilihan Payment --}}
    <div class="card">
        <h2><i data-lucide="wallet" class="icon-inline g"></i>Metode Pembayaran</h2>
        <div class="opt on" data-pay="QRIS" onclick="pilihBayar(this)">
            <div><b><i data-lucide="qr-code" class="icon-inline g"></i>QRIS</b><br><small>GoPay, OVO, DANA, ShopeePay, m-Banking</small></div>
        </div>
        <div class="opt" data-pay="Transfer bank" onclick="pilihBayar(this)">
            <div><b><i data-lucide="landmark" class="icon-inline g"></i>Transfer Bank (Virtual Account)</b><br><small>BRI, BCA, Mandiri, BNI</small></div>
        </div>
        <div class="opt" data-pay="Bayar di tempat (COD)" onclick="pilihBayar(this)">
            <div><b><i data-lucide="banknote" class="icon-inline g"></i>Bayar di Tempat (COD)</b><br><small>Bayar tunai ke kurir lokal saat paket tiba</small></div>
        </div>
    </div>

    {{-- Ringkasan Pesanan --}}
    <div class="card">
        <h2>Ringkasan Pesanan</h2>
        @foreach($items as $item)
            <div class="row">
                <span class="foto {{ $item->product->warna_kartu }}">
                    @if($item->product->foto)
                        <img src="{{ asset($item->product->foto) }}" alt="" onerror="this.remove()">
                    @endif
                </span>
                <div class="grow">
                    <b>{{ $item->product->nama_produk }}</b><br>
                    <small>{{ $item->qty }} x Rp{{ number_format($item->harga_satuan, 0, ',', '.') }}</small>
                </div>
                <b>Rp{{ number_format($item->qty * $item->harga_satuan, 0, ',', '.') }}</b>
            </div>
        @endforeach

        <div class="row" style="margin-top:12px;padding-top:10px;border-top:1px solid var(--line)"><small>Subtotal</small><b>Rp{{ number_format($subtotal, 0, ',', '.') }}</b></div>
        <div class="row"><small>Ongkir</small><b id="labelOngkir">Rp5.000</b></div>
        <div class="row"><b style="font-size:15px">Total Bayar</b><b style="font-size:15px" id="labelTotal">Rp{{ number_format($total, 0, ',', '.') }}</b></div>
    </div>

    <div class="note"><i data-lucide="sparkles" class="icon-inline"></i> Kamu akan mendapat +{{ $estimasiPoin }} poin setelah pesanan selesai.</div>

    <div class="sticky">
        <button type="submit" class="btn" id="btnBayar">Buat Pesanan · Rp{{ number_format($total, 0, ',', '.') }}</button>
    </div>
</form>

@push('scripts')
<script>
    const subtotal = {{ $subtotal }};
    function formatRp(n) {
        return 'Rp' + n.toLocaleString('id-ID');
    }
    function pilihOngkir(el) {
        el.parentElement.querySelectorAll('.opt').forEach(o => o.classList.remove('on'));
        el.classList.add('on');
        const ongkir = parseInt(el.dataset.ongkir, 10);
        document.getElementById('inputPengiriman').value = el.dataset.ship;
        document.getElementById('labelOngkir').textContent = formatRp(ongkir);
        document.getElementById('labelTotal').textContent = formatRp(subtotal + ongkir);
        document.getElementById('btnBayar').textContent = 'Buat Pesanan · ' + formatRp(subtotal + ongkir);
    }
    function pilihBayar(el) {
        el.parentElement.querySelectorAll('.opt').forEach(o => o.classList.remove('on'));
        el.classList.add('on');
        document.getElementById('inputPembayaran').value = el.dataset.pay;
    }
    function deteksiLokasiCheckout() {
        const info = document.getElementById('gpsCheckoutInfo');
        if (!navigator.geolocation) {
            info.textContent = 'Browser tidak mendukung GPS.';
            return;
        }
        info.textContent = 'Mengambil koordinat GPS lokasi pengiriman...';
        navigator.geolocation.getCurrentPosition(
            (pos) => {
                const lat = pos.coords.latitude.toFixed(6);
                const lng = pos.coords.longitude.toFixed(6);
                document.getElementById('inputLat').value = lat;
                document.getElementById('inputLng').value = lng;
                document.getElementById('inputAlamat').value = `Titik GPS (${lat}, ${lng}) — Jl. Surya Kencana No. 12`;
                info.textContent = `✓ Koordinat GPS berhasil dikunci (${lat}, ${lng})`;
            },
            () => {
                info.textContent = 'Izin GPS ditolak, silakan isi alamat secara manual.';
            },
            { enableHighAccuracy: true, timeout: 10000 }
        );
    }
</script>
@endpush
@endsection