@extends('customer.layouts.app')

@section('title', 'MbokCatering - Cita Rasa Autentik, Sajian Modern')

@section('content')
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container" data-aos="fade-up">
            <h1 class="display-4 fw-bold mb-4">Cita Rasa Autentik, Sajian Modern</h1>
            <p class="lead mb-5">Nikmati hidangan tradisional Indonesia dengan sentuhan inovatif dari MbokCatering, untuk setiap momen istimewa Anda.</p>
            <a href="{{ route('customer.menu.index') }}" class="btn btn-primary-custom btn-lg">
                <i class="fas fa-shopping-cart me-2"></i> Pesan Sekarang
            </a>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-5">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0" data-aos="fade-right">
                    <h2 class="section-title">Tentang MbokCatering</h2>
                    <p class="lead">
                        MbokCatering hadir untuk melestarikan kekayaan kuliner Indonesia dengan sentuhan modern dan praktis. 
                        Berawal dari resep turun temurun, kami berinovasi untuk menyajikan hidangan lezat dan berkualitas tinggi.
                    </p>
                    <p>
                        Kami berkomitmen untuk memberikan pengalaman kuliner tak terlupakan untuk berbagai acara, 
                        mulai dari pertemuan keluarga hingga acara korporat besar.
                    </p>
                    <a href="#contact" class="btn btn-outline-primary-custom mt-3">Hubungi Kami</a>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <img src="https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80" 
                         alt="About MbokCatering" class="img-fluid rounded-3 shadow">
                </div>
            </div>
        </div>
    </section>

    <!-- Menu Categories -->
    <section class="py-5 bg-light">
        <div class="container py-5">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="section-title">Kategori Menu Kami</h2>
                <p class="lead">Pilihan lengkap untuk berbagai kebutuhan acara Anda</p>
            </div>
            
            <div class="row g-4">
                @php
                    $categories = [
                        [
                            'name' => 'Nasi Box Komplit',
                            'image' => 'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80',
                            'desc' => 'Pilihan nasi box dengan lauk pauk khas Nusantara yang lezat dan bergizi.',
                            'link' => route('customer.menu.index') . '?kategori=Paket Nasi Kotak'
                        ],
                        [
                            'name' => 'Snack Box',
                            'image' => 'https://images.unsplash.com/photo-1565958011703-44f9829ba187?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80',
                            'desc' => 'Aneka jajanan pasar dan kue modern dalam kemasan box yang praktis.',
                            'link' => route('customer.menu.index') . '?kategori=Paket Snack'
                        ],
                        [
                            'name' => 'Paket Prasmanan',
                            'image' => 'https://images.unsplash.com/photo-1555939594-58d7cb561ad1?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80',
                            'desc' => 'Pilihan hidangan prasmanan untuk kebutuhan acara besar Anda.',
                            'link' => route('customer.menu.index') . '?kategori=Prasmanan'
                        ],
                        [
                            'name' => 'Tumpeng & Nasi Kuning',
                            'image' => 'https://images.unsplash.com/photo-1534422298391-e4f8c172dddb?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80',
                            'desc' => 'Sajian tumpeng dan nasi kuning autentik untuk perayaan spesial.',
                            'link' => route('customer.menu.index') . '?kategori=Tumpeng'
                        ],
                    ];
                @endphp
                
                @foreach($categories as $category)
                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                    <div class="category-card h-100">
                        <div class="img-wrapper">
                            <img src="{{ $category['image'] }}" alt="{{ $category['name'] }}">
                        </div>
                        <div class="p-4">
                            <h5 class="fw-bold mb-3">{{ $category['name'] }}</h5>
                            <p class="text-muted mb-4">{{ $category['desc'] }}</p>
                            <a href="{{ $category['link'] }}" class="btn btn-outline-primary-custom w-100">Lihat Menu</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Featured Menus -->
    <section class="py-5">
        <div class="container py-5">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="section-title">Menu Rekomendasi</h2>
                <p class="lead">Pilihan terbaik dari dapur kami</p>
            </div>
            
            <div class="row g-4">
                @php
                    $featuredMenus = App\Models\Menu::where('status', 'tersedia')
                        ->inRandomOrder()
                        ->take(4)
                        ->get();
                @endphp
                
                @forelse($featuredMenus as $menu)
                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                    <div class="menu-card">
                        <img src="{{ $menu->foto ? asset('storage/' . $menu->foto) : 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80' }}" 
                             class="card-img-top" alt="{{ $menu->nama_menu }}">
                        <div class="card-body">
                            <h5 class="card-title fw-bold">{{ $menu->nama_menu }}</h5>
                            <p class="card-text text-muted">{{ Str::limit($menu->deskripsi, 80) }}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="menu-price">Rp {{ number_format($menu->harga, 0, ',', '.') }}</span>
                                <a href="{{ route('customer.menu.index') }}" class="btn btn-primary-custom btn-sm">
                                    <i class="fas fa-cart-plus me-1"></i> Pesan
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center">
                    <p class="text-muted">Tidak ada menu tersedia saat ini.</p>
                </div>
                @endforelse
            </div>
            
            <div class="text-center mt-5" data-aos="fade-up">
                <a href="{{ route('customer.menu.index') }}" class="btn btn-outline-primary-custom btn-lg">
                    Lihat Semua Menu <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- CTA Banner -->
    <section class="cta-banner">
        <div class="container" data-aos="fade-up">
            <h2 class="display-5 fw-bold mb-4">Siap Menyajikan Hidangan Terbaik untuk Acara Anda!</h2>
            <p class="lead mb-5">Pesan sekarang dan rasakan kemudahan serta kelezatan masakan tradisional modern yang praktis untuk setiap momen spesial Anda.</p>
            <a href="{{ route('customer.menu.index') }}" class="btn btn-light btn-lg px-5 py-3 fw-bold">
                <i class="fas fa-shopping-cart me-2"></i> Pesan Sekarang
            </a>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-5">
        <div class="container py-5">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="section-title">Hubungi Kami</h2>
                <p class="lead">Ada pertanyaan atau ingin konsultasi menu khusus? Hubungi kami!</p>
            </div>
            
            <div class="row g-5">
                <div class="col-lg-6" data-aos="fade-right">
                    <div class="card border-0 shadow h-100">
                        <div class="card-body p-5">
                            <h4 class="mb-4">Informasi Kontak</h4>
                            <ul class="list-unstyled">
                                <li class="mb-3">
                                    <i class="fas fa-map-marker-alt text-primary me-3 fa-lg"></i>
                                    <span>Jl. Wirobrajan No.123, Yogyakarta</span>
                                </li>
                                <li class="mb-3">
                                    <i class="fas fa-phone text-primary me-3 fa-lg"></i>
                                    <span>(021) 1234 5678</span>
                                </li>
                                <li class="mb-3">
                                    <i class="fab fa-whatsapp text-primary me-3 fa-lg"></i>
                                    <a href="https://wa.me/6283892313599" class="text-decoration-none">+62 838-9231-3599</a>
                                </li>
                                <li class="mb-3">
                                    <i class="fas fa-envelope text-primary me-3 fa-lg"></i>
                                    <a href="mailto:info@mbokcatering.com" class="text-decoration-none">info@mbokcatering.com</a>
                                </li>
                                <li>
                                    <i class="fas fa-clock text-primary me-3 fa-lg"></i>
                                    <span>Setiap Hari: 07.00 - 19.00 WIB</span>
                                </li>
                            </ul>
                            
                            <div class="mt-5">
                                <h5 class="mb-3">Ikuti Kami</h5>
                                <div class="social-icons">
                                    <a href="#" class="text-dark me-3"><i class="fab fa-facebook-f fa-2x"></i></a>
                                    <a href="#" class="text-dark me-3"><i class="fab fa-instagram fa-2x"></i></a>
                                    <a href="#" class="text-dark me-3"><i class="fab fa-twitter fa-2x"></i></a>
                                    <a href="#" class="text-dark"><i class="fab fa-tiktok fa-2x"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6" data-aos="fade-left">
                    <div class="card border-0 shadow h-100">
                        <div class="card-body p-5">
                            <h4 class="mb-4">Kirim Pesan</h4>
                            <form id="contactForm">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Nama Lengkap</label>
                                    <input type="text" class="form-control" id="name" required>
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" required>
                                </div>
                                <div class="mb-3">
                                    <label for="phone" class="form-label">Telepon/WhatsApp</label>
                                    <input type="tel" class="form-control" id="phone" required>
                                </div>
                                <div class="mb-3">
                                    <label for="message" class="form-label">Pesan</label>
                                    <textarea class="form-control" id="message" rows="4" required></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary-custom w-100">
                                    <i class="fas fa-paper-plane me-2"></i> Kirim Pesan
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    // Simple contact form submission (you can replace with AJAX)
    document.getElementById('contactForm').addEventListener('submit', function(e) {
        e.preventDefault();
        alert('Terima kasih! Pesan Anda telah dikirim. Kami akan menghubungi Anda segera.');
        this.reset();
    });
</script>
@endpush