<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ticket extends Model
{
    use HasFactory;

    protected $table = 'tickets'; 

    /**
     * Pastikan user_id dan harga masuk dalam fillable.
     */
    protected $fillable = [
        'user_id',
        'nama_penumpang', 
        'nomor_kereta',
        'stasiun_asal',
        'stasiun_tujuan',
        'tanggal_berangkat',
        'harga'
    ]; 

    /**
     * Casts sangat penting agar harga selalu terbaca sebagai angka (integer)
     * dan tanggal sebagai objek Carbon.
     */
    protected $casts = [
        'tanggal_berangkat' => 'date',
        'harga' => 'integer',
        'user_id' => 'integer',
    ];

    /**
     * Relasi: Tiket ini dimiliki oleh satu User.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}