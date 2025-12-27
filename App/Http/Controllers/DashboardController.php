<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;

use App\Models\Produk;
use App\Models\Pelanggan;
use App\Models\Pemesanan;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. DATA KARTU STATISTIK
        $jumlahProduk = Produk::count();
        $jumlahPelanggan = Pelanggan::count();
        $jumlahPemesanan = Pemesanan::count();

        // 2. DATA UNTUK DROPDOWN TAHUN (Agar dinamis)
        $availableYears = Pemesanan::selectRaw('YEAR(created_at) as year')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year')
            ->toArray();
        
        // Jika belum ada data, default ke tahun sekarang
        if (empty($availableYears)) {
            $availableYears = [date('Y')];
        }

        // 3. DEFAULT CHART (Tahun Ini, Semua Bulan)
        $currentYear = date('Y');
        $chartData = $this->aggregateSales($currentYear, 'all');
        
        $salesLabels = $chartData['labels'];
        $salesData = $chartData['data'];

        // 4. ANALISIS PENJUALAN & TOP SELLING (Tetap Sama)
        $targetPenjualan = 50000000;
        $totalPenjualanBulanIni = Pemesanan::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->sum('total_harga'); // Hapus where 'Lunas' jika ingin semua data
        
        $penjualanPercentage = ($targetPenjualan > 0) ? round(($totalPenjualanBulanIni / $targetPenjualan) * 100) : 0;
        $penjualanPercentage = min(100, $penjualanPercentage);

        $topSellingProducts = DB::table('pemesanan')
            ->join('produk', 'pemesanan.wisata_id', '=', 'produk.id_produk')
            ->select('produk.nama', DB::raw('SUM(pemesanan.jumlah_tiket) as total_terjual'), DB::raw('SUM(pemesanan.total_harga) as total_pendapatan'))
            ->groupBy('produk.id_produk', 'produk.nama')
            ->orderByDesc('total_terjual')
            ->take(5)
            ->get();

        $pemesananTerbaru = Pemesanan::with(['pelanggan', 'produk'])->latest()->take(5)->get();

        return view('dashboard', compact(
            'jumlahProduk', 'jumlahPelanggan', 'jumlahPemesanan', 'pemesananTerbaru',
            'salesData', 'salesLabels', 'penjualanPercentage', 'topSellingProducts',
            'availableYears', 'currentYear' // Kirim data tahun ke view
        ));
    }

    public function getChartData(Request $request)
    {
        $year = $request->input('year', date('Y'));
        $month = $request->input('month', 'all');

        $data = $this->aggregateSales($year, $month);
        return response()->json($data);
    }

    public function exportReport(Request $request)
    {
        $year = $request->input('year', date('Y'));
        $month = $request->input('month', 'all');
        
        $periodeName = ($month == 'all') ? "Tahun_$year" : "Bulan_" . date('F', mktime(0, 0, 0, $month, 10)) . "_$year";
        $fileName = 'laporan_penjualan_' . $periodeName . '.csv';

        $response = new StreamedResponse(function() use ($year, $month) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Periode', 'Total Pendapatan (Rp)', 'Jumlah Transaksi']);

            // Query Data (Sama dengan aggregateSales tapi detail)
            $query = Pemesanan::whereYear('created_at', $year);
            // ->where('status_pemesanan', 'Lunas'); // Uncomment jika ingin filter Lunas

            if ($month != 'all') {
                // MODE HARIAN (Jika Bulan Dipilih)
                $query->whereMonth('created_at', $month);
                $sales = $query->select(
                    DB::raw('DATE(created_at) as date'),
                    DB::raw('SUM(total_harga) as total'),
                    DB::raw('COUNT(id) as count')
                )->groupBy('date')->orderBy('date', 'ASC')->get();

                foreach ($sales as $row) {
                    fputcsv($handle, [Carbon::parse($row->date)->format('d F Y'), $row->total, $row->count]);
                }
            } else {
                // MODE BULANAN (Jika Semua Bulan)
                $sales = $query->select(
                    DB::raw('MONTH(created_at) as month'),
                    DB::raw('SUM(total_harga) as total'),
                    DB::raw('COUNT(id) as count')
                )->groupBy('month')->orderBy('month', 'ASC')->get();

                foreach ($sales as $row) {
                    fputcsv($handle, [Carbon::create()->month($row->month)->format('F'), $row->total, $row->count]);
                }
            }
            fclose($handle);
        });

        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', 'attachment; filename="' . $fileName . '"');
        return $response;
    }

    // Helper Function: Logika Utama Grafik
    private function aggregateSales($year, $month)
    {
        $query = Pemesanan::whereYear('created_at', $year);
        // ->where('status_pemesanan', 'Lunas'); // Uncomment jika ingin filter Lunas

        if ($month != 'all') {
            // === LOGIK 1: TAMPILAN HARIAN (Jika User pilih Bulan Tertentu) ===
            $query->whereMonth('created_at', $month);
            
            $sales = $query->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total_harga) as total')
            )->groupBy('date')->orderBy('date', 'ASC')->get();

            // Format Label Harian: "01 Mar", "02 Mar"
            $labels = $sales->map(fn($item) => Carbon::parse($item->date)->format('d M'));
        } else {
            // === LOGIK 2: TAMPILAN BULANAN (Jika User pilih "Semua Bulan") ===
            $sales = $query->select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('SUM(total_harga) as total')
            )->groupBy('month')->orderBy('month', 'ASC')->get();

            // Format Label Bulanan: "January", "February"
            $labels = $sales->map(fn($item) => Carbon::create()->month($item->month)->format('F'));
        }

        return [
            'labels' => $labels->toArray(),
            'data' => $sales->pluck('total')->toArray()
        ];
    }

    /**
     * API untuk mengambil detail pesanan (Modal Popup)
     */
    public function getOrderDetail($id)
{
    // KITA WAJIB PAKAI 'with()' AGAR DATABASE DI-LOAD SEMUA
    $order = Pemesanan::with(['pelanggan', 'produk', 'detail'])->findOrFail($id);

    return response()->json([
        'kode'      => $order->kode_booking,
        'pelanggan' => $order->pelanggan->nama_lengkap ?? 'Guest',
        'tanggal'   => $order->created_at->format('d F Y H:i'),
        'harga'     => 'Rp ' . number_format($order->total_harga, 0, ',', '.'),
        'jumlah'    => $order->jumlah_tiket . ' Porsi',
        
        // Logika Status Warna (Opsional, sesuaikan dg kebutuhan front end)
        'status'    => $order->status_pemesanan, 

        // Untuk Fallback (jika bukan custom)
        'produk'    => $order->produk->nama ?? 'Custom Order',
        'deskripsi' => null, // Atau isi deskripsi produk jika ada

        // --- BAGIAN INI YANG KITA TAMBAHKAN (CRUCIAL) ---
        // Kita loop data dari tabel 'pemesanan_detail' dan kirim sebagai Array JSON
        'details'   => $order->detail->map(function($d) {
            return [
                'nama_item' => $d->nama_item,
                'jumlah'    => $d->jumlah,
                'catatan'   => $d->catatan ?? '' // Kirim string kosong jika null
            ];
        }),
        'is_custom' => str_starts_with($order->kode_booking, 'CUSTOM')
        // -------------------------------------------------
    ]);
}
}