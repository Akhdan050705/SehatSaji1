<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Pelanggan;
use App\Models\Pemesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RealRashid\SweetAlert\Facades\Alert;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Carbon\Carbon; // <-- Tambahkan ini untuk memanipulasi tanggal

class AuthController extends Controller
{
    /**
     * Menampilkan halaman formulir login.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Memproses percobaan login.
     */
    public function login(Request $request)
    {
        // 1. Validasi input dari form menggunakan 'email'
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        // 2. Cari data di tabel 'admin' berdasarkan kolom 'email'
        $admin = DB::table('admin')->where('email', $credentials['email'])->first();

        // 3. Cek jika admin ditemukan dan password-nya cocok
        if ($admin && Hash::check($credentials['password'], $admin->password)) {
            
            session([
                'admin_id'       => $admin->id,
                'admin_username' => $admin->email,
                'admin_nama'     => $admin->name
            ]);

            alert()->success('Login Berhasil', 'Selamat Datang Kembali, ' . $admin->name);
            return redirect()->route('dashboard');
        }

        alert()->error('Login Gagal', 'Email atau Password yang Anda masukkan salah.');
        return back()->withInput($request->only('email'));
    }

    /**
     * Menampilkan halaman dashboard dengan data ringkasan.
     */
    public function dashboard()
    {
        // Data statistik yang sudah ada
        $jumlahProduk = Produk::count();
        $jumlahPelanggan = Pelanggan::count();
        $jumlahPemesanan = Pemesanan::count();
        $pemesananTerbaru = Pemesanan::with('pelanggan', 'produk')
                                      ->latest()
                                      ->take(5)
                                      ->get();

        // ======================================================
        // =========== DATA BARU UNTUK GRAFIK (REAL) ============
        // ======================================================

        // 1. Data untuk Grafik Laporan Penjualan (Line Chart 7 Hari Terakhir)
        $salesByDay = Pemesanan::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total_harga) as total_sales')
            )
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date', 'ASC')
            ->get();

        // Format data untuk ApexCharts
        $salesLabels = [];
        $salesData = [];
        foreach ($salesByDay as $sale) {
            $salesLabels[] = Carbon::parse($sale->date)->format('d M'); // Format tanggal menjadi '05 Sep'
            $salesData[] = $sale->total_sales;
        }

        // 2. Data untuk Grafik Analisis Penjualan (Donut Chart)
        $targetPenjualan = 1000000000; // Contoh target 50 Juta
        $totalPenjualanBulanIni = Pemesanan::whereMonth('created_at', Carbon::now()->month)
                                           ->whereYear('created_at', Carbon::now()->year)
                                           ->sum('total_harga');
        
        // Hitung persentase, pastikan tidak dibagi dengan nol
        $penjualanPercentage = ($targetPenjualan > 0) ? ($totalPenjualanBulanIni / $targetPenjualan) * 100 : 0;
        // Bulatkan dan pastikan tidak lebih dari 100%
        $penjualanPercentage = round(min(100, $penjualanPercentage));

        // ======================================================
        // === LOGIKA BARU UNTUK TOP SELLING PRODUCTS ===
        // ======================================================
        $topSellingProducts = DB::table('pemesanan')
            ->join('produk', 'pemesanan.wisata_id', '=', 'produk.id_produk')
            ->select('produk.nama', DB::raw('SUM(pemesanan.jumlah_tiket) as total_terjual'), DB::raw('SUM(pemesanan.total_harga) as total_pendapatan'))
            ->groupBy('produk.nama')
            ->orderByDesc('total_terjual')
            ->take(5) // Ambil 5 produk terlaris
            ->get();

        // Kirim semua data ke view 'dashboard'
        return view('dashboard', compact(
            'jumlahProduk',
            'jumlahPelanggan',
            'jumlahPemesanan',
            'pemesananTerbaru',
            'salesData',
            'salesLabels',
            'penjualanPercentage',
            'topSellingProducts'
        ));
    }

    /**
     * Menampilkan halaman utama (jika diperlukan).
     */
    public function utama()
    {
        return redirect()->route('dashboard');
    }

    public function processSignup(Request $request)
{
    // 1. Validasi Input
    $validated = $request->validate([
        'nama_lengkap' => 'required|string|max:255',
        'email'        => 'required|email|unique:pelanggan,email', // Cek tabel pelanggan
        'password'     => 'required|string|min:6|confirmed', // confirmed cek password_confirmation
        'nomor_telepon'=> 'required|numeric', // Kita butuh ini untuk Midtrans nanti
    ]);

    // 2. Simpan ke Database
    Pelanggan::create([
        'nama_lengkap'  => $validated['nama_lengkap'],
        'email'         => $validated['email'],
        'password'      => Hash::make($validated['password']),
        'nomor_telepon' => $validated['nomor_telepon'],
        'alamat'        => '-', // Default dulu, user bisa update nanti
    ]);

    // 3. Redirect ke Login dengan pesan sukses
    return redirect()->route('user.login')->with('success', 'Registrasi berhasil! Silakan login.');
}

    /**
     * Proses logout.
     */
    public function logout(Request $request)
    {
        // Hapus semua data dari session
        $request->session()->flush();
        
        alert()->info('Logout', 'Anda telah berhasil keluar dari sistem admin.');

        // Arahkan kembali ke halaman login ADMIN
        return redirect()->route('login');
    }
}