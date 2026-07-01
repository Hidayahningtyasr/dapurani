<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty!');
        }

        $total = 0;
        $items = [];

        foreach ($cart as $item) {
            $product = Product::find($item['id']);
            if ($product) {
                $price = $product->sale_price ?? $product->price;
                $subtotal = $price * $item['quantity'];
                $total += $subtotal;

                $items[] = [
                    'product' => $product,
                    'quantity' => $item['quantity'],
                    'price' => $price,
                    'subtotal' => $subtotal
                ];
            }
        }

        return view('frontend.checkout.index', compact('items', 'total'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'shipping_name' => 'required|string|max:255',
            'shipping_phone' => 'required|string|max:20',
            'shipping_address' => 'required|string',
            'shipping_city' => 'required|string|max:255',
            'shipping_state' => 'required|string|max:255',
            'shipping_zip' => 'required|string|max:20',
            'billing_name' => 'required|string|max:255',
            'billing_phone' => 'required|string|max:20',
            'billing_address' => 'required|string',
            'billing_city' => 'required|string|max:255',
            'billing_state' => 'required|string|max:255',
            'billing_zip' => 'required|string|max:20',
            'payment_method' => 'required|in:cod,bank_transfer',
            'notes' => 'nullable|string'
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty!');
        }

        try {
            DB::beginTransaction();

            // Create order
            $total = 0;
            $shipping_address = json_encode([
                'name' => $request->shipping_name,
                'phone' => $request->shipping_phone,
                'address' => $request->shipping_address,
                'city' => $request->shipping_city,
                'state' => $request->shipping_state,
                'zip' => $request->shipping_zip
            ]);

            $billing_address = json_encode([
                'name' => $request->billing_name,
                'phone' => $request->billing_phone,
                'address' => $request->billing_address,
                'city' => $request->billing_city,
                'state' => $request->billing_state,
                'zip' => $request->billing_zip
            ]);

            $order = Order::create([
                'customer_id' => Auth::guard('customer')->id(),
                'order_number' => 'ORD-' . Str::random(10),
                'total_amount' => 0, // Will be updated later
                'shipping_address' => $shipping_address,
                'billing_address' => $billing_address,
                'payment_method' => $request->payment_method,
                'notes' => $request->notes
            ]);

            // Create order items
            foreach ($cart as $item) {
                $product = Product::find($item['id']);
                if ($product) {
                    $price = $product->sale_price ?? $product->price;
                    $subtotal = $price * $item['quantity'];
                    $total += $subtotal;

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'quantity' => $item['quantity'],
                        'price' => $price,
                        'subtotal' => $subtotal
                    ]);

                    // Update product stock
                    $product->decrement('stock', $item['quantity']);
                }
            }

            // Update order total
            $order->update(['total_amount' => $total]);

            // Clear cart
            session()->forget('cart');

            DB::commit();

            return redirect()->route('checkout.success', $order->order_number)
                ->with('success', 'Order placed successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error processing order: ' . $e->getMessage());
        }
    }

    public function success($orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->where('customer_id', Auth::guard('customer')->id())
            ->with(['items.product'])
            ->firstOrFail();

        return view('frontend.checkout.success', compact('order'));
    }
}
