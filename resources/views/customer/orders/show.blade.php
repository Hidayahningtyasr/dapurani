@extends('layouts.frontend')

@section('title', 'Detail Pesanan')

@section('content')
<!-- Page Header -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1 class="h3">Detail Pesanan #{{ $order->order_number }}</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent p-0">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('customer.orders.index') }}">Pesanan Saya</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Detail Pesanan</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- Order Content -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <!-- Order Details -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="card-title mb-0">Produk yang Dipesan</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Produk</th>
                                        <th class="text-end">Harga</th>
                                        <th class="text-center">Jumlah</th>
                                        <th class="text-end">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->items as $item)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="{{ asset($item->product->primary_image) }}" alt="{{ $item->product->name }}" class="img-fluid rounded" style="width: 50px;">
                                                <div class="ms-3">
                                                    <h6 class="mb-0">{{ $item->product->name }}</h6>
                                                    @if($item->attributes)
                                                        <small class="text-muted">
                                                            @foreach($item->attributes as $attribute)
                                                                {{ $attribute->name }}: {{ $attribute->value }}<br>
                                                            @endforeach
                                                        </small>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-end">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                        <td class="text-center">{{ $item->quantity }}</td>
                                        <td class="text-end">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="bg-light">
                                    <tr>
                                        <td colspan="3" class="text-end"><strong>Subtotal:</strong></td>
                                        <td class="text-end">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="3" class="text-end"><strong>Pengiriman:</strong></td>
                                        <td class="text-end">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</td>
                                    </tr>
                                    @if($order->discount > 0)
                                    <tr>
                                        <td colspan="3" class="text-end"><strong>Diskon:</strong></td>
                                        <td class="text-end">-Rp {{ number_format($order->discount, 0, ',', '.') }}</td>
                                    </tr>
                                    @endif
                                    <tr>
                                        <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                        <td class="text-end"><strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Info -->
            <div class="col-lg-4">
                <!-- Status -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="card-title mb-0">Status Pesanan</h5>
                    </div>
                    <div class="card-body">
                            <div class="mb-3">
                                <strong>Status Pesanan:</strong>
                                <div class="mt-2">
                                    {!! $order->status_badge !!}
                                </div>
                            </div>

                            @if($order->status !== 'completed' && $order->confirmation_status)
    <div class="mb-3">
        <strong>Status Konfirmasi:</strong>
        <dl class="row mb-0">
            <dt class="col-sm-4">Status Konfirmasi:</dt>
            <dd class="col-sm-8">
                {!! $order->confirmation_status_badge !!}
            </dd>
        </dl>
    </div>
@endif



                            @if((in_array($order->status, ['shipping', 'dikirim', 'menunggu_diambil_kurir']) || ($order->shipping && in_array($order->shipping->status, ['sudah_dikirim']))) && !$order->customer_verified_at)
                                <div class="mt-3">
                                    <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#confirmReceiptModal">
                                        <i class="fas fa-check-circle me-1"></i> Konfirmasi Penerimaan & Ulasan
                                    </button>
                                </div>
                            @endif

                            @if($order->status === 'completed' && $order->review)
                                <div class="mt-4 border-top pt-3">
                                    <h6>Ulasan Anda</h6>
                                    <div class="d-flex align-items-center mb-2">
                                        <div class="me-2">Rating:</div>
                                        <div class="text-warning">
                                            @for($i = 1; $i <= 5; $i++)
                                                @if($i <= $order->review->rating)
                                                    <i class="fas fa-star"></i>
                                                @else
                                                    <i class="far fa-star"></i>
                                                @endif
                                            @endfor
                                        </div>
                                    </div>
                                    <p class="mb-0">{{ $order->review->review }}</p>
                                </div>
                            @endif
                            
                            @if(in_array($order->status, [\App\Models\Order::STATUS_PENDING, \App\Models\Order::STATUS_PROCESSING]) && !$order->cancelled_at)
                                <div class="mt-4 border-top pt-3">
                                    <a href="{{ route('customer.orders.cancel.form', $order->order_number) }}" class="btn btn-outline-danger btn-sm">
                                        <i class="fas fa-times-circle me-1"></i> Batalkan Pesanan
                                    </a>
                                    <p class="small text-muted mt-1 mb-0">Anda dapat membatalkan pesanan yang belum diproses.</p>
                                </div>
                            @elseif($order->cancelled_at)
                                <div class="mt-4 border-top pt-3">
                                    <div class="alert alert-warning py-2 mb-0">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Pesanan ini telah dibatalkan pada {{ $order->cancelled_at->format('d M Y H:i') }}
                                        @if($order->cancellation_reason)
                                            <br><strong>Alasan:</strong> {{ $order->cancellation_reason }}
                                        @endif
                                    </div>
                                    
                                    @if($order->refund_status === 'pending')
                                        <div class="alert alert-info mt-2 py-2 mb-0">
                                            <i class="fas fa-info-circle me-1"></i>
                                            Permintaan pengembalian dana sedang diproses.
                                            <a href="{{ route('customer.orders.refund', $order->order_number) }}" class="alert-link">Lihat status pengembalian dana</a>
                                        </div>
                                    @elseif($order->refund_status === 'completed')
                                        <div class="alert alert-success mt-2 py-2 mb-0">
                                            <i class="fas fa-check-circle me-1"></i>
                                            Dana telah dikembalikan pada {{ $order->refund_processed_at?->format('d M Y H:i') }}
                                            @if($order->refund_method)
                                                <br><strong>Metode:</strong> {{ $order->refund_method }}
                                            @endif
                                            @if($order->refund_reference)
                                                <br><strong>Referensi:</strong> {{ $order->refund_reference }}
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            @endif
                                <div class="mt-2">
                                    @php
                                        $statusColors = [
                                            'pending' => 'warning',
                                            'processing' => 'info',
                                            'shipping' => 'primary',
                                            'dikirim' => 'primary',
                                            'diterima' => 'success',
                                            'menunggu_diambil_kurir' => 'warning',
                                            'completed' => 'success',
                                            'cancelled' => 'danger',
                                            'return_requested' => 'warning',
                                            'return_approved' => 'success',
                                            'return_shipping' => 'primary',
                                            'return_rejected' => 'danger',
                                            'refunded' => 'info'
                                        ];
                                        $statusLabels = [
                                            'pending' => 'Menunggu',
                                            'processing' => 'Diproses',
                                            'shipping' => 'Dikirim',
                                            'dikirim' => 'Dikirim',
                                            'diterima' => 'Diterima',
                                            'menunggu_diambil_kurir' => 'Menunggu Diambil Kurir',
                                            'completed' => 'Selesai',
                                            'cancelled' => 'Dibatalkan',
                                            'return_requested' => 'Permintaan Pengembalian',
                                            'return_approved' => 'Pengembalian Disetujui',
                                            'return_shipping' => 'Dalam Proses Pengembalian',
                                            'return_rejected' => 'Pengembalian Ditolak',
                                            'refunded' => 'Dana Dikembalikan'
                                        ];
                                    @endphp
                                    <span class="badge bg-{{ $statusColors[$order->status] ?? 'secondary' }} p-2">
                                        <i class="fas fa-circle-notch {{ in_array($order->status, ['processing', 'shipping', 'return_shipping']) ? 'fa-spin' : '' }} me-1"></i>
                                        {{ $statusLabels[$order->status] ?? ucfirst($order->status) }}
                                    </span>

                                    @if($order->payment_status === 'pending' && $order->payment_method === 'bank_transfer')
                                        <div class="mt-2">
                                            <a href="#payment-confirmation" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#uploadPaymentModal">
                                                <i class="fas fa-receipt me-1"></i>Upload Bukti Pembayaran
                                            </a>
                                        </div>

                        @if($order->status === 'completed' && $order->review)
                        <div class="mt-4 border-top pt-3">
                            <h6>Ulasan Anda</h6>
                            <div class="d-flex align-items-center mb-2">
                                <div class="me-2">Rating:</div>
                                <div class="text-warning">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $order->review->rating)
                                            <i class="fas fa-star"></i>
                                        @else
                                            <i class="far fa-star"></i>
                                        @endif
                                    @endfor
                                </div>
                            </div>
                            <p class="mb-0">{{ $order->review->review }}</p>
                        </div>
                        @endif
                                    @endif
                                </div>
                            </div>
                            <div class="mb-3">
                                <strong>Status Pembayaran:</strong>
                                <div class="mt-2">
                                    @php
                                        $paymentStatusColors = [
                                            'pending' => 'warning',
                                            'paid' => 'success',
                                            'failed' => 'danger',
                                            'refunded' => 'info'
                                        ];
                                        $paymentStatusLabels = [
                                            'pending' => 'Menunggu Pembayaran',
                                            'paid' => 'Sudah Dibayar',
                                            'failed' => 'Gagal',
                                            'refunded' => 'Dana Dikembalikan'
                                        ];
                                        $paymentStatusIcons = [
                                            'pending' => 'clock',
                                            'paid' => 'check-circle',
                                            'failed' => 'times-circle',
                                            'refunded' => 'undo'
                                        ];
                                    @endphp
                                    <span class="badge bg-{{ $paymentStatusColors[$order->payment_status] ?? 'secondary' }} p-2">
                                        <i class="fas fa-{{ $paymentStatusIcons[$order->payment_status] ?? 'circle' }} me-1"></i>
                                        {{ $paymentStatusLabels[$order->payment_status] ?? ucfirst($order->payment_status) }}
                                    </span>
                                </div>
                            </div>

    
                            <div class="mb-0">
                                <strong>Metode Pembayaran:</strong>
                                <div class="mt-2">
                                    @php
                                        $methodIcons = [
                                            'bank_transfer' => 'university',
                                            'cod' => 'money-bill-wave'
                                        ];
                                        $methodLabels = [
                                            'bank_transfer' => 'Transfer Bank',
                                            'cod' => 'Bayar di Tempat (COD)'
                                        ];
                                    @endphp
                                    <span class="badge bg-dark p-2">
                                        <i class="fas fa-{{ $methodIcons[$order->payment_method] ?? 'credit-card' }} me-1"></i>
                                        {{ $methodLabels[$order->payment_method] ?? ucfirst($order->payment_method) }}
                                    </span>
                                </div>
                            </div>
                    </div>
                </div>

                <!-- Payment Proof -->
                <div class="card border-0 shadow-sm mb-4" id="payment-confirmation">
                    <div class="card-header bg-white">
                        <h5 class="card-title mb-0">Bukti Pembayaran</h5>
                    </div>
                    <div class="card-body">
                        @if($order->payment_method !== 'bank_transfer')
                            <p class="text-muted mb-0">Tidak perlu upload bukti pembayaran untuk metode pembayaran ini.</p>
                        @elseif($order->paymentProof)
                            <dl class="row mb-0">
                                <dt class="col-sm-4">Bank:</dt>
                                <dd class="col-sm-8">{{ $order->paymentProof->bank_name }}</dd>

                                <dt class="col-sm-4">Atas Nama:</dt>
                                <dd class="col-sm-8">{{ $order->paymentProof->account_name }}</dd>

                                <dt class="col-sm-4">No. Rekening:</dt>
                                <dd class="col-sm-8">{{ $order->paymentProof->account_number }}</dd>

                                <dt class="col-sm-4">Jumlah:</dt>
                                <dd class="col-sm-8">Rp {{ number_format($order->paymentProof->amount, 0, ',', '.') }}</dd>

                                <dt class="col-sm-4">Bukti:</dt>
                                <dd class="col-sm-8">
                                    <a href="{{ asset($order->paymentProof->file_path) }}" target="_blank">
                                        <img src="{{ asset($order->paymentProof->file_path) }}" alt="Bukti Pembayaran" class="img-thumbnail" style="max-height: 150px;">
                                    </a>
                                </dd>
                            </dl>
                        @elseif($order->payment_status === 'pending')
                            <div class="alert alert-warning mb-4">
                                <i class="fas fa-exclamation-triangle me-2"></i>Silakan transfer ke rekening berikut dan upload bukti pembayaran.
                            </div>

                            <div class="card mb-4">
                                <div class="card-body bg-light">
                                    <h6 class="card-title">Informasi Rekening</h6>
                                    <p class="card-text mb-0">
                                        <strong>Bank:</strong> BCA<br>
                                        <strong>No. Rekening:</strong> 1234567890<br>
                                        <strong>Atas Nama:</strong> PT Dapurani Indonesia<br>
                                        <strong>Jumlah:</strong> Rp {{ number_format($order->total, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>

                            <form action="{{ route('customer.orders.upload-payment', $order->order_number) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="mb-3">
                                    <label for="bank_name" class="form-label">Bank Pengirim</label>
                                    <input type="text" class="form-control @error('bank_name') is-invalid @enderror" 
                                        id="bank_name" name="bank_name" value="{{ old('bank_name') }}" required>
                                    @error('bank_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="account_name" class="form-label">Nama Rekening Pengirim</label>
                                    <input type="text" class="form-control @error('account_name') is-invalid @enderror" 
                                           id="account_name" name="account_name" value="{{ old('account_name') }}" required>
                                    @error('account_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="amount" class="form-label">Jumlah Transfer</label>
                                    <input type="number" class="form-control @error('amount') is-invalid @enderror" 
                                           id="amount" name="amount" value="{{ old('amount', $order->total) }}" required>
                                    @error('amount')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="payment_proof" class="form-label">Bukti Transfer</label>
                                    <input type="file" class="form-control @error('payment_proof') is-invalid @enderror" 
                                           id="payment_proof" name="payment_proof" accept="image/*" required>
                                    @error('payment_proof')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="notes" class="form-label">Catatan (opsional)</label>
                                    <textarea class="form-control @error('notes') is-invalid @enderror" 
                                              id="notes" name="notes" rows="2">{{ old('notes') }}</textarea>
                                    @error('notes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-upload me-1"></i>Upload Bukti Pembayaran
                                </button>
                            </form>
                        @else
                            <div class="alert alert-info mb-0">
                                <i class="fas fa-info-circle me-2"></i>Bukti pembayaran sudah dikirim dan sedang menunggu konfirmasi dari admin.
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Shipping -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="card-title mb-0">Informasi Pengiriman</h5>
                    </div>
                    <div class="card-body">
                        <address class="mb-0">
                            <strong>{{ $order->shipping_name }}</strong><br>
                            {{ $order->shipping_address }}<br>
                            {{ $order->shipping_city }}, {{ $order->shipping_province }}<br>
                            {{ $order->shipping_postal_code }}<br>
                            Phone: {{ $order->shipping_phone }}
                        </address>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Penerimaan -->
<div class="modal fade" id="confirmReceiptModal" tabindex="-1" aria-labelledby="confirmReceiptModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="confirmReceiptForm" action="{{ route('customer.orders.confirm-receipt', $order->order_number) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmReceiptModalLabel">Konfirmasi Penerimaan & Ulasan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Pilih Tindakan</label>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="action_type" id="actionConfirm" value="confirm" checked>
                            <label class="form-check-label" for="actionConfirm">
                                Konfirmasi & Beri Ulasan
                            </label>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="radio" name="action_type" id="actionReturn" value="return">
                            <label class="form-check-label" for="actionReturn">
                                Ajukan Pengembalian
                            </label>
                        </div>
                    </div>

                    <!-- Form Konfirmasi & Ulasan -->
                    <div id="confirmReviewForm">
                        <div class="mb-3">
                            <label>Rating</label>
                            <div class="rating-stars">
                                @for($i = 1; $i <= 5; $i++)
                                <i class="far fa-star" data-rating="{{ $i }}"></i>
                                @endfor
                            </div>
                            <input type="hidden" name="rating" id="ratingInput" value="0">
                            <div class="invalid-feedback" id="ratingError" style="display: none;">
                                Silakan beri rating dengan mengklik bintang
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="review">Ulasan</label>
                            <textarea class="form-control" id="review" name="review" rows="3" placeholder="Bagaimana pengalaman berbelanja Anda?"></textarea>
                            <div class="invalid-feedback">
                                Mohon berikan ulasan Anda
                            </div>
                        </div>

                        <div class="alert alert-info mb-3">
                            <small>Dengan mengisi rating dan ulasan, Anda menyatakan telah menerima pesanan dalam kondisi baik.</small>
                        </div>
                    </div>

                    <!-- Form Pengembalian -->
                    <div id="returnForm" style="display: none;">
                        <div class="mb-3">
                            <label for="return_reason" class="form-label">Alasan Pengembalian</label>
                            <textarea class="form-control" id="return_reason" name="return_reason" rows="3" placeholder="Jelaskan alasan pengembalian pesanan"></textarea>
                            <div class="invalid-feedback">
                                Mohon jelaskan alasan pengembalian
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-success" id="submitButton">Konfirmasi & Kirim Ulasan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.rating-stars {
    display: flex;
    flex-direction: row-reverse;
    justify-content: flex-end;
}

.rating-stars input {
    display: none;
}

.rating-stars label {
    color: #ddd;
    cursor: pointer;
    font-size: 25px;
    padding: 5px;
    transition: all 0.2s ease;
}

.rating-stars label:hover,
.rating-stars label:hover ~ label,
.rating-stars input:checked ~ label {
    color: #ffd700;
}
</style>

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Toggle form type
        const actionConfirm = document.getElementById('actionConfirm');
        const actionReturn = document.getElementById('actionReturn');
        const confirmReviewForm = document.getElementById('confirmReviewForm');
        const returnForm = document.getElementById('returnForm');
        const returnReason = document.getElementById('return_reason');
        const ratingInput = document.getElementById('ratingInput');
        const reviewTextarea = document.getElementById('review');

        const submitButton = document.getElementById('submitButton');

        function toggleForms() {
            if (actionReturn.checked) {
                returnForm.style.display = 'block';
                confirmReviewForm.style.display = 'none';
                returnReason.setAttribute('required', 'required');
                ratingInput.removeAttribute('required');
                reviewTextarea.removeAttribute('required');
                // Reset form konfirmasi
                ratingInput.value = '';
                reviewTextarea.value = '';
                const stars = document.querySelectorAll('.rating-stars i');
                stars.forEach(s => {
                    s.classList.remove('fas');
                    s.classList.add('far');
                });
                // Update tombol
                submitButton.textContent = 'Ajukan Pengembalian';
                submitButton.classList.remove('btn-success');
                submitButton.classList.add('btn-warning');
            } else {
                returnForm.style.display = 'none';
                confirmReviewForm.style.display = 'block';
                returnReason.removeAttribute('required');
                ratingInput.setAttribute('required', 'required');
                reviewTextarea.setAttribute('required', 'required');
                // Reset form pengembalian
                returnReason.value = '';
                // Update tombol
                submitButton.textContent = 'Konfirmasi & Kirim Ulasan';
                submitButton.classList.remove('btn-warning');
                submitButton.classList.add('btn-success');
            }
        }

        // Jalankan toggle saat halaman dimuat
        toggleForms();

        actionConfirm.addEventListener('change', toggleForms);
        actionReturn.addEventListener('change', toggleForms);

        // Rating stars
        const ratingStars = document.querySelectorAll('.rating-stars i');
        ratingStars.forEach(star => {
            star.addEventListener('click', function() {
                const rating = this.dataset.rating;
                ratingInput.value = rating;
                
                ratingStars.forEach(s => {
                    if (s.dataset.rating <= rating) {
                        s.classList.remove('far');
                        s.classList.add('fas');
                    } else {
                        s.classList.remove('fas');
                        s.classList.add('far');
                    }
                });
            });
        });

        // Form submission
        const confirmReceiptForm = document.getElementById('confirmReceiptForm');
        
        if (confirmReceiptForm) {
            confirmReceiptForm.addEventListener('submit', async function(e) {
                e.preventDefault();

                let isValid = true;
                // Reset error messages
                document.getElementById('ratingError').style.display = 'none';

                if (actionConfirm.checked) {
                    // Validasi rating & ulasan jika konfirmasi
                    const rating = parseInt(ratingInput.value) || 0;
                    if (rating === 0) {
                        document.getElementById('ratingError').style.display = 'block';
                        isValid = false;
                    }

                    if (!reviewTextarea.value.trim()) {
                        reviewTextarea.classList.add('is-invalid');
                        isValid = false;
                    }
                } else {
                    // Validasi alasan pengembalian
                    if (!returnReason.value.trim()) {
                        returnReason.classList.add('is-invalid');
                        isValid = false;
                    }
                }

                if (!isValid) {
                    return false;
                }

                // Lanjutkan dengan submit normal jika validasi berhasil

                try {
                    // Show loading state
                    showLoading();

                    // Get form data
                    const formData = new FormData(this);
                    formData.append('_token', '{{ csrf_token() }}');
                    
                    console.log('Sending request to:', this.action); // Debug log

                    // Submit form
                    const response = await fetch(this.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        credentials: 'same-origin'
                    });

                    console.log('Response received:', response.status); // Debug log

                    const data = await response.json();
                    console.log('Response data:', data); // Debug log

                    if (!response.ok) {
                        if (data.errors) {
                            // Handle validation errors
                            let errorMessage = 'Mohon perbaiki kesalahan berikut:\n';
                            Object.values(data.errors).forEach(errors => {
                                errors.forEach(error => {
                                    errorMessage += `- ${error}\n`;
                                });
                            });
                            throw new Error(errorMessage);
                        } else {
                            throw new Error(data.message || 'Terjadi kesalahan saat memproses konfirmasi.');
                        }
                    }

                    if (data.success) {
                        // Close modal
                        const modal = document.getElementById('confirmReceiptModal');
                        if (modal) {
                            const modalInstance = bootstrap.Modal.getInstance(modal);
                            if (modalInstance) modalInstance.hide();
                        }

                        // Update status badges if needed
                        if (data.order) {
                            // Reload halaman untuk memperbarui status
                            window.location.reload();
                        } else {
                            showSuccess(data.message);
                        }
                    } else {
                        throw new Error(data.message || 'Terjadi kesalahan saat memproses konfirmasi.');
                    }
                } catch (error) {
                    console.error('Error:', error); // Debug log
                    showError(error.message || 'Terjadi kesalahan saat memproses konfirmasi.');
                }
            });
        }

        // Show modal focus
        const confirmReceiptModal = document.getElementById('confirmReceiptModal');
        if (confirmReceiptModal) {
            confirmReceiptModal.addEventListener('shown.bs.modal', function() {
                const reviewInput = document.getElementById('review');
                if (reviewInput) reviewInput.focus();
            });
        }

        // Flash messages
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session("success") }}',
                showConfirmButton: true
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: '{{ session("error") }}',
                showConfirmButton: true
            });
        @endif
    });

    // Fungsi untuk menampilkan loading
    function showLoading() {
        Swal.fire({
            title: 'Memproses...',
            text: 'Mohon tunggu sebentar',
            allowOutsideClick: false,
            allowEscapeKey: false,
            allowEnterKey: false,
            showConfirmButton: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
    }

    // Fungsi untuk menampilkan success
    function showSuccess(message) {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: message,
            showConfirmButton: true
        }).then(() => {
            window.location.reload();
        });
    }

    // Fungsi untuk menampilkan error
    function showError(message) {
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: message,
            showConfirmButton: true
        });
    }
</script>
@endpush

@endsection
