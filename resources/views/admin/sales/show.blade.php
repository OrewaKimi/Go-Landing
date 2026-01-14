<!-- ================================== -->
<!-- resources/views/admin/sales/show.blade.php -->
<!-- ================================== -->
@extends('admin.layouts.app')

@section('title', 'Detail Pesanan - Admin Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
        <div class="flex items-center space-x-4">
            <a href="{{ route('admin.sales.index') }}" class="p-2 text-gray-400 hover:text-white hover:bg-gray-800 rounded-lg transition">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-white">Detail Pesanan</h1>
                <p class="text-gray-400 mt-1">#{{ $order->order_number }}</p>
            </div>
        </div>
        @if(in_array($order->status, ['pending', 'paid']))
        <span class="px-4 py-2 bg-yellow-600/20 text-yellow-400 rounded-full text-sm border border-yellow-600/30 font-semibold">
            <i class="fas fa-exclamation-circle mr-2"></i>Action Required
        </span>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Order Details -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Order Info -->
            <div class="bg-[#1a1a1a] rounded-lg p-6 border border-gray-800">
                <h2 class="text-xl font-bold text-white mb-6">Informasi Pesanan</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="text-sm text-gray-400 mb-1">Nomor Pesanan</h3>
                        <p class="font-bold text-lg text-white">{{ $order->order_number }}</p>
                    </div>
                    <div>
                        <h3 class="text-sm text-gray-400 mb-1">Status</h3>
                        @if($order->status === 'completed')
                            <span class="px-3 py-1 bg-green-600/20 text-green-400 rounded-full text-sm">Completed</span>
                        @elseif($order->status === 'pending')
                            <span class="px-3 py-1 bg-yellow-600/20 text-yellow-400 rounded-full text-sm">Pending</span>
                        @elseif($order->status === 'paid')
                            <span class="px-3 py-1 bg-blue-600/20 text-blue-400 rounded-full text-sm">Paid</span>
                        @elseif($order->status === 'processing')
                            <span class="px-3 py-1 bg-indigo-600/20 text-indigo-400 rounded-full text-sm">Processing</span>
                        @elseif($order->status === 'cancelled')
                            <span class="px-3 py-1 bg-red-600/20 text-red-400 rounded-full text-sm">Cancelled</span>
                        @else
                            <span class="px-3 py-1 bg-gray-600/20 text-gray-400 rounded-full text-sm">{{ ucfirst($order->status) }}</span>
                        @endif
                    </div>
                    <div>
                        <h3 class="text-sm text-gray-400 mb-1">Tanggal Pesanan</h3>
                        <p class="font-semibold text-white">{{ $order->created_at->format('d F Y, H:i') }}</p>
                    </div>
                    <div>
                        <h3 class="text-sm text-gray-400 mb-1">Metode Pembayaran</h3>
                        <p class="font-semibold text-white">{{ ucfirst(str_replace('_', ' ', $order->payment_method ?? 'N/A')) }}</p>
                    </div>
                </div>
            </div>

            <!-- Order Items -->
            <div class="bg-[#1a1a1a] rounded-lg p-6 border border-gray-800">
                <h2 class="text-xl font-bold text-white mb-6">Item Pesanan</h2>
                <div class="space-y-4">
                    @foreach($order->items as $item)
                    <div class="flex items-center space-x-4 p-4 bg-[#0a0a0a] rounded-lg">
                        <div class="aspect-video w-20 bg-gray-800 rounded-lg overflow-hidden flex-shrink-0">
                            <img src="{{ \App\Helpers\ImageHelper::getImageSrc($item->product->image ?? null) }}"
                                alt="{{ $item->product_name }}" class="w-full h-full object-cover">
                        </div>
                        <div class="flex-1">
                            <h3 class="font-bold text-lg text-white mb-1">{{ $item->product_name }}</h3>
                            <p class="text-gray-400 text-sm">
                                Jumlah: {{ $item->quantity }} × Rp {{ number_format($item->price, 0, ',', '.') }}
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="text-green-400 font-bold text-xl">
                                Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Customer Info -->
            <div class="bg-[#1a1a1a] rounded-lg p-6 border border-gray-800">
                <h2 class="text-xl font-bold text-white mb-6">Informasi Customer</h2>
                <div class="space-y-4">
                    <div>
                        <h3 class="text-sm text-gray-400 mb-1">Nama</h3>
                        <p class="font-semibold text-white">{{ $order->customer_name }}</p>
                    </div>
                    <div>
                        <h3 class="text-sm text-gray-400 mb-1">Email</h3>
                        <p class="font-semibold text-white">{{ $order->customer_email }}</p>
                    </div>
                    @if($order->customer_phone)
                    <div>
                        <h3 class="text-sm text-gray-400 mb-1">Telepon</h3>
                        <p class="font-semibold text-white">{{ $order->customer_phone }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Order Summary -->
            <div class="bg-[#1a1a1a] rounded-lg p-6 border border-gray-800">
                <h2 class="text-xl font-bold text-white mb-6">Ringkasan</h2>
                <div class="space-y-3">
                    <div class="flex justify-between text-gray-400">
                        <span>Subtotal</span>
                        <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                    </div>
                    @if($order->discount > 0)
                    <div class="flex justify-between text-gray-400">
                        <span>Diskon</span>
                        <span>-Rp {{ number_format($order->discount, 0, ',', '.') }}</span>
                    </div>
                    @endif
                    @if($order->tax > 0)
                    <div class="flex justify-between text-gray-400">
                        <span>Pajak</span>
                        <span>Rp {{ number_format($order->tax, 0, ',', '.') }}</span>
                    </div>
                    @endif
                    <div class="border-t border-gray-800 pt-3 flex justify-between text-xl font-bold">
                        <span class="text-white">Total</span>
                        <span class="text-green-400">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            @if(in_array($order->status, ['pending', 'paid']))
            <div class="bg-[#1a1a1a] rounded-lg p-6 border border-gray-800">
                <h2 class="text-xl font-bold text-white mb-6">Aksi</h2>
                <div class="space-y-3">
                    <form action="{{ route('admin.sales.update-status', $order) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Ubah Status</label>
                            <select name="status" class="w-full bg-[#0a0a0a] border border-gray-800 rounded-lg px-4 py-2 text-white focus:outline-none focus:border-red-600">
                                <option value="paid" {{ $order->status === 'paid' ? 'selected' : '' }}>Paid</option>
                                <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Processing</option>
                                <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>
                        <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-2 px-4 rounded-lg transition mt-3">
                            Update Status
                        </button>
                    </form>
                </div>
            </div>
            @endif

            <!-- Notes -->
            @if($order->notes)
            <div class="bg-[#1a1a1a] rounded-lg p-6 border border-gray-800">
                <h2 class="text-xl font-bold text-white mb-4">Catatan</h2>
                <p class="text-gray-400">{{ $order->notes }}</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection