<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang digunakan oleh model ini.
     *
     * @var string
     */
    protected $table = 'conversations';

    /**
     * Atribut yang dapat diisi secara massal.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'admin_id',
    ];

    /**
     * Sebuah percakapan memiliki BANYAK pesan.
     * Mendefinisikan relasi one-to-many ke model Message.
     */
    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    /**
     * Sebuah percakapan dimiliki oleh SATU pelanggan (user).
     * Mendefinisikan relasi one-to-one ke model Pelanggan.
     */
    public function user()
    {
        // Ganti App\Models\Pelanggan::class jika model Pelanggan Anda ada di namespace lain
        return $this->belongsTo(Pelanggan::class, 'user_id');
    }

    /**
     * Sebuah percakapan ditangani oleh SATU admin.
     * Mendefinisikan relasi one-to-one ke model User (untuk admin).
     */
    public function admin()
    {
        // Ganti App\Models\User::class jika model Admin Anda berbeda
        return $this->belongsTo(User::class, 'admin_id');
    }
}