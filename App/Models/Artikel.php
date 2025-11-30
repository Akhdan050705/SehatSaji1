<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Artikel extends Model
{
    use HasFactory;
    protected $table = 'artikel';
    protected $fillable = ['id_kategori_artikel', 'judul', 'slug', 'gambar', 'isi'];

    public function kategori()
    {
        return $this->belongsTo(KategoriArtikel::class, 'id_kategori_artikel');
    }
}