@extends('customer.layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            
            {{-- Tombol Kembali --}}
            <a href="{{ route('customer.pesanan.show', $pesanan->id) }}" class="btn btn-outline-secondary mb-3 rounded-pill px-4">
                <i class="fas fa-arrow-left me-2"></i> Kembali
            </a>

            {{-- KARTU UTAMA --}}
            <div class="card shadow border-0 rounded-4 overflow-hidden">
                
                {{-- HEADER MERAH (Agar sesuai tema MbokCatering) --}}
                <div class="card-header bg-danger text-white py-4 text-center">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-wallet me-2"></i> Form Pembayaran</h5>
                    <p class="mb-0 small opacity-75">Order ID: {{ $pesanan->kode_pesanan }}</p>
                </div>

                <div class="card-body p-4 p-md-5">
                    
                    {{-- UTAMA: TAMPILKAN ERROR VALIDASI --}}
                    @if ($errors->any())
                        <div class="alert alert-danger mb-4 rounded-3">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li><i class="fas fa-exclamation-circle me-2"></i> {{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger mb-4 rounded-3">
                            <i class="fas fa-exclamation-triangle me-2"></i> {{ session('error') }}
                        </div>
                    @endif

                    {{-- 1. INFORMASI REKENING (Posisi di Atas) --}}
                    <div class="mb-5">
                        <div class="text-center mb-3">
                            <h6 class="fw-bold text-muted">Silakan transfer ke rekening berikut:</h6>
                        </div>

                        <div class="row g-3">
                            {{-- Bank BCA --}}
                            <div class="col-md-6">
                                <div class="border rounded-3 p-3 d-flex align-items-center justify-content-between bg-light">
                                    <div>
                                        <div class="small fw-bold text-primary"><i class="fas fa-university me-1"></i> BANK BCA</div>
                                        <div class="fs-5 fw-bold text-dark" id="rek-bca">1234 5678 90</div>
                                        <div class="small text-muted">a.n Catering Makmur</div>
                                    </div>
                                    <button class="btn btn-sm btn-outline-primary rounded-circle" onclick="copyText('1234567890')" title="Salin">
                                        <i class="fas fa-copy"></i>
                                    </button>
                                </div>
                            </div>

                            {{-- E-Wallet --}}
                            <div class="col-md-6">
                                <div class="border rounded-3 p-3 d-flex align-items-center justify-content-between bg-light">
                                    <div>
                                        <div class="small fw-bold text-success"><i class="fas fa-mobile-alt me-1"></i> DANA / OVO</div>
                                        <div class="fs-5 fw-bold text-dark" id="rek-ewallet">0812 3456 7890</div>
                                        <div class="small text-muted">a.n Catering Makmur</div>
                                    </div>
                                    <button class="btn btn-sm btn-outline-success rounded-circle" onclick="copyText('081234567890')" title="Salin">
                                        <i class="fas fa-copy"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-warning mt-3 mb-0 d-flex align-items-center p-2 rounded-3">
                            <i class="fas fa-exclamation-triangle me-2 text-warning fs-5"></i>
                            <small class="text-dark">Penting: Pastikan nominal transfer sesuai hingga 3 digit terakhir.</small>
                        </div>
                    </div>

                    <hr class="my-4 opacity-25">

                    {{-- 2. INFO TAGIHAN & FORM --}}
                    
                    {{-- Alert Status Tagihan --}}
                    <div class="alert {{ $isPelunasan ? 'alert-warning' : 'alert-info' }} d-flex justify-content-between align-items-center border-0 rounded-3 mb-4 p-3">
                        <div>
                            <small class="text-uppercase fw-bold opacity-75">
                                {{ $isPelunasan ? 'Sisa Tagihan (Pelunasan)' : 'Total Tagihan Pesanan' }}
                            </small>
                            <h3 class="mb-0 fw-bold text-dark">Rp {{ number_format($sisaTagihan, 0, ',', '.') }}</h3>
                        </div>
                        @if(!$isPelunasan)
                            <span class="badge bg-white text-primary border px-3 py-2 rounded-pill">Tagihan Baru</span>
                        @endif
                    </div>

                    <form action="{{ route('customer.pembayaran.store', $pesanan->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        {{-- Opsi Pembayaran (Logic JS Anda diterapkan di sini) --}}
                        <div class="mb-4">
                            <label class="form-label fw-bold">Pilih Metode Pembayaran</label>
                            
                            @if($isPelunasan)
                                {{-- Mode Pelunasan: Otomatis Full --}}
                                <input type="hidden" name="jenis_pembayaran" value="pelunasan">
                                <div class="p-3 border rounded bg-light text-center">
                                    <span class="fw-bold text-success"><i class="fas fa-check-circle me-2"></i>Pelunasan Sisa Tagihan</span>
                                </div>
                            @else
                                {{-- Mode Baru: Bisa Pilih DP/Full --}}
                                <div class="row g-3">
                                    <div class="col-6">
                                        <input type="radio" class="btn-check" name="jenis_pembayaran" id="optFull" value="full" checked onclick="setFull()">
                                        <label class="btn btn-outline-danger w-100 py-3 rounded-3 fw-bold" for="optFull">
                                            Bayar Lunas (100%)
                                        </label>
                                    </div>
                                    <div class="col-6">
                                        <input type="radio" class="btn-check" name="jenis_pembayaran" id="optDP" value="dp" onclick="setDP()">
                                        <label class="btn btn-outline-danger w-100 py-3 rounded-3 fw-bold" for="optDP">
                                            Bayar DP (Min 50%)
                                        </label>
                                    </div>
                                </div>
                            @endif
                        </div>

                        {{-- Input Nominal (Terhubung ke Script) --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nominal yang Ditransfer</label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-light">Rp</span>
                                <input type="number" name="jumlah_bayar" id="inputJumlah" class="form-control fw-bold" 
                                       value="{{ $sisaTagihan }}" 
                                       {{ $isPelunasan ? 'readonly' : 'readonly' }}> 
                            </div>
                            @error('jumlah_bayar')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                            <small class="text-muted d-block mt-1" id="infoText">Pembayaran penuh sesuai tagihan.</small>
                        </div>

                        {{-- Data Bank --}}
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Bank Asal</label>
                                <select name="bank_asal" class="form-select form-select-lg" required>
                                    <option value="">-- Pilih Bank --</option>
                                    <option value="BCA">BCA</option>
                                    <option value="BRI">BRI</option>
                                    <option value="Mandiri">Mandiri</option>
                                    <option value="E-Wallet">E-Wallet (Dana/OVO)</option>
                                    <option value="Lainnya">Lainnya</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                                @error('bank_asal')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Nama Pengirim</label>
                                <input type="text" name="nama_pengirim" class="form-control form-control-lg @error('nama_pengirim') is-invalid @enderror" placeholder="Sesuai rekening Anda" value="{{ old('nama_pengirim') }}" required>
                                @error('nama_pengirim')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Upload Bukti --}}
                        <div class="mb-4">
                            <label class="form-label fw-bold">Upload Bukti Transfer</label>
                            <input type="file" name="bukti_transfer" class="form-control form-control-lg @error('bukti_transfer') is-invalid @enderror" accept="image/*" required>
                            <div class="form-text">Format: JPG, PNG. Maksimal 5MB.</div>
                            @error('bukti_transfer')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-danger w-100 fw-bold py-3 fs-5 rounded-3 shadow-sm">
                            <i class="fas fa-paper-plane me-2"></i> Kirim Bukti Pembayaran
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- JAVASCRIPT LOGIC (Gabungan Logic Anda) --}}
<script>
    const totalTagihan = {{ $sisaTagihan }};
    const inputJumlah = document.getElementById('inputJumlah');
    const infoText = document.getElementById('infoText');

    function setFull() {
        // Mode Lunas: Kunci input di harga total
        inputJumlah.value = totalTagihan;
        inputJumlah.setAttribute('readonly', true);
        infoText.innerText = "Pembayaran penuh sesuai tagihan.";
        infoText.className = "text-success small mt-1";
    }

    function setDP() {
        // Mode DP: Buka kunci, set min 50%
        let minDP = totalTagihan * 0.5;
        inputJumlah.value = minDP;
        inputJumlah.removeAttribute('readonly');
        inputJumlah.setAttribute('min', minDP);
        inputJumlah.setAttribute('max', totalTagihan);
        
        // Format Rupiah untuk info text
        let formattedMinDP = new Intl.NumberFormat('id-ID').format(minDP);
        infoText.innerText = "Masukkan nominal DP (Minimal Rp " + formattedMinDP + ")";
        infoText.className = "text-danger fw-bold small mt-1";
    }

    function copyText(text) {
        navigator.clipboard.writeText(text);
        alert('Nomor rekening berhasil disalin!');
    }
</script>
@endsection