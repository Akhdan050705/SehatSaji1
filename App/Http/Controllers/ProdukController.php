<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\TipeProduk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class ProdukController extends Controller
{
    /**
     * Menampilkan halaman utama manajemen produk.
     */
    public function index()
    {
        $kategoris = Kategori::all();
        return view('produk.index', compact('kategoris'));
    }

    /**
     * Menyediakan data untuk server-side DataTables.
     */
    public function getProdukData(Request $request)
    {
        $query = Produk::with('kategori', 'galeri');

        // Terapkan filter kategori jika ada
        if ($request->filled('kategori_id')) {
            $query->where('id_kategori', $request->kategori_id);
        }

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('foto', function ($produk) {
                // Ambil foto pertama dari galeri sebagai thumbnail
                if ($produk->galeri->isNotEmpty()) {
                    $url = asset('storage/' . $produk->galeri->first()->path_foto);
                    return '<img src="' . $url . '" alt="Foto Produk" width="80" class="rounded">';
                }
                return '<span class="badge bg-danger">No Image</span>';
            })
            ->addColumn('kategori', function ($produk) {
                return $produk->kategori->nama_kategori ?? 'N/A';
            })
            ->addColumn('harga_formatted', function ($produk) {
                return 'Rp ' . number_format($produk->harga, 0, ',', '.');
            })
            ->addColumn('aksi', function ($produk) {
                $editUrl = route('produk.edit', $produk->id_produk);
                $deleteUrl = route('produk.destroy', $produk->id_produk);
                return '
                    <a href="' . $editUrl . '" class="btn btn-warning btn-sm">Edit</a>
                    <form action="' . $deleteUrl . '" method="POST" class="d-inline" onsubmit="return confirm(\'Anda yakin ingin menghapus produk ini?\')">
                        ' . csrf_field() . '
                        ' . method_field('DELETE') . '
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                ';
            })
            ->rawColumns(['foto', 'aksi'])
            ->make(true);
    }

    /**
     * Menampilkan form untuk membuat produk baru.
     */
    public function create()
    {
        $kategoris = Kategori::all();
        $tipeProduks = TipeProduk::all();
        $customCat = Kategori::where('nama_kategori', 'Personal Customize')->first();
        $customCatId = $customCat ? $customCat->id_kategori : null;

        return view('produk.create', compact('kategoris', 'tipeProduks', 'customCatId'));
    }

    /**
     * Menyimpan produk baru ke database.
     */
    public function store(Request $request)
    {
        // 1. Ambil ID Kategori 'Personal Customize'
        $customCat = Kategori::where('nama_kategori', 'Personal Customize')->first();
        $customCatId = $customCat ? $customCat->id_kategori : null;

        // 2. Tentukan rule validasi
        $rules = [
            'nama'        => 'required|string|max:255',
            'id_kategori' => 'required|exists:kategori,id_kategori',
            'deskripsi'   => 'required|string',
            'harga'       => 'required|numeric',
            'foto'        => 'required|array',
            'foto.*'      => 'image|mimes:jpeg,png,jpg,webp|max:2048',
            'protein'        => 'nullable|string|max:50',
            'kalori'         => 'nullable|string|max:50',
            'lemak'          => 'nullable|string|max:50',
        ];

        // 3. Logika Validasi Kondisional (Gunakan nama 'id_tipe_produk')
        if ($request->id_kategori == $customCatId) {
            $rules['id_tipe_produk'] = 'required|exists:tipe_produk,id';
        } else {
            $rules['id_tipe_produk'] = 'nullable';
        }

        // Jalankan Validasi
        $validated = $request->validate($rules);

        DB::transaction(function () use ($validated, $request) {
            // Simpan ke database dengan nama kolom yang BENAR
            $produk = Produk::create([
                'nama'           => $validated['nama'],
                'id_kategori'    => $validated['id_kategori'],
                // 👇 INI YANG TADINYA SALAH, SEKARANG SUDAH BENAR:
                'id_tipe_produk' => $validated['id_tipe_produk'] ?? null, 
                'deskripsi'      => $validated['deskripsi'],
                'harga'          => $validated['harga'],
                'protein'        => $validated['protein'],
                'kalori'         => $validated['kalori'],
                'lemak'          => $validated['lemak'],
            ]);

            if ($request->hasFile('foto')) {
                foreach ($request->file('foto') as $file) {
                    $path = $file->store('produk-images', 'public');
                    $produk->galeri()->create(['path_foto' => $path]);
                }
            }
        });

        return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    /**
     * Menampilkan form untuk mengedit produk.
     */
    public function edit(Produk $produk)
    {
        $produk->load('galeri'); // Eager load galeri
        $kategoris = Kategori::all();
        return view('produk.edit', compact('produk', 'kategoris'));
    }

    /**
     * Mengupdate produk di database.
     */
    public function update(Request $request, Produk $produk)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'id_kategori' => 'required|exists:kategori,id_kategori',
            'deskripsi' => 'required|string',
            'harga' => 'required|numeric',
            'foto' => 'nullable|array', // Foto tidak wajib saat update
            'foto.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'protein'        => $validated['protein'] ?? null,
            'kalori'         => $validated['kalori'] ?? null,
            'lemak'          => $validated['lemak'] ?? null,
        ]);

        DB::transaction(function () use ($validated, $request, $produk) {
            // 1. Update data produk utama
            $produk->update([
                'nama' => $validated['nama'],
                'id_kategori' => $validated['id_kategori'],
                'deskripsi' => $validated['deskripsi'],
                'harga' => $validated['harga'],
            ]);

            // 2. Jika ada foto baru, upload dan tambahkan ke galeri
            if ($request->hasFile('foto')) {
                foreach ($request->file('foto') as $file) {
                    $path = $file->store('produk-images', 'public');
                    $produk->galeri()->create(['path_foto' => $path]);
                }
            }
        });

        return redirect()->route('produk.index')->with('success', 'Produk berhasil diperbarui.');
    }

    /**
     * Menghapus produk dari database.
     */
    public function destroy(Produk $produk)
    {
        DB::transaction(function () use ($produk) {
            // 1. Hapus semua file fisik dari storage
            foreach ($produk->galeri as $foto) {
                Storage::disk('public')->delete($foto->path_foto);
            }

            // 2. Hapus record dari tabel galeri_produk (dihandle oleh relasi)
            // 3. Hapus produk itu sendiri
            $produk->delete();
        });

        return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus.');
    }
}