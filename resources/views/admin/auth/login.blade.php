<!-- ================================== -->
<!-- resources/views/admin/auth/login.blade.php -->
<!-- ================================== -->
@extends('layouts.auth')

@section('title', 'Admin Login')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-[#0a0a0a] py-12 px-4">
    <div class="max-w-md w-full">
        <div class="text-center mb-8">
            <div class="flex items-center justify-center space-x-2 mb-4">
                <span class="text-white text-3xl font-bold">Go</span>
                <span class="text-red-600 text-3xl font-bold">Landing</span>
            </div>
            <h2 class="text-2xl font-bold text-white">Seller Dashboard</h2>
            <p class="text-gray-400 mt-2">Login untuk mengelola template Anda</p>
        </div>

        <div class="bg-[#1a1a1a] border border-gray-800 rounded-lg p-8">
            <form action="{{ route('admin.login') }}" method="POST">
                @csrf
                
                <div class="space-y-6">
                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-medium mb-2 text-gray-300">Email</label>
                        <input type="email" name="email" required value="{{ old('email') }}"
                            class="w-full bg-[#0a0a0a] border border-gray-800 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-red-600"
                            placeholder="admin@example.com">
                        @error('email')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div>
                        <label class="block text-sm font-medium mb-2 text-gray-300">Password</label>
                        <input type="password" name="password" required
                            class="w-full bg-[#0a0a0a] border border-gray-800 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-red-600"
                            placeholder="••••••••">
                        @error('password')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center justify-between">
                        <label class="flex items-center">
                            <input type="checkbox" name="remember" class="w-4 h-4 text-red-600 bg-gray-800 border-gray-600 rounded">
                            <span class="ml-2 text-sm text-gray-400">Remember me</span>
                        </label>
                        <a href="#" class="text-sm text-red-600 hover:text-red-500">Lupa password?</a>
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-3 rounded-lg transition">
                        Login
                    </button>
                </div>
            </form>

            <div class="mt-6 text-center text-sm text-gray-400">
                Belum punya akun? 
                <a href="{{ route('home') }}" class="text-red-600 hover:text-red-500">Daftar sebagai seller</a>
            </div>
        </div>
    </div>
</div>
@endsection
