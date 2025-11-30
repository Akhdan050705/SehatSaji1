<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipeProduk extends Model
{
    use HasFactory;
    protected $table = 'tipe_produk';
    public $timestamps = false; // Karena tabel ini tidak punya created_at/updated_at
}