<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Order::with('customer');

        // Filter by status if provided
        if ($request->has('status')) {
            if ($request->status === 'shipping') {
                $query->whereIn('status', ['shipping', 'menunggu_diambil', 'menunggu_diambil_kurir', 'dikirim', 'diterima']);
            } else {
                $query->where('status', $request->status);
            }
        }

        $orders = $query->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString(); // Preserve query parameters in pagination links

        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $order = Order::with(['customer', 'items.product', 'paymentProof'])->findOrFail($id);
        
        $orderStatuses = [
            Order::STATUS_PENDING => 'Menunggu',
            Order::STATUS_PROCESSING => 'Diproses',
            Order::STATUS_SHIPPING => 'Dikirim',
            Order::STATUS_COMPLETED => 'Selesai',
            Order::STATUS_CANCELLED => 'Dibatalkan',
            Order::STATUS_RETURN_REQUESTED => 'Permintaan Pengembalian',
            Order::STATUS_RETURN_APPROVED => 'Pengembalian Disetujui',
            Order::STATUS_RETURN_SHIPPING => 'Dalam Proses Pengembalian',
            Order::STATUS_RETURN_REJECTED => 'Pengembalian Ditolak',
            Order::STATUS_REFUNDED => 'Dana Dikembalikan'
        ];

        $paymentStatuses = [
            Order::PAYMENT_PENDING => 'Menunggu',
            Order::PAYMENT_PAID => 'Dibayar',
            Order::PAYMENT_FAILED => 'Gagal',
            Order::PAYMENT_REFUNDED => 'Dikembalikan'
        ];

        return view('admin.orders.show', compact('order', 'orderStatuses', 'paymentStatuses'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:' . implode(',', array_keys(Order::STATUSES)),
            'payment_status' => 'required|in:' . implode(',', array_keys(Order::PAYMENT_STATUSES)),
            'confirmation_status' => 'nullable|in:pending,accepted,rejected',
            'confirmation_notes' => 'nullable|string|max:500',
        ]);

        $data = [
            'status' => $request->status,
            'payment_status' => $request->payment_status,
        ];

        // Jika ada status konfirmasi, update juga
        if ($request->has('confirmation_status')) {
            $data['confirmation_status'] = $request->confirmation_status;
            $data['confirmation_notes'] = $request->confirmation_notes;
        }

        // Only allow completing order if customer has verified receipt
        if ($request->status === Order::STATUS_COMPLETED && !$order->customer_verified_at) {
            return back()->with('error', 'Tidak dapat menyelesaikan pesanan sebelum customer mengkonfirmasi penerimaan.');
        }

        $newStatus = $request->input('status');
        $newPaymentStatus = $request->input('payment_status');
        
        // Only validate status transitions if status is actually changing
        if ($newStatus !== $order->status) {
            // Allow more flexible transitions for admin
            $validTransitions = [
                Order::STATUS_PENDING => [Order::STATUS_PROCESSING, Order::STATUS_SHIPPING, Order::STATUS_CANCELLED],
                Order::STATUS_PROCESSING => [Order::STATUS_SHIPPING, Order::STATUS_CANCELLED],
                Order::STATUS_SHIPPING => [Order::STATUS_COMPLETED, Order::STATUS_CANCELLED],
                Order::STATUS_COMPLETED => [Order::STATUS_RETURN_REQUESTED],
                Order::STATUS_CANCELLED => [],
                Order::STATUS_RETURN_REQUESTED => [Order::STATUS_RETURN_APPROVED, Order::STATUS_RETURN_REJECTED],
                Order::STATUS_RETURN_APPROVED => [],
                Order::STATUS_RETURN_REJECTED => []
            ];

            if (!in_array($newStatus, $validTransitions[$order->status] ?? [])) {
                return back()->with('error', 'Invalid status transition.');
            }
        }

        try {
            $order->update($data);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Order berhasil diperbarui'
                ]);
            }

            return redirect()->route('admin.orders.index', ['status' => 'processing'])->with('success', 'Order berhasil diperbarui');
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function updateConfirmation(Request $request, Order $order)
    {
        DB::beginTransaction();
        
        try {
            // Validate request
            $request->validate([
                'confirmation_status' => 'required|in:pending,accepted,rejected,refund_accepted,refund_rejected',
                'confirmation_notes' => 'nullable|string|max:500',
            ]);

            // Update konfirmasi
            $order->confirmation_status = $request->confirmation_status;
            $order->confirmation_notes = $request->confirmation_notes;

            // Jika refund diterima, update status order dan payment
            if ($request->confirmation_status === 'refund_accepted') {
                $order->status = Order::STATUS_RETURN_APPROVED;
                $order->payment_status = Order::PAYMENT_REFUNDED;
            }
            // Jika refund ditolak
            else if ($request->confirmation_status === 'refund_rejected') {
                $order->status = Order::STATUS_RETURN_REJECTED;
            }

            // Save changes
            $order->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Status konfirmasi berhasil diperbarui',
                'order' => [
                    'status' => $order->status,
                    'payment_status' => $order->payment_status,
                    'confirmation_status' => $order->confirmation_status
                ]
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            DB::rollBack();
            
            // Log error untuk debugging
            \Log::error('Error in updateConfirmation:', [
                'order_id' => $order->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memperbarui status konfirmasi. Silakan coba lagi.'
            ], 500);
        }
    }

    public function updatePaymentStatus(Request $request, Order $order)
    {
        DB::beginTransaction();
        
        try {
            $request->validate([
                'payment_status' => 'required|in:' . implode(',', array_keys(Order::PAYMENT_STATUSES))
            ]);

            $order->payment_status = $request->payment_status;
            
            // Update status order berdasarkan status pembayaran
            if ($request->payment_status === Order::PAYMENT_PAID) {
                // Jika pembayaran dibayar, ubah status jadi diproses
                $order->status = Order::STATUS_PROCESSING;
            } else if ($request->payment_status === Order::PAYMENT_FAILED) {
                // Jika pembayaran gagal, ubah status jadi dibatalkan
                $order->status = Order::STATUS_CANCELLED;
            }
            
            $order->save();
            
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Status pembayaran berhasil diperbarui',
                'order' => [
                    'status' => $order->status,
                    'payment_status' => $order->payment_status
                ]
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error in updatePaymentStatus:', [
                'order_id' => $order->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memperbarui status pembayaran. Silakan coba lagi.'
            ], 500);
        }
    }

    public function updateStatus(Request $request, Order $order)
    {
        try {
            $request->validate([
                'status' => 'required|in:' . implode(',', array_keys(Order::STATUSES))
            ]);

            $order->status = $request->status;
            $order->save();

            return response()->json([
                'success' => true,
                'message' => 'Status pesanan berhasil diperbarui',
                'order' => [
                    'status' => $order->status
                ]
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            \Log::error('Error in updateStatus:', [
                'order_id' => $order->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memperbarui status pesanan. Silakan coba lagi.'
            ], 500);
        }
    }

    public function destroy(string $id)
    {
        try {
            DB::beginTransaction();

            $order = Order::findOrFail($id);
            
            // Delete order items
            $order->items()->delete();
            
            // Delete order
            $order->delete();

            DB::commit();

            if (request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Order deleted successfully.'
                ]);
            }

            return redirect()->route('admin.orders.index')
                ->with('success', 'Order deleted successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error deleting order: ' . $e->getMessage()
                ], 500);
            }

            return back()->with('error', 'Error deleting order: ' . $e->getMessage());
        }
    }
}
