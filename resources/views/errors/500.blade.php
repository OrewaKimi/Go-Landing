@extends('layouts.app')
@section('title', 'Kesalahan Server - GoLanding')
@section('content')
<style>
    .error-number { font-size: 180px; font-weight: 900; background: linear-gradient(135deg, rgba(239,68,68,0.15), rgba(220,38,38,0.1)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
    .float-animation { animation: float 6s ease-in-out infinite; }
    @keyframes float { 0%, 100% { transform: translateY(0px); } 50% { transform: translateY(-20px); } }
    .pulse-slow { animation: pulseSlow 3s ease-in-out infinite; }
    @keyframes pulseSlow { 0%, 100% { opacity: 0.5; } 50% { opacity: 1; } }
    .spinner { display: inline-block; animation: spin 2s linear infinite; }
    @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
</style>

<section class="min-h-screen flex items-center justify-center py-12 px-4 relative overflow-hidden">
    <!-- Animated Background -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-20 left-10 w-40 h-40 bg-red-600/10 rounded-full blur-3xl float-animation"></div>
        <div class="absolute bottom-20 right-10 w-56 h-56 bg-red-500/5 rounded-full blur-3xl float-animation" style="animation-delay: 1s;"></div>
        <div class="absolute top-1/2 left-1/3 w-32 h-32 bg-red-900/5 rounded-full blur-3xl pulse-slow"></div>
    </div>

    <div class="container mx-auto relative z-10">
        <div class="max-w-3xl mx-auto text-center">
            <!-- Error Code -->
            <div class="mb-6 overflow-hidden">
                <div class="error-number leading-none">500</div>
            </div>

            <!-- Error Title -->
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-black text-white mb-4 leading-tight">
                <span class="block mb-2">Kesalahan</span>
                <span class="block bg-gradient-to-r from-red-400 via-red-500 to-red-600 bg-clip-text text-transparent">Server Internal</span>
            </h1>

            <!-- Error Message -->
            <p class="text-gray-300 text-lg md:text-xl mb-10 max-w-2xl mx-auto leading-relaxed">
                Terjadi kesalahan pada server kami. Tim teknis kami telah diberitahu dan sedang bekerja untuk memperbaikinya. Mohon coba lagi dalam beberapa saat.
            </p>

            <!-- Loading Indicator -->
            <div class="mb-12 flex items-center justify-center gap-3">
                <div class="w-3 h-3 bg-red-500 rounded-full spinner"></div>
                <span class="text-gray-400 font-medium">Kami sedang memperbaiki...</span>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col md:flex-row gap-4 justify-center mb-12">
                <button onclick="location.reload()" class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-red-600 to-red-500 hover:from-red-500 hover:to-red-600 px-8 py-4 rounded-xl text-white font-bold text-lg transition-all duration-300 shadow-lg shadow-red-600/30 hover:scale-105">
                    <i class="fas fa-redo"></i>
                    Coba Lagi
                </button>
                <a href="{{ route('home') }}" class="inline-flex items-center justify-center gap-2 bg-gray-900/40 hover:bg-gray-900/60 border border-gray-700/50 px-8 py-4 rounded-xl text-white font-bold text-lg transition-all duration-300">
                    <i class="fas fa-home"></i>
                    Kembali ke Beranda
                </a>
            </div>

            <!-- Support Section -->
            <div class="bg-gradient-to-r from-red-900/20 to-red-800/10 border border-red-500/20 rounded-2xl p-8 backdrop-blur-sm">
                <div class="grid md:grid-cols-2 gap-6">
                    <!-- Support Contact -->
                    <div class="text-left">
                        <div class="w-12 h-12 bg-red-600/20 rounded-xl flex items-center justify-center mb-3">
                            <i class="fas fa-headset text-red-400 text-xl"></i>
                        </div>
                        <h3 class="text-white font-bold text-lg mb-2">Tim Dukungan</h3>
                        <p class="text-gray-400 text-sm mb-3">Hubungi kami jika masalah berlanjut</p>
                        <a href="mailto:golanding123@gmail.com" class="inline-flex items-center gap-2 text-red-400 hover:text-red-300 font-semibold transition-colors text-sm">
                            <i class="fas fa-envelope"></i>
                            golanding123@gmail.com
                        </a>
                    </div>

                    <!-- Status Check -->
                    <div class="text-left">
                        <div class="w-12 h-12 bg-red-600/20 rounded-xl flex items-center justify-center mb-3">
                            <i class="fas fa-chart-line text-red-400 text-xl"></i>
                        </div>
                        <h3 class="text-white font-bold text-lg mb-2">Status Sistem</h3>
                        <p class="text-gray-400 text-sm mb-3">Periksa status layanan kami</p>
                        <a href="#" class="inline-flex items-center gap-2 text-red-400 hover:text-red-300 font-semibold transition-colors text-sm">
                            <i class="fas fa-arrow-right"></i>
                            status.golanding.com
                        </a>
                    </div>
                </div>
            </div>

            <!-- Additional Info -->
            <div class="mt-10 bg-gray-900/30 border border-gray-700/30 rounded-xl p-6">
                <div class="flex items-start gap-3">
                    <i class="fas fa-info-circle text-blue-400 mt-1 flex-shrink-0"></i>
                    <div class="text-left">
                        <p class="text-gray-300 text-sm">
                            <strong>ID Error:</strong> {{ env('APP_ENV') === 'production' ? 'ERR-' . uniqid() : 'Development Mode' }}
                        </p>
                        <p class="text-gray-400 text-xs mt-2">Informasi ini membantu tim kami melacak dan menyelesaikan masalah dengan lebih cepat.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
