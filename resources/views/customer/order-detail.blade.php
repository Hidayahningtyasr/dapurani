@extends('layouts.frontend')

@section('title', 'Detail Pesanan #' . $order->order_number)

@section('content')
<!-- Page Header -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h1 class="display-4">Detail Pesanan</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center bg-transparent">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('customer.orders.index') }}">Pesanan</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Detail</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- Order Detail Content -->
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
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="card-title mb-0">Pesanan #{{ $order->order_number }}</h4>
                            <div>
                                {!! $order->status_badge !!}
                                {!! $order->payment_status_badge !!}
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
                        @php $shipping = json_decode($order->shipping_address, true); @endphp
                        <p class="mb-1">{{ $shipping['name'] }}</p>
                        <p class="mb-1">{{ $shipping['phone'] }}</p>
                        <p class="mb-1">{{ $shipping['address'] }}</p>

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
                            <span>{{ $order->formatted_subtotal }}</span>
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
                    <div class="card border-0 shadow-sm mb-4">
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
                            @else
                                <p class="mb-0">Silakan siapkan uang tunai sebesar <strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong> saat pesanan tiba.</p>
                            @endif
                        </div>
                    </div>

                    @if($order->payment_method === 'bank_transfer')
                        <div id="payment-confirmation" class="card border-0 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title mb-4">Konfirmasi Pembayaran</h5>
                                <form action="{{ route('customer.orders.confirm-payment', $order->order_number) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="bank_name" class="form-label">Bank Pengirim</label>
                                        <input type="text" class="form-control @error('bank_name') is-invalid @enderror" id="bank_name" name="bank_name" required>
                                        @error('bank_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="account_name" class="form-label">Nama Rekening</label>
                                        <input type="text" class="form-control @error('account_name') is-invalid @enderror" id="account_name" name="account_name" required>
                                        @error('account_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="transfer_amount" class="form-label">Jumlah Transfer</label>
                                        <div class="input-group">
                                            <span class="input-group-text">Rp</span>
                                            <input type="number" class="form-control @error('transfer_amount') is-invalid @enderror" id="transfer_amount" name="transfer_amount" value="{{ $order->total }}" required>
                                        </div>
                                        @error('transfer_amount')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-4">
                                        <label for="proof_of_payment" class="form-label">Bukti Transfer</label>
                                        <input type="file" class="form-control @error('proof_of_payment') is-invalid @enderror" id="proof_of_payment" name="proof_of_payment" accept="image/*" required>
                                        <div class="form-text">Upload bukti transfer dalam format gambar (JPG, PNG, etc)</div>
                                        @error('proof_of_payment')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <button type="submit" class="btn btn-primary w-100">Kirim Konfirmasi</button>
                                </form>
                            </div>
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
