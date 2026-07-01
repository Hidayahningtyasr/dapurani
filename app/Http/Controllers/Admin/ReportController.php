<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        Carbon::setLocale('id');
        
        // Set default dates
        $startDate = Carbon::now()->startOfMonth();
        $endDate = Carbon::now();
        
        // Parse dates if provided in the request
        if ($request->has('start_date')) {
            $startDate = parseIndonesianDate($request->input('start_date')) ?: $startDate;
        }
        
        if ($request->has('end_date')) {
            $endDate = parseIndonesianDate($request->input('end_date')) ?: $endDate;
        }
        
        // Ensure start date is before or equal to end date
        if ($startDate->gt($endDate)) {
            return back()->with('error', 'Tanggal mulai tidak boleh lebih besar dari tanggal akhir.');
        }
        
        $reportType = $request->input('report_type', 'sales');
        
        // Format dates for the view
        $formattedStartDate = $startDate->format('Y-m-d');
        $formattedEndDate = $endDate->format('Y-m-d');

        switch ($reportType) {
            case 'financial':
                $data = Order::with(['customer', 'items'])
                    ->where('payment_status', 'paid')
                    ->whereBetween('created_at', [$startDate->startOfDay(), $endDate->endOfDay()])
                    ->select([
                        'id',
                        'order_number',
                        'customer_id',
                        'created_at',
                        'total',
                        'status',
                        'payment_status'
                    ])
                    ->orderBy('created_at', 'desc')
                    ->get()
                    ->map(function($order) {
                        return [
                            'order_number' => $order->order_number,
                            'date' => $order->created_at,
                            'customer_name' => $order->customer ? $order->customer->name : 'Tidak ada data pelanggan',
                            'items_count' => $order->items->sum('quantity'),
                            'total' => $order->total,
                            'status' => $order->status,
                            'payment_status' => $order->payment_status
                        ];
                    });
                break;

            case 'sales':
                $data = Order::with(['customer', 'items'])
                    ->whereBetween('created_at', [$startDate->startOfDay(), $endDate->endOfDay()])
                    ->select([
                        'id',
                        'order_number',
                        'customer_id',
                        'created_at',
                        'total',
                        'status',
                        'payment_status'
                    ])
                    ->orderBy('created_at', 'desc')
                    ->get()
                    ->map(function($order) {
                        return [
                            'order_number' => $order->order_number,
                            'date' => $order->created_at,
                            'customer_name' => $order->customer ? $order->customer->name : 'Tidak ada data pelanggan',
                            'items_count' => $order->items->sum('quantity'),
                            'total' => $order->total,
                            'status' => $order->status,
                            'payment_status' => $order->payment_status
                        ];
                    });
                break;

            case 'shipping':
                $data = \App\Models\Order::with(['shipping'])
                    ->whereBetween('created_at', [$startDate->startOfDay(), $endDate->endOfDay()])
                    ->where('shipping_method', '!=', 'pickup')
                    ->whereIn('status', ['shipped', 'completed', 'processing']) // Include relevant statuses
                    ->select([
                        'id',
                        'order_number',
                        'created_at',
                        'updated_at',
                        'shipping_method',
                        'shipping_cost',
                        'status',
                        'shipping_address'
                    ])
                    ->orderBy('created_at', 'desc')
                    ->get()
                    ->map(function($order) {
                        // Parse the shipping address from the JSON string
                        $shippingAddress = json_decode($order->shipping_address, true);
                        $destination = 'Tidak ada alamat pengiriman';
                        
                        if ($shippingAddress) {
                            $parts = [];
                            if (!empty($shippingAddress['city'])) $parts[] = $shippingAddress['city'];
                            if (!empty($shippingAddress['province'])) $parts[] = $shippingAddress['province'];
                            $destination = implode(', ', $parts) ?: 'Alamat tidak lengkap';
                        }
                        
                        return [
                            'date' => $order->created_at,
                            'order_number' => $order->order_number,
                            'courier' => $order->shipping ? $order->shipping->courier : 'Tidak ada data kurir',
                            'service' => $order->shipping ? $order->shipping->service : 'Tidak ada data layanan',
                            'shipping_cost' => $order->shipping_cost,
                            'status' => $order->status,
                            'destination' => $destination,
                            'tracking_number' => $order->shipping ? $order->shipping->tracking_number : 'Tidak ada nomor resi'
                        ];
                    });
                break;

            case 'products':
                $data = \DB::table('products')
                    ->leftJoin('order_items', 'products.id', '=', 'order_items.product_id')
                    ->leftJoin('orders', function($join) use ($startDate, $endDate) {
                        $join->on('order_items.order_id', '=', 'orders.id')
                            ->whereBetween('orders.created_at', [$startDate->startOfDay(), $endDate->endOfDay()])
                            ->where('orders.status', 'completed')
                            ->where('orders.payment_status', 'paid')
                            ->whereNull('orders.deleted_at');
                    })
                    ->select(
                        'products.id',
                        'products.name as product_name',
                        'products.stock as current_stock',
                        DB::raw('COALESCE(SUM(order_items.quantity), 0) as total_quantity_sold'),
                        DB::raw('COALESCE(SUM(order_items.quantity * order_items.price), 0) as total_sales')
                    )
                    ->groupBy('products.id', 'products.name', 'products.stock')
                    ->orderBy('total_quantity_sold', 'desc')
                    ->get()
                    ->map(function ($item) {
                        return (object)[
                            'id' => $item->id,
                            'name' => $item->product_name,
                            'current_stock' => $item->current_stock,
                            'total_quantity_sold' => $item->total_quantity_sold,
                            'total_sales' => $item->total_sales
                        ];
                    });
                break;

            case 'customers':
                // First get all customers with their order counts and totals
                $customersWithOrders = Order::join('customers', 'orders.customer_id', '=', 'customers.id')
                    ->whereBetween('orders.created_at', [$startDate->startOfDay(), $endDate->endOfDay()])
                    ->where('orders.status', 'completed')
                    ->where('orders.payment_status', 'paid')
                    ->select(
                        'customers.id',
                        'customers.name',
                        DB::raw('COUNT(orders.id) as total_orders'),
                        DB::raw('SUM(orders.total) as total_spent')
                    )
                    ->groupBy('customers.id', 'customers.name')
                    ->get()
                    ->keyBy('id');
                
                // Get all customers
                $allCustomers = \App\Models\Customer::select('id', 'name')->get();
                
                // Merge the results to include all customers
                $data = $allCustomers->map(function($customer) use ($customersWithOrders) {
                    if (isset($customersWithOrders[$customer->id])) {
                        return (object)[
                            'id' => $customer->id,
                            'name' => $customer->name,
                            'total_orders' => (int)$customersWithOrders[$customer->id]->total_orders,
                            'total_spent' => (float)$customersWithOrders[$customer->id]->total_spent
                        ];
                    } else {
                        return (object)[
                            'id' => $customer->id,
                            'name' => $customer->name,
                            'total_orders' => 0,
                            'total_spent' => 0
                        ];
                    }
                })->sortByDesc('total_spent')->values();
                break;

            case 'purchases':
                $data = \App\Models\Purchase::with('supplier')
                    ->whereBetween('date', [$startDate->startOfDay(), $endDate->endOfDay()])
                    ->select(
                        'date',
                        'purchase_number as invoice_number',
                        'supplier_id',
                        'total_amount',
                        'status'
                    )
                    ->orderBy('date', 'desc')
                    ->get()
                    ->map(function($purchase) {
                        return [
                            'date' => $purchase->date,
                            'invoice' => $purchase->invoice_number,
                            'supplier' => $purchase->supplier->name,
                            'total' => $purchase->total_amount,
                            'status' => $purchase->status
                        ];
                    });
                break;

            default:
                $data = collect();
        }

        return view('admin.reports.index', [
            'data' => $data,
            'startDate' => $formattedStartDate,
            'endDate' => $formattedEndDate,
            'reportType' => $reportType,
            'carbonStartDate' => $startDate,
            'carbonEndDate' => $endDate
        ]);
    }

    public function export(Request $request)
    {
        Carbon::setLocale('id');
        
        // Set default dates
        $startDate = Carbon::now()->startOfMonth();
        $endDate = Carbon::now();
        
        // Parse dates if provided in the request
        if ($request->has('start_date')) {
            $startDate = parseIndonesianDate($request->input('start_date')) ?: $startDate;
        }
        
        if ($request->has('end_date')) {
            $endDate = parseIndonesianDate($request->input('end_date')) ?: $endDate;
        }
        
        // Ensure start date is before or equal to end date
        if ($startDate->gt($endDate)) {
            return back()->with('error', 'Tanggal mulai tidak boleh lebih besar dari tanggal akhir.');
        }
        
        $reportType = $request->input('report_type', 'sales');

        $filename = 'laporan_';
        $exportClass = null;

        switch ($reportType) {
            case 'financial':
                $filename .= 'keuangan';
                $exportClass = new \App\Exports\FinancialReport($startDate, $endDate);
                break;
            case 'sales':
                $filename .= 'penjualan';
                $exportClass = new \App\Exports\SalesReport($startDate, $endDate);
                break;
            case 'products':
                $filename .= 'produk';
                $exportClass = new \App\Exports\ProductsReport($startDate, $endDate);
                break;
            case 'customers':
                $filename .= 'pelanggan';
                $exportClass = new \App\Exports\CustomersReport($startDate, $endDate);
                break;
                
            case 'purchases':
                $filename .= 'pembelian';
                $exportClass = new \App\Exports\PurchasesReport($startDate, $endDate);
                break;
                
            case 'shipping':
                $filename .= 'pengiriman';
                $exportClass = new \App\Exports\ShippingReport($startDate, $endDate);
                break;
            default:
                return back()->with('error', 'Tipe laporan tidak valid');
        }

        Carbon::setLocale('id');
        $filename .= '_' . $startDate->locale('id')->isoFormat('DD_MMMM_YYYY') . '_' . $endDate->locale('id')->isoFormat('DD_MMMM_YYYY') . '.xlsx';

        return \Maatwebsite\Excel\Facades\Excel::download($exportClass, $filename);
    }
}
