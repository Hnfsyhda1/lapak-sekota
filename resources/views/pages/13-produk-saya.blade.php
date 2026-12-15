@extends('layouts.app')
@section('title', 'Produk Saya | Lapak Sekota')
@section('tabbar', 'produk')

@section('content')
<h1 style="margin-bottom:12px">Produk Saya</h1>

{{-- Kotak Info WhatsApp --}}
<div class="alert-wa">
    <b style="font-size:13px">Tambah produk lewat WhatsApp</b><br>
    <small style="color:#065F46">Kirim foto, harga, dan stok. Bot membuat draf, pendamping memeriksa.</small>
</div>

{{-- Tombol Hijau Tambah Produk Baru --}}
<button type="button" class="btn btn-green" style="margin-bottom:14px" onclick="document.getElementById('modalTambah').classList.add('open')">
    Tambah Produk Baru
</button>

{{-- Filter Tabs: Tayang | Draf | Habis --}}
<div style="margin-bottom:12px">
    <a href="{{ route('produk.list', ['tab' => 'tayang']) }}" class="chip {{ $tab === 'tayang' ? 'green-on' : '' }}">Tayang {{ $countTayang }}</a>
    <a href="{{ route('produk.list', ['tab' => 'draf']) }}" class="chip {{ $tab === 'draf' ? 'green-on' : '' }}">Draf {{ $countDraf }}</a>
    <a href="{{ route('produk.list', ['tab' => 'habis']) }}" class="chip {{ $tab === 'habis' ? 'green-on' : '' }}">Habis {{ $countHabis }}</a>
</div>

{{-- Daftar Produk dengan Foto, Harga, Stok, Edit & Sakelar Toggle --}}
@foreach($products as $product)
    @php
        $fotoSrc = $product->foto
            ? (str_starts_with($product->foto, 'data:') ? $product->foto : asset($product->foto))
            : '';
    @endphp
    <div class="card row">
        <span class="foto {{ $product->warna_kartu }}" style="width:52px;height:52px;border-radius:12px">
            @if($fotoSrc)
                <img src="{{ $fotoSrc }}" alt="{{ $product->nama_produk }}" onerror="this.remove()">
            @endif
        </span>
        <div class="grow">
            <b>{{ $product->nama_produk }}</b><br>
            <div class="price-amber">Rp{{ number_format($product->harga, 0, ',', '.') }}</div>
            <small>Stok {{ $product->stok }}</small>
            <button type="button"
                data-id="{{ $product->id }}"
                data-nama="{{ $product->nama_produk }}"
                data-kategori="{{ $product->kategori }}"
                data-harga="{{ $product->harga }}"
                data-stok="{{ $product->stok }}"
                data-foto="{{ $fotoSrc }}"
                onclick="bukaModalEdit(this)"
                style="border:0;background:none;color:var(--g);font-size:11px;font-weight:700;cursor:pointer;margin-left:6px">
                · Edit
            </button>
        </div>

        <form method="POST" action="{{ route('produk.toggle', $product->id) }}">
            @csrf
            <label class="switch">
                <input type="checkbox" {{ $product->is_active ? 'checked' : '' }} onchange="this.form.submit()">
                <span class="slider"></span>
            </label>
        </form>
    </div>
@endforeach

{{-- Kartu Draf --}}
@if($tab === 'tayang' && $drafItems->isNotEmpty())
    @foreach($drafItems as $draf)
        <div class="card-dashed row">
            <div>
                <b>Draf: {{ $draf->nama_produk }}</b><br>
                <small>Menunggu pendamping</small>
            </div>
            <span class="pill-baru">Diperiksa</span>
        </div>
    @endforeach
@endif

{{-- Modal Tambah Produk Baru + Upload Foto --}}
<div class="modal-bg" id="modalTambah" onclick="if(event.target===this) this.classList.remove('open')">
    <div class="modal-sheet">
        <div class="row" style="margin-bottom:12px">
            <h2 style="margin:0">Tambah Produk Baru</h2>
            <button type="button" class="chip" style="margin:0" onclick="document.getElementById('modalTambah').classList.remove('open')">Tutup</button>
        </div>
        <form method="POST" action="{{ route('produk.store') }}" enctype="multipart/form-data">
            @csrf
            <label><small>Nama produk</small></label>
            <input name="nama_produk" placeholder="mis. Nasi Liwet Komplit" required>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px">
                <div>
                    <label><small>Harga (Rp)</small></label>
                    <input type="number" name="harga" placeholder="25000" min="500" required>
                </div>
                <div>
                    <label><small>Stok awal</small></label>
                    <input type="number" name="stok" value="20" min="0" required>
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px">
                <div>
                    <label><small>Kategori</small></label>
                    <select name="kategori">
                        <option value="Makanan">Makanan</option>
                        <option value="Minuman">Minuman</option>
                        <option value="Fashion">Fashion</option>
                    </select>
                </div>
                <div>
                    <label><small>Status</small></label>
                    <select name="status">
                        <option value="tayang">Langsung Tayang</option>
                        <option value="draf">Simpan Draf</option>
                    </select>
                </div>
            </div>

            <label class="file-box" for="fotoTambah">
                <span class="preview-thumb" id="previewTambah"><i data-lucide="image-plus"></i></span>
                <div class="grow">
                    <b style="font-size:12px">Upload Foto Produk</b><br>
                    <small id="namaFileTambah">Pilih gambar JPG/PNG/WebP (maks. 2MB)</small>
                </div>
            </label>
            <input type="file" id="fotoTambah" name="foto" accept="image/*" style="display:none" onchange="previewGambar(this, 'previewTambah', 'namaFileTambah')">

            <button type="submit" class="btn btn-green">Simpan Produk</button>
        </form>
    </div>
</div>

{{-- Modal Edit Produk + Ganti Foto --}}
<div class="modal-bg" id="modalEdit" onclick="if(event.target===this) this.classList.remove('open')">
    <div class="modal-sheet">
        <div class="row" style="margin-bottom:12px">
            <h2 style="margin:0">Edit Produk</h2>
            <button type="button" class="chip" style="margin:0" onclick="document.getElementById('modalEdit').classList.remove('open')">Tutup</button>
        </div>
        <form method="POST" id="formEditProduk" enctype="multipart/form-data">
            @csrf
            <label><small>Nama produk</small></label>
            <input name="nama_produk" id="editNama" required>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px">
                <div>
                    <label><small>Harga (Rp)</small></label>
                    <input type="number" name="harga" id="editHarga" min="500" required>
                </div>
                <div>
                    <label><small>Stok</small></label>
                    <input type="number" name="stok" id="editStok" min="0" required>
                </div>
            </div>

            <label><small>Kategori</small></label>
            <select name="kategori" id="editKategori">
                <option value="Makanan">Makanan</option>
                <option value="Minuman">Minuman</option>
                <option value="Fashion">Fashion</option>
            </select>

            <label class="file-box" for="fotoEdit">
                <span class="preview-thumb" id="previewEdit"><i data-lucide="image"></i></span>
                <div class="grow">
                    <b style="font-size:12px">Ganti Foto Produk</b><br>
                    <small id="namaFileEdit">Opsional, kosongkan jika tetap</small>
                </div>
            </label>
            <input type="file" id="fotoEdit" name="foto" accept="image/*" style="display:none" onchange="previewGambar(this, 'previewEdit', 'namaFileEdit')">

            <button type="submit" class="btn btn-green">Simpan Perubahan</button>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function previewGambar(input, thumbId, labelId) {
        if (input.files && input.files[0]) {
            document.getElementById(labelId).textContent = input.files[0].name;
            const url = URL.createObjectURL(input.files[0]);
            document.getElementById(thumbId).innerHTML = `<img src="${url}" alt="Preview">`;
        }
    }

    function bukaModalEdit(btn) {
        document.getElementById('formEditProduk').action = `/produk/${btn.dataset.id}/update`;
        document.getElementById('editNama').value = btn.dataset.nama;
        document.getElementById('editKategori').value = btn.dataset.kategori;
        document.getElementById('editHarga').value = btn.dataset.harga;
        document.getElementById('editStok').value = btn.dataset.stok;
        if (btn.dataset.foto) {
            document.getElementById('previewEdit').innerHTML = `<img src="${btn.dataset.foto}" alt="">`;
        } else {
            document.getElementById('previewEdit').innerHTML = `<i data-lucide="image"></i>`;
            lucide.createIcons();
        }
        document.getElementById('modalEdit').classList.add('open');
    }
</script>
@endpush
@endsection
