<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use App\Models\Pelanggan;
use App\Models\Produk;
use App\Models\PemesananDetail; // Pastikan Model ini di-import
use Illuminate\Support\Facades\DB; // Import DB Facade untuk Transaction
use Illuminate\Http\Request;

class PemesananController extends Controller
{
    public function index()
    {
        $pemesanan = Pemesanan::with('pelanggan', 'produk')->latest()->get();
        return view('pemesanan.index', compact('pemesanan'));
    }

    public function create()
    {
        $pelanggan = Pelanggan::all();
        $produk = Produk::all();
        return view('pemesanan.create', compact('pelanggan', 'produk'));
    }

    public function store(Request $request)
    {
        dd($request->all());
        // 1. Validasi Input
        $request->validate([
            // Validasi Tabel Utama
            'pelanggan_id'     => 'required|exists:pelanggan,id',
            'wisata_id'        => 'required|exists:produk,id_produk',
            'created_at'       => 'required|date',
            'jumlah_tiket'     => 'required|integer|min:1',
            'total_harga'      => 'required|numeric',
            'status_pemesanan' => 'required|string',
            
            // Validasi Tambahan untuk Array Items (Detail)
            // 'items' harus berupa array, dan isinya string
            'items'            => 'nullable|array', 
            'items.*'          => 'string', 
        ]);

        // 2. Mulai Transaksi Database
        // Menggunakan transaction supaya jika error di tengah jalan, data tidak masuk setengah-setengah
        DB::transaction(function () use ($request) {
            
            // --- A. SIMPAN DATA UTAMA (Tabel Pemesanan) ---
            
            // Kita ambil semua data request KECUALI 'items' 
            // karena kolom 'items' tidak ada di tabel pemesanan
            $data = $request->except(['items']); 
            
            // Generate Kode Booking
            $data['kode_booking'] = 'BOOK-' . now()->format('Ymd') . strtoupper(uniqid());

            // Create Pemesanan
            $pemesanan = Pemesanan::create($data);

            // --- B. SIMPAN DATA DETAIL (Tabel PemesananDetail) ---
            
            // Cek apakah ada input 'items' yang dikirim
            if ($request->has('items') && count($request->items) > 0) {
                foreach ($request->items as $namaItem) {
                    PemesananDetail::create([
                        'pemesanan_id' => $pemesanan->id, // Ambil ID dari $pemesanan yang baru dibuat
                        'nama_item'    => $namaItem,      // Ambil nama dari array input
                        'jumlah'       => 1,              // Default jumlah 1 (bisa disesuaikan)
                        'catatan'      => null,           // Default null
                    ]);
                }
            }
        });

        return redirect()->route('pemesanan.index')->with('success', 'Pemesanan beserta detail berhasil ditambahkan.');
    }

    public function edit(Pemesanan $pemesanan)
    {
        $pelanggan = Pelanggan::all();
        $produk = Produk::all();
        return view('pemesanan.edit', compact('pemesanan', 'pelanggan', 'produk'));
    }

    public function update(Request $request, Pemesanan $pemesanan)
    {
        $request->validate([
            'pelanggan_id' => 'required|exists:pelanggan,id',
            'wisata_id' => 'required|exists:produk,id_produk',
            'created_at' => 'required|date',
            'jumlah_tiket' => 'required|integer|min:1',
            'total_harga' => 'required|numeric',
            'status_pemesanan' => 'required|string',
        ]);

        $pemesanan->update($request->all());

        return redirect()->route('pemesanan.index')->with('success', 'Data pemesanan berhasil diperbarui.');
    }

    public function destroy(Pemesanan $pemesanan)
    {
        $pemesanan->delete();
        return redirect()->route('pemesanan.index')->with('success', 'Data pemesanan berhasil dihapus.');
    }

    /**
     * Mengupdate status pemesanan dari halaman admin.
     */
    public function updateStatus(Request $request, Pemesanan $pemesanan)
    {
        $validated = $request->validate([
            'status_pemesanan' => 'required|string',
        ]);

        $pemesanan->update([
            'status_pemesanan' => $validated['status_pemesanan']
        ]);

        // Nanti di sini Anda bisa tambahkan notifikasi email ke pelanggan

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }
}