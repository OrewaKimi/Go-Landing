@extends('layouts.app')
@section('title', 'Halaman Tidak Ditemukan - GoLanding')
@section('content')
<style>
    .error-container { background: linear-gradient(135deg, rgba(239,68,68,0.05), rgba(220,38,38,0.02)); }
    .error-number { font-size: 180px; font-weight: 900; background: linear-gradient(135deg, rgba(239,68,68,0.15), rgba(220,38,38,0.1)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
    .float-animation { animation: float 6s ease-in-out infinite; }
    @keyframes float { 0%, 100% { transform: translateY(0px); } 50% { transform: translateY(-20px); } }
    .pulse-slow { animation: pulseSlow 3s ease-in-out infinite; }
    @keyframes pulseSlow { 0%, 100% { opacity: 0.5; } 50% { opacity: 1; } }
    .btn-group:hover .btn-primary { transform: translateY(-4px); box-shadow: 0 15px 40px rgba(239,68,68,0.3); }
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
                <div class="error-number leading-none">404</div>
            </div>

            <!-- Error Title -->
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-black text-white mb-4 leading-tight">
                <span class="block mb-2">Halaman</span>
                <span class="block bg-gradient-to-r from-red-400 via-red-500 to-red-600 bg-clip-text text-transparent">Tidak Ditemukan</span>
            </h1>

            <!-- Error Message -->
            <p class="text-gray-300 text-lg md:text-xl mb-10 max-w-2xl mx-auto leading-relaxed">
                Maaf, halaman yang Anda cari tidak ada atau telah dipindahkan. Jangan khawatir, kami di sini untuk membantu Anda menemukan apa yang Anda butuhkan.
            </p>

            <!-- Action Buttons -->
            <div class="flex flex-col md:flex-row gap-4 justify-center mb-12 btn-group">
                <a href="{{ route('home') }}" class="btn-primary inline-flex items-center justify-center gap-2 bg-gradient-to-r from-red-600 to-red-500 hover:from-red-500 hover:to-red-600 px-8 py-4 rounded-xl text-white font-bold text-lg transition-all duration-300 shadow-lg shadow-red-600/30">
                    <i class="fas fa-home"></i>
                    Kembali ke Beranda
                </a>
                <a href="{{ route('products') }}" class="inline-flex items-center justify-center gap-2 bg-gray-900/40 hover:bg-gray-900/60 border border-gray-700/50 px-8 py-4 rounded-xl text-white font-bold text-lg transition-all duration-300">
                    <i class="fas fa-cubes"></i>
                    Jelajahi Template
                </a>
            </div>

            <!-- Help Section -->
            <div class="bg-gradient-to-r from-red-900/20 to-red-800/10 border border-red-500/20 rounded-2xl p-8 backdrop-blur-sm">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-red-600/20 rounded-xl flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-life-ring text-red-400 text-xl"></i>
                    </div>
                    <div class="text-left">
                        <h3 class="text-white font-bold text-lg mb-2">Butuh Bantuan?</h3>
                        <p class="text-gray-400 mb-4">Jika Anda terus menemui masalah, hubungi tim dukungan kami yang siap membantu.</p>
                        <a href="mailto:golanding123@gmail.com" class="inline-flex items-center gap-2 text-red-400 hover:text-red-300 font-semibold transition-colors">
                            <i class="fas fa-envelope"></i>
                            golanding123@gmail.com
                        </a>
                    </div>
                </div>
            </div>

            <!-- Search Suggestion -->
            <div class="mt-10">
                <p class="text-gray-500 text-sm mb-4">Atau cari apa yang Anda inginkan:</p>
                <form action="{{ route('search') }}" method="GET" class="max-w-md mx-auto">
                    <div class="relative">
                        <input type="text" name="q" placeholder="Cari template, kategori, atau produk..."
                            class="w-full bg-gray-900/40 border border-gray-700/50 rounded-xl px-6 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-red-500 transition-colors">
                        <button type="submit" class="absolute right-2 top-1/2 -translate-y-1/2 bg-red-600 hover:bg-red-500 p-2 rounded-lg text-white transition">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
