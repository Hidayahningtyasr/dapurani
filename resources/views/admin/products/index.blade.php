@extends('layouts.admin')

@section('title', 'Produk')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Produk</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Produk</h3>
        <div class="card-tools">
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Produk
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="productsTable" class="table table-bordered table-hover table-striped">
                <div class="mb-3">
                    <div class="float-right">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                            </div>
                            <input type="text" class="form-control" id="tableSearch" placeholder="Cari...">
                        </div>
                    </div>
                    <div class="float-left">
                        <select class="form-control" id="tableLength">
                            <option value="10">10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="-1">Semua</option>
                        </select>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($product->images->isNotEmpty())
                                        <img src="{{ $product->images->first()->image_url }}" alt="{{ $product->name }}" class="img-thumbnail" style="height: 50px; width: 50px; object-fit: cover;">
                                        @if($product->images->count() > 1)
                                            <button type="button" class="btn btn-sm btn-info ml-2" data-toggle="modal" data-target="#imageModal{{ $product->id }}">
                                                +{{ $product->images->count() - 1 }} Foto
                                            </button>

                                            <!-- Modal -->
                                            <div class="modal fade" id="imageModal{{ $product->id }}" tabindex="-1" role="dialog" aria-labelledby="imageModalLabel{{ $product->id }}" aria-hidden="true">
                                                <div class="modal-dialog modal-lg" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="imageModalLabel{{ $product->id }}">Foto {{ $product->name }}</h5>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="row">
                                                                @foreach($product->images as $image)
                                                                    <div class="col-md-4 mb-3">
                                                                        <img src="{{ $image->image_url }}" alt="{{ $product->name }}" class="img-fluid img-thumbnail" style="width: 100%; height: 200px; object-fit: cover;">
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    @else
                                        <span class="text-muted">Tidak ada gambar</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                {{ $product->name }}
                                @if($product->is_on_sale)
                                    <span class="badge badge-success">Diskon</span>
                                @endif
                            </td>
                            <td>{{ $product->category->name ?? '-' }}</td>
                            <td>
                                @if($product->is_on_sale)
                                    <del class="text-muted">Rp {{ number_format($product->price, 0, ',', '.') }}</del><br>
                                    <span class="text-success">Rp {{ number_format($product->sale_price, 0, ',', '.') }}</span>
                                @else
                                    Rp {{ number_format((int)$product->price, 0, ',', '.') }}
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-{{ $product->stock > 10 ? 'success' : ($product->stock > 0 ? 'warning' : 'danger') }}">
                                    {{ $product->stock }}
                                </span>
                            </td>
                            <td>
                                <span class="badge badge-{{ $product->is_active ? 'success' : 'danger' }}">
                                    {{ $product->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .dataTables_wrapper .dataTables_length, .dataTables_wrapper .dataTables_filter {
        margin-bottom: 15px;
    }
    .dataTables_wrapper .dataTables_paginate {
        margin-top: 15px;
    }
    .modal-body img:hover {
        transform: scale(1.05);
        transition: transform 0.2s;
        cursor: pointer;
    }
</style>
@endpush

@push('scripts')
<script>
// Add click handler for modal images
$(document).on('click', '.modal-body img', function() {
    window.open($(this).attr('src'), '_blank');
});

$(document).ready(function() {
    var table = $('#productsTable').DataTable({
        responsive: true,
        processing: true,
        serverSide: false,
        language: {
            processing: '<i class="fa fa-spinner fa-spin fa-3x fa-fw"></i>',
            emptyTable: 'Tidak ada data',
            info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
            infoEmpty: 'Menampilkan 0 sampai 0 dari 0 data',
            infoFiltered: '(difilter dari _MAX_ total data)',
            search: 'Cari:',
            lengthMenu: 'Tampilkan _MENU_ data',
            zeroRecords: 'Data tidak ditemukan',
            paginate: {
                first: 'Pertama',
                last: 'Terakhir',
                next: 'Selanjutnya',
                previous: 'Sebelumnya'
            }
        },
        order: [[0, 'desc']],
        columnDefs: [
            {
                targets: [1, 8],
                orderable: false,
                searchable: false
            }
        ],
        pageLength: 10,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'Semua']]
    });

    $('#tableSearch').on('keyup', function() {
        table.search(this.value).draw();
    });

    $('#tableLength').on('change', function() {
        table.page.len(this.value).draw();
    });
});
</script>
@endpush
