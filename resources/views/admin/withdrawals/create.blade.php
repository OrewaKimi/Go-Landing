<!-- ================================== -->
<!-- resources/views/admin/withdrawals/create.blade.php -->
<!-- ================================== -->
@extends('admin.layouts.app')

@section('title', 'Ajukan Penarikan - Admin Dashboard')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center space-x-4 mb-6">
        <a href="{{ route('admin.withdrawals.index') }}" class="text-gray-400 hover:text-white">
            <i class="fas fa-arrow-left"></i>
        </a>
        <div>
            <h1 class="text-3xl font-bold text-white">Ajukan Penarikan Dana</h1>
            <p class="text-gray-400 mt-1">Tarik dana dari pendapatan Anda</p>
        </div>
    </div>

    <!-- Balance Info -->
    <div class="bg-[#1a1a1a] rounded-lg p-6 border border-gray-800">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-semibold text-white mb-1">Saldo Tersedia</h3>
                <p class="text-gray-400 text-sm">Dana yang dapat ditarik saat ini</p>
            </div>
            <div class="text-right">
                @if ($availableBalance >= 50000)
                    <p class="text-3xl font-bold text-green-400">Rp {{ number_format($availableBalance, 0, ',', '.') }}</p>
                    <p class="text-gray-400 text-sm">Minimal: Rp 50.000</p>
                @else
                    <p class="text-3xl font-bold text-red-400">Rp {{ number_format($availableBalance, 0, ',', '.') }}</p>
                    <p class="text-red-400 text-sm">Tidak cukup untuk penarikan (minimal Rp 50.000)</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Withdrawal Form -->
    <div class="bg-[#1a1a1a] rounded-lg p-6 border border-gray-800">
        @if ($errors->any())
            <div class="mb-6 bg-red-600/10 border border-red-600/30 rounded-lg p-4">
                <p class="text-red-400 font-semibold mb-2">Terjadi kesalahan:</p>
                <ul class="text-red-400 text-sm space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.withdrawals.store') }}" method="POST">
            @csrf

            <!-- Amount -->
            <div class="mb-6">
                <label for="amount" class="block text-sm font-medium text-gray-400 mb-2">
                    Jumlah Penarikan <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">Rp</span>
                    <input type="number" id="amount" name="amount"
                           value="{{ old('amount') }}"
                           min="50000"
                           max="{{ $availableBalance }}"
                           class="w-full bg-[#0a0a0a] border border-gray-800 rounded-lg pl-12 pr-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-red-600"
                           placeholder="0"
                           required>
                </div>
                @error('amount')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-sm text-gray-400">Minimal penarikan Rp 50.000</p>
            </div>

            <!-- Payment Method -->
            <div class="mb-6">
                <label for="method" class="block text-sm font-medium text-gray-400 mb-2">
                    Metode Penarikan <span class="text-red-500">*</span>
                </label>
                <select id="method" name="method"
                        class="w-full bg-[#0a0a0a] border border-gray-800 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-red-600"
                        required>
                    <option value="">Pilih metode penarikan</option>
                    <option value="bank_transfer" {{ old('method') === 'bank_transfer' ? 'selected' : '' }}>Transfer Bank</option>
                    <option value="e_wallet" {{ old('method') === 'e_wallet' ? 'selected' : '' }}>E-Wallet</option>
                </select>
                @error('method')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Bank Transfer Fields -->
            <div id="bank-fields" class="space-y-4" style="display: none;">
                <div>
                    <label for="bank_name" class="block text-sm font-medium text-gray-400 mb-2">
                        Nama Bank <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="bank_name" name="bank_name"
                           value="{{ old('bank_name') }}"
                           class="w-full bg-[#0a0a0a] border border-gray-800 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-red-600"
                           placeholder="Contoh: BCA, Mandiri, BNI">
                    @error('bank_name')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="account_number" class="block text-sm font-medium text-gray-400 mb-2">
                        Nomor Rekening <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="account_number" name="account_number"
                           value="{{ old('account_number') }}"
                           class="w-full bg-[#0a0a0a] border border-gray-800 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-red-600"
                           placeholder="1234567890">
                    @error('account_number')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="account_holder" class="block text-sm font-medium text-gray-400 mb-2">
                        Nama Pemilik Rekening <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="account_holder" name="account_holder"
                           value="{{ old('account_holder') }}"
                           class="w-full bg-[#0a0a0a] border border-gray-800 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-red-600"
                           placeholder="Nama lengkap pemilik rekening">
                    @error('account_holder')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- E-Wallet Fields -->
            <div id="ewallet-fields" class="space-y-4" style="display: none;">
                <div>
                    <label for="e_wallet_type" class="block text-sm font-medium text-gray-400 mb-2">
                        Tipe E-Wallet <span class="text-red-500">*</span>
                    </label>
                    <select id="e_wallet_type" name="e_wallet_type"
                            class="w-full bg-[#0a0a0a] border border-gray-800 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-red-600">
                        <option value="">Pilih e-wallet</option>
                        <option value="dana" {{ old('e_wallet_type') === 'dana' ? 'selected' : '' }}>DANA</option>
                        <option value="ovo" {{ old('e_wallet_type') === 'ovo' ? 'selected' : '' }}>OVO</option>
                        <option value="gopay" {{ old('e_wallet_type') === 'gopay' ? 'selected' : '' }}>GoPay</option>
                        <option value="linkaja" {{ old('e_wallet_type') === 'linkaja' ? 'selected' : '' }}>LinkAja</option>
                    </select>
                    @error('e_wallet_type')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="e_wallet_number" class="block text-sm font-medium text-gray-400 mb-2">
                        Nomor E-Wallet <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="e_wallet_number" name="e_wallet_number"
                           value="{{ old('e_wallet_number') }}"
                           class="w-full bg-[#0a0a0a] border border-gray-800 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-red-600"
                           placeholder="081234567890">
                    @error('e_wallet_number')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex space-x-4 pt-6">
                @if ($availableBalance >= 50000)
                    <button type="submit" class="flex-1 bg-red-600 hover:bg-red-700 text-white font-semibold py-3 px-6 rounded-lg transition">
                        <i class="fas fa-paper-plane mr-2"></i>Ajukan Penarikan
                    </button>
                @else
                    <button type="submit" disabled class="flex-1 bg-gray-600 text-gray-400 font-semibold py-3 px-6 rounded-lg cursor-not-allowed">
                        <i class="fas fa-paper-plane mr-2"></i>Saldo Tidak Cukup
                    </button>
                @endif
                <a href="{{ route('admin.withdrawals.index') }}"
                   class="bg-gray-600 hover:bg-gray-700 text-white font-semibold py-3 px-6 rounded-lg transition">
                    Batal
                </a>
            </div>
        </form>
    </div>

    <!-- Information -->
    <div class="bg-yellow-600/10 border border-yellow-600/30 rounded-lg p-6">
        <div class="flex items-start space-x-4">
            <div class="bg-yellow-600/20 p-3 rounded-lg">
                <i class="fas fa-exclamation-triangle text-yellow-600 text-xl"></i>
            </div>
            <div>
                <h3 class="font-bold text-lg text-yellow-400 mb-2">Penting!</h3>
                <ul class="text-gray-300 space-y-1 text-sm">
                    <li>• Pastikan data rekening/e-wallet sudah benar</li>
                    <li>• Biaya admin sebesar Rp 2.500 akan dipotong dari jumlah penarikan</li>
                    <li>• Proses verifikasi membutuhkan waktu 1-3 hari kerja</li>
                    <li>• Dana akan dikirim ke rekening yang terdaftar</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const methodSelect = document.getElementById('method');
    const bankFields = document.getElementById('bank-fields');
    const ewalletFields = document.getElementById('ewallet-fields');
    const form = document.querySelector('form');

    function toggleFields() {
        const method = methodSelect.value;

        if (method === 'bank_transfer') {
            bankFields.style.display = 'block';
            ewalletFields.style.display = 'none';
            document.getElementById('bank_name').required = true;
            document.getElementById('account_number').required = true;
            document.getElementById('account_holder').required = true;
            document.getElementById('e_wallet_type').required = false;
            document.getElementById('e_wallet_number').required = false;
        } else if (method === 'e_wallet') {
            bankFields.style.display = 'none';
            ewalletFields.style.display = 'block';
            document.getElementById('bank_name').required = false;
            document.getElementById('account_number').required = false;
            document.getElementById('account_holder').required = false;
            document.getElementById('e_wallet_type').required = true;
            document.getElementById('e_wallet_number').required = true;
        } else {
            bankFields.style.display = 'none';
            ewalletFields.style.display = 'none';
            document.getElementById('bank_name').required = false;
            document.getElementById('account_number').required = false;
            document.getElementById('account_holder').required = false;
            document.getElementById('e_wallet_type').required = false;
            document.getElementById('e_wallet_number').required = false;
        }
    }

    methodSelect.addEventListener('change', toggleFields);
    toggleFields();

    form.addEventListener('submit', function(e) {
        const amount = document.getElementById('amount').value;
        if (!amount || amount < 50000) {
            e.preventDefault();
            alert('Jumlah penarikan minimal Rp 50.000');
            return false;
        }
    });
});
</script>
@endsection