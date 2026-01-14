<?php
// ====================================
// app/Http/Controllers/Admin/AdminSalesController.php
// ====================================

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminSalesController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    /**
     * Display sales/orders list
     */
    public function index(Request $request)
    {
        $query = Order::with(['user', 'items.product'])
            ->whereHas('items', function($query) {
                $query->whereIn('product_id',
                    \App\Models\Product::where('created_by', Auth::id())->pluck('id')
                );
            });

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('order_number', 'LIKE', "%{$search}%")
                  ->orWhere('customer_name', 'LIKE', "%{$search}%")
                  ->orWhere('customer_email', 'LIKE', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Sort
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $orders = $query->paginate(15)->withQueryString();

        // Statistics
        $sellerProducts = \App\Models\Product::where('created_by', Auth::id())->pluck('id');
        $stats = [
            'total_orders' => Order::whereHas('items', function($query) use ($sellerProducts) {
                $query->whereIn('product_id', $sellerProducts);
            })->count(),
            'pending_orders' => Order::whereHas('items', function($query) use ($sellerProducts) {
                $query->whereIn('product_id', $sellerProducts);
            })->where('status', 'pending')->count(),
            'completed_orders' => Order::whereHas('items', function($query) use ($sellerProducts) {
                $query->whereIn('product_id', $sellerProducts);
            })->where('status', 'completed')->count(),
            'total_revenue' => Order::whereHas('items', function($query) use ($sellerProducts) {
                $query->whereIn('product_id', $sellerProducts);
            })->whereIn('status', ['paid', 'completed'])->sum('total_amount'),
        ];

        return view('admin.sales.index', compact('orders', 'stats'));
    }

    /**
     * Show order details
     */
    public function show(Order $order)
    {
        // Ensure the order belongs to seller's products
        $sellerProducts = \App\Models\Product::where('created_by', Auth::id())->pluck('id');
        $hasSellerProducts = $order->items()->whereIn('product_id', $sellerProducts)->exists();

        if (!$hasSellerProducts) {
            abort(403, 'Unauthorized access to this order');
        }

        $order->load(['user', 'items.product']);

        return view('admin.sales.show', compact('order'));
    }

    /**
     * Update order status
     */
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,paid,processing,completed,cancelled,refunded'
        ]);

        // Ensure the order belongs to seller's products
        $sellerProducts = \App\Models\Product::where('created_by', Auth::id())->pluck('id');
        $hasSellerProducts = $order->items()->whereIn('product_id', $sellerProducts)->exists();

        if (!$hasSellerProducts) {
            abort(403, 'Unauthorized access to this order');
        }

        $oldStatus = $order->status;
        $order->update(['status' => $request->status]);

        // Handle stock restoration if cancelled
        if ($request->status === 'cancelled' && $oldStatus !== 'cancelled') {
            foreach ($order->items as $item) {
                if (in_array($item->product_id, $sellerProducts->toArray())) {
                    $item->product->incrementStock($item->quantity);
                }
            }
        }

        return back()->with('success', 'Status pesanan berhasil diupdate');
    }

    /**
     * Export orders to CSV
     */
    public function export(Request $request)
    {
        $sellerProducts = \App\Models\Product::where('created_by', Auth::id())->pluck('id');

        $query = Order::with(['user', 'items.product'])
            ->whereHas('items', function($query) use ($sellerProducts) {
                $query->whereIn('product_id', $sellerProducts);
            });

        // Apply same filters as index
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $orders = $query->get();

        $filename = 'sales_' . date('Y-m-d_H-i-s') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($orders) {
            $file = fopen('php://output', 'w');

            // CSV headers
            fputcsv($file, [
                'Order Number',
                'Customer Name',
                'Customer Email',
                'Status',
                'Total Amount',
                'Payment Method',
                'Created At'
            ]);

            // CSV data
            foreach ($orders as $order) {
                fputcsv($file, [
                    $order->order_number,
                    $order->customer_name,
                    $order->customer_email,
                    ucfirst($order->status),
                    $order->total_amount,
                    ucfirst(str_replace('_', ' ', $order->payment_method ?? 'N/A')),
                    $order->created_at->format('Y-m-d H:i:s')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}