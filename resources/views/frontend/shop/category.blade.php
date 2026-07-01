@extends('layouts.frontend')

@section('title', $category->name ?? 'Kategori Produk')

@section('content')
<!-- Title Section -->
<section class="py-5 mb-4" style="background: linear-gradient(to right, #f8f9fa, #ffffff, #f8f9fa);">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-12 text-center">
                <h1 class="display-4 mb-2" style="font-weight: 600;">{{ $category->name ?? 'Kategori Produk' }}</h1>
                <div class="text-muted">Temukan produk terbaik untuk Anda</div>
                <div class="mt-3">
                    <div class="d-inline-block mx-2 px-4 py-2" style="border-left: 3px solid #dc3545;">Produk Segar</div>
                    <div class="d-inline-block mx-2 px-4 py-2" style="border-left: 3px solid #28a745;">Kualitas Terjamin</div>
                    <div class="d-inline-block mx-2 px-4 py-2" style="border-left: 3px solid #007bff;">Harga Terbaik</div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container">
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('shop.index') }}">Shop</a></li>
                    <li class="breadcrumb-item active">{{ $category->name ?? 'Kategori' }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row g-4">
        @forelse($products as $product)
            <div class="col-md-4 col-lg-3">
                <div class="card h-100 shadow-sm position-relative">
                    <a href="{{ route('product.show', $product->id) }}" class="text-decoration-none">
                        <img src="{{ $product->image_url }}" class="card-img-top" alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                        <div class="position-absolute bottom-0 start-0 w-100 p-3" style="background: linear-gradient(0deg, rgba(0,0,0,0.7) 0%, rgba(0,0,0,0.4) 50%, rgba(0,0,0,0) 100%);">
                            <h5 class="card-title text-white mb-2">{{ $product->name }}</h5>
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
                                    <i class="far fa-star text-white-50"></i>
                                @endfor
                                <span class="text-white-50 small">({{ $product->reviews_count }})</span>
                            </div>
                            @if($product->sale_price)
                                <p class="card-text mb-1">
                                    <span class="text-decoration-line-through text-white-50">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                </p>
                                <p class="card-text h5 text-white mb-0">
                                    Rp {{ number_format($product->sale_price, 0, ',', '.') }}
                                </p>
                            @else
                                <p class="card-text h5 text-white mb-0">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </p>
                            @endif
                        </div>
                    </a>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">
                    Belum ada produk dalam kategori ini.
                </div>
            </div>
        @endforelse
    </div>

    @if($products->hasPages())
        <div class="row mt-4">
            <div class="col-12 d-flex justify-content-center">
                {{ $products->links() }}
            </div>
        </div>
    @endif
</div>
@endsection
