@extends('layouts.app')
@section('title', 'Masuk | Lapak Sekota')

@section('content')
<div style="text-align:center;margin:18px 0 16px">
    <x-logo size="36" />
    <p class="sub" style="margin-top:6px">Belanja dari tetangga, tumbuh bareng sekota</p>
</div>

{{-- Tab Switcher: Masuk / Daftar Akun --}}
<div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:12px">
    <button type="button" id="tabMasuk" class="btn" style="margin:0" onclick="gantiModeAuth('masuk')">Masuk</button>
    <button type="button" id="tabDaftar" class="btn o" style="margin:0" onclick="gantiModeAuth('daftar')">Daftar Akun</button>
</div>

{{-- FORM LOGIN --}}
<div class="card" id="boxMasuk">
    <h2>Masuk ke Akunmu</h2>
    <form method="POST" action="{{ route('login.post') }}" id="formLogin">
        @csrf
        <label><small>Masuk sebagai</small></label>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:10px">
            <label class="opt on" id="roleLoginPembeli" onclick="pilihRoleLogin('pembeli')" style="margin:0;justify-content:center;cursor:pointer">
                <input type="radio" name="role" value="pembeli" checked style="display:none">
                <b>Pembeli</b>
            </label>
            <label class="opt" id="roleLoginPenjual" onclick="pilihRoleLogin('penjual')" style="margin:0;justify-content:center;cursor:pointer">
                <input type="radio" name="role" value="penjual" style="display:none">
                <b>Penjual (UMKM)</b>
            </label>
        </div>

        <label><small>Email</small></label>
        <input type="email" name="email" id="loginEmail" value="{{ old('email') }}" placeholder="Masukkan email kamu" required>

        <label><small>Kata sandi</small></label>
        <input type="password" name="password" id="loginPassword" placeholder="Masukkan kata sandi" required>

        <button type="submit" class="btn y">Masuk Sekarang</button>
    </form>

    <div style="margin-top:14px;padding-top:12px;border-top:1px solid var(--line)">
        <small style="display:block;margin-bottom:6px;text-align:center">Atau coba cepat dengan akun demo:</small>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px">
            <button type="button" class="btn s o" style="margin:0" onclick="isiDemo('pembeli')">Demo Pembeli</button>
            <button type="button" class="btn s o" style="margin:0" onclick="isiDemo('penjual')">Demo Penjual</button>
        </div>
    </div>
</div>

{{-- FORM REGISTER --}}
<div class="card" id="boxDaftar" style="display:none">
    <h2>Buat Akun Baru</h2>
    <form method="POST" action="{{ route('register.post') }}">
        @csrf
        <label><small>Daftar sebagai</small></label>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:10px">
            <label class="opt on" id="roleRegPembeli" onclick="pilihRoleReg('pembeli')" style="margin:0;justify-content:center;cursor:pointer">
                <input type="radio" name="role" value="pembeli" checked style="display:none">
                <b>Pembeli</b>
            </label>
            <label class="opt" id="roleRegPenjual" onclick="pilihRoleReg('penjual')" style="margin:0;justify-content:center;cursor:pointer">
                <input type="radio" name="role" value="penjual" style="display:none">
                <b>Penjual (UMKM)</b>
            </label>
        </div>

        <label><small id="labelNamaReg">Nama lengkap</small></label>
        <input type="text" name="name" id="inputNamaReg" placeholder="Nama lengkap kamu" required>

        <label><small>Email</small></label>
        <input type="email" name="email" placeholder="email@contoh.com" required>

        <label><small>Kata sandi (minimal 4 karakter)</small></label>
        <input type="password" name="password" placeholder="Buat kata sandi" minlength="4" required>

        <button type="submit" class="btn y">Daftar & Masuk</button>
    </form>
</div>

@push('scripts')
<script>
    function gantiModeAuth(mode) {
        const isMasuk = mode === 'masuk';
        document.getElementById('boxMasuk').style.display = isMasuk ? 'block' : 'none';
        document.getElementById('boxDaftar').style.display = isMasuk ? 'none' : 'block';
        document.getElementById('tabMasuk').className = isMasuk ? 'btn' : 'btn o';
        document.getElementById('tabDaftar').className = isMasuk ? 'btn o' : 'btn';
    }

    function pilihRoleLogin(role) {
        document.getElementById('roleLoginPembeli').classList.toggle('on', role === 'pembeli');
        document.getElementById('roleLoginPenjual').classList.toggle('on', role === 'penjual');
        document.querySelector(`#boxMasuk input[value="${role}"]`).checked = true;
    }

    function pilihRoleReg(role) {
        document.getElementById('roleRegPembeli').classList.toggle('on', role === 'pembeli');
        document.getElementById('roleRegPenjual').classList.toggle('on', role === 'penjual');
        document.querySelector(`#boxDaftar input[value="${role}"]`).checked = true;
        document.getElementById('labelNamaReg').textContent = role === 'penjual' ? 'Nama Usaha / Toko UMKM' : 'Nama lengkap';
        document.getElementById('inputNamaReg').placeholder = role === 'penjual' ? 'mis. Warung Kopi Hanif' : 'Nama lengkap kamu';
    }

    function isiDemo(role) {
        pilihRoleLogin(role);
        document.getElementById('loginEmail').value = role === 'penjual' ? 'penjual@lapaksekota.id' : 'pembeli@lapaksekota.id';
        document.getElementById('loginPassword').value = 'password';
        document.getElementById('formLogin').submit();
    }
</script>
@endpush
@endsection
