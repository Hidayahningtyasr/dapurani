@extends('layouts.admin')

@section('title', 'Edit Produk')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.products.index') }}">Produk</a></li>
    <li class="breadcrumb-item active">Edit Produk</li>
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
<form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" id="editProductForm">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @csrf
    @method('PUT')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Informasi Produk</h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="name">Nama Produk</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $product->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="description">Deskripsi</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="5">{{ old('description', $product->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="category_id">Kategori</label>
                        <select class="form-control @error('category_id') is-invalid @enderror" id="category_id" name="category_id" required>
                            <option value="">Pilih Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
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
                    <!-- <div class="card-tools">
                        <button type="button" class="btn btn-sm btn-primary" id="addPhotoInput">
                            <i class="fas fa-plus"></i> Tambah Foto
                        </button>
                    </div> -->
                </div>
                <div class="card-body">
                    <div id="photoInputsContainer">
                        @foreach($product->images as $index => $image)
                        <div class="photo-input-group existing-photo">
                            <div class="form-group">
                                <label>Foto {{ $index + 1 }}</label>
                                <input type="hidden" name="existing_images[]" value="{{ $image->id }}">
                                <div class="current-image mb-2">
                                    <img src="{{ asset('assets/produk/' . $image->image) }}" alt="{{ $product->name }}" class="img-fluid img-thumbnail" style="width: 100%; max-height: 200px; object-fit: cover;">
                                </div>
                                <div class="new-image mt-2" style="display: none;">
                                    <img class="preview-image img-fluid img-thumbnail" style="width: 100%; max-height: 200px; object-fit: cover; display: none;">
                                </div>
                                <div class="mt-2">
                                    <input type="file" class="form-control photo-input" name="photos[{{ $image->id }}]" accept="image/*" data-image-id="{{ $image->id }}">
                                    <small class="text-muted">Upload foto baru untuk mengganti foto ini</small>
                                </div>
                            </div>
                            <button type="button" class="btn btn-danger btn-sm mt-2 remove-photo">
                                <i class="fas fa-times"></i> Hapus Foto
                            </button>
                        </div>
                        @endforeach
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
                            <input type="text" class="form-control price-input @error('price') is-invalid @enderror" 
                                id="display_price" 
                                value="{{ old('price', number_format($product->price, 0, ',', '.')) }}" 
                                required>
                            <input type="hidden" name="price" id="price" value="{{ $product->price }}">
                        </div>
                        <small class="form-text text-muted">Harga saat ini: Rp {{ number_format($product->price, 0, ',', '.') }}</small>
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
                            <input type="text" class="form-control price-input" id="sale_price" value="{{ number_format(old('sale_price', $product->sale_price), 0, ',', '.') }}" data-initial-value="{{ $product->sale_price }}">
                            <input type="hidden" name="sale_price" id="sale_price_hidden" value="{{ $product->sale_price }}">
                        </div>
                        @error('sale_price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="stock">Stok</label>
                        <input type="number" class="form-control @error('stock') is-invalid @enderror" id="stock" name="stock" value="{{ old('stock', $product->stock) }}" required>
                        @error('stock')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="is_active">Aktif</label>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Simpan</button>

                    @push('scripts')
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            // Format price inputs on page load
                            document.querySelectorAll('.price-input').forEach(function(input) {
                                // Add input event listener
                                input.addEventListener('input', function(e) {
                                    // Remove non-numeric characters
                                    let value = this.value.replace(/[^0-9]/g, '');
                                    
                                    // Format the number with thousand separators
                                    if (value) {
                                        let number = parseInt(value);
                                        this.value = number.toLocaleString('id-ID');
                                        
                                        // Update the hidden input
                                        let hiddenId = this.id;
                                        if (hiddenId === 'display_price') hiddenId = 'price';
                                        else hiddenId += '_hidden';
                                        
                                        let hiddenInput = document.getElementById(hiddenId);
                                        if (hiddenInput) {
                                            hiddenInput.value = number;
                                            console.log('Updated hidden input', hiddenId, 'to', number);
                                        }
                                    } else {
                                        this.value = '';
                                        let hiddenId = this.id === 'display_price' ? 'price' : this.id + '_hidden';
                                        let hiddenInput = document.getElementById(hiddenId);
                                        if (hiddenInput) {
                                            hiddenInput.value = '';
                                        }
                                    }
                                });

                                // Handle initial formatting
                                let initialValue = input.getAttribute('data-initial-value');
                                if (initialValue) {
                                    input.value = parseInt(initialValue).toLocaleString('id-ID');
                                }
                            });
                        });
                    </script>
                    @endpush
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
    // Initialize price input with Cleave.js
    const priceInput = new Cleave('#display_price', {
        numeral: true,
        numeralThousandsGroupStyle: 'thousand',
        numeralDecimalMark: ',',
        delimiter: '.',
        prefix: '',
        numeralPositiveOnly: true
    });

    // Submit form
    const form = document.getElementById('editProductForm');
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = 'Menyimpan...';

        // Get raw value from display price and clean it
        const displayPrice = document.getElementById('display_price').value;
        const cleanPrice = displayPrice.replace(/[^0-9]/g, '');
        document.getElementById('price').value = cleanPrice;

        const formData = new FormData(this);
        console.log('Form data before submit:');
        for (let [key, value] of formData.entries()) {
            console.log(`${key}:`, value);
        }

        // Submit form normally
        this.submit();
    });
</script>
<script>
$(document).ready(function() {
    // Handler input foto
    let photoCount = {{ $product->images->count() }};
    $('#addPhotoInput').click(function() {
        photoCount++;
        const newPhotoDiv = document.createElement('div');
        newPhotoDiv.className = 'photo-input-group new-photo mb-3';
        newPhotoDiv.innerHTML = `
            <div class="form-group">
                <label>Foto ${photoCount}</label>
                <input type="file" class="form-control photo-input" name="photos[]" accept="image/*" required>
                <small class="text-muted">Upload foto baru</small>
            </div>
            <div class="mt-2">
                <img class="preview-image" style="max-width: 200px; display: none;">
            </div>
            <button type="button" class="btn btn-danger btn-sm mt-2 remove-photo">
                <i class="fas fa-times"></i> Hapus
            </button>
        `;

        document.getElementById('photoInputsContainer').appendChild(newPhotoDiv);

        // Trigger click on the new file input
        const fileInput = newPhotoDiv.querySelector('input[type="file"]');
        fileInput.click();
    });

    // Hapus input foto
    $(document).on('click', '.remove-photo', function() {
        $(this).closest('.photo-input-group').remove();
        updatePhotoLabels();
    });

});

// Fungsi preview gambar
function previewImage(input) {
    const preview = input.closest('.photo-input-group').querySelector('.preview-image');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        }
        reader.readAsDataURL(input.files[0]);
    } else {
        preview.style.display = 'none';
    }
}

// Tambahkan event listener untuk input file yang sudah ada
document.querySelectorAll('.photo-input').forEach(input => {
    input.addEventListener('change', function() {
        previewImage(this);
    });
});

// Update label foto setelah penghapusan
function updatePhotoLabels() {
    $('.photo-input-group').each(function(index) {
        $(this).find('label').text('Foto ' + (index + 1));
    });
}
</script>
@endpush
