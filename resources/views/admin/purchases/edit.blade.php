@extends('layouts.admin')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Edit Pembelian #{{ $purchase->purchase_number }}</h1>
            </div>
            <div class="col-sm-6">
                <div class="float-sm-right">
                    <a href="{{ route('admin.purchases.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <form action="{{ route('admin.purchases.update', $purchase) }}" method="POST" id="purchaseForm">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="supplier_id">Supplier <span class="text-danger">*</span></label>
                                <select class="form-control @error('supplier_id') is-invalid @enderror" id="supplier_id" name="supplier_id" required>
                                    <option value="">Pilih Supplier</option>
                                    @foreach($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}" {{ old('supplier_id', $purchase->supplier_id) == $supplier->id ? 'selected' : '' }}>
                                            {{ $supplier->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('supplier_id')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="date">Tanggal <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('date') is-invalid @enderror" id="date" name="date" value="{{ old('date', $purchase->date->format('Y-m-d')) }}" required>
                                @error('date')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="notes">Catatan</label>
                        <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="2">{{ old('notes', $purchase->notes) }}</textarea>
                        @error('notes')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Item Pembelian</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" id="addItem">
                            <i class="fas fa-plus"></i> Tambah Item
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="itemsTable">
                            <thead>
                                <tr>
                                    <th>Bahan Baku</th>
                                    <th width="150px">Jumlah</th>
                                    <th width="200px">Harga Satuan</th>
                                    <th width="200px">Total</th>
                                    <th width="50px"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($purchase->items as $index => $item)
                                    <tr class="item-row">
                                        <td>
                                            <select class="form-control raw-material-select" name="items[{{ $index }}][raw_material_id]" required>
                                                <option value="">Pilih Bahan Baku</option>
                                                @foreach($rawMaterials as $material)
                                                    <option value="{{ $material->id }}" 
                                                            data-unit="{{ $material->unit }}"
                                                            {{ old('items.'.$index.'.raw_material_id', $item->raw_material_id) == $material->id ? 'selected' : '' }}>
                                                        {{ $material->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td>
                                            <div class="input-group">
                                                <input type="number" step="0.01" class="form-control quantity" 
                                                       name="items[{{ $index }}][quantity]" 
                                                       value="{{ old('items.'.$index.'.quantity', $item->quantity) }}" required>
                                                <div class="input-group-append">
                                                    <span class="input-group-text unit-text">
                                                        {{ $item->rawMaterial->unit ?? '-' }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">Rp</span>
                                                </div>
                                                <input type="number" class="form-control unit-price" 
                                                       name="items[{{ $index }}][unit_price]" 
                                                       value="{{ old('items.'.$index.'.unit_price', $item->unit_price) }}" required>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">Rp</span>
                                                </div>
                                                <input type="text" class="form-control total-price" 
                                                       value="{{ number_format($item->total_price, 2) }}" readonly>
                                            </div>
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-danger btn-sm remove-item">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-right"><strong>Total Keseluruhan:</strong></td>
                                    <td>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Rp</span>
                                            </div>
                                            <input type="text" class="form-control" id="grandTotal" 
                                                   value="{{ number_format($purchase->total_amount, 2) }}" readonly>
                                        </div>
                                    </td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Perbarui Pembelian</button>
                </div>
            </div>
        </form>
    </div>
</section>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    let itemCount = {{ count($purchase->items) - 1 }};

    // Function to update row calculations
    function updateRowCalculations(row) {
        const quantity = parseFloat(row.querySelector('.quantity').value) || 0;
        const unitPrice = parseFloat(row.querySelector('.unit-price').value) || 0;
        const totalPrice = quantity * unitPrice;
        row.querySelector('.total-price').value = totalPrice.toFixed(2);
        updateGrandTotal();
    }

    // Function to update grand total
    function updateGrandTotal() {
        let total = 0;
        document.querySelectorAll('.total-price').forEach(input => {
            total += parseFloat(input.value) || 0;
        });
        document.getElementById('grandTotal').value = total.toFixed(2);
    }

    // Function to update unit text
    function updateUnitText(select, row) {
        const option = select.options[select.selectedIndex];
        const unit = option.dataset.unit || '-';
        row.querySelector('.unit-text').textContent = unit;
    }

    // Add item button click handler
    document.getElementById('addItem').addEventListener('click', function() {
        itemCount++;
        const template = document.querySelector('.item-row').cloneNode(true);
        
        // Update name attributes
        template.querySelectorAll('[name]').forEach(input => {
            const name = input.name.replace(/\[\d+\]/, `[${itemCount}]`);
            input.name = name;
            input.value = '';
            
            // Reset select values
            if (input.tagName === 'SELECT') {
                input.selectedIndex = 0;
            }
        });

        // Clear readonly fields and reset unit text
        template.querySelector('.total-price').value = '0.00';
        template.querySelector('.unit-text').textContent = '-';
        
        document.querySelector('#itemsTable tbody').appendChild(template);
    });

    // Remove item button click handler
    document.querySelector('#itemsTable').addEventListener('click', function(e) {
        if (e.target.closest('.remove-item')) {
            const rows = document.querySelectorAll('.item-row');
            if (rows.length > 1) {
                e.target.closest('.item-row').remove();
                updateGrandTotal();
            } else {
                // If it's the last row, just clear the values
                const row = rows[0];
                row.querySelectorAll('input[type="number"]').forEach(input => {
                    input.value = '';
                });
                row.querySelector('select').selectedIndex = 0;
                row.querySelector('.total-price').value = '0.00';
                row.querySelector('.unit-text').textContent = '-';
                updateGrandTotal();
            }
        }
    });

    // Input change handlers
    document.querySelector('#itemsTable').addEventListener('change', function(e) {
        const row = e.target.closest('.item-row');
        if (!row) return;

        if (e.target.classList.contains('raw-material-select')) {
            updateUnitText(e.target, row);
        }

        if (e.target.classList.contains('quantity') || e.target.classList.contains('unit-price')) {
            updateRowCalculations(row);
        }
    });

    // Input keyup handlers for real-time calculation
    document.querySelector('#itemsTable').addEventListener('keyup', function(e) {
        const row = e.target.closest('.item-row');
        if (!row) return;

        if (e.target.classList.contains('quantity') || e.target.classList.contains('unit-price')) {
            updateRowCalculations(row);
        }
    });

    // Initialize all rows
    document.querySelectorAll('.item-row').forEach(row => {
        const select = row.querySelector('.raw-material-select');
        if (select) {
            updateUnitText(select, row);
        }
        updateRowCalculations(row);
    });
});
</script>
@endpush
@endsection
