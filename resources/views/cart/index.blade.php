@extends('layouts.frontend')

@section('title', 'Keranjang Belanja')

@push('head')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endpush

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Keranjang Belanja</h5>
                </div>
                <div class="card-body">
                    @if($cart->items->isEmpty())
                        <div class="text-center py-5">
                            <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                            <h5>Keranjang belanja Anda kosong</h5>
                            <p class="text-muted">Tambahkan beberapa produk ke keranjang dan produk akan muncul di sini</p>
                            <a href="{{ route('shop.index') }}" class="btn btn-primary">Lanjut Belanja</a>
                        </div>
                    @else
                        @foreach($cart->items as $item)
                            <div class="cart-item mb-3 pb-3 border-bottom" id="cart-item-{{ $item->id }}">
                                <div class="row align-items-center">
                                    <div class="col-md-2">
                                        <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" class="img-fluid rounded">
                                    </div>
                                    <div class="col-md-4">
                                        <h6 class="mb-1">{{ $item->product->name }}</h6>
                                        <p class="text-muted mb-0">
                                            @if($item->product->is_on_sale)
                                                <span class="text-decoration-line-through">Rp {{ number_format($item->product->price) }}</span>
                                                <p class="mb-0 text-muted">Rp {{ number_format($item->product->current_price) }}</p>
                                            @else
                                                Rp {{ number_format($item->product->price) }}
                                            @endif
                                        </p>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="input-group">
                                            <button class="btn btn-outline-secondary update-quantity" data-item-id="{{ $item->id }}" data-action="decrease">-</button>
                                            <input type="number" class="form-control form-control-sm quantity-input" value="{{ $item->quantity }}" min="1" data-item-id="{{ $item->id }}">
                                            <button class="btn btn-outline-secondary update-quantity" data-item-id="{{ $item->id }}" data-action="increase">+</button>
                                        </div>
                                    </div>
                                    <div class="col-md-2 text-end">
                                        <span class="fw-bold" id="subtotal-{{ $item->id }}">
                                            <span>Rp {{ number_format($item->product->current_price * $item->quantity) }}</span>
                                        </span>
                                    </div>
                                    <div class="col-md-1 text-end">
                                        <button type="button" class="btn btn-link text-danger p-0 remove-item" data-item-id="{{ $item->id }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Ringkasan Belanja</h5>
                </div>
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-4">Total Item:</dt>
                        <dd class="col-sm-8">{{ $cart->items->sum('quantity') }}</dd>

                        <dt class="col-sm-4">Total:</dt>
                        <dd class="col-sm-8" id="cart-total">Rp {{ number_format($cart->items->sum(function($item) { return $item->product->current_price * $item->quantity; })) }}</dd>
                    </dl>
                    <div class="d-grid gap-2">
                        <a href="{{ route('cart.checkout') }}" class="btn btn-primary {{ $cart->items->isEmpty() ? 'disabled' : '' }}">
                            Lanjut ke Pembayaran
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Helper function for number formatting
    const numberFormat = (number) => {
        return new Intl.NumberFormat('id-ID').format(number);
    };

    // Handle quantity updates
    const updateQuantity = async (itemId, newQuantity) => {
        try {
            const response = await fetch('/cart/update', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    item_id: itemId,
                    quantity: newQuantity
                })
            });
            
            const data = await response.json();
            
            // Update subtotal and total
            document.querySelector(`#subtotal-${itemId} span`).textContent = `Rp ${numberFormat(data.subtotal)}`;
            document.querySelector('#cart-total').textContent = `Rp ${numberFormat(data.total)}`;
            
            // Update input value
            document.querySelector(`input[data-item-id="${itemId}"]`).value = newQuantity;
            
        } catch (error) {
            console.error('Error updating cart:', error);
            alert('Failed to update cart. Please try again.');
        }
    };

    // Handle quantity buttons
    document.querySelectorAll('.update-quantity').forEach(button => {
        button.addEventListener('click', function() {
            const itemId = this.dataset.itemId;
            const action = this.dataset.action;
            const input = document.querySelector(`input[data-item-id="${itemId}"]`);
            let newQuantity = parseInt(input.value);

            if (action === 'increase') {
                newQuantity++;
            } else if (action === 'decrease' && newQuantity > 1) {
                newQuantity--;
            }

            if (newQuantity >= 1) {
                updateQuantity(itemId, newQuantity);
            }
        });
    });

    // Handle quantity input
    document.querySelectorAll('.quantity-input').forEach(input => {
        input.addEventListener('change', function() {
            const itemId = this.dataset.itemId;
            const newQuantity = parseInt(this.value);
            
            if (newQuantity >= 1) {
                updateQuantity(itemId, newQuantity);
            } else {
                this.value = 1;
                updateQuantity(itemId, 1);
            }
        });
    });

    // Handle remove item
    document.querySelectorAll('.remove-item').forEach(button => {
        button.addEventListener('click', async function() {
            const itemId = this.dataset.itemId;
            if (confirm('Apakah Anda yakin ingin menghapus item ini?')) {
                try {
                    const response = await fetch('/cart/remove', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({
                            item_id: itemId
                        })
                    });
                    
                    const data = await response.json();
                    
                    // Remove item from DOM
                    document.querySelector(`#cart-item-${itemId}`).remove();
                    
                    // Update total
                    document.querySelector('#cart-total').textContent = `Rp ${numberFormat(data.total)}`;
                    
                    // Show message
                    alert(data.message);
                    
                    // Reload if cart is empty
                    if (data.cart_count === 0) {
                        location.reload();
                    }
                    
                } catch (error) {
                    console.error('Error removing item:', error);
                    alert('Gagal menghapus item. Silakan coba lagi.');
                }
            }
        });
    });
});
</script>
@endpush
