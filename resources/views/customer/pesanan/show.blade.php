@extends('customer.layouts.app') 

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10">

            {{-- 1. BAGIAN NOTIFIKASI (INI YANG BARU DITAMBAHKAN) --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-4 rounded-3" role="alert">
                    <i class="fas fa-check-circle me-2 fs-5 align-middle"></i> 
                    <strong>Berhasil!</strong> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 mb-4 rounded-3" role="alert">
                    <i class="fas fa-exclamation-circle me-2 fs-5 align-middle"></i> 
                    <strong>Gagal!</strong> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            {{-- AKHIR BAGIAN NOTIFIKASI --}}


            {{-- Tombol Kembali --}}
            <a href="{{ route('customer.pesanan.index') }}" class="btn btn-outline-secondary mb-4 rounded-pill px-4">
                <i class="fas fa-arrow-left me-2"></i> Kembali ke Daftar
            </a>

            <div class="row">
                {{-- KOLOM KIRI: Detail Menu & Status --}}
                <div class="col-lg-8">
                    <div class="card shadow-sm border-0 rounded-4 overflow-hidden mb-4">
                        <div class="card-header bg-danger text-white py-3 d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 fw-bold"><i class="fas fa-receipt me-2"></i> Detail Pesanan</h5>
                            <span class="badge bg-white text-danger px-3 py-2 rounded-pill">{{ $pesanan->kode_pesanan }}</span>
                        </div>
                        <div class="card-body p-4">
                            
                            {{-- Info Utama --}}
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <small class="text-muted fw-bold text-uppercase">Menu Pesanan</small>
                                    <h4 class="fw-bold text-dark mt-1">{{ $pesanan->menu->nama_menu }}</h4>
                                    <p class="text-muted mb-0">Jumlah: {{ $pesanan->jumlah }} Porsi</p>
                                </div>
                                <div class="col-md-6 text-md-end mt-3 mt-md-0">
                                    <small class="text-muted fw-bold text-uppercase">Total Tagihan</small>
                                    <h3 class="fw-bold text-danger mt-1">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</h3>
                                    
                                    {{-- Status Pesanan Badge --}}
                                    <div class="mt-2">
                                        @if($pesanan->status == 'pending')
                                            <span class="badge bg-warning text-dark border border-warning">Menunggu Pembayaran</span>
                                        @elseif($pesanan->status == 'diproses')
                                            <span class="badge bg-info text-white">Sedang Diproses Koki</span>
                                        @elseif($pesanan->status == 'dikirim')
                                            <span class="badge bg-primary">Sedang Diantar</span>
                                        @elseif($pesanan->status == 'selesai')
                                            <span class="badge bg-success">Pesanan Selesai</span>
                                        @else
                                            <span class="badge bg-secondary">Dibatalkan</span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <hr class="border-secondary opacity-10">

                            {{-- Detail Pengiriman --}}
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="d-flex">
                                        <div class="me-3 text-secondary"><i class="fas fa-calendar-alt fa-lg"></i></div>
                                        <div>
                                            <h6 class="fw-bold mb-1">Tanggal Acara</h6>
                                            <p class="text-muted mb-0">{{ \Carbon\Carbon::parse($pesanan->tanggal_pengambilan)->format('d F Y') }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex">
                                        <div class="me-3 text-secondary"><i class="fas fa-truck fa-lg"></i></div>
                                        <div>
                                            <h6 class="fw-bold mb-1">Metode Pengiriman</h6>
                                            <p class="text-muted mb-0">
                                                {{ $pesanan->metode_pengiriman == 'diantar' ? 'Diantar Kurir' : 'Ambil Sendiri' }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="d-flex">
                                        <div class="me-3 text-secondary"><i class="fas fa-map-marker-alt fa-lg"></i></div>
                                        <div>
                                            <h6 class="fw-bold mb-1">Alamat / Lokasi</h6>
                                            <p class="text-muted mb-0">{{ $pesanan->alamat_pengiriman ?? '-' }}</p>
                                        </div>
                                    </div>
                                </div>
                                @if($pesanan->catatan)
                                <div class="col-12">
                                    <div class="alert alert-light border border-dashed d-flex align-items-start mt-2">
                                        <i class="fas fa-sticky-note text-warning me-2 mt-1"></i>
                                        <div>
                                            <strong>Catatan Khusus:</strong><br>
                                            {{ $pesanan->catatan }}
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>

                        </div>
                    </div>
                    
                    {{-- TABEL RIWAYAT PEMBAYARAN --}}
                    <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
                        <div class="card-header bg-white py-3 border-bottom">
                            <h6 class="mb-0 fw-bold text-dark">Riwayat Pembayaran Anda</h6>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light text-secondary small text-uppercase">
                                    <tr>
                                        <th class="ps-4">Tanggal</th>
                                        <th>Jenis</th>
                                        <th>Jumlah</th>
                                        <th>Bank</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($pesanan->pembayaran as $bayar)
                                    <tr>
                                        <td class="ps-4 text-muted small">
                                            {{ \Carbon\Carbon::parse($bayar->tanggal_bayar)->format('d/m/Y H:i') }}
                                        </td>
                                        <td>
                                            @if($bayar->jenis == 'dp') <span class="badge bg-info bg-opacity-10 text-info border border-info">DP</span>
                                            @elseif($bayar->jenis == 'pelunasan') <span class="badge bg-success bg-opacity-10 text-success border border-success">Pelunasan</span>
                                            @else <span class="badge bg-primary bg-opacity-10 text-primary border border-primary">Full Payment</span>
                                            @endif
                                        </td>
                                        <td class="fw-bold">Rp {{ number_format($bayar->jumlah_bayar, 0, ',', '.') }}</td>
                                        <td class="small">{{ $bayar->bank_asal }}</td>
                                        <td>
                                            @if($bayar->status == 'menunggu_verifikasi')
                                                <span class="badge bg-warning text-dark"><i class="fas fa-clock me-1"></i> Cek Admin</span>
                                            @elseif($bayar->status == 'diterima')
                                                <span class="badge bg-success"><i class="fas fa-check me-1"></i> Diterima</span>
                                            @else
                                                <span class="badge bg-danger"><i class="fas fa-times me-1"></i> Ditolak</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">
                                            Belum ada pembayaran yang dilakukan.
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- KOLOM KANAN: Tagihan & Aksi --}}
                <div class="col-lg-4 mt-4 mt-lg-0">
                    
                    @php
                        // Hitung sisa tagihan di View
                        $sudahBayar = $pesanan->pembayaran->where('status', '!=', 'ditolak')->sum('jumlah_bayar');
                        $sisaTagihan = $pesanan->total_harga - $sudahBayar;
                        $progress = ($sudahBayar / $pesanan->total_harga) * 100;
                    @endphp

                    <div class="card shadow-sm border-0 rounded-4">
                        <div class="card-body p-4">
                            <h6 class="fw-bold text-muted text-uppercase mb-3">Status Tagihan</h6>
                            
                            {{-- Progress Bar Pembayaran --}}
                            <div class="progress mb-3" style="height: 10px;">
                                <div class="progress-bar {{ $sisaTagihan <= 0 ? 'bg-success' : 'bg-warning' }}" 
                                     role="progressbar" 
                                     style="width: {{ $progress }}%">
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Sudah Dibayar</span>
                                <span class="fw-bold text-success">Rp {{ number_format($sudahBayar, 0, ',', '.') }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-4">
                                <span class="text-muted">Sisa Kekurangan</span>
                                <span class="fw-bold text-danger">Rp {{ number_format($sisaTagihan < 0 ? 0 : $sisaTagihan, 0, ',', '.') }}</span>
                            </div>

                            {{-- TOMBOL AKSI --}}
                            <div class="d-grid gap-2">
                                @if($sisaTagihan > 0)
                                    @if($pesanan->status != 'dibatalkan' && $pesanan->status != 'selesai')
                                        {{-- Tombol Bayar --}}
                                        <a href="{{ route('customer.pembayaran.create', $pesanan->id) }}" class="btn btn-danger btn-lg fw-bold shadow-sm">
                                            <i class="fas fa-wallet me-2"></i> 
                                            {{ $sudahBayar > 0 ? 'Lunasi Sekarang' : 'Bayar Sekarang' }}
                                        </a>
                                        
                                        @if($sudahBayar == 0)
                                            <form action="{{ route('customer.pesanan.cancel', $pesanan->id) }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')">
                                                @csrf @method('PUT')
                                                <button class="btn btn-outline-secondary w-100">Batalkan Pesanan</button>
                                            </form>
                                        @endif
                                    @endif
                                @else
                                    <div class="alert alert-success text-center mb-0">
                                        <i class="fas fa-check-circle fa-2x mb-2"></i><br>
                                        <strong>Lunas!</strong><br>
                                        Terima kasih sudah melunasi pembayaran.
                                    </div>
                                @endif
                            </div>

                            {{-- Kontak Admin --}}
                            <div class="mt-4 pt-3 border-top text-center">
                                <small class="text-muted d-block mb-2">Butuh bantuan pesanan ini?</small>
                                <a href="https://wa.me/6281234567890?text=Halo%20Admin,%20saya%20mau%20tanya%20pesanan%20{{ $pesanan->kode_pesanan }}" target="_blank" class="btn btn-success btn-sm w-100">
                                    <i class="fab fa-whatsapp me-1"></i> Hubungi Admin
                                </a>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        @if(session('payment_popup'))
            let status = "{{ session('payment_status') }}";
            let sisa = {{ session('sisa_tagihan', 0) }};
            
            Swal.fire({
                title: status === 'LUNAS' ? 'STATUS: LUNAS' : 'STATUS: BELUM LUNAS',
                html: `
                    <div class="text-center">
                        <div class="mb-4">
                            ${status === 'LUNAS' 
                                ? '<i class="fas fa-check-circle text-success" style="font-size: 5rem; animation: bounceIn 0.5s;"></i>' 
                                : '<i class="fas fa-hourglass-half text-warning" style="font-size: 5rem; animation: pulse 2s infinite;"></i>'}
                        </div>
                        <h4 class="fw-bold text-dark mb-2">
                            ${status === 'LUNAS' ? 'Pembayaran Lunas!' : 'Bukti Pembayaran Terkirim'}
                        </h4>
                        <p class="text-muted mb-4">{{ session('success') }}</p>
                        
                        ${sisa > 0 
                            ? `<div class="p-3 bg-light rounded-3 border border-warning">
                                    <small class="text-muted d-block text-uppercase fw-bold">Sisa Tagihan Anda</small>
                                    <h3 class="text-danger fw-bold my-1">Rp ${new Intl.NumberFormat('id-ID').format(sisa)}</h3>
                                    <small class="text-warning"><i class="fas fa-exclamation-circle me-1"></i> Mohon selesaikan sebelum H-3</small>
                               </div>`
                            : `<div class="p-3 bg-light rounded-3 border border-success">
                                    <h5 class="text-success fw-bold mb-0"><i class="fas fa-check-double me-2"></i>Semua Tagihan Lunas</h5>
                               </div>`
                        }
                    </div>
                `,
                icon: null, // Custom HTML icon used
                showConfirmButton: true,
                confirmButtonText: 'Lihat Detail Pesanan',
                confirmButtonColor: '#d32f2f',
                background: '#fff',
                backdrop: `rgba(0,0,0,0.5)`,
                customClass: {
                    popup: 'rounded-4 shadow-lg border-0',
                    confirmButton: 'rounded-pill px-5 py-2 fw-bold'
                },
                width: 500,
                padding: '2rem'
            });
        @endif
    });
</script>
<style>
    @keyframes bounceIn {
        0% { transform: scale(0.3); opacity: 0; }
        50% { transform: scale(1.05); opacity: 1; }
        70% { transform: scale(0.9); }
        100% { transform: scale(1); }
    }
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.1); }
        100% { transform: scale(1); }
    }
</style>
@endpush