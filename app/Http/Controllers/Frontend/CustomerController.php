<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{


    public function dashboard()
    {
        $recentOrders = Order::where('customer_id', Auth::guard('customer')->id())
            ->latest()
            ->take(5)
            ->get();

        return view('customer.dashboard', compact('recentOrders'));
    }

    public function orders()
    {
        $orders = Order::where('customer_id', Auth::guard('customer')->id())
            ->latest()
            ->paginate(10);

        return view('customer.orders', compact('orders'));
    }

    public function profile()
    {
        return view('customer.profile', ['user' => Auth::guard('customer')->user()]);
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:customers,email,' . Auth::guard('customer')->id(),
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'city' => 'required|string|max:100',
            'postal_code' => 'required|string|max:10'
        ]);

        $user = Auth::guard('customer')->user();
        $user->update($request->all());

        return redirect()->route('customer.profile')
            ->with('success', 'Profil berhasil diperbarui!');
    }
}
