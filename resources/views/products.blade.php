@extends('layouts.app')

@section('title', 'Semua Produk - GoLanding')

@section('content')
<!-- Header Section -->
<section class="relative py-16 lg:py-20 overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-b from-red-900/12 to-transparent"></div>
    <div class="absolute inset-0 opacity-4">
        <div class="absolute top-20 left-20 w-72 h-72 bg-red-600 rounded-full blur-3xl"></div>
        <div class="absolute bottom-20 right-20 w-96 h-96 bg-red-600 rounded-full blur-3xl"></div>
    </div>
    <div class="container mx-auto px-4 relative z-10">
        <div class="max-w-4xl mx-auto text-center">
            <div class="inline-flex items-center gap-2 bg-red-600/8 text-red-400 px-4 py-2 rounded-full text-sm font-semibold border border-red-600/15 mb-6 backdrop-blur-md transition-smooth hover:shadow-lg hover:shadow-red-600/10">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
                <span>Premium Templates Collection</span>
            </div>
            <h1 class="text-4xl lg:text-5xl xl:text-6xl font-bold mb-6 leading-tight animate-fade-in-up">
                <span class="text-white">Semua</span> <span class="gradient-text">Produk</span>
            </h1>
            <p class="text-gray-300 text-lg lg:text-xl max-w-2xl mx-auto animate-fade-in-up animation-delay-200 transition-smooth hover:text-gray-200">
                Jelajahi koleksi lengkap template website profesional yang dirancang untuk kebutuhan bisnis modern Anda
            </p>
            
            <!-- Quick Stats -->
            <div class="flex flex-wrap items-center justify-center gap-8 mt-8 animate-fade-in-up animation-delay-400">
                <div class="flex items-center gap-2.5 text-gray-300 transition-smooth hover:text-white">
                    <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="text-sm font-medium">{{ $products->total() }}+ Templates</span>
                </div>
                <div class="flex items-center gap-2.5 text-gray-300 transition-smooth hover:text-white">
                    <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="text-sm font-medium">Instant Download</span>
                </div>
                <div class="flex items-center gap-2.5 text-gray-300 transition-smooth hover:text-white">
                    <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    <span class="text-sm font-medium">Lifetime Updates</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Products Section -->
<section class="py-12 lg:py-16">
    <div class="container mx-auto px-4">
        @if($products->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach($products as $index => $product)
                <article class="group relative bg-gradient-to-br from-gray-900/70 to-gray-900/50 backdrop-blur-xl rounded-2xl overflow-hidden border border-red-900/15 hover:border-red-600/30 transition-smooth hover:shadow-lg hover:shadow-red-600/15 hover:-translate-y-1 animate-on-scroll-scale" data-animation-delay="{{ ($index % 4) * 0.15 }}">
                    <!-- Badge Container -->
                    @if($product->is_new || $product->is_popular)
                    <div class="absolute top-4 left-4 z-20 flex flex-col gap-2">
                        @if($product->is_new)
                        <span class="inline-flex items-center gap-1.5 bg-gradient-to-r from-red-600 to-red-500 text-white px-3 py-1.5 rounded-full text-xs font-bold shadow-lg shadow-red-600/30 animate-pulse">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                            New
                        </span>
                        @endif
                        @if($product->is_popular)
                        <span class="inline-flex items-center gap-1.5 bg-gradient-to-r from-yellow-600 to-yellow-500 text-white px-3 py-1.5 rounded-full text-xs font-bold shadow-lg shadow-yellow-600/20">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                            Popular
                        </span>
                        @endif
                    </div>
                    @endif

                    <!-- Product Image -->
                    <div class="relative aspect-video bg-gray-800 overflow-hidden">
                        <img src="{{ \App\Helpers\ImageHelper::getImageSrc($product->image) }}"
                            alt="{{ $product->name }}" 
                            class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                            loading="lazy">
                        
                        <!-- Overlay on Hover -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                            <div class="absolute bottom-4 left-4 right-4 flex items-center justify-between">
                                <span class="text-white text-sm font-medium">Lihat Detail</span>
                                <svg class="w-5 h-5 text-white transform translate-x-0 group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Product Info -->
                    <div class="p-5">
                        <!-- Category -->
                        <div class="flex items-center gap-2 mb-3">
                            <span class="inline-flex items-center gap-1 bg-red-600/8 text-red-400 px-2.5 py-1 rounded-lg text-xs font-semibold border border-red-600/15 transition-smooth hover:bg-red-600/15">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                </svg>
                                {{ $product->category }}
                            </span>
                        </div>

                        <!-- Title -->
                        <h3 class="font-bold text-base mb-2 text-white group-hover:text-red-400 transition-smooth line-clamp-2 leading-snug">
                            {{ $product->name }}
                        </h3>

                        <!-- Description (if available) -->
                        @if(isset($product->description) && $product->description)
                        <p class="text-gray-400 text-xs mb-4 line-clamp-2">{{ Str::limit($product->description, 70) }}</p>
                        @endif

                        <!-- Price & Actions -->
                        <div class="flex items-end justify-between pt-4 border-t border-gray-800/40">
                            <div>
                                @if($product->hasDiscount())
                                    <div class="flex items-center gap-1.5 mb-1">
                                        <span class="text-gray-400 line-through text-xs">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                        <span class="inline-block bg-green-600/20 text-green-400 px-1.5 py-0.5 rounded text-xs font-bold">
                                            -{{ round((($product->price - $product->discount_price) / $product->price) * 100) }}%
                                        </span>
                                    </div>
                                    <span class="text-red-600 font-bold text-lg block">Rp {{ number_format($product->discount_price, 0, ',', '.') }}</span>
                                @else
                                    <span class="text-red-600 font-bold text-lg">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                @endif
                            </div>
                            <div class="flex items-center gap-1.5">
                                <a href="{{ route('product.show', $product->slug) }}"
                                    class="bg-red-600 hover:bg-red-700 p-2.5 rounded-lg transition-smooth hover:scale-110 shadow-lg shadow-red-600/20 hover:shadow-red-600/30 focus:outline-none focus:ring-2 focus:ring-red-600 focus:ring-offset-2 focus:ring-offset-gray-900"
                                    aria-label="View product details">
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </a>
                                @auth
                                <form action="{{ route('cart.add', $product->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    <button type="submit" class="bg-gray-800 hover:bg-gray-700 p-2.5 rounded-lg transition-smooth hover:scale-110 border border-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-600 focus:ring-offset-2 focus:ring-offset-gray-900" aria-label="Add to cart">
                                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                        </svg>
                                    </button>
                                </form>
                                @endauth
                            </div>
                        </div>
                    </div>
                </article>
                @endforeach
            </div>

            <!-- Custom Inline Pagination -->
            @if($products->hasPages())
            <div class="mt-12">
                <nav role="navigation" aria-label="Pagination Navigation" class="flex items-center justify-between">
                    <!-- Mobile Pagination -->
                    <div class="flex justify-between flex-1 sm:hidden">
                        @if($products->onFirstPage())
                            <span class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-400 bg-gray-800/50 border border-gray-700 cursor-default leading-5 rounded-lg">
                                Previous
                            </span>
                        @else
                            <a href="{{ $products->previousPageUrl() }}" class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-gray-800/50 border border-gray-700 leading-5 rounded-lg hover:bg-gray-800 hover:border-red-600/50 focus:outline-none focus:ring-2 focus:ring-red-600 transition-all duration-300">
                                Previous
                            </a>
                        @endif

                        @if($products->hasMorePages())
                            <a href="{{ $products->nextPageUrl() }}" class="relative inline-flex items-center px-4 py-2 ml-3 text-sm font-medium text-white bg-gray-800/50 border border-gray-700 leading-5 rounded-lg hover:bg-gray-800 hover:border-red-600/50 focus:outline-none focus:ring-2 focus:ring-red-600 transition-all duration-300">
                                Next
                            </a>
                        @else
                            <span class="relative inline-flex items-center px-4 py-2 ml-3 text-sm font-medium text-gray-400 bg-gray-800/50 border border-gray-700 cursor-default leading-5 rounded-lg">
                                Next
                            </span>
                        @endif
                    </div>

                    <!-- Desktop Pagination -->
                    <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-center">
                        <div>
                            <span class="relative z-0 inline-flex items-center gap-2">
                                {{-- Previous --}}
                                @if($products->onFirstPage())
                                    <span class="relative inline-flex items-center px-3 py-2 text-sm font-medium text-gray-400 bg-gray-800/50 border border-gray-700 cursor-default rounded-lg">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                    </span>
                                @else
                                    <a href="{{ $products->previousPageUrl() }}" class="relative inline-flex items-center px-3 py-2 text-sm font-medium text-white bg-gray-800/50 border border-gray-700 rounded-lg hover:bg-red-600 hover:border-red-600 focus:outline-none focus:ring-2 focus:ring-red-600 transition-all duration-300">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                    </a>
                                @endif

                                {{-- Page Numbers --}}
                                @foreach(range(1, $products->lastPage()) as $page)
                                    @if($page == $products->currentPage())
                                        <span class="relative inline-flex items-center px-4 py-2 text-sm font-bold text-white bg-red-600 border border-red-600 cursor-default rounded-lg shadow-lg shadow-red-600/20">
                                            {{ $page }}
                                        </span>
                                    @elseif($page == 1 || $page == $products->lastPage() || abs($page - $products->currentPage()) < 3)
                                        <a href="{{ $products->url($page) }}" class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-300 bg-gray-800/50 border border-gray-700 rounded-lg hover:bg-gray-800 hover:text-white hover:border-red-600/50 focus:outline-none focus:ring-2 focus:ring-red-600 transition-all duration-300">
                                            {{ $page }}
                                        </a>
                                    @elseif(abs($page - $products->currentPage()) == 3)
                                        <span class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-400 bg-gray-800/50 border border-gray-700 cursor-default rounded-lg">...</span>
                                    @endif
                                @endforeach

                                {{-- Next --}}
                                @if($products->hasMorePages())
                                    <a href="{{ $products->nextPageUrl() }}" class="relative inline-flex items-center px-3 py-2 text-sm font-medium text-white bg-gray-800/50 border border-gray-700 rounded-lg hover:bg-red-600 hover:border-red-600 focus:outline-none focus:ring-2 focus:ring-red-600 transition-all duration-300">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                        </svg>
                                    </a>
                                @else
                                    <span class="relative inline-flex items-center px-3 py-2 text-sm font-medium text-gray-400 bg-gray-800/50 border border-gray-700 cursor-default rounded-lg">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                        </svg>
                                    </span>
                                @endif
                            </span>
                        </div>
                    </div>

                    <!-- Results Info -->
                    <div class="hidden sm:flex sm:items-center sm:gap-4 sm:ml-6">
                        <p class="text-sm text-gray-400">
                            Showing
                            <span class="font-medium text-white">{{ $products->firstItem() }}</span>
                            to
                            <span class="font-medium text-white">{{ $products->lastItem() }}</span>
                            of
                            <span class="font-medium text-white">{{ $products->total() }}</span>
                            results
                        </p>
                    </div>
                </nav>
            </div>
            @endif

        @else
            <!-- Empty State -->
            <div class="text-center py-16 lg:py-24">
                <div class="max-w-md mx-auto">
                    <div class="mb-6 relative">
                        <div class="w-24 h-24 mx-auto bg-gradient-to-br from-gray-800 to-gray-900 rounded-2xl flex items-center justify-center border border-red-900/20">
                            <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2M4 13h2m8-5v2m0 0v2m0-2h2m-2 0h-2" />
                            </svg>
                        </div>
                        <div class="absolute inset-0 bg-red-600/5 rounded-full blur-3xl"></div>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-3">Tidak Ada Produk</h3>
                    <p class="text-gray-400 mb-8">Belum ada produk yang tersedia saat ini. Silakan cek kembali nanti!</p>
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2 bg-red-600 hover:bg-red-700 text-white font-semibold px-6 py-3 rounded-xl transition-all duration-300 hover:scale-105 shadow-xl shadow-red-600/20 focus:outline-none focus:ring-2 focus:ring-red-600 focus:ring-offset-2 focus:ring-offset-gray-900">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        Kembali ke Beranda
                    </a>
                </div>
            </div>
        @endif
    </div>
</section>

<style>
    /* Gradient text effect */
    .gradient-text {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    /* Line clamp utilities */
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>

@endsection