<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'city' => 'required|string|max:255',
            'postal_code' => 'required|string|max:10',
            'shipping_method' => 'required|in:regular,express',
            'payment_method' => 'required|in:bank_transfer,cod'
        ]);

        $cart = Cart::where('user_id', auth()->id())
            ->orWhere('session_id', session()->get('cart_session_id'))
            ->with('items.product')
            ->firstOrFail();

        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty');
        }

        $shippingCost = [
            'regular' => 10000,
            'express' => 20000
        ][$request->shipping_method];

        DB::beginTransaction();
        try {
            // Create order
            $order = Order::create([
                'user_id' => auth()->id(),
                'order_number' => 'ORD-' . strtoupper(Str::random(10)),
                'status' => Order::STATUS_PENDING,
                'payment_status' => Order::PAYMENT_PENDING,
                'payment_method' => $request->payment_method,
                'shipping_address' => [
                    'name' => $request->name,
                    'phone' => $request->phone,
                    'address' => $request->address,
                    'city' => $request->city,
                    'postal_code' => $request->postal_code
                ],
                'shipping_method' => $request->shipping_method,
                'shipping_cost' => $shippingCost,
                'total' => $cart->total + $shippingCost,
                'notes' => $request->notes
            ]);

            // Create order items
            foreach ($cart->items as $item) {
                $order->items()->create([
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->product->current_price
                ]);
            }

            // Clear cart
            $cart->items()->delete();
            $cart->delete();

            DB::commit();

            // Clear cart session
            session()->forget('cart_session_id');
            session()->forget('cart_count');

            return redirect()->route('orders.show', $order->order_number)
                ->with('success', 'Order placed successfully! Your order number is ' . $order->order_number);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to place order. Please try again.');
        }
    }

    public function show($orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->where('user_id', auth()->id())
            ->with(['items.product'])
            ->firstOrFail();

        return view('orders.show', compact('order'));
    }
}
