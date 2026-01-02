<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PembayaranController extends Controller
{
    // Halaman Form Pembayaran
    public function create($id)
    {
        $pesanan = Pesanan::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        
        // Cek pembayaran sebelumnya
        $totalSudahBayar = Pembayaran::where('pesanan_id', $pesanan->id)
                                     ->where('status', '!=', 'ditolak')
                                     ->sum('jumlah_bayar');
                                     
        $sisaTagihan = $pesanan->total_harga - $totalSudahBayar;
        $isPelunasan = ($sisaTagihan < $pesanan->total_harga);

        if ($sisaTagihan <= 0) {
            return redirect()->route('customer.pesanan.show', $id)
                             ->with('success', 'Pesanan ini sudah lunas sepenuhnya.');
        }

        return view('customer.pembayaran.create', compact('pesanan', 'sisaTagihan', 'isPelunasan'));
    }

    // PROSES SIMPAN (STORE)
    public function store(Request $request, $id)
    {
        // 1. Validasi
        $request->validate([
            'jumlah_bayar'   => 'required|numeric|min:10000',
            'bank_asal'      => 'required|string',
            'nama_pengirim'  => 'required|string',
            'bukti_transfer' => 'required|image|mimes:jpeg,png,jpg|max:5120', // Max 5MB
        ]);

        $pesanan = Pesanan::findOrFail($id);

        try {
            // 2. Upload Gambar
            if ($request->hasFile('bukti_transfer')) {
                // Simpan ke storage/app/public/bukti_pembayaran
                $path = $request->file('bukti_transfer')->store('bukti_pembayaran', 'public');
            } else {
                return back()->with('error', 'File bukti transfer wajib diupload!');
            }

            // 3. Simpan ke Database
            Pembayaran::create([
                'pesanan_id'     => $pesanan->id,
                'user_id'        => Auth::id(),
                'jumlah_bayar'   => $request->jumlah_bayar,
                'bank_asal'      => $request->bank_asal,
                'nama_pengirim'  => $request->nama_pengirim,
                'bukti_transfer' => $path, 
                'status'         => 'menunggu_verifikasi',
                'tanggal_bayar'  => now(),
                'jenis'          => $request->jenis_pembayaran ?? 'dp',
            ]);

            // 4. Hitung Status Pelunasan untuk Popup
            $totalBayar = Pembayaran::where('pesanan_id', $pesanan->id)
                                    ->where('status', '!=', 'ditolak')
                                    ->sum('jumlah_bayar');
            
            // Karena create baru saja dijalankan dan transaksi belum di-commit/selesai di query di atas
            // (Note: Pembayaran::create sudah insert ke DB, jadi harusnya terhitung. 
            // Namun untuk memastikan realtime, kita ambil ulang atau hitung manual jika pakai transaction.
            // Di Laravel default auto-commit, jadi query ulang aman).
            
            $sisaTagihan = $pesanan->total_harga - $totalBayar;
            $statusLunas = ($sisaTagihan <= 0) ? 'LUNAS' : 'BELUM LUNAS';

            return redirect()->route('customer.pesanan.show', $id)
                             ->with('payment_popup', true)
                             ->with('payment_status', $statusLunas)
                             ->with('sisa_tagihan', $sisaTagihan)
                             ->with('success', 'Bukti pembayaran berhasil dikirim!');

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

    // ADMIN METHODS
    public function indexAdmin()
    {
        $pembayaran = Pembayaran::with(['pesanan.user'])->orderBy('created_at', 'desc')->get();
        return view('admin.pembayaran.index', compact('pembayaran'));
    }

    public function show($id)
    {
        $pembayaran = Pembayaran::with(['pesanan.user'])->findOrFail($id);
        return view('admin.pembayaran.show', compact('pembayaran'));
    }

    public function verifikasi($id)
    {
        $pembayaran = Pembayaran::findOrFail($id);
        $pembayaran->update(['status' => 'verified']);

        return redirect()->route('admin.pembayaran.index')->with('success', 'Pembayaran berhasil diverifikasi.');
    }

    public function tolak($id)
    {
        $pembayaran = Pembayaran::findOrFail($id);
        $pembayaran->update(['status' => 'ditolak']);

        return redirect()->route('admin.pembayaran.index')->with('success', 'Pembayaran berhasil ditolak.');
    }

    public function destroy($id)
    {
        $pembayaran = Pembayaran::findOrFail($id);
        $pembayaran->delete();

        return redirect()->route('admin.pembayaran.index')->with('success', 'Pembayaran berhasil dihapus.');
    }
}
