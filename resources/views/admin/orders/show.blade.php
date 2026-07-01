@extends('layouts.admin')

@section('title', 'Order Details')

@push('head')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endpush

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.orders.index') }}">Orders</a></li>
    <li class="breadcrumb-item active">Order #{{ $order->order_number }}</li>
@endsection

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left mr-2"></i> Kembali
    </a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Order Items</h3>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th class="text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if($item->product)
                                            <img src="{{ $item->product->primary_image }}" alt="{{ $item->product->name }}" class="img-thumbnail mr-2" style="height: 50px;">
                                            <div>
                                                <div>{{ $item->product->name }}</div>
                                        @else
                                            <div class="text-muted">
                                                <div>Produk tidak tersedia</div>
                                        @endif
                                        @if($item->attributes)
                                            <small class="text-muted d-block">
                                                @foreach($item->attributes as $attribute)
                                                    {{ $attribute->name }}: {{ $attribute->value }}<br>
                                                @endforeach
                                            </small>
                                        @endif
                                            </div>
                                    </div>
                                </td>
                                <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td class="text-right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-right"><strong>Subtotal:</strong></td>
                            <td class="text-right">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td colspan="3" class="text-right"><strong>Shipping:</strong></td>
                            <td class="text-right">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</td>
                        </tr>
                        @if($order->discount > 0)
                            <tr>
                                <td colspan="3" class="text-right"><strong>Discount:</strong></td>
                                <td class="text-right">-Rp {{ number_format($order->discount, 0, ',', '.') }}</td>
                            </tr>
                        @endif
                        <tr>
                            <td colspan="3" class="text-right"><strong>Total:</strong></td>
                            <td class="text-right"><strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Order Information</h3>
            </div>
            <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-4">Order #:</dt>
                    <dd class="col-sm-8">{{ $order->order_number }}</dd>

                    <dt class="col-sm-4">Date:</dt>
                    <dd class="col-sm-8">{{ $order->created_at->format('d M Y H:i') }}</dd>

                    <dt class="col-sm-4">Status:</dt>
                    <dd class="col-sm-8">
                        <form id="orderStatusForm" action="{{ route('admin.orders.status', $order) }}" method="POST" class="d-inline">
                            @csrf
                            <div class="d-flex align-items-center gap-2">
                                <select name="status" class="form-control form-control-sm d-inline-block w-auto" id="orderStatus">
                                    @foreach($orderStatuses as $status => $label)
                                        <option value="{{ $status }}" {{ $order->status === $status ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                    @if($order->shipping)
                                        <option value="menunggu_diambil_kurir" {{ $order->shipping->status == 'menunggu_diambil' ? 'selected' : '' }}>Menunggu diambil Kurir</option>
                                        <option value="dikirim" {{ $order->shipping->status == 'sudah_dikirim' ? 'selected' : '' }}>Dikirim</option>
                                        <option value="diterima" {{ $order->shipping->status == 'sudah_diterima' ? 'selected' : '' }}>Diterima</option>
                                    @endif
                                </select>
                                <button type="button" class="btn btn-sm btn-primary" onclick="verifyOrderStatus()">
                                    <i class="fas fa-check"></i> Verifikasi
                                </button>
                            </div>
                        </form>
                    </dd>

                    <dt class="col-sm-4">Payment:</dt>
                    <dd class="col-sm-8">
                        @if($order->payment_status === 'paid')
                            <div class="mb-3">
                                <label class="form-label">Status Pembayaran:</label>
                                <span class="badge bg-success">Dibayar</span>
                            </div>
                        @else
                            <form id="paymentStatusForm" action="{{ route('admin.orders.payment-status', $order) }}" method="POST" class="d-inline">
                                @csrf
                                <div class="mb-3">
                                    <label for="payment_status" class="form-label">Status Pembayaran:</label>
                                    <div class="d-flex align-items-center gap-2">
                                        <select name="payment_status" id="payment_status" class="form-select form-select-sm">
                                            @foreach($paymentStatuses as $status => $label)
                                                <option value="{{ $status }}" {{ $order->payment_status === $status ? 'selected' : '' }}>
                                                    {{ $label }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <button type="button" class="btn btn-sm btn-primary" onclick="verifyPaymentStatus()">
                                            <i class="fas fa-check"></i> Verifikasi
                                        </button>
                                    </div>
                                </div>
                            </form>
                        @endif
                    </dd>

                    @if($order->customer_verified_at || $order->status === 'return_requested')
                    <dt class="col-sm-4">Konfirmasi Penerimaan:</dt>
                    <dd class="col-sm-8">
                        <form id="confirmationForm" action="{{ route('admin.orders.confirmation', $order) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="confirmationStatus" class="form-label">Status Konfirmasi:</label>
                                <div class="d-flex align-items-center gap-2">
                                    <select name="confirmation_status" id="confirmationStatus" class="form-select form-select-sm">
                                        @if($order->status === 'return_requested')
                                            <option value="pending" {{ $order->confirmation_status == 'pending' ? 'selected' : '' }}>Menunggu</option>
                                            <option value="refund_accepted" {{ $order->confirmation_status == 'refund_accepted' ? 'selected' : '' }}>Refund Diterima</option>
                                            <option value="refund_rejected" {{ $order->confirmation_status == 'refund_rejected' ? 'selected' : '' }}>Refund Ditolak</option>
                                        @else
                                            <option value="pending" {{ $order->confirmation_status == 'pending' ? 'selected' : '' }}>Menunggu</option>
                                            <option value="accepted" {{ $order->confirmation_status == 'accepted' ? 'selected' : '' }}>Diterima</option>
                                            <option value="rejected" {{ $order->confirmation_status == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                                        @endif
                                    </select>
                                    <button type="button" class="btn btn-sm btn-primary" onclick="verifyConfirmationStatus()">
                                        <i class="fas fa-check"></i> Verifikasi
                                    </button>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="confirmation_notes" class="form-label">Catatan:</label>
                                <textarea name="confirmation_notes" id="confirmation_notes" class="form-control form-control-sm" rows="2" placeholder="Tambahkan catatan jika diperlukan...">{{ $order->confirmation_notes }}</textarea>
                            </div>
                        </form>
                    </dd>
                    @endif
                </dl>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Customer Information</h3>
            </div>
            <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-4">Name:</dt>
                    <dd class="col-sm-8">{{ optional($order->customer)->name ?? 'Guest' }}</dd>

                    <dt class="col-sm-4">Email:</dt>
                    <dd class="col-sm-8">{{ optional($order->customer)->email ?? '-' }}</dd>

                    <dt class="col-sm-4">Phone:</dt>
                    <dd class="col-sm-8">{{ optional($order->customer)->phone ?? '-' }}</dd>
                </dl>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Shipping Address</h3>
            </div>
            <div class="card-body">
                <address>
                    {{ $order->shipping_name }}<br>
                    {{ $order->shipping_address }}<br>
                    {{ $order->shipping_city }}, {{ $order->shipping_province }}<br>
                    {{ $order->shipping_postal_code }}<br>
                    {{ $order->shipping_phone }}
                </address>
            </div>
        </div>

        <!-- Customer Review -->
        @if($order->status === 'completed' && $order->review)
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Ulasan Customer</h3>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Rating:</dt>
                    <dd class="col-sm-8">
                        <div class="text-warning">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= $order->review->rating)
                                    <i class="fas fa-star"></i>
                                @else
                                    <i class="far fa-star"></i>
                                @endif
                            @endfor
                        </div>
                    </dd>

                    <dt class="col-sm-4">Ulasan:</dt>
                    <dd class="col-sm-8">
                        <p class="mb-0">{{ $order->review->review }}</p>
                    </dd>

                    <dt class="col-sm-4">Tanggal:</dt>
                    <dd class="col-sm-8">
                        {{ $order->review->created_at->format('d M Y H:i') }}
                    </dd>
                </dl>
            </div>
        </div>
        @endif

        <!-- Payment Proof -->
        @if($order->payment_method === 'bank_transfer')
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Bukti Pembayaran</h3>
            </div>
            <div class="card-body">
                @if($order->paymentProof)
                    <dl class="row">
                        <dt class="col-sm-4">Bank:</dt>
                        <dd class="col-sm-8">{{ $order->paymentProof->bank_name }}</dd>

                        <dt class="col-sm-4">Atas Nama:</dt>
                        <dd class="col-sm-8">{{ $order->paymentProof->account_name }}</dd>

                        <dt class="col-sm-4">No. Rekening:</dt>
                        <dd class="col-sm-8">{{ $order->paymentProof->account_number }}</dd>

                        <dt class="col-sm-4">Jumlah:</dt>
                        <dd class="col-sm-8">Rp {{ number_format($order->paymentProof->amount, 0, ',', '.') }}</dd>

                        <dt class="col-sm-4">Catatan:</dt>
                        <dd class="col-sm-8">{{ $order->paymentProof->notes ?? '-' }}</dd>

                        <dt class="col-sm-4">Bukti Transfer:</dt>
                        <dd class="col-sm-8">
                            <a href="{{ asset('/' . $order->paymentProof->file_path) }}" target="_blank">
                                <img src="{{ asset('/' . $order->paymentProof->file_path) }}" 
                                     alt="Bukti Transfer" 
                                     class="img-thumbnail" 
                                     style="max-height: 200px;">
                            </a>
                        </dd>
                    </dl>
                @else
                    <p class="text-muted">Belum ada bukti pembayaran yang diunggah.</p>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
function submitForm(formId, title) {
    const form = document.getElementById(formId);
    if (!form) {
        console.error('Form not found:', formId);
        return;
    }

    const csrfToken = document.querySelector('meta[name="csrf-token"]');
    if (!csrfToken) {
        console.error('CSRF token not found');
        Swal.fire({
            title: 'Error!',
            text: 'CSRF token tidak ditemukan',
            icon: 'error'
        });
        return;
    }

    Swal.fire({
        title: 'Konfirmasi',
        text: `Apakah Anda yakin ingin memperbarui ${title}?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, perbarui!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            const formData = new FormData(form);
            
            // Show processing message
            const loadingAlert = Swal.fire({
                title: 'Memproses...',
                text: 'Mohon tunggu sebentar',
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            // Submit form using fetch
            fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken.content,
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update UI tanpa reload jika ada perubahan status
                    if (data.order) {
                        if (data.order.status) {
                            const statusSelect = document.getElementById('orderStatus');
                            if (statusSelect) {
                                statusSelect.value = data.order.status;
                            }
                        }
                        if (data.order.payment_status) {
                            const paymentStatusSelect = document.getElementById('payment_status');
                            if (paymentStatusSelect) {
                                paymentStatusSelect.value = data.order.payment_status;
                            }
                        }
                    }
                    
                    Swal.fire({
                        title: 'Berhasil!',
                        text: data.message,
                        icon: 'success'
                    }).then(() => {
                        window.location.href = 'http://127.0.0.1:8000/admin/orders?status=processing';
                    });
                } else {
                    // Handle validation errors
                    if (data.errors) {
                        const errorMessages = Object.values(data.errors).flat();
                        Swal.fire({
                            title: 'Validasi Gagal',
                            html: errorMessages.join('<br>'),
                            icon: 'error'
                        });
                    } else {
                        Swal.fire({
                            title: 'Error',
                            text: data.message || 'Terjadi kesalahan saat memproses permintaan.',
                            icon: 'error'
                        });
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    title: 'Error',
                    text: 'Terjadi kesalahan saat memproses permintaan. Silakan coba lagi.',
                    icon: 'error'
                });
            });
        }
    });
}

function verifyOrderStatus() {
    submitForm('orderStatusForm', 'status pesanan');
}

function verifyPaymentStatus() {
    submitForm('paymentStatusForm', 'status pembayaran');
}

function verifyConfirmationStatus() {
    submitForm('confirmationForm', 'status konfirmasi');
}

// Show success/error message if exists in session
@if(session('success'))
    Swal.fire({
        title: 'Berhasil',
        text: '{{ session("success") }}',
        icon: 'success'
    });
@endif

@if(session('error'))
    Swal.fire({
        title: 'Error',
        text: '{{ session("error") }}',
        icon: 'error'
    });
@endif
</script>
@endpush
