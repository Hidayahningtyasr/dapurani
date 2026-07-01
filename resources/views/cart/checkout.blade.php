@extends('layouts.app')

@section('title', 'Pembayaran')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8">
            <form action="{{ route('customer.orders.store') }}" method="POST" id="checkoutForm">
                @csrf
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Informasi Pengiriman</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                    id="name" name="name" value="{{ old('name', auth()->user()->name ?? '') }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">Nomor Telepon</label>
                                <input type="tel" class="form-control @error('phone') is-invalid @enderror" 
                                    id="phone" name="phone" value="{{ old('phone') }}" required>
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="address" class="form-label">Alamat</label>
                            <textarea class="form-control @error('address') is-invalid @enderror" 
                                id="address" name="address" rows="3" required>{{ old('address') }}</textarea>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="city" class="form-label">Kota</label>
                                <input type="text" class="form-control @error('city') is-invalid @enderror" 
                                    id="city" name="city" value="{{ old('city') }}" required>
                                @error('city')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="postal_code" class="form-label">Kode Pos</label>
                                <input type="text" class="form-control @error('postal_code') is-invalid @enderror" 
                                    id="postal_code" name="postal_code" value="{{ old('postal_code') }}" required>
                                @error('postal_code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Metode Pengiriman</h5>
                    </div>
                    <div class="card-body">
                        @foreach($shippingMethods as $method)
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="shipping_method" 
                                    id="shipping_{{ $method->code }}" value="{{ $method->code }}" 
                                    data-cost="{{ $method->cost }}" 
                                    {{ old('shipping_method') == $method->code ? 'checked' : '' }} required>
                                <label class="form-check-label" for="shipping_{{ $method->code }}">
                                    {{ $method->name }}
                                    <p class="text-muted small mb-0">{{ $method->description }}</p>
                                    <p class="text-primary small mb-0">{{ $method->formatted_cost }}</p>
                                </label>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Metode Pembayaran</h5>
                    </div>
                    <div class="card-body">
                        @foreach($paymentMethods as $key => $method)
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="payment_method" 
                                    id="payment_{{ $key }}" value="{{ $key }}"
                                    {{ old('payment_method') == $key ? 'checked' : '' }} required>
                                <label class="form-check-label" for="payment_{{ $key }}">
                                    {{ $method }}
                                </label>
                            </div>
                        @endforeach
                    </div>
                </div>
            </form>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                        <h5 class="mb-0">Ringkasan Pesanan</h5>
                </div>
                <div class="card-body">
                    @foreach($cart->items as $item)
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h6 class="mb-0">{{ $item->product->name }}</h6>
                                <small class="text-muted">Jumlah: {{ $item->quantity }}</small>
                            </div>
                            <span>Rp {{ number_format($item->subtotal) }}</span>
                        </div>
                    @endforeach

                    <hr>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal</span>
                        <span>Rp {{ number_format($cart->total) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Shipping</span>
                        <span id="shipping-cost">-</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="fw-bold">Total</span>
                        <span class="fw-bold" id="total-amount">-</span>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary" form="checkoutForm">
                            Buat Pesanan
                        </button>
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
    const subtotal = {{ $cart->total }};
    const shippingInputs = document.querySelectorAll('input[name="shipping_method"]');
    const shippingCostElement = document.getElementById('shipping-cost');
    const totalAmountElement = document.getElementById('total-amount');

    function updateTotal() {
        const selectedShipping = document.querySelector('input[name="shipping_method"]:checked');
        if (selectedShipping) {
            const shippingCost = parseFloat(selectedShipping.dataset.cost);
            const total = subtotal + shippingCost;

            shippingCostElement.textContent = `Rp ${numberFormat(shippingCost)}`;
            totalAmountElement.textContent = `Rp ${numberFormat(total)}`;
        } else {
            shippingCostElement.textContent = '-';
            totalAmountElement.textContent = `Rp ${numberFormat(subtotal)}`;
        }
    }

    shippingInputs.forEach(input => {
        input.addEventListener('change', updateTotal);
    });

    // Initialize total if a shipping method is already selected
    updateTotal();

    // Form validation
    const form = document.getElementById('checkoutForm');
    form.addEventListener('submit', function(e) {
        const selectedShipping = document.querySelector('input[name="shipping_method"]:checked');
        const selectedPayment = document.querySelector('input[name="payment_method"]:checked');

        if (!selectedShipping || !selectedPayment) {
            e.preventDefault();
            alert('Silakan pilih metode pengiriman dan pembayaran');
        }
    });

    function numberFormat(number) {
        return new Intl.NumberFormat('id-ID', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        }).format(number);
    }
});
</script>
@endpush
