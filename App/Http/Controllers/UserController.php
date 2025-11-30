<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\Pemesanan;
use App\Models\Artikel;
use App\Models\GaleriProduk;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log; // Untuk mencatat error
use Midtrans\Config;
use Midtrans\Snap;
 use Illuminate\Support\Str; 

class UserController extends Controller
{
    /**
     * Menampilkan halaman utama (homepage) untuk user.
     */
    public function home()
    {
        // Ambil 4 produk terbaru untuk ditampilkan
        $produks = Produk::with('galeri')->latest()->take(4)->get();
        
        // Ambil 2 artikel blog terbaru
        $artikels = Artikel::with('kategori')->latest()->take(2)->get();

        return view('user.home', compact('produks', 'artikels'));
    }

    /**
     * Menampilkan halaman form login untuk user.
     */
    public function showLoginForm()
    {
        return view('user.login');
    }

    /**
     * Menampilkan halaman form sign up untuk user.
     */
    public function showSignupForm()
    {
        return view('user.signup');
    }

    /**
     * Memproses percobaan login dari konsumen.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $pelanggan = DB::table('pelanggan')->where('email', $credentials['email'])->first();

        if ($pelanggan && Hash::check($credentials['password'], $pelanggan->password)) {
            // Loginkan user ke sistem Auth Laravel menggunakan guard 'pelanggan'
            Auth::guard('pelanggan')->loginUsingId($pelanggan->id);

            // Buat session manual (jika masih diperlukan di beberapa tempat)
            session([
                'pelanggan_id'   => $pelanggan->id,
                'pelanggan_nama' => $pelanggan->nama_lengkap,
            ]);

            toast('Selamat Datang, ' . $pelanggan->nama_lengkap, 'success')
                ->position('top-end')
                ->timerProgressBar();

            return redirect()->route('user.home');
        }

        alert()->error('Login Gagal', 'Email atau Password yang Anda masukkan salah.');
        return back()->withInput($request->only('email'));
    }

    /**
     * Logic untuk guest login.
     */
    public function guestLogin()
    {
        session(['is_guest' => true]);
        toast('Anda masuk sebagai tamu', 'info')
            ->position('top-end')
            ->timerProgressBar();
        return redirect()->route('user.home');
    }

    /**
     * Proses logout untuk konsumen.
     */
    public function logout(Request $request)
    {
        Auth::guard('pelanggan')->logout();
        $request->session()->flush();
        toast('Anda berhasil logout', 'info')
            ->position('top-end')
            ->timerProgressBar();
        return redirect()->route('user.login');
    }

    /**
     * Menampilkan halaman form profil/biodata.
     */
    public function showProfileForm()
    {
        $pelangganId = session('pelanggan_id');
        $pelanggan = DB::table('pelanggan')->where('id', $pelangganId)->first();
        return view('user.profile', ['pelanggan' => $pelanggan]);
    }

    /**
     * Memproses update data profil/biodata.
     */
    public function updateProfile(Request $request)
    {
        $pelangganId = session('pelanggan_id');
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'email'        => 'required|email|max:255|unique:pelanggan,email,' . $pelangganId,
            'nomor_telepon' => 'nullable|string|max:15',
            'alamat'       => 'nullable|string',
            'password'     => 'nullable|string|min:8|confirmed',
        ]);
        $dataToUpdate = [
            'nama_lengkap'  => $request->nama_lengkap,
            'email'         => $request->email,
            'nomor_telepon' => $request->nomor_telepon,
            'alamat'        => $request->alamat,
            'updated_at'    => now(),
        ];
        if ($request->filled('password')) {
            $dataToUpdate['password'] = Hash::make($request->password);
        }
        DB::table('pelanggan')->where('id', $pelangganId)->update($dataToUpdate);
        session(['pelanggan_nama' => $request->nama_lengkap]);
        toast('Profil berhasil diperbarui!', 'success')->position('top-end');
        return back();
    }

    /**
     * Menampilkan halaman About Us.
     */
    public function aboutUs()
    {
        return view('user.about');
    }

    /**
     * Menampilkan halaman Services.
     */
    public function services()
    {
        return view('user.services');
    }
    
    /**
     * Menampilkan halaman galeri.
     */
    public function showGalleryPage()
    {
        $galeri = GaleriProduk::with('produk')->latest()->get();
        
        return view('user.gallery', compact('galeri'));
    }

    /**
     * Menampilkan halaman menu untuk user, bisa difilter berdasarkan kategori.
     */
    public function showMenu(Request $request)
    {
        $kategoriId = $request->query('kategori');
        $query = Produk::with('galeri');
        if ($kategoriId) {
            $query->where('id_kategori', $kategoriId);
        }
        $produks = $query->latest()->get();
        $kategoris = Kategori::all();
        return view('user.menu', compact('produks', 'kategoris'));
    }

    /**
     * Menampilkan halaman detail produk.
     */
    public function showProductDetail(Produk $produk)
    {
        return view('user.detail', compact('produk'));
    }

    /**
     * Menampilkan halaman konsultasi.
     */
    public function showKonsultasiPage()
    {
        return view('user.konsultasi');
    }
    public function showCustomizePage()
    {
        // GANTI ANGKA '16' DENGAN ID KATEGORI "PERSONAL CUSTOMIZE" ANDA
        $kategoriCustomizeId = 16; 

        $produksDikelompokkan = Produk::with('galeri', 'tipe')
            ->where('id_kategori', $kategoriCustomizeId) // <-- TAMBAHKAN FILTER INI
            ->get()
            ->groupBy('tipe.nama_tipe');

        return view('user.customize', ['produksDikelompokkan' => $produksDikelompokkan]);
    }
    /**
     * Memproses checkout dan membuat data pembayaran.
     */
    public function processCheckout(Request $request, Pemesanan $pemesanan)
    {
        $validated = $request->validate([
            'alamat_pengiriman' => 'required|string|max:255',
            'metode_pembayaran' => 'required|string|max:100',
            'shipping_cost' => 'required|numeric|min:0',
            'total_payment' => 'required|numeric|min:0',
        ]);

        // 1. Update Pemesanan
        $pemesanan->update([
            'alamat_pengiriman' => $validated['alamat_pengiriman'],
            'total_harga' => $validated['total_payment'] // Update total harga dengan ongkir
        ]);

        // 2. Buat Pembayaran
        $pembayaran = $pemesanan->pembayaran()->create([
            'metode_pembayaran' => $validated['metode_pembayaran'],
            'jumlah_bayar' => $validated['total_payment'],
            'status_pembayaran' => 'Belum Lunas',
        ]);

        // 3. Konfigurasi Midtrans
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');

        // 4. Siapkan Parameter untuk Midtrans
        $params = [
            'transaction_details' => [
                'order_id' => $pemesanan->kode_booking, // Gunakan kode booking yang unik
                'gross_amount' => (int) $pemesanan->total_harga,
            ],
            'customer_details' => [
                'first_name' => $pemesanan->pelanggan->nama_lengkap,
                'email' => $pemesanan->pelanggan->email,
                'phone' => $pemesanan->pelanggan->nomor_telepon,
            ],
            'item_details' => [
                [
                    'id' => $pemesanan->produk->id_produk,
                    'price' => (int) ($pemesanan->total_harga - $validated['shipping_cost']), // Harga produk saja
                    'quantity' => $pemesanan->jumlah_tiket,
                    'name' => $pemesanan->produk->nama,
                ],
                [
                    'id' => 'ONGKIR',
                    'price' => (int) $validated['shipping_cost'],
                    'quantity' => 1,
                    'name' => 'Ongkos Kirim',
                ]
            ]
        ];

        try {
            // 5. Dapatkan Snap Token dari Midtrans
            $snapToken = Snap::getSnapToken($params);

            // 6. Simpan snapToken di session dan redirect
            return redirect()->route('user.checkout.confirmation', $pemesanan)
                             ->with('snapToken', $snapToken);

        } catch (\Exception $e) {
            Log::error("Midtrans Snap Token Error: " . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal memproses pembayaran. Silakan coba lagi.');
        }
    }
    public function showCheckoutPage(Pemesanan $pemesanan)
    {
        if ($pemesanan->pelanggan_id !== session('pelanggan_id')) {
            abort(403);
        }

        $provinces = [];
        $client = new \GuzzleHttp\Client();
        $apiKey = config('rajaongkir.api_key');
        $baseUrl = 'https://rajaongkir.komerce.id/api/v1'; // Base URL
        $endpoint = '/destination/province'; // Endpoint Provinsi

        try {
            $response = $client->request('GET', $baseUrl . $endpoint, ['headers' => ['key' => $apiKey]]);
            $provincesData = json_decode($response->getBody()->getContents(), true);

            // ---> TAMBAHKAN DEBUG DI SINI <---
            //dd($provincesData); 

            // Sesuaikan struktur respon jika perlu
            $provinces = $provincesData['data'] ?? []; 
            
        } catch (\GuzzleHttp\Exception\RequestException $e) {
             // ---> PASTIKAN dd() DI SINI SUDAH DIHAPUS/KOMENTAR <---
             // dd("Error RajaOngkir: " . $e->getMessage()); 
             \Illuminate\Support\Facades\Log::error("RajaOngkir Province Error: " . $e->getMessage());
        }

        return view('user.checkout', compact('pemesanan', 'provinces'));
    }

    /**
     * Menampilkan halaman riwayat pesanan pelanggan.
     */
    public function showOrderHistory(Request $request)
    {
        $pelangganId = session('pelanggan_id');
        $status = $request->query('status'); // Ambil status dari URL

        $query = Pemesanan::where('pelanggan_id', $pelangganId)
                            ->with('produk.galeri')
                            ->latest();

        // JADIKAN PENGECEKAN LEBIH FLEKSIBEL
        if ($status && strtolower($status) != 'semua pesanan') {
            // Gunakan whereRaw untuk memastikan perbandingan tidak case-sensitive
            $query->whereRaw('LOWER(status_pemesanan) = ?', [strtolower($status)]);
        }
        
        $pesanans = $query->paginate(10);
        
        // Kirim status yang sedang aktif ke view
        return view('user.order_history', [
            'pesanans' => $pesanans,
            'currentStatus' => $status ?? 'Semua Pesanan' // Default ke "Semua Pesanan"
        ]);
    }

    /**
     * Menampilkan halaman detail pesanan.
     */
    public function showOrderDetail(Pemesanan $pemesanan)
    {
        // Pastikan hanya pemilik pesanan yang bisa mengakses
        if ($pemesanan->pelanggan_id !== session('pelanggan_id')) {
            abort(403);
        }

        // Ambil semua relasi yang kita butuhkan
        $pemesanan->load('produk.galeri', 'pembayaran', 'pelanggan');

        return view('user.order_detail', compact('pemesanan'));
    }

    /**
     * Menampilkan halaman konfirmasi pembayaran.
     */
    public function showConfirmationPage(Pemesanan $pemesanan)
    {
        $pemesanan->load('produk.galeri', 'pembayaran', 'pelanggan');

        // Ambil snapToken dari session
        $snapToken = session('snapToken');

        // Jika tidak ada token (misal, user refresh halaman), redirect
        if (!$snapToken) {
            return redirect()->route('user.orders.index')->with('error', 'Sesi pembayaran telah berakhir.');
        }

        return view('user.konfirmasi', compact('pemesanan', 'snapToken'));
    }
    public function createPemesanan(Request $request, Produk $produk)
    {
        if (!session()->has('pelanggan_id')) {
            return redirect()->route('user.login')->with('error', 'Silakan login untuk memesan.');
        }

        // Validasi input dari form
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
            'total_harga' => 'required|numeric|min:0',
        ]);

        $pemesanan = Pemesanan::create([
            'pelanggan_id'      => session('pelanggan_id'),
            'wisata_id'         => $produk->id_produk,
            'jumlah_tiket'      => $validated['quantity'], // <-- Mengambil dari form
            'total_harga'       => $validated['total_harga'], // <-- Mengambil dari form
            'status_pemesanan'  => 'Belum Lunas',
            'kode_booking'      => 'BOOK-' . strtoupper(Str::random(16)),
        ]);

        return redirect()->route('user.checkout', $pemesanan);
    }
    public function createPemesananFromCustomize(Request $request)
    {
        if (!session()->has('pelanggan_id')) {
            return redirect()->route('user.login');
        }

        $items = $request->input('items', []);
        $totalHarga = 0;
        $jumlahTiket = 0;

        // Cari produk berdasarkan ID yang dipilih dan hitung totalnya
        $produkIds = array_keys(array_filter($items));
        $produks = Produk::find($produkIds);

        foreach ($produks as $produk) {
            $quantity = $items[$produk->id_produk];
            $totalHarga += $produk->harga * $quantity;
            $jumlahTiket += $quantity;
        }

        // Jika tidak ada item yang dipilih, kembalikan
        if ($totalHarga == 0) {
            return back()->with('error', 'Silakan pilih minimal satu item.');
        }

        // Buat satu record pemesanan yang merepresentasikan seluruh pesanan custom
        $pemesanan = Pemesanan::create([
            'pelanggan_id' => session('pelanggan_id'),
            'wisata_id' => $produks->first()->id_produk, // Ambil produk pertama sebagai representasi
            'jumlah_tiket' => $jumlahTiket,
            'total_harga' => $totalHarga,
            'status_pemesanan' => 'Belum Lunas',
            'kode_booking' => 'CUSTOM-' . strtoupper(Str::random(12)),
        ]);

        // Anda bisa menambahkan logic untuk menyimpan detail item pesanan di sini jika perlu

        return redirect()->route('user.checkout', $pemesanan);
    }

    public function getCitiesByProvince(Request $request)
    {
        $provinceId = $request->input('province_id');
        if (!$provinceId) {
            return response()->json(['error' => 'Province ID required'], 400);
        }

        $client = new \GuzzleHttp\Client();
        $apiKey = config('rajaongkir.api_key');
        $baseUrl = 'https://rajaongkir.komerce.id/api/v1'; 
        
        // PERBAIKAN ENDPOINT: ID Provinsi sekarang bagian dari path
        $endpoint = '/destination/city/' . $provinceId; 

        try {
            // PERBAIKAN REQUEST: Hapus parameter 'query'
            $response = $client->request('GET', $baseUrl . $endpoint, [
                'headers' => ['key' => $apiKey]
            ]);
            $citiesData = json_decode($response->getBody()->getContents(), true);

            //dd($citiesData);

            // Sesuaikan struktur respon jika perlu (berdasarkan dd() sebelumnya, 'data' benar)
            $cities = $citiesData['data'] ?? []; 
            return response()->json($cities);

        } catch (\GuzzleHttp\Exception\RequestException $e) {
             \Illuminate\Support\Facades\Log::error("RajaOngkir City Error: " . $e->getMessage());
             return response()->json([], 500); 
        }
    }

    public function calculateShippingCost(Request $request)
    {
        $validated = $request->validate([
            'origin' => 'required|integer', 
            'destination' => 'required|integer',
            'weight' => 'required|integer|min:1',
            'courier' => 'required|string', 
        ]); 

        $client = new \GuzzleHttp\Client();
        $apiKey = config('rajaongkir.api_key');
        $baseUrl = 'https://rajaongkir.komerce.id/api/v1';
        $endpoint = '/calculate/domestic-cost'; 

        try {
            $response = $client->request('POST', $baseUrl . $endpoint, [
                'headers' => [
                    'key' => $apiKey, 
                    'content-type' => 'application/x-www-form-urlencoded' // Pastikan header ini ada untuk POST
                 ],
                'form_params' => $validated // Mengirim data sebagai form
            ]);
            $costs = json_decode($response->getBody()->getContents(), true);

            // ---> DEBUG 2: LIHAT RESPON MENTAH DARI API <---
            //dd($costs); 

            // Sesuaikan struktur respon jika perlu
            return response()->json($costs['data'] ?? []); 
        } catch (\GuzzleHttp\Exception\RequestException $e) {
             // ---> DEBUG 3: LIHAT ERROR JIKA REQUEST GAGAL <---
             dd("Error calculating cost: " . $e->getMessage() . " | Response: " . ($e->hasResponse() ? $e->getResponse()->getBody()->getContents() : 'No Response Body'));
            \Illuminate\Support\Facades\Log::error("RajaOngkir Cost Error: " . $e->getMessage());
            return response()->json(['error' => 'Failed to calculate cost'], 500);
        }
    }
}