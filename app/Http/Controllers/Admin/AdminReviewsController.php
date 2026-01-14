<?php
// ====================================
// app/Http/Controllers/Admin/AdminReviewsController.php
// ====================================

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminReviewsController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    /**
     * Display reviews list
     */
    public function index(Request $request)
    {
        // For demo purposes, we'll simulate reviews
        // In a real app, you'd have a Review model
        $reviews = collect([
            (object)[
                'id' => 1,
                'product_name' => 'Landing Page Template 1',
                'customer_name' => 'John Doe',
                'rating' => 5,
                'comment' => 'Template sangat bagus dan mudah digunakan. Sudah berhasil meningkatkan konversi website saya.',
                'is_approved' => true,
                'created_at' => now()->subDays(5),
            ],
            (object)[
                'id' => 2,
                'product_name' => 'E-commerce Template',
                'customer_name' => 'Jane Smith',
                'rating' => 4,
                'comment' => 'Designnya modern dan responsive. Hanya saja ada beberapa bug kecil yang perlu diperbaiki.',
                'is_approved' => false,
                'created_at' => now()->subDays(3),
            ],
            (object)[
                'id' => 3,
                'product_name' => 'Portfolio Template',
                'customer_name' => 'Bob Johnson',
                'rating' => 5,
                'comment' => 'Excellent template! Very professional and easy to customize.',
                'is_approved' => true,
                'created_at' => now()->subDays(1),
            ],
        ]);

        // Filter by approval status
        if ($request->filled('status')) {
            if ($request->status === 'approved') {
                $reviews = $reviews->where('is_approved', true);
            } elseif ($request->status === 'pending') {
                $reviews = $reviews->where('is_approved', false);
            }
        }

        // Search
        if ($request->filled('search')) {
            $search = strtolower($request->search);
            $reviews = $reviews->filter(function($review) use ($search) {
                return str_contains(strtolower($review->product_name), $search) ||
                       str_contains(strtolower($review->customer_name), $search) ||
                       str_contains(strtolower($review->comment), $search);
            });
        }

        // Sort
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');

        $reviews = $reviews->sortBy($sortBy, SORT_REGULAR, $sortOrder === 'desc');

        // Statistics
        $stats = [
            'total_reviews' => $reviews->count(),
            'approved_reviews' => $reviews->where('is_approved', true)->count(),
            'pending_reviews' => $reviews->where('is_approved', false)->count(),
            'average_rating' => $reviews->where('is_approved', true)->avg('rating') ?? 0,
        ];

        return view('admin.reviews.index', compact('reviews', 'stats'));
    }

    /**
     * Show review details
     */
    public function show($id)
    {
        // Mock review data
        $review = (object)[
            'id' => $id,
            'product_name' => 'Landing Page Template 1',
            'product_id' => 1,
            'customer_name' => 'John Doe',
            'customer_email' => 'john@example.com',
            'rating' => 5,
            'comment' => 'Template sangat bagus dan mudah digunakan. Sudah berhasil meningkatkan konversi website saya. Fitur-fitur yang disediakan sangat lengkap dan dokumentasinya juga jelas.',
            'is_approved' => true,
            'created_at' => now()->subDays(5),
            'order_number' => 'ORD-20241101-ABC123',
        ];

        return view('admin.reviews.show', compact('review'));
    }

    /**
     * Approve review
     */
    public function approve($id)
    {
        // In a real app, update the review status
        // Review::findOrFail($id)->update(['is_approved' => true]);

        return back()->with('success', 'Review berhasil disetujui');
    }

    /**
     * Reject review
     */
    public function reject($id)
    {
        // In a real app, update the review status or delete
        // Review::findOrFail($id)->delete();

        return back()->with('success', 'Review berhasil ditolak');
    }

    /**
     * Bulk approve reviews
     */
    public function bulkApprove(Request $request)
    {
        $request->validate([
            'review_ids' => 'required|array',
            'review_ids.*' => 'integer',
        ]);

        // In a real app, bulk update reviews
        // Review::whereIn('id', $request->review_ids)->update(['is_approved' => true]);

        return back()->with('success', count($request->review_ids) . ' review berhasil disetujui');
    }

    /**
     * Bulk reject reviews
     */
    public function bulkReject(Request $request)
    {
        $request->validate([
            'review_ids' => 'required|array',
            'review_ids.*' => 'integer',
        ]);

        // In a real app, bulk delete reviews
        // Review::whereIn('id', $request->review_ids)->delete();

        return back()->with('success', count($request->review_ids) . ' review berhasil ditolak');
    }
}