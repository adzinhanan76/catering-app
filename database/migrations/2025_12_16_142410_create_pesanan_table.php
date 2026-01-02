<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('pesanan', function (Blueprint $table) {
        $table->id();
        $table->string('kode_pesanan')->unique();
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        
        // --- TAMBAHKAN BARIS INI ---
        $table->foreignId('menu_id')->constrained('menu')->onDelete('cascade'); 
        // ---------------------------

        $table->integer('jumlah');
        $table->decimal('total_harga', 10, 2);
        $table->text('catatan')->nullable();
        $table->date('tanggal_pengambilan');
        $table->string('status')->default('pending');
        
        // Pastikan kolom-kolom baru ini juga ada:
        $table->string('no_hp')->nullable(); 
        $table->string('metode_pengiriman')->nullable();
        $table->text('alamat_pengiriman')->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};