@extends('layouts.frontend')

@section('content')
    <!-- Checkout Content -->
    <section class="py-5">
        <div class="container">
            <h2 class="mb-4">Checkout</h2>

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <form id="checkout-form" action="{{ route('customer.orders.store') }}" method="POST">
                @csrf
                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif
                <div class="row">
                    <!-- Shipping Information -->
                    <div class="col-lg-8">
                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-body">
                                <h5 class="card-title mb-4">Informasi Pengiriman</h5>
                                
                                <div class="mb-3">
                                    <label for="name" class="form-label">Nama Lengkap</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name', $customer->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="phone" class="form-label">Nomor Telepon</label>
                                    <input type="tel" class="form-control @error('phone') is-invalid @enderror" 
                                           id="phone" name="phone" value="{{ old('phone', $customer->phone) }}" required>
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="address" class="form-label">Alamat Lengkap</label>
                                    <textarea class="form-control @error('address') is-invalid @enderror" 
                                              id="address" name="address" rows="3" required>{{ old('address', $customer->address) }}</textarea>
                                    @error('address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="shipping_method" class="form-label">Metode Pengiriman</label>
                                    <select class="form-select @error('shipping_method') is-invalid @enderror" 
                                            id="shipping_method" name="shipping_method" required>
                                        <option value="">Pilih metode pengiriman...</option>
                                        @foreach($shippingMethods as $method)
                                            <option value="{{ $method->code }}" 
                                                    data-cost="{{ $method->cost }}"
                                                    {{ old('shipping_method', 'regular') == $method->code ? 'selected' : '' }}>
                                                {{ $method->name }} - Rp {{ number_format($method->cost, 0, ',', '.') }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('shipping_method')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="payment_method" class="form-label">Metode Pembayaran</label>
                                    <select class="form-select @error('payment_method') is-invalid @enderror" 
                                            id="payment_method" name="payment_method" required>
                                        <option value="">Pilih metode pembayaran...</option>
                                        @foreach($paymentMethods as $key => $value)
                                            <option value="{{ $key }}" 
                                                    {{ old('payment_method', 'bank_transfer') == $key ? 'selected' : '' }}>
                                                {{ $value }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('payment_method')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="notes" class="form-label">Catatan (Opsional)</label>
                                    <textarea class="form-control @error('notes') is-invalid @enderror" 
                                              id="notes" name="notes" rows="3">{{ old('notes') }}</textarea>
                                    @error('notes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Order Summary -->
                    <div class="col-lg-4">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title mb-4">Ringkasan Pesanan</h5>
                                
                                @foreach($items as $item)
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>{{ $item->product->name }} ({{ $item->quantity }}x)</span>
                                        <span>Rp {{ $item->formatted_subtotal }}</span>
                                    </div>
                                @endforeach

                                <hr>

                                <div class="d-flex justify-content-between mb-2">
                                    <span>Subtotal</span>
                                    <span>Rp {{ number_format($cart->total, 0, ',', '.') }}</span>
                                </div>

                                <div class="d-flex justify-content-between mb-2">
                                    <span>Ongkos Kirim</span>
                                    <span id="shipping-cost">Rp 0</span>
                                </div>

                                <hr>

                                <div class="d-flex justify-content-between mb-3">
                                    <span class="fw-bold">Total</span>
                                    <span class="fw-bold" id="grand-total">Rp {{ number_format($cart->total, 0, ',', '.') }}</span>
                                </div>

                                <button type="submit" class="btn btn-primary w-100">
                                    Buat Pesanan
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const shippingMethodSelect = document.getElementById('shipping_method');
    const shippingCostSpan = document.getElementById('shipping-cost');
    const grandTotalSpan = document.getElementById('grand-total');
    const subtotal = {{ $cart->total ?? 0 }};
    const checkoutForm = document.getElementById('checkout-form');

    function updateTotal() {
        const selectedOption = shippingMethodSelect.options[shippingMethodSelect.selectedIndex];
        const shippingCost = selectedOption.value ? parseInt(selectedOption.dataset.cost) : 0;
        const grandTotal = subtotal + shippingCost;

        shippingCostSpan.textContent = `Rp ${shippingCost.toLocaleString('id-ID')}`;
        grandTotalSpan.textContent = `Rp ${grandTotal.toLocaleString('id-ID')}`;
    }

    shippingMethodSelect.addEventListener('change', updateTotal);
    updateTotal();

    // Handle form submission
    checkoutForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Disable submit button to prevent double submission
        const submitBtn = this.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memproses...';

        // Submit the form
        this.submit();
    });
});
</script>
@endpush
