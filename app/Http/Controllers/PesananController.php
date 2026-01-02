<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PesananController extends Controller
{
    // ==========================================================
    // BAGIAN 1: KHUSUS CUSTOMER
    // ==========================================================

    public function customerIndex(Request $request)
    {
        $userId = Auth::id();
        
        $statusCounts = [
            'pending' => Pesanan::where('user_id', $userId)->where('status', 'pending')->count(),
            'diproses' => Pesanan::where('user_id', $userId)->where('status', 'diproses')->count(),
            'dikirim' => Pesanan::where('user_id', $userId)->where('status', 'dikirim')->count(),
            'selesai' => Pesanan::where('user_id', $userId)->where('status', 'selesai')->count(),
            'dibatalkan' => Pesanan::where('user_id', $userId)->where('status', 'dibatalkan')->count(),
        ];
        
        $totalPesanan = array_sum($statusCounts);
        
        $query = Pesanan::where('user_id', $userId)->with(['menu']);

        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $pesanan = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('customer.pesanan.index', compact('pesanan', 'totalPesanan', 'statusCounts'));
    }

    public function create(Request $request)
    {
        $menus = Menu::where('status', 'tersedia')->get(); 
        $selectedMenuId = $request->query('menu_id'); 

        return view('customer.pesanan.create', compact('menus', 'selectedMenuId'));
    }

    public function store(Request $request)
{
    // 1. Validasi (Sama seperti sebelumnya)
    $request->validate([
        'menu_id' => 'required|exists:menu,id',
        'jumlah' => 'required|integer|min:1',
        'tanggal_pengambilan' => 'required|date|after_or_equal:today',
        'no_hp' => 'required|string|max:20',
        'metode_pengiriman' => 'required|in:diantar,ambil_sendiri',
        'alamat_pengiriman' => 'nullable|string',
        'catatan' => 'nullable|string|max:500',
    ]);

    try {
        $menu = Menu::findOrFail($request->menu_id);
        $total_harga = $menu->harga * $request->jumlah;

        // Buat Kode Unik
        $kode_pesanan = 'ORD-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));

        // 2. SIMPAN DAN TAMPUNG KE VARIABEL $pesanan
        // Kita pakai variabel $pesanan agar kita bisa ambil ID-nya baris berikutnya
        $pesanan = Pesanan::create([
            'kode_pesanan' => $kode_pesanan,
            'user_id' => Auth::id(),
            'menu_id' => $request->menu_id,
            'jumlah' => $request->jumlah,
            'total_harga' => $total_harga,
            'catatan' => $request->catatan,
            'tanggal_pengambilan' => $request->tanggal_pengambilan,
            'status' => 'pending', 
            'no_hp' => $request->no_hp,
            'metode_pengiriman' => $request->metode_pengiriman,
            'alamat_pengiriman' => $request->alamat_pengiriman,
        ]);

        // 3. REDIRECT LANGSUNG KE HALAMAN PEMBAYARAN
        // Mengarahkan ke route 'customer.pembayaran.create' dengan membawa ID pesanan
        return redirect()->route('customer.pembayaran.create', $pesanan->id)
                         ->with('success', 'Pesanan berhasil dibuat! Silakan pilih metode pembayaran (DP/Lunas).');

    } catch (\Exception $e) {
        return back()->with('error', 'Gagal menyimpan: ' . $e->getMessage())->withInput();
    }
}

    public function cancel($id)
    {
        $pesanan = Pesanan::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        
        if ($pesanan->status == 'pending') {
            $pesanan->update(['status' => 'dibatalkan']);
            return back()->with('success', 'Pesanan berhasil dibatalkan.');
        }
        
        return back()->with('error', 'Pesanan tidak dapat dibatalkan.');
    }

    // ==========================================================
    // BAGIAN 2: KHUSUS ADMIN
    // ==========================================================

    public function indexAdmin()
    {
        $pesanans = Pesanan::with(['user', 'menu'])
                            ->latest()
                            ->paginate(10);

        return view('admin.pesanan.index', compact('pesanans'));
    }

    public function updateStatus(Request $request, $id)
    {
        $pesanan = Pesanan::findOrFail($id);
        
        $request->validate([
            'status' => 'required|in:pending,diproses,dikirim,selesai'
        ]);

        $pesanan->update([
            'status' => $request->status
        ]);

        return redirect()->back()->with('success', 'Status pesanan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $pesanan = Pesanan::findOrFail($id);
        $pesanan->delete();

        return redirect()->back()->with('success', 'Pesanan berhasil dihapus.');
    }

    // ==========================================================
    // BAGIAN 3: UMUM
    // ==========================================================

    public function show($id)
    {
        if (Auth::user()->role == 'admin') {
            $pesanan = Pesanan::with(['menu', 'user', 'pembayaran'])->findOrFail($id);
             return view('customer.pesanan.show', compact('pesanan')); 
        } else {
            $pesanan = Pesanan::with(['menu', 'pembayaran'])->where('id', $id)->where('user_id', Auth::id())->firstOrFail();
            return view('customer.pesanan.show', compact('pesanan'));
        }
    }
}