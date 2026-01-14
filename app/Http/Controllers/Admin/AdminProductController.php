<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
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
        $query = Product::query();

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
        $categories = Product::select('category')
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
        Log::info('Product upload started', ['user_id' => auth()->id()]);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|min:200',
            'price' => 'nullable|numeric|min:0',
            'price_type' => 'required|in:free,premium',
            'category' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
            'tags' => 'nullable|string',
            'demo_url' => 'required|url',
            'video_url' => 'nullable|url',
            'screenshots' => 'required|array|min:3',
            'screenshots.*' => 'image|mimes:jpeg,png,jpg,webp|max:5120',
            'features' => 'nullable|array',
            'features.*' => 'string',
            'file_path' => 'required|file|mimes:zip,x-zip-compressed,application/x-zip-compressed,x-rar-compressed,application/x-rar-compressed|max:102400',
            'browser_support' => 'nullable|string',
            'framework' => 'nullable|string',
            'documentation' => 'required|string',
            'license_type' => 'required|in:single,multiple,extended',
            'agree_terms' => 'required|accepted',
        ]);

        // Handle price logic
        if ($validated['price_type'] === 'free') {
            $validated['price'] = 0;
        } elseif (!isset($validated['price']) || $validated['price'] < 0) {
            $validated['price'] = 0;
        }

        // Handle product image upload
        $imagePath = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = Str::slug($validated['name']) . '_' . time() . '.' . $image->getClientOriginalExtension();
            $imagePath = $image->storeAs('products/screenshots', $imageName, 'public');
            
            Log::info('Product image uploaded', [
                'image_path' => $imagePath,
                'size' => $image->getSize()
            ]);
        }

        // Handle screenshots upload
        $screenshotsPaths = [];
        if ($request->hasFile('screenshots')) {
            foreach ($request->file('screenshots') as $index => $screenshot) {
                $screenshotName = Str::slug($validated['name']) . '_screenshot_' . ($index + 1) . '_' . time() . '.' . $screenshot->getClientOriginalExtension();
                $screenshotPath = $screenshot->storeAs('products/screenshots', $screenshotName, 'public');
                $screenshotsPaths[] = $screenshotPath;
            }
        }

        // Handle file upload
        $filePath = null;
        if ($request->hasFile('file_path')) {
            $file = $request->file('file_path');
            $fileName = Str::slug($validated['name']) . '_' . time() . '.' . $file->getClientOriginalExtension();
            Log::info('File upload attempt', [
                'original_name' => $file->getClientOriginalName(),
                'size' => $file->getSize(),
                'mime' => $file->getMimeType(),
                'extension' => $file->getClientOriginalExtension()
            ]);
            try {
                $filePath = $file->storeAs('product_files', $fileName, 'private');
                Log::info('File uploaded successfully', ['path' => $filePath, 'size' => $file->getSize()]);
            } catch (\Exception $e) {
                Log::error('File upload failed', ['error' => $e->getMessage()]);
                throw $e;
            }
        }

        // Generate slug
        $validated['slug'] = Str::slug($validated['name']);

        // Process tags (convert from JSON string to array)
        $tags = [];
        if (!empty($validated['tags'])) {
            $tags = json_decode($validated['tags'], true) ?? [];
        }

        // Process features
        $features = [];
        if (isset($validated['features'])) {
            $features = array_filter($validated['features']);
        }

        // Prepare data for creation
        $productData = [
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'description' => $validated['description'],
            'price' => $validated['price'],
            'category' => $validated['category'],
            'tags' => $tags,
            'demo_url' => $validated['demo_url'],
            'video_url' => $validated['video_url'] ?? null,
            'image' => $imagePath,
            'screenshots' => $screenshotsPaths,
            'features' => $features,
            'file_path' => $filePath,
            'browser_support' => $validated['browser_support'] ?? null,
            'framework' => $validated['framework'] ?? null,
            'documentation' => $validated['documentation'],
            'license_type' => $validated['license_type'],
            'stock' => 999,
            'is_active' => true,
            'is_new' => true,
            'is_popular' => false,
        ];

        $product = Product::create($productData);
        Log::info('Product created successfully', ['product_id' => $product->id, 'name' => $product->name]);

        return redirect()->route('admin.products.index')
            ->with('success', 'Template berhasil diupload');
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
            'file_path' => 'nullable|file|mimes:zip,x-zip-compressed,application/x-zip-compressed,x-rar-compressed,application/x-rar-compressed|max:102400',
            'stock' => 'required|integer|min:0',
            'is_popular' => 'boolean',
            'is_new' => 'boolean',
            'is_active' => 'boolean',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }

            $image = $request->file('image');
            $imageName = Str::slug($validated['name']) . '_' . time() . '.' . $image->getClientOriginalExtension();
            $imagePath = $image->storeAs('products/screenshots', $imageName, 'public');
            $validated['image'] = $imagePath;
            
            Log::info('Product image updated', [
                'product_id' => $product->id,
                'image_path' => $imagePath,
                'size' => $image->getSize()
            ]);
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