<!-- resources/views/layouts/app.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'GoLanding - Template Situs Web')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
        
        * {
            font-family: 'Inter', sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #0a0a0a 0%, #1a0a0a 100%);
            min-height: 100vh;
        }
        
        html {
            scroll-behavior: smooth;
        }
        
        .card-hover {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .card-hover:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 40px rgba(239, 68, 68, 0.4);
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: gradientShift 3s ease infinite;
        }
        
        @keyframes gradientShift {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }
        
        .btn-ripple {
            position: relative;
            overflow: hidden;
        }
        
        .btn-ripple::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }
        
        .btn-ripple:active::after {
            width: 300px;
            height: 300px;
        }
        
        .loading-spinner {
            border: 3px solid rgba(239, 68, 68, 0.1);
            border-top: 3px solid #ef4444;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .fade-in {
            animation: fadeIn 0.6s ease-in;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .slide-in-right {
            animation: slideInRight 0.5s ease-out;
        }
        
        @keyframes slideInRight {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        
        .navbar-scrolled {
            background: rgba(0, 0, 0, 0.95) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(239, 68, 68, 0.1);
        }
        
        .float {
            animation: float 3s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        .pulse-slow {
            animation: pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        
        .cart-badge {
            animation: bounce 2s infinite;
        }
        
        @keyframes bounce {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.2); }
        }
        
        ::-webkit-scrollbar {
            width: 10px;
        }
        
        ::-webkit-scrollbar-track {
            background: #0a0a0a;
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #ef4444 0%, #dc2626 100%);
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(180deg, #dc2626 0%, #b91c1c 100%);
        }
        
        .toast {
            animation: slideInRight 0.5s ease-out;
        }
        
        .toast.hide {
            animation: slideOutRight 0.5s ease-out;
        }
        
        @keyframes slideOutRight {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(100%); opacity: 0; }
        }
        
        .skeleton {
            background: linear-gradient(90deg, #1a1a1a 25%, #2a2a2a 50%, #1a1a1a 75%);
            background-size: 200% 100%;
            animation: shimmer 1.5s infinite;
        }
        
        @keyframes shimmer {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }
        
        .glow {
            box-shadow: 0 0 20px rgba(239, 68, 68, 0.5);
            animation: glow 2s ease-in-out infinite;
        }
        
        @keyframes glow {
            0%, 100% { box-shadow: 0 0 20px rgba(239, 68, 68, 0.5); }
            50% { box-shadow: 0 0 40px rgba(239, 68, 68, 0.8); }
        }
        
        .animate-fade-in {
            animation: fadeInUp 0.7s ease-out;
        }
        
        .animate-fade-in-delay {
            animation: fadeInUp 0.7s ease-out 0.2s both;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .animate-float {
            animation: floatSmooth 3s ease-in-out infinite;
        }
        
        .animate-float-delayed {
            animation: floatSmooth 3s ease-in-out 1s infinite;
        }
        
        .animate-float-slow {
            animation: floatSmooth 4s ease-in-out infinite;
        }
        
        .animate-float-reverse {
            animation: floatSmoothReverse 3s ease-in-out infinite;
        }
        
        .animate-float-fast {
            animation: floatSmooth 2s ease-in-out infinite;
        }
        
        @keyframes floatSmooth {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-15px); }
        }
        
        @keyframes floatSmoothReverse {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(15px); }
        }
        
        .animate-spin-slow {
            animation: spin 8s linear infinite;
        }
        
        .animate-pulse-slow {
            animation: pulseSlow 4s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
        
        @keyframes pulseSlow {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.3; }
        }
        
        .animate-gradient-x {
            background-size: 200% 200%;
            animation: gradientX 3s ease infinite;
        }
        
        @keyframes gradientX {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }
        
        .animate-on-scroll {
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.8s ease-out forwards;
        }
        
        .animate-on-scroll-scale {
            opacity: 0;
            transform: scale(0.95) translateY(20px);
            animation: scaleUpFadeIn 0.8s ease-out forwards;
        }
        
        @keyframes scaleUpFadeIn {
            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }
        
        [data-animation-delay="0.15"] {
            animation-delay: 0.15s;
        }
        
        [data-animation-delay="0.30"] {
            animation-delay: 0.30s;
        }
        
        [data-animation-delay="0.45"] {
            animation-delay: 0.45s;
        }
        
        [data-animation-delay="0.60"] {
            animation-delay: 0.60s;
        }
        
        .animate-fade-in-up {
            animation: fadeInUp 0.8s ease-out forwards;
        }
        
        .animation-delay-200 {
            animation-delay: 0.2s;
        }
        
        .animation-delay-400 {
            animation-delay: 0.4s;
        }
        
        .animation-delay-600 {
            animation-delay: 0.6s;
        }
        
        .animation-delay-800 {
            animation-delay: 0.8s;
        }
        
        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        .animate-slide-in-left {
            animation: slideInLeft 0.6s ease-out forwards;
        }
        
        @keyframes slideInRight2 {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        .animate-slide-in-right-alt {
            animation: slideInRight2 0.6s ease-out forwards;
        }
        
        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
        
        .animate-scale-in {
            animation: scaleIn 0.5s ease-out forwards;
        }
        
        @keyframes rotateIn {
            from {
                opacity: 0;
                transform: rotate(-5deg) scale(0.95);
            }
            to {
                opacity: 1;
                transform: rotate(0deg) scale(1);
            }
        }
        
        .animate-rotate-in {
            animation: rotateIn 0.6s ease-out forwards;
        }
        
        @keyframes zoomIn {
            from {
                opacity: 0;
                transform: scale(0.8);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
        
        .animate-zoom-in {
            animation: zoomIn 0.5s ease-out forwards;
        }
        
        .transition-smooth {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .hover-lift:hover {
            transform: translateY(-4px);
        }
        
        .hover-glow:hover {
            box-shadow: 0 0 30px rgba(239, 68, 68, 0.4);
        }
        
        .hover-scale-up:hover {
            transform: scale(1.05);
        }
        
        .focus-ring:focus {
            outline: 2px solid rgba(239, 68, 68, 0.5);
            outline-offset: 2px;
        }
    </style>
</head
<body class="text-white">
    <!-- Navbar -->
    <nav class="bg-black/40 backdrop-blur-md border-b border-red-900/15 sticky top-0 z-50 transition-smooth" id="navbar">
        <div class="container mx-auto px-4 py-3.5">
            <div class="flex items-center justify-between">
                <a href="{{ route('home') }}" class="flex items-center space-x-2 group hover-lift">
                    <span class="text-white text-xl font-bold transition-smooth group-hover:text-red-400">Go</span>
                    <span class="text-red-600 text-xl font-bold transition-smooth group-hover:text-red-500">Landing</span>
                </a>

                <div class="hidden md:flex items-center space-x-10 absolute left-1/2 transform -translate-x-1/2">
                    <a href="{{ route('home') }}" class="text-gray-300 hover:text-white transition-smooth relative group text-sm font-medium">
                        Home
                        <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-red-600 group-hover:w-full transition-all duration-300"></span>
                    </a>
                    <a href="{{ route('products') }}" class="text-gray-300 hover:text-white transition-smooth relative group text-sm font-medium">
                        Product
                        <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-red-600 group-hover:w-full transition-all duration-300"></span>
                    </a>
                    <a href="{{ route('about') }}" class="text-gray-300 hover:text-white transition-smooth relative group text-sm font-medium">
                        About
                        <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-red-600 group-hover:w-full transition-all duration-300"></span>
                    </a>
                    <a href="{{ route('help') }}" class="text-gray-300 hover:text-white transition-smooth relative group text-sm font-medium">
                        Help
                        <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-red-600 group-hover:w-full transition-all duration-300"></span>
                    </a>
                </div>

                <div class="flex items-center space-x-3">
                    @auth
                        <a href="{{ route('cart.index') }}" class="relative text-gray-300 hover:text-white transition-smooth group">
                            <svg class="w-5 h-5 transition-smooth group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            @php
                                $cartCount = auth()->user()->carts()->count();
                            @endphp
                            @if($cartCount > 0)
                            <span class="absolute -top-2 -right-2 bg-red-600 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center cart-badge font-bold">{{ $cartCount }}</span>
                            @endif
                        </a>
                        <div class="relative" id="profile-dropdown">
                            <button class="flex items-center space-x-2 text-gray-300 hover:text-white transition-smooth group" id="profile-button">
                                <div class="w-8 h-8 bg-gradient-to-br from-red-600 to-red-700 rounded-full flex items-center justify-center font-bold transition-smooth group-hover:shadow-lg group-hover:shadow-red-600/50">
                                    {{ substr(auth()->user()->name, 0, 1) }}
                                </div>
                                <span class="hidden lg:inline text-sm">{{ auth()->user()->name }}</span>
                                <svg class="w-4 h-4 transition-transform duration-300" id="profile-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                            <div class="hidden absolute right-0 mt-3 w-48 bg-gray-900/90 backdrop-blur-md rounded-xl shadow-xl border border-red-900/20 slide-in-right opacity-0 transform scale-95 transition-all duration-200" id="profile-menu">
                                @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2.5 text-sm text-gray-300 hover:bg-red-600/15 hover:text-white transition-smooth rounded-t-xl">
                                    <i class="fas fa-tachometer-alt mr-2"></i>Admin Dashboard
                                </a>
                                @endif
                                <a href="{{ route('orders.index') }}" class="block px-4 py-2.5 text-sm text-gray-300 hover:bg-red-600/15 hover:text-white transition-smooth">
                                    <i class="fas fa-shopping-bag mr-2"></i>Pesanan Saya
                                </a>
                                <a href="{{ route('user.profile') }}" class="block px-4 py-2.5 text-sm text-gray-300 hover:bg-red-600/15 hover:text-white transition-smooth">
                                    <i class="fas fa-user mr-2"></i>Profile
                                </a>
                                <a href="{{ route('user.settings') }}" class="block px-4 py-2.5 text-sm text-gray-300 hover:bg-red-600/15 hover:text-white transition-smooth">
                                    <i class="fas fa-cog mr-2"></i>Settings
                                </a>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2.5 text-sm text-gray-300 hover:bg-red-600/15 hover:text-white transition-smooth rounded-b-xl">
                                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="flex items-center space-x-1.5 text-gray-300 hover:text-white transition-smooth group text-sm">
                            <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            <span class="hidden sm:inline">Login</span>
                        </a>
                        <a href="{{ route('register') }}" class="bg-gradient-to-r from-red-600 to-red-500 hover:from-red-500 hover:to-red-600 text-white px-5 py-2 rounded-lg transition-all btn-ripple hover:scale-105 shadow-lg shadow-red-600/20 hover:shadow-red-600/30 text-sm font-medium">
                            Daftar
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Mobile Menu -->
    <div class="md:hidden bg-black/95 backdrop-blur-md border-b border-red-900/20 hidden" id="mobile-menu">
        <div class="container mx-auto px-4 py-4">
            <div class="flex flex-col space-y-4">
                <a href="{{ route('home') }}" class="text-gray-300 hover:text-white transition-all py-2">Home</a>
                <a href="{{ route('products') }}" class="text-gray-300 hover:text-white transition-all py-2">Product</a>
                <a href="{{ route('about') }}" class="text-gray-300 hover:text-white transition-all py-2">About</a>
                <a href="{{ route('help') }}" class="text-gray-300 hover:text-white transition-all py-2">Help</a>
            </div>
        </div>
    </div>

    <!-- Content -->
    <main>
        @if(session('success'))
            <div class="container mx-auto px-4 mt-4">
                <div class="bg-green-600/20 border border-green-600 text-green-400 px-4 py-3 rounded-lg toast flex items-center">
                    <i class="fas fa-check-circle mr-3 text-xl"></i>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif
        
        @if(session('error'))
            <div class="container mx-auto px-4 mt-4">
                <div class="bg-red-600/20 border border-red-600 text-red-400 px-4 py-3 rounded-lg toast flex items-center">
                    <i class="fas fa-exclamation-circle mr-3 text-xl"></i>
                    <span>{{ session('error') }}</span>
                </div>
            </div>
        @endif
        
        @yield('content')
    </main>
    <!-- Footer -->
    <footer class="bg-black/50 border-t border-red-900/20 mt-20">
        <div class="container mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 fade-in">
                <div>
                    <h3 class="text-xl font-bold mb-4 gradient-text">Explore</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Administration</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Fire Services</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Business & Taxation</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="text-xl font-bold mb-4 gradient-text">Departments</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Health & Safety</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Housing & Land</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Legal & Finance</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="text-xl font-bold mb-4 gradient-text">Contact</h3>
                    <p class="text-gray-400">Jl. Lorem Ipsum No.1, Sit Amet,<br>Kabupaten Consectetur Adipiscing, Elit</p>
                    <div class="mt-4 space-y-2">
                        <p class="text-gray-400 flex items-center">
                            <i class="fas fa-envelope mr-2"></i>golanding123@gmail.com
                        </p>
                        <p class="text-gray-400 flex items-center">
                            <i class="fas fa-phone mr-2"></i>(0755) 21200
                        </p>
                    </div>
                </div>
                
                <div>
                    <div class="bg-gray-900 rounded-lg p-4">
                        <p class="text-sm text-gray-400 mb-4">Jl. Lorem Ipsum No.1, Sit Amet, Kabupaten Consectetur Adipiscing, Elit</p>
                        <div class="flex space-x-3">
                            <a href="#" class="w-10 h-10 bg-red-600 hover:bg-red-700 rounded-full flex items-center justify-center transition-all hover:scale-110">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="#" class="w-10 h-10 bg-red-600 hover:bg-red-700 rounded-full flex items-center justify-center transition-all hover:scale-110">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="#" class="w-10 h-10 bg-red-600 hover:bg-red-700 rounded-full flex items-center justify-center transition-all hover:scale-110">
                                <i class="fab fa-instagram"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-red-900/20 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2024 GoLanding. All rights reserved. Made with <span class="text-red-600">❤</span> by GoLanding Team</p>
            </div>
        </div>
    </footer>
    <!-- Back to Top Button -->
    <button id="backToTop" class="fixed bottom-8 right-8 bg-red-600 hover:bg-red-700 text-white w-12 h-12 rounded-full shadow-lg hidden transition-all hover:scale-110 glow">
        <i class="fas fa-arrow-up"></i>
    </button>
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('navbar-scrolled');
            } else {
                navbar.classList.remove('navbar-scrolled');
            }
        });
        // Back to top button
        const backToTop = document.getElementById('backToTop');
        window.addEventListener('scroll', function() {
            if (window.scrollY > 300) {
                backToTop.classList.remove('hidden');
                backToTop.classList.add('fade-in');
            } else {
                backToTop.classList.add('hidden');
            }
        });
        backToTop.addEventListener('click', function() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
        // Auto hide notifications
        setTimeout(function() {
            const toasts = document.querySelectorAll('.toast');
            toasts.forEach(toast => {
                toast.classList.add('hide');
                setTimeout(() => toast.remove(), 500);
            });
        }, 5000);
        // Add loading state to forms
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function() {
                const button = form.querySelector('button[type="submit"]');
                if (button) {
                    button.disabled = true;
                    button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Loading...';
                }
            });
        });

        // Profile dropdown with improved hover behavior
        const profileDropdown = document.getElementById('profile-dropdown');
        const profileButton = document.getElementById('profile-button');
        const profileMenu = document.getElementById('profile-menu');
        const profileArrow = document.getElementById('profile-arrow');

        let hideTimeout;

        function showMenu() {
            clearTimeout(hideTimeout);
            profileMenu.classList.remove('hidden');
            // Force reflow for animation
            profileMenu.offsetHeight;
            profileMenu.classList.remove('opacity-0', 'scale-95');
            profileMenu.classList.add('opacity-100', 'scale-100');
            profileArrow.classList.add('rotate-180');
        }

        function hideMenu() {
            profileMenu.classList.remove('opacity-100', 'scale-100');
            profileMenu.classList.add('opacity-0', 'scale-95');
            profileArrow.classList.remove('rotate-180');
            hideTimeout = setTimeout(() => {
                profileMenu.classList.add('hidden');
            }, 200); // Match transition duration
        }

        function handleMouseEnter() {
            showMenu();
        }

        function handleMouseLeave() {
            hideTimeout = setTimeout(() => {
                if (!profileDropdown.matches(':hover')) {
                    hideMenu();
                }
            }, 100); // Small delay to prevent flickering
        }

        // Add event listeners
        profileDropdown.addEventListener('mouseenter', handleMouseEnter);
        profileDropdown.addEventListener('mouseleave', handleMouseLeave);

        // Handle clicks outside to close menu
        document.addEventListener('click', function(e) {
            if (!profileDropdown.contains(e.target)) {
                hideMenu();
            }
        });

        // Handle escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && !profileMenu.classList.contains('hidden')) {
                hideMenu();
            }
        });
    </script>
    @stack('scripts')
</body>
</html>