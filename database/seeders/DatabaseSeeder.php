<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Menu;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Akun ADMIN
        User::create([
            'name' => 'Admin Catering',
            'email' => 'admin@admin.com',
            'password' => Hash::make('password'), // passwordnya: password
            'role' => 'admin',
            'no_hp' => '081234567890',
            'alamat' => 'Kantor Pusat Catering',
        ]);

        // 2. Buat Akun CUSTOMER (Untuk tes order)
        User::create([
            'name' => 'Budi Santoso',
            'email' => 'customer@gmail.com',
            'password' => Hash::make('password'), // passwordnya: password
            'role' => 'customer',
            'no_hp' => '08987654321',
            'alamat' => 'Jl. Mawar No. 10',
        ]);

        // 3. Buat Data MENU (Dummy Data)
        Menu::create([
            'nama_menu' => 'Nasi Goreng Spesial',
            'deskripsi' => 'Nasi goreng dengan telur, ayam suwir, dan kerupuk.',
            'harga' => 25000,
            'kategori' => 'makanan',
            'status' => 'tersedia',
            'foto' => 'default_food.jpg' // Pastikan nanti fitur upload gambar dicek
        ]);

        Menu::create([
            'nama_menu' => 'Ayam Bakar Madu',
            'deskripsi' => 'Ayam bakar dengan olesan madu murni + lalapan.',
            'harga' => 30000,
            'kategori' => 'makanan',
            'status' => 'tersedia',
            'foto' => 'default_food.jpg'
        ]);

        Menu::create([
            'nama_menu' => 'Es Teh Manis Jumbo',
            'deskripsi' => 'Es teh manis segar ukuran besar.',
            'harga' => 5000,
            'kategori' => 'minuman',
            'status' => 'tersedia',
            'foto' => 'default_drink.jpg'
        ]);
        
        Menu::create([
            'nama_menu' => 'Paket Hemat Keluarga',
            'deskripsi' => 'Nasi Liwet, Ayam Goreng 1 Ekor, Tahu Tempe.',
            'harga' => 150000,
            'kategori' => 'paket',
            'status' => 'tersedia',
            'foto' => 'default_paket.jpg'
        ]);
    }
}