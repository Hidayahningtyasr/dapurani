@extends('layouts.frontend')

@section('title', 'Shopping Cart - Dapurani')

@section('content')
    <!-- Cart Header -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h1 class="display-4 text-center mb-4">Keranjang Belanja</h1>
                </div>
            </div>
        </div>
    </section>

    <!-- Cart Content -->
    <section class="py-5">
        <div class="container">
            @if($items->count() > 0)
                <div class="row">
                    <!-- Cart Items -->
                    <div class="col-lg-8">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                @foreach($items as $item)
                                    <div class="row mb-4 cart-item" data-item-id="{{ $item->id }}">
                                        <div class="col-md-3">
                                            <img src="{{ $item->product->image_url }}" 
                                                 alt="{{ $item->product->name }}" 
                                                 class="img-fluid rounded">
                                        </div>
                                        <div class="col-md-9">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <div>
                                                    <h5 class="mb-1">{{ $item->product->name }}</h5>
                                                    <p class="mb-1 text-muted">
                                                        Rp {{ number_format($item->product->current_price, 0, ',', '.') }}
                                                    </p>
                                                </div>
                                                <button type="button" class="btn-close remove-item" 
                                                        data-item-id="{{ $item->id }}"></button>
                                            </div>
                                            <div class="d-flex align-items-center mt-3">
                                                <div class="input-group" style="width: 130px;">
                                                    <button class="btn btn-outline-secondary decrease-quantity" type="button">-</button>
                                                    <input type="number" class="form-control text-center quantity-input" 
                                                           value="{{ $item->quantity }}" min="1">
                                                    <button class="btn btn-outline-secondary increase-quantity" type="button">+</button>
                                                </div>
                                                <div class="ms-3">
                                                    <p class="mb-0 fw-bold">
                                                        Subtotal: <span class="item-subtotal">Rp {{ number_format($item->product->current_price * $item->quantity, 0, ',', '.') }}</span>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @if(!$loop->last)
                                        <hr class="my-4">
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Cart Summary -->
                    <div class="col-lg-4">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title mb-3">Ringkasan Belanja</h5>
                                <div class="d-flex justify-content-between mb-3">
                                    <span>Total Item:</span>
                                    <span>{{ $items->count() }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-4">
                                    <span class="fw-bold">Total</span>
                                    <span class="fw-bold total-price">Rp {{ number_format($cart->total, 0, ',', '.') }}</span>
                                </div>
                                <hr>
                                <div class="d-grid gap-2">
                                    @auth('customer')
                                        <form action="{{ route('cart.checkout') }}" method="GET">
                                            @csrf
                                            <button type="submit" class="btn btn-primary w-100">
                                                <i class="fas fa-shopping-cart me-2"></i>Lanjut ke Pembayaran
                                            </button>
                                        </form>
                                    @else
                                        <a href="{{ route('customer.login') }}?redirect=checkout" class="btn btn-primary">
                                            <i class="fas fa-sign-in-alt me-2"></i>Login untuk Checkout
                                        </a>
                                        <p class="text-muted small text-center mt-2">
                                            Belum punya akun? <a href="{{ route('customer.register') }}">Daftar disini</a>
                                        </p>
                                    @endauth

                                    <button type="button" class="btn btn-outline-danger" id="clear-cart">
                                        <i class="fas fa-trash-alt me-2"></i>Kosongkan Keranjang
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                    <h3>Keranjang Belanja Kosong</h3>
                    <p class="text-muted">Anda belum menambahkan produk apapun ke keranjang.</p>
                    <a href="{{ route('shop.index') }}" class="btn btn-primary">
                        Mulai Belanja
                    </a>
                </div>
            @endif
        </div>
    </section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Update quantity
    async function updateQuantity(itemId, quantity) {
        try {
            const response = await fetch('/cart/update', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    item_id: itemId,
                    quantity: quantity
                })
            });
            
            const data = await response.json();
            
            if (data.success) {
                // Update subtotal and total
                const item = document.querySelector(`.cart-item[data-item-id="${itemId}"]`);
                item.querySelector('.item-subtotal').textContent = data.subtotal;
                document.querySelector('.total-price').textContent = data.total;

                // Update cart count in navbar
                const cartCountBadge = document.querySelector('.nav-link .badge');
                if (cartCountBadge) {
                    cartCountBadge.textContent = data.cart_count;
                }
            } else if (data.message) {
                alert(data.message);
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat memperbarui keranjang');
        }
    }

    // Remove item
    document.querySelectorAll('.remove-item').forEach(button => {
        button.addEventListener('click', async function() {
            const itemId = this.dataset.itemId;
            if (confirm('Apakah Anda yakin ingin menghapus item ini?')) {
                try {
                    const response = await fetch(`{{ route('cart.remove') }}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            item_id: itemId
                        })
                    });

                    const data = await response.json();

                    if (data.success) {
                        const item = document.querySelector(`.cart-item[data-item-id="${itemId}"]`);
                        item.remove();
                        
                        // Update total
                        document.querySelector('.total-price').textContent = data.total;
                        
                        // Update cart count in navbar
                        const cartCountBadge = document.querySelector('.nav-link .badge');
                        if (cartCountBadge) {
                            cartCountBadge.textContent = data.cart_count;
                        }

                        if (document.querySelectorAll('.cart-item').length === 0) {
                            location.reload();
                        }
                    } else if (data.message) {
                        alert(data.message);
                    }
                } catch (error) {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan saat menghapus item');
                }
            }
        });
    });

    // Clear cart
    document.getElementById('clear-cart').addEventListener('click', async function() {
        if (confirm('Apakah Anda yakin ingin mengosongkan keranjang?')) {
            try {
                const response = await fetch('/cart/clear', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });

                const data = await response.json();

                if (data.success) {
                    location.reload();
                } else if (data.message) {
                    alert(data.message);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat mengosongkan keranjang');
            }
        }
    });

    // Quantity controls
    document.querySelectorAll('.decrease-quantity').forEach(button => {
        button.addEventListener('click', function() {
            const input = this.parentElement.querySelector('.quantity-input');
            if (input.value > 1) {
                input.value = parseInt(input.value) - 1;
                const itemId = this.closest('.cart-item').dataset.itemId;
                updateQuantity(itemId, input.value);
            }
        });
    });

    document.querySelectorAll('.increase-quantity').forEach(button => {
        button.addEventListener('click', function() {
            const input = this.parentElement.querySelector('.quantity-input');
            input.value = parseInt(input.value) + 1;
            const itemId = this.closest('.cart-item').dataset.itemId;
            updateQuantity(itemId, input.value);
        });
    });

    document.querySelectorAll('.quantity-input').forEach(input => {
        input.addEventListener('change', function() {
            if (this.value < 1) this.value = 1;
            const itemId = this.closest('.cart-item').dataset.itemId;
            updateQuantity(itemId, this.value);
        });
    });

    // Update total
    function updateTotal() {
        let total = 0;
        document.querySelectorAll('.item-subtotal').forEach(span => {
            total += parseInt(span.textContent.replace(/\D/g, ''));
        });
        document.querySelector('.total-price').textContent = 
            new Intl.NumberFormat('id-ID').format(total);
    }
});
</script>
@endpush
