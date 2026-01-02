<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    use HasFactory;

    protected $table = 'pesanan';

    protected $fillable = [
        'kode_pesanan',
        'user_id',
        'menu_id',
        'jumlah',
        'total_harga',
        'catatan',
        'tanggal_pengambilan',
        'status',
        // KOLOM BARU YANG WAJIB ADA:
        'no_hp',
        'metode_pengiriman',
        'alamat_pengiriman', // Jangan pakai 'alamat_pengantaran'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }
    
    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class);
    }
}