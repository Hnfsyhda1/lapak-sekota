<?php

use App\Http\Controllers\LapakSekotaController;
use Illuminate\Support\Facades\Route;

// Login & Register (Pilih Pembeli / Penjual)
Route::get('/login', [LapakSekotaController::class, 'showLogin'])->name('login');
Route::post('/login', [LapakSekotaController::class, 'login'])->name('login.post');
Route::post('/register', [LapakSekotaController::class, 'register'])->name('register.post');
Route::post('/logout', [LapakSekotaController::class, 'logout'])->name('logout');

Route::middleware('auth')->controller(LapakSekotaController::class)->group(function () {
    // Tab 1: Ringkasan (Penjual) / Beranda (Pembeli)
    Route::get('/', 'index')->name('beranda');
    Route::post('/toko/toggle-buka', 'toggleOpen')->name('toko.toggle');

    // Tab 2 (Penjual) & Tab 3 (Pembeli): Pesanan Masuk & Lacak Pesanan
    Route::get('/pesanan', 'daftarPesanan')->name('pesanan.list');
    Route::get('/pesanan-dibuat/{kode?}', 'pesananDibuat')->name('pesanan-dibuat');
    Route::post('/pesanan-dibuat/{kode}/status', 'updateStatusPesanan')->name('pesanan-dibuat.status');
    Route::post('/pesanan-dibuat/{kode}/batal', 'batalkanPesanan')->name('pesanan-dibuat.batal');

    // Tab 3 (Penjual): Produk Saya (Tambah, Upload Foto, Edit, Toggle Aktif, Hapus)
    Route::get('/produk-saya', 'produkSaya')->name('produk.list');
    Route::post('/produk/tambah', 'storeProduct')->name('produk.store');
    Route::post('/produk/{id}/update', 'updateProduct')->name('produk.update');
    Route::post('/produk/{id}/toggle', 'toggleProduct')->name('produk.toggle');
    Route::post('/produk/{id}/hapus', 'deleteProduct')->name('produk.delete');

    // Tab 4 (Penjual): Rapor Usaha & Bank Daerah
    Route::get('/rapor-usaha', 'raporUsaha')->name('rapor-usaha');
    Route::post('/rapor-usaha/toggle-bank', 'toggleBankAccess')->name('rapor-usaha.toggle');
    Route::post('/rapor-usaha/kirim', 'kirimRapor')->name('rapor-usaha.kirim');

    // Tab 2 & 4 (Pembeli): Keranjang, Checkout & Akun
    Route::get('/keranjang', 'keranjang')->name('keranjang');
    Route::post('/keranjang/tambah', 'tambahKeranjang')->name('keranjang.tambah');
    Route::post('/keranjang/{id}/qty', 'updateQty')->name('keranjang.qty');
    Route::get('/checkout', 'checkout')->name('checkout');
    Route::post('/checkout/proses', 'prosesCheckout')->name('checkout.proses');
    Route::get('/akun', 'akun')->name('akun');

    // Fitur Komunitas & GPS
    Route::get('/sekitar-saya', 'sekitarSaya')->name('sekitar-saya');
    Route::get('/patungan-belanja', 'patunganBelanja')->name('patungan-belanja');
    Route::post('/patungan-belanja', 'storePatungan')->name('patungan-belanja.store');
    Route::post('/patungan-belanja/{id}/gabung', 'gabungPatungan')->name('patungan-belanja.gabung');
    Route::get('/cerita-umkm', 'ceritaUmkm')->name('cerita-umkm');
    Route::post('/cerita-umkm', 'storeCerita')->name('cerita-umkm.store');
    Route::get('/poin-belanja', 'poinBelanja')->name('poin-belanja');
    Route::post('/poin-belanja/tukar/{id}', 'tukarVoucher')->name('poin-belanja.tukar');
    Route::get('/request-warga', 'requestWarga')->name('request-warga');
    Route::post('/request-warga', 'storeRequest')->name('request-warga.store');
    Route::post('/request-warga/{id}/tawar', 'tawarRequest')->name('request-warga.tawar');
    Route::post('/request-warga/{id}/tutup', 'tutupRequest')->name('request-warga.tutup');
});