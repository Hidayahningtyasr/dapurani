@extends('layouts.admin')

@section('title', 'Laporan')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Filter Laporan</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.reports.index') }}" method="GET" id="reportForm">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="report_type">Jenis Laporan</label>
                            <select name="report_type" id="report_type" class="form-control" onchange="this.form.submit()">
                                <option value="financial" {{ $reportType === 'financial' ? 'selected' : '' }}>Laporan Keuangan</option>
                                <option value="sales" {{ $reportType === 'sales' ? 'selected' : '' }}>Laporan Penjualan</option>
                                <option value="products" {{ $reportType === 'products' ? 'selected' : '' }}>Laporan Produk</option>
                                <option value="customers" {{ $reportType === 'customers' ? 'selected' : '' }}>Laporan Pelanggan</option>
                                <option value="purchases" {{ $reportType === 'purchases' ? 'selected' : '' }}>Laporan Pembelian</option>
                                <option value="shipping" {{ $reportType === 'shipping' ? 'selected' : '' }}>Laporan Pengiriman</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="start_date">Tanggal Mulai</label>
                            <input type="text" class="form-control datepicker" id="start_date" name="start_date" 
                                value="{{ request('start_date', now()->startOfMonth()->format('Y-m-d')) }}" required
                                data-date-format="yyyy-mm-dd" autocomplete="off">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="end_date">Tanggal Akhir</label>
                            <input type="text" class="form-control datepicker" id="end_date" name="end_date" 
                                value="{{ request('end_date', now()->format('Y-m-d')) }}" required 
                                data-date-format="yyyy-mm-dd" autocomplete="off" onchange="this.form.submit()">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <div>
                                <button type="button" class="btn btn-success" onclick="exportReport()">
                                    <i class="fas fa-file-excel"></i> Export Excel
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                @if($reportType === 'sales')
                    Laporan Penjualan
                @elseif($reportType === 'products')
                    Laporan Produk
                @elseif($reportType === 'customers')
                    Laporan Pelanggan
                @elseif($reportType === 'purchases')
                    Laporan Pembelian
                @elseif($reportType === 'shipping')
                    Laporan Pengiriman
                @endif
            </h3>
        </div>
        <div class="card-body table-responsive">
            @if(in_array($reportType, ['financial', 'sales']))
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>No. Pesanan</th>
                                <th>Tanggal</th>
                                <th>Pelanggan</th>
                                <th>Jumlah Pesanan</th>
                                <th>Total Harga</th>
                                <th>Status Pembayaran</th>
                                <th>Status Pesanan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $no = 1; @endphp
                            @forelse($data as $order)
                                <tr>
                                    <td>{{ $no++ }}</td>
                                    <td>{{ $order['order_number'] }}</td>
                                    <td>{{ \Carbon\Carbon::parse($order['date'])->locale('id')->isoFormat('D MMMM YYYY') }}</td>
                                    <td>{{ $order['customer_name'] }}</td>
                                    <td class="text-center">{{ number_format($order['items_count'], 0, ',', '.') }}</td>
                                    <td class="text-right">Rp {{ number_format($order['total'], 0, ',', '.') }}</td>
                                    <td>
                                        @php
                                            $paymentStatusClass = [
                                                'paid' => 'bg-success',
                                                'pending' => 'bg-warning',
                                                'failed' => 'bg-danger',
                                                'expired' => 'bg-secondary',
                                                'refunded' => 'bg-info',
                                            ][$order['payment_status'] ?? 'pending'] ?? 'bg-secondary';
                                        @endphp
                                        <span class="badge {{ $paymentStatusClass }}">
                                            {{ ucfirst($order['payment_status'] ?? 'pending') }}
                                        </span>
                                    </td>
                                    <td>
                                        @php
                                            $orderStatusClass = [
                                                'pending' => 'bg-secondary',
                                                'processing' => 'bg-info',
                                                'completed' => 'bg-success',
                                                'cancelled' => 'bg-danger',
                                                'shipped' => 'bg-primary',
                                                'delivered' => 'bg-success',
                                            ][$order['status'] ?? 'pending'] ?? 'bg-secondary';
                                        @endphp
                                        <span class="badge {{ $orderStatusClass }}">
                                            {{ ucfirst($order['status'] ?? 'pending') }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">Tidak ada data {{ $reportType === 'financial' ? 'keuangan' : 'penjualan' }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if(count($data) > 0)
                            <tfoot>
                                <tr class="font-weight-bold">
                                    <td colspan="4" class="text-right">Total</td>
                                    <td class="text-center">{{ number_format(collect($data)->sum('items_count'), 0, ',', '.') }}</td>
                                    <td class="text-right">Rp {{ number_format(collect($data)->sum('total'), 0, ',', '.') }}</td>
                                    <td colspan="2"></td>
                                </tr>
                                @if($reportType === 'financial')
                                <tr class="font-weight-bold">
                                    <td colspan="7" class="text-right">Total Pemasukan (Lunas)</td>
                                    <td class="text-right">Rp {{ number_format(collect($data)->sum('total'), 0, ',', '.') }}</td>
                                </tr>
                                @endif
                            </tfoot>
                        @endif
                    </table>
                </div>
            @elseif($reportType === 'products')
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th style="width: 5%">#</th>
                                <th>Nama Produk</th>
                                <th class="text-center">Stok Saat Ini</th>
                                <th class="text-center">Jumlah Terjual</th>
                                <th class="text-right">Total Penjualan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $item->name }}</td>
                                    <td class="text-center">{{ number_format($item->current_stock, 0, ',', '.') }}</td>
                                    <td class="text-center">{{ number_format($item->total_quantity_sold, 0, ',', '.') }}</td>
                                    <td class="text-right">Rp {{ number_format($item->total_sales, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">Tidak ada data produk</td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if(count($data) > 0)
                            <tfoot>
                                <tr class="font-weight-bold">
                                    <td colspan="2" class="text-right">Total</td>
                                    <td class="text-center">{{ number_format($data->sum('current_stock'), 0, ',', '.') }}</td>
                                    <td class="text-center">{{ number_format($data->sum('total_quantity_sold'), 0, ',', '.') }}</td>
                                    <td class="text-right">Rp {{ number_format($data->sum('total_sales'), 0, ',', '.') }}</td>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>
            @elseif($reportType === 'purchases')
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>No. Invoice</th>
                            <th>Supplier</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $item)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($item['date'])->locale('id')->isoFormat('DD MMMM YYYY') }}</td>
                                <td>{{ $item['invoice'] }}</td>
                                <td>{{ $item['supplier'] }}</td>
                                <td>Rp {{ number_format($item['total'], 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge {{ $item['status'] === 'completed' ? 'bg-success' : 'bg-warning' }}">
                                        {{ ucfirst($item['status']) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3">Total</th>
                            <th>Rp {{ number_format($data->sum('total'), 0, ',', '.') }}</th>
                            <th>{{ $data->count() }} Transaksi</th>
                        </tr>
                    </tfoot>
                </table>
            @elseif($reportType === 'shipping')
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal Pengiriman</th>
                                <th>No. Pesanan</th>
                                <th>Kurir</th>
                                <th>Layanan</th>
                                <th>Tujuan</th>
                                <th>No. Resi</th>
                                <th>Ongkos Kirim</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $no = 1; @endphp
                            @forelse($data as $shipping)
                                <tr>
                                    <td>{{ $no++ }}</td>
                                    <td>{{ \Carbon\Carbon::parse($shipping['date'])->locale('id')->isoFormat('D MMMM YYYY') }}</td>
                                    <td>{{ $shipping['order_number'] }}</td>
                                    <td>{{ $shipping['courier'] }}</td>
                                    <td>{{ $shipping['service'] }}</td>
                                    <td>{{ $shipping['destination'] }}</td>
                                    <td>{{ $shipping['tracking_number'] }}</td>
                                    <td class="text-right">Rp {{ number_format($shipping['shipping_cost'], 0, ',', '.') }}</td>
                                    <td>
                                        @php
                                            $shippingStatusClass = [
                                                'pending' => 'bg-secondary',
                                                'processing' => 'bg-info',
                                                'shipped' => 'bg-primary',
                                                'in_transit' => 'bg-warning',
                                                'delivered' => 'bg-success',
                                                'failed' => 'bg-danger',
                                            ][$shipping['status'] ?? 'pending'] ?? 'bg-secondary';
                                        @endphp
                                        <span class="badge {{ $shippingStatusClass }}">
                                            {{ ucfirst($shipping['status'] ?? 'pending') }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center">Tidak ada data pengiriman</td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if(count($data) > 0)
                            <tfoot>
                                <tr class="font-weight-bold">
                                    <td colspan="7" class="text-right">Total Pengiriman</td>
                                    <td class="text-right">Rp {{ number_format(collect($data)->sum('shipping_cost'), 0, ',', '.') }}</td>
                                    <td>{{ count($data) }} Pengiriman</td>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>
            @elseif($reportType === 'customers')
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th style="width: 5%">#</th>
                                <th>Nama Pelanggan</th>
                                <th class="text-center">Jumlah Pesanan</th>
                                <th class="text-right">Total Pembelian</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $index => $customer)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $customer->name }}</td>
                                    <td class="text-center">{{ number_format($customer->total_orders, 0, ',', '.') }}</td>
                                    <td class="text-right">Rp {{ number_format($customer->total_spent, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">Tidak ada data pelanggan</td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if(count($data) > 0)
                            <tfoot>
                                <tr class="font-weight-bold">
                                    <td colspan="2" class="text-right">Total</td>
                                    <td class="text-center">{{ number_format($data->sum('total_orders'), 0, ',', '.') }}</td>
                                    <td class="text-right">Rp {{ number_format($data->sum('total_spent'), 0, ',', '.') }}</td>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>
            @else
                <div class="alert alert-info">
                    Pilih jenis laporan untuk menampilkan data.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
    .table-hover tbody tr:hover {
        background-color: rgba(0, 0, 0, 0.04);
    }
    .table-detail {
        background-color: #f8f9fa;
    }
    .table-detail td {
        border-top: none;
    }
    .collapsed .fa-chevron-down {
        transform: rotate(-90deg);
        transition: transform 0.3s ease;
    }
    .fa-chevron-down {
        transition: transform 0.3s ease;
    }
    .table-sm td, .table-sm th {
        padding: 0.5rem;
    }
    .bg-light {
        background-color: #f8f9fa !important;
    }
</style>
@endpush

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/locales/bootstrap-datepicker.id.min.js"></script>
<script>
    $(document).ready(function() {
        // Initialize datepicker
        $('.datepicker').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true,
            language: 'id',
            todayHighlight: true,
            clearBtn: true
        });

        // Handle collapsible rows
        $('[data-toggle="collapse"]').click(function() {
            $(this).toggleClass('collapsed');
            const target = $($(this).data('target'));
            target.collapse('toggle');
        });

        // Auto submit form when date or report type changes
        $('#start_date, #end_date, #report_type').on('change', function() {
            $('#reportForm').submit();
        });
    });

    function exportReport() {
        const form = document.getElementById('reportForm');
        const exportUrl = "{{ route('admin.reports.export') }}";
        const tempForm = document.createElement('form');
        tempForm.method = 'GET';
        tempForm.action = exportUrl;
        tempForm.style.display = 'none';

        // Add the current form values
        const formData = new FormData(form);
        for (const [key, value] of formData.entries()) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = key;
            input.value = value;
            tempForm.appendChild(input);
        }

        document.body.appendChild(tempForm);
        tempForm.submit();
        document.body.removeChild(tempForm);
    }
</script>
@endpush
