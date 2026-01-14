@extends('layouts.auth')
@section('title', 'Login - GoLanding')
@section('content')
<style>
    .form-input { background: linear-gradient(135deg, rgba(31,41,55,0.6), rgba(55,65,81,0.3)); border: 1px solid rgba(239,68,68,0.2); transition: all 0.3s ease; }
    .form-input:focus { background: linear-gradient(135deg, rgba(31,41,55,0.8), rgba(55,65,81,0.5)); border-color: rgba(239,68,68,0.5); box-shadow: 0 0 20px rgba(239,68,68,0.2); }
    .form-input::placeholder { color: rgba(156,163,175,0.6); }
    .btn-primary { background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); transition: all 0.3s ease; }
    .btn-primary:hover { background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%); transform: translateY(-2px); box-shadow: 0 10px 30px rgba(239,68,68,0.3); }
    .btn-primary:active { transform: translateY(0); }
    .btn-social { transition: all 0.3s ease; }
    .btn-social:hover { transform: translateY(-2px); }
    .fade-in { animation: fadeIn 0.6s ease-in; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    .divider-text { position: relative; }
    .divider-text::before { content: ''; position: absolute; top: 50%; left: 0; right: 0; height: 1px; background: linear-gradient(to right, transparent, rgba(239,68,68,0.3), transparent); }
</style>

<section class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 relative overflow-hidden">
    <!-- Animated Background -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-1/4 -left-20 w-40 h-40 bg-red-600/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-1/3 -right-32 w-64 h-64 bg-red-500/5 rounded-full blur-3xl"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-red-900/5 rounded-full blur-3xl"></div>
    </div>

    <!-- Card Container -->
    <div class="relative z-10 w-full max-w-md fade-in">
        <div class="bg-gray-900/50 backdrop-blur-xl border border-red-900/30 rounded-2xl p-8 md:p-10 shadow-2xl shadow-red-900/20">
            <!-- Logo & Heading -->
            <div class="text-center mb-8">
                <div class="flex items-center justify-center gap-2 mb-6">
                    <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-red-600 to-red-500 flex items-center justify-center">
                        <span class="text-white font-bold text-xl">GL</span>
                    </div>
                </div>
                <h1 class="text-3xl font-black bg-gradient-to-r from-red-400 via-red-500 to-red-600 bg-clip-text text-transparent mb-2">Selamat Datang</h1>
                <p class="text-gray-400 text-sm">Masuk ke akun GoLanding Anda</p>
            </div>

            <!-- Login Form -->
            <form action="{{ route('login') }}" method="POST" class="space-y-5">
                @csrf
                
                <!-- Email Field -->
                <div class="group">
                    <label class="block text-sm font-semibold mb-2.5 text-gray-300 group-focus-within:text-red-400 transition">
                        <i class="fas fa-envelope mr-2"></i>Email Address
                    </label>
                    <div class="relative">
                        <input type="email" name="email" value="{{ old('email') }}" required
                            class="form-input w-full rounded-xl px-4 py-3.5 text-white placeholder-gray-500 focus:outline-none focus:ring-0"
                            placeholder="nama@example.com">
                        @error('email')
                            <div class="absolute right-4 top-1/2 -translate-y-1/2 text-red-400">
                                <i class="fas fa-exclamation-circle"></i>
                            </div>
                        @enderror
                    </div>
                    @error('email')
                        <p class="mt-2 text-sm text-red-400 font-medium">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Password Field -->
                <div class="group">
                    <div class="flex items-center justify-between mb-2.5">
                        <label class="block text-sm font-semibold text-gray-300 group-focus-within:text-red-400 transition">
                            <i class="fas fa-lock mr-2"></i>Password
                        </label>
                        <a href="#" class="text-xs font-semibold text-red-500 hover:text-red-400 transition">Lupa Password?</a>
                    </div>
                    <div class="relative">
                        <input type="password" name="password" required id="password"
                            class="form-input w-full rounded-xl px-4 py-3.5 pr-12 text-white placeholder-gray-500 focus:outline-none focus:ring-0"
                            placeholder="••••••••">
                        <button type="button" onclick="togglePassword()" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-300 transition">
                            <i class="fas fa-eye" id="toggle-icon"></i>
                        </button>
                        @error('password')
                            <div class="absolute right-12 top-1/2 -translate-y-1/2 text-red-400">
                                <i class="fas fa-exclamation-circle"></i>
                            </div>
                        @enderror
                    </div>
                    @error('password')
                        <p class="mt-2 text-sm text-red-400 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Remember Me -->
                <div class="flex items-center">
                    <input type="checkbox" name="remember" id="remember" class="w-4 h-4 rounded accent-red-600 cursor-pointer">
                    <label for="remember" class="ml-2.5 text-sm text-gray-400 cursor-pointer hover:text-gray-300 transition">
                        Ingat saya
                    </label>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-primary w-full py-3.5 rounded-xl text-white font-bold text-lg shadow-lg shadow-red-600/30">
                    <i class="fas fa-sign-in-alt mr-2"></i>Masuk
                </button>
                
                <!-- Divider -->
                <div class="relative py-4">
                    <div class="divider-text">
                        <span class="relative bg-gray-900/50 px-3 text-sm text-gray-400">atau lanjutkan dengan</span>
                    </div>
                </div>
                
                <!-- Social Login -->
                <div class="grid grid-cols-2 gap-3">
                    <a href="{{ route('auth.google') }}" class="btn-social bg-white/10 hover:bg-white/20 border border-white/20 text-white font-semibold py-2.5 rounded-xl transition flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" viewBox="0 0 24 24">
                            <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                            <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                            <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                            <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                        </svg>
                        <span class="hidden sm:inline">Google</span>
                    </a>
                    
                    <a href="{{ route('auth.facebook') }}" class="btn-social bg-blue-600/20 hover:bg-blue-600/30 border border-blue-500/20 text-white font-semibold py-2.5 rounded-xl transition flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                        </svg>
                        <span class="hidden sm:inline">Facebook</span>
                    </a>
                </div>
                
                <!-- Sign Up Link -->
                <div class="text-center pt-4 border-t border-red-900/20">
                    <p class="text-sm text-gray-400">
                        Belum punya akun?
                        <a href="{{ route('register') }}" class="text-red-500 hover:text-red-400 font-semibold transition">
                            Daftar sekarang
                        </a>
                    </p>
                </div>
            </form>
        </div>

        <!-- Support Text -->
        <p class="text-center text-xs text-gray-500 mt-6">
            Dengan masuk, Anda setuju dengan <a href="#" class="text-red-500 hover:text-red-400">Syarat Layanan</a> kami
        </p>
    </div>
</section>

<script>
function togglePassword() {
    const passwordInput = document.getElementById('password');
    const toggleIcon = document.getElementById('toggle-icon');
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleIcon.classList.remove('fa-eye');
        toggleIcon.classList.add('fa-eye-slash');
    } else {
        passwordInput.type = 'password';
        toggleIcon.classList.remove('fa-eye-slash');
        toggleIcon.classList.add('fa-eye');
    }
}
</script>
@endsection
