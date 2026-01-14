<!-- ================================== -->
<!-- resources/views/admin/products/index.blade.php -->
<!-- ================================== -->
@extends('admin.layouts.app')

@section('title', 'Template Saya')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-white">Template Saya</h1>
            <p class="text-gray-400 mt-1">Kelola template dan produk digital Anda</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-lg transition flex items-center space-x-2 shadow-lg shadow-red-600/50">
            <i class="fas fa-cloud-upload-alt"></i>
            <span>Upload Template Baru</span>
        </a>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-[#1a1a1a] rounded-lg p-6 border border-gray-800 hover:border-red-600/50 transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-sm mb-1">Total Template</p>
                    <p class="text-3xl font-bold text-white">{{ $products->total() }}</p>
                </div>
                <div class="bg-red-600/20 p-4 rounded-lg">
                    <i class="fas fa-box text-red-600 text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-[#1a1a1a] rounded-lg p-6 border border-gray-800 hover:border-green-600/50 transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-sm mb-1">Template Aktif</p>
                    <p class="text-3xl font-bold text-green-400">{{ $products->where('is_active', true)->count() }}</p>
                </div>
                <div class="bg-green-600/20 p-4 rounded-lg">
                    <i class="fas fa-check-circle text-green-600 text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-[#1a1a1a] rounded-lg p-6 border border-gray-800 hover:border-blue-600/50 transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-sm mb-1">Total Penjualan</p>
                    <p class="text-3xl font-bold text-blue-400">{{ $products->sum('sold') }}</p>
                </div>
                <div class="bg-blue-600/20 p-4 rounded-lg">
                    <i class="fas fa-shopping-cart text-blue-600 text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-[#1a1a1a] rounded-lg p-6 border border-gray-800 hover:border-yellow-600/50 transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-sm mb-1">Rating Rata-rata</p>
                    <p class="text-3xl font-bold text-yellow-400">{{ number_format($products->avg('rating') ?? 0, 1) }}</p>
                </div>
                <div class="bg-yellow-600/20 p-4 rounded-lg">
                    <i class="fas fa-star text-yellow-600 text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Products Table -->
    <div class="bg-[#1a1a1a] rounded-lg border border-gray-800 overflow-hidden">
        <div class="p-6 border-b border-gray-800 flex items-center justify-between">
            <h2 class="text-xl font-bold text-white">Daftar Template</h2>
            <span class="text-sm text-gray-400">Showing {{ $products->count() }} of {{ $products->total() }}</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-[#0a0a0a] border-b border-gray-800">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-400">Template</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-400">Harga</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-400">Penjualan</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-400">Rating</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-400">Status</th>
                        <th class="px-6 py-4 text-right text-sm font-semibold text-gray-400">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    @forelse($products as $product)
                    <tr class="hover:bg-[#0a0a0a] transition">
                        <td class="px-6 py-4">
                            <div>
                                <p class="font-semibold text-white">{{ $product->name }}</p>
                                <p class="text-xs text-gray-400 mt-1">{{ Str::limit($product->description, 40) }}</p>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @if($product->hasDiscount())
                                <div class="flex items-center space-x-2">
                                    <span class="text-green-400 font-semibold">Rp {{ number_format($product->discount_price, 0, ',', '.') }}</span>
                                    <span class="text-xs text-gray-500 line-through">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                </div>
                            @elseif($product->price > 0)
                                <span class="text-green-400 font-semibold">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            @else
                                <span class="text-blue-400 font-semibold">Free</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-shopping-cart text-blue-400 text-sm"></i>
                                <span class="text-white font-semibold">{{ $product->sold ?? 0 }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-1">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star {{ $i <= $product->rating ? 'text-yellow-400' : 'text-gray-600' }} text-xs"></i>
                                @endfor
                                <span class="ml-2 text-white text-sm font-semibold">{{ number_format($product->rating ?? 0, 1) }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @if($product->is_active)
                                <span class="px-3 py-1 bg-green-600/20 text-green-400 rounded-full text-xs border border-green-600/30 font-semibold">
                                    <i class="fas fa-check-circle mr-1"></i>Aktif
                                </span>
                            @else
                                <span class="px-3 py-1 bg-yellow-600/20 text-yellow-400 rounded-full text-xs border border-yellow-600/30 font-semibold">
                                    <i class="fas fa-clock mr-1"></i>Pending
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end space-x-3">
                                <a href="{{ route('admin.products.edit', $product) }}" 
                                   class="p-2 text-blue-400 hover:text-blue-300 hover:bg-blue-600/10 rounded-lg transition"
                                   title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('Yakin hapus template ini? Tindakan ini tidak dapat dibatalkan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-red-400 hover:text-red-300 hover:bg-red-600/10 rounded-lg transition" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center space-y-3">
                                <i class="fas fa-inbox text-4xl text-gray-600"></i>
                                <p class="text-gray-400">Belum ada template</p>
                                <p class="text-gray-500 text-sm">Mulai upload template pertama Anda untuk memulai berjualan</p>
                                <a href="{{ route('admin.products.create') }}" class="mt-4 inline-flex items-center space-x-2 bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition text-sm">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                    <span>Upload Template</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($products->hasPages())
        <div class="p-6 border-t border-gray-800 flex items-center justify-between">
            <div class="text-sm text-gray-400">
                Halaman {{ $products->currentPage() }} dari {{ $products->lastPage() }}
            </div>
            <div>
                {{ $products->links() }}
            </div>
        </div>
        @endif
    </div>
</div>
@endsection