<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MbokCatering - Cita Rasa Autentik, Sajian Modern')</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #d32f2f;
            --secondary-color: #388e3c;
            --accent-color: #ffa000;
            --bg-light: #f8f9fa;
            --bg-medium: #e9ecef;
            --text-dark: #212529;
            --text-light: #f8f9fa;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            color: var(--text-dark);
            /* Penting untuk ScrollSpy */
            position: relative; 
        }
        
        .navbar-brand {
            font-weight: 700;
            color: var(--primary-color) !important;
        }
        
        .nav-link {
            font-weight: 500;
            transition: color 0.3s ease;
        }
        
        /* Class khusus untuk menu aktif */
        .nav-link.active-menu {
            color: var(--primary-color) !important;
            font-weight: 700 !important;
        }
        
        /* Styling tambahan (sama seperti sebelumnya) */
        .hero-section { background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1504674900247-0877df9cc836?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80'); background-size: cover; background-position: center; color: white; padding: 150px 0; text-align: center; }
        .section-title { font-size: 2.5rem; font-weight: 700; color: var(--primary-color); margin-bottom: 2rem; }
        .category-card { background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1); transition: transform 0.3s; }
        .category-card:hover { transform: translateY(-10px); }
        .category-card .img-wrapper { height: 250px; overflow: hidden; }
        .category-card img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s; }
        .category-card:hover img { transform: scale(1.1); }
        .btn-primary-custom { background-color: var(--primary-color); border-color: var(--primary-color); color: white; padding: 12px 30px; font-weight: 600; border-radius: 30px; transition: all 0.3s; }
        .btn-primary-custom:hover { background-color: #b71c1c; border-color: #b71c1c; transform: translateY(-3px); box-shadow: 0 5px 15px rgba(211, 47, 47, 0.3); }
        .btn-outline-primary-custom { border: 2px solid var(--primary-color); color: var(--primary-color); padding: 10px 25px; font-weight: 600; border-radius: 30px; transition: all 0.3s; }
        .btn-outline-primary-custom:hover { background-color: var(--primary-color); color: white; transform: translateY(-3px); box-shadow: 0 5px 15px rgba(211, 47, 47, 0.3); }
        .cta-banner { background: linear-gradient(135deg, var(--primary-color) 0%, var(--accent-color) 100%); color: white; padding: 80px 0; text-align: center; }
        .footer { background-color: var(--text-dark); color: var(--text-light); padding: 60px 0 30px; }
        .footer a { color: var(--text-light); text-decoration: none; transition: color 0.3s; }
        .footer a:hover { color: var(--accent-color); }
        .social-icons a { font-size: 1.5rem; margin-right: 15px; }
        .whatsapp-float { position: fixed; bottom: 30px; right: 30px; background-color: #25D366; color: white; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2rem; box-shadow: 0 5px 15px rgba(37, 211, 102, 0.3); z-index: 1000; transition: all 0.3s; }
        .whatsapp-float:hover { background-color: #128C7E; transform: scale(1.1); }
        .menu-card { border: none; border-radius: 15px; overflow: hidden; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1); transition: transform 0.3s; height: 100%; }
        .menu-card:hover { transform: translateY(-10px); }
        .menu-card img { height: 200px; object-fit: cover; }
        .menu-price { color: var(--primary-color); font-weight: 700; font-size: 1.2rem; }
    </style>
    
    @stack('styles')
</head>
<body>
    <header class="fixed-top bg-white shadow-sm">
        <nav class="navbar navbar-expand-lg navbar-light bg-white">
            <div class="container">
                <a class="navbar-brand fs-3" href="{{ route('customer.dashboard') }}">
                    <i class="fas fa-utensils me-2"></i>MbokCatering
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto align-items-center">
                        <li class="nav-item">
                            <a id="nav-home" 
                               class="nav-link {{ request()->routeIs('customer.dashboard') ? 'active-menu' : '' }}" 
                               href="{{ route('customer.dashboard') }}">
                                <i class="fas fa-home me-1"></i> Beranda
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a id="nav-about" class="nav-link" 
                               href="{{ request()->routeIs('customer.dashboard') ? '#about' : route('customer.dashboard') . '#about' }}">
                                <i class="fas fa-info-circle me-1"></i> Tentang Kami
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a id="nav-menu" 
                               class="nav-link {{ request()->routeIs('customer.menu.*') ? 'active-menu' : '' }}" 
                               href="{{ route('customer.menu.index') }}">
                                <i class="fas fa-utensils me-1"></i> Menu
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a id="nav-pesanan" 
                               class="nav-link {{ request()->routeIs('customer.pesanan.*') ? 'active-menu' : '' }}" 
                               href="{{ route('customer.pesanan.index') }}">
                                <i class="fas fa-shopping-cart me-1"></i> Pesanan Saya
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a id="nav-contact" class="nav-link" 
                               href="{{ request()->routeIs('customer.dashboard') ? '#contact' : route('customer.dashboard') . '#contact' }}">
                                <i class="fas fa-envelope me-1"></i> Kontak
                            </a>
                        </li>
                        
                        @auth
                        <li class="nav-item dropdown ms-lg-3">
                            <a class="nav-link dropdown-toggle btn btn-light rounded-pill px-3" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user me-1"></i> {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow">
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                        @else
                        <li class="nav-item ms-lg-3">
                            <a href="{{ route('login') }}" class="btn btn-outline-danger rounded-pill px-4">Login</a>
                        </li>
                        @endauth
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main style="padding-top: 76px;">
        @yield('content')
    </main>

    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h3 class="h4 mb-3"><i class="fas fa-utensils me-2"></i>MbokCatering</h3>
                    <p class="mb-4">Menghadirkan kelezatan kuliner Nusantara dengan sentuhan modern. Kami berkomitmen menyajikan hidangan berkualitas.</p>
                </div>
                <div class="col-lg-4 mb-4">
                    <h4 class="h5 mb-3">Link Cepat</h4>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="{{ route('customer.dashboard') }}">Beranda</a></li>
                        <li class="mb-2"><a href="{{ route('customer.menu.index') }}">Menu</a></li>
                        <li class="mb-2"><a href="{{ route('customer.pesanan.index') }}">Pesanan Saya</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 mb-4">
                    <h4 class="h5 mb-3">Hubungi Kami</h4>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fab fa-whatsapp me-2"></i> +62 838-9231-3599</li>
                        <li class="mb-2"><i class="fas fa-envelope me-2"></i> info@mbokcatering.com</li>
                    </ul>
                </div>
            </div>
            <hr class="bg-light my-4">
            <div class="text-center">
                <p class="mb-0">&copy; {{ date('Y') }} MbokCatering. Hak Cipta Dilindungi.</p>
            </div>
        </div>
    </footer>

    <a href="https://wa.me/6283892313599" class="whatsapp-float" target="_blank">
        <i class="fab fa-whatsapp"></i>
    </a>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script>
        AOS.init({ duration: 800, once: true });
        
        // --- LOGIKA WARNA MERAH UNTUK LINK SCROLL ---
        document.addEventListener('DOMContentLoaded', function() {
            // Cek apakah kita berada di Dashboard (dengan mengecek keberadaan section #about)
            const isDashboard = document.getElementById('about');

            if (isDashboard) {
                const navHome = document.getElementById('nav-home');
                const navAbout = document.getElementById('nav-about');
                const navContact = document.getElementById('nav-contact');
                const sections = document.querySelectorAll('section');

                // Fungsi untuk update kelas aktif
                function changeActiveNav() {
                    let scrollY = window.scrollY;

                    // Posisi section
                    const aboutSection = document.getElementById('about');
                    const contactSection = document.getElementById('contact');

                    // Reset semua kelas aktif khusus link dalam satu halaman
                    navHome.classList.remove('active-menu');
                    navAbout.classList.remove('active-menu');
                    navContact.classList.remove('active-menu');

                    // Logika Scroll
                    // Jika scroll sudah mencapai kontak
                    if (scrollY >= (contactSection.offsetTop - 150)) {
                        navContact.classList.add('active-menu');
                    } 
                    // Jika scroll sudah mencapai about tapi belum kontak
                    else if (scrollY >= (aboutSection.offsetTop - 150)) {
                        navAbout.classList.add('active-menu');
                    } 
                    // Jika masih di atas (Beranda)
                    else {
                        navHome.classList.add('active-menu');
                    }
                }

                // Jalankan saat di-scroll
                window.addEventListener('scroll', changeActiveNav);
                // Jalankan sekali saat load (agar kalau di-refresh pas di bawah, warnanya benar)
                changeActiveNav();
            }

            // Smooth Scroll Fix
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    const targetId = this.getAttribute('href');
                    if (targetId === '#') return;
                    
                    const targetElement = document.querySelector(targetId);
                    if (targetElement) {
                        e.preventDefault();
                        window.scrollTo({
                            top: targetElement.offsetTop - 80,
                            behavior: 'smooth'
                        });
                        
                        // Opsional: Langsung ubah warna saat diklik agar responsif
                        if(isDashboard) {
                            document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active-menu'));
                            this.classList.add('active-menu');
                        }
                    }
                });
            });
        });
    </script>
    
    @stack('scripts')
</body>
</html>