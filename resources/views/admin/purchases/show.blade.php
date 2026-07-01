@extends('layouts.admin')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Detail Pembelian</h1>
            </div>
            <div class="col-sm-6">
                <div class="float-sm-right d-flex">
                    @if($purchase->status === 'pending')
                        <a href="{{ route('admin.purchases.edit', $purchase) }}" class="btn btn-primary mr-2">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('admin.purchases.destroy', $purchase) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pembelian ini? Tindakan ini tidak dapat dibatalkan.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </form>
                    @endif
                    <a href="{{ route('admin.purchases.index') }}" class="btn btn-secondary ml-2">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Informasi Pembelian</h3>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <tr>
                                <th width="30%">Nomor PO</th>
                                <td>{{ $purchase->purchase_number }}</td>
                            </tr>
                            <tr>
                                <th>Tanggal</th>
                                <td>{{ $purchase->formatted_date }}</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    <span class="badge badge-{{ $purchase->status === 'pending' ? 'warning' : ($purchase->status === 'received' ? 'success' : 'danger') }}">
                                        {{ ucfirst($purchase->status) }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Total</th>
                                <td>Rp {{ number_format($purchase->total_amount, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <th>Catatan</th>
                                <td>{{ $purchase->notes ?: '-' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Informasi Supplier</h3>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <tr>
                                <th width="30%">Nama</th>
                                <td>{{ $purchase->supplier->name }}</td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>{{ $purchase->supplier->email ?: '-' }}</td>
                            </tr>
                            <tr>
                                <th>Telepon</th>
                                <td>{{ $purchase->supplier->phone }}</td>
                            </tr>
                            <tr>
                                <th>Alamat</th>
                                <td>{{ $purchase->supplier->address }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Item Pembelian</h3>
                @if($purchase->status === 'pending')
                    <div class="card-tools">
                        <form action="{{ route('admin.purchases.update-status', $purchase) }}" method="POST" class="d-inline">
                            @csrf
                            <input type="hidden" name="status" value="received">
                            <button type="submit" class="btn btn-success" onclick="return confirm('Are you sure? This will update the stock levels.')">
                                <i class="fas fa-check"></i> Terima Barang
                            </button>
                        </form>
                        <form action="{{ route('admin.purchases.update-status', $purchase) }}" method="POST" class="d-inline ml-2">
                            @csrf
                            <input type="hidden" name="status" value="cancelled">
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to cancel this purchase?')">
                                <i class="fas fa-times"></i> Batalkan
                            </button>
                        </form>
                    </div>
                @endif
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Bahan Baku</th>
                            <th>Jumlah</th>
                            <th>Harga Satuan</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($purchase->items as $item)
                            <tr>
                                <td>{{ $item->rawMaterial->name }}</td>
                                <td>{{ number_format($item->quantity, 2) }} {{ $item->rawMaterial->unit }}</td>
                                <td>Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($item->total_price, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-right"><strong>Total:</strong></td>
                            <td><strong>Rp {{ number_format($purchase->total_amount, 0, ',', '.') }}</strong></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</section>
@endsection
