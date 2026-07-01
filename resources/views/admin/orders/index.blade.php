@extends('layouts.admin')

@section('title', 'Orders')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Orders</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Order List</h3>
        <div class="card-tools">
            <form action="{{ route('admin.orders.index') }}" method="GET" class="form-inline">
                <div class="input-group input-group-sm">
                    <input type="text" name="search" class="form-control" placeholder="Search order number..." value="{{ request('search') }}">
                    <div class="input-group-append">
                        <button type="submit" class="btn btn-default">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="card-body">
        <table id="ordersTable" class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Payment</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                    <tr>
                        <td>{{ $order->order_number }}</td>
                        <td>
                            @if($order->customer)
                                {{ $order->customer->name }}
                                <small class="d-block text-muted">{{ $order->customer->email }}</small>
                            @else
                                <span class="text-muted">Guest</span>
                            @endif
                        </td>
                        <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                        <td>
                            @if($order->shipping)
                                @php
                                    if($order->shipping && $order->shipping->status == 'menunggu_diambil') {
                                        echo '<span class="badge bg-warning">Menunggu diambil Kurir</span>';
                                    } else {
                                        echo '<span class="badge bg-' . $order->status_color . '">' . $order->status_label . '</span>';
                                    }
                                @endphp
                                
                                @if($order->shipping && $order->shipping->shippingMethod)
                                    <div class="small text-muted mt-1">Kurir: {{ $order->shipping->shippingMethod->name }}</div>
                                @endif
                            @else
                                <span class="badge bg-{{ $order->status_color }}">{{ $order->status_label }}</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-{{ $order->payment_status_color }}">
                                {{ $order->payment_status_label }}
                            </span>
                        </td>
                        <td data-order="{{ $order->created_at->timestamp }}">
                            {{ $order->created_at->format('d M Y H:i') }}
                        </td>
                        <td>
    @if(!in_array($order->status, ['shipping', 'menunggu_diambil', 'dikirim']))
<a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-info">
    <i class="fas fa-eye"></i> Konfirmasi
</a>
@endif
    <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this order?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-sm btn-danger">
            <i class="fas fa-trash"></i>
        </button>
    </form>
    @if($order->shipping && ($order->shipping->status == 'menunggu_diambil' || $order->shipping->status == 'sudah_dikirim'))
    <button class="btn btn-sm btn-warning mt-1" onclick="toggleShippingForm({{ $order->id }})">Edit Pengiriman</button>
@elseif($order->status === 'processing')
    <button class="btn btn-sm btn-success mt-1" onclick="toggleShippingForm({{ $order->id }})">Input Pengiriman</button>
@endif
</td>

                    </tr>
                @endforeach

@foreach($orders as $order)
    @if($order->shipping)
        <tr id="shipping-form-row-{{ $order->id }}" style="display:none;">
            <td colspan="7">
                @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<form method="POST" action="{{ route('shipping.update', $order->shipping->id) }}" class="border rounded p-3 bg-light">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="order_id" value="{{ $order->id }}">
                    <div class="row mb-2">
                        <div class="col-md-4">
                            <label class="form-label">Kurir <span class="text-danger">*</span></label>
                            <select name="shipping_method_id" class="form-control" required>
                                <option value="">Pilih kurir</option>
                                @foreach(App\Models\ShippingMethod::all() as $method)
                                    <option value="{{ $method->id }}" {{ $order->shipping->shipping_method_id == $method->id ? 'selected' : '' }}>{{ $method->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Status Pengiriman <span class="text-danger">*</span></label>
                            <select name="status" class="form-control" required>
                                <option value="menunggu_diambil" {{ $order->shipping->status == 'menunggu_diambil' ? 'selected' : '' }}>Menunggu Diambil</option>
                                <option value="sudah_dikirim" {{ $order->shipping->status == 'sudah_dikirim' ? 'selected' : '' }}>Sudah Dikirim</option>
                                <option value="sudah_diterima" {{ $order->shipping->status == 'sudah_diterima' ? 'selected' : '' }}>Sudah Diterima</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Keterangan</label>
                            <input type="text" name="notes" maxlength="200" class="form-control" placeholder="Keterangan tambahan" value="{{ $order->shipping->notes }}">
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-md-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="notify_customer" value="1" {{ $order->shipping->notify_customer ? 'checked' : '' }}>
                                <label class="form-check-label">Kirim notifikasi ke pelanggan saat status berubah</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="notify_admin" value="1" {{ $order->shipping->notify_admin ? 'checked' : '' }}>
                                <label class="form-check-label">Kirim notifikasi ke admin saat paket terkirim</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="auto_update" value="1" {{ $order->shipping->auto_update ? 'checked' : '' }}>
                                <label class="form-check-label">Aktifkan Update Otomatis</label>
                            </div>
                        </div>
                    </div>
                    <div class="mt-2">
                        <button type="submit" class="btn btn-primary">Update</button>
                        <button type="button" class="btn btn-secondary" onclick="toggleShippingForm({{ $order->id }})">Batal</button>
                    </div>
                </form>
            </td>
        </tr>
    @elseif($order->status === 'processing')
        <tr id="shipping-form-row-{{ $order->id }}" style="display:none;">
            <td colspan="7">
                <form method="POST" action="{{ route('shipping.store') }}" class="border rounded p-3 bg-light">
                    @csrf
                    <input type="hidden" name="order_id" value="{{ $order->id }}">
                    <div class="row mb-2">
                        <div class="col-md-4">
                            <label class="form-label">Kurir <span class="text-danger">*</span></label>
                            <select name="shipping_method_id" class="form-control" required>
    <option value="">Pilih kurir</option>
    @foreach(App\Models\ShippingMethod::all() as $method)
        <option value="{{ $method->id }}" {{ $order->shipping_method == $method->code ? 'selected' : '' }}>{{ $method->name }}</option>
    @endforeach
</select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Status Pengiriman <span class="text-danger">*</span></label>
                            <select name="status" class="form-control" required>
                                <option value="menunggu_diambil">Menunggu Diambil</option>
                                <option value="sudah_dikirim">Sudah Dikirim</option>
                                <option value="sudah_diterima">Sudah Diterima</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Keterangan</label>
                            <input type="text" name="notes" maxlength="200" class="form-control" placeholder="Keterangan tambahan">
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-md-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="notify_customer" value="1" checked>
                                <label class="form-check-label">Kirim notifikasi ke pelanggan saat status berubah</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="notify_admin" value="1">
                                <label class="form-check-label">Kirim notifikasi ke admin saat paket terkirim</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="auto_update" value="1">
                                <label class="form-check-label">Aktifkan Update Otomatis</label>
                            </div>
                        </div>
                    </div>
                    <div class="mt-2">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <button type="button" class="btn btn-secondary" onclick="toggleShippingForm({{ $order->id }})">Batal</button>
                    </div>
                </form>
            </td>
        </tr>
    @endif
@endforeach

            </tbody>
        </table>
    </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function toggleShippingForm(orderId) {
    var row = document.getElementById('shipping-form-row-' + orderId);
    if (row.style.display === 'none' || row.style.display === '') {
        row.style.display = '';
    } else {
        row.style.display = 'none';
    }
}
</script>

<script>
$(document).ready(function() {
    $('#ordersTable').DataTable({
        responsive: true,
        processing: true,
        language: {
            processing: '<i class="fa fa-spinner fa-spin fa-3x fa-fw"></i>',
            emptyTable: 'No orders found'
        },
        order: [[5, 'desc']],  // Sort by date column descending
        columnDefs: [
            {
                targets: 6, // Actions column
                orderable: false,
                searchable: false
            },
            {
                targets: [3, 4], // Status and Payment columns
                orderable: true,
                searchable: true,
                render: function(data, type, row) {
                    if (type === 'display') {
                        return data;
                    }
                    return $(data).text();
                }
            }
        ],
        pageLength: 25,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'All']]
    });
});
</script>
@endpush
