<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            // Relasi ke pesanan & user
            $table->foreignId('pesanan_id')->constrained('pesanan')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            
            // Info Pengirim
            $table->string('nama_pengirim');
            $table->string('bank_asal');
            $table->decimal('jumlah_bayar', 15, 2);
            
            // Kolom Penting yang tadi error/hilang
            $table->string('jenis')->default('full'); // full, dp, pelunasan
            $table->string('bukti_transfer'); // Path gambar
            $table->string('status')->default('menunggu_verifikasi'); // menunggu, diterima, ditolak

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};