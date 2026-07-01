@extends('layouts.frontend')

@section('title', 'Order #' . $order->order_number . ' - Dapurani')

@section('content')
    <!-- Order Detail -->
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    @if(session('success'))
                        <div class="alert alert-success mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body">
                            <h4 class="card-title mb-4">Detail Pesanan #{{ $order->order_number }}</h4>
                            
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <h6>Status Pesanan</h6>
                                    <span class="badge bg-{{ $order->status === 'pending' ? 'warning' : ($order->status === 'completed' ? 'success' : 'info') }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </div>
                                <div class="col-md-6">
                                    <h6>Status Pembayaran</h6>
                                    <span class="badge bg-{{ $order->payment_status === 'pending' ? 'warning' : ($order->payment_status === 'paid' ? 'success' : 'danger') }}">
                                        {{ ucfirst($order->payment_status) }}
                                    </span>
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <h6>Tanggal Pesanan</h6>
                                    <p>{{ $order->created_at->format('d F Y H:i') }}</p>
                                </div>
                                <div class="col-md-6">
                                    <h6>Metode Pembayaran</h6>
                                    <p>{{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</p>
                                </div>
                            </div>

                            <hr>

                            <h5 class="mb-3">Alamat Pengiriman</h5>
                            <p class="mb-1">{{ $order->shipping_address['name'] }}</p>
                            <p class="mb-1">{{ $order->shipping_address['phone'] }}</p>
                            <p class="mb-1">{{ $order->shipping_address['address'] }}</p>

                            <hr>

                            <h5 class="mb-3">Item Pesanan</h5>
                            @foreach($order->items as $item)
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <h6 class="mb-1">{{ $item->product->name }}</h6>
                                        <p class="mb-0 text-muted">
                                            {{ $item->quantity }}x @ Rp {{ number_format($item->price, 0, ',', '.') }}
                                        </p>
                                    </div>
                                    <div>
                                        <span class="fw-bold">
                                            Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach

                            <hr>

                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal</span>
                                <span>Rp {{ number_format($order->total - $order->shipping_cost, 0, ',', '.') }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Ongkos Kirim ({{ ucfirst(str_replace('_', ' ', $order->shipping_method)) }})</span>
                                <span>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-4">
                                <span class="fw-bold">Total</span>
                                <span class="fw-bold">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                            </div>

                            @if($order->notes)
                                <hr>
                                <h6>Catatan:</h6>
                                <p class="mb-0">{{ $order->notes }}</p>
                            @endif
                        </div>
                    </div>

                    @if($order->payment_status === 'pending')
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title mb-4">Instruksi Pembayaran</h5>
                                @if($order->payment_method === 'bank_transfer')
                                    <p>Silakan transfer ke rekening berikut:</p>
                                    <div class="alert alert-info">
                                        <p class="mb-1"><strong>Bank BCA</strong></p>
                                        <p class="mb-1">No. Rekening: 1234567890</p>
                                        <p class="mb-0">a.n. PT Dapurani Indonesia</p>
                                    </div>
                                    <p>Jumlah yang harus ditransfer: <strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong></p>
                                    <p class="mb-0">Setelah melakukan pembayaran, mohon konfirmasi melalui WhatsApp ke nomor <a href="https://wa.me/6281234567890" target="_blank">0812-3456-7890</a></p>
                                @else
                                    <p class="mb-0">Silakan siapkan uang tunai sebesar <strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong> saat pesanan tiba.</p>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
