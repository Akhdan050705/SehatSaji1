<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\KategoriArtikel;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $kategoris = KategoriArtikel::all();
        $query = Artikel::with('kategori');

        // 1. Logika untuk filter pencarian
        if ($request->filled('search')) {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }

        // 2. Logika untuk filter kategori
        if ($request->filled('kategori')) {
            $query->whereHas('kategori', function ($q) use ($request) {
                $q->where('slug', $request->kategori);
            });
        }

        $artikels = $query->latest()->paginate(5);

        return view('user.blog.index', compact('artikels', 'kategoris'));
    }
    public function show(Artikel $artikel)
    {
        // Laravel akan otomatis mengirim artikel yang cocok dengan slug dari URL
        // Kita juga ambil kategori untuk sidebar
        $kategoris = KategoriArtikel::all();

        return view('user.blog.show', compact('artikel', 'kategoris'));
    }
}