<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PemesananDetail extends Model
{
    use HasFactory;

    // Tambahkan ini agar kita bisa melakukan create() dengan array
    protected $table = 'pemesanan_detail'; // pastikan nama tabel sesuai
    protected $guarded = ['id']; // Semua kolom boleh diisi kecuali ID
}