@extends('layouts.app')
@section('title', 'Profile - GoLanding')
@section('content')
<style>
    .profile-card { background: linear-gradient(135deg, rgba(31,41,55,0.4), rgba(55,65,81,0.2)); border: 1px solid rgba(239,68,68,0.15); backdrop-filter: blur(10px); }
    .input-modern { background: rgba(31,41,55,0.6); border: 1px solid rgba(239,68,68,0.2); transition: all 0.3s ease; }
    .input-modern:focus { background: rgba(31,41,55,0.8); border-color: rgba(239,68,68,0.5); box-shadow: 0 0 15px rgba(239,68,68,0.15); }
    .stat-card { background: linear-gradient(135deg, rgba(239,68,68,0.05), rgba(220,38,38,0.02)); border-left: 3px solid #ef4444; }
    .fade-in { animation: fadeIn 0.6s ease-out; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
</style>

<div class="container mx-auto px-4 py-8">
    <!-- Breadcrumb -->
    <div class="flex items-center text-sm mb-8 text-gray-400">
        <a href="{{ route('home') }}" class="text-red-400 hover:text-red-300 transition">Dashboard</a>
        <i class="fas fa-chevron-right mx-2"></i>
        <span>Profile</span>
    </div>

    <div class="max-w-5xl">
        <!-- Header -->
        <div class="mb-12">
            <h1 class="text-4xl font-black bg-gradient-to-r from-white via-red-300 to-red-500 bg-clip-text text-transparent mb-2">
                <i class="fas fa-user mr-3"></i>Profile Anda
            </h1>
            <p class="text-gray-400 text-lg">Kelola informasi profil dan data pribadi Anda</p>
        </div>

        <!-- Main Content -->
        <div class="grid md:grid-cols-3 gap-8">
            <!-- Left Column - Avatar & Stats -->
            <div class="space-y-8">
                <!-- Avatar Card -->
                <div class="profile-card rounded-2xl p-8 text-center fade-in">
                    <div class="w-32 h-32 mx-auto mb-6 bg-gradient-to-br from-red-600 to-red-500 rounded-2xl flex items-center justify-center shadow-lg shadow-red-600/30">
                        <span class="text-5xl font-bold text-white">{{ substr($user->name, 0, 1) }}</span>
                    </div>
                    <h2 class="text-2xl font-bold text-white mb-1">{{ $user->name }}</h2>
                    <p class="text-red-400 font-medium mb-4">{{ $user->email }}</p>
                    <div class="space-y-2 text-sm text-gray-400 border-t border-red-900/20 pt-4">
                        <p><i class="fas fa-calendar mr-2 text-red-500"></i>Bergabung: {{ $user->created_at->format('d M Y') }}</p>
                        <p><i class="fas fa-shield-alt mr-2 text-red-500"></i>Status: <span class="text-green-400 font-medium">Aktif</span></p>
                    </div>
                </div>

                <!-- Stats -->
                <div class="space-y-3">
                    <div class="stat-card rounded-xl p-4">
                        <p class="text-gray-400 text-sm mb-1">Total Pesanan</p>
                        <p class="text-3xl font-bold text-white">{{ $user->orders()->count() ?? 0 }}</p>
                    </div>
                    <div class="stat-card rounded-xl p-4">
                        <p class="text-gray-400 text-sm mb-1">Role</p>
                        <p class="text-xl font-bold text-red-400">{{ ucfirst($user->role ?? 'user') }}</p>
                    </div>
                </div>
            </div>

            <!-- Right Column - Form -->
            <div class="md:col-span-2">
                <div class="profile-card rounded-2xl p-8 fade-in" style="animation-delay: 0.1s;">
                    <h3 class="text-2xl font-bold text-white mb-8 flex items-center">
                        <i class="fas fa-edit mr-3 text-red-500"></i>Edit Profile
                    </h3>

                    <form action="{{ route('user.profile.update') }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Name Field -->
                        <div class="group">
                            <label for="name" class="block text-sm font-semibold mb-3 text-gray-300 group-focus-within:text-red-400 transition">
                                <i class="fas fa-user mr-2"></i>Nama Lengkap
                            </label>
                            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                                class="input-modern w-full rounded-xl px-5 py-3.5 text-white placeholder-gray-500 focus:outline-none focus:ring-0"
                                placeholder="Masukkan nama lengkap Anda">
                            @error('name')
                                <p class="mt-2 text-sm text-red-400 font-medium"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email Field -->
                        <div class="group">
                            <label for="email" class="block text-sm font-semibold mb-3 text-gray-300 group-focus-within:text-red-400 transition">
                                <i class="fas fa-envelope mr-2"></i>Email Address
                            </label>
                            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                                class="input-modern w-full rounded-xl px-5 py-3.5 text-white placeholder-gray-500 focus:outline-none focus:ring-0"
                                placeholder="nama@example.com">
                            @error('email')
                                <p class="mt-2 text-sm text-red-400 font-medium"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Phone Field (optional) -->
                        <div class="group">
                            <label for="phone" class="block text-sm font-semibold mb-3 text-gray-300 group-focus-within:text-red-400 transition">
                                <i class="fas fa-phone mr-2"></i>No. Telepon
                            </label>
                            <input type="tel" id="phone" name="phone" value="{{ old('phone', $user->phone ?? '') }}"
                                class="input-modern w-full rounded-xl px-5 py-3.5 text-white placeholder-gray-500 focus:outline-none focus:ring-0"
                                placeholder="+62 xxx xxxx xxxx">
                            @error('phone')
                                <p class="mt-2 text-sm text-red-400 font-medium"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Address Field (optional) -->
                        <div class="group">
                            <label for="address" class="block text-sm font-semibold mb-3 text-gray-300 group-focus-within:text-red-400 transition">
                                <i class="fas fa-map-marker-alt mr-2"></i>Alamat
                            </label>
                            <textarea id="address" name="address" rows="3"
                                class="input-modern w-full rounded-xl px-5 py-3.5 text-white placeholder-gray-500 focus:outline-none focus:ring-0 resize-none"
                                placeholder="Alamat lengkap Anda">{{ old('address', $user->address ?? '') }}</textarea>
                            @error('address')
                                <p class="mt-2 text-sm text-red-400 font-medium"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Submit Buttons -->
                        <div class="flex gap-4 pt-6 border-t border-red-900/20">
                            <button type="submit" class="flex-1 bg-gradient-to-r from-red-600 to-red-500 hover:from-red-500 hover:to-red-600 text-white font-bold py-3.5 rounded-xl transition-all hover:shadow-lg hover:shadow-red-600/30 transform hover:scale-105">
                                <i class="fas fa-save mr-2"></i>Simpan Perubahan
                            </button>
                            <a href="{{ route('home') }}" class="px-8 py-3.5 bg-gray-800/50 hover:bg-gray-800 text-white font-bold rounded-xl transition border border-gray-700">
                                <i class="fas fa-times mr-2"></i>Batal
                            </a>
                        </div>
                    </form>
                </div>

                <!-- Success Message -->
                @if (session('success'))
                    <div class="mt-6 bg-green-600/20 border border-green-500/50 rounded-xl p-4 text-green-300 flex items-center gap-3 fade-in">
                        <i class="fas fa-check-circle"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif
            </div>
        </div>

        <!-- Additional Links -->
        <div class="mt-12 grid md:grid-cols-3 gap-6">
            <a href="{{ route('user.settings') }}" class="profile-card rounded-xl p-6 hover:border-red-500/40 transition group">
                <i class="fas fa-cog text-3xl text-red-500 mb-3 group-hover:scale-110 transition"></i>
                <h4 class="text-lg font-bold text-white mb-1">Pengaturan Keamanan</h4>
                <p class="text-sm text-gray-400">Ubah password dan preferensi keamanan</p>
            </a>

            <a href="{{ route('orders.index') }}" class="profile-card rounded-xl p-6 hover:border-red-500/40 transition group">
                <i class="fas fa-shopping-bag text-3xl text-red-500 mb-3 group-hover:scale-110 transition"></i>
                <h4 class="text-lg font-bold text-white mb-1">Pesanan Saya</h4>
                <p class="text-sm text-gray-400">Lihat riwayat dan status pesanan Anda</p>
            </a>

            <a href="{{ route('cart.index') }}" class="profile-card rounded-xl p-6 hover:border-red-500/40 transition group">
                <i class="fas fa-cart-shopping text-3xl text-red-500 mb-3 group-hover:scale-110 transition"></i>
                <h4 class="text-lg font-bold text-white mb-1">Keranjang Belanja</h4>
                <p class="text-sm text-gray-400">Kembali ke keranjang belanja Anda</p>
            </a>
        </div>
    </div>
</div>
@endsection
