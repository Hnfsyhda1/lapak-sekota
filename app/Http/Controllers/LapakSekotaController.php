<?php

namespace App\Http\Controllers;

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
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

class LapakSekotaController extends Controller
{
    private function currentSellerUmkm(): Umkm
    {
        /** @var User $user */
        $user = Auth::user();
        if ($user->umkm_id) {
            $umkm = Umkm::find($user->umkm_id);
            if ($umkm) {
                return $umkm;
            }
        }

        $umkm = Umkm::where('nama_usaha', $user->name)->first();

        if (!$umkm) {
            $umkm = Umkm::create([
                'nama_usaha' => $user->name,
                'tagline' => 'UMKM lokal di Lapak Sekota',
                'is_open' => true,
                'jarak_meter' => 500,
                'jarak_label' => '500 m',
                'latitude' => -6.3460000,
                'longitude' => 106.7390000,
                'estimasi_menit' => 6,
                'grafik_omzet' => [0, 0, 0, 0],
                'izinkan_bank' => true,
            ]);
        }

        $user->update(['umkm_id' => $umkm->id]);
        return $umkm;
    }

    private function simpanFotoProduk($file): string
    {
        if (isset($_ENV['VERCEL']) || isset($_SERVER['VERCEL']) || config('app.env') === 'production') {
            $info = @getimagesize($file->getRealPath());
            $mime = $info['mime'] ?? $file->getClientMimeType() ?? 'image/jpeg';
            $base64 = base64_encode(file_get_contents($file->getRealPath()));
            return "data:{$mime};base64,{$base64}";
        }

        $dir = public_path('uploads/products');
        if (!File::exists($dir)) {
            File::makeDirectory($dir, 0755, true);
        }
        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $filename);
        return 'uploads/products/' . $filename;
    }

    private function hitungVoucher(?string $kodeVoucher, int $subtotal): array
    {
        $kode = strtoupper(trim((string) $kodeVoucher));
        if ($kode === '') {
            return ['kode' => null, 'potongan' => 0, 'voucher' => null];
        }

        $v = Voucher::where('kode_voucher', $kode)->first();
        if (!$v) {
            return ['kode' => $kode, 'potongan' => 0, 'voucher' => null];
        }

        $potongan = $v->is_persen
            ? min($v->maks_diskon ?? 20000, (int) round($subtotal * ($v->nominal_diskon / 100)))
            : (int) $v->nominal_diskon;

        $potongan = min($subtotal, max(0, $potongan));

        return ['kode' => $v->kode_voucher, 'potongan' => $potongan, 'voucher' => $v];
    }

    // ==================== AUTH ====================
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('beranda');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'role' => 'required|in:pembeli,penjual',
        ]);

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $request->session()->regenerate();
            /** @var User $user */
            $user = Auth::user();
            $updates = ['role' => $request->role];

            if ($request->role === 'penjual' && !$user->umkm_id) {
                $ownUmkm = Umkm::where('nama_usaha', $user->name)->first()
                    ?? Umkm::create([
                        'nama_usaha' => $user->name,
                        'tagline' => 'UMKM lokal di Lapak Sekota',
                        'is_open' => true,
                        'jarak_meter' => 500,
                        'jarak_label' => '500 m',
                        'latitude' => -6.3460000,
                        'longitude' => 106.7390000,
                        'estimasi_menit' => 6,
                        'grafik_omzet' => [0, 0, 0, 0],
                        'izinkan_bank' => true,
                    ]);
                $updates['umkm_id'] = $ownUmkm->id;
            }

            $user->update($updates);
            return redirect()->route('beranda');
        }

        return back()->withErrors(['email' => 'Email atau kata sandi salah.'])->withInput();
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:4',
            'role' => 'required|in:pembeli,penjual',
        ]);

        $umkmId = null;
        if ($request->role === 'penjual') {
            $umkm = Umkm::create([
                'nama_usaha' => $request->name,
                'tagline' => 'UMKM lokal baru di Lapak Sekota',
                'is_open' => true,
                'jarak_meter' => 450,
                'jarak_label' => '450 m',
                'latitude' => -6.3460000,
                'longitude' => 106.7390000,
                'estimasi_menit' => 6,
                'grafik_omzet' => [0, 0, 0, 0],
                'izinkan_bank' => true,
            ]);
            $umkmId = $umkm->id;
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'umkm_id' => $umkmId,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('beranda')->with('msg', 'Selamat datang, ' . $user->name . '!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    // ==================== TAB 1: RINGKASAN (PENJUAL) / BERANDA (PEMBELI) ====================
    public function index(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        if ($user->role === 'penjual') {
            $umkm = $this->currentSellerUmkm();
            $sellerOrders = Order::with('items.product')
                ->whereHas('items.product', fn($q) => $q->where('umkm_id', $umkm->id))
                ->latest('id')
                ->get();

            $recentOrders = $sellerOrders->take(3);
            $lowStockCount = Product::where('umkm_id', $umkm->id)->where('stok', '<=', 5)->count();
            $pesananHariIni = $sellerOrders->count();
            $pemasukanHariIni = $sellerOrders->sum('total_bayar');

            return view('index', compact('umkm', 'recentOrders', 'lowStockCount', 'pesananHariIni', 'pemasukanHariIni'));
        }

        $kategori = $request->query('kategori', 'Semua');
        $q = $request->query('q');

        $products = Product::with('umkm')
            ->where('status', 'tayang')
            ->where('is_active', true)
            ->when($kategori !== 'Semua', fn($query) => $query->where('kategori', $kategori))
            ->when($q, fn($query) => $query->where('nama_produk', 'ILIKE', "%{$q}%"))
            ->orderBy('id')
            ->get();

        $cartCount = Cart::where('user_id', $user->id)->sum('qty');
        return view('index', compact('products', 'kategori', 'q', 'cartCount'));
    }

    public function toggleOpen()
    {
        $umkm = $this->currentSellerUmkm();
        $umkm->update(['is_open' => !$umkm->is_open]);
        return back()->with('msg', $umkm->is_open ? 'Status lapak sekarang BUKA.' : 'Status lapak sementara TUTUP.');
    }

    // ==================== TAB 3 (PENJUAL): PRODUK SAYA ====================
    public function produkSaya(Request $request)
    {
        $umkm = $this->currentSellerUmkm();
        $tab = $request->query('tab', 'tayang');

        $allProducts = Product::where('umkm_id', $umkm->id)->orderBy('id')->get();
        $countTayang = $allProducts->where('status', 'tayang')->count();
        $countDraf = $allProducts->where('status', 'draf')->count();
        $countHabis = $allProducts->where('status', 'habis')->count();

        $products = $allProducts->where('status', $tab)->values();
        $drafItems = $allProducts->where('status', 'draf')->values();

        return view('pages.13-produk-saya', compact('umkm', 'products', 'drafItems', 'tab', 'countTayang', 'countDraf', 'countHabis'));
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:120',
            'kategori' => 'required|in:Makanan,Minuman,Fashion',
            'harga' => 'required|integer|min:500',
            'stok' => 'required|integer|min:0',
            'status' => 'nullable|in:tayang,draf',
            'foto' => 'nullable|file|max:2048',
        ]);

        $umkm = $this->currentSellerUmkm();
        $fotoPath = null;

        if ($request->hasFile('foto')) {
            $fotoPath = $this->simpanFotoProduk($request->file('foto'));
        }

        $stok = (int) $request->stok;
        $status = $stok === 0 ? 'habis' : ($request->input('status', 'tayang'));

        Product::create([
            'umkm_id' => $umkm->id,
            'nama_produk' => $request->nama_produk,
            'kategori' => $request->kategori,
            'harga' => $request->harga,
            'stok' => $stok,
            'status' => $status,
            'is_active' => $status === 'tayang' && $stok > 0,
            'foto' => $fotoPath,
            'warna_kartu' => 'c2',
        ]);

        return back()->with('msg', 'Produk "' . $request->nama_produk . '" berhasil ditambahkan!');
    }

    public function updateProduct(Request $request, $id)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:120',
            'kategori' => 'required|in:Makanan,Minuman,Fashion',
            'harga' => 'required|integer|min:500',
            'stok' => 'required|integer|min:0',
            'foto' => 'nullable|file|max:2048',
        ]);

        $umkm = $this->currentSellerUmkm();
        $product = Product::where('umkm_id', $umkm->id)->findOrFail($id);
        $fotoPath = $product->foto;

        if ($request->hasFile('foto')) {
            if (!isset($_ENV['VERCEL']) && !isset($_SERVER['VERCEL']) && $fotoPath && str_starts_with($fotoPath, 'uploads/products/') && File::exists(public_path($fotoPath))) {
                File::delete(public_path($fotoPath));
            }
            $fotoPath = $this->simpanFotoProduk($request->file('foto'));
        }

        $stok = (int) $request->stok;
        $status = $stok === 0 ? 'habis' : ($product->status === 'draf' ? 'draf' : 'tayang');

        $product->update([
            'nama_produk' => $request->nama_produk,
            'kategori' => $request->kategori,
            'harga' => $request->harga,
            'stok' => $stok,
            'status' => $status,
            'is_active' => $status === 'tayang' && $stok > 0,
            'foto' => $fotoPath,
        ]);

        return back()->with('msg', 'Produk "' . $product->nama_produk . '" berhasil diperbarui!');
    }

    public function toggleProduct($id)
    {
        $umkm = $this->currentSellerUmkm();
        $product = Product::where('umkm_id', $umkm->id)->findOrFail($id);
        $nextActive = !$product->is_active;

        $product->update([
            'is_active' => $nextActive,
            'status' => $nextActive ? 'tayang' : 'habis',
        ]);

        return back()->with('msg', $nextActive ? 'Produk ditayangkan.' : 'Produk dinonaktifkan.');
    }

    public function deleteProduct($id)
    {
        $umkm = $this->currentSellerUmkm();
        $product = Product::where('umkm_id', $umkm->id)->findOrFail($id);
        if (!isset($_ENV['VERCEL']) && !isset($_SERVER['VERCEL']) && $product->foto && str_starts_with($product->foto, 'uploads/products/') && File::exists(public_path($product->foto))) {
            File::delete(public_path($product->foto));
        }
        $product->delete();
        return back()->with('msg', 'Produk berhasil dihapus.');
    }

    // ==================== PESANAN MASUK (PENJUAL) & DAFTAR PESANAN (PEMBELI) ====================
    public function daftarPesanan(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();
        $statusFilter = $request->query('status', 'Semua');

        $query = Order::with('items.product.umkm')->latest('id');
        if ($user->role === 'penjual') {
            $umkm = $this->currentSellerUmkm();
            $query->whereHas('items.product', fn($q) => $q->where('umkm_id', $umkm->id));
        } else {
            $query->where('user_id', $user->id);
        }

        $allOrders = $query->get();

        $counts = [
            'Baru' => $allOrders->where('status_pesanan', 'Baru')->count(),
            'Disiapkan' => $allOrders->where('status_pesanan', 'Disiapkan')->count(),
            'Dijemput' => $allOrders->where('status_pesanan', 'Dijemput')->count(),
            'Selesai' => $allOrders->where('status_pesanan', 'Selesai')->count(),
        ];

        $orders = $statusFilter === 'Semua'
            ? $allOrders
            : $allOrders->where('status_pesanan', $statusFilter)->values();

        return view('pages.11-pesanan-list', compact('orders', 'statusFilter', 'counts'));
    }

    public function pesananDibuat($kode = null)
    {
        /** @var User $user */
        $user = Auth::user();
        $query = Order::with('items.product.umkm');

        if ($user->role === 'penjual') {
            $umkm = $this->currentSellerUmkm();
            $query->whereHas('items.product', fn($q) => $q->where('umkm_id', $umkm->id));
        } else {
            $query->where('user_id', $user->id);
        }

        $order = $kode
            ? $query->where('nomor_pesanan', $kode)->first()
            : $query->latest('id')->first();

        if (!$order) {
            return redirect()->route('pesanan.list')->with('msg', 'Belum ada data pesanan.');
        }

        return view('pages.10-pesanan-dibuat', compact('order'));
    }

    public function updateStatusPesanan(Request $request, $kode)
    {
        $order = Order::where('nomor_pesanan', $kode)->firstOrFail();
        $status = $request->status_pesanan;
        $jadwal = $order->jadwal_jemput;

        if ($status === 'Dijemput') {
            $jadwal = 'Sudah dijemput ' . ($order->nama_kurir ?? 'Kurir Agus');
        }

        $order->update([
            'status_pesanan' => $status,
            'jadwal_jemput' => $jadwal,
        ]);

        return back()->with('msg', "Status {$order->nomor_pesanan} diperbarui menjadi {$status}.");
    }

    public function batalkanPesanan($kode)
    {
        $order = Order::where('user_id', Auth::id())->where('nomor_pesanan', $kode)->firstOrFail();
        $order->update(['status_pesanan' => 'Dibatalkan']);
        return back()->with('msg', 'Pesanan ' . $kode . ' dibatalkan.');
    }

    // ==================== TAB 4 (PENJUAL): RAPOR USAHA ====================
    public function raporUsaha()
    {
        $umkm = $this->currentSellerUmkm();

        $orders = Order::with('items.product')
            ->whereHas('items.product', fn($q) => $q->where('umkm_id', $umkm->id))
            ->where('status_pesanan', '!=', 'Dibatalkan')
            ->get();

        $totalTransaksi = $orders->count();
        $omzetBulanIni = $orders->sum(function ($order) use ($umkm) {
            return $order->items
                ->filter(fn($item) => $item->product && $item->product->umkm_id === $umkm->id)
                ->sum(fn($item) => $item->qty * $item->harga_satuan);
        });

        $rawGrafik = $umkm->grafik_omzet;
        if (is_string($rawGrafik)) {
            $rawGrafik = json_decode($rawGrafik, true);
        }
        $grafik = (is_array($rawGrafik) && count($rawGrafik) === 4) ? $rawGrafik : [0, 0, 0, 0];
        $hasActivity = $totalTransaksi > 0 || array_sum($grafik) > 0;

        if ($totalTransaksi === 0 && array_sum($grafik) > 0) {
            $omzetBulanIni = array_sum($grafik) * 50000;
            $totalTransaksi = 48;
            $pertumbuhan = '+24%';
            $pelangganUlang = '68%';
            $skorKelayakan = 84;
        } elseif ($totalTransaksi > 0) {
            $pertumbuhan = '+100%';
            $uniqueBuyers = $orders->pluck('user_id')->filter()->unique()->count();
            $repeatRatio = $uniqueBuyers > 0 ? min(100, (int) round(($totalTransaksi / $uniqueBuyers) * 50)) : 50;
            $pelangganUlang = $repeatRatio . '%';
            $skorKelayakan = min(95, 50 + ($totalTransaksi * 5));
            if (array_sum($grafik) === 0) {
                $grafik = [0, 0, 0, min(100, max(20, $totalTransaksi * 15))];
            }
        } else {
            $omzetBulanIni = 0;
            $pertumbuhan = '0%';
            $pelangganUlang = '0%';
            $skorKelayakan = 0;
            $grafik = [0, 0, 0, 0];
        }

        return view('pages.03-rapor-usaha', compact(
            'umkm',
            'omzetBulanIni',
            'totalTransaksi',
            'pertumbuhan',
            'pelangganUlang',
            'skorKelayakan',
            'grafik',
            'hasActivity'
        ));
    }

    public function toggleBankAccess()
    {
        $umkm = $this->currentSellerUmkm();
        $umkm->update(['izinkan_bank' => !$umkm->izinkan_bank]);
        return back()->with('msg', $umkm->izinkan_bank ? 'Akses Bank Daerah diaktifkan.' : 'Akses Bank Daerah dicabut.');
    }

    public function kirimRapor()
    {
        $umkm = $this->currentSellerUmkm();
        $umkm->update(['status_bank' => 'ditinjau']);
        return back()->with('msg', 'Rapor usaha berhasil dibagikan ke Bank Daerah!');
    }

    // ==================== FITUR PEMBELI (KERANJANG, CHECKOUT, GPS, PATUNGAN, POIN, AKUN) ====================
    public function keranjang(Request $request)
    {
        $items = Cart::with('product.umkm')
            ->where('user_id', Auth::id())
            ->orderBy('id')
            ->get();
        $subtotal = $items->sum(fn($item) => $item->qty * $item->harga_satuan);

        $voucherError = null;
        if ($request->has('voucher')) {
            $inputKode = trim((string) $request->query('voucher'));
            if ($inputKode === '') {
                session()->forget('voucher_code');
            } else {
                $cek = $this->hitungVoucher($inputKode, $subtotal);
                if ($cek['voucher']) {
                    session(['voucher_code' => $cek['kode']]);
                } else {
                    session()->forget('voucher_code');
                    $voucherError = 'Kode voucher "' . strtoupper($inputKode) . '" tidak valid.';
                }
            }
        }

        $hasil = $this->hitungVoucher(session('voucher_code'), $subtotal);
        $kodeVoucher = $hasil['voucher'] ? $hasil['kode'] : null;
        $potongan = $hasil['potongan'];
        $total = max(0, $subtotal - $potongan);

        return view('pages.08-keranjang', compact('items', 'subtotal', 'potongan', 'total', 'kodeVoucher', 'voucherError'));
    }

    public function tambahKeranjang(Request $request)
    {
        $product = Product::findOrFail($request->product_id);
        $cart = Cart::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->where('is_patungan', false)
            ->first();

        if ($cart) {
            $cart->increment('qty');
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'qty' => 1,
                'harga_satuan' => $product->harga,
                'is_patungan' => false,
            ]);
        }

        return redirect()->route('keranjang');
    }

    public function updateQty(Request $request, $id)
    {
        $cart = Cart::where('user_id', Auth::id())->findOrFail($id);
        if ($request->action === 'inc') {
            $cart->increment('qty');
        } elseif ($request->action === 'dec') {
            $cart->qty > 1 ? $cart->decrement('qty') : $cart->delete();
        }
        return back();
    }

    public function checkout(Request $request)
    {
        $items = Cart::with('product.umkm')->where('user_id', Auth::id())->orderBy('id')->get();
        $jumlahToko = $items->pluck('product.umkm_id')->unique()->count();
        $subtotal = $items->sum(fn($item) => $item->qty * $item->harga_satuan);

        $kodeInput = $request->query('voucher', session('voucher_code'));
        $hasil = $this->hitungVoucher($kodeInput, $subtotal);
        $kodeVoucher = $hasil['voucher'] ? $hasil['kode'] : null;
        $potongan = $hasil['potongan'];

        if ($kodeVoucher) {
            session(['voucher_code' => $kodeVoucher]);
        }

        $ongkir = 5000;
        $subtotalSetelahDiskon = max(0, $subtotal - $potongan);
        $total = $subtotalSetelahDiskon + $ongkir;
        $estimasiPoin = (int) floor($subtotalSetelahDiskon / 1000);

        return view('pages.09-checkout', compact(
            'items',
            'jumlahToko',
            'subtotal',
            'ongkir',
            'potongan',
            'kodeVoucher',
            'total',
            'estimasiPoin'
        ));
    }

    public function prosesCheckout(Request $request)
    {
        $userId = Auth::id();
        $items = Cart::with('product')->where('user_id', $userId)->get();
        if ($items->isEmpty()) {
            return redirect()->route('beranda');
        }

        $order = DB::transaction(function () use ($request, $items, $userId) {
            $subtotal = $items->sum(fn($i) => $i->qty * $i->harga_satuan);
            $kodeInput = $request->input('voucher', session('voucher_code'));
            $hasil = $this->hitungVoucher($kodeInput, $subtotal);
            $potongan = $hasil['potongan'];

            $metodePengiriman = $request->input('metode_pengiriman', 'Kurir lokal');
            $ongkir = $metodePengiriman === 'Ambil di toko' ? 0 : 5000;
            $metodePembayaran = $request->input('metode_pembayaran', 'QRIS');

            $subtotalSetelahDiskon = max(0, $subtotal - $potongan);
            $totalBayar = $subtotalSetelahDiskon + $ongkir;
            $poin = (int) floor($subtotalSetelahDiskon / 1000);

            $order = Order::create([
                'user_id' => $userId,
                'nomor_pesanan' => '#LS-' . random_int(1000, 9999),
                'nama_penerima' => $request->input('nama_penerima', Auth::user()->name),
                'no_hp' => $request->input('no_hp', '0812-8890-4412'),
                'alamat' => $request->input('alamat', 'Jl. Surya Kencana No. 12, Pamulang'),
                'latitude' => $request->input('latitude') ?: null,
                'longitude' => $request->input('longitude') ?: null,
                'metode_pengiriman' => $metodePengiriman,
                'jadwal_jemput' => 'Jemput siang 12.00',
                'ongkir' => $ongkir,
                'metode_pembayaran' => $metodePembayaran,
                'subtotal' => $subtotal,
                'potongan_voucher' => $potongan,
                'total_bayar' => $totalBayar,
                'poin_didapat' => $poin,
                'status_pesanan' => 'Baru',
                'nama_kurir' => 'Kurir Agus',
                'hp_kurir' => '6281234567890',
            ]);

            foreach ($items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'qty' => $item->qty,
                    'harga_satuan' => $item->harga_satuan,
                    'keterangan' => $item->catatan_varian,
                ]);
            }

            PointHistory::create([
                'user_id' => $userId,
                'keterangan' => 'Belanja lokal (' . $order->nomor_pesanan . ')',
                'perubahan' => $poin,
            ]);

            Cart::where('user_id', $userId)->delete();
            session()->forget('voucher_code');
            return $order;
        });

        return redirect()->route('pesanan-dibuat', $order->nomor_pesanan);
    }

    public function akun()
    {
        /** @var User $user */
        $user = Auth::user();
        if ($user->role === 'penjual') {
            $umkm = $this->currentSellerUmkm();
            $totalPoin = 0;
            $totalPesanan = Order::whereHas('items.product', fn($q) => $q->where('umkm_id', $umkm->id))->count();
        } else {
            $umkm = null;
            $totalPoin = (int) PointHistory::where('user_id', $user->id)->sum('perubahan');
            $totalPesanan = Order::where('user_id', $user->id)->count();
        }

        return view('pages.12-akun', compact('user', 'totalPoin', 'totalPesanan', 'umkm'));
    }

    public function sekitarSaya(Request $request)
    {
        $radius = (int) $request->query('radius', 2000);
        $userLat = $request->query('lat') ? (float) $request->query('lat') : null;
        $userLng = $request->query('lng') ? (float) $request->query('lng') : null;

        $allUmkms = Umkm::all();
        $offsets = [[0.0032, 0.0018], [-0.0065, 0.0048], [0.0085, -0.0068]];

        $umkms = $allUmkms->map(function ($umkm, $idx) use ($userLat, $userLng, $offsets) {
            if ($userLat !== null && $userLng !== null) {
                $lat = $umkm->latitude;
                $lng = $umkm->longitude;
                $rawDist = ($lat && $lng) ? $this->haversineMeters($userLat, $userLng, $lat, $lng) : 999999;
                if ($rawDist > 15000) {
                    $off = $offsets[$idx % count($offsets)];
                    $lat = $userLat + $off[0];
                    $lng = $userLng + $off[1];
                }
                $meter = (int) round($this->haversineMeters($userLat, $userLng, $lat, $lng));
                $umkm->live_lat = $lat;
                $umkm->live_lng = $lng;
                $umkm->jarak_meter = $meter;
                $umkm->jarak_label = $meter < 1000 ? "{$meter} m" : number_format($meter / 1000, 1, ',', '.') . ' km';
                $umkm->estimasi_menit = max(1, (int) round($meter / 80));
            } else {
                $umkm->live_lat = $umkm->latitude ?? -6.3452;
                $umkm->live_lng = $umkm->longitude ?? 106.7381;
            }
            return $umkm;
        })->filter(fn($u) => $u->jarak_meter <= $radius)->sortBy('jarak_meter')->values();

        return view('pages.02-sekitar-saya', compact('umkms', 'radius', 'userLat', 'userLng'));
    }

    private function haversineMeters(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371000;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) ** 2;
        return $earthRadius * (2 * atan2(sqrt($a), sqrt(1 - $a)));
    }

    public function patunganBelanja()
    {
        if (Auth::user()->role === 'penjual') {
            return redirect()->route('beranda');
        }
        $groupBuys = GroupBuy::with('product.umkm')->latest('id')->get();
        $products = Product::with('umkm')->get();
        return view('pages.04-patungan-belanja', compact('groupBuys', 'products'));
    }

    public function storePatungan(Request $request)
    {
        $product = Product::findOrFail($request->product_id);
        GroupBuy::create([
            'product_id' => $product->id,
            'harga_normal' => $product->harga,
            'harga_patungan' => (int) round($product->harga * 0.9),
            'peserta_saat_ini' => 1,
            'target_peserta' => $request->target_peserta,
            'ongkir_per_orang' => 5000,
        ]);
        return back()->with('msg', 'Program patungan belanja berhasil dibuat!');
    }

    public function gabungPatungan($id)
    {
        $gb = GroupBuy::findOrFail($id);
        if ($gb->peserta_saat_ini < $gb->target_peserta) {
            $gb->increment('peserta_saat_ini');
        }
        Cart::create([
            'user_id' => Auth::id(),
            'product_id' => $gb->product_id,
            'qty' => 1,
            'harga_satuan' => $gb->harga_patungan,
            'is_patungan' => true,
            'catatan_varian' => 'harga patungan',
        ]);
        return redirect()->route('keranjang');
    }

    public function ceritaUmkm()
    {
        $stories = UmkmStory::latest('id')->get();
        return view('pages.05-cerita-umkm', compact('stories'));
    }

    public function storeCerita(Request $request)
    {
        $umkm = $this->currentSellerUmkm();
        UmkmStory::create([
            'umkm_id' => $umkm->id,
            'nama_umkm' => $umkm->nama_usaha,
            'subjudul' => $umkm->tagline ?? 'Update hari ini',
            'cerita' => $request->cerita,
            'poin_1' => 'Dibagikan langsung oleh pemilik lapak',
            'poin_2' => 'Produk segar & siap pesan hari ini',
            'foto' => $umkm->foto,
            'warna_kartu' => 'c4',
        ]);
        return back()->with('msg', 'Cerita usahamu berhasil dibagikan!');
    }

    public function poinBelanja()
    {
        $userId = Auth::id();
        $totalPoin = (int) PointHistory::where('user_id', $userId)->sum('perubahan');
        $vouchers = Voucher::orderBy('poin_dibutuhkan')->get();
        $histories = PointHistory::where('user_id', $userId)->orderBy('id')->get();
        return view('pages.06-poin-belanja', compact('totalPoin', 'vouchers', 'histories'));
    }

    public function tukarVoucher($id)
    {
        $userId = Auth::id();
        $voucher = Voucher::findOrFail($id);
        $totalPoin = (int) PointHistory::where('user_id', $userId)->sum('perubahan');
        if ($totalPoin >= $voucher->poin_dibutuhkan) {
            PointHistory::create([
                'user_id' => $userId,
                'keterangan' => 'Tukar ' . strtolower($voucher->nama_voucher),
                'perubahan' => -$voucher->poin_dibutuhkan,
            ]);
            return back()->with('msg', "Voucher {$voucher->nama_voucher} berhasil ditukar!");
        }
        return back()->with('msg', 'Poin belum mencukupi.');
    }

    public function requestWarga()
    {
        $requests = CitizenRequest::with('offers')->latest('id')->get();
        return view('pages.07-request-warga', compact('requests'));
    }

    public function storeRequest(Request $request)
    {
        CitizenRequest::create([
            'judul_request' => $request->judul_request,
            'pemohon' => Auth::user()->name,
            'budget' => $request->budget,
            'status' => 'Terbuka',
        ]);
        return back()->with('msg', 'Permintaan produk berhasil diajukan.');
    }

    public function tawarRequest(Request $request, $id)
    {
        $umkm = $this->currentSellerUmkm();
        RequestOffer::create([
            'citizen_request_id' => $id,
            'nama_umkm' => $umkm->nama_usaha,
            'harga_tawaran' => $request->harga_tawaran,
            'catatan' => $request->catatan ?: 'Siap diproses sesuai pesanan',
        ]);
        return back()->with('msg', 'Penawaran produk berhasil dikirim!');
    }

    public function tutupRequest($id)
    {
        CitizenRequest::where('id', $id)->update(['status' => 'Ditutup']);
        return back()->with('msg', 'Permintaan telah ditutup.');
    }
}
