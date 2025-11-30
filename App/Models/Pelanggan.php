<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; // <-- Ubah ini
use Illuminate\Notifications\Notifiable;

class Pelanggan extends Authenticatable // <-- Ubah ini
{
    use HasFactory, Notifiable;

    protected $table = 'pelanggan';
    protected $primaryKey = 'id'; // Pastikan primary key Anda 'id'

    protected $fillable = [
        'nama_lengkap',
        'email',
        'password',
        'nomor_telepon',
        'alamat',
    ];

    protected $hidden = [
        'password',
    ];

    public function conversation()
    {
        return $this->hasOne(Conversation::class, 'user_id');
    }
}