<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\PaymentProof;
use App\Models\Review;
use App\Notifications\OrderCancelled;
use App\Notifications\RefundRequested;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    public function index()
    {
        $orders = auth()->guard('customer')->user()->orders()
            ->latest()
            ->paginate(10);

        return view('customer.orders.index', compact('orders'));
    }

    public function show($orderNumber)
    {
        $order = Order::with(['items.product', 'paymentProof'])
            ->where('order_number', $orderNumber)
            ->where('customer_id', auth()->guard('customer')->id())
            ->firstOrFail();

        return view('customer.orders.show', compact('order'));
    }

    public function uploadPayment(Request $request, $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->where('customer_id', auth()->guard('customer')->id())
            ->firstOrFail();

        if ($order->payment_status !== 'pending' || $order->payment_method !== 'bank_transfer') {
            return back()->with('error', 'Tidak dapat mengunggah bukti pembayaran untuk pesanan ini.');
        }

        $request->validate([
            'bank_name' => 'required|string|max:100',
            'account_name' => 'required|string|max:100',
            'amount' => 'required|numeric|min:1',
            'payment_proof' => 'required|image|max:2048', // max 2MB
            'notes' => 'nullable|string|max:500',
        ]);

        // Upload file
        $file = $request->file('payment_proof');
        $filename = time() . '_' . $file->getClientOriginalName();
        $path = 'assets/buktipembayaran/' . $filename;
        $file->move(public_path('assets/buktipembayaran'), $filename);

        // Create payment proof
        PaymentProof::create([
            'order_id' => $order->id,
            'file_path' => $path,
            'bank_name' => $request->bank_name,
            'account_name' => $request->account_name,
            'amount' => $request->amount,
            'notes' => $request->notes,
        ]);

        // Update order payment status
        $order->update([
            'payment_status' => 'menunggu_konfirmasi',
        ]);

        return back()->with('success', 'Bukti pembayaran berhasil diunggah.');
    }

    /**
     * Show the form for cancelling an order
     */
    public function showCancelForm($orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->where('customer_id', auth()->guard('customer')->id())
            ->firstOrFail();

        // Only allow cancellation for pending or processing orders
        if (!in_array($order->status, [
            Order::STATUS_PENDING, 
            Order::STATUS_PROCESSING
        ])) {
            return redirect()->route('customer.orders.show', $order->order_number)
                ->with('error', 'Pesanan tidak dapat dibatalkan karena sudah dalam proses pengiriman.');
        }

        return view('customer.orders.cancel', compact('order'));
    }

    /**
     * Process order cancellation
     */
    public function cancel(Request $request, $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->where('customer_id', auth()->guard('customer')->id())
            ->firstOrFail();

        // Validate cancellation
        if (!in_array($order->status, [
            Order::STATUS_PENDING, 
            Order::STATUS_PROCESSING
        ])) {
            return redirect()->back()
                ->with('error', 'Pesanan tidak dapat dibatalkan karena sudah dalam proses pengiriman.');
        }

        // Start transaction
        DB::beginTransaction();

        try {
            // Update order status
            $order->update([
                'status' => Order::STATUS_CANCELLED,
                'cancelled_at' => now(),
                'cancellation_reason' => $request->reason,
                'cancellation_notes' => $request->notes,
                'cancelled_by' => 'customer',
            ]);

            // If payment was made, process refund
            if ($order->payment_status === 'paid') {
                $order->update([
                    'refund_status' => 'pending',
                    'refund_requested_at' => now(),
                ]);

                // Notify admin about refund request
                // $admin = User::where('role', 'admin')->first();
                // $admin->notify(new RefundRequested($order));
            }

            // Restore product stock
            foreach ($order->items as $item) {
                $product = $item->product;
                if ($product) {
                    $product->increment('stock', $item->quantity);
                }
            }

            // Send notification to customer
            // $order->customer->notify(new OrderCancelled($order));

            DB::commit();

            // Redirect to refund status page if payment was made
            if ($order->payment_status === 'paid') {
                return redirect()->route('customer.orders.refund', $order->order_number)
                    ->with('success', 'Pesanan berhasil dibatalkan. Permintaan pengembalian dana Anda sedang diproses.');
            }

            return redirect()->route('customer.orders.show', $order->order_number)
                ->with('success', 'Pesanan berhasil dibatalkan.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error cancelling order: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat membatalkan pesanan. Silakan coba lagi.');
        }
    }

    /**
     * Show refund status
     */
    public function showRefundStatus($orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->where('customer_id', auth()->guard('customer')->id())
            ->whereIn('status', [
                Order::STATUS_CANCELLED,
                Order::STATUS_REFUNDED
            ])
            ->where('payment_status', 'paid')
            ->firstOrFail();

        return view('customer.orders.refund', compact('order'));
    }

    public function confirmReceipt(Request $request, $orderNumber)
    {
        \Log::info('Received confirmReceipt request', [
            'order_number' => $orderNumber,
            'request_data' => $request->all()
        ]);

        try {
            DB::beginTransaction();

            // Validasi input
            $rules = [
                'action_type' => 'required|in:confirm,return',
            ];

            // Tambahkan validasi berdasarkan action_type
            if ($request->action_type === 'return') {
                $rules['return_reason'] = 'required|string|max:500';
            } else {
                $rules['rating'] = 'required|integer|min:1|max:5';
                $rules['review'] = 'required|string|min:10|max:500';
            }

            $messages = [
                'action_type.required' => 'Tindakan harus dipilih.',
                'action_type.in' => 'Tindakan tidak valid.',
                'return_reason.required' => 'Alasan pengembalian harus diisi.',
                'return_reason.max' => 'Alasan pengembalian maksimal 500 karakter.',
                'rating.required' => 'Rating harus diisi.',
                'rating.integer' => 'Rating harus berupa angka.',
                'rating.min' => 'Rating minimal 1.',
                'rating.max' => 'Rating maksimal 5.',
                'review.required' => 'Ulasan harus diisi.',
                'review.min' => 'Ulasan minimal 10 karakter.',
                'review.max' => 'Ulasan maksimal 500 karakter.',
            ];

            $validator = validator($request->all(), $rules, $messages);

            if ($validator->fails()) {
                \Log::warning('Validation failed', [
                    'errors' => $validator->errors()->toArray()
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Cari order
            $order = Order::where('order_number', $orderNumber)
                ->where('customer_id', auth()->guard('customer')->id())
                ->whereIn('status', ['shipping', 'dikirim', 'menunggu_diambil_kurir'])
                ->first();

            if (!$order) {
                \Log::warning('Order not found or invalid status', [
                    'order_number' => $orderNumber
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Pesanan tidak ditemukan atau status tidak valid.'
                ], 404);
            }

            if ($order->customer_verified_at) {
                \Log::warning('Order already verified', [
                    'order_number' => $orderNumber
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Pesanan ini sudah dikonfirmasi sebelumnya.'
                ], 422);
            }

            if ($request->action_type === 'return') {
                // Update order for return request
                $order->update([
                    'status' => 'return_requested', 
                    'customer_verified_at' => now(),
                    'confirmation_status' => Order::CONFIRMATION_PENDING,
                    'confirmation_notes' => $request->return_reason
                ]);

                $message = 'Permintaan pengembalian telah diajukan. Menunggu review dari admin.';
            } else {
                // Create review
                Review::create([
                    'order_id' => $order->id,
                    'customer_id' => auth()->guard('customer')->id(),
                    'rating' => $request->rating,
                    'review' => $request->review,
                ]);

                // Update order status
                $order->update([
                    'status' => 'completed',
                    'customer_verified_at' => now(),
                    'confirmation_status' => 'accepted',
                    'confirmation_notes' => 'Pesanan diterima dalam kondisi baik'
                ]);

                $message = 'Terima kasih atas konfirmasi dan ulasan Anda!';
            }

            DB::commit();
            
            \Log::info('Order confirmation successful', [
                'order_number' => $orderNumber,
                'action_type' => $request->action_type
            ]);

            if ($request->action_type !== 'return') {
    $order->status = 'completed';
    $order->confirmation_status = 'accepted';
    $order->customer_verified_at = now();
    $order->save();
}

            // Update shipping status jika ada
            if ($order->shipping) {
                $order->shipping->status = 'sudah_diterima';
                $order->shipping->save();
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'order' => [
                    'status' => $order->status,
                    'confirmation_status' => $order->confirmation_status
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            
            \Log::error('Error in confirmReceipt:', [
                'order_number' => $orderNumber,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memproses konfirmasi Anda.',
                'debug' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }
}
