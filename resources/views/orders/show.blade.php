<!-- resources/views/orders/show.blade.php -->
@extends('layouts.app')

@section('title', 'Detail Pesanan - GoLanding')

@section('content')
<section class="py-20">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            <div class="flex items-center space-x-4 mb-8">
                <a href="{{ route('orders.index') }}" class="text-gray-400 hover:text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>
                <h1 class="text-4xl font-bold text-white">Detail Pesanan</h1>
            </div>

            <!-- Order Info -->
            <div class="bg-gray-900/50 border border-red-900/20 rounded-lg p-6 mb-6">
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="text-sm text-gray-400 mb-1">Nomor Pesanan</h3>
                        <p class="font-bold text-lg">{{ $order->order_number }}</p>
                    </div>
                    <div>
                        <h3 class="text-sm text-gray-400 mb-1">Status</h3>
                        @if($order->status === 'pending')
                            <span class="bg-yellow-600/20 text-yellow-400 px-4 py-2 rounded-full text-sm border border-yellow-600/30 inline-block">
                                Menunggu Pembayaran
                            </span>
                        @elseif($order->status === 'paid')
                            <span class="bg-blue-600/20 text-blue-400 px-4 py-2 rounded-full text-sm border border-blue-600/30 inline-block">
                                Pembayaran Selesai
                            </span>
                        @elseif($order->status === 'completed')
                            <span class="bg-green-600/20 text-green-400 px-4 py-2 rounded-full text-sm border border-green-600/30 inline-block">
                                Selesai
                            </span>
                        @else
                            <span class="bg-red-600/20 text-red-400 px-4 py-2 rounded-full text-sm border border-red-600/30 inline-block">
                                Dibatalkan
                            </span>
                        @endif
                    </div>
                    <div>
                        <h3 class="text-sm text-gray-400 mb-1">Tanggal Pesanan</h3>
                        <p class="font-semibold">{{ $order->created_at->format('d F Y, H:i') }}</p>
                    </div>
                    <div>
                        <h3 class="text-sm text-gray-400 mb-1">Total Pembayaran</h3>
                        <p class="font-bold text-2xl text-red-600">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>

            <!-- Order Items -->
            <div class="bg-gray-900/50 border border-red-900/20 rounded-lg p-6 mb-6">
                <h2 class="text-2xl font-bold mb-6 text-white">Item Pesanan</h2>
                <div class="space-y-4">
                    @foreach($order->items as $item)
                    <div class="flex items-center space-x-4 p-4 bg-gray-800/30 rounded-lg">
                        <div class="aspect-video w-24 bg-gray-800 rounded-lg overflow-hidden flex-shrink-0">
                            <img src="{{ \App\Helpers\ImageHelper::getImageSrc($item->product->image) }}"
                                alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                        </div>
                        <div class="flex-1">
                            <h3 class="font-bold text-lg mb-1">{{ $item->product->name }}</h3>
                            <p class="text-red-600 text-sm">{{ $item->product->category }}</p>
                            <p class="text-gray-400 text-sm mt-2">
                                Jumlah: {{ $item->quantity }} × Rp {{ number_format($item->price, 0, ',', '.') }}
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="text-red-600 font-bold text-xl">
                                Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Payment Info -->
            @if($order->status === 'pending')
            <div class="bg-yellow-600/10 border border-yellow-600/30 rounded-lg p-6 mb-6">
                <h3 class="font-bold text-lg mb-4 text-yellow-400">Menunggu Pembayaran</h3>
                <p class="text-gray-300 mb-4">Silakan lakukan pembayaran untuk menyelesaikan pesanan Anda.</p>
                <button id="pay-button" class="bg-yellow-600 hover:bg-yellow-700 text-white px-6 py-3 rounded-lg transition">
                    Bayar Sekarang
                </button>
            </div>
            @endif

            <!-- Action Buttons -->
            <div class="flex gap-4">
                <button class="flex-1 bg-gray-800 hover:bg-gray-700 text-white py-3 rounded-lg transition">
                    Cetak Invoice
                </button>
                <a href="{{ route('home') }}" class="flex-1 bg-red-600 hover:bg-red-700 text-white py-3 rounded-lg transition text-center">
                    Belanja Lagi
                </a>
            </div>
        </div>
    </div>
</section>
@endsection

@if($order->status === 'pending' && $order->snap_token)
@push('scripts')
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
<script type="text/javascript">
    const payButton = document.getElementById('pay-button');
    payButton.addEventListener('click', function () {
        window.snap.pay('{{ $order->snap_token }}', {
            onSuccess: function (result) {
                /* You may add your own implementation here */
                window.location.href = "{{ route('orders.payment-success') }}?order_id=" + result.order_id;
            },
            onPending: function (result) {
                /* You may add your own implementation here */
                window.location.href = "{{ route('orders.payment-success') }}?order_id=" + result.order_id;
            },
            onError: function (result) {
                /* You may add your own implementation here */
                alert("pembayaran gagal!");
                console.log(result);
            },
            onClose: function () {
                /* You may add your own implementation here */
                alert('anda menutup popup tanpa menyelesaikan pembayaran');
            }
        });
    });
</script>
@endpush
@endif