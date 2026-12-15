@extends('layouts.app')
@section('title', 'Masuk | Lapak Sekota')

@section('content')
<div style="padding-top:12px">
    <div style="display:flex;justify-content:center;margin-bottom:8px">
        <x-logo size="36" />
    </div>
    <p class="sub" style="text-align:center">Belanja dari tetangga, tumbuh bareng sekota.</p>

    @if($errors->any())
        <div class="note" style="background:#FDECEA;color:#C0392B">{{ $errors->first() }}</div>
    @endif

    <div class="card">
        <h2>1. Pilih peran kamu terlebih dahulu</h2>
        <div class="role-grid">
            <div class="role-card on" id="cardPembeli" onclick="pilihPeran('pembeli')">
                <i data-lucide="shopping-bag"></i>
                <div class="b">Pembeli</div>
                <small>Belanja & patungan warga</small>
            </div>
            <div class="role-card" id="cardPenjual" onclick="pilihPeran('penjual')">
                <i data-lucide="store"></i>
                <div class="b">Penjual</div>
                <small>Kelola lapak & rapor usaha</small>
            </div>
        </div>

        <div style="display:flex;gap:6px;margin-bottom:12px">
            <button type="button" class="chip on" id="tabMasuk" onclick="switchAuthTab('masuk')">Masuk Akun</button>
            <button type="button" class="chip" id="tabDaftar" onclick="switchAuthTab('daftar')">Daftar Baru</button>
        </div>

        <form method="POST" action="{{ route('login.post') }}" id="formMasuk">
            @csrf
            <input type="hidden" name="role" id="roleMasuk" value="pembeli">
            <label><small>Email</small></label>
            <input type="email" name="email" id="emailInput" value="pembeli@lapaksekota.id" required>
            <label><small>Kata sandi</small></label>
            <input type="password" name="password" value="password" required>
            <button type="submit" class="btn" id="btnMasukText">
                <i data-lucide="log-in" class="icon-inline"></i> Masuk sebagai Pembeli
            </button>
        </form>

        <form method="POST" action="{{ route('register.post') }}" id="formDaftar" style="display:none">
            @csrf
            <input type="hidden" name="role" id="roleDaftar" value="pembeli">
            <label><small>Nama lengkap / Nama usaha</small></label>
            <input type="text" name="name" placeholder="mis. Hanif / Warung Bu Sari" required>
            <label><small>Email</small></label>
            <input type="email" name="email" placeholder="nama@email.com" required>
            <label><small>Kata sandi</small></label>
            <input type="password" name="password" placeholder="Minimal 4 karakter" required>
            <button type="submit" class="btn y" id="btnDaftarText">
                <i data-lucide="user-plus" class="icon-inline"></i> Daftar sebagai Pembeli
            </button>
        </form>
    </div>

    <div class="note" style="text-align:center">
        Klik kartu <b>Pembeli</b> atau <b>Penjual</b> di atas untuk mengisi akun demo otomatis.
    </div>
</div>

@push('scripts')
<script>
    function pilihPeran(role) {
        document.getElementById('cardPembeli').classList.toggle('on', role === 'pembeli');
        document.getElementById('cardPenjual').classList.toggle('on', role === 'penjual');

        document.getElementById('roleMasuk').value = role;
        document.getElementById('roleDaftar').value = role;

        const label = role === 'penjual' ? 'Penjual' : 'Pembeli';
        document.getElementById('emailInput').value = role + '@lapaksekota.id';
        document.getElementById('btnMasukText').innerHTML = `<i data-lucide="log-in" class="icon-inline"></i> Masuk sebagai ${label}`;
        document.getElementById('btnDaftarText').innerHTML = `<i data-lucide="user-plus" class="icon-inline"></i> Daftar sebagai ${label}`;
        lucide.createIcons();
    }

    function switchAuthTab(tab) {
        const isMasuk = tab === 'masuk';
        document.getElementById('formMasuk').style.display = isMasuk ? 'block' : 'none';
        document.getElementById('formDaftar').style.display = isMasuk ? 'none' : 'block';
        document.getElementById('tabMasuk').classList.toggle('on', isMasuk);
        document.getElementById('tabDaftar').classList.toggle('on', !isMasuk);
    }
</script>
@endpush
@endsection