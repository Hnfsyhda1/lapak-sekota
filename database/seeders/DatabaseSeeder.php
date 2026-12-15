<?php

namespace Database\Seeders;

use App\Models\Cart;
use App\Models\CitizenRequest;
use App\Models\GroupBuy;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PointHistory;
use App\Models\Product;
use App\Models\RequestOffer;
use App\Models\Umkm;
use App\Models\UmkmStory;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. UMKM Utama Penjual (sesuai Mockup Figma: Warung Teh Imas)
        $tehImas = Umkm::create([
            'nama_usaha' => 'Warung Teh Imas',
            'tagline' => 'Masakan rumahan & camilan segar',
            'is_open' => true,
            'jarak_meter' => 400,
            'jarak_label' => '400 m',
            'latitude' => -6.3452000,
            'longitude' => 106.7381000,
            'estimasi_menit' => 5,
            'foto' => 'assets/img/bu-sari.jpg',
            'warna_kartu' => 'c4',
            'skor_rapor' => 82,
            'predikat_rapor' => 'Sangat layak',
            'skor_konsistensi' => 88,
            'skor_pertumbuhan' => 74,
            'skor_volume' => 80,
            'skor_rating' => 96,
            'grafik_omzet' => [45, 65, 95, 50],
            'estimasi_plafon' => 15000000,
            'status_bank' => 'terkirim',
            'izinkan_bank' => true,
        ]);

        $buSari = Umkm::create([
            'nama_usaha' => 'Bu Sari',
            'tagline' => 'Kopi dan teh lokal',
            'jarak_meter' => 900,
            'jarak_label' => '900 m',
            'latitude' => -6.3489000,
            'longitude' => 106.7412000,
            'estimasi_menit' => 11,
            'foto' => 'assets/img/bu-sari.jpg',
            'warna_kartu' => 'c4',
        ]);

        $dapurMina = Umkm::create([
            'nama_usaha' => 'Dapur Mina',
            'tagline' => 'Keripik dan sambal rumahan',
            'jarak_meter' => 1200,
            'jarak_label' => '1,2 km',
            'latitude' => -6.3518000,
            'longitude' => 106.7445000,
            'estimasi_menit' => 15,
            'foto' => 'assets/img/dapur-mina.jpg',
            'warna_kartu' => 'c2',
        ]);

        // 2. Akun Demo Pembeli & Penjual
        User::updateOrCreate(
            ['email' => 'pembeli@lapaksekota.id'],
            [
                'name' => 'Hanif (Pembeli)',
                'password' => Hash::make('password'),
                'role' => 'pembeli',
                'umkm_id' => null,
            ]
        );

        User::updateOrCreate(
            ['email' => 'penjual@lapaksekota.id'],
            [
                'name' => 'Warung Teh Imas',
                'password' => Hash::make('password'),
                'role' => 'penjual',
                'umkm_id' => $tehImas->id,
            ]
        );

        // 3. Produk Warung Teh Imas (sesuai Mockup Tab Produk)
        $nasiLiwet = Product::create([
            'umkm_id' => $tehImas->id,
            'nama_produk' => 'Nasi Liwet',
            'kategori' => 'Makanan',
            'harga' => 25000,
            'stok' => 20,
            'status' => 'tayang',
            'is_active' => true,
            'foto' => 'assets/img/keripik-tempe.jpg',
            'warna_kartu' => '',
        ]);

        $keripikSingkong = Product::create([
            'umkm_id' => $tehImas->id,
            'nama_produk' => 'Keripik Singkong',
            'kategori' => 'Makanan',
            'harga' => 18000,
            'stok' => 3,
            'status' => 'tayang',
            'is_active' => true,
            'foto' => 'assets/img/keripik-tempe.jpg',
            'warna_kartu' => 'c2',
        ]);

        Product::create([
            'umkm_id' => $tehImas->id,
            'nama_produk' => 'Bakwan Jagung',
            'kategori' => 'Makanan',
            'harga' => 10000,
            'stok' => 0,
            'status' => 'habis',
            'is_active' => false,
            'foto' => 'assets/img/keripik-tempe.jpg',
            'warna_kartu' => 'c4',
        ]);

        Product::create([
            'umkm_id' => $tehImas->id,
            'nama_produk' => 'Seblak Kering',
            'kategori' => 'Makanan',
            'harga' => 15000,
            'stok' => 15,
            'status' => 'draf',
            'is_active' => false,
            'warna_kartu' => 'c2',
        ]);

        // Produk UMKM lain untuk Pembeli
        $kopi = Product::create([
            'umkm_id' => $buSari->id,
            'nama_produk' => 'Kopi gayo 250 g',
            'kategori' => 'Minuman',
            'harga' => 58000,
            'stok' => 12,
            'status' => 'tayang',
            'is_active' => true,
            'foto' => 'assets/img/kopi-gayo.jpg',
            'warna_kartu' => '',
        ]);

        // 4. Patungan & Cerita & Poin & Request
        GroupBuy::create([
            'product_id' => $kopi->id,
            'harga_normal' => 58000,
            'harga_patungan' => 52200,
            'peserta_saat_ini' => 3,
            'target_peserta' => 5,
            'ongkir_per_orang' => 5000,
        ]);

        UmkmStory::create([
            'umkm_id' => $tehImas->id,
            'nama_umkm' => 'Warung Teh Imas',
            'subjudul' => 'Masakan rumahan & camilan segar',
            'cerita' => 'Setiap pagi memasak nasi liwet dan menggoreng keripik singkong renyah untuk warga sekota.',
            'poin_1' => 'Bumbu rempah segar tiap pagi',
            'poin_2' => 'Siap pesan antar kurir lokal',
            'foto' => 'assets/img/bu-sari.jpg',
            'warna_kartu' => 'c4',
        ]);

        PointHistory::create(['keterangan' => 'Bonus bergabung', 'perubahan' => 120]);
        Voucher::create([
            'nama_voucher' => 'Diskon Rp5.000',
            'kode_voucher' => 'SEKOTA5K',
            'poin_dibutuhkan' => 100,
            'nominal_diskon' => 5000,
            'is_persen' => false,
        ]);

        $req1 = CitizenRequest::create([
            'judul_request' => 'Kue ulang tahun cokelat 20 cm',
            'pemohon' => 'Rina',
            'budget' => 150000,
            'status' => 'Terbuka',
        ]);
        RequestOffer::create([
            'citizen_request_id' => $req1->id,
            'nama_umkm' => 'Dapur Mina',
            'harga_tawaran' => 140000,
            'catatan' => 'Bisa jadi H-2, dekor sederhana',
        ]);

        // 5. Keranjang Awal Pembeli
        Cart::create([
            'product_id' => $nasiLiwet->id,
            'qty' => 2,
            'harga_satuan' => 25000,
            'is_patungan' => false,
        ]);

        // 6. Pesanan Masuk sesuai Mockup Figma (Rani, Dewi, Budi, Sari)
        $o1 = Order::create([
            'nomor_pesanan' => '#LS-0231',
            'nama_penerima' => 'Rani',
            'no_hp' => '0812-3344-5566',
            'alamat' => 'Jl. Melati No. 8, Pamulang',
            'metode_pengiriman' => 'Kurir lokal',
            'jadwal_jemput' => 'Jemput siang 12.00',
            'ongkir' => 5000,
            'metode_pembayaran' => 'QRIS',
            'subtotal' => 50000,
            'total_bayar' => 50000,
            'poin_didapat' => 50,
            'status_pesanan' => 'Baru',
            'nama_kurir' => 'Kurir Agus',
            'hp_kurir' => '6281234567890',
        ]);
        OrderItem::create([
            'order_id' => $o1->id,
            'product_id' => $nasiLiwet->id,
            'qty' => 2,
            'harga_satuan' => 25000,
        ]);

        $o2 = Order::create([
            'nomor_pesanan' => '#LS-0232',
            'nama_penerima' => 'Dewi',
            'no_hp' => '0813-7788-9900',
            'alamat' => 'Jl. Anggrek Blok B2',
            'metode_pengiriman' => 'Kurir lokal',
            'jadwal_jemput' => 'Jemput sore 16.00',
            'ongkir' => 5000,
            'metode_pembayaran' => 'QRIS',
            'subtotal' => 18000,
            'total_bayar' => 18000,
            'poin_didapat' => 18,
            'status_pesanan' => 'Baru',
            'nama_kurir' => 'Kurir Agus',
            'hp_kurir' => '6281234567890',
        ]);
        OrderItem::create([
            'order_id' => $o2->id,
            'product_id' => $keripikSingkong->id,
            'qty' => 1,
            'harga_satuan' => 18000,
        ]);

        $o3 = Order::create([
            'nomor_pesanan' => '#LS-0230',
            'nama_penerima' => 'Budi',
            'no_hp' => '0857-1122-3344',
            'alamat' => 'Perum Sekota Indah No. 4',
            'metode_pengiriman' => 'Kurir lokal',
            'jadwal_jemput' => 'Jemput siang 12.00',
            'ongkir' => 5000,
            'metode_pembayaran' => 'Transfer bank',
            'subtotal' => 18000,
            'total_bayar' => 18000,
            'poin_didapat' => 18,
            'status_pesanan' => 'Disiapkan',
            'nama_kurir' => 'Kurir Agus',
            'hp_kurir' => '6281234567890',
        ]);
        OrderItem::create([
            'order_id' => $o3->id,
            'product_id' => $keripikSingkong->id,
            'qty' => 1,
            'harga_satuan' => 18000,
        ]);

        $o4 = Order::create([
            'nomor_pesanan' => '#LS-0229',
            'nama_penerima' => 'Sari',
            'no_hp' => '0821-9988-7766',
            'alamat' => 'Jl. Kenanga No. 19',
            'metode_pengiriman' => 'Kurir lokal',
            'jadwal_jemput' => 'Sudah dijemput Kurir Agus',
            'ongkir' => 5000,
            'metode_pembayaran' => 'COD',
            'subtotal' => 75000,
            'total_bayar' => 75000,
            'poin_didapat' => 75,
            'status_pesanan' => 'Dijemput',
            'nama_kurir' => 'Kurir Agus',
            'hp_kurir' => '6281234567890',
        ]);
        OrderItem::create([
            'order_id' => $o4->id,
            'product_id' => $nasiLiwet->id,
            'qty' => 3,
            'harga_satuan' => 25000,
        ]);
    }
}