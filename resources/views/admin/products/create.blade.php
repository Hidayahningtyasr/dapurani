@extends('layouts.admin')

@section('title', 'Tambah Produk')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.products.index') }}">Produk</a></li>
    <li class="breadcrumb-item active">Tambah Produk</li>
@endsection

@push('styles')
<style>
    .preview-image {
        max-width: 200px;
        max-height: 200px;
        margin: 10px 0;
    }
    .photo-input-group {
        margin-bottom: 15px;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 4px;
    }
</style>
@endpush

@section('content')
<form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Informasi Produk</h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="name">Nama Produk</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="description">Deskripsi</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="5">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="category_id">Kategori</label>
                        <select class="form-control @error('category_id') is-invalid @enderror" id="category_id" name="category_id" required>
                            <option value="">Pilih Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Foto Produk</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-sm btn-primary" id="addPhotoInput">
                            <i class="fas fa-plus"></i> Tambah Foto
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div id="photoInputsContainer">
                        <div class="photo-input-group">
                            <div class="form-group">
                                <label>Foto 1</label>
                                <input type="file" class="form-control" name="photos[]" accept="image/*" onchange="previewImage(this)">
                            </div>
                            <img class="preview-image" style="display: none;">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Detail Produk</h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="price">Harga</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Rp</span>
                            </div>
                            <input type="text" name="price" class="form-control price-input @error('price') is-invalid @enderror" value="{{ old('price') }}" required>
                            <input type="hidden" name="price_value" class="price-value">
                        </div>
                        @error('price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="sale_price">Harga Diskon</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Rp</span>
                            </div>
                            <input type="text" name="sale_price" class="form-control price-input @error('sale_price') is-invalid @enderror" value="{{ old('sale_price') }}">
                            <input type="hidden" name="sale_price_value" class="price-value">
                        </div>
                        @error('sale_price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="stock">Stok</label>
                        <input type="number" class="form-control @error('stock') is-invalid @enderror" id="stock" name="stock" value="{{ old('stock', 0) }}" required>
                        @error('stock')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1" {{ old('is_active', 1) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="is_active">Aktif</label>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/cleave.js/1.6.0/cleave.min.js"></script>
<script>
    // Format input harga
    document.querySelectorAll('.price-input').forEach(function(input) {
        new Cleave(input, {
            numeral: true,
            numeralThousandsGroupStyle: 'thousand',
            numeralDecimalMark: ',',
            delimiter: '.',
            prefix: '',
            numeralPositiveOnly: true,
            onValueChanged: function(e) {
                // Update hidden input with clean number value
                const cleanValue = e.target.value.replace(/\D/g, '');
                input.nextElementSibling.value = cleanValue;
            }
        });
    });

    // Handler submit form
    document.querySelector('form').addEventListener('submit', function(e) {
        document.querySelectorAll('.price-input').forEach(function(input) {
            // Clean the value and update hidden input
            const cleanValue = input.value.replace(/\D/g, '');
            input.nextElementSibling.value = cleanValue;
        });
    });
</script>
<script>
$(document).ready(function() {
    // Handler input foto
    let photoCount = 1;
    $('#addPhotoInput').click(function() {
        photoCount++;
        let template = `
            <div class="photo-input-group">
                <div class="form-group">
                    <label>Foto ${photoCount}</label>
                    <input type="file" class="form-control" name="photos[]" accept="image/*" onchange="previewImage(this)">
                </div>
                <img class="preview-image" style="display: none;">
                <button type="button" class="btn btn-danger btn-sm mt-2 remove-photo">
                    <i class="fas fa-times"></i> Hapus
                </button>
            </div>
        `;
        $('#photoInputsContainer').append(template);
    });

    // Hapus input foto
    $(document).on('click', '.remove-photo', function() {
        $(this).closest('.photo-input-group').remove();
        updatePhotoLabels();
    });

});

// Fungsi preview gambar
function previewImage(input) {
    const preview = $(input).closest('.photo-input-group').find('.preview-image');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.attr('src', e.target.result);
            preview.show();
        }
        reader.readAsDataURL(input.files[0]);
    } else {
        preview.hide();
    }
}

// Update label foto setelah penghapusan
function updatePhotoLabels() {
    $('.photo-input-group').each(function(index) {
        $(this).find('label').text('Foto ' + (index + 1));
    });
}
</script>
@endpush
