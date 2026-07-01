<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Mail;

class HomeController extends Controller
{
    public function index()
    {
        // Get featured products (show all active products, but prioritize those with sale price)
        $featured_products = Product::where('is_active', true)
            ->with(['category', 'images', 'orderItems'])
            ->orderBy('sale_price', 'desc') // Products with sale price first
            ->orderBy('created_at', 'desc')
            ->limit(8)
            ->get();

        // Get new arrivals
        $new_arrivals = Product::where('is_active', true)
            ->with(['category', 'images', 'orderItems'])
            ->orderBy('created_at', 'desc')
            ->limit(8)
            ->get();

        // Get main categories with their products count
        $categories = Category::where('is_active', true)
            ->whereNull('parent_id')
            ->withCount('products')
            ->having('products_count', '>', 0)
            ->limit(6)
            ->get();

        return view('frontend.home', compact(
            'featured_products',
            'new_arrivals',
            'categories'
        ));
    }

    public function about()
    {
        return view('frontend.about');
    }

    public function contact()
    {
        return view('frontend.contact');
    }

    public function sendContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // Send email
        Mail::to('info@dapurani.com')->send(new \App\Mail\ContactForm($validated));

        return back()->with('success', 'Pesan Anda telah berhasil dikirim. Kami akan segera menghubungi Anda.');
    }
}
