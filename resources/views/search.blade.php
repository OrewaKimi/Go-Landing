@extends('layouts.app')

@section('title', 'Hasil Pencarian - GoLanding')

@section('content')
<!-- Search Header -->
<section class="relative py-16 overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-b from-red-900/20 to-transparent"></div>
    <div class="container mx-auto px-4 relative z-10">
        <div class="max-w-5xl mx-auto">
            <!-- Breadcrumb -->
            <nav class="flex items-center space-x-2 text-sm mb-6">
                <a href="{{ route('home') }}" class="text-gray-400 hover:text-red-600 transition">Home</a>
                <span class="text-gray-400">/</span>
                <span class="text-white">Search Results</span>
            </nav>

            <h1 class="text-5xl font-bold mb-3 text-white">
                Search Results
            </h1>
            <p class="text-xl text-gray-400 mb-8">
                Found results for <span class="text-red-600 font-semibold">"{{ $query }}"</span>
            </p>
            
            <!-- Search Bar -->
            <form action="{{ route('search') }}" method="GET">
                <div class="relative max-w-3xl">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text" name="q" value="{{ $query }}" placeholder="Search templates..." 
                        class="w-full bg-gray-900/50 border border-red-900/30 rounded-xl pl-12 pr-32 py-4 text-white placeholder-gray-500 focus:outline-none focus:border-red-600 focus:ring-2 focus:ring-red-600/20 transition">
                    <button type="submit" class="absolute right-2 top-1/2 -translate-y-1/2 bg-red-600 hover:bg-red-700 px-8 py-2.5 rounded-lg text-white font-medium transition-all hover:scale-105">
                        Search
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- Products Section -->
<section class="py-16">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-8">
            <!-- Sidebar Filters -->
            <div class="lg:col-span-1">
                <div class="bg-gradient-to-br from-gray-900/70 to-gray-900/50 backdrop-blur-sm border border-red-900/20 rounded-2xl p-6 sticky top-24 shadow-xl">
                    <div class="flex items-center space-x-2 mb-6">
                        <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                        </svg>
                        <h3 class="font-bold text-lg text-white">Filters</h3>
                    </div>
                    
                    <!-- Category Filter -->
                    <div class="mb-6">
                        <h4 class="font-semibold mb-4 text-sm text-gray-400 uppercase tracking-wider">Category</h4>
                        <form action="{{ route('search') }}" method="GET" id="filterForm">
                            <input type="hidden" name="q" value="{{ $query }}">
                            
                            <div class="space-y-3">
                                <label class="group flex items-center cursor-pointer p-2.5 rounded-lg hover:bg-red-600/10 transition-all">
                                    <input type="radio" name="category" value="" 
                                        {{ request('category') === '' || !request('category') ? 'checked' : '' }}
                                        class="w-4 h-4 cursor-pointer accent-red-600" onchange="document.getElementById('filterForm').submit()">
                                    <span class="ml-3 text-gray-300 group-hover:text-red-400 transition">All Categories</span>
                                </label>
                                
                                @forelse($categories as $cat)
                                <label class="group flex items-center cursor-pointer p-2.5 rounded-lg hover:bg-red-600/10 transition-all">
                                    <input type="radio" name="category" value="{{ $cat }}" 
                                        {{ request('category') === $cat ? 'checked' : '' }}
                                        class="w-4 h-4 cursor-pointer accent-red-600" onchange="document.getElementById('filterForm').submit()">
                                    <span class="ml-3 text-gray-300 group-hover:text-red-400 transition">{{ $cat }}</span>
                                </label>
                                @empty
                                <p class="text-gray-400 text-sm italic">No categories available</p>
                                @endforelse
                            </div>
                        </form>
                    </div>
                    
                    <!-- Results Count -->
                    <div class="border-t border-red-900/20 pt-5 mt-5">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Results</p>
                                <p class="text-sm text-gray-400">
                                    Showing <span class="font-bold text-white">{{ $products->count() }}</span> of <span class="font-bold text-white">{{ $products->total() }}</span>
                                </p>
                            </div>
                            <div class="text-right">
                                <div class="flex items-center justify-center w-12 h-12 rounded-lg bg-red-600/20 border border-red-600/30">
                                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Products Grid -->
            <div class="lg:col-span-4">
                @if($products->count() > 0)
                    <!-- Results Header -->
                    <div class="flex items-center justify-between mb-8">
                        <div>
                            <h2 class="text-2xl font-bold text-white">{{ $products->total() }} Templates Found</h2>
                            <p class="text-gray-400 text-sm mt-1">Browse through our collection</p>
                        </div>
                        <div class="flex items-center space-x-2 bg-gray-900/50 rounded-lg p-1 border border-red-900/20">
                            <button class="px-4 py-2 bg-red-600 text-white rounded-md text-sm font-medium">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM11 13a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                                </svg>
                            </button>
                            <button class="px-4 py-2 text-gray-400 hover:text-white rounded-md text-sm font-medium transition">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Products Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                        @foreach($products as $product)
                        <div class="group bg-gradient-to-br from-gray-900/70 to-gray-900/50 backdrop-blur-sm rounded-2xl overflow-hidden border border-red-900/20 hover:border-red-600/50 transition-all duration-300 hover:shadow-2xl hover:shadow-red-600/20 hover:-translate-y-1">
                            @if($product->is_new)
                            <div class="relative">
                                <span class="absolute top-4 left-4 bg-gradient-to-r from-red-600 to-red-700 text-white px-3 py-1.5 rounded-full text-xs font-bold z-10 shadow-lg">
                                    New
                                </span>
                            </div>
                            @endif
                            
                            <div class="aspect-video bg-gradient-to-br from-gray-800 to-gray-900 relative overflow-hidden">
                                <img src="{{ \App\Helpers\ImageHelper::getImageSrc($product->image) }}" 
                                    alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                            </div>
                            
                            <div class="p-6">
                                <div class="flex items-start justify-between mb-3">
                                    <div class="flex-1">
                                        <h3 class="font-bold text-lg mb-1 text-white group-hover:text-red-400 transition line-clamp-1">{{ $product->name }}</h3>
                                        <p class="text-red-600 text-sm font-medium">{{ $product->category }}</p>
                                    </div>
                                </div>
                                
                                <div class="flex items-center justify-between pt-4 border-t border-gray-800">
                                    <div>
                                        @if($product->hasDiscount())
                                            <span class="text-gray-400 line-through text-sm block">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                            <span class="text-red-600 font-bold text-xl">Rp {{ number_format($product->discount_price, 0, ',', '.') }}</span>
                                        @else
                                            <span class="text-red-600 font-bold text-xl">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                        @endif
                                    </div>
                                    <div class="flex space-x-2">
                                        <a href="{{ route('product.show', $product->slug) }}" 
                                            class="bg-red-600 hover:bg-red-700 p-2.5 rounded-lg transition-all hover:scale-110 text-white shadow-lg">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>
                                        @auth
                                        <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="bg-gray-800 hover:bg-gray-700 p-2.5 rounded-lg transition-all hover:scale-110 text-white shadow-lg">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                                </svg>
                                            </button>
                                        </form>
                                        @endauth
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    
                    <!-- Pagination -->
                    @if($products->hasPages())
                    <div class="mt-12 flex justify-center">
                        <div class="bg-gray-900/50 border border-red-900/20 rounded-xl p-2 inline-flex">
                            {{ $products->appends(request()->query())->links() }}
                        </div>
                    </div>
                    @endif
                @else
                    <!-- Empty State -->
                    <div class="text-center py-20">
                        <div class="max-w-md mx-auto">
                            <div class="mb-6 inline-flex items-center justify-center w-20 h-20 rounded-full bg-red-600/10 border border-red-600/20">
                                <svg class="w-10 h-10 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold mb-3 text-white">No Results Found</h3>
                            <p class="text-gray-400 mb-8 text-lg">We couldn't find any templates matching "<span class="text-red-600 font-semibold">{{ $query }}</span>". Try adjusting your search.</p>
                            <div class="flex flex-col sm:flex-row gap-3 justify-center">
                                <a href="{{ route('home') }}" class="inline-flex items-center justify-center bg-red-600 hover:bg-red-700 px-6 py-3 rounded-lg text-white font-medium transition-all hover:scale-105 shadow-lg">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                    </svg>
                                    Back to Home
                                </a>
                                <a href="{{ route('products') }}" class="inline-flex items-center justify-center bg-gray-800 hover:bg-gray-700 px-6 py-3 rounded-lg text-white font-medium transition-all hover:scale-105">
                                    Browse All Templates
                                </a>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection