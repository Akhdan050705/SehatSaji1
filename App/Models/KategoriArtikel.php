<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriArtikel extends Model
{
    use HasFactory;
    protected $table = 'kategori_artikel';
    protected $fillable = ['nama_kategori', 'slug'];

    public function artikels()
    {
        return $this->hasMany(Artikel::class, 'id_kategori_artikel');
    }
}