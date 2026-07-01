<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RawMaterial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RawMaterialController extends Controller
{
    public function index()
    {
        $rawMaterials = RawMaterial::latest()->paginate(10);
        return view('admin.raw-materials.index', compact('rawMaterials'));
    }

    public function create()
    {
        return view('admin.raw-materials.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:raw_materials,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'unit' => 'required|string|max:20',
            'minimum_stock' => 'required|numeric|min:0',
            'current_stock' => 'required|numeric|min:0',
            'category' => 'required|in:seafood,spices,vegetables,other',
            'status' => 'required|in:active,inactive',
        ]);

        RawMaterial::create($validated);

        return redirect()->route('admin.raw-materials.index')
            ->with('success', 'Raw material created successfully.');
    }

    public function edit(RawMaterial $rawMaterial)
    {
        return view('admin.raw-materials.edit', compact('rawMaterial'));
    }

    public function update(Request $request, RawMaterial $rawMaterial)
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:raw_materials,code,' . $rawMaterial->id,
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'unit' => 'required|string|max:20',
            'minimum_stock' => 'required|numeric|min:0',
            'current_stock' => 'required|numeric|min:0',
            'category' => 'required|in:seafood,spices,vegetables,other',
            'status' => 'required|in:active,inactive',
        ]);

        $rawMaterial->update($validated);

        return redirect()->route('admin.raw-materials.index')
            ->with('success', 'Raw material updated successfully.');
    }

    public function destroy(RawMaterial $rawMaterial)
    {
        try {
            // Perform soft delete
            $rawMaterial->delete();
            
            return redirect()->route('admin.raw-materials.index')
                ->with('success', 'Raw material has been moved to trash.');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to delete raw material. Please try again.');
        }
    }
    
    /**
     * Permanently delete the specified resource from storage.
     */
    /**
     * Display a listing of the trashed raw materials.
     */
    public function trash()
    {
        $rawMaterials = RawMaterial::onlyTrashed()->latest()->paginate(10);
        return view('admin.raw-materials.trash', compact('rawMaterials'));
    }

    /**
     * Restore the specified resource from trash.
     */
    public function restore($id)
    {
        try {
            $rawMaterial = RawMaterial::withTrashed()->findOrFail($id);
            $rawMaterial->restore();
            
            return redirect()->route('admin.raw-materials.trash')
                ->with('success', 'Raw material has been restored successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to restore raw material. Please try again.');
        }
    }

    /**
     * Permanently delete the specified resource from storage.
     */
    public function forceDelete($id)
    {
        DB::beginTransaction();
        
        try {
            $rawMaterial = RawMaterial::withTrashed()->findOrFail($id);
            
            // Check if there are any purchase items
            if ($rawMaterial->purchaseItems()->exists()) {
                return back()->with('error', 'Cannot permanently delete raw material because it has associated purchase records.');
            }
            
            // Permanently delete
            $rawMaterial->purchases()->detach();
            $rawMaterial->forceDelete();
            
            DB::commit();
            
            return redirect()->route('admin.raw-materials.trash')
                ->with('success', 'Raw material has been permanently deleted.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to permanently delete raw material. Please try again.');
        }
    }
}
