<!-- resources/views/cart/index.blade.php -->
@extends('layouts.app')

@section('title', 'Keranjang Belanja - GoLanding')

@section('content')
<section class="py-12 md:py-20">
    <div class="container mx-auto px-4">
        <div class="max-w-7xl mx-auto">
            <!-- Header -->
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-8">
                <div>
                    <h1 class="text-3xl md:text-4xl font-bold text-white mb-1">Keranjang Belanja</h1>
                    @if($carts->isNotEmpty())
                    <p class="text-gray-400 text-sm">{{ $carts->count() }} produk dalam keranjang</p>
                    @endif
                </div>
                
                @if($carts->isNotEmpty())
                <form action="{{ route('cart.clear') }}" method="POST" onsubmit="return confirm('Yakin ingin mengosongkan keranjang?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="flex items-center gap-2 px-4 py-2 text-red-500 hover:text-red-400 hover:bg-red-500/10 rounded-lg transition-all duration-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        <span class="text-sm font-medium">Kosongkan Keranjang</span>
                    </button>
                </form>
                @endif
            </div>

            @if($carts->isEmpty())
            <!-- Empty State -->
            <div class="bg-gray-900/30 backdrop-blur-sm border border-gray-800 rounded-2xl p-16 text-center">
                <div class="max-w-md mx-auto">
                    <div class="w-20 h-20 mx-auto mb-6 rounded-full bg-gray-800/50 flex items-center justify-center">
                        <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-3">Keranjang Kosong</h3>
                    <p class="text-gray-400 mb-8">Belum ada produk di keranjang belanja Anda</p>
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2 bg-red-600 hover:bg-red-700 text-white font-medium px-8 py-3 rounded-lg transition-all duration-200 hover:shadow-lg hover:shadow-red-600/20">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        Mulai Belanja
                    </a>
                </div>
            </div>
            @else
            <!-- Cart Content -->
            <div class="grid lg:grid-cols-3 gap-6 lg:gap-8">
                <!-- Cart Items -->
                <div class="lg:col-span-2 space-y-3">
                    @foreach($carts as $cart)
                        @if(!$cart->product)
                            @continue
                        @endif

                        <div class="bg-gray-900/30 backdrop-blur-sm border border-gray-800 hover:border-gray-700 rounded-xl p-4 md:p-6 transition-all duration-200 group">
                            <div class="flex gap-4">
                                <!-- Checkbox -->
                                <div class="flex items-start pt-1">
                                    <input type="checkbox" checked class="w-5 h-5 text-red-600 bg-gray-800 border-gray-700 rounded focus:ring-2 focus:ring-red-600 focus:ring-offset-0 cursor-pointer transition-all">
                                </div>
                                
                                <!-- Product Image -->
                                <div class="w-24 h-20 md:w-32 md:h-24 bg-gray-800 rounded-lg overflow-hidden flex-shrink-0 group-hover:shadow-lg transition-shadow duration-200">
                                    <img 
                                        src="{{ \App\Helpers\ImageHelper::getImageSrc($cart->product->image) }}" 
                                        alt="{{ $cart->product->name ?? 'Product' }}" 
                                        class="w-full h-full object-cover">
                                </div>
                                
                                <!-- Product Info -->
                                <div class="flex-1 min-w-0">
                                    <div class="flex justify-between items-start gap-2 mb-2">
                                        <div class="flex-1">
                                            <h3 class="font-bold text-base md:text-lg text-white mb-1 line-clamp-1">{{ $cart->product->name ?? 'Produk tidak tersedia' }}</h3>
                                            <span class="inline-block text-xs text-red-500 bg-red-500/10 px-2 py-1 rounded">{{ $cart->product->category ?? '-' }}</span>
                                        </div>
                                        
                                        <!-- Delete Button -->
                                        <form action="{{ route('cart.remove', $cart->id) }}" method="POST" onsubmit="return confirm('Hapus produk ini dari keranjang?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-gray-400 hover:text-red-500 p-1.5 hover:bg-red-500/10 rounded-lg transition-all duration-200">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                    
                                    <!-- Price & Quantity -->
                                    <div class="flex flex-col sm:flex-row sm:items-center gap-3 mt-4">
                                        <span class="text-red-600 font-bold text-xl">
                                            @if($cart->product)
                                                Rp {{ number_format($cart->product->final_price, 0, ',', '.') }}
                                            @else
                                                -
                                            @endif
                                        </span>
                                        
                                        <!-- Quantity Controls -->
                                        <div class="flex items-center gap-2 bg-gray-800/50 rounded-lg px-3 py-2 w-fit">
                                            <form action="{{ route('cart.update', $cart->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="quantity" value="{{ $cart->quantity - 1 }}">
                                                <button type="submit" class="text-red-500 hover:text-red-400 disabled:opacity-30 disabled:cursor-not-allowed transition-all" 
                                                    @if($cart->quantity <= 1) disabled @endif>
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                                                    </svg>
                                                </button>
                                            </form>
                                            
                                            <span class="w-10 text-center font-medium text-white">{{ $cart->quantity }}</span>
                                            
                                            <form action="{{ route('cart.update', $cart->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="quantity" value="{{ $cart->quantity + 1 }}">
                                                <button type="submit" class="text-red-500 hover:text-red-400 transition-all">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Order Summary -->
                <div class="lg:col-span-1">
                    <div class="bg-gray-900/30 backdrop-blur-sm border border-gray-800 rounded-xl p-6 sticky top-24">
                        <h3 class="text-xl font-bold text-white mb-6">Ringkasan Belanja</h3>
                        
                        <div class="space-y-4 mb-6">
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-gray-400">Subtotal ({{ $carts->count() }} produk)</span>
                                <span class="text-white font-medium">Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-gray-400">Diskon</span>
                                <span class="text-gray-400">-</span>
                            </div>
                            
                            <div class="border-t border-gray-800 pt-4">
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-lg font-bold text-white">Total</span>
                                    <span class="text-2xl font-bold text-red-600">Rp {{ number_format($total, 0, ',', '.') }}</span>
                                </div>
                                <p class="text-xs text-gray-400">Belum termasuk ongkir</p>
                            </div>
                        </div>
                        
                        <a href="{{ route('cart.checkout') }}" class="block w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-3.5 rounded-lg transition-all duration-200 text-center hover:shadow-lg hover:shadow-red-600/20 active:scale-95">
                            Lanjut ke Checkout
                        </a>
                        
                        <a href="{{ route('home') }}" class="block w-full text-center text-gray-400 hover:text-white text-sm font-medium py-3 transition-colors">
                            Lanjut Belanja
                        </a>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</section>
@endsection