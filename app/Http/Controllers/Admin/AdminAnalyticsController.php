<?php
// ====================================
// app/Http/Controllers/Admin/AdminAnalyticsController.php
// ====================================

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminAnalyticsController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    /**
     * Display analytics dashboard
     */
    public function index()
    {
        // Get seller's products
        $sellerProducts = Product::where('created_by', Auth::id())->pluck('id');

        // Revenue Analytics
        $revenueData = $this->getRevenueAnalytics($sellerProducts);
        $salesData = $this->getSalesAnalytics($sellerProducts);
        $productPerformance = $this->getProductPerformance($sellerProducts);
        $customerInsights = $this->getCustomerInsights($sellerProducts);

        return view('admin.analytics.index', compact(
            'revenueData',
            'salesData',
            'productPerformance',
            'customerInsights'
        ));
    }

    /**
     * Get revenue analytics data
     */
    private function getRevenueAnalytics($sellerProducts)
    {
        // Monthly revenue for the last 12 months
        $monthlyRevenue = Order::whereHas('items', function($query) use ($sellerProducts) {
                $query->whereIn('product_id', $sellerProducts);
            })
            ->whereIn('status', ['paid', 'completed'])
            ->select(
                DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
                DB::raw('SUM(total_amount) as revenue'),
                DB::raw('COUNT(*) as orders_count')
            )
            ->where('created_at', '>=', now()->subMonths(11)->startOfMonth())
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->get();

        // Revenue by payment method
        $revenueByPayment = Order::whereHas('items', function($query) use ($sellerProducts) {
                $query->whereIn('product_id', $sellerProducts);
            })
            ->whereIn('status', ['paid', 'completed'])
            ->select('payment_method', DB::raw('SUM(total_amount) as revenue'), DB::raw('COUNT(*) as count'))
            ->whereNotNull('payment_method')
            ->groupBy('payment_method')
            ->get();

        // Daily revenue for current month
        $dailyRevenue = Order::whereHas('items', function($query) use ($sellerProducts) {
                $query->whereIn('product_id', $sellerProducts);
            })
            ->whereIn('status', ['paid', 'completed'])
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total_amount) as revenue')
            )
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        return [
            'monthly' => $monthlyRevenue,
            'by_payment_method' => $revenueByPayment,
            'daily_current_month' => $dailyRevenue,
            'total_this_month' => $monthlyRevenue->where('month', now()->format('Y-m'))->first()->revenue ?? 0,
            'total_last_month' => $monthlyRevenue->where('month', now()->subMonth()->format('Y-m'))->first()->revenue ?? 0,
        ];
    }

    /**
     * Get sales analytics data
     */
    private function getSalesAnalytics($sellerProducts)
    {
        // Orders by status
        $ordersByStatus = Order::whereHas('items', function($query) use ($sellerProducts) {
                $query->whereIn('product_id', $sellerProducts);
            })
            ->select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->get();

        // Conversion rate (simulated)
        $totalVisitors = 10000; // This would come from analytics service
        $totalOrders = Order::whereHas('items', function($query) use ($sellerProducts) {
            $query->whereIn('product_id', $sellerProducts);
        })->count();

        $conversionRate = $totalVisitors > 0 ? ($totalOrders / $totalVisitors) * 100 : 0;

        // Average order value
        $avgOrderValue = Order::whereHas('items', function($query) use ($sellerProducts) {
                $query->whereIn('product_id', $sellerProducts);
            })
            ->whereIn('status', ['paid', 'completed'])
            ->avg('total_amount') ?? 0;

        // Sales by category
        $salesByCategory = Product::where('created_by', Auth::id())
            ->join('order_items', 'products.id', '=', 'order_items.product_id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->whereIn('orders.status', ['paid', 'completed'])
            ->select('products.category', DB::raw('SUM(order_items.subtotal) as revenue'), DB::raw('COUNT(order_items.id) as sales'))
            ->groupBy('products.category')
            ->get();

        return [
            'orders_by_status' => $ordersByStatus,
            'conversion_rate' => round($conversionRate, 2),
            'average_order_value' => $avgOrderValue,
            'sales_by_category' => $salesByCategory,
            'total_orders' => $totalOrders,
            'completed_orders' => $ordersByStatus->where('status', 'completed')->first()->count ?? 0,
        ];
    }

    /**
     * Get product performance data
     */
    private function getProductPerformance($sellerProducts)
    {
        // Top performing products
        $topProducts = Product::where('created_by', Auth::id())
            ->withCount(['orderItems as sales_count' => function($query) {
                $query->join('orders', 'order_items.order_id', '=', 'orders.id')
                      ->whereIn('orders.status', ['paid', 'completed']);
            }])
            ->with(['orderItems' => function($query) {
                $query->join('orders', 'order_items.order_id', '=', 'orders.id')
                      ->whereIn('orders.status', ['paid', 'completed'])
                      ->select('order_items.*', DB::raw('SUM(order_items.subtotal) as total_revenue'));
            }])
            ->select('products.id', 'products.name', 'products.price', 'products.category', 'products.created_at', DB::raw('COALESCE(SUM(order_items.subtotal), 0) as total_revenue'))
            ->leftJoin('order_items', 'products.id', '=', 'order_items.product_id')
            ->leftJoin('orders', 'order_items.order_id', '=', 'orders.id')
            ->where(function($query) {
                $query->whereNull('orders.id')
                      ->orWhereIn('orders.status', ['paid', 'completed']);
            })
            ->groupBy('products.id', 'products.name', 'products.price', 'products.category', 'products.created_at')
            ->orderBy('total_revenue', 'desc')
            ->take(10)
            ->get();

        // Product performance over time (last 30 days)
        $productTrends = Product::where('created_by', Auth::id())
            ->join('order_items', 'products.id', '=', 'order_items.product_id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->whereIn('orders.status', ['paid', 'completed'])
            ->where('orders.created_at', '>=', now()->subDays(30))
            ->select(
                'products.name',
                DB::raw('DATE(orders.created_at) as date'),
                DB::raw('SUM(order_items.quantity) as daily_sales')
            )
            ->groupBy('products.id', 'products.name', 'date')
            ->orderBy('date', 'asc')
            ->get()
            ->groupBy('name');

        return [
            'top_products' => $topProducts,
            'product_trends' => $productTrends,
        ];
    }

    /**
     * Get customer insights data
     */
    private function getCustomerInsights($sellerProducts)
    {
        // Customer acquisition over time
        $customerAcquisition = Order::whereHas('items', function($query) use ($sellerProducts) {
                $query->whereIn('product_id', $sellerProducts);
            })
            ->whereIn('status', ['paid', 'completed'])
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(DISTINCT(user_id)) as new_customers')
            )
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        // Customer lifetime value (simplified)
        $customerLifetimeValue = Order::whereHas('items', function($query) use ($sellerProducts) {
                $query->whereIn('product_id', $sellerProducts);
            })
            ->whereIn('status', ['paid', 'completed'])
            ->select('user_id', DB::raw('SUM(total_amount) as total_spent'), DB::raw('COUNT(*) as order_count'))
            ->groupBy('user_id')
            ->orderBy('total_spent', 'desc')
            ->take(10)
            ->get();

        // Repeat customers
        $totalCustomers = Order::whereHas('items', function($query) use ($sellerProducts) {
            $query->whereIn('product_id', $sellerProducts);
        })->distinct('user_id')->count('user_id');

        $repeatCustomers = Order::whereHas('items', function($query) use ($sellerProducts) {
            $query->whereIn('product_id', $sellerProducts);
        })->select('user_id')
        ->groupBy('user_id')
        ->havingRaw('COUNT(*) > 1')
        ->count();

        $repeatCustomerRate = $totalCustomers > 0 ? ($repeatCustomers / $totalCustomers) * 100 : 0;

        return [
            'customer_acquisition' => $customerAcquisition,
            'customer_lifetime_value' => $customerLifetimeValue,
            'repeat_customer_rate' => round($repeatCustomerRate, 2),
            'total_customers' => $totalCustomers,
            'repeat_customers' => $repeatCustomers,
        ];
    }
}