<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\ShippingMethod;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{

    public function index()
    {
        $cart = $this->getOrCreateCart();
        $items = $cart->items()->with('product')->get();
        return view('frontend.cart.index', compact('cart', 'items'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $product = Product::findOrFail($request->input('product_id'));
        $cart = $this->getOrCreateCart();

        $cartItem = $cart->items()->where('product_id', $product->id)->first();

        if ($cartItem) {
            $cartItem->update([
                'quantity' => $cartItem->quantity + $request->input('quantity')
            ]);
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'quantity' => $request->input('quantity')
            ]);
        }

        // Update cart count in session
        session(['cart_count' => $cart->items()->count()]);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Produk berhasil ditambahkan ke keranjang!',
                'cart_count' => $cart->items()->count()
            ]);
        }

        return redirect()->route('cart.index')
            ->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    public function update(Request $request)
    {
        try {
            $request->validate([
                'item_id' => 'required|exists:cart_items,id',
                'quantity' => 'required|integer|min:1'
            ]);

            $cart = $this->getOrCreateCart();
            $cartItem = $cart->items()->with('product')->findOrFail($request->item_id);

            $cartItem->update([
                'quantity' => $request->quantity
            ]);

            // Reload cart items to get fresh data
            $cart->load('items.product');
            
            // Calculate subtotal for this item
            $subtotal = $cartItem->product->current_price * $cartItem->quantity;
            
            // Calculate total from all items
            $total = $cart->items->sum(function($item) {
                return $item->product->current_price * $item->quantity;
            });

            session(['cart_count' => $cart->items->count()]);

            return response()->json([
                'success' => true,
                'message' => 'Keranjang berhasil diperbarui!',
                'subtotal' => 'Rp ' . number_format($subtotal, 0, ',', '.'),
                'total' => 'Rp ' . number_format($total, 0, ',', '.'),
                'cart_count' => $cart->items->count()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memperbarui keranjang: ' . $e->getMessage()
            ], 500);
        }
    }

    public function remove(Request $request)
    {
        try {
            $request->validate([
                'item_id' => 'required|exists:cart_items,id'
            ]);

            $cart = $this->getOrCreateCart();
            $cartItem = $cart->items()->findOrFail($request->item_id);
            $cartItem->delete();

            // Reload cart items to get fresh data
            $cart->load('items.product');
            
            // Calculate total from remaining items
            $total = $cart->items->sum(function($item) {
                return $item->product->current_price * $item->quantity;
            });

            $cartCount = $cart->items->count();
            session(['cart_count' => $cartCount]);

            return response()->json([
                'success' => true,
                'message' => 'Produk berhasil dihapus dari keranjang!',
                'total' => 'Rp ' . number_format($total, 0, ',', '.'),
                'cart_count' => $cartCount
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghapus item: ' . $e->getMessage()
            ], 500);
        }
    }

    public function clear()
    {
        try {
            $cart = $this->getOrCreateCart();
            $cart->items()->delete();
            session(['cart_count' => 0]);

            return response()->json([
                'success' => true,
                'message' => 'Keranjang berhasil dikosongkan!',
                'cart_count' => 0
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengosongkan keranjang: ' . $e->getMessage()
            ], 500);
        }
    }

    public function checkout()
    {
        // Check if user is logged in
        if (!Auth::guard('customer')->check()) {
            return redirect()->route('customer.login')
                ->with('error', 'Silakan login terlebih dahulu untuk melanjutkan ke pembayaran.');
        }

        $cart = $this->getOrCreateCart();

        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang belanja Anda kosong.');
        }

        $customer = Auth::guard('customer')->user();
        $shippingMethods = ShippingMethod::where('is_active', true)->get();
        $paymentMethods = [
            'bank_transfer' => 'Transfer Bank',
            'cod' => 'Cash on Delivery',
            'ewallet' => 'E-Wallet'
        ];

        $items = $cart->items()->with('product')->get();
        return view('frontend.cart.checkout', compact('cart', 'items', 'customer', 'shippingMethods', 'paymentMethods'));
    }

    protected function getOrCreateCart()
    {
        $cart = null;
        
        if (Auth::guard('customer')->check()) {
            // For logged in customers, try to merge session cart if exists
            $sessionCart = Cart::where('session_id', session()->getId())
                ->whereNull('customer_id')
                ->first();

            $cart = Cart::firstOrCreate(
                ['customer_id' => Auth::guard('customer')->id()],
                ['session_id' => session()->getId()]
            );

            // If there was a session cart, merge its items into the user's cart
            if ($sessionCart) {
                foreach ($sessionCart->items as $item) {
                    $existingItem = $cart->items()->where('product_id', $item->product_id)->first();
                    if ($existingItem) {
                        $existingItem->update(['quantity' => $existingItem->quantity + $item->quantity]);
                    } else {
                        $cart->items()->create([
                            'product_id' => $item->product_id,
                            'quantity' => $item->quantity
                        ]);
                    }
                }
                $sessionCart->delete(); // Delete the session cart after merging
            }
        } else {
            $cart = Cart::firstOrCreate(
                ['session_id' => session()->getId()],
                ['customer_id' => null]
            );
        }

        // Update cart count in session
        session(['cart_count' => $cart->items()->count()]);

        return $cart;
    }
}
