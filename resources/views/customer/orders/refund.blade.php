@extends('layouts.frontend')

@section('title', 'Status Pengembalian Dana')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Status Pengembalian Dana #{{ $order->order_number }}</h5>
                        <span class="badge bg-{{ $order->status === \App\Models\Order::STATUS_REFUNDED ? 'success' : 'warning' }}">
                            {{ $order->status === \App\Models\Order::STATUS_REFUNDED ? 'Dana Telah Dikembalikan' : 'Dalam Proses' }}
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        @php
                            $statuses = [
                                'cancelled' => 'Pesanan Dibatalkan',
                                'refund_requested' => 'Permintaan Pengembalian Dana',
                                'refund_approved' => 'Pengembalian Dana Disetujui',
                                'refund_processing' => 'Proses Pengembalian Dana',
                                'refunded' => 'Dana Telah Dikembalikan'
                            ];
                            
                            $currentStatus = $order->status === 'refunded' ? 'refunded' : 'refund_processing';
                            $currentIndex = array_search($currentStatus, array_keys($statuses));
                        @endphp

                        @foreach($statuses as $status => $label)
                            @php
                                $isActive = array_search($status, array_keys($statuses)) <= $currentIndex;
                                $isCurrent = $status === $currentStatus;
                            @endphp
                            <div class="timeline-item {{ $isActive ? 'active' : '' }}">
                                <div class="timeline-marker">
                                    @if($isActive)
                                        @if($isCurrent)
                                            <i class="fas fa-spinner fa-spin"></i>
                                        @else
                                            <i class="fas fa-check"></i>
                                        @endif
                                    @endif
                                </div>
                                <div class="timeline-content">
                                    <h6 class="mb-1">{{ $label }}</h6>
                                    @if($isCurrent)
                                        @if($order->status === 'refunded')
                                            <p class="text-muted small mb-0">Dana telah dikembalikan pada {{ $order->updated_at->format('d M Y H:i') }}</p>
                                            @if($order->refund_method)
                                                <p class="text-muted small">
                                                    Metode pengembalian: {{ $order->refund_method }}
                                                    @if($order->refund_reference)
                                                        <br>Referensi: {{ $order->refund_reference }}
                                                    @endif
                                                </p>
                                            @endif
                                        @else
                                            <p class="text-muted small">Permintaan Anda sedang diproses. Kami akan mengirimkan notifikasi saat dana sudah dikembalikan.</p>
                                        @endif
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4">
                        <h6>Detail Pengembalian Dana</h6>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <tbody>
                                    <tr>
                                        <th class="w-50">Nomor Pesanan</th>
                                        <td>#{{ $order->order_number }}</td>
                                    </tr>
                                    <tr>
                                        <th>Tanggal Pembatalan</th>
                                        <td>{{ $order->cancelled_at ? $order->cancelled_at->format('d M Y H:i') : '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Total Pengembalian</th>
                                        <td class="fw-bold">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Status</th>
                                        <td>
                                            <span class="badge bg-{{ $order->status === 'refunded' ? 'success' : 'warning' }}">
                                                {{ $order->status === 'refunded' ? 'Selesai' : 'Dalam Proses' }}
                                            </span>
                                        </td>
                                    </tr>
                                    @if($order->refund_notes)
                                        <tr>
                                            <th>Catatan</th>
                                            <td>{{ $order->refund_notes }}</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="mt-4">
                        <h6>Butuh Bantuan?</h6>
                        <p>Jika Anda memiliki pertanyaan mengenai pengembalian dana, silakan hubungi tim dukungan pelanggan kami.</p>
                        <a href="{{ route('contact') }}" class="btn btn-outline-primary">
                            <i class="fas fa-headset me-2"></i>Hubungi Dukungan
                        </a>
                        <a href="{{ route('customer.orders.show', $order->order_number) }}" class="btn btn-primary">
                            <i class="fas fa-arrow-left me-2"></i>Kembali ke Detail Pesanan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .timeline {
        position: relative;
        padding-left: 30px;
        margin: 0 0 30px;
    }
    .timeline-item {
        position: relative;
        padding-bottom: 20px;
        border-left: 2px solid #dee2e6;
        padding-left: 30px;
    }
    .timeline-item:last-child {
        border-left: 2px solid transparent;
    }
    .timeline-marker {
        position: absolute;
        left: -11px;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: #fff;
        border: 2px solid #dee2e6;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .timeline-item.active .timeline-marker {
        background: #0d6efd;
        border-color: #0d6efd;
        color: #fff;
    }
    .timeline-content {
        padding-bottom: 20px;
    }
    .timeline-item:last-child .timeline-content {
        padding-bottom: 0;
    }
</style>
@endpush
@endsection
