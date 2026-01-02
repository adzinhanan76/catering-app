@extends('customer.layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                
                {{-- HEADER: Saya ganti jadi putih bersih dengan tulisan merah --}}
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                    <h3 class="fw-bold text-danger">Buat Pesanan Baru</h3>
                    <p class="text-muted">Silakan lengkapi data pesanan Anda di bawah ini</p>
                </div>

                <div class="card-body">
                    
                    {{-- ERROR MESSAGE --}}
                    @if ($errors->any())
                        <div class="alert alert-danger rounded-3">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('customer.pesanan.store') }}" method="POST">
                        @csrf
                        
                        {{-- PILIH MENU --}}
                        <div class="mb-4">
                            <label for="menu_id" class="form-label fw-bold">Pilih Menu</label>
                            <select name="menu_id" id="menu_id" class="form-select" required>
                                <option value="">-- Silakan Pilih Menu --</option>
                                @foreach($menus as $menu)
                                    <option value="{{ $menu->id }}">
                                        {{ $menu->nama_menu }} - Rp {{ number_format($menu->harga, 0, ',', '.') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- ROW: JUMLAH & TANGGAL --}}
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label for="jumlah" class="form-label fw-bold">Jumlah Porsi</label>
                                <input type="number" name="jumlah" class="form-control" min="1" value="1" required>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label for="tanggal_pengambilan" class="form-label fw-bold">Tanggal Acara</label>
                                <input type="date" name="tanggal_pengambilan" class="form-control" required>
                            </div>
                        </div>

                        {{-- NOMOR HP --}}
                        <div class="mb-4">
                            <label for="no_hp" class="form-label fw-bold">Nomor WhatsApp / HP</label>
                            <input type="text" name="no_hp" class="form-control" placeholder="08..." required>
                        </div>

                        {{-- METODE PENGIRIMAN --}}
                        <div class="mb-4">
                            <label class="form-label fw-bold">Metode Pengiriman</label>
                            <select name="metode_pengiriman" id="metode_pengiriman" class="form-select" required>
                                <option value="diantar">Diantar ke Lokasi (Delivery)</option>
                                <option value="ambil_sendiri">Ambil Sendiri (Pick Up)</option>
                            </select>
                        </div>

                        {{-- ALAMAT --}}
                        <div class="mb-4">
                            <label for="alamat_pengiriman" class="form-label fw-bold">Alamat Lengkap (Jika Diantar)</label>
                            <textarea name="alamat_pengiriman" class="form-control" rows="3" placeholder="Alamat lengkap pengantaran..."></textarea>
                        </div>

                        {{-- CATATAN --}}
                        <div class="mb-4">
                            <label for="catatan" class="form-label fw-bold">Catatan Tambahan (Opsional)</label>
                            <textarea name="catatan" class="form-control" rows="2" placeholder="Contoh: Jangan pedas, minta sendok..."></textarea>
                        </div>

                        <hr>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success fw-bold py-3 fs-5">
                                 Lanjut ke Pembayaran <i class="fas fa-arrow-right ms-2"></i>
                                </button>
                            <a href="{{ route('customer.pesanan.index') }}" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection