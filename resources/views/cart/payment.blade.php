@extends('layouts.app')

@section('title', 'Pilih Metode Pembayaran - GoLanding')

@section('content')
<section class="py-20">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-8">
                <h1 class="text-4xl font-bold text-white mb-4">Pilih Metode Pembayaran</h1>
                <p class="text-gray-400">Pilih metode pembayaran yang Anda inginkan untuk menyelesaikan pesanan</p>
            </div>

            <!-- Order Summary -->
            <div class="bg-gray-900/50 border border-red-900/20 rounded-lg p-6 mb-8">
                <h3 class="text-xl font-bold mb-4 text-white">Ringkasan Pesanan</h3>

                <div class="space-y-3 mb-4">
                    @foreach($carts as $cart)
                        @if(!$cart->product)
                            @continue
                        @endif
                        <div class="flex justify-between items-center py-2 border-b border-gray-700/50">
                            <div>
                                <h4 class="font-semibold text-white">{{ $cart->product->name }}</h4>
                                <p class="text-gray-400 text-sm">Jumlah: {{ $cart->quantity }}</p>
                            </div>
                            <span class="text-red-600 font-bold">Rp {{ number_format($cart->subtotal, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="border-t border-red-900/20 pt-4">
                    <div class="flex justify-between text-xl font-bold">
                        <span class="text-white">Total Pembayaran</span>
                        <span class="text-red-600">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- Payment Methods -->
            <form id="payment-form" action="{{ route('cart.process-payment') }}" method="POST">
                @csrf
                <input type="hidden" name="payment_method" id="payment_method_input">
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Transfer Bank -->
                <div class="bg-gray-900/50 border border-red-900/20 rounded-lg p-6 hover:border-red-600/50 transition cursor-pointer payment-method" data-method="bank_transfer">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-blue-600/20 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold mb-2 text-white">Transfer Bank</h3>
                        <p class="text-gray-400 text-sm mb-4">Transfer langsung ke rekening bank</p>
                        <div class="text-xs text-gray-500">
                            <p>BCA: 1234567890</p>
                            <p>Mandiri: 0987654321</p>
                            <p>BNI: 1122334455</p>
                        </div>
                    </div>
                </div>

                <!-- E-Wallet -->
                <div class="bg-gray-900/50 border border-red-900/20 rounded-lg p-6 hover:border-red-600/50 transition cursor-pointer payment-method" data-method="e_wallet">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-green-600/20 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold mb-2 text-white">E-Wallet</h3>
                        <p class="text-gray-400 text-sm mb-4">DANA, OVO, GoPay, LinkAja</p>
                        <div class="text-xs text-gray-500">
                            <p>Instant transfer</p>
                            <p>Biaya admin: Rp 2.500</p>
                        </div>
                    </div>
                </div>

                <!-- Credit Card -->
                <div class="bg-gray-900/50 border border-red-900/20 rounded-lg p-6 hover:border-red-600/50 transition cursor-pointer payment-method" data-method="credit_card">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-purple-600/20 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold mb-2 text-white">Kartu Kredit</h3>
                        <p class="text-gray-400 text-sm mb-4">Visa, Mastercard, JCB</p>
                        <div class="text-xs text-gray-500">
                            <p>Cicilan 0% hingga 12 bulan</p>
                            <p>Biaya admin: 2.9%</p>
                        </div>
                    </div>
                </div>

                <!-- QRIS -->
                <div class="bg-gray-900/50 border border-red-900/20 rounded-lg p-6 hover:border-red-600/50 transition cursor-pointer payment-method" data-method="qris">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-orange-600/20 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M12 15h4.01M12 21h4.01M12 18h4.01M12 9h4.01M12 6h4.01" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold mb-2 text-white">QRIS</h3>
                        <p class="text-gray-400 text-sm mb-4">Scan QR untuk bayar</p>
                        <div class="text-xs text-gray-500">
                            <p>Semua bank & e-wallet</p>
                            <p>Biaya admin: Rp 500</p>
                        </div>
                    </div>
                </div>

                <!-- Virtual Account -->
                <div class="bg-gray-900/50 border border-red-900/20 rounded-lg p-6 hover:border-red-600/50 transition cursor-pointer payment-method" data-method="virtual_account">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-indigo-600/20 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold mb-2 text-white">Virtual Account</h3>
                        <p class="text-gray-400 text-sm mb-4">VA BCA, Mandiri, BNI</p>
                        <div class="text-xs text-gray-500">
                            <p>24 jam aktif</p>
                            <p>Biaya admin: Rp 4.000</p>
                        </div>
                    </div>
                </div>

                <!-- COD -->
                <div class="bg-gray-900/50 border border-red-900/20 rounded-lg p-6 hover:border-red-600/50 transition cursor-pointer payment-method" data-method="cod">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-yellow-600/20 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold mb-2 text-white">Bayar di Tempat</h3>
                        <p class="text-gray-400 text-sm mb-4">Cash on Delivery</p>
                        <div class="text-xs text-gray-500">
                            <p>Biaya tambahan: Rp 10.000</p>
                            <p>Hanya area tertentu</p>
                        </div>
                    </div>
                </div>
                </div>
            </form>

            <!-- Back Button -->
            <div class="text-center mt-8">
                <a href="{{ route('cart.index') }}" class="inline-flex items-center text-gray-400 hover:text-white transition">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    Kembali ke Keranjang
                </a>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const paymentMethods = document.querySelectorAll('.payment-method');
    const paymentForm = document.getElementById('payment-form');
    const paymentMethodInput = document.getElementById('payment_method_input');

    paymentMethods.forEach(method => {
        method.addEventListener('click', function() {
            const paymentMethod = this.dataset.method;

            // Remove selected class from all methods
            paymentMethods.forEach(m => m.classList.remove('border-red-600', 'bg-red-900/20'));
            paymentMethods.forEach(m => m.classList.add('border-red-900/20'));

            // Add selected class to clicked method
            this.classList.remove('border-red-900/20');
            this.classList.add('border-red-600', 'bg-red-900/20');

            // Set the payment method value and submit the form
            paymentMethodInput.value = paymentMethod;
            paymentForm.submit();
        });
    });
});
</script>
@endsection