@extends('layouts.frontend')

@section('title', $product->name . ' - Dapurani')

@section('content')
    <!-- Product Detail -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <!-- Product Images -->
                <div class="col-md-6 mb-4">
                    <div class="product-images">
                        @if($product->images->count() > 0)
                            <div id="productCarousel" class="carousel slide" data-bs-ride="carousel">
                                <div class="carousel-indicators">
                                    @foreach($product->images as $index => $image)
                                        <button type="button" data-bs-target="#productCarousel" data-bs-slide-to="{{ $index }}" class="{{ $index === 0 ? 'active' : '' }}"></button>
                                    @endforeach
                                </div>
                                <div class="carousel-inner">
                                    @foreach($product->images as $index => $image)
                                        <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                            <img src="{{ $image->image_url }}" class="d-block w-100" alt="{{ $product->name }}">
                                        </div>
                                    @endforeach
                                </div>
                                @if($product->images->count() > 1)
                                    <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel" data-bs-slide="prev">
                                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Previous</span>
                                    </button>
                                    <button class="carousel-control-next" type="button" data-bs-target="#productCarousel" data-bs-slide="next">
                                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Next</span>
                                    </button>
                                @endif
                            </div>
                            <!-- Thumbnail Navigation -->
                            @if($product->images->count() > 1)
                                <div class="row mt-3">
                                    @foreach($product->images as $index => $image)
                                        <div class="col-3">
                                            <img src="{{ $image->image_url }}" 
                                                 class="img-thumbnail" 
                                                 alt="Thumbnail"
                                                 style="cursor: pointer;"
                                                 data-bs-target="#productCarousel"
                                                 data-bs-slide-to="{{ $index }}">
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        @else
                            <img src="{{ asset('images/no-image.jpg') }}" class="img-fluid" alt="{{ $product->name }}">
                        @endif
                    </div>
                </div>

                <!-- Product Info -->
                <div class="col-md-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('shop.index') }}">Shop</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('shop.category', $product->category->id) }}">{{ $product->category->name }}</a></li>
                            <li class="breadcrumb-item active">{{ $product->name }}</li>
                        </ol>
                    </nav>

                    <h1 class="mb-3">{{ $product->name }}</h1>
                    
                    <div class="mb-4">
                        @if($product->sale_price)
                            <h3 class="text-primary mb-0">
                                Rp {{ number_format($product->sale_price, 0, ',', '.') }}
                                <small class="text-decoration-line-through text-muted">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </small>
                            </h3>
                            <span class="badge bg-danger">Sale!</span>
                        @else
                            <h3 class="text-primary mb-0">Rp {{ number_format($product->price, 0, ',', '.') }}</h3>
                        @endif
                    </div>

                    <div class="mb-4">
                        {!! $product->description !!}
                    </div>

                    @if($product->attributes->count() > 0)
                        <div class="mb-4">
                            <h5>Spesifikasi:</h5>
                            <ul class="list-unstyled">
                                @foreach($product->attributes as $attribute)
                                    <li><strong>{{ $attribute->name }}:</strong> {{ $attribute->value }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="mb-3">
                        <h5>Stok:</h5>
                        @if($product->stock > 0)
                            <span class="badge bg-success">Tersedia ({{ $product->stock }})</span>
                        @else
                            <span class="badge bg-danger">Stok Habis</span>
                        @endif
                    </div>

                    <form id="addToCartForm" action="{{ route('cart.add', ['product' => $product->id]) }}" method="POST" class="mb-4"{{ $product->stock <= 0 ? ' style=display:none' : '' }}>
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <div class="input-group" style="width: 130px;">
                                    <button type="button" class="btn btn-outline-secondary" onclick="decrementQuantity()">-</button>
                                    <input type="number" class="form-control text-center" id="quantity" name="quantity" value="1" min="1">
                                    <button type="button" class="btn btn-outline-secondary" onclick="incrementQuantity()">+</button>
                                </div>
                            </div>
                            <div class="col">
                                <button type="submit" class="btn btn-primary w-100" id="addToCartBtn">
                                    <i class="fas fa-shopping-cart me-2"></i>
                                    Tambah ke Keranjang
                                </button>
                            </div>
                        </div>
                    </form>

                    <div class="mb-4">
                        <h5>Kategori:</h5>
                        <a href="{{ route('shop.category', $product->category->id) }}" class="text-decoration-none">
                            {{ $product->category->name }}
                        </a>
                    </div>

                    <!-- Share Buttons -->
                    <div class="mb-4">
                        <h5>Bagikan:</h5>
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}" 
                           class="btn btn-outline-primary me-2" target="_blank">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($product->name) }}" 
                           class="btn btn-outline-info me-2" target="_blank">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="https://wa.me/?text={{ urlencode($product->name . ' ' . request()->url()) }}" 
                           class="btn btn-outline-success me-2" target="_blank">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Reviews Section -->
            <div class="row mt-5">
                <div class="col-12">
                    <h3 class="mb-4">Ulasan Produk</h3>
                    <div class="mb-4">
                        <div class="d-flex align-items-center mb-2">
                            @php
                                $rating = $product->average_rating;
                                $fullStars = floor($rating);
                                $halfStar = $rating - $fullStars >= 0.5;
                                $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0);
                            @endphp
                            <div class="h4 mb-0 me-2">
                                @for ($i = 0; $i < $fullStars; $i++)
                                    <i class="fas fa-star text-warning"></i>
                                @endfor
                                @if ($halfStar)
                                    <i class="fas fa-star-half-alt text-warning"></i>
                                @endif
                                @for ($i = 0; $i < $emptyStars; $i++)
                                    <i class="far fa-star text-warning"></i>
                                @endfor
                            </div>
                            <div class="text-muted">
                                {{ number_format($rating, 1) }} dari 5 ({{ $product->reviews_count }} ulasan)
                            </div>
                        </div>
                    </div>

                    <!-- Review List -->
                    <div class="review-list">
                        @forelse($product->reviews as $review)
                            <div class="card mb-3">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between mb-2">
                                        <div>
                                            <h6 class="mb-0">{{ $review->customer->name }}</h6>
                                            <div class="text-muted small">{{ $review->created_at->format('d M Y') }}</div>
                                        </div>
                                        <div class="text-warning">
                                            @for ($i = 0; $i < $review->rating; $i++)
                                                <i class="fas fa-star"></i>
                                            @endfor
                                            @for ($i = $review->rating; $i < 5; $i++)
                                                <i class="far fa-star"></i>
                                            @endfor
                                        </div>
                                    </div>
                                    <p class="card-text">{{ $review->review }}</p>
                                </div>
                            </div>
                        @empty
                            <div class="alert alert-info">
                                Belum ada ulasan untuk produk ini.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Related Products -->
            @if($relatedProducts->count() > 0)
                <div class="row mt-5">
                    <div class="col-12">
                        <h3 class="mb-4">Produk Terkait</h3>
                        <div class="row g-4">
                            @foreach($relatedProducts as $relatedProduct)
                                <div class="col-md-3">
                                    <div class="card product-card h-100">
                                        <img src="{{ $relatedProduct->image_url }}" class="card-img-top" alt="{{ $relatedProduct->name }}">
                                        <div class="card-body text-center">
                                            <h5 class="card-title">{{ $relatedProduct->name }}</h5>
                                            <p class="card-text text-primary fw-bold">
                                                @if($relatedProduct->sale_price)
                                                    <span class="text-decoration-line-through text-muted me-2">
                                                        Rp {{ number_format($relatedProduct->price, 0, ',', '.') }}
                                                    </span>
                                                    Rp {{ number_format($relatedProduct->sale_price, 0, ',', '.') }}
                                                @else
                                                    Rp {{ number_format($relatedProduct->price, 0, ',', '.') }}
                                                @endif
                                            </p>
                                            <a href="{{ route('product.show', $relatedProduct->id) }}" class="btn btn-outline-primary">
                                                Lihat Detail
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection

@push('styles')
<style>
.product-images .carousel-item img {
    width: 100%;
    height: 400px;
    object-fit: cover;
}

.product-images .img-thumbnail {
    width: 100%;
    height: 80px;
    object-fit: cover;
    opacity: 0.7;
    transition: opacity 0.2s;
}

.product-images .img-thumbnail:hover {
    opacity: 1;
}

.carousel-indicators {
    position: static;
    margin-top: 1rem;
}

.carousel-indicators [data-bs-target] {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background-color: #dee2e6;
    border: none;
}

.carousel-indicators .active {
    background-color: #198754;
}
</style>
@endpush

@push('scripts')
<script>
document.getElementById('addToCartForm').addEventListener('submit', function(e) {
    const button = this.querySelector('#addToCartBtn');
    button.disabled = true;
    return true;
});

function incrementQuantity() {
    const input = document.getElementById('quantity');
    input.value = parseInt(input.value) + 1;
}

function decrementQuantity() {
    const input = document.getElementById('quantity');
    const value = parseInt(input.value);
    if (value > 1) {
        input.value = value - 1;
    }
}

// Add click handler for thumbnails
document.addEventListener('DOMContentLoaded', function() {
    const thumbnails = document.querySelectorAll('.img-thumbnail');
    thumbnails.forEach((thumb, index) => {
        thumb.addEventListener('click', function() {
            const carousel = new bootstrap.Carousel(document.getElementById('productCarousel'));
            carousel.to(index);
        });
    });
});
</script>
@endpush
