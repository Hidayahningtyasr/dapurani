@extends('layouts.frontend')

@section('title', 'Batalkan Pesanan')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Batalkan Pesanan #{{ $order->order_number }}</h5>
                </div>
                <div class="card-body">
                    @if($order->status === \App\Models\Order::STATUS_CANCELLED)
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            Pesanan ini sudah dibatalkan.
                        </div>
                    @elseif($order->status === \App\Models\Order::STATUS_PENDING || $order->status === \App\Models\Order::STATUS_PROCESSING)
                        <form id="cancelOrderForm" action="{{ route('customer.orders.cancel', $order->order_number) }}" method="POST">
                            @csrf
                            @method('PUT')
                            
                            <div class="mb-4">
                                <h6>Alasan Pembatalan</h6>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="reason" id="reason1" value="Pesanan dibatalkan" checked>
                                    <label class="form-check-label" for="reason1">
                                        Saya ingin membatalkan pesanan
                                    </label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="reason" id="reason2" value="Pesanan ganda">
                                    <label class="form-check-label" for="reason2">
                                        Pesanan ganda
                                    </label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="reason" id="reason3" value="Ingin memesan dengan metode pembayaran lain">
                                    <label class="form-check-label" for="reason3">
                                        Ingin memesan dengan metode pembayaran lain
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="reason" id="reason4" value="Lainnya">
                                    <label class="form-check-label" for="reason4">
                                        Lainnya
                                    </label>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="notes" class="form-label">Catatan Tambahan (Opsional)</label>
                                <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Berikan penjelasan lebih lanjut mengenai pembatalan pesanan Anda"></textarea>
                            </div>

                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                Dengan menekan tombol "Batalkan Pesanan", pesanan Anda akan dibatalkan. Jika sudah melakukan pembayaran, dana akan dikembalikan sesuai dengan kebijakan pengembalian dana kami.
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('customer.orders.show', $order->order_number) }}" class="btn btn-outline-secondary">Kembali</a>
                                <button type="submit" class="btn btn-danger" id="submitButton">
                                    <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                                    Batalkan Pesanan
                                </button>
                            </div>
                        </form>
                    @else
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Pesanan tidak dapat dibatalkan karena sudah dalam proses pengiriman. Silakan hubungi customer service untuk bantuan lebih lanjut.
                        </div>
                        <a href="{{ route('customer.orders.show', $order->order_number) }}" class="btn btn-primary">Kembali ke Detail Pesanan</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('cancelOrderForm').addEventListener('submit', function(e) {
        const submitButton = document.getElementById('submitButton');
        const spinner = submitButton.querySelector('.spinner-border');
        
        submitButton.disabled = true;
        spinner.classList.remove('d-none');
    });
</script>
@endpush
@endsection
