<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // 1. Data UMKM, Lokasi Sekitar & Rapor Usaha
        Schema::create('umkms', function (Blueprint $table) {
            $table->id();
            $table->string('nama_usaha');
            $table->string('tagline')->nullable();
            $table->integer('jarak_meter')->default(400);
            $table->string('jarak_label');
            $table->integer('estimasi_menit')->default(5);
            $table->string('foto')->nullable();
            $table->string('warna_kartu')->default('');
            // Data Rapor Usaha
            $table->integer('skor_rapor')->default(82);
            $table->string('predikat_rapor')->default('Sangat layak');
            $table->integer('skor_konsistensi')->default(88);
            $table->integer('skor_pertumbuhan')->default(74);
            $table->integer('skor_volume')->default(80);
            $table->integer('skor_rating')->default(96);
            $table->json('grafik_omzet')->nullable();
            $table->integer('estimasi_plafon')->default(15000000);
            $table->string('status_bank')->default('belum_dikirim');
            $table->timestamps();
        });

        // 2. Katalog Produk UMKM
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('umkm_id')->constrained('umkms')->cascadeOnDelete();
            $table->string('nama_produk');
            $table->string('kategori'); // Makanan, Minuman, Fashion
            $table->integer('harga');
            $table->string('foto')->nullable();
            $table->string('warna_kartu')->default('');
            $table->timestamps();
        });

        // 3. Patungan Belanja
        Schema::create('group_buys', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->integer('harga_normal');
            $table->integer('harga_patungan');
            $table->integer('peserta_saat_ini')->default(1);
            $table->integer('target_peserta')->default(4);
            $table->integer('ongkir_per_orang')->default(5000);
            $table->timestamps();
        });

        // 4. Cerita UMKM
        Schema::create('umkm_stories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('umkm_id')->nullable()->constrained('umkms')->nullOnDelete();
            $table->string('nama_umkm');
            $table->string('subjudul')->nullable();
            $table->text('cerita');
            $table->string('poin_1')->nullable();
            $table->string('poin_2')->nullable();
            $table->string('foto')->nullable();
            $table->string('warna_kartu')->default('c4');
            $table->timestamps();
        });

        // 5. Poin Belanja & Voucher
        Schema::create('point_histories', function (Blueprint $table) {
            $table->id();
            $table->string('keterangan');
            $table->integer('perubahan'); // +120, +24, -100
            $table->timestamps();
        });

        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->string('nama_voucher');
            $table->string('kode_voucher')->unique();
            $table->integer('poin_dibutuhkan');
            $table->integer('nominal_diskon');
            $table->boolean('is_persen')->default(false);
            $table->integer('maks_diskon')->nullable();
            $table->boolean('sudah_ditukar')->default(false);
            $table->timestamps();
        });

        // 6. Request Produk Warga & Penawaran UMKM
        Schema::create('citizen_requests', function (Blueprint $table) {
            $table->id();
            $table->string('judul_request');
            $table->string('pemohon')->default('Kamu');
            $table->integer('budget');
            $table->string('status')->default('Terbuka');
            $table->timestamps();
        });

        Schema::create('request_offers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('citizen_request_id')->constrained('citizen_requests')->cascadeOnDelete();
            $table->string('nama_umkm');
            $table->integer('harga_tawaran');
            $table->string('catatan')->nullable();
            $table->timestamps();
        });

        // 7. Keranjang Belanja
        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->integer('qty')->default(1);
            $table->integer('harga_satuan');
            $table->boolean('is_patungan')->default(false);
            $table->string('catatan_varian')->nullable();
            $table->timestamps();
        });

        // 8. Pesanan & Detail Item Pesanan
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_pesanan')->unique();
            $table->string('nama_penerima')->default('Nama penerima');
            $table->string('no_hp')->default('08xx xxxx xxxx');
            $table->text('alamat')->default('Jl. Contoh No. 12, kelurahan, kecamatan, kota');
            $table->string('metode_pengiriman')->default('Kurir lokal');
            $table->integer('ongkir')->default(5000);
            $table->string('metode_pembayaran')->default('QRIS');
            $table->integer('subtotal');
            $table->integer('potongan_voucher')->default(0);
            $table->integer('total_bayar');
            $table->integer('poin_didapat')->default(0);
            $table->string('status_pesanan')->default('Pesanan dibuat');
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->integer('qty');
            $table->integer('harga_satuan');
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('carts');
        Schema::dropIfExists('request_offers');
        Schema::dropIfExists('citizen_requests');
        Schema::dropIfExists('vouchers');
        Schema::dropIfExists('point_histories');
        Schema::dropIfExists('umkm_stories');
        Schema::dropIfExists('group_buys');
        Schema::dropIfExists('products');
        Schema::dropIfExists('umkms');
    }
};