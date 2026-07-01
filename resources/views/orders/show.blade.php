@extends('layouts.app')

@section('title', 'Detail Pesanan')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Order #{{ $order->order_number }}</h5>
                        <div>
                            {!! $order->status_badge !!}
                            {!! $order->payment_status_badge !!}
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="mb-3">Informasi Pengiriman</h6>
                            <p class="mb-1"><strong>{{ $order->shipping_address['name'] }}</strong></p>
                            <p class="mb-1">{{ $order->shipping_address['phone'] }}</p>
                            <p class="mb-1">{{ $order->shipping_address['address'] }}</p>
                            <p class="mb-1">{{ $order->shipping_address['city'] }}, {{ $order->shipping_address['postal_code'] }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="mb-3">Informasi Pesanan</h6>
                            <p class="mb-1"><strong>Tanggal Pesanan:</strong> {{ $order->created_at->format('d M Y H:i') }}</p>
                            <p class="mb-1"><strong>Metode Pembayaran:</strong> {{ ucfirst($order->payment_method) }}</p>
                            <p class="mb-1"><strong>Metode Pengiriman:</strong> {{ ucfirst($order->shipping_method) }}</p>
                            @if($order->notes)
                                <p class="mb-1"><strong>Catatan:</strong> {{ $order->notes }}</p>
                            @endif
                        </div>
                    </div>

                    <h6 class="mb-3">Item Pesanan</h6>
                    @foreach($order->items as $item)
                        <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                            <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" 
                                class="img-fluid rounded" style="width: 60px; height: 60px; object-fit: cover;">
                            <div class="ms-3 flex-grow-1">
                                <h6 class="mb-1">{{ $item->product->name }}</h6>
                                <p class="mb-0 text-muted">
                                    {{ $item->quantity }} x Rp {{ number_format($item->price) }}
                                </p>
                            </div>
                            <div class="text-end">
                                <span class="fw-bold">Rp {{ number_format($item->price * $item->quantity) }}</span>
                            </div>
                        </div>
                    @endforeach

                    <div class="mt-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal</span>
                            <span>Rp {{ number_format($order->total - $order->shipping_cost) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Biaya Pengiriman</span>
                            <span>Rp {{ number_format($order->shipping_cost) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="fw-bold">Total</span>
                            <span class="fw-bold">Rp {{ number_format($order->total) }}</span>
                        </div>
                    </div>

                    @if($order->payment_method === 'bank_transfer' && $order->payment_status === 'pending')
                        <div class="alert alert-info mt-4 mb-0">
                            <h6 class="alert-heading">Instruksi Pembayaran</h6>
                            <p class="mb-0">Silakan transfer total pembayaran ke:</p>
                            <ul class="mb-0">
                                <li>Bank: BCA</li>
                                <li>Account Number: 1234567890</li>
                                <li>Account Name: Your Store Name</li>
                            </ul>
                            <p class="mb-0 mt-2">
                                Setelah melakukan pembayaran, silakan hubungi layanan pelanggan kami dengan nomor pesanan Anda 
                                untuk mengkonfirmasi pembayaran Anda.
                            </p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="text-center mt-4">
                <a href="{{ route('customer.orders.index') }}" class="btn btn-secondary">Kembali ke Daftar Pesanan</a>
            </div>
        </div>
    </div>
</div>
@endsection
