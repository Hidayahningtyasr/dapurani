<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\RawMaterial;
use App\Models\PurchaseItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    public function index()
    {
        $purchases = Purchase::with('supplier')->latest()->paginate(10);
        return view('admin.purchases.index', compact('purchases'));
    }

    public function create()
    {
        $suppliers = Supplier::where('status', 'active')->get();
        $rawMaterials = RawMaterial::where('status', 'active')->get();
        return view('admin.purchases.create', compact('suppliers', 'rawMaterials'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'date' => 'required|date',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.raw_material_id' => 'required|exists:raw_materials,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0'
        ]);

        try {
            DB::beginTransaction();

            // Generate purchase number
            $latestPurchase = Purchase::latest()->first();
            $number = $latestPurchase ? intval(substr($latestPurchase->purchase_number, 3)) + 1 : 1;
            $purchaseNumber = 'PO-' . str_pad($number, 6, '0', STR_PAD_LEFT);

            // Create purchase
            $purchase = Purchase::create([
                'purchase_number' => $purchaseNumber,
                'supplier_id' => $validated['supplier_id'],
                'date' => parseIndonesianDate($validated['date'])->format('Y-m-d'),
                'notes' => $validated['notes'],
                'status' => 'pending',
                'total_amount' => 0
            ]);

            $totalAmount = 0;

            // Create purchase items
            foreach ($validated['items'] as $item) {
                $totalPrice = $item['quantity'] * $item['unit_price'];
                $totalAmount += $totalPrice;

                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'raw_material_id' => $item['raw_material_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'total_price' => $totalPrice
                ]);
            }

            // Update purchase total
            $purchase->update(['total_amount' => $totalAmount]);

            DB::commit();

            return redirect()->route('admin.purchases.index')
                ->with('success', 'Purchase order created successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error creating purchase order. ' . $e->getMessage());
        }
    }

    public function show(Purchase $purchase)
    {
        $purchase->load(['supplier', 'items.rawMaterial']);
        return view('admin.purchases.show', compact('purchase'));
    }
    
    public function edit(Purchase $purchase)
    {
        if ($purchase->status !== 'pending') {
            return redirect()->route('admin.purchases.show', $purchase)
                ->with('error', 'Hanya pembelian dengan status pending yang dapat diedit.');
        }
        
        $suppliers = \App\Models\Supplier::where('status', 'active')->get();
        $rawMaterials = \App\Models\RawMaterial::where('status', 'active')->get();
        $purchase->load('items');
        
        return view('admin.purchases.edit', compact('purchase', 'suppliers', 'rawMaterials'));
    }

    public function update(Request $request, Purchase $purchase)
    {
        if ($purchase->status !== 'pending') {
            return back()->with('error', 'Hanya pembelian dengan status pending yang dapat diupdate.');
        }
        
        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'date' => 'required|date',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.raw_material_id' => 'required|exists:raw_materials,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0'
        ]);
        
        try {
            DB::beginTransaction();
            
            // Update purchase
            $purchase->update([
                'supplier_id' => $validated['supplier_id'],
                'date' => parseIndonesianDate($validated['date'])->format('Y-m-d'),
                'notes' => $validated['notes']
            ]);
            
            // Delete existing items
            $purchase->items()->delete();
            
            $totalAmount = 0;
            
            // Create new purchase items
            foreach ($validated['items'] as $item) {
                $totalPrice = $item['quantity'] * $item['unit_price'];
                $totalAmount += $totalPrice;
                
                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'raw_material_id' => $item['raw_material_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'total_price' => $totalPrice
                ]);
            }
            
            // Update purchase total
            $purchase->update(['total_amount' => $totalAmount]);
            
            DB::commit();
            
            return redirect()->route('admin.purchases.show', $purchase)
                ->with('success', 'Pembelian berhasil diperbarui.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memperbarui pembelian. ' . $e->getMessage());
        }
    }
    
    public function updateStatus(Request $request, Purchase $purchase)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,received,cancelled'
        ]);

        try {
            DB::beginTransaction();

            $purchase->update(['status' => $validated['status']]);

            // Update raw material stock if purchase is received
            if ($validated['status'] === 'received') {
                foreach ($purchase->items as $item) {
                    $rawMaterial = $item->rawMaterial;
                    $rawMaterial->current_stock += $item->quantity;
                    $rawMaterial->save();
                }
            }

            DB::commit();

            return redirect()->route('admin.purchases.show', $purchase)
                ->with('success', 'Purchase status updated successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error updating purchase status. ' . $e->getMessage());
        }
    }

    public function destroy(Purchase $purchase)
    {
        if ($purchase->status === 'received') {
            return back()->with('error', 'Cannot delete received purchase orders.');
        }

        $purchase->delete();

        return redirect()->route('admin.purchases.index')
            ->with('success', 'Purchase order deleted successfully.');
    }
}
