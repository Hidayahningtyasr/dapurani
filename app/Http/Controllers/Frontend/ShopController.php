<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::where('is_active', true)
            ->with(['category', 'images', 'orderItems']);

        // Filter by categories
        if ($request->has('categories')) {
            $query->whereIn('category_id', $request->categories);
        }

        // Filter by price range
        if ($request->filled('min_price')) {
            $query->where('current_price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('current_price', '<=', $request->max_price);
        }

        // Search by name
        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        // Sort products
        switch ($request->sort) {
            case 'price_low':
                $query->orderBy('current_price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('current_price', 'desc');
                break;
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;
            case 'newest':
            default:
                $query->orderBy('created_at', 'desc');
        }

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::where('is_active', true)->get();

        return view('frontend.shop.index', compact('products', 'categories'));
    }

    public function show($id)
    {
        $product = Product::where('id', $id)
            ->where('is_active', true)
            ->with(['category', 'images', 'attributes', 'reviews'])
            ->firstOrFail();

        // Get related products from same category
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->with(['category', 'images', 'orderItems'])
            ->limit(4)
            ->get();

        return view('frontend.product', compact('product', 'relatedProducts'));
    }

    public function category($id)
    {
        $category = Category::where('id', $id)
            ->where('is_active', true)
            ->firstOrFail();

        $products = Product::where('category_id', $category->id)
            ->where('is_active', true)
            ->with(['category', 'images', 'orderItems'])
            ->paginate(12);

        $categories = Category::where('is_active', true)->get();

        return view('frontend.shop.category', compact('category', 'products', 'categories'));
    }

    public function search(Request $request)
    {
        $query = $request->get('q');

        $products = Product::where('is_active', true)
            ->where(function($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%");
            })
            ->with(['category', 'images', 'orderItems'])
            ->paginate(12);

        return view('frontend.shop.search', compact('products', 'query'));
    }
}
