<?php
// ====================================
// app/Http/Controllers/Admin/AdminDashboardController.php
// ====================================

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AdminDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    /**
     * Display admin dashboard
     */
    public function index()
    {
        // Get seller's products only
        $sellerProducts = Product::where('created_by', Auth::id())->pluck('id');
        
        // Statistics
        $stats = [
            'total_products' => Product::where('created_by', Auth::id())->count(),
            'active_products' => Product::where('created_by', Auth::id())->where('is_active', true)->count(),
            'total_orders' => Order::whereHas('items', function($query) use ($sellerProducts) {
                $query->whereIn('product_id', $sellerProducts);
            })->count(),
            'pending_orders' => Order::whereHas('items', function($query) use ($sellerProducts) {
                $query->whereIn('product_id', $sellerProducts);
            })->where('status', 'pending')->count(),
            'completed_orders' => Order::whereHas('items', function($query) use ($sellerProducts) {
                $query->whereIn('product_id', $sellerProducts);
            })->where('status', 'completed')->count(),
            'total_customers' => User::where('role', 'pembeli')->count(),
            'total_revenue' => Order::whereHas('items', function($query) use ($sellerProducts) {
                $query->whereIn('product_id', $sellerProducts);
            })->whereIn('status', ['paid', 'completed'])->sum('total_amount'),
            'today_revenue' => Order::whereHas('items', function($query) use ($sellerProducts) {
                $query->whereIn('product_id', $sellerProducts);
            })->whereIn('status', ['paid', 'completed'])
                ->whereDate('created_at', today())
                ->sum('total_amount'),
        ];

        // Recent orders
        $recentOrders = Order::with(['user', 'items.product'])
            ->whereHas('items', function($query) use ($sellerProducts) {
                $query->whereIn('product_id', $sellerProducts);
            })
            ->latest()
            ->take(10)
            ->get();

        // Top selling products
        $topProducts = Product::where('created_by', Auth::id())
            ->withCount('orderItems')
            ->orderBy('order_items_count', 'desc')
            ->take(5)
            ->get();

        // Monthly revenue chart data (last 12 months)
        $monthlyRevenue = Order::whereHas('items', function($query) use ($sellerProducts) {
                $query->whereIn('product_id', $sellerProducts);
            })
            ->whereIn('status', ['paid', 'completed'])
            ->select(
                DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
                DB::raw('SUM(total_amount) as revenue')
            )
            ->where('created_at', '>=', now()->subMonths(11)->startOfMonth())
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->get();

        // Order status distribution
        $ordersByStatus = Order::whereHas('items', function($query) use ($sellerProducts) {
                $query->whereIn('product_id', $sellerProducts);
            })
            ->select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'recentOrders',
            'topProducts',
            'monthlyRevenue',
            'ordersByStatus'
        ));
    }
}

// ====================================
// app/Http/Controllers/Admin/AdminProductController.php
// ====================================

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminProductController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    /**
     * Display products list
     */
    public function index(Request $request)
    {
        $query = Product::where('created_by', Auth::id());

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->search($search);
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->category($request->category);
        }

        // Filter by status
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->active();
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        // Sort
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $products = $query->paginate(15)->withQueryString();

        // Get categories for filter
        $categories = Product::where('created_by', Auth::id())
            ->select('category')
            ->distinct()
            ->pluck('category');

        return view('admin.products.index', compact('products', 'categories'));
    }

    /**
     * Show create product form
     */
    public function create()
    {
        $categories = Product::select('category')
            ->distinct()
            ->pluck('category');

        return view('admin.products.create', compact('categories'));
    }

    /**
     * Store new product
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lt:price',
            'category' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'features' => 'nullable|array',
            'features.*' => 'string',
            'tags' => 'nullable|array',
            'tags.*' => 'string',
            'demo_url' => 'nullable|url',
            'file_path' => 'nullable|file|mimes:zip|max:51200', // 50MB max
            'stock' => 'required|integer|min:0',
            'is_popular' => 'boolean',
            'is_new' => 'boolean',
            'is_active' => 'boolean',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = Str::slug($validated['name']) . '_' . time() . '.' . $image->getClientOriginalExtension();
            $imagePath = $image->storeAs('products', $imageName, 'public');
            $validated['image'] = $imagePath;
        }

        // Handle file upload
        if ($request->hasFile('file_path')) {
            $file = $request->file('file_path');
            $fileName = Str::slug($validated['name']) . '_' . time() . '.zip';
            $filePath = $file->storeAs('product_files', $fileName, 'private');
            $validated['file_path'] = $filePath;
        }

        // Generate slug
        $validated['slug'] = Str::slug($validated['name']);

        // Convert features and tags to JSON
        if (isset($validated['features'])) {
            $validated['features'] = array_filter($validated['features']);
        }
        if (isset($validated['tags'])) {
            $validated['tags'] = array_filter($validated['tags']);
        }

        Product::create($validated);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan');
    }

    /**
     * Show product details
     */
    public function show(Product $product)
    {
        $product->load(['orderItems.order']);
        
        return view('admin.products.show', compact('product'));
    }

    /**
     * Show edit product form
     */
    public function edit(Product $product)
    {
        $categories = Product::select('category')
            ->distinct()
            ->pluck('category');

        return view('admin.products.edit', compact('product', 'categories'));
    }

    /**
     * Update product
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lt:price',
            'category' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'features' => 'nullable|array',
            'features.*' => 'string',
            'tags' => 'nullable|array',
            'tags.*' => 'string',
            'demo_url' => 'nullable|url',
            'file_path' => 'nullable|file|mimes:zip|max:51200',
            'stock' => 'required|integer|min:0',
            'is_popular' => 'boolean',
            'is_new' => 'boolean',
            'is_active' => 'boolean',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            $image = $request->file('image');
            $imageName = Str::slug($validated['name']) . '_' . time() . '.' . $image->getClientOriginalExtension();
            $imagePath = $image->storeAs('products', $imageName, 'public');
            $validated['image'] = $imagePath;
        }

        // Handle file upload
        if ($request->hasFile('file_path')) {
            // Delete old file
            if ($product->file_path) {
                Storage::disk('private')->delete($product->file_path);
            }

            $file = $request->file('file_path');
            $fileName = Str::slug($validated['name']) . '_' . time() . '.zip';
            $filePath = $file->storeAs('product_files', $fileName, 'private');
            $validated['file_path'] = $filePath;
        }

        // Update slug if name changed
        if ($validated['name'] !== $product->name) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        // Convert features and tags to JSON
        if (isset($validated['features'])) {
            $validated['features'] = array_filter($validated['features']);
        }
        if (isset($validated['tags'])) {
            $validated['tags'] = array_filter($validated['tags']);
        }

        $product->update($validated);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil diupdate');
    }

    /**
     * Delete product
     */
    public function destroy(Product $product)
    {
        // Check if product has orders
        if ($product->orderItems()->exists()) {
            return back()->with('error', 'Produk tidak dapat dihapus karena sudah ada transaksi');
        }

        // Delete images and files
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        if ($product->file_path) {
            Storage::disk('private')->delete($product->file_path);
        }

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus');
    }

    /**
     * Toggle product status
     */
    public function toggleStatus(Product $product)
    {
        $product->update([
            'is_active' => !$product->is_active
        ]);

        $status = $product->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Produk berhasil {$status}");
    }

    /**
     * Bulk delete products
     */
    public function bulkDelete(Request $request)
    {
        $request->validate([
            'product_ids' => 'required|array',
            'product_ids.*' => 'exists:products,id',
        ]);

        $products = Product::whereIn('id', $request->product_ids)->get();

        foreach ($products as $product) {
            // Check if product has orders
            if (!$product->orderItems()->exists()) {
                // Delete images and files
                if ($product->image) {
                    Storage::disk('public')->delete($product->image);
                }
                if ($product->file_path) {
                    Storage::disk('private')->delete($product->file_path);
                }
                
                $product->delete();
            }
        }

        return back()->with('success', 'Produk yang dipilih berhasil dihapus');
    }
}