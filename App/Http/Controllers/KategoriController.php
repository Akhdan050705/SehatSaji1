<?php

namespace App\Http\Controllers;

use App\Models\Kategori; // <-- Jangan lupa import modelnya
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    /**
     * Menampilkan daftar semua kategori. (READ)
     */
    public function index()
    {
        $kategori = Kategori::orderBy('id_kategori', 'desc')->get();
        return view('kategori.index', ['kategori' => $kategori]);
    }

    /**
     * Menampilkan form untuk membuat kategori baru. (CREATE form)
     */
    public function create()
    {
        return view('kategori.create');
    }

    /**
     * Menyimpan kategori baru ke database. (CREATE logic)
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama_kategori' => 'required|string|max:255',
        ]);

        // Simpan ke database
        Kategori::create([
            'nama_kategori' => $request->nama_kategori,
        ]);

        // Arahkan kembali ke halaman daftar kategori dengan pesan sukses
        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    /**
     * Menampilkan form untuk mengedit kategori. (UPDATE form)
     */
    public function edit(Kategori $kategori)
    {
        // Laravel secara otomatis akan mencari kategori berdasarkan id dari URL
        return view('kategori.edit', ['kategori' => $kategori]);
    }

    /**
     * Memperbarui data kategori di database. (UPDATE logic)
     */
    public function update(Request $request, Kategori $kategori)
    {
        // Validasi input
        $request->validate([
            'nama_kategori' => 'required|string|max:255',
        ]);

        // Update data
        $kategori->update([
            'nama_kategori' => $request->nama_kategori,
        ]);

        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    /**
     * Menghapus kategori dari database. (DELETE)
     */
    public function destroy(Kategori $kategori)
    {
        $kategori->delete();
        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil dihapus.');
    }
}