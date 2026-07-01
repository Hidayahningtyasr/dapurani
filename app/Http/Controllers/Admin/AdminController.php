<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Category;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // Middleware sudah diterapkan di rute
    }
    public function index()
    {
        $statistics = [
            'total_orders' => Order::count(),
            'total_products' => Product::count(),
            'total_categories' => Category::count(),
            'total_customers' => Customer::count(),
            'recent_orders' => Order::with('customer')
                ->latest()
                ->take(5)
                ->get(),
            'popular_products' => Product::withCount(['orderItems as total_sold' => function($query) {
                    $query->select(DB::raw('SUM(quantity)'));
                }])
                ->orderBy('total_sold', 'desc')
                ->take(5)
                ->get(),
            'monthly_sales' => Order::selectRaw('SUM(total) as total_sales, DATE_FORMAT(created_at, "%Y-%m") as month')
                ->groupBy('month')
                ->orderBy('month', 'desc')
                ->take(6)
                ->get()
                ->reverse()
                ->values(),
        ];

        return view('admin.dashboard.index', compact('statistics'));
    }
}
