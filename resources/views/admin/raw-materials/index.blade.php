@extends('layouts.admin')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Bahan Baku</h1>
            </div>
            <div class="col-sm-6">
                <div class="float-sm-right">
                 
                    <a href="{{ route('admin.raw-materials.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Tambah Bahan Baku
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

        <div class="card">
            <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Stok Minimum</th>
                            <th>Unit</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rawMaterials as $material)
                            <tr>
                                <td>{{ $material->code }}</td>
                                <td>{{ $material->name }}</td>
                                <td>{{ ucfirst($material->category) }}</td>
                                <td>
                                    <span class="badge badge-{{ $material->current_stock <= $material->minimum_stock ? 'danger' : 'success' }}">
                                        {{ number_format($material->current_stock, 2) }}
                                    </span>
                                </td>
                                <td>{{ number_format($material->minimum_stock, 2) }}</td>
                                <td>{{ $material->unit }}</td>
                                <td>
                                    <span class="badge badge-{{ $material->status === 'active' ? 'success' : 'danger' }}">
                                        {{ ucfirst($material->status) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.raw-materials.edit', $material) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.raw-materials.destroy', $material) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin memindahkan bahan baku ini ke tong sampah?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Hapus ke Tong Sampah">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">Tidak ada bahan baku yang ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer clearfix">
                {{ $rawMaterials->links() }}
            </div>
        </div>
    </div>
</section>
@endsection
