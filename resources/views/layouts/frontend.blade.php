<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dapurani - Toko Organik')</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    <!-- CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const dropdowns = document.querySelectorAll('.dropdown-toggle');
            dropdowns.forEach(dropdown => {
                dropdown.addEventListener('click', (e) => {
                    e.preventDefault();
                    const menu = dropdown.nextElementSibling;
                    dropdown.classList.toggle('show');
                    menu.classList.toggle('show');
                });
            });

            // Close dropdowns when clicking outside
            document.addEventListener('click', (e) => {
                if (!e.target.matches('.dropdown-toggle')) {
                    const dropdowns = document.querySelectorAll('.dropdown-menu.show');
                    dropdowns.forEach(dropdown => {
                        dropdown.classList.remove('show');
                        dropdown.previousElementSibling.classList.remove('show');
                    });
                }
            });
        });
    </script>

    <style>
        /* Custom CSS */
        :root {
            --primary-color: #8bc34a;
            --secondary-color: #6b9c3a;
            --text-color: #333333;
        }

        body {
            font-family: 'Lato', sans-serif;
            color: var(--text-color);
            padding-top: 76px;
        }

        .navbar {
            background-color: #fff !important;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            padding: 1rem 0;
            min-height: 76px;
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color) !important;
            padding: 0.5rem 1rem;
        }

        .nav-link {
            color: var(--text-color) !important;
            font-weight: 500;
            padding: 0.5rem 1rem !important;
        }

        .dropdown-menu {
            display: none;
        }

        .dropdown-menu.show {
            display: block;
        }

        .nav-link:hover {
            color: var(--primary-color) !important;
        }

        .navbar-toggler {
            margin-right: 1rem;
        }

        .navbar-collapse {
            background-color: #fff;
        }

        @media (max-width: 991.98px) {
            .navbar-collapse {
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                padding: 1rem;
                border-top: 1px solid #eee;
                box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            }

            .navbar-nav {
                padding: 0.5rem 0;
            }
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 700;
            color: #ffb3d7  !important;
        }

        .nav-link {
            color: var(--text-color) !important;
            font-weight: 500;
            padding: 0.5rem 1rem;
        }

        .nav-link:hover {
            color: var(--primary-color) !important;
        }

        .navbar-toggler {
            border-color: rgba(0,0,0,0.1);
            padding: 0.5rem;
        }

        .navbar-collapse {
            flex-grow: 0;
        }

        .btn-primary {
            background-color: #ffb3d7 ;
            border-color: var(--primary-color);
        }

        .btn-primary:hover {
            background-color: #ffb3d7 ;
            border-color: var(--secondary-color);
        }

        .hero-section {
            background-color: #f8f9fa;
            padding: 100px 0;
        }

        .product-card {
            border: none;
            transition: transform 0.3s;
        }

        .product-card:hover {
            transform: translateY(-5px);
        }

        .footer {
            background-color:#b3ffff;
            color: #000000;
            padding: 60px 0 30px;
        }
    </style>

    @stack('styles')
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top bg-white">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
               <img src="{{ asset('assets/img/logo.png') }}" alt="logo" class="rounded-circle" width="60">
                 Dapurani
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('shop.index') }}">Shop</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('about') }}">Tentang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('contact') }}">Kontak</a>
                    </li>
                </ul>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('cart.index') }}">
                            <i class="fas fa-shopping-cart"></i>
                            <span class="badge bg-primary">{{ session('cart_count', 0) }}</span>
                        </a>
                    </li>
                    @auth('customer')
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#">
                                <i class="fas fa-user me-2"></i>{{ Auth::guard('customer')->user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="{{ route('customer.dashboard') }}">
                                        <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('customer.orders.index') }}">
                                        <i class="fas fa-shopping-bag me-2"></i>Pesanan Saya
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('customer.profile') }}">
                                        <i class="fas fa-user-edit me-2"></i>Edit Profil
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('customer.logout') }}" method="POST" class="px-2">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('customer.login') }}">
                                <i class="fas fa-sign-in-alt me-2"></i>Login
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
     <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5 class="mb-4">Tentang Dapurani</h5>
                    <p>Kami adalah spesialis seafood catering yang menyajikan hidangan laut segar berkualitas tinggi. Dengan pengalaman dan dedikasi kami, setiap hidangan diolah dengan sempurna untuk memenuhi kebutuhan acara spesial Anda.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <h5 class="mb-4">Link Cepat</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="{{ route('shop.index') }}" class="text-black text-decoration-none">Belanja</a></li>
                        <li class="mb-2"><a href="{{ route('about') }}" class="text-black text-decoration-none">Tentang Kami</a></li>
                        <li class="mb-2"><a href="{{ route('contact') }}" class="text-black text-decoration-none">Hubungi Kami</a></li>
                        <li class="mb-2"><a href="#" class="text-black text-decoration-none">FAQ</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h5 class="mb-4">Hubungi Kami</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-map-marker-alt me-2"></i> Jl. Marunda 18, Jakarta Utara</li>
                        <li class="mb-2"><i class="fas fa-phone me-2"></i> (+62) 81234567891 </li>
                        <li class="mb-2"><i class="fas fa-envelope me-2"></i> info@dapurani.com</li>
                    </ul>
                    <div class="social-links mt-4">
                        <a href="#" class="text-black me-3"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-black me-3"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
            </div>
            <hr class="mt-4 mb-4 border-light">
            <div class="row">
                <div class="col-md-12 text-center">
                    <p class="mb-0">&copy; {{ date('Y') }} Dapurani. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>


</body>
</html>
