<!-- ================================== -->
<!-- resources/views/admin/reviews/show.blade.php -->
<!-- ================================== -->
@extends('admin.layouts.app')

@section('title', 'Detail Review - Admin Dashboard')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
        <div class="flex items-center space-x-4">
            <a href="{{ route('admin.reviews.index') }}" class="p-2 text-gray-400 hover:text-white hover:bg-gray-800 rounded-lg transition">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-white">Detail Review</h1>
                <p class="text-gray-400 mt-1">Review #{{ $review->id }} dari {{ $review->customer_name }}</p>
            </div>
        </div>
        <div>
            @if($review->is_approved)
                <span class="px-4 py-2 bg-green-600/20 text-green-400 rounded-full text-sm border border-green-600/30 font-semibold">
                    <i class="fas fa-check-circle mr-2"></i>Approved
                </span>
            @else
                <span class="px-4 py-2 bg-yellow-600/20 text-yellow-400 rounded-full text-sm border border-yellow-600/30 font-semibold">
                    <i class="fas fa-clock mr-2"></i>Pending
                </span>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Review Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Review Card -->
            <div class="bg-[#1a1a1a] rounded-lg p-6 border border-gray-800">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-gray-600 rounded-full flex items-center justify-center">
                            <i class="fas fa-user text-gray-300"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-white">{{ $review->customer_name }}</h3>
                            <p class="text-gray-400 text-sm">{{ $review->customer_email }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        @if($review->is_approved)
                            <span class="px-3 py-1 bg-green-600/20 text-green-400 rounded-full text-sm">Approved</span>
                        @else
                            <span class="px-3 py-1 bg-yellow-600/20 text-yellow-400 rounded-full text-sm">Pending</span>
                        @endif
                    </div>
                </div>

                <!-- Rating -->
                <div class="flex items-center mb-4">
                    @for($i = 1; $i <= 5; $i++)
                        <i class="fas fa-star {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-600' }} text-lg mr-1"></i>
                    @endfor
                    <span class="ml-2 text-white font-semibold">{{ $review->rating }}/5</span>
                </div>

                <!-- Product Info -->
                <div class="bg-[#0a0a0a] rounded-lg p-4 mb-4">
                    <h4 class="font-semibold text-white mb-2">Produk yang Direview</h4>
                    <div class="flex items-center space-x-4">
                        <div class="aspect-video w-16 bg-gray-800 rounded-lg overflow-hidden flex-shrink-0">
                            <img src="{{ \App\Helpers\ImageHelper::getImageSrc($review->product->image ?? null) }}"
                                alt="{{ $review->product_name }}" class="w-full h-full object-cover">
                        </div>
                        <div>
                            <h5 class="font-semibold text-white">{{ $review->product_name }}</h5>
                            <p class="text-gray-400 text-sm">Order: {{ $review->order_number }}</p>
                        </div>
                    </div>
                </div>

                <!-- Review Text -->
                <div>
                    <h4 class="font-semibold text-white mb-2">Review</h4>
                    <p class="text-gray-300 leading-relaxed">{{ $review->comment }}</p>
                </div>

                <!-- Timestamp -->
                <div class="mt-4 pt-4 border-t border-gray-800">
                    <p class="text-gray-400 text-sm">Dikirim pada {{ $review->created_at->format('d F Y, H:i') }}</p>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Actions -->
            <div class="bg-[#1a1a1a] rounded-lg p-6 border border-gray-800">
                <h2 class="text-xl font-bold text-white mb-6">Aksi</h2>
                <div class="space-y-3">
                    @if(!$review->is_approved)
                    <form action="{{ route('admin.reviews.approve', $review->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-3 px-4 rounded-lg transition">
                            <i class="fas fa-check mr-2"></i>Approve Review
                        </button>
                    </form>

                    <form action="{{ route('admin.reviews.reject', $review->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menolak review ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-3 px-4 rounded-lg transition">
                            <i class="fas fa-times mr-2"></i>Reject Review
                        </button>
                    </form>
                    @else
                    <div class="text-center py-4">
                        <i class="fas fa-check-circle text-green-400 text-3xl mb-2"></i>
                        <p class="text-green-400 font-semibold">Review sudah diapprove</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Review Stats -->
            <div class="bg-[#1a1a1a] rounded-lg p-6 border border-gray-800">
                <h2 class="text-xl font-bold text-white mb-6">Statistik Review</h2>
                <div class="space-y-4">
                    <div class="flex justify-between">
                        <span class="text-gray-400">Rating</span>
                        <div class="flex items-center">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-600' }} text-sm mr-1"></i>
                            @endfor
                            <span class="ml-2 text-white">{{ $review->rating }}</span>
                        </div>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">Status</span>
                        <span class="text-white">{{ $review->is_approved ? 'Approved' : 'Pending' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">Tanggal</span>
                        <span class="text-white">{{ $review->created_at->format('d/m/Y') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">Panjang Review</span>
                        <span class="text-white">{{ strlen($review->comment) }} karakter</span>
                    </div>
                </div>
            </div>

            <!-- Similar Reviews -->
            <div class="bg-[#1a1a1a] rounded-lg p-6 border border-gray-800">
                <h2 class="text-xl font-bold text-white mb-6">Review Serupa</h2>
                <div class="space-y-3">
                    <!-- Mock similar reviews -->
                    <div class="border border-gray-700 rounded-lg p-3">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-white font-semibold">John Doe</span>
                            <div class="flex">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star {{ $i <= 4 ? 'text-yellow-400' : 'text-gray-600' }} text-xs"></i>
                                @endfor
                            </div>
                        </div>
                        <p class="text-gray-400 text-sm">Template bagus untuk bisnis kecil...</p>
                    </div>

                    <div class="border border-gray-700 rounded-lg p-3">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-white font-semibold">Jane Smith</span>
                            <div class="flex">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star {{ $i <= 5 ? 'text-yellow-400' : 'text-gray-600' }} text-xs"></i>
                                @endfor
                            </div>
                        </div>
                        <p class="text-gray-400 text-sm">Sangat recommended! Design modern...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection