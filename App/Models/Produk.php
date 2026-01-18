<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Kategori; // <-- Tambahkan ini untuk kejelasan

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produk';
    protected $primaryKey = 'id_produk';
    
    // Baris "public $timestamps = false;" dihapus agar Laravel mengelola created_at & updated_at

    protected $fillable = [
        'nama', 
        'id_kategori', 
        'id_tipe_produk', 
        'deskripsi', 
        'protein',  // <-- BARU
        'kalori',   // <-- BARU
        'lemak',    // <-- BARU
        'harga' 
    ];

    /**
     * Mendefinisikan relasi "belongsTo" ke model Kategori.
     * Satu produk hanya memiliki satu kategori.
     */
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }
    public function galeri()
    {
        // Argumen kedua adalah foreign key di tabel galeri_produk
        return $this->hasMany(GaleriProduk::class, 'id_produk');
    }
    public function tipe()
    {
        return $this->belongsTo(TipeProduk::class, 'id_tipe_produk', 'id');
    }

}