<!-- resources/views/orders/index.blade.php -->
@extends('layouts.app')

@section('title', 'Pesanan Saya - GoLanding')

@section('content')
<section class="py-20">
    <div class="container mx-auto px-4">
        <div class="max-w-6xl mx-auto">
            <h1 class="text-4xl font-bold mb-8 text-white">Pesanan Saya</h1>

            @if($orders->isEmpty())
            <div class="bg-gray-900/50 border border-red-900/20 rounded-lg p-12 text-center">
                <svg class="w-24 h-24 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <h3 class="text-2xl font-bold mb-2 text-white">Belum Ada Pesanan</h3>
                <p class="text-gray-400 mb-6">Anda belum memiliki riwayat pesanan</p>
                <a href="{{ route('home') }}" class="inline-block bg-red-600 hover:bg-red-700 text-white px-8 py-3 rounded-lg transition">
                    Mulai Belanja
                </a>
            </div>
            @else
            <div class="space-y-4">
                @foreach($orders as $order)
                <div class="bg-gray-900/50 border border-red-900/20 rounded-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="font-bold text-lg">{{ $order->order_number }}</h3>
                            <p class="text-gray-400 text-sm">{{ $order->created_at->format('d M Y, H:i') }}</p>
                        </div>
                        <div>
                            @if($order->status === 'pending')
                                <span class="bg-yellow-600/20 text-yellow-400 px-4 py-2 rounded-full text-sm border border-yellow-600/30">
                                    Menunggu Pembayaran
                                </span>
                            @elseif($order->status === 'paid')
                                <span class="bg-blue-600/20 text-blue-400 px-4 py-2 rounded-full text-sm border border-blue-600/30">
                                    Pembayaran Selesai
                                </span>
                            @elseif($order->status === 'completed')
                                <span class="bg-green-600/20 text-green-400 px-4 py-2 rounded-full text-sm border border-green-600/30">
                                    Selesai
                                </span>
                            @else
                                <span class="bg-red-600/20 text-red-400 px-4 py-2 rounded-full text-sm border border-red-600/30">
                                    Dibatalkan
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="border-t border-red-900/20 pt-4 mb-4">
                        <div class="space-y-3">
                            @foreach($order->items as $item)
                            <div class="flex items-center space-x-4">
                                <div class="aspect-video w-20 bg-gray-800 rounded-lg overflow-hidden flex-shrink-0">
                                    <img src="{{ \App\Helpers\ImageHelper::getImageSrc($item->product->image) }}" 
                                        alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-semibold">{{ $item->product->name }}</h4>
                                    <p class="text-sm text-gray-400">Qty: {{ $item->quantity }} × Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                                </div>
                                <span class="text-red-600 font-bold">
                                    Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                                </span>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="border-t border-red-900/20 pt-4 flex items-center justify-between">
                        <div>
                            <span class="text-gray-400">Total:</span>
                            <span class="text-red-600 font-bold text-2xl ml-2">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                        </div>
                        <a href="{{ route('orders.show', $order->id) }}" 
                            class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-lg transition">
                            Lihat Detail
                        </a>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $orders->links() }}
            </div>
            @endif
        </div>
    </div>
</section>
@endsection

