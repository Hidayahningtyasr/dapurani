<?php

namespace App\Http\Controllers;

use App\Models\Shipping;
use App\Models\Order;
use App\Models\ShippingMethod;
use Illuminate\Http\Request;

class ShippingController extends Controller
{
    public function index()
    {
        $shippings = Shipping::with(['order', 'shippingMethod'])->latest()->paginate(15);
        return view('shipping.index', compact('shippings'));
    }

    public function create()
    {
        $orders = Order::all();
        $shippingMethods = ShippingMethod::all();
        return view('shipping.create', compact('orders', 'shippingMethods'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'shipping_method_id' => 'required|exists:shipping_methods,id',
            'status' => 'required|in:menunggu_diambil,sudah_dikirim,sudah_diterima',
            'notify_customer' => 'nullable|boolean',
            'notify_admin' => 'nullable|boolean',
            'auto_update' => 'nullable|boolean',
            'notes' => 'nullable|string|max:200',
        ]);
        $validated['notify_customer'] = $request->has('notify_customer');
        $validated['notify_admin'] = $request->has('notify_admin');
        $validated['auto_update'] = $request->has('auto_update');
        Shipping::create($validated);
// Update status order menjadi 'shipping'
$order = \App\Models\Order::find($validated['order_id']);
if ($order) {
    $order->status = 'menunggu_diambil';
    $order->save();
}
        return redirect()->route('admin.orders.index', ['status' => 'shipping'])->with('success', 'Data pengiriman berhasil ditambahkan.');
    }

    public function edit(Shipping $shipping)
    {
        $orders = Order::all();
        $shippingMethods = ShippingMethod::all();
        return view('shipping.edit', compact('shipping', 'orders', 'shippingMethods'));
    }

    public function update(Request $request, Shipping $shipping)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'shipping_method_id' => 'required|exists:shipping_methods,id',
            'status' => 'required|in:menunggu_diambil,sudah_dikirim,sudah_diterima',
            'notify_customer' => 'nullable|boolean',
            'notify_admin' => 'nullable|boolean',
            'auto_update' => 'nullable|boolean',
            'notes' => 'nullable|string|max:200',
        ]);
        $validated['notify_customer'] = $request->has('notify_customer');
        $validated['notify_admin'] = $request->has('notify_admin');
        $validated['auto_update'] = $request->has('auto_update');

        // Flash debug info before update
        session()->flash('debug_shipping_before', [
            'input' => $validated,
            'shipping_id' => $shipping->id,
            'shipping_status_before' => $shipping->status
        ]);

        $shipping->update($validated);

        // Flash debug info after update
        session()->flash('debug_shipping_after', [
            'shipping_id' => $shipping->id,
            'shipping_status_after' => $shipping->status
        ]);

        // Sinkronisasi status order
        $order = \App\Models\Order::find($validated['order_id']);
        if ($order) {
            if ($shipping->status === 'sudah_dikirim') {
                $order->status = 'dikirim';
                $order->save();
            } elseif ($shipping->status === 'sudah_diterima') {
                $order->status = 'diterima';
                $order->save();
            } elseif ($shipping->status === 'menunggu_diambil') {
                $order->status = 'menunggu_diambil_kurir';
                $order->save();
            }
        }
        return redirect()->route('admin.orders.index', ['status' => 'shipping'])->with('success', 'Data pengiriman berhasil diperbarui.');
    }

    public function destroy(Shipping $shipping)
    {
        $shipping->delete();
        return redirect()->route('admin.orders.index', ['status' => 'shipping'])->with('success', 'Data pengiriman berhasil dihapus.');
    }
}
