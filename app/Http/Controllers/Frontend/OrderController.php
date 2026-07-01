<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\OrderItem;
use App\Models\ShippingMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function confirmPayment(Request $request, $orderNumber)
    {
        $request->validate([
            'bank_name' => 'required|string|max:50',
            'account_name' => 'required|string|max:100',
            'transfer_amount' => 'required|numeric|min:1',
            'proof_of_payment' => 'required|image|max:2048'
        ]);

        $order = Order::where('order_number', $orderNumber)
            ->where('customer_id', Auth::guard('customer')->id())
            ->firstOrFail();

        if ($order->payment_status !== 'pending') {
            return back()->with('error', 'Status pembayaran pesanan ini sudah diperbarui.');
        }

        // Store the proof of payment image
        $proofImage = $request->file('proof_of_payment');
        $imageName = $order->order_number . '-' . time() . '.' . $proofImage->extension();
        $proofImage->storeAs('public/payment-proofs', $imageName);

        // Update order payment details
        $order->payment_proof = $imageName;
        $order->payment_status = 'processing'; // Admin will verify and update to 'paid'
        $order->payment_details = json_encode([
            'bank_name' => $request->bank_name,
            'account_name' => $request->account_name,
            'transfer_amount' => $request->transfer_amount,
            'confirmed_at' => now()
        ]);
        $order->save();

        return redirect()->route('customer.orders.show', $order->order_number)
            ->with('success', 'Konfirmasi pembayaran berhasil dikirim. Tim kami akan memverifikasi pembayaran Anda segera.');
    }
    public function index()
    {
        $orders = Order::where('customer_id', Auth::guard('customer')->id())
            ->latest()
            ->paginate(10);

        return view('customer.orders', compact('orders'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'shipping_method' => 'required|string|exists:shipping_methods,code',
            'payment_method' => 'required|string|in:bank_transfer,cod,ewallet',
            'notes' => 'nullable|string'
        ]);

        // Get cart for authenticated customer
        $cart = Cart::with('items.product')
            ->where('customer_id', Auth::guard('customer')->id())
            ->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang belanja Anda kosong. Silakan tambahkan produk terlebih dahulu.');
        }

        $shippingMethod = ShippingMethod::where('code', $request->shipping_method)
            ->where('is_active', true)
            ->firstOrFail();

        $order = new Order();
        $order->order_number = 'ORD-' . strtoupper(uniqid());
        $order->customer_id = Auth::guard('customer')->id();
        $order->status = 'pending';
        $order->payment_status = 'pending';
        $order->payment_method = $request->payment_method;
        $order->shipping_method = $request->shipping_method;
        $order->shipping_cost = $shippingMethod->cost;
        // Calculate subtotal
        $subtotal = 0;
        foreach ($cart->items as $item) {
            $subtotal += $item->product->current_price * $item->quantity;
        }

        // Set order total (subtotal + shipping)
        $order->total = $subtotal + $order->shipping_cost;
        $order->notes = $request->notes;
        $order->shipping_address = json_encode([
            'name' => $request->name,
            'phone' => $request->phone,
            'address' => $request->address
        ]);
        $order->save();

        try {
            DB::beginTransaction();

            // Simpan item pesanan
            foreach ($cart->items as $item) {
                $order->items()->create([
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->product->current_price
                ]);
            }

            // Kosongkan keranjang
            $cart->items()->delete();

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('cart.index')
                ->with('error', 'Terjadi kesalahan saat membuat pesanan. Silakan coba lagi.');
        }

        return redirect()->route('customer.orders.index')
            ->with('success', 'Pesanan Anda berhasil dibuat!');
    }

    public function show($orderNumber)
    {
        $order = Order::with('items.product')
            ->where('order_number', $orderNumber)
            ->where('customer_id', Auth::guard('customer')->id())
            ->firstOrFail();

        return view('customer.order-detail', compact('order'));
    }
}
