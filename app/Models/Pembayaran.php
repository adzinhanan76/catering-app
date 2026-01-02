<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    // TAMBAHKAN INI
    protected $table = 'pembayaran';

    protected $fillable = [
        'pesanan_id',
        'user_id',             // Added
        'jumlah_bayar',
        'bank_asal',           // Added
        'nama_pengirim',       // Added
        'bukti_transfer',      // Added
        'status',              // Added
        'tanggal_bayar',       // Added
        'jenis',               // Added
        // Legacy/Alternative names (kept just in case)
        'metode_pembayaran',
        'total_pesanan',
        // 'sisa_pembayaran',
        // 'tanggal_pembayaran',
        // 'bukti_pembayaran',
        // 'status_pembayaran',
    ];

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class);
    }
    // Di dalam class Pesanan extends Model ...

public function pembayaran()
{
    // Hubungan: 1 Pesanan bisa punya BANYAK Pembayaran (misal: DP dulu, baru Pelunasan)
    return $this->hasMany(Pembayaran::class);
}

public function user()
{
    return $this->belongsTo(User::class);
}

public function menu()
{
    return $this->belongsTo(Menu::class);
}
}