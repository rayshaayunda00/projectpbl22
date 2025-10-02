<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Poppy Suhaimi Craft - Handmade Premium</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --maroon: #8B0000;
            --maroon-light: #A52A2A;
            --maroon-dark: #800020;
            --cream: #FFF5E1;
            --gold: #D4AF37;
            --dark: #3D0000;
            --gray-light: #f8f9fa;
            --gray-medium: #6c757d;
        }
        
        body { 
            font-family: 'Poppins', sans-serif;
            color: var(--dark);
            background-color: #fff;
            overflow-x: hidden;
            position: relative;
        }
        
        /* Navbar Minimalis Modern */
        .navbar {
            padding: 8px 0;
            transition: all 0.3s ease;
            background-color: rgba(255, 255, 255, 0.98) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(139, 0, 0, 0.08);
        }
        
        .navbar.scrolled {
            padding: 5px 0;
            box-shadow: 0 2px 20px rgba(139, 0, 0, 0.08);
        }
        
        .navbar-brand {
            font-weight: 600;
            font-size: 1.3rem;
            display: flex;
            align-items: center;
        }
        
        .navbar-brand span.poppy {
            color: var(--maroon);
        }
        
        .navbar-brand span.craft {
            color: #000;
            font-weight: 400;
        }
        
        .navbar-brand img {
            transition: transform 0.3s ease;
        }
        
        .navbar-brand:hover img {
            transform: scale(1.05);
        }
        
        /* Menu Items Minimalis */
        .navbar-nav .nav-link {
            font-weight: 400;
            margin: 0 4px;
            color: var(--gray-medium) !important;
            transition: all 0.3s ease;
            font-size: 0.9rem;
            padding: 8px 12px;
            border-radius: 6px;
            position: relative;
        }
        
        .navbar-nav .nav-link:hover {
            color: var(--maroon) !important;
            background-color: rgba(139, 0, 0, 0.04);
        }
        
        .navbar-nav .nav-link.active {
            color: var(--maroon) !important;
            font-weight: 500;
        }
        
        .navbar-nav .nav-link.active::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 20px;
            height: 2px;
            background-color: var(--maroon);
            border-radius: 2px;
        }
        
        /* Cart Minimalis */
        .nav-cart {
            color: var(--maroon);
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            transition: all 0.3s ease;
            margin-left: 8px;
            border: 1px solid rgba(139, 0, 0, 0.1);
            background: rgba(139, 0, 0, 0.02);
        }
        
        .nav-cart:hover {
            background-color: rgba(139, 0, 0, 0.08);
            border-color: rgba(139, 0, 0, 0.3);
            transform: translateY(-1px);
        }
        
        .cart-badge {
            position: absolute;
            top: -2px;
            right: -2px;
            background: var(--maroon);
            color: white;
            border-radius: 50%;
            width: 16px;
            height: 16px;
            font-size: 0.65rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 500;
        }
        
        /* Tombol Minimalis Modern */
        .btn-auth-group {
            display: flex;
            gap: 8px;
            margin-left: 12px;
        }
        
        .btn-minimal {
            background: transparent;
            border: 1px solid rgba(139, 0, 0, 0.2);
            color: var(--maroon);
            font-weight: 400;
            padding: 6px 14px;
            transition: all 0.3s ease;
            font-size: 0.85rem;
            border-radius: 6px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        
        .btn-minimal:hover {
            background: rgba(139, 0, 0, 0.05);
            border-color: var(--maroon);
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(139, 0, 0, 0.1);
        }
        
        .btn-minimal-primary {
            background: var(--maroon);
            border: 1px solid var(--maroon);
            color: white;
            font-weight: 400;
            padding: 6px 14px;
            transition: all 0.3s ease;
            font-size: 0.85rem;
            border-radius: 6px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        
        .btn-minimal-primary:hover {
            background: var(--maroon-dark);
            border-color: var(--maroon-dark);
            transform: translateY(-1px);
            color: white;
            box-shadow: 0 2px 8px rgba(139, 0, 0, 0.2);
        }
        
        /* Mobile Toggler Minimalis */
        .navbar-toggler {
            border: none;
            padding: 4px 6px;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .navbar-toggler:focus {
            box-shadow: none;
            outline: none;
        }
        
        .navbar-toggler-icon {
            width: 18px;
            height: 14px;
            position: relative;
            background: none !important;
        }
        
        .navbar-toggler-icon::before,
        .navbar-toggler-icon::after {
            content: '';
            position: absolute;
            left: 0;
            width: 100%;
            height: 2px;
            background-color: var(--maroon);
            transition: all 0.3s ease;
            border-radius: 1px;
        }
        
        .navbar-toggler-icon::before {
            top: 0;
        }
        
        .navbar-toggler-icon::after {
            bottom: 0;
        }
        
        .navbar-toggler-icon span {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            left: 0;
            width: 100%;
            height: 2px;
            background-color: var(--maroon);
            transition: all 0.3s ease;
            border-radius: 1px;
        }
        
        .navbar-toggler[aria-expanded="true"] .navbar-toggler-icon::before {
            transform: rotate(45deg) translate(4px, 4px);
        }
        
        .navbar-toggler[aria-expanded="true"] .navbar-toggler-icon::after {
            transform: rotate(-45deg) translate(4px, -4px);
        }
        
        .navbar-toggler[aria-expanded="true"] .navbar-toggler-icon span {
            opacity: 0;
        }
        
        /* Mobile Menu */
        @media (max-width: 991.98px) {
            .navbar-collapse {
                background: white;
                border-radius: 8px;
                margin-top: 8px;
                padding: 16px;
                box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
                border: 1px solid rgba(139, 0, 0, 0.1);
            }
            
            .navbar-nav .nav-link {
                margin: 2px 0;
                padding: 10px 12px;
            }
            
            .btn-auth-group {
                margin: 8px 0 0 0;
                justify-content: center;
            }
            
            .nav-cart {
                margin: 8px auto;
                width: 40px;
                height: 40px;
            }
        }
        
        /* Footer */
        .footer {
            background: linear-gradient(to bottom, var(--cream) 0%, #faf5ed 100%);
            padding: 60px 0 30px;
            margin-top: 80px;
            position: relative;
        }
        
        .footer:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--maroon), var(--maroon-light));
        }
        
        .footer h5 {
            font-weight: 700;
            margin-bottom: 20px;
            color: var(--maroon-dark);
        }
        
        .footer h5 span.poppy {
            color: var(--maroon);
        }
        
        .footer h5 span.craft {
            color: #000;
        }
        
        .footer h6 {
            font-weight: 600;
            margin-bottom: 15px;
            color: var(--maroon-dark);
        }
        
        .footer p {
            color: #666;
            margin-bottom: 10px;
        }
        
        .footer ul li {
            margin-bottom: 10px;
        }
        
        .footer ul li a {
            color: #666;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-block;
        }
        
        .footer ul li a:hover {
            color: var(--maroon);
            padding-left: 5px;
        }
        
        .social-icons {
            display: flex;
            gap: 15px;
            margin-top: 15px;
        }
        
        .social-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        
        .social-icon:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(139, 0, 0, 0.2);
        }
        
        .social-icon i {
            font-size: 18px;
            color: var(--maroon);
        }
        
        .social-icon.whatsapp:hover {
            background: #25D366;
        }
        
        .social-icon.instagram:hover {
            background: linear-gradient(45deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888);
        }
        
        .social-icon.tiktok:hover {
            background: #000000;
        }
        
        .social-icon.shopee:hover {
            background: #EE4D2D;
        }
        
        .social-icon.website:hover {
            background: var(--maroon);
        }
        
        .social-icon:hover i {
            color: white;
        }
        
        .copyright {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid rgba(139, 0, 0, 0.1);
            color: #777;
        }
        
        /* Contact Links */
        .contact-link {
            color: #666;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .contact-link:hover {
            color: var(--maroon);
        }
        
        /* Scroll to Top Button */
        .scroll-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background-color: var(--maroon);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            cursor: pointer;
            transition: all 0.3s ease;
            opacity: 0;
            visibility: hidden;
            z-index: 1000;
            box-shadow: 0 4px 15px rgba(139, 0, 0, 0.3);
            border: none;
        }
        
        .scroll-to-top.show {
            opacity: 1;
            visibility: visible;
        }
        
        .scroll-to-top:hover {
            background-color: var(--maroon-dark);
            transform: translateY(-3px);
        }
        
        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .animate-fadeInUp {
            animation: fadeInUp 0.8s ease forwards;
        }
    </style>
    @yield('styles')
</head>
<body>
    {{-- Navbar Minimalis Modern --}}
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top" id="mainNavbar">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <img src="{{ asset('storage/images/image.png') }}" 
                     alt="Poppy Suhaimi Craft" 
                     class="rounded-circle me-2" 
                     width="36" height="36">
                <span class="poppy">Poppy Suhaimi</span>
                <span class="craft ms-1">Craft</span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon">
                    <span></span>
                </span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a href="{{ route('home') }}" class="nav-link active" data-page="home">
                            <i class="fas fa-home me-1"></i> Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('product.index') }}" class="nav-link" data-page="product">
                            <i class="fas fa-box me-1"></i> Produk
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link" data-page="review">
                            <i class="fas fa-star me-1"></i> Ulasan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('tentang') }}" class="nav-link" data-page="tentang">
                            <i class="fas fa-info-circle me-1"></i> Tentang
                        </a>
                    </li>
                </ul>
                
               <div class="d-flex align-items-center">
    @auth
        @php
            $cartCount = \App\Models\Cart::where('user_id', auth()->id())->sum('quantity');
        @endphp

        {{-- Keranjang --}}
        <a href="{{ route('cart.index') }}" class="nav-cart position-relative me-2">
            <i class="fas fa-shopping-cart fa-sm"></i>
            @if($cartCount > 0)
                <span class="cart-badge">{{ $cartCount }}</span>
            @endif
        </a>

        {{-- Dropdown User --}}
        <div class="dropdown">
            <button class="btn-minimal dropdown-toggle" data-bs-toggle="dropdown">
                <i class="fas fa-user me-1"></i> {{ Auth::user()->name }}
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li>
                    <a href="{{ route('user.profile') }}" class="dropdown-item">
                        <i class="fas fa-user-cog me-2"></i> Profil Saya
                    </a>
                </li>
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item">
                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    @else
        {{-- Jika belum login --}}
        <a href="{{ route('login') }}" class="nav-cart">
            <i class="fas fa-shopping-cart fa-sm"></i>
        </a>

        <div class="btn-auth-group">
            <a href="{{ route('login') }}" class="btn-minimal">Masuk</a>
            <a href="{{ route('register') }}" class="btn-minimal-primary">Daftar</a>
        </div>
    @endauth
</div>

            </div>
        </div>
    </nav>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 text-red-700 px-4 py-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    {{-- Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="footer bg-light pt-5">
        <div class="container">
            <div class="row text-start align-items-start">
                {{-- Kiri --}}
                <div class="col-md-4 mb-4">
                    <h5><span class="poppy">Poppy Suhaimi</span> <span class="craft">Craft</span></h5>
                    <p>
                        UMKM kerajinan tangan yang menghadirkan produk berkualitas 
                        dengan sentuhan tradisional dan modern.
                    </p>
                    <a href="https://maps.app.goo.gl/oshnNCtYpDSRPQ8a7" 
                       target="_blank" 
                       class="text-decoration-none text-dark">
                        <small>
                            <i class="fas fa-map-marker-alt me-2"></i>
                            Dekat PAUD MUTIARA IV Gurun Laweh, Jl. Gurun Laweh No.8, 
                            RT.04/RW.004, Gurun Laweh Nan XX, Kec. Lubuk Begalung, 
                            Kota Padang, Sumatera Barat 25221
                        </small>
                    </a>
                </div>

                {{-- Tengah --}}
                <div class="col-md-4 mb-4 text-center">
                    <h6 class="fw-bold">Menu</h6>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('home') }}" class="text-decoration-none footer-link" data-page="home"><i class="fas fa-home me-1"></i> Beranda</a></li>
                        <li><a href="{{ route('product.index') }}" class="text-decoration-none footer-link" data-page="product"><i class="fas fa-box me-1"></i> Produk</a></li>
                        <li><a href="#" class="text-decoration-none footer-link" data-page="review"><i class="fas fa-star me-1"></i> Ulasan</a></li>
                        <li><a href="{{ route('tentang') }}" class="text-decoration-none footer-link" data-page="tentang"><i class="fas fa-info-circle me-1"></i> Tentang</a></li>
                    </ul>
                    
                    <div class="mt-4">
                        <h6 class="fw-bold">Jam Operasional</h6>
                        <p class="mb-1">Setiap Hari</p>
                        <p class="mb-0">09:00 - 21:00 WIB</p>
                    </div>
                </div>

                {{-- Kanan --}}
                <div class="col-md-4 mb-4">
                    <h6 class="fw-bold">Kontak & Social Media</h6>
                    <p>
                        <a href="mailto:info@poppycraft.com" class="contact-link">
                            <i class="fas fa-envelope me-2"></i> info@poppycraft.com
                        </a>
                    </p>
                    <p>
                        <a href="tel:+622280437155" class="contact-link">
                            <i class="fas fa-phone me-2"></i> +62 822-8043-7155
                        </a>
                    </p>
                    <p><i class="fas fa-clock me-2"></i> Setiap Hari: 09:00 - 21:00</p>

                    <div class="d-flex gap-3 mt-3">
                        <a href="https://wa.me/6282280437155" class="social-icon whatsapp" target="_blank">
                            <i class="fab fa-whatsapp fa-lg"></i>
                        </a>
                        <a href="https://www.instagram.com/poppysuhaimicraft?igsh=MXAzMWlmcnp0eW1pdA==" 
                           class="social-icon instagram" target="_blank">
                            <i class="fab fa-instagram fa-lg"></i>
                        </a>
                        <a href="https://www.tiktok.com/@popp972?_t=ZS-8zr7BIV7LOs&_r=1" 
                           class="social-icon tiktok" target="_blank">
                            <i class="fab fa-tiktok fa-lg"></i>
                        </a>
                        <a href="https://id.shp.ee/n6QpXar" 
                           class="social-icon shopee" target="_blank">
                            <i class="fas fa-store fa-lg"></i>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Copyright --}}
            <div class="copyright text-center mt-4 border-top pt-3">
                <p class="mb-0">&copy; 2025 Poppy Suhaimi Craft. All rights reserved.</p>
            </div>
        </div>
    </footer>

    {{-- Scroll to Top Button --}}
    <div class="scroll-to-top" id="scrollToTop">
        <i class="fas fa-arrow-up"></i>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Scroll to Top Functionality
        const scrollToTopBtn = document.getElementById('scrollToTop');
        const navbar = document.getElementById('mainNavbar');
        
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                scrollToTopBtn.classList.add('show');
                navbar.classList.add('scrolled');
            } else {
                scrollToTopBtn.classList.remove('show');
                navbar.classList.remove('scrolled');
            }
        });
        
        scrollToTopBtn.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
        
        // Fungsi untuk menandai halaman aktif di navbar
        function setActiveNavItem() {
            const currentLocation = window.location.href;
            const navItems = document.querySelectorAll('.nav-link');
            
            navItems.forEach(item => {
                // Hapus kelas active dari semua item
                item.classList.remove('active');
                
                // Cek apakah URL saat ini cocok dengan href item
                if (item.href === currentLocation) {
                    item.classList.add('active');
                }
            });
            
            // Jika tidak ada yang cocok, set default ke beranda
            if (!document.querySelector('.nav-link.active')) {
                document.querySelector('.nav-link[data-page="home"]').classList.add('active');
            }
        }
        
        // Fungsi untuk menangani klik pada item navbar
        function handleNavItemClick(event) {
            // Hapus kelas active dari semua item
            document.querySelectorAll('.nav-link').forEach(item => {
                item.classList.remove('active');
            });
            
            // Tambahkan kelas active ke item yang diklik
            event.currentTarget.classList.add('active');
            
            // Simpan status aktif ke localStorage
            localStorage.setItem('activeNavItem', event.currentTarget.getAttribute('data-page'));
        }
        
        // Fungsi untuk menangani klik pada item footer
        function handleFooterLinkClick(event) {
            // Simpan status aktif ke localStorage
            localStorage.setItem('activeNavItem', event.currentTarget.getAttribute('data-page'));
            
            // Update navbar sesuai dengan halaman yang dipilih
            setTimeout(() => {
                setActiveNavItem();
            }, 100);
        }
        
        // Inisialisasi saat halaman dimuat
        document.addEventListener('DOMContentLoaded', function() {
            // Set active nav item berdasarkan URL atau localStorage
            setActiveNavItem();
            
            // Tambahkan event listener untuk setiap item navbar
            document.querySelectorAll('.nav-link').forEach(item => {
                item.addEventListener('click', handleNavItemClick);
            });
            
            // Tambahkan event listener untuk setiap link di footer
            document.querySelectorAll('.footer-link').forEach(link => {
                link.addEventListener('click', handleFooterLinkClick);
            });
            
            // Cek localStorage untuk status aktif sebelumnya
            const activeNavItem = localStorage.getItem('activeNavItem');
            if (activeNavItem) {
                const navItem = document.querySelector(`.nav-link[data-page="${activeNavItem}"]`);
                if (navItem) {
                    document.querySelectorAll('.nav-link').forEach(item => {
                        item.classList.remove('active');
                    });
                    navItem.classList.add('active');
                }
            }
        });
        
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    targetElement.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>
    @yield('scripts')
</body>
</html>