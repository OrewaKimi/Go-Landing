<!-- ================================== -->
<!-- resources/views/admin/reviews/index.blade.php -->
<!-- ================================== -->
@extends('admin.layouts.app')

@section('title', 'Reviews - Admin Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-white">Kelola Reviews</h1>
            <p class="text-gray-400 mt-1">Moderasi dan kelola ulasan produk</p>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-[#1a1a1a] rounded-lg p-6 border border-gray-800">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-sm mb-1">Total Reviews</p>
                    <p class="text-3xl font-bold text-white">{{ $stats['total_reviews'] }}</p>
                </div>
                <div class="bg-blue-600/20 p-4 rounded-lg">
                    <i class="fas fa-comments text-blue-600 text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-[#1a1a1a] rounded-lg p-6 border border-gray-800">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-sm mb-1">Approved</p>
                    <p class="text-3xl font-bold text-green-400">{{ $stats['approved_reviews'] }}</p>
                </div>
                <div class="bg-green-600/20 p-4 rounded-lg">
                    <i class="fas fa-check-circle text-green-600 text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-[#1a1a1a] rounded-lg p-6 border border-gray-800">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-sm mb-1">Pending</p>
                    <p class="text-3xl font-bold text-yellow-400">{{ $stats['pending_reviews'] }}</p>
                </div>
                <div class="bg-yellow-600/20 p-4 rounded-lg">
                    <i class="fas fa-clock text-yellow-600 text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-[#1a1a1a] rounded-lg p-6 border border-gray-800">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-sm mb-1">Rating Rata-rata</p>
                    <p class="text-3xl font-bold text-yellow-400">{{ number_format($stats['average_rating'], 1) }}</p>
                </div>
                <div class="bg-yellow-600/20 p-4 rounded-lg">
                    <i class="fas fa-star text-yellow-600 text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-[#1a1a1a] rounded-lg p-6 border border-gray-800">
        <h3 class="text-lg font-bold text-white mb-4">Filter Review</h3>
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">Cari</label>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Nama produk, customer..."
                       class="w-full bg-[#0a0a0a] border border-gray-800 rounded-lg px-4 py-2 text-white placeholder-gray-500 focus:outline-none focus:border-red-600 transition">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">Status</label>
                <select name="status" class="w-full bg-[#0a0a0a] border border-gray-800 rounded-lg px-4 py-2 text-white focus:outline-none focus:border-red-600 transition">
                    <option value="">Semua Status</option>
                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">Urutkan</label>
                <select name="sort_by" class="w-full bg-[#0a0a0a] border border-gray-800 rounded-lg px-4 py-2 text-white focus:outline-none focus:border-red-600 transition">
                    <option value="created_at" {{ request('sort_by') === 'created_at' ? 'selected' : '' }}>Tanggal Terbaru</option>
                    <option value="rating" {{ request('sort_by') === 'rating' ? 'selected' : '' }}>Rating Tertinggi</option>
                </select>
            </div>

            <div class="flex items-end space-x-2">
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-lg transition flex-1 font-semibold">
                    <i class="fas fa-search mr-2"></i>Filter
                </button>
                <a href="{{ route('admin.reviews.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition" title="Reset">
                    <i class="fas fa-redo"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Bulk Actions -->
    <form id="bulk-form" action="{{ route('admin.reviews.bulk-approve') }}" method="POST">
        @csrf
        <div class="bg-[#1a1a1a] rounded-lg border border-gray-800 overflow-hidden">
            <div class="p-4 border-b border-gray-800 flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <input type="checkbox" id="select-all" class="w-4 h-4 text-red-600 bg-gray-800 border-gray-600 rounded focus:ring-red-600">
                    <label for="select-all" class="text-sm text-gray-400">Pilih Semua</label>
                </div>
                <div class="flex space-x-2">
                    <button type="submit" formaction="{{ route('admin.reviews.bulk-approve') }}"
                            class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded text-sm transition">
                        <i class="fas fa-check mr-1"></i>Approve Selected
                    </button>
                    <button type="submit" formaction="{{ route('admin.reviews.bulk-reject') }}"
                            class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded text-sm transition">
                        <i class="fas fa-times mr-1"></i>Reject Selected
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-[#0a0a0a] border-b border-gray-800">
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-400 w-12"></th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-400">Produk</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-400">Customer</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-400">Rating</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-400">Review</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-400">Status</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-400">Tanggal</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-400">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800">
                        @forelse($reviews as $review)
                        <tr class="hover:bg-[#0a0a0a] transition">
                            <td class="px-6 py-4">
                                <input type="checkbox" name="review_ids[]" value="{{ $review->id }}"
                                       class="w-4 h-4 text-red-600 bg-gray-800 border-gray-600 rounded focus:ring-red-600 review-checkbox">
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <div class="font-semibold text-white">{{ $review->product_name }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <div class="font-semibold text-white">{{ $review->customer_name }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <div class="flex items-center">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fas fa-star {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-600' }} text-sm"></i>
                                    @endfor
                                    <span class="ml-2 text-white">{{ $review->rating }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <div class="text-white max-w-xs truncate">{{ $review->comment }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm">
                                @if($review->is_approved)
                                    <span class="px-3 py-1 bg-green-600/20 text-green-400 rounded-full text-xs">Approved</span>
                                @else
                                    <span class="px-3 py-1 bg-yellow-600/20 text-yellow-400 rounded-full text-xs">Pending</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-400">
                                {{ $review->created_at->format('d M Y') }}
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <div class="flex space-x-2">
                                    <a href="{{ route('admin.reviews.show', $review->id) }}"
                                       class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-xs transition">
                                        Lihat
                                    </a>
                                    @if(!$review->is_approved)
                                    <form action="{{ route('admin.reviews.approve', $review->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-xs transition">
                                            Approve
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.reviews.reject', $review->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-xs transition ml-1"
                                                onclick="return confirm('Yakin ingin menolak review ini?')">
                                            Reject
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center text-gray-400">
                                <i class="fas fa-comments text-4xl mb-4"></i>
                                <p>Belum ada review</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectAllCheckbox = document.getElementById('select-all');
    const reviewCheckboxes = document.querySelectorAll('.review-checkbox');

    selectAllCheckbox.addEventListener('change', function() {
        reviewCheckboxes.forEach(checkbox => {
            checkbox.checked = selectAllCheckbox.checked;
        });
    });

    reviewCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const checkedBoxes = document.querySelectorAll('.review-checkbox:checked');
            selectAllCheckbox.checked = checkedBoxes.length === reviewCheckboxes.length;
        });
    });
});
</script>
@endsection