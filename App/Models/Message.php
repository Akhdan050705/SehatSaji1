<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang digunakan oleh model ini.
     *
     * @var string
     */
    protected $table = 'messages';

    /**
     * Atribut yang dapat diisi secara massal.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'conversation_id',
        'sender_id',
        'sender_type',
        'body',
    ];

    /**
     * Mendefinisikan relasi "belongsTo" ke model Conversation.
     * Setiap pesan pasti dimiliki oleh satu percakapan.
     */
    public function conversation()
    {
        return $this->belongsTo(Conversation::class);
    }

    /**
     * Mendefinisikan relasi polimorfik "morphTo" untuk pengirim.
     * Artinya, pengirim bisa berupa model Pelanggan atau model Admin.
     */
    public function sender()
    {
        return $this->morphTo();
    }
}