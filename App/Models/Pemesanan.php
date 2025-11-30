<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    use HasFactory;

    protected $table = 'pemesanan';
    protected $primaryKey = 'id';

    protected $fillable = [
        'kode_booking',
        'pelanggan_id',
        'wisata_id',
        'created_at',
        'jumlah_tiket',
        'total_harga',
        'status_pemesanan',
    ];

    /**
     * Mendefinisikan relasi "belongsTo" ke model Pelanggan.
     * Satu pemesanan dimiliki oleh satu pelanggan.
     */
    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
    }

    /**
     * Mendefinisikan relasi "belongsTo" ke model Produk.
     * Satu pemesanan merujuk ke satu produk (wisata).
     */
    public function produk()
    {
        // Kita perlu menyebutkan 'id_produk' karena primary key di tabel produk bukan 'id'
        return $this->belongsTo(Produk::class, 'wisata_id', 'id_produk');
    }
    public function pembayaran() 
    { 
        return $this->hasOne(Pembayaran::class, 'id_pemesanan'); 
    }
}