<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Menu;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    // ==========================================
    // DASHBOARD ADMIN
    // ==========================================
    public function adminDashboard()
    {
        // Statistik Utama
        $totalPesanan = Pesanan::count();
        $pendapatanHariIni = Pesanan::whereDate('created_at', Carbon::today())->sum('total_harga');
        
        // Perbaikan: Menggunakan 'status' bukan 'status_ketersediaan'
        $menuTersedia = Menu::where('status', 'tersedia')->count(); 

        // Pesanan Terbaru (5 data terakhir)
        $pesananTerbaru = Pesanan::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact('totalPesanan', 'pendapatanHariIni', 'menuTersedia', 'pesananTerbaru'));
    }

    // ==========================================
    // DASHBOARD CUSTOMER
    // ==========================================
    public function customerDashboard()
    {
        $userId = Auth::id();

        // 1. Total Pesanan Saya
        $totalPesanan = Pesanan::where('user_id', $userId)->count();

        // 2. Pesanan Aktif (Pending / Diproses / Dikirim)
        // PERBAIKAN: Mengganti 'status_pesanan' menjadi 'status'
        $pesananAktif = Pesanan::where('user_id', $userId)
                                ->whereIn('status', ['pending', 'diproses', 'dikirim']) 
                                ->count();

        // 3. Total Pengeluaran (Hanya yang statusnya selesai)
        // PERBAIKAN: Mengganti 'status_pesanan' menjadi 'status'
        $totalPengeluaran = Pesanan::where('user_id', $userId)
                                   ->where('status', 'selesai')
                                   ->sum('total_harga');

        // 4. Riwayat Pesanan Terakhir
        $riwayatPesanan = Pesanan::where('user_id', $userId)
                                 ->with('menu') // Load relasi menu agar nama menu muncul
                                 ->latest()
                                 ->take(5)
                                 ->get();

        return view('customer.dashboard', compact('totalPesanan', 'pesananAktif', 'totalPengeluaran', 'riwayatPesanan'));
    }
}