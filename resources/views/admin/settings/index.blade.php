<!-- ================================== -->
<!-- resources/views/admin/settings/index.blade.php -->
<!-- ================================== -->
@extends('admin.layouts.app')

@section('title', 'Settings - Admin Dashboard')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white">Pengaturan</h1>
        <p class="text-gray-400 mt-1">Kelola pengaturan akun, toko, dan preferensi Anda</p>
    </div>

    <!-- Settings Tabs -->
    <div class="bg-[#1a1a1a] rounded-lg border border-gray-800 overflow-hidden">
        <!-- Tab Navigation -->
        <div class="border-b border-gray-800 bg-[#0a0a0a]">
            <nav class="flex overflow-x-auto">
                <button onclick="showTab('profile')" class="tab-button active px-6 py-4 text-white border-b-2 border-red-600 font-semibold whitespace-nowrap hover:bg-gray-800/50 transition">
                    <i class="fas fa-user mr-2"></i>Profile
                </button>
                <button onclick="showTab('password')" class="tab-button px-6 py-4 text-gray-400 hover:text-white hover:bg-gray-800/50 transition whitespace-nowrap font-medium">
                    <i class="fas fa-lock mr-2"></i>Password
                </button>
                <button onclick="showTab('store')" class="tab-button px-6 py-4 text-gray-400 hover:text-white hover:bg-gray-800/50 transition whitespace-nowrap font-medium">
                    <i class="fas fa-store mr-2"></i>Toko
                </button>
                <button onclick="showTab('notifications')" class="tab-button px-6 py-4 text-gray-400 hover:text-white hover:bg-gray-800/50 transition whitespace-nowrap font-medium">
                    <i class="fas fa-bell mr-2"></i>Notifikasi
                </button>
                <button onclick="showTab('payment')" class="tab-button px-6 py-4 text-gray-400 hover:text-white hover:bg-gray-800/50 transition whitespace-nowrap font-medium">
                    <i class="fas fa-credit-card mr-2"></i>Pembayaran
                </button>
                <button onclick="showTab('danger')" class="tab-button px-6 py-4 text-red-400 hover:text-red-300 hover:bg-red-600/5 transition whitespace-nowrap font-medium">
                    <i class="fas fa-exclamation-triangle mr-2"></i>Berbahaya
                </button>
            </nav>
        </div>

        <!-- Tab Content -->
        <div class="p-6">
            <!-- Profile Tab -->
            <div id="profile-tab" class="tab-content">
                <h2 class="text-xl font-bold text-white mb-6">Profile Settings</h2>
                <form action="{{ route('admin.settings.update-profile') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-400 mb-2">Nama Lengkap</label>
                            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}"
                                   class="w-full bg-[#0a0a0a] border border-gray-800 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-red-600">
                            @error('name')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-400 mb-2">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}"
                                   class="w-full bg-[#0a0a0a] border border-gray-800 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-red-600">
                            @error('email')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-400 mb-2">Nomor Telepon</label>
                            <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}"
                                   class="w-full bg-[#0a0a0a] border border-gray-800 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-red-600">
                            @error('phone')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="website" class="block text-sm font-medium text-gray-400 mb-2">Website</label>
                            <input type="url" id="website" name="website" value="{{ old('website', $user->website) }}"
                                   class="w-full bg-[#0a0a0a] border border-gray-800 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-red-600">
                            @error('website')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label for="bio" class="block text-sm font-medium text-gray-400 mb-2">Bio</label>
                            <textarea id="bio" name="bio" rows="4"
                                      class="w-full bg-[#0a0a0a] border border-gray-800 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-red-600">{{ old('bio', $user->bio) }}</textarea>
                            @error('bio')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label for="avatar" class="block text-sm font-medium text-gray-400 mb-2">Foto Profil</label>
                            <input type="file" id="avatar" name="avatar" accept="image/*"
                                   class="w-full bg-[#0a0a0a] border border-gray-800 rounded-lg px-4 py-3 text-white file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-red-600 file:text-white hover:file:bg-red-700">
                            @error('avatar')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="mt-6">
                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-semibold py-3 px-6 rounded-lg transition">
                            <i class="fas fa-save mr-2"></i>Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>

            <!-- Password Tab -->
            <div id="password-tab" class="tab-content hidden">
                <h2 class="text-xl font-bold text-white mb-6">Change Password</h2>
                <form action="{{ route('admin.settings.update-password') }}" method="POST">
                    @csrf
                    <div class="max-w-md space-y-4">
                        <div>
                            <label for="current_password" class="block text-sm font-medium text-gray-400 mb-2">Password Saat Ini</label>
                            <input type="password" id="current_password" name="current_password"
                                   class="w-full bg-[#0a0a0a] border border-gray-800 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-red-600">
                            @error('current_password')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-400 mb-2">Password Baru</label>
                            <input type="password" id="password" name="password"
                                   class="w-full bg-[#0a0a0a] border border-gray-800 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-red-600">
                            @error('password')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-gray-400 mb-2">Konfirmasi Password Baru</label>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                   class="w-full bg-[#0a0a0a] border border-gray-800 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-red-600">
                        </div>
                    </div>

                    <div class="mt-6">
                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-semibold py-3 px-6 rounded-lg transition">
                            <i class="fas fa-key mr-2"></i>Ubah Password
                        </button>
                    </div>
                </form>
            </div>

            <!-- Store Tab -->
            <div id="store-tab" class="tab-content hidden">
                <h2 class="text-xl font-bold text-white mb-6">Store Settings</h2>
                <form action="{{ route('admin.settings.update-store') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label for="store_name" class="block text-sm font-medium text-gray-400 mb-2">Nama Toko</label>
                            <input type="text" id="store_name" name="store_name" value="{{ old('store_name') }}"
                                   class="w-full bg-[#0a0a0a] border border-gray-800 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-red-600">
                            @error('store_name')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label for="store_description" class="block text-sm font-medium text-gray-400 mb-2">Deskripsi Toko</label>
                            <textarea id="store_description" name="store_description" rows="4"
                                      class="w-full bg-[#0a0a0a] border border-gray-800 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-red-600">{{ old('store_description') }}</textarea>
                            @error('store_description')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="store_address" class="block text-sm font-medium text-gray-400 mb-2">Alamat Toko</label>
                            <textarea id="store_address" name="store_address" rows="3"
                                      class="w-full bg-[#0a0a0a] border border-gray-800 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-red-600">{{ old('store_address') }}</textarea>
                            @error('store_address')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="store_phone" class="block text-sm font-medium text-gray-400 mb-2">Telepon Toko</label>
                            <input type="text" id="store_phone" name="store_phone" value="{{ old('store_phone') }}"
                                   class="w-full bg-[#0a0a0a] border border-gray-800 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-red-600">
                            @error('store_phone')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="store_email" class="block text-sm font-medium text-gray-400 mb-2">Email Toko</label>
                            <input type="email" id="store_email" name="store_email" value="{{ old('store_email') }}"
                                   class="w-full bg-[#0a0a0a] border border-gray-800 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-red-600">
                            @error('store_email')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2">
                            <h3 class="text-lg font-semibold text-white mb-4">Social Media</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="social_facebook" class="block text-sm font-medium text-gray-400 mb-2">Facebook</label>
                                    <input type="url" id="social_facebook" name="social_facebook" value="{{ old('social_facebook') }}"
                                           class="w-full bg-[#0a0a0a] border border-gray-800 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-red-600">
                                </div>
                                <div>
                                    <label for="social_instagram" class="block text-sm font-medium text-gray-400 mb-2">Instagram</label>
                                    <input type="url" id="social_instagram" name="social_instagram" value="{{ old('social_instagram') }}"
                                           class="w-full bg-[#0a0a0a] border border-gray-800 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-red-600">
                                </div>
                                <div>
                                    <label for="social_twitter" class="block text-sm font-medium text-gray-400 mb-2">Twitter</label>
                                    <input type="url" id="social_twitter" name="social_twitter" value="{{ old('social_twitter') }}"
                                           class="w-full bg-[#0a0a0a] border border-gray-800 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-red-600">
                                </div>
                                <div>
                                    <label for="social_linkedin" class="block text-sm font-medium text-gray-400 mb-2">LinkedIn</label>
                                    <input type="url" id="social_linkedin" name="social_linkedin" value="{{ old('social_linkedin') }}"
                                           class="w-full bg-[#0a0a0a] border border-gray-800 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-red-600">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6">
                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-semibold py-3 px-6 rounded-lg transition">
                            <i class="fas fa-save mr-2"></i>Simpan Pengaturan Toko
                        </button>
                    </div>
                </form>
            </div>

            <!-- Notifications Tab -->
            <div id="notifications-tab" class="tab-content hidden">
                <h2 class="text-xl font-bold text-white mb-6">Notification Settings</h2>
                <form action="{{ route('admin.settings.update-notifications') }}" method="POST">
                    @csrf
                    <div class="space-y-6">
                        <div class="bg-[#0a0a0a] rounded-lg p-4">
                            <h3 class="font-semibold text-white mb-4">Email Notifications</h3>
                            <div class="space-y-3">
                                <label class="flex items-center">
                                    <input type="checkbox" name="email_orders" value="1" {{ old('email_orders', true) ? 'checked' : '' }}
                                           class="w-4 h-4 text-red-600 bg-gray-800 border-gray-600 rounded focus:ring-red-600">
                                    <span class="ml-3 text-gray-300">Notifikasi pesanan baru</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="email_reviews" value="1" {{ old('email_reviews', true) ? 'checked' : '' }}
                                           class="w-4 h-4 text-red-600 bg-gray-800 border-gray-600 rounded focus:ring-red-600">
                                    <span class="ml-3 text-gray-300">Notifikasi review baru</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="email_marketing" value="1" {{ old('email_marketing', false) ? 'checked' : '' }}
                                           class="w-4 h-4 text-red-600 bg-gray-800 border-gray-600 rounded focus:ring-red-600">
                                    <span class="ml-3 text-gray-300">Email marketing dan promosi</span>
                                </label>
                            </div>
                        </div>

                        <div class="bg-[#0a0a0a] rounded-lg p-4">
                            <h3 class="font-semibold text-white mb-4">SMS Notifications</h3>
                            <div class="space-y-3">
                                <label class="flex items-center">
                                    <input type="checkbox" name="sms_orders" value="1" {{ old('sms_orders', false) ? 'checked' : '' }}
                                           class="w-4 h-4 text-red-600 bg-gray-800 border-gray-600 rounded focus:ring-red-600">
                                    <span class="ml-3 text-gray-300">SMS untuk pesanan</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="sms_updates" value="1" {{ old('sms_updates', false) ? 'checked' : '' }}
                                           class="w-4 h-4 text-red-600 bg-gray-800 border-gray-600 rounded focus:ring-red-600">
                                    <span class="ml-3 text-gray-300">SMS untuk update sistem</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6">
                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-semibold py-3 px-6 rounded-lg transition">
                            <i class="fas fa-save mr-2"></i>Simpan Pengaturan Notifikasi
                        </button>
                    </div>
                </form>
            </div>

            <!-- Payment Tab -->
            <div id="payment-tab" class="tab-content hidden">
                <h2 class="text-xl font-bold text-white mb-6">Payment Settings</h2>
                <form action="{{ route('admin.settings.update-payment') }}" method="POST">
                    @csrf
                    <div class="space-y-6">
                        <div class="bg-[#0a0a0a] rounded-lg p-4">
                            <h3 class="font-semibold text-white mb-4">Bank Transfer</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="bank_name" class="block text-sm font-medium text-gray-400 mb-2">Nama Bank</label>
                                    <input type="text" id="bank_name" name="bank_name" value="{{ old('bank_name') }}"
                                           class="w-full bg-[#1a1a1a] border border-gray-800 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-red-600">
                                </div>
                                <div>
                                    <label for="account_number" class="block text-sm font-medium text-gray-400 mb-2">Nomor Rekening</label>
                                    <input type="text" id="account_number" name="account_number" value="{{ old('account_number') }}"
                                           class="w-full bg-[#1a1a1a] border border-gray-800 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-red-600">
                                </div>
                                <div class="md:col-span-2">
                                    <label for="account_holder" class="block text-sm font-medium text-gray-400 mb-2">Nama Pemilik Rekening</label>
                                    <input type="text" id="account_holder" name="account_holder" value="{{ old('account_holder') }}"
                                           class="w-full bg-[#1a1a1a] border border-gray-800 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-red-600">
                                </div>
                            </div>
                        </div>

                        <div class="bg-[#0a0a0a] rounded-lg p-4">
                            <h3 class="font-semibold text-white mb-4">E-Wallet</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="e_wallet_type" class="block text-sm font-medium text-gray-400 mb-2">Tipe E-Wallet</label>
                                    <select id="e_wallet_type" name="e_wallet_type"
                                            class="w-full bg-[#1a1a1a] border border-gray-800 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-red-600">
                                        <option value="">Pilih e-wallet</option>
                                        <option value="dana" {{ old('e_wallet_type') === 'dana' ? 'selected' : '' }}>DANA</option>
                                        <option value="ovo" {{ old('e_wallet_type') === 'ovo' ? 'selected' : '' }}>OVO</option>
                                        <option value="gopay" {{ old('e_wallet_type') === 'gopay' ? 'selected' : '' }}>GoPay</option>
                                        <option value="linkaja" {{ old('e_wallet_type') === 'linkaja' ? 'selected' : '' }}>LinkAja</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="e_wallet_number" class="block text-sm font-medium text-gray-400 mb-2">Nomor E-Wallet</label>
                                    <input type="text" id="e_wallet_number" name="e_wallet_number" value="{{ old('e_wallet_number') }}"
                                           class="w-full bg-[#1a1a1a] border border-gray-800 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-red-600">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6">
                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-semibold py-3 px-6 rounded-lg transition">
                            <i class="fas fa-save mr-2"></i>Simpan Pengaturan Pembayaran
                        </button>
                    </div>
                </form>
            </div>

            <!-- Danger Zone Tab -->
            <div id="danger-tab" class="tab-content hidden">
                <h2 class="text-xl font-bold text-red-400 mb-6">Danger Zone</h2>
                <div class="bg-red-600/10 border border-red-600/30 rounded-lg p-6">
                    <h3 class="font-bold text-red-400 mb-4">Hapus Akun</h3>
                    <p class="text-gray-300 mb-4">
                        Tindakan ini tidak dapat dibatalkan. Ini akan menghapus akun Anda secara permanen dan menghapus semua data terkait dari server kami.
                    </p>

                    <form action="{{ route('admin.settings.delete-account') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun? Tindakan ini tidak dapat dibatalkan.')">
                        @csrf
                        <div class="space-y-4">
                            <div>
                                <label for="delete_password" class="block text-sm font-medium text-gray-400 mb-2">Masukkan password untuk konfirmasi</label>
                                <input type="password" id="delete_password" name="password" required
                                       class="w-full bg-[#0a0a0a] border border-gray-800 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-red-600">
                                @error('password')
                                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <label class="flex items-center">
                                <input type="checkbox" name="confirm_delete" value="1" required
                                       class="w-4 h-4 text-red-600 bg-gray-800 border-gray-600 rounded focus:ring-red-600">
                                <span class="ml-3 text-gray-300">Saya mengerti bahwa tindakan ini tidak dapat dibatalkan</span>
                            </label>
                        </div>

                        <div class="mt-6">
                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-semibold py-3 px-6 rounded-lg transition">
                                <i class="fas fa-trash mr-2"></i>Hapus Akun Saya
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function showTab(tabName) {
    // Hide all tabs
    const tabs = document.querySelectorAll('.tab-content');
    tabs.forEach(tab => tab.classList.add('hidden'));

    // Remove active class from all buttons
    const buttons = document.querySelectorAll('.tab-button');
    buttons.forEach(button => {
        button.classList.remove('active', 'border-b-2', 'border-red-600', 'text-white');
        button.classList.add('text-gray-400');
    });

    // Show selected tab
    document.getElementById(tabName + '-tab').classList.remove('hidden');

    // Add active class to selected button
    event.target.classList.add('active', 'border-b-2', 'border-red-600', 'text-white');
    event.target.classList.remove('text-gray-400');
}
</script>
@endsection