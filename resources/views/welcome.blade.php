<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GoLanding - Template Situs Web Modern</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
        * { font-family: 'Inter', sans-serif; }
        body { background: linear-gradient(135deg, #0a0a0a 0%, #1a0a0a 100%); min-height: 100vh; }
        html { scroll-behavior: smooth; }
        .gradient-text { background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
        .fade-in-up { animation: fadeInUp 0.8s ease-out; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        .animation-delay-200 { animation-delay: 200ms; }
        .animation-delay-400 { animation-delay: 400ms; }
        .animation-delay-600 { animation-delay: 600ms; }
        .card-hover { transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); }
        .card-hover:hover { transform: translateY(-8px); box-shadow: 0 20px 40px rgba(239, 68, 68, 0.3); }
        .btn-gradient { background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); }
        .btn-gradient:hover { background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%); transform: scale(1.05); }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="fixed top-0 w-full z-50 backdrop-blur-md bg-gray-900/30 border-b border-red-900/20">
        <div class="container mx-auto px-4 py-4 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-red-600 to-red-500 flex items-center justify-center">
                    <span class="text-white font-bold text-lg">GL</span>
                </div>
                <span class="text-xl font-bold bg-gradient-to-r from-red-400 to-red-600 bg-clip-text text-transparent">GoLanding</span>
            </div>
            <div class="hidden md:flex items-center gap-8">
                <a href="{{ route('home') }}" class="text-gray-300 hover:text-red-400 transition">Beranda</a>
                <a href="{{ route('products') }}" class="text-gray-300 hover:text-red-400 transition">Templates</a>
                <a href="{{ route('about') }}" class="text-gray-300 hover:text-red-400 transition">Tentang</a>
            </div>
            <div class="flex items-center gap-4">
                @auth
                    <a href="{{ route('home') }}" class="px-6 py-2 rounded-lg bg-gradient-to-r from-red-600 to-red-500 text-white font-semibold hover:from-red-500 hover:to-red-600 transition">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-gray-300 hover:text-red-400 transition font-medium">Masuk</a>
                    <a href="{{ route('register') }}" class="px-6 py-2 rounded-lg btn-gradient text-white font-semibold transition">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="min-h-screen flex items-center pt-20 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-red-900/20 via-transparent to-red-800/10"></div>
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_30%_20%,rgba(239,68,68,0.1),transparent_60%)]"></div>
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_70%_80%,rgba(239,68,68,0.08),transparent_60%)]"></div>

        <div class="container mx-auto px-4 relative z-10">
            <div class="text-center max-w-5xl mx-auto">
                <div class="fade-in-up mb-8">
                    <span class="inline-flex items-center gap-2 bg-gradient-to-r from-red-600/15 to-red-500/15 backdrop-blur-md text-red-300 px-5 py-2.5 rounded-full text-sm font-semibold border border-red-500/25">
                        <div class="w-2 h-2 bg-red-500 rounded-full animate-pulse"></div>
                        <span>Koleksi Template Premium Terlengkap</span>
                    </span>
                </div>

                <h1 class="fade-in-up animation-delay-200 text-5xl md:text-6xl lg:text-7xl font-black mb-6 leading-tight">
                    <span class="block text-white mb-2">Bangun Website</span>
                    <span class="block gradient-text">Impian Anda</span>
                    <span class="block text-white mt-2">Dengan Mudah</span>
                </h1>

                <p class="fade-in-up animation-delay-400 text-lg md:text-xl text-gray-300 mb-12 max-w-3xl mx-auto leading-relaxed">
                    Dapatkan akses ke ribuan <span class="text-red-400 font-semibold">template profesional</span> yang siap pakai. Dirancang dengan sempurna untuk semua kebutuhan bisnis digital Anda.
                </p>

                <div class="fade-in-up animation-delay-600 flex flex-col md:flex-row gap-6 justify-center">
                    <a href="{{ route('products') }}" class="px-8 py-4 rounded-xl btn-gradient text-white font-bold text-lg transition inline-flex items-center justify-center gap-2">
                        Jelajahi Templates
                        <i class="fas fa-arrow-right"></i>
                    </a>
                    <a href="{{ route('about') }}" class="px-8 py-4 rounded-xl bg-gray-800/50 border border-red-500/30 text-white font-bold text-lg hover:bg-gray-800/80 transition inline-flex items-center justify-center gap-2">
                        Pelajari Lebih Lanjut
                        <i class="fas fa-info-circle"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-20 relative">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold mb-4">
                    <span class="text-white">Mengapa Memilih</span>
                    <span class="block gradient-text">GoLanding?</span>
                </h2>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <div class="card-hover bg-gray-900/40 backdrop-blur-md border border-red-900/20 rounded-2xl p-8">
                    <div class="w-14 h-14 bg-gradient-to-br from-red-600 to-red-500 rounded-xl flex items-center justify-center mb-6">
                        <i class="fas fa-bolt text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">Super Cepat</h3>
                    <p class="text-gray-400">Template dioptimalkan untuk performa maksimal dan loading yang sangat cepat.</p>
                </div>

                <div class="card-hover bg-gray-900/40 backdrop-blur-md border border-red-900/20 rounded-2xl p-8">
                    <div class="w-14 h-14 bg-gradient-to-br from-red-600 to-red-500 rounded-xl flex items-center justify-center mb-6">
                        <i class="fas fa-paint-brush text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">Desain Modern</h3>
                    <p class="text-gray-400">Semua template mengikuti tren desain terkini dengan UI/UX yang sempurna.</p>
                </div>

                <div class="card-hover bg-gray-900/40 backdrop-blur-md border border-red-900/20 rounded-2xl p-8">
                    <div class="w-14 h-14 bg-gradient-to-br from-red-600 to-red-500 rounded-xl flex items-center justify-center mb-6">
                        <i class="fas fa-lock text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">Aman & Handal</h3>
                    <p class="text-gray-400">Kode berkualitas tinggi dengan standar keamanan internasional terjamin.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 relative">
        <div class="container mx-auto px-4">
            <div class="bg-gradient-to-r from-red-900/30 to-red-800/20 backdrop-blur-xl border border-red-500/30 rounded-2xl p-12 md:p-16 text-center">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Siap Memulai?</h2>
                <p class="text-gray-300 text-lg mb-8 max-w-2xl mx-auto">Bergabunglah dengan ribuan pengguna yang telah membuat website impian mereka dengan GoLanding.</p>
                <div class="flex flex-col md:flex-row gap-4 justify-center">
                    <a href="{{ route('register') }}" class="px-8 py-3 rounded-xl btn-gradient text-white font-bold transition inline-block">
                        Daftar Sekarang - Gratis
                    </a>
                    <a href="{{ route('products') }}" class="px-8 py-3 rounded-xl bg-white/10 hover:bg-white/20 text-white font-bold transition inline-block border border-white/20">
                        Lihat Katalog Template
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="border-t border-red-900/20 bg-gray-900/40 backdrop-blur-md py-12">
        <div class="container mx-auto px-4">
            <div class="grid md:grid-cols-4 gap-8 mb-8">
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-red-600 to-red-500 flex items-center justify-center">
                            <span class="text-white font-bold">GL</span>
                        </div>
                        <span class="text-lg font-bold text-white">GoLanding</span>
                    </div>
                    <p class="text-gray-400 text-sm">Platform terpercaya untuk template website profesional.</p>
                </div>
                <div>
                    <h4 class="font-bold text-white mb-4">Produk</h4>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li><a href="{{ route('products') }}" class="hover:text-red-400 transition">Templates</a></li>
                        <li><a href="{{ route('products') }}" class="hover:text-red-400 transition">Kategori</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-white mb-4">Perusahaan</h4>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li><a href="{{ route('about') }}" class="hover:text-red-400 transition">Tentang Kami</a></li>
                        <li><a href="{{ route('help') }}" class="hover:text-red-400 transition">Bantuan</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-white mb-4">Terhubung</h4>
                    <div class="flex gap-3">
                        <a href="#" class="w-10 h-10 bg-red-600/20 hover:bg-red-600 rounded-lg flex items-center justify-center text-red-400 hover:text-white transition">
                            <i class="fab fa-facebook"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-red-600/20 hover:bg-red-600 rounded-lg flex items-center justify-center text-red-400 hover:text-white transition">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-red-600/20 hover:bg-red-600 rounded-lg flex items-center justify-center text-red-400 hover:text-white transition">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="border-t border-red-900/20 pt-8 flex flex-col md:flex-row justify-between items-center text-gray-400 text-sm">
                <p>&copy; 2024 GoLanding. Semua hak dilindungi.</p>
                <div class="flex gap-6 mt-4 md:mt-0">
                    <a href="#" class="hover:text-red-400 transition">Kebijakan Privasi</a>
                    <a href="#" class="hover:text-red-400 transition">Syarat & Ketentuan</a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
