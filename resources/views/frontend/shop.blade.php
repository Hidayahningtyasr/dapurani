@extends('layouts.frontend')

@section('title', 'Shop - Dapurani')

@section('content')
    <!-- Shop Header -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h1 class="text-center mb-4">Produk Kami</h1>
                </div>
            </div>
        </div>
    </section>

    <!-- Shop Content -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <!-- Sidebar -->
                <div class="col-lg-3 mb-4">
                    <!-- Categories -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Kategori</h5>
                        </div>
                        <div class="card-body">
                            <ul class="list-unstyled mb-0">
                                @foreach($categories as $category)
                                    <li class="mb-2">
                                        <a href="{{ route('shop.category', $category->slug) }}" 
                                           class="text-decoration-none {{ request()->segment(3) == $category->slug ? 'text-primary fw-bold' : 'text-dark' }}">
                                            {{ $category->name }}
                                            <span class="badge bg-secondary float-end">{{ $category->products_count }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <!-- Price Filter -->
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Filter Harga</h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('shop') }}" method="GET">
                                <div class="mb-3">
                                    <label for="min_price" class="form-label">Harga Minimum</label>
                                    <input type="number" class="form-control" id="min_price" name="min_price" 
                                           value="{{ request('min_price') }}" min="0">
                                </div>
                                <div class="mb-3">
                                    <label for="max_price" class="form-label">Harga Maximum</label>
                                    <input type="number" class="form-control" id="max_price" name="max_price" 
                                           value="{{ request('max_price') }}" min="0">
                                </div>
                                <button type="submit" class="btn btn-primary w-100">Filter</button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Products Grid -->
                <div class="col-lg-9">
                    <!-- Sort and Search -->
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <select class="form-select" id="sort" onchange="window.location.href=this.value">
                                <option value="{{ route('shop', ['sort' => 'latest']) }}" 
                                        {{ request('sort') == 'latest' ? 'selected' : '' }}>Terbaru</option>
                                <option value="{{ route('shop', ['sort' => 'price_low']) }}"
                                        {{ request('sort') == 'price_low' ? 'selected' : '' }}>Harga: Rendah ke Tinggi</option>
                                <option value="{{ route('shop', ['sort' => 'price_high']) }}"
                                        {{ request('sort') == 'price_high' ? 'selected' : '' }}>Harga: Tinggi ke Rendah</option>
                                <option value="{{ route('shop', ['sort' => 'name_asc']) }}"
                                        {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Nama: A-Z</option>
                                <option value="{{ route('shop', ['sort' => 'name_desc']) }}"
                                        {{ request('sort') == 'name_desc' ? 'selected' : '' }}>Nama: Z-A</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <form action="{{ route('shop.search') }}" method="GET">
                                <div class="input-group">
                                    <input type="text" class="form-control" placeholder="Cari produk..." 
                                           name="q" value="{{ request('q') }}">
                                    <button class="btn btn-primary" type="submit">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Products -->
                    <div class="row g-4">
                        @forelse($products as $product)
                            <div class="col-md-4">
                                <div class="card product-card h-100">
                                    <img src="{{ $product->image_url }}" class="card-img-top" alt="{{ $product->name }}">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">{{ $product->name }}</h5>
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
                                            <span class="ms-1 text-muted small">({{ $product->reviews_count }})</span>
                                        </div>
                                        <p class="card-text text-primary fw-bold">
                                            @if($product->sale_price)
                                                <span class="text-decoration-line-through text-muted me-2">
                                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                                </span>
                                                Rp {{ number_format($product->sale_price, 0, ',', '.') }}
                                            @else
                                                Rp {{ number_format($product->price, 0, ',', '.') }}
                                            @endif
                                        </p>
                                        <a href="{{ route('shop.product', $product->slug) }}" 
                                           class="btn btn-outline-primary">Lihat Detail</a>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="alert alert-info text-center">
                                    Tidak ada produk yang ditemukan.
                                </div>
                            </div>
                        @endforelse
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-4">
                        {{ $products->links() }}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
