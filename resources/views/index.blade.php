<!-- resources/views/home.blade.php -->
@extends('layouts.app')

@section('title', 'GoLanding - Template Situs Web untuk Desainer & Perusahaan')

@section('content')
<!-- Hero Section -->
<section class="relative min-h-screen flex items-center py-20 lg:py-32 overflow-hidden">
    <!-- Animated Background -->
    <div class="absolute inset-0 bg-gradient-to-br from-red-900/20 via-transparent to-red-800/10"></div>
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_30%_20%,rgba(239,68,68,0.1),transparent_60%)]"></div>
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_70%_80%,rgba(239,68,68,0.08),transparent_60%)]"></div>

    <!-- Floating Elements -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-1/4 left-1/4 w-2 h-2 bg-red-500 rounded-full animate-float opacity-60"></div>
        <div class="absolute top-1/3 right-1/4 w-3 h-3 bg-red-400 rounded-full animate-float-delayed opacity-40"></div>
        <div class="absolute bottom-1/4 left-1/3 w-1.5 h-1.5 bg-red-600 rounded-full animate-float-slow opacity-50"></div>
        <div class="absolute top-1/2 right-1/3 w-2.5 h-2.5 bg-red-300 rounded-full animate-float-reverse opacity-30"></div>
        <div class="absolute bottom-1/3 right-1/5 w-1 h-1 bg-red-500 rounded-full animate-float-fast opacity-70"></div>
    </div>

    <!-- Geometric Shapes -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-20 left-10 w-20 h-20 border border-red-500/15 rotate-45 animate-spin-slow"></div>
        <div class="absolute bottom-32 right-16 w-16 h-16 border border-red-400/10 rounded-full animate-pulse-slow"></div>
        <div class="absolute top-1/2 left-16 w-12 h-12 bg-gradient-to-br from-red-600/8 to-transparent rotate-12 animate-float"></div>
    </div>

    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center max-w-6xl mx-auto">
            <!-- Badge -->
            <div class="inline-block mb-6 animate-fade-in-up">
                <span class="inline-flex items-center gap-2 bg-gradient-to-r from-red-600/15 to-red-500/15 backdrop-blur-md text-red-300 px-4 py-2 rounded-full text-sm font-semibold border border-red-500/25 shadow-lg shadow-red-500/5 transition-smooth hover:shadow-red-500/15 hover:border-red-500/40">
                    <div class="relative">
                        <div class="w-2 h-2 bg-red-500 rounded-full animate-pulse"></div>
                        <div class="absolute inset-0 w-2 h-2 bg-red-400 rounded-full animate-ping opacity-75"></div>
                    </div>
                    <span class="bg-gradient-to-r from-red-400 to-red-300 bg-clip-text text-transparent font-bold">
                        Premium Website Templates
                    </span>
                    <svg class="w-4 h-4 text-red-400 transition-transform group-hover:translate-x-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                    </svg>
                </span>
            </div>

            <!-- Main Heading -->
            <div class="animate-fade-in-up animation-delay-200">
                <h1 class="text-5xl md:text-6xl lg:text-7xl xl:text-8xl font-black mb-8 leading-tight tracking-tight">
                    <span class="block text-white mb-3 transition-smooth">Template situs web</span>
                    <span class="block bg-gradient-to-r from-red-400 via-red-500 to-red-600 bg-clip-text text-transparent animate-gradient-x">
                        untuk desainer
                    </span>
                    <span class="block text-white mt-3 transition-smooth">& perusahaan</span>
                </h1>
            </div>

            <!-- Subtitle -->
            <div class="animate-fade-in-up animation-delay-400">
                <p class="text-lg md:text-xl text-gray-300 mb-10 max-w-4xl mx-auto leading-relaxed font-light transition-smooth hover:text-gray-200">
                    Temukan koleksi <span class="text-red-400 font-semibold">template profesional</span> yang dirancang dengan presisi untuk bisnis modern, kreatif, dan berbagai keperluan digital Anda.
                </p>
            </div>

            <!-- Enhanced Search Bar -->
            <div class="animate-fade-in-up animation-delay-600">
                <form action="{{ route('search') }}" method="GET" class="max-w-4xl mx-auto mb-10">
                    <div class="relative group">
                        <div class="absolute inset-0 bg-gradient-to-r from-red-600/15 to-red-500/15 rounded-2xl blur-xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        <div class="relative bg-gray-900/60 backdrop-blur-xl border border-red-500/20 rounded-2xl shadow-2xl shadow-red-500/5 hover:shadow-red-500/15 transition-smooth hover:border-red-400/40 hover:bg-gray-900/80">
                            <div class="absolute inset-y-0 left-6 flex items-center pointer-events-none">
                                <svg class="w-6 h-6 text-gray-400 group-focus-within:text-red-400 transition-all duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                            <input type="text" name="q" placeholder="Cari template yang sempurna untuk proyek Anda..."
                                class="w-full bg-transparent pl-16 pr-40 py-5 text-white placeholder-gray-400 focus:outline-none focus:ring-0 text-lg rounded-2xl transition-smooth">
                            <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 bg-gradient-to-r from-red-600 to-red-500 hover:from-red-500 hover:to-red-600 px-8 py-3 rounded-xl text-white font-semibold transition-all duration-300 hover:scale-105 shadow-lg shadow-red-500/20 hover:shadow-red-500/40 flex items-center gap-2">
                                <span>Search</span>
                                <svg class="w-5 h-5 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Enhanced Filter Tags -->
            <div class="animate-fade-in-up animation-delay-800">
                <div class="max-w-6xl mx-auto">
                    <div class="flex justify-center mb-4">
                        <div class="flex items-center gap-4">
                            <span class="text-gray-400 text-sm font-medium whitespace-nowrap">Kategori:</span>
                            <div class="relative w-full max-w-4xl group">
                                <!-- Left Scroll Button -->
                                <button id="categories-scroll-left"
                                    class="absolute left-2 top-1/2 -translate-y-1/2 z-10 bg-gray-900/70 backdrop-blur-sm hover:bg-gray-800/80 border border-red-500/20 hover:border-red-400/40 text-red-300 hover:text-white p-2 rounded-full shadow-lg shadow-red-500/10 hover:shadow-red-500/20 transition-smooth opacity-0 group-hover:opacity-100">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                                    </svg>
                                </button>

                                <!-- Categories Container -->
                                <div id="categories-container" class="flex gap-3 overflow-x-auto scrollbar-hide pb-2 px-14 scroll-smooth">
                                    @forelse($categories ?? [] as $cat)
                                    <a href="{{ route('search', ['category' => $cat]) }}"
                                        class="group bg-gradient-to-r from-red-600/8 to-red-500/8 hover:from-red-600/15 hover:to-red-500/15 text-red-300 hover:text-white px-5 py-3 rounded-xl text-sm font-medium border border-red-500/15 hover:border-red-400/35 transition-smooth hover:scale-105 backdrop-blur-md whitespace-nowrap">
                                        {{ $cat }}
                                    </a>
                                    @empty
                                    <span class="bg-gradient-to-r from-red-600/8 to-red-500/8 text-red-300 px-5 py-3 rounded-xl text-sm font-medium border border-red-500/15 backdrop-blur-md whitespace-nowrap">Semua Template</span>
                                    @endforelse
                                </div>

                                <!-- Right Scroll Button -->
                                <button id="categories-scroll-right"
                                    class="absolute right-2 top-1/2 -translate-y-1/2 z-10 bg-gray-900/70 backdrop-blur-sm hover:bg-gray-800/80 border border-red-500/20 hover:border-red-400/40 text-red-300 hover:text-white p-2 rounded-full shadow-lg shadow-red-500/10 hover:shadow-red-500/20 transition-smooth opacity-0 group-hover:opacity-100">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


        </div>
    </div>

    <!-- Scroll Indicator -->
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
        <div class="w-6 h-10 border-2 border-red-400/50 rounded-full flex justify-center">
            <div class="w-1 h-3 bg-red-400 rounded-full mt-2 animate-pulse"></div>
        </div>
    </div>
</section>



<!-- Popular Templates -->
<section class="py-24 relative overflow-hidden">
    <!-- Background Elements -->
    <div class="absolute inset-0 bg-gradient-to-b from-transparent via-red-900/3 to-transparent"></div>

    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center mb-16 animate-on-scroll">
            <div class="inline-block mb-6 animate-zoom-in">
                <span class="inline-flex items-center gap-2 bg-gradient-to-r from-red-600/12 to-red-500/12 backdrop-blur-md text-red-300 px-4 py-2 rounded-full text-sm font-semibold border border-red-500/20 shadow-lg shadow-red-500/5 transition-smooth hover:shadow-red-500/15 hover:border-red-500/35 hover:bg-gradient-to-r hover:from-red-600/18 hover:to-red-500/18">
                    <span class="bg-gradient-to-r from-red-400 to-red-300 bg-clip-text text-transparent font-bold">
                        Top Picks
                    </span>
                    <svg class="w-4 h-4 text-red-400 transition-transform group-hover:scale-110" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"></path>
                    </svg>
                </span>
            </div>
            <h2 class="text-4xl lg:text-5xl xl:text-6xl font-black mb-6 leading-tight animate-slide-in-left animation-delay-200">
                <span class="text-white">Template</span> <span class="gradient-text">Populer</span>
            </h2>
            <p class="text-lg md:text-xl text-gray-300 max-w-2xl mx-auto leading-relaxed font-light animate-slide-in-right-alt animation-delay-300 transition-smooth hover:text-gray-200">
                Pilihan favorit dari ribuan pengguna yang telah terbukti kualitasnya
            </p>
        </div>

        <div class="flex justify-center mb-12">
            <a href="{{ route('products') }}" class="group inline-flex items-center gap-3 bg-gradient-to-r from-red-600/10 to-red-500/10 hover:from-red-600/18 hover:to-red-500/18 backdrop-blur-md text-red-300 hover:text-white px-8 py-4 rounded-2xl font-semibold border border-red-500/15 hover:border-red-400/35 transition-smooth hover:scale-105 hover:shadow-lg hover:shadow-red-500/15 animate-zoom-in animation-delay-400">
                <span>Lihat Semua Template</span>
                <svg class="w-5 h-5 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                </svg>
            </a>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($popularProducts as $index => $product)
            <div class="group relative bg-gradient-to-br from-gray-900/70 to-gray-900/50 backdrop-blur-xl rounded-2xl overflow-hidden border border-red-900/15 hover:border-red-600/30 transition-smooth hover:shadow-xl hover:shadow-red-600/15 hover:-translate-y-2 animate-on-scroll-scale" data-animation-delay="{{ $index * 0.15 }}">
                @if($product->is_new)
                <div class="absolute top-5 left-5 z-20 animate-zoom-in">
                    <span class="inline-flex items-center gap-1.5 bg-gradient-to-r from-red-600 to-red-500 text-white px-3 py-1.5 rounded-full text-xs font-bold shadow-lg shadow-red-600/30 animate-pulse">
                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        New
                    </span>
                </div>
                @endif

                <!-- Image Container -->
                <div class="aspect-[4/3] bg-gradient-to-br from-gray-800 to-gray-900 relative overflow-hidden">
                    <img src="{{ \App\Helpers\ImageHelper::getImageSrc($product->image) }}"
                        alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-out">

                    <!-- Overlay Effects -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    <div class="absolute inset-0 bg-red-600/10 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>

                    <!-- Hover Actions -->
                    <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-300 delay-75">
                        <div class="flex gap-3">
                            <a href="{{ route('product.show', $product->slug) }}"
                                class="bg-white/25 backdrop-blur-md hover:bg-white/35 p-3 rounded-full transition-all duration-300 hover:scale-110 shadow-lg hover:shadow-xl">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </a>
                            @auth
                            <form action="{{ route('cart.add', $product->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="bg-white/25 backdrop-blur-md hover:bg-white/35 p-3 rounded-full transition-all duration-300 hover:scale-110 shadow-lg hover:shadow-xl">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                </button>
                            </form>
                            @endauth
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    <div class="mb-5">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="inline-block w-2 h-2 rounded-full bg-red-600 animate-pulse"></span>
                            <span class="text-red-500 text-xs font-bold uppercase tracking-wider">{{ $product->category }}</span>
                        </div>
                        <h3 class="font-bold text-lg text-white group-hover:text-red-400 transition-smooth line-clamp-2 leading-snug mb-2">
                            {{ $product->name }}
                        </h3>
                        <p class="text-gray-400 text-sm leading-relaxed line-clamp-2">{{ Str::limit($product->description, 80) }}</p>
                    </div>

                    <div class="flex items-end justify-between pt-5 border-t border-gray-800/40">
                        <div class="flex-1">
                            @if($product->hasDiscount())
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="text-gray-400 line-through text-xs">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                    <span class="bg-red-600/20 text-red-400 px-2 py-0.5 rounded-lg text-xs font-bold">-{!! $product->discount_percentage !!}%</span>
                                </div>
                                <span class="text-red-600 font-bold text-lg">Rp {{ number_format($product->discount_price, 0, ',', '.') }}</span>
                            @else
                                <span class="text-red-600 font-bold text-lg">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            @endif
                        </div>

                        <!-- Rating -->
                        <div class="flex items-center gap-1.5">
                            <div class="flex items-center gap-0.5">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg class="w-3.5 h-3.5 {{ $i <= round($product->rating ?? 4.5) ? 'text-yellow-400' : 'text-gray-600' }}" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                    </svg>
                                @endfor
                            </div>
                            <span class="text-xs text-gray-400 font-medium">{{ number_format($product->rating ?? 4.5, 1) }}</span>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- New Products -->
<section id="all-products" class="py-20 bg-gradient-to-b from-transparent to-red-900/5">
    <div class="container mx-auto px-4">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between mb-12 gap-4">
            <div>
                <div class="inline-block mb-3">
                    <span class="text-red-600 text-sm font-semibold uppercase tracking-wider">Latest Release</span>
                </div>
                <h2 class="text-4xl lg:text-5xl font-bold text-white">
                    <span class="gradient-text">Produk Terbaru</span> Kami
                </h2>
                <p class="text-gray-400 mt-2">Koleksi template terkini dengan fitur modern</p>
            </div>
            <a href="{{ route('products') }}" class="group inline-flex items-center gap-2 text-red-600 hover:text-red-500 font-medium transition-all">
                <span>Lihat Semua</span>
                <svg class="w-5 h-5 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </a>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
            @foreach($newProducts as $product)
            <div class="group bg-gradient-to-br from-gray-900/70 to-gray-900/50 backdrop-blur-sm rounded-2xl overflow-hidden border border-red-900/20 hover:border-red-600/50 transition-all duration-500 hover:shadow-2xl hover:shadow-red-600/10 hover:-translate-y-2">
                @if($product->is_new)
                <div class="absolute top-5 left-5 z-20">
                    <span class="inline-flex items-center gap-1.5 bg-gradient-to-r from-red-600 to-red-700 text-white px-3 py-1.5 rounded-full text-xs font-bold shadow-lg">
                        New
                    </span>
                </div>
                @endif
                
                <div class="aspect-video bg-gradient-to-br from-gray-800 to-gray-900 relative overflow-hidden">
                    <img src="{{ \App\Helpers\ImageHelper::getImageSrc($product->image) }}" 
                        alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                </div>
                
                <div class="p-6">
                    <div class="mb-4">
                        <div class="flex items-center gap-2 mb-2">
                            <span class="inline-block w-2 h-2 rounded-full bg-red-600"></span>
                            <span class="text-red-600 text-xs font-semibold uppercase tracking-wider">{{ $product->category }}</span>
                        </div>
                        <h3 class="font-bold text-xl text-white group-hover:text-red-400 transition-colors line-clamp-1">
                            {{ $product->name }}
                        </h3>
                    </div>
                    
                    <div class="flex items-end justify-between pt-4 border-t border-gray-800/50">
                        <div>
                            @if($product->hasDiscount())
                                <span class="text-gray-400 line-through text-xs block mb-1">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                <span class="text-red-600 font-bold text-2xl">Rp {{ number_format($product->discount_price, 0, ',', '.') }}</span>
                            @else
                                <span class="text-red-600 font-bold text-2xl">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            @endif
                        </div>
                        <div class="flex gap-2">
                            <a href="{{ route('product.show', $product->slug) }}" 
                                class="bg-red-600 hover:bg-red-700 p-3 rounded-xl transition-all hover:scale-110 text-white shadow-lg shadow-red-600/20">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </a>
                            @auth
                            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="bg-gray-800 hover:bg-gray-700 p-3 rounded-xl transition-all hover:scale-110 text-white shadow-lg">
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
    </div>
</section>



<!-- FAQ Section -->
<section class="py-20">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <div class="inline-block mb-4">
                <span class="text-red-600 text-sm font-semibold uppercase tracking-wider">Support</span>
            </div>
            <h2 class="text-4xl lg:text-5xl font-bold mb-4">
                <span class="text-white">Frequently Asked</span> <span class="gradient-text">Questions</span>
            </h2>
            <p class="text-gray-400 text-lg max-w-2xl mx-auto">
                Temukan jawaban untuk pertanyaan yang sering diajukan
            </p>
        </div>
        
        <div class="max-w-4xl mx-auto space-y-4">
            <details class="group bg-gradient-to-br from-gray-900/70 to-gray-900/50 backdrop-blur-sm border border-red-900/20 rounded-2xl overflow-hidden transition-all duration-300 hover:border-red-600/50 hover:shadow-xl hover:shadow-red-600/5">
                <summary class="font-semibold cursor-pointer text-white p-6 md:p-8 flex items-center justify-between select-none">
                    <span class="text-lg">Bagaimana cara membeli template?</span>
                    <div class="flex-shrink-0 ml-4 w-10 h-10 rounded-full bg-red-600/10 flex items-center justify-center group-hover:bg-red-600/20 transition-colors">
                        <svg class="w-5 h-5 text-red-600 transition-transform duration-300 group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </summary>
                <div class="px-6 md:px-8 pb-6 md:pb-8 animate-fadeIn">
                    <p class="text-gray-300 leading-relaxed text-lg border-l-2 border-red-600/30 pl-6">
                        Untuk membeli template, Anda perlu membuat akun terlebih dahulu. Setelah login, pilih template yang diinginkan, klik tombol "Add to Cart", lalu lakukan checkout. Pembayaran dapat dilakukan melalui berbagai metode yang tersedia.
                    </p>
                </div>
            </details>

            <details class="group bg-gradient-to-br from-gray-900/70 to-gray-900/50 backdrop-blur-sm border border-red-900/20 rounded-2xl overflow-hidden transition-all duration-300 hover:border-red-600/50 hover:shadow-xl hover:shadow-red-600/5">
                <summary class="font-semibold cursor-pointer text-white p-6 md:p-8 flex items-center justify-between select-none">
                    <span class="text-lg">Apakah template sudah responsif?</span>
                    <div class="flex-shrink-0 ml-4 w-10 h-10 rounded-full bg-red-600/10 flex items-center justify-center group-hover:bg-red-600/20 transition-colors">
                        <svg class="w-5 h-5 text-red-600 transition-transform duration-300 group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </summary>
                <div class="px-6 md:px-8 pb-6 md:pb-8 animate-fadeIn">
                    <p class="text-gray-300 leading-relaxed text-lg border-l-2 border-red-600/30 pl-6">
                        Ya, semua template di GoLanding sudah dioptimalkan untuk semua ukuran perangkat (desktop, tablet, dan mobile). Template menggunakan teknologi responsive design yang akan menyesuaikan tampilan secara otomatis.
                    </p>
                </div>
            </details>

            <details class="group bg-gradient-to-br from-gray-900/70 to-gray-900/50 backdrop-blur-sm border border-red-900/20 rounded-2xl overflow-hidden transition-all duration-300 hover:border-red-600/50 hover:shadow-xl hover:shadow-red-600/5">
                <summary class="font-semibold cursor-pointer text-white p-6 md:p-8 flex items-center justify-between select-none">
                    <span class="text-lg">Bagaimana cara download template setelah pembelian?</span>
                    <div class="flex-shrink-0 ml-4 w-10 h-10 rounded-full bg-red-600/10 flex items-center justify-center group-hover:bg-red-600/20 transition-colors">
                        <svg class="w-5 h-5 text-red-600 transition-transform duration-300 group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </summary>
                <div class="px-6 md:px-8 pb-6 md:pb-8 animate-fadeIn">
                    <p class="text-gray-300 leading-relaxed text-lg border-l-2 border-red-600/30 pl-6">
                        Setelah pembayaran berhasil, Anda akan menerima email konfirmasi dengan link download. Anda juga dapat mengakses template yang sudah dibeli melalui dashboard akun Anda di menu "Pesanan Saya".
                    </p>
                </div>
            </details>

            <details class="group bg-gradient-to-br from-gray-900/70 to-gray-900/50 backdrop-blur-sm border border-red-900/20 rounded-2xl overflow-hidden transition-all duration-300 hover:border-red-600/50 hover:shadow-xl hover:shadow-red-600/5">
                <summary class="font-semibold cursor-pointer text-white p-6 md:p-8 flex items-center justify-between select-none">
                    <span class="text-lg">Apakah ada dukungan teknis?</span>
                    <div class="flex-shrink-0 ml-4 w-10 h-10 rounded-full bg-red-600/10 flex items-center justify-center group-hover:bg-red-600/20 transition-colors">
                        <svg class="w-5 h-5 text-red-600 transition-transform duration-300 group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </summary>
                <div class="px-6 md:px-8 pb-6 md:pb-8 animate-fadeIn">
                    <p class="text-gray-300 leading-relaxed text-lg border-l-2 border-red-600/30 pl-6">
                        Ya, kami menyediakan dukungan teknis melalui email dan live chat. Setiap template juga dilengkapi dengan dokumentasi lengkap dan file README yang menjelaskan cara instalasi dan penggunaan.
                    </p>
                </div>
            </details>

            <details class="group bg-gradient-to-br from-gray-900/70 to-gray-900/50 backdrop-blur-sm border border-red-900/20 rounded-2xl overflow-hidden transition-all duration-300 hover:border-red-600/50 hover:shadow-xl hover:shadow-red-600/5">
                <summary class="font-semibold cursor-pointer text-white p-6 md:p-8 flex items-center justify-between select-none">
                    <span class="text-lg">Bisakah saya request refund?</span>
                    <div class="flex-shrink-0 ml-4 w-10 h-10 rounded-full bg-red-600/10 flex items-center justify-center group-hover:bg-red-600/20 transition-colors">
                        <svg class="w-5 h-5 text-red-600 transition-transform duration-300 group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </summary>
                <div class="px-6 md:px-8 pb-6 md:pb-8 animate-fadeIn">
                    <p class="text-gray-300 leading-relaxed text-lg border-l-2 border-red-600/30 pl-6">
                        Refund dapat diminta dalam waktu 30 hari setelah pembelian dengan syarat template belum didownload. Untuk template gratis, refund tidak berlaku. Silakan hubungi tim dukungan kami untuk proses refund.
                    </p>
                </div>
            </details>

            <details class="group bg-gradient-to-br from-gray-900/70 to-gray-900/50 backdrop-blur-sm border border-red-900/20 rounded-2xl overflow-hidden transition-all duration-300 hover:border-red-600/50 hover:shadow-xl hover:shadow-red-600/5">
                <summary class="font-semibold cursor-pointer text-white p-6 md:p-8 flex items-center justify-between select-none">
                    <span class="text-lg">Apakah template bisa dikustomisasi?</span>
                    <div class="flex-shrink-0 ml-4 w-10 h-10 rounded-full bg-red-600/10 flex items-center justify-center group-hover:bg-red-600/20 transition-colors">
                        <svg class="w-5 h-5 text-red-600 transition-transform duration-300 group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </summary>
                <div class="px-6 md:px-8 pb-6 md:pb-8 animate-fadeIn">
                    <p class="text-gray-300 leading-relaxed text-lg border-l-2 border-red-600/30 pl-6">
                        Ya, semua template dapat dikustomisasi sesuai kebutuhan Anda. Template dibangun dengan kode yang bersih dan terstruktur, sehingga mudah dimodifikasi. Kami juga menyediakan layanan kustomisasi berbayar jika diperlukan.
                    </p>
                </div>
            </details>

            <details class="group bg-gradient-to-br from-gray-900/70 to-gray-900/50 backdrop-blur-sm border border-red-900/20 rounded-2xl overflow-hidden transition-all duration-300 hover:border-red-600/50 hover:shadow-xl hover:shadow-red-600/5">
                <summary class="font-semibold cursor-pointer text-white p-6 md:p-8 flex items-center justify-between select-none">
                    <span class="text-lg">Teknologi apa yang digunakan?</span>
                    <div class="flex-shrink-0 ml-4 w-10 h-10 rounded-full bg-red-600/10 flex items-center justify-center group-hover:bg-red-600/20 transition-colors">
                        <svg class="w-5 h-5 text-red-600 transition-transform duration-300 group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </summary>
                <div class="px-6 md:px-8 pb-6 md:pb-8 animate-fadeIn">
                    <p class="text-gray-300 leading-relaxed text-lg border-l-2 border-red-600/30 pl-6">
                        Template kami menggunakan teknologi web modern seperti HTML5, CSS3, JavaScript, dan framework seperti Bootstrap, Tailwind CSS, atau framework JavaScript populer. Setiap template dioptimalkan untuk performa dan SEO.
                    </p>
                </div>
            </details>

            <details class="group bg-gradient-to-br from-gray-900/70 to-gray-900/50 backdrop-blur-sm border border-red-900/20 rounded-2xl overflow-hidden transition-all duration-300 hover:border-red-600/50 hover:shadow-xl hover:shadow-red-600/5">
                <summary class="font-semibold cursor-pointer text-white p-6 md:p-8 flex items-center justify-between select-none">
                    <span class="text-lg">Apakah ada template gratis?</span>
                    <div class="flex-shrink-0 ml-4 w-10 h-10 rounded-full bg-red-600/10 flex items-center justify-center group-hover:bg-red-600/20 transition-colors">
                        <svg class="w-5 h-5 text-red-600 transition-transform duration-300 group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </summary>
                <div class="px-6 md:px-8 pb-6 md:pb-8 animate-fadeIn">
                    <p class="text-gray-300 leading-relaxed text-lg border-l-2 border-red-600/30 pl-6">
                        Ya, kami menyediakan beberapa template gratis berkualitas untuk membantu Anda memulai. Template gratis memiliki fitur yang sama dengan template berbayar, namun dengan opsi kustomisasi yang lebih terbatas.
                    </p>
                </div>
            </details>
        </div>
    </div>
</section>



<style>
/* Enhanced Animations */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes float {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    50% { transform: translateY(-20px) rotate(180deg); }
}

@keyframes floatDelayed {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    50% { transform: translateY(-15px) rotate(180deg); }
}

@keyframes floatSlow {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
}

@keyframes floatReverse {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(15px); }
}

@keyframes floatFast {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    25% { transform: translateY(-25px) rotate(90deg); }
    50% { transform: translateY(-10px) rotate(180deg); }
    75% { transform: translateY(-20px) rotate(270deg); }
}

@keyframes spinSlow {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

@keyframes pulseSlow {
    0%, 100% { opacity: 0.3; transform: scale(1); }
    50% { opacity: 0.6; transform: scale(1.1); }
}

@keyframes gradientX {
    0%, 100% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
}

.animate-fade-in-up {
    animation: fadeInUp 0.8s ease-out forwards;
    opacity: 0;
}

.animation-delay-200 { animation-delay: 0.2s; }
.animation-delay-400 { animation-delay: 0.4s; }
.animation-delay-600 { animation-delay: 0.6s; }
.animation-delay-800 { animation-delay: 0.8s; }
.animation-delay-1000 { animation-delay: 1.0s; }

.animate-float { animation: float 6s ease-in-out infinite; }
.animate-float-delayed { animation: floatDelayed 8s ease-in-out infinite; }
.animate-float-slow { animation: floatSlow 10s ease-in-out infinite; }
.animate-float-reverse { animation: floatReverse 7s ease-in-out infinite; }
.animate-float-fast { animation: floatFast 4s ease-in-out infinite; }
.animate-spin-slow { animation: spinSlow 20s linear infinite; }
.animate-pulse-slow { animation: pulseSlow 4s ease-in-out infinite; }
.animate-gradient-x { animation: gradientX 3s ease infinite; background-size: 200% 200%; }

/* Original animations */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-fadeIn {
    animation: fadeIn 0.3s ease-out;
}

details summary::-webkit-details-marker {
    display: none;
}

details summary::marker {
    display: none;
}

/* Hide scrollbar for horizontal scroll */
.scrollbar-hide {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
.scrollbar-hide::-webkit-scrollbar {
    display: none;
}

/* Smooth scrolling */
.scroll-smooth {
    scroll-behavior: smooth;
}

/* Scroll-triggered animations */
@keyframes slideInLeft {
    from {
        opacity: 0;
        transform: translateX(-50px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes slideInRight {
    from {
        opacity: 0;
        transform: translateX(50px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes scaleIn {
    from {
        opacity: 0;
        transform: scale(0.8);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

.animate-on-scroll {
    opacity: 0;
    transform: translateY(30px);
    transition: all 0.6s ease-out;
}

.animate-on-scroll.animate {
    opacity: 1;
    transform: translateY(0);
}

.animate-on-scroll-left {
    opacity: 0;
    transform: translateX(-50px);
    transition: all 0.6s ease-out;
}

.animate-on-scroll-left.animate {
    opacity: 1;
    transform: translateX(0);
}

.animate-on-scroll-right {
    opacity: 0;
    transform: translateX(50px);
    transition: all 0.6s ease-out;
}

.animate-on-scroll-right.animate {
    opacity: 1;
    transform: translateX(0);
}

.animate-on-scroll-scale {
    opacity: 0;
    transform: scale(0.8);
    transition: all 0.6s ease-out;
    transition-delay: var(--animation-delay, 0s);
}

.animate-on-scroll-scale.animate {
    opacity: 1;
    transform: scale(1);
}
</style>

<script>
    // Scroll-triggered animations
    function animateOnScroll() {
        const elements = document.querySelectorAll('.animate-on-scroll, .animate-on-scroll-left, .animate-on-scroll-right, .animate-on-scroll-scale');

        elements.forEach(element => {
            const elementTop = element.getBoundingClientRect().top;
            const elementBottom = element.getBoundingClientRect().bottom;
            const windowHeight = window.innerHeight;

            // Set animation delay from data attribute
            const delay = element.getAttribute('data-animation-delay');
            if (delay) {
                element.style.setProperty('--animation-delay', delay + 's');
            }

            // Trigger animation when element is 80% visible
            if (elementTop < windowHeight * 0.8 && elementBottom > 0) {
                element.classList.add('animate');
            }
        });
    }

    // Throttle scroll events for better performance
    let scrollTimeout;
    window.addEventListener('scroll', function() {
        if (!scrollTimeout) {
            scrollTimeout = setTimeout(function() {
                animateOnScroll();
                scrollTimeout = null;
            }, 16); // ~60fps
        }
    });

    // Initial check on page load
    document.addEventListener('DOMContentLoaded', function() {
        animateOnScroll();
    });

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Categories horizontal scroll functionality
    document.addEventListener('DOMContentLoaded', function() {
        const container = document.getElementById('categories-container');
        const leftBtn = document.getElementById('categories-scroll-left');
        const rightBtn = document.getElementById('categories-scroll-right');
        const scrollAmount = 250; // Adjust scroll distance as needed

        if (container && leftBtn && rightBtn) {
            // Show/hide buttons based on scroll position and content overflow
            function updateButtonVisibility() {
                const hasOverflow = container.scrollWidth > container.clientWidth;
                const isAtStart = container.scrollLeft <= 0;
                const isAtEnd = container.scrollLeft >= container.scrollWidth - container.clientWidth - 1;

                // Only show buttons if there's overflow content
                if (hasOverflow) {
                    leftBtn.style.opacity = isAtStart ? '0.5' : '1';
                    rightBtn.style.opacity = isAtEnd ? '0.5' : '1';
                    leftBtn.style.pointerEvents = isAtStart ? 'none' : 'auto';
                    rightBtn.style.pointerEvents = isAtEnd ? 'none' : 'auto';
                } else {
                    leftBtn.style.opacity = '0';
                    rightBtn.style.opacity = '0';
                }
            }

            // Scroll left
            leftBtn.addEventListener('click', function() {
                container.scrollBy({
                    left: -scrollAmount,
                    behavior: 'smooth'
                });
            });

            // Scroll right
            rightBtn.addEventListener('click', function() {
                container.scrollBy({
                    left: scrollAmount,
                    behavior: 'smooth'
                });
            });

            // Update button visibility on scroll
            container.addEventListener('scroll', updateButtonVisibility);

            // Initial button visibility check
            updateButtonVisibility();

            // Show buttons on hover over the container area
            const categoriesWrapper = container.parentElement;
            let hoverTimeout;

            categoriesWrapper.addEventListener('mouseenter', function() {
                clearTimeout(hoverTimeout);
                updateButtonVisibility();
            });

            categoriesWrapper.addEventListener('mouseleave', function() {
                hoverTimeout = setTimeout(() => {
                    leftBtn.style.opacity = '0';
                    rightBtn.style.opacity = '0';
                }, 200);
            });

            // Handle window resize
            window.addEventListener('resize', updateButtonVisibility);
        }
    });
</script>
@endsection