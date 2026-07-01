<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductImage;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::with(['category', 'images'])
            ->orderBy('id', 'desc')
            ->paginate(10);
        return view('admin.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Log nilai harga sebelum cleaning
        \Log::info('Price values before cleaning:', [
            'price' => $request->price,
            'sale_price' => $request->sale_price
        ]);

        // Clean price inputs and convert to integer
        $price = $request->price;
        $salePrice = $request->sale_price;

        // Convert to integer if not empty
        if (!empty($price)) {
            $price = (int) str_replace(['.', ','], '', $price);
        }
        if (!empty($salePrice)) {
            $salePrice = (int) str_replace(['.', ','], '', $salePrice);
        }

        $request->merge([
            'price' => $price,
            'sale_price' => $salePrice
        ]);

        // Log nilai harga setelah cleaning
        \Log::info('Price values after cleaning:', [
            'price' => $price,
            'sale_price' => $salePrice,
            'raw_price' => $request->price,
            'raw_sale_price' => $request->sale_price
        ]);

        $request->validate([
            'name' => 'required|max:255|unique:products,name',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'photos.*' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        try {
            DB::beginTransaction();

            $product = Product::create($request->only([
                'name',
                'category_id',
                'description',
                'price',
                'sale_price',
                'stock',
                'is_active'
            ]));

            // Handle photos
            if ($request->hasFile('photos')) {
                foreach ($request->file('photos') as $index => $photo) {
                    $filename = time() . '_' . $index . '.' . $photo->getClientOriginalExtension();
                    $photo->move(public_path('assets/produk'), $filename);
                    
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image' => $filename,
                        'is_primary' => $index === 0, // First photo is primary
                        'sort_order' => $index
                    ]);

                    \Log::info('Photo saved successfully', ['filename' => $filename]);
                }
            }

            DB::commit();

            return redirect()->route('admin.products.index')
                ->with('success', 'Produk berhasil ditambahkan.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error menambahkan produk: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product = Product::with('images')->findOrFail($id);
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            DB::beginTransaction();

            // Get product
            $product = Product::findOrFail($id);

            // Validate request
            $validated = $request->validate([
                'name' => 'required|max:255|unique:products,name,' . $id,
                'category_id' => 'required|exists:categories,id',
                'description' => 'nullable',
                'price' => 'required',
                'sale_price' => 'nullable',
                'stock' => 'required|integer|min:0',
                'is_active' => 'required|boolean'
            ]);

            // Process price
            $price = $request->input('price');
            if (empty($price)) {
                throw new \Exception('Harga tidak boleh kosong');
            }

            // Clean price
            $cleanPrice = preg_replace('/[^0-9]/', '', $price);
            $priceValue = (int) $cleanPrice;

            if ($priceValue <= 0) {
                throw new \Exception('Harga harus lebih dari 0');
            }

            // Process sale price
            $salePrice = $request->input('sale_price');
            $salePriceValue = null;
            
            if (!empty($salePrice)) {
                $cleanSalePrice = preg_replace('/[^0-9]/', '', $salePrice);
                $salePriceValue = (int) $cleanSalePrice;
            }

            \Log::info('Price values:', [
                'id' => $product->id,
                'raw_price' => $price,
                'clean_price' => $cleanPrice,
                'price_value' => $priceValue,
                'current_price' => $product->price,
                'raw_sale' => $salePrice,
                'sale_value' => $salePriceValue
            ]);

            // Update product
            $product->update([
                'name' => $request->name,
                'description' => $request->description,
                'category_id' => $request->category_id,
                'price' => $priceValue,
                'sale_price' => $salePriceValue,
                'stock' => $request->stock,
                'is_active' => $request->is_active
            ]);

            // Verify update
            $check = DB::select('select id, price, sale_price from products where id = ?', [$id]);
            \Log::info('After update:', [
                'product_id' => $product->id,
                'price_before' => $product->getOriginal('price'),
                'price_after' => $product->price,
                'sale_price' => $product->sale_price,
                'db_check' => $check
            ]);

            // Force refresh
            $product->refresh();

            // Handle photos
            if ($request->hasFile('photos')) {
                foreach ($request->file('photos') as $imageId => $photo) {
                    if ($photo && $photo->isValid()) {
                        // Generate filename
                        $filename = time() . '_' . $imageId . '.' . $photo->getClientOriginalExtension();
                        
                        // Move file
                        $photo->move(public_path('assets/produk'), $filename);
                        
                        // Cek apakah ini update foto yang sudah ada
                        $existingImage = ProductImage::find($imageId);
                        if ($existingImage) {
                            // Delete old file if exists
                            $oldPath = public_path('assets/produk/' . $existingImage->image);
                            if (file_exists($oldPath)) {
                                unlink($oldPath);
                            }
                            
                            // Update image
                            $existingImage->update([
                                'image' => $filename
                            ]);
                        } else {
                            // Create new image
                            ProductImage::create([
                                'product_id' => $product->id,
                                'image' => $filename,
                                'is_primary' => false,
                                'sort_order' => $imageId
                            ]);
                        }
                    }
                }
            }

            // Delete removed images
            $existingImageIds = $request->input('existing_images', []);
            $product->images()->whereNotIn('id', $existingImageIds)->each(function($image) {
                // Delete the physical file
                if (file_exists(public_path('assets/produk/' . $image->image))) {
                    unlink(public_path('assets/produk/' . $image->image));
                }
                $image->delete();
            });

            DB::commit();

            return redirect()->route('admin.products.index')
                ->with('success', 'Produk berhasil diperbarui.');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error updating product:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return back()->with('error', 'Error memperbarui produk: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            DB::beginTransaction();

            $product = Product::findOrFail($id);

            // Delete images
            foreach ($product->images as $image) {
                Storage::delete('public/' . $image->image);
                $image->delete();
            }


            // Delete product
            $product->delete();

            DB::commit();

            return redirect()->route('admin.products.index')
                ->with('success', 'Product deleted successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error deleting product: ' . $e->getMessage());
        }
    }

    /**
     * Delete a specific product image.
     */
    public function deleteImage(string $id)
    {
        $image = ProductImage::findOrFail($id);
        Storage::delete('public/' . $image->image);
        $image->delete();

        return response()->json(['success' => true]);
    }

    /**
     * Set primary image for product.
     */
    public function setPrimaryImage(string $id)
    {
        $image = ProductImage::findOrFail($id);
        $product = $image->product;

        // Remove primary status from all other images
        $product->images()->update(['is_primary' => false]);

        // Set this image as primary
        $image->update(['is_primary' => true]);

        return response()->json(['success' => true]);
    }
}
