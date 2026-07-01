@extends('layouts.frontend')

@section('title', 'Dapurani - Catering Seafood Terbaik')

@push('styles')
<style>
    .product-carousel {
        height: 450px;
        border-radius: 10px;
        overflow: hidden;
    }
    .product-carousel .carousel-item {
        position: relative;
        cursor: pointer;
    }
    .product-carousel .carousel-item img {
        width: 100%;
        height: 450px;
        object-fit: cover;
    }
    .product-carousel .product-info {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        padding: 20px;
        background: linear-gradient(transparent, rgba(0,0,0,0.8));
        color: white;
    }
    .product-carousel .product-info h3 {
        margin: 0;
        font-size: 24px;
        font-weight: bold;
    }
    .product-carousel .product-info .price {
        font-size: 20px;
        color: #fff;
        margin-top: 5px;
    }
    .product-carousel .carousel-control-prev,
    .product-carousel .carousel-control-next {
        width: 5%;
        background: rgba(0,0,0,0.3);
        z-index: 2;
    }
    .product-carousel .carousel-indicators {
        margin-bottom: 1rem;
        z-index: 2;
    }
</style>
@endpush

@section('content')
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                   <h1 class="display-4 fw-bold mb-4"> Cita Rasa Rumahan, Serasa Masakan Ibu Sendiri</h1>
                    <p class="lead mb-4">Nikmati aneka masakan rumahan khas Indonesia yang dibuat dengan penuh cinta, bahan segar, dan resep warisan keluarga. Cocok untuk makan siang kantor, bekal anak, atau momen spesial di rumah.</p>
                    <a href="{{ route('shop.index') }}" class="btn btn-primary btn-lg">Belanja Sekarang</a>
                </div>
                <div class="col-lg-6">
                    @if($featured_products->isNotEmpty())
                    <div id="productCarousel" class="carousel slide product-carousel shadow" data-bs-ride="carousel">
                        <!-- Indicators/dots -->
                        <div class="carousel-indicators">
                            @foreach($featured_products as $product)
                                <button type="button" data-bs-target="#productCarousel" data-bs-slide-to="{{ $loop->index }}" class="{{ $loop->first ? 'active' : '' }}"></button>
                            @endforeach
                        </div>

                        <!-- The slideshow/carousel -->
                        <!-- Debug: {{ json_encode($featured_products) }} -->
                        <div class="carousel-inner">
                            @foreach($featured_products as $product)
                            <!-- Debug Product: {{ json_encode($product) }} -->
                                <div class="carousel-item {{ $loop->first ? 'active' : '' }}" onclick="window.location.href='{{ route('product.show', $product->id) }}'">
                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="d-block w-100">
                                    <div class="product-info">
                                        <h3>{{ $product->name }}</h3>
                                        <div class="price">
                                            @if($product->sale_price > 0 && $product->sale_price < $product->price)
                                                <span class="text-decoration-line-through text-muted me-2">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                                <span class="text-white">Rp {{ number_format($product->sale_price, 0, ',', '.') }}</span>
                                            @else
                                                <span class="text-white">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Left and right controls/icons -->
                        <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#productCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon"></span>
                        </button>
                    </div>
                    @else
                    <img src="{{ asset('images/no-image.png') }}" alt="No Featured Product" class="img-fluid rounded shadow">
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4 text-center">
                    <div class="p-4">
                        <i class="fas fa-fish fa-3x text-primary mb-3"></i>
                        <h4>100% Segar</h4>
                        <p>Seafood premium yang dijamin kesegaran dan kualitasnya</p>
                    </div>
                </div>
                <div class="col-md-4 text-center">
                    <div class="p-4">
                        <i class="fas fa-truck fa-3x text-primary mb-3"></i>
                        <h4>Pengiriman Cepat</h4>
                        <p>Kami mengirimkan produk segar langsung ke rumah Anda</p>
                    </div>
                </div>
                <div class="col-md-4 text-center">
                    <div class="p-4">
                        <i class="fas fa-utensils fa-3x text-primary mb-3"></i>
                        <h4>Chef Berpengalaman</h4>
                        <p>Dimasak oleh chef profesional dengan pengalaman lebih dari 10 tahun</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5">Produk Unggulan</h2>
            <div class="row g-4">
                @foreach($featured_products as $product)
                <div class="col-md-3">
                    <div class="card product-card">
                        <img src="{{ $product->image_url }}" class="card-img-top" alt="{{ $product->name }}">
                        <div class="card-body text-center">
                            <h5 class="card-title">{{ $product->name }}</h5>
                            <p class="card-text text-primary fw-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                            <!-- Rating Stars -->
                            <div class="mb-2">
                                @php
                                    $rating = $product->average_rating;
                                    $fullStars = floor($rating);
                                    $halfStar = $rating - $fullStars >= 0.5;
                                    $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0);
                                @endphp
                                @for ($i = 0; $i < $fullStars; $i++)
                                    <i class="fas fa-star text-warning"></i>
                                @endfor
                                @if ($halfStar)
                                    <i class="fas fa-star-half-alt text-warning"></i>
                                @endif
                                @for ($i = 0; $i < $emptyStars; $i++)
                                    <i class="far fa-star text-warning"></i>
                                @endfor
                                <span class="text-muted small">({{ $product->reviews_count }})</span>
                            </div>
                            <div class="mb-3">
                                @if($product->stock > 0)
                                    <span class="badge bg-success">Stok: {{ $product->stock }}</span>
                                @else
                                    <span class="badge bg-danger">Stok Habis</span>
                                @endif
                            </div>
                            <a href="{{ route('product.show', $product->id) }}" class="btn btn-outline-primary">Lihat Detail</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Categories -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5">Menu Favorit</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm text-center p-4 border-0">
                        <div class="card-body">
                            <div class="display-4 text-primary mb-4">
                                <i class="fas fa-fish"></i>
                            </div>
                            <h3 class="h4 mb-3">Paket Seafood Segar</h3>
                            <p class="text-muted mb-4">Nikmati berbagai pilihan paket seafood segar untuk keluarga</p>
                            <a href="{{ route('shop.category', 1) }}" class="btn btn-primary">Lihat Produk</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm text-center p-4 border-0">
                        <div class="card-body">
                            <div class="display-4 text-primary mb-4">
                                <i class="fas fa-utensils"></i>
                            </div>
                            <h3 class="h4 mb-3">Menu Satuan</h3>
                            <p class="text-muted mb-4">Pilih seafood favorit Anda dalam porsi satuan</p>
                            <a href="{{ route('shop.category', 2) }}" class="btn btn-primary">Lihat Produk</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm text-center p-4 border-0">
                        <div class="card-body">
                            <div class="display-4 text-primary mb-4">
                                <i class="fas fa-star"></i>
                            </div>
                            <h3 class="h4 mb-3">Menu Special</h3>
                            <p class="text-muted mb-4">Menu spesial dengan racikan bumbu khas</p>
                            <a href="{{ route('shop.category', 3) }}" class="btn btn-primary">Lihat Produk</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5">Mengapa Memilih Kami?</h2>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="text-center">
                        <i class="fas fa-fish fa-3x text-primary mb-3"></i>
                        <h4>Seafood Premium</h4>
                        <p>Bahan berkualitas dari supplier terpercaya</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="text-center">
                        <i class="fas fa-hand-holding-heart fa-3x text-primary mb-3"></i>
                        <h4>Kualitas Terbaik</h4>
                        <p>Dipilih langsung dari petani terpercaya</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="text-center">
                        <i class="fas fa-truck fa-3x text-primary mb-3"></i>
                        <h4>Pengiriman Gratis</h4>
                        <p>Untuk pembelian di atas Rp 200.000</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="text-center">
                        <i class="fas fa-headset fa-3x text-primary mb-3"></i>
                        <h4>Dukungan 24/7</h4>
                        <p>Layanan pelanggan siap membantu</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter -->
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 text-center">
                    <h2 class="mb-4">Berlangganan Newsletter</h2>
                    <p class="mb-4">Dapatkan info produk terbaru dan penawaran spesial langsung di inbox Anda</p>
                    <form class="row g-3 justify-content-center">
                        <div class="col-md-8">
                            <input type="email" class="form-control" placeholder="Masukkan email Anda">
                        </div>
                        <div class="col-md-auto">
                            <button type="submit" class="btn btn-primary">Berlangganan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection

