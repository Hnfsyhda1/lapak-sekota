@extends('layouts.app')
@section('title', 'Checkout | Lapak Sekota')

@section('content')
<div class="row" style="margin-bottom:12px">
    <h1 style="margin:0">Checkout & Pembayaran</h1>
    <a href="{{ route('keranjang', $kodeVoucher ? ['voucher' => $kodeVoucher] : []) }}" class="chip" style="margin:0">Kembali</a>
</div>

<form method="POST" action="{{ action([\App\Http\Controllers\LapakSekotaController::class, 'prosesCheckout']) }}">
    @csrf
    @if($kodeVoucher)
        <input type="hidden" name="voucher" value="{{ $kodeVoucher }}">
    @endif

    {{-- Alamat Penerima --}}
    <div class="card">
        <div class="b" style="margin-bottom:8px">Alamat Pengiriman</div>
        <label><small>Nama penerima</small></label>
        <input name="nama_penerima" value="{{ auth()->user()->name }}" required>

        <label><small>Nomor WhatsApp</small></label>
        <input name="no_hp" value="0812-8890-4412" required>

        <label><small>Alamat lengkap</small></label>
        <input name="alamat" value="Jl. Surya Kencana No. 12, Pamulang" required>
    </div>

    {{-- Ringkasan Produk --}}
    <div class="card">
        <div class="row" style="margin-bottom:8px">
            <b>Pesanan ({{ $jumlahToko }} lapak)</b>
            <small>{{ $items->sum('qty') }} item</small>
        </div>
        @foreach($items as $item)
            <div class="row" style="margin-bottom:6px;font-size:13px">
                <span>{{ $item->qty }}x {{ $item->product->nama_produk ?? 'Produk' }}</span>
                <b>Rp{{ number_format($item->qty * $item->harga_satuan, 0, ',', '.') }}</b>
            </div>
        @endforeach
    </div>

    {{-- Pilihan Pengiriman --}}
    <div class="card">
        <div class="b" style="margin-bottom:8px">Metode Pengiriman</div>
        <label class="opt on" id="optKurir" onclick="pilihKirim('Kurir lokal', 5000)" style="cursor:pointer">
            <input type="radio" name="metode_pengiriman" value="Kurir lokal" checked style="display:none">
            <div class="grow">
                <b>Kurir lokal sekota</b><br>
                <small>Diantar langsung dari lapak UMKM</small>
            </div>
            <b>Rp5.000</b>
        </label>
        <label class="opt" id="optAmbil" onclick="pilihKirim('Ambil di toko', 0)" style="cursor:pointer;margin-bottom:0">
            <input type="radio" name="metode_pengiriman" value="Ambil di toko" style="display:none">
            <div class="grow">
                <b>Ambil sendiri di lapak</b><br>
                <small>Bebas ongkos kirim</small>
            </div>
            <b>Gratis</b>
        </label>
    </div>

    {{-- Pilihan Pembayaran --}}
    <div class="card">
        <div class="b" style="margin-bottom:8px">Pilihan Pembayaran</div>
        <label class="opt on" id="optQris" onclick="pilihBayar('optQris')" style="cursor:pointer">
            <input type="radio" name="metode_pembayaran" value="QRIS" checked style="display:none">
            <div class="grow">
                <b>QRIS Instan</b><br>
                <small>DANA, GoPay, OVO, ShopeePay, Mobile Banking</small>
            </div>
        </label>
        <label class="opt" id="optTunai" onclick="pilihBayar('optTunai')" style="cursor:pointer">
            <input type="radio" name="metode_pembayaran" value="Tunai (COD)" style="display:none">
            <div class="grow">
                <b>Tunai saat terima (COD)</b><br>
                <small>Bayar langsung ke kurir atau penjual</small>
            </div>
        </label>
        <label class="opt" id="optTransfer" onclick="pilihBayar('optTransfer')" style="cursor:pointer;margin-bottom:0">
            <input type="radio" name="metode_pembayaran" value="Transfer Bank" style="display:none">
            <div class="grow">
                <b>Transfer Bank Daerah</b><br>
                <small>Verifikasi otomatis</small>
            </div>
        </label>
    </div>

    {{-- Rincian Pembayaran & Voucher --}}
    <div class="card">
        <div class="b" style="margin-bottom:8px">Rincian Pembayaran</div>
        <div class="row" style="margin-bottom:6px">
            <small>Subtotal produk</small>
            <b>Rp{{ number_format($subtotal, 0, ',', '.') }}</b>
        </div>

        @if($kodeVoucher && $potongan > 0)
            <div class="row" style="margin-bottom:6px;color:var(--g)">
                <small>Potongan voucher ({{ $kodeVoucher }})</small>
                <b>-Rp{{ number_format($potongan, 0, ',', '.') }}</b>
            </div>
        @endif

        <div class="row" style="margin-bottom:6px">
            <small>Ongkos kirim</small>
            <b id="teksOngkir">Rp{{ number_format($ongkir, 0, ',', '.') }}</b>
        </div>

        <div class="row" style="padding-top:8px;border-top:1px solid var(--line);margin-bottom:6px">
            <b>Total Bayar</b>
            <b id="teksTotalBayar" style="font-size:17px;color:var(--g)">Rp{{ number_format($total, 0, ',', '.') }}</b>
        </div>
        <small style="color:var(--g);display:block;margin-bottom:12px">
            Kamu akan mendapatkan +{{ $estimasiPoin }} poin belanja dari transaksi ini.
        </small>

        <button type="submit" class="btn y">Buat Pesanan & Bayar</button>
    </div>
</form>

@push('scripts')
<script>
    const subtotalBersih = {{ max(0, $subtotal - $potongan) }};

    function formatRupiah(angka) {
        return 'Rp' + angka.toLocaleString('id-ID');
    }

    function pilihKirim(metode, ongkir) {
        document.getElementById('optKurir').classList.toggle('on', metode === 'Kurir lokal');
        document.getElementById('optAmbil').classList.toggle('on', metode === 'Ambil di toko');
        document.querySelector(`input[name="metode_pengiriman"][value="${metode}"]`).checked = true;
        document.getElementById('teksOngkir').textContent = ongkir === 0 ? 'Gratis (Rp0)' : formatRupiah(ongkir);
        document.getElementById('teksTotalBayar').textContent = formatRupiah(subtotalBersih + ongkir);
    }

    function pilihBayar(idAktif) {
        ['optQris', 'optTunai', 'optTransfer'].forEach(id => {
            document.getElementById(id).classList.toggle('on', id === idAktif);
        });
        document.querySelector(`#${idAktif} input`).checked = true;
    }
</script>
@endpush
@endsection
