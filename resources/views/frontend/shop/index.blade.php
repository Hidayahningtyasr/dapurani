@extends('layouts.frontend')

@section('title', 'Menu - Dapurani Seafood')

@section('content')
    <!-- Shop Header -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h1 class="display-4 text-center mb-4">Menu Seafood Kami</h1>
                </div>
            </div>
        </div>
    </section>

    <!-- Shop Content -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <!-- Filters -->
                <div class="col-lg-3">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body">
                            <h5 class="card-title mb-4">Pilihan Menu</h5>
                            
                            <form action="{{ route('shop.index') }}" method="GET">
                                <!-- Categories -->
                                <div class="mb-4">
                                    <h6 class="mb-3">Jenis Menu</h6>
                                    @foreach($categories as $category)
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" 
                                                   name="categories[]" value="{{ $category->id }}"
                                                   id="category{{ $category->id }}"
                                                   {{ in_array($category->id, request('categories', [])) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="category{{ $category->id }}">
                                                {{ $category->name }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>

                                <!-- Price Range -->
                                <div class="mb-4">
                                    <h6 class="mb-3">Rentang Harga</h6>
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <input type="number" class="form-control" name="min_price" 
                                                   placeholder="Min" value="{{ request('min_price') }}">
                                        </div>
                                        <div class="col-6">
                                            <input type="number" class="form-control" name="max_price" 
                                                   placeholder="Max" value="{{ request('max_price') }}">
                                        </div>
                                    </div>
                                </div>

                                <!-- Sort -->
                                <div class="mb-4">
                                    <h6 class="mb-3">Urutkan</h6>
                                    <select class="form-select" name="sort">
                                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>
                                            Terbaru
                                        </option>
                                        <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>
                                            Harga: Rendah ke Tinggi
                                        </option>
                                        <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>
                                            Harga: Tinggi ke Rendah
                                        </option>
                                        <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>
                                            Nama: A-Z
                                        </option>
                                        <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>
                                            Nama: Z-A
                                        </option>
                                    </select>
                                </div>

                                <button type="submit" class="btn btn-primary w-100">
                                    Terapkan Filter
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Products -->
                <div class="col-lg-9">
                    <!-- Search -->
                    <div class="mb-4">
                        <form action="{{ route('shop.index') }}" method="GET">
                            <div class="input-group">
                                <input type="text" class="form-control" name="search" 
                                       placeholder="Cari produk..." value="{{ request('search') }}">
                                <button class="btn btn-outline-secondary" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </form>
                    </div>

                    @if($products->isEmpty())
                        <div class="text-center py-5">
                            <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                            <h3>Tidak ada produk ditemukan</h3>
                            <p class="text-muted">
                                Coba ubah filter atau kata kunci pencarian Anda
                            </p>
                        </div>
                    @else
                        <div class="row g-4">
                            @foreach($products as $product)
                                <div class="col-md-4">
                                    <div class="card h-100 border-0 shadow-sm product-card">
                                        <img src="{{ $product->image_url }}" 
                                             class="card-img-top" 
                                             alt="{{ $product->name }}">
                                        <div class="card-body">
                                            <h5 class="card-title mb-1">{{ $product->name }}</h5>
                                            @if($product->category)
                                                <p class="text-muted mb-2">{{ $product->category->name }}</p>
                                            @else
                                                <p class="text-muted mb-2">No Category</p>
                                            @endif
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="h5 mb-0">
                                                    Rp {{ number_format($product->current_price, 0, ',', '.') }}
                                                </span>
                                                @if($product->original_price > $product->current_price)
                                                    <span class="text-decoration-line-through text-muted">
                                                        Rp {{ number_format($product->original_price, 0, ',', '.') }}
                                                    </span>
                                                @endif
                                            </div>
                                            <!-- Rating Stars -->
                                            <div class="mt-2 mb-2">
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
                                            <div class="mt-2">
                                                @if($product->stock > 0)
                                                    <span class="badge bg-success">Stok: {{ $product->stock }}</span>
                                                @else
                                                    <span class="badge bg-danger">Stok Habis</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="card-footer bg-white border-0 pt-0">
                                            <div class="d-grid">
                                                <a href="{{ route('product.show', $product->id) }}" 
                                                   class="btn btn-outline-primary">
                                                    Lihat Detail
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center mt-5">
                            {{ $products->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection

@push('styles')
<style>
.product-card {
    transition: transform 0.2s;
}
.product-card:hover {
    transform: translateY(-5px);
}
.product-card img {
    height: 200px;
    object-fit: cover;
}
</style>
@endpush
