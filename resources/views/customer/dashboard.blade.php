@extends('layouts.frontend')

@section('title', 'Dashboard')

@section('content')
<div class="container py-5">
        <div class="row">
        <div class="col-lg-3">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="flex-shrink-0">
                            <img src="{{ asset('assets/img/avatar.png') }}" alt="Avatar" class="rounded-circle" width="60">
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="mb-1">{{ Auth::user()->name }}</h6>
                            <p class="text-muted small mb-0">{{ Auth::user()->email }}</p>
                        </div>
                    </div>
                    <hr>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a href="{{ route('customer.dashboard') }}" class="nav-link active">
                                <i class="fas fa-home me-2"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('customer.orders.index') }}" class="nav-link">
                                <i class="fas fa-box me-2"></i> Pesanan Saya
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('customer.profile') }}" class="nav-link">
                                <i class="fas fa-user me-2"></i> Profil
                            </a>
                        </li>
                        <li class="nav-item">
                            <form action="{{ route('customer.logout') }}" method="POST" class="d-inline">
            </div>
        </div>
    </div>
</section>

<!-- Dashboard Content -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h4 class="mb-4">Selamat datang, {{ Auth::guard('customer')->user()->name }}!</h4>
                        <div class="row">
                            <div class="col-md-4 mb-4 mb-md-0">
                                <div class="card h-100 border-0 shadow-sm">
                                    <div class="card-body text-center">
                                        <i class="fas fa-shopping-bag fa-3x text-primary mb-3"></i>
                                        <h5 class="card-title">Pesanan Saya</h5>
                                        <p class="card-text">Lihat status dan riwayat pesanan Anda</p>
                                        <a href="{{ route('customer.orders.index') }}" class="btn btn-outline-primary">Lihat Pesanan</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-4 mb-md-0">
                                <div class="card h-100 border-0 shadow-sm">
                                    <div class="card-body text-center">
                                        <i class="fas fa-user fa-3x text-primary mb-3"></i>
                                        <h5 class="card-title">Profil Saya</h5>
                                        <p class="card-text">Kelola informasi profil Anda</p>
                                        <a href="{{ route('customer.profile') }}" class="btn btn-outline-primary">Edit Profil</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card h-100 border-0 shadow-sm">
                                    <div class="card-body text-center">
                                        <i class="fas fa-store fa-3x text-primary mb-3"></i>
                                        <h5 class="card-title">Belanja</h5>
                                        <p class="card-text">Jelajahi produk-produk terbaru kami</p>
                                        <a href="{{ route('shop.index') }}" class="btn btn-outline-primary">Mulai Belanja</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="mb-4">Pesanan Terbaru</h5>
                        @if($recentOrders->count() > 0)
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>No. Pesanan</th>
                                            <th>Tanggal</th>
                                            <th>Total</th>
                                            <th>Status</th>
                                            <th>Status Pembayaran</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($recentOrders as $order)
                                            <tr>
                                                <td>{{ $order->order_number }}</td>
                                                <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                                                <td>{{ $order->formatted_total }}</td>
                                                <td>{!! $order->status_badge !!}</td>
                                                <td>{!! $order->payment_status_badge !!}</td>
                                                <td>
                                                    <a href="{{ route('customer.orders.show', $order->order_number) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-4">
                                <i class="fas fa-box fa-3x text-muted mb-3"></i>
                                <h5>Belum ada pesanan</h5>
                                <p class="text-muted">Anda belum memiliki pesanan. Mulai belanja sekarang!</p>
                                <a href="{{ route('shop.index') }}" class="btn btn-primary">Mulai Belanja</a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
