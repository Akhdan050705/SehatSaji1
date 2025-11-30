<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use App\Models\Pelanggan;
use App\Models\Produk;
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
        $request->validate([
            'pelanggan_id' => 'required|exists:pelanggan,id',
            'wisata_id' => 'required|exists:produk,id_produk',
            'created_at' => 'required|date',
            'jumlah_tiket' => 'required|integer|min:1',
            'total_harga' => 'required|numeric',
            'status_pemesanan' => 'required|string',
        ]);

        $data = $request->all();
        $data['kode_booking'] = 'BOOK-' . now()->format('Ymd') . strtoupper(uniqid());

        Pemesanan::create($data);

        return redirect()->route('pemesanan.index')->with('success', 'Pemesanan baru berhasil ditambahkan.');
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