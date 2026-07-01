@extends('layouts.frontend')

@section('title', 'Pesanan Saya')

@section('content')
<!-- Page Header -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h1 class="display-4">Pesanan Saya</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center bg-transparent">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Pesanan</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- Orders Content -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                    @if($orders->isEmpty())
                        <div class="text-center py-5">
                            <i class="fas fa-box fa-3x text-muted mb-3"></i>
                            <h5>Belum ada pesanan</h5>
                            <p class="text-muted">Anda belum memiliki pesanan. Mulai belanja sekarang!</p>
                            <a href="{{ route('shop.index') }}" class="btn btn-primary">Mulai Belanja</a>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>No. Pesanan</th>
                                        <th>Tanggal</th>
                                        <th>Total</th>
                                        <th>Pengiriman</th>
                                        <th>Status</th>
                                        <th>Status Pembayaran</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($orders as $order)
                                        <tr>
                                            <td>{{ $order->order_number }}</td>
                                            <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                                            <td>{{ $order->formatted_total }}</td>
                                            <td>{{ ucfirst($order->shipping_method) }} ({{ $order->formatted_shipping_cost }})</td>
                                            <td>
    <span class="badge bg-{{ $order->status_color ?? 'secondary' }}">
    {{ $order->status_label ?? ucfirst($order->status) }}
</span>
@if($order->shipping)
    <br>
    <span class="badge bg-{{ 
        $order->shipping->status == 'menunggu_diambil' ? 'warning' : 
        ($order->shipping->status == 'sudah_dikirim' ? 'info' : 
        ($order->shipping->status == 'sudah_diterima' ? 'success' : 'secondary')) 
    }}">
        {{ 
            $order->shipping->status == 'menunggu_diambil' ? 'Menunggu diambil Kurir' : 
            ($order->shipping->status == 'sudah_dikirim' ? 'Dikirim' : 
            ($order->shipping->status == 'sudah_diterima' ? 'Diterima' : ucfirst(str_replace('_', ' ', $order->shipping->status)))) 
        }}
    </span>
@endif
</td>
                                            <td>{!! $order->payment_status_badge !!}</td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('customer.orders.show', $order->order_number) }}" class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-eye me-1"></i>Detail
                                                    </a>
                                                    @if($order->payment_status === 'pending')
                                                        <a href="{{ route('customer.orders.show', $order->order_number) }}#payment-confirmation" class="btn btn-sm btn-outline-success">
                                                            <i class="fas fa-receipt me-1"></i>Konfirmasi
                                                        </a>
                                                    @endif
                                                    @if((in_array($order->status, ['shipping', 'dikirim', 'menunggu_diambil_kurir']) || ($order->shipping && in_array($order->shipping->status, ['sudah_dikirim']))) && !$order->customer_verified_at)
                                                        <a href="{{ route('customer.orders.show', $order->order_number) }}#confirm-receipt" class="btn btn-sm btn-success">
                                                            <i class="fas fa-check me-1"></i>Konfirmasi Penerimaan
                                                        </a>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4">
                            {{ $orders->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
