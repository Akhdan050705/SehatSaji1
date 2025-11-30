<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GaleriProduk extends Model
{
    use HasFactory;

    protected $table = 'galeri_produk';

    protected $fillable = [
        'id_produk',
        'path_foto',
    ];

    /**
     * Mendefinisikan relasi "belongsTo" ke model Produk.
     */
    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk');
    }
}