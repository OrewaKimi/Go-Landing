<!-- resources/views/admin/layouts/app.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - GoLanding Seller Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        
        * {
            font-family: 'Inter', sans-serif;
        }
        
        body {
            background: #0a0a0a;
        }

        /* Sidebar Animations */
        .sidebar-item {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }
        
        .sidebar-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 4px;
            background: linear-gradient(180deg, #ef4444 0%, #dc2626 100%);
            transform: scaleY(0);
            transition: transform 0.3s ease;
        }

        .sidebar-item.active {
            background: linear-gradient(90deg, rgba(239, 68, 68, 0.2) 0%, transparent 100%);
            color: white;
        }
        
        .sidebar-item.active::before {
            transform: scaleY(1);
        }

        .sidebar-item:hover:not(.active) {
            background: rgba(239, 68, 68, 0.1);
            transform: translateX(5px);
        }

        /* Chart Animation */
        .chart-bar {
            animation: growUp 0.8s ease-out;
        }

        @keyframes growUp {
            from {
                transform: scaleY(0);
                transform-origin: bottom;
            }
            to {
                transform: scaleY(1);
                transform-origin: bottom;
            }
        }

        /* Card Hover */
        .stat-card {
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(239, 68, 68, 0.3);
        }

        /* Pulse Animation */
        .pulse-dot {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        @keyframes pulse {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: 0.5;
            }
        }

        /* Fade In */
        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Slide In */
        .slide-in {
            animation: slideIn 0.4s ease-out;
        }

        @keyframes slideIn {
            from {
                transform: translateX(-20px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        /* Loading Spinner */
        .spinner {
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

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #1a1a1a;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #ef4444 0%, #dc2626 100%);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(180deg, #dc2626 0%, #b91c1c 100%);
        }

        /* Button Ripple */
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

        /* Tooltip */
        .tooltip {
            position: relative;
        }

        .tooltip:hover::after {
            content: attr(data-tooltip);
            position: absolute;
            left: 100%;
            top: 50%;
            transform: translateY(-50%);
            margin-left: 10px;
            padding: 5px 10px;
            background: #1f2937;
            color: white;
            border-radius: 4px;
            white-space: nowrap;
            font-size: 12px;
            z-index: 100;
            animation: fadeIn 0.3s ease;
        }

        /* Glow Effect */
        .glow {
            box-shadow: 0 0 20px rgba(239, 68, 68, 0.5);
            animation: glow 2s ease-in-out infinite;
        }

        @keyframes glow {
            0%, 100% {
                box-shadow: 0 0 20px rgba(239, 68, 68, 0.5);
            }
            50% {
                box-shadow: 0 0 30px rgba(239, 68, 68, 0.8);
            }
        }

        /* Skeleton Loading */
        .skeleton {
            background: linear-gradient(90deg, #1a1a1a 25%, #2a2a2a 50%, #1a1a1a 75%);
            background-size: 200% 100%;
            animation: shimmer 1.5s infinite;
        }

        @keyframes shimmer {
            0% {
                background-position: 200% 0;
            }
            100% {
                background-position: -200% 0;
            }
        }

        /* Number Counter Animation */
        .counter {
            animation: countUp 1s ease-out;
        }

        @keyframes countUp {
            from {
                opacity: 0;
                transform: scale(0.5);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
    </style>
</head>
<body class="text-white">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-[#1a1a1a] border-r border-gray-800 flex flex-col fixed h-screen z-50 slide-in">
            <!-- Logo -->
            <div class="p-6 border-b border-gray-800">
                <div class="flex items-center space-x-2 group cursor-pointer">
                    <span class="text-white text-2xl font-bold transition-transform group-hover:scale-110">Go</span>
                    <span class="text-red-600 text-2xl font-bold transition-transform group-hover:scale-110">Landing</span>
                </div>
                <p class="text-gray-400 text-sm mt-1">Seller Dashboard</p>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
                <a href="{{ route('admin.dashboard') }}" 
                   class="sidebar-item flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'active' : 'text-gray-400' }}">
                    <i class="fas fa-th-large w-5"></i>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('admin.products.index') }}"
                   class="sidebar-item flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.products.*') ? 'active' : 'text-gray-400' }}">
                    <i class="fas fa-box w-5"></i>
                    <span>Template Saya</span>
                </a>

                <a href="{{ route('admin.sales.index') }}"
                   class="sidebar-item flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.sales.*') ? 'active' : 'text-gray-400' }}">
                    <i class="fas fa-chart-line w-5"></i>
                    <span>Penjualan</span>
                </a>

                <a href="{{ route('admin.withdrawals.index') }}"
                   class="sidebar-item flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.withdrawals.*') ? 'active' : 'text-gray-400' }}">
                    <i class="fas fa-dollar-sign w-5"></i>
                    <span>Penarikan</span>
                </a>

                <a href="{{ route('admin.reviews.index') }}"
                   class="sidebar-item flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.reviews.*') ? 'active' : 'text-gray-400' }}">
                    <i class="fas fa-star w-5"></i>
                    <span>Reviews</span>
                </a>

                <a href="{{ route('admin.analytics.index') }}"
                   class="sidebar-item flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.analytics.*') ? 'active' : 'text-gray-400' }}">
                    <i class="fas fa-chart-bar w-5"></i>
                    <span>Analytics</span>
                </a>

                <a href="{{ route('admin.settings.index') }}"
                   class="sidebar-item flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.settings.*') ? 'active' : 'text-gray-400' }}">
                    <i class="fas fa-cog w-5"></i>
                    <span>Settings</span>
                </a>

                <div class="border-t border-gray-800 my-4"></div>

                <a href="{{ route('home') }}" 
                   class="sidebar-item flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-400">
                    <i class="fas fa-store w-5"></i>
                    <span>View Store</span>
                    <i class="fas fa-external-link-alt ml-auto text-xs"></i>
                </a>
            </nav>

            <!-- Logout -->
            <div class="p-4 border-t border-gray-800">
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="sidebar-item flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-400 w-full hover:text-red-400">
                        <i class="fas fa-sign-out-alt w-5"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 ml-64">
            <!-- Top Bar -->
            <header class="bg-[#1a1a1a] border-b border-gray-800 sticky top-0 z-40 fade-in">
                <div class="flex items-center justify-between px-6 py-4">
                    <!-- Search Bar -->
                    <div class="flex-1 max-w-xl">
                        <div class="relative">
                            <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            <input type="text" 
                                   placeholder="Cari template, transaksi..." 
                                   class="w-full bg-[#0a0a0a] border border-gray-800 rounded-lg pl-12 pr-4 py-2.5 text-white placeholder-gray-500 focus:outline-none focus:border-red-600 transition-all"
                                   id="searchInput">
                        </div>
                    </div>

                    <!-- Right Side -->
                    <div class="flex items-center space-x-4">
                        <!-- Notifications -->
                        <button class="relative p-2 hover:bg-gray-800 rounded-lg transition-all group">
                            <i class="fas fa-bell text-gray-400 text-lg group-hover:text-white transition-colors"></i>
                            <span class="absolute top-1 right-1 w-2 h-2 bg-red-600 rounded-full pulse-dot"></span>
                        </button>

                        <!-- User Profile -->
                        <div class="flex items-center space-x-3 pl-4 border-l border-gray-800 relative" id="profile-container">
                            <div class="text-right">
                                <p class="font-semibold text-sm">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-gray-400">Administrator</p>
                            </div>
                            <div class="w-10 h-10 bg-gradient-to-br from-red-600 to-red-700 rounded-full flex items-center justify-center font-bold cursor-pointer transition-transform hover:scale-110" id="profile-button">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>

                            <!-- Dropdown -->
                            <div class="hidden absolute right-0 top-full mt-2 w-48 bg-gray-900 rounded-lg shadow-xl border border-gray-800 slide-in opacity-0 transform scale-95 transition-all duration-200" id="profile-dropdown">
                                <a href="{{ route('home') }}" class="block px-4 py-2 text-sm text-gray-300 hover:bg-gray-800 rounded-t-lg transition">
                                    <i class="fas fa-store mr-2"></i>View Store
                                </a>
                                <a href="#" class="block px-4 py-2 text-sm text-gray-300 hover:bg-gray-800 transition">
                                    <i class="fas fa-user mr-2"></i>Profile
                                </a>
                                <a href="#" class="block px-4 py-2 text-sm text-gray-300 hover:bg-gray-800 transition">
                                    <i class="fas fa-cog mr-2"></i>Settings
                                </a>
                                <form action="{{ route('admin.logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-400 hover:bg-gray-800 rounded-b-lg transition">
                                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <div class="p-6 fade-in">
                @if(session('success'))
                <div class="bg-green-600/20 border border-green-600 text-green-400 px-4 py-3 rounded-lg mb-6 flex items-center slide-in">
                    <i class="fas fa-check-circle mr-3 text-xl"></i>
                    <span>{{ session('success') }}</span>
                    <button onclick="this.parentElement.remove()" class="ml-auto text-green-400 hover:text-green-300">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                @endif

                @if(session('error'))
                <div class="bg-red-600/20 border border-red-600 text-red-400 px-4 py-3 rounded-lg mb-6 flex items-center slide-in">
                    <i class="fas fa-exclamation-circle mr-3 text-xl"></i>
                    <span>{{ session('error') }}</span>
                    <button onclick="this.parentElement.remove()" class="ml-auto text-red-400 hover:text-red-300">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    <!-- Loading Overlay -->
    <div id="loadingOverlay" class="hidden fixed inset-0 bg-black/80 backdrop-blur-sm z-50 flex items-center justify-center">
        <div class="text-center">
            <div class="spinner mx-auto mb-4"></div>
            <p class="text-gray-400">Loading...</p>
        </div>
    </div>

    <script>
        // Auto hide notifications
        setTimeout(() => {
            document.querySelectorAll('.slide-in').forEach(el => {
                if (el.classList.contains('bg-green-600') || el.classList.contains('bg-red-600')) {
                    el.style.opacity = '0';
                    el.style.transform = 'translateX(100%)';
                    setTimeout(() => el.remove(), 300);
                }
            });
        }, 5000);

        // Search functionality
        document.getElementById('searchInput')?.addEventListener('input', function(e) {
            // Add your search logic here
            console.log('Searching:', e.target.value);
        });

        // Number counter animation
        function animateCounter(element) {
            const target = parseInt(element.innerText.replace(/\D/g, ''));
            const duration = 1000;
            const step = target / (duration / 16);
            let current = 0;
            
            const timer = setInterval(() => {
                current += step;
                if (current >= target) {
                    element.innerText = target.toLocaleString('id-ID');
                    clearInterval(timer);
                } else {
                    element.innerText = Math.floor(current).toLocaleString('id-ID');
                }
            }, 16);
        }

        // Animate counters on page load
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.counter').forEach(animateCounter);
        });

        // Loading overlay for forms
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function() {
                document.getElementById('loadingOverlay').classList.remove('hidden');
            });
        });

        // Profile dropdown functionality
        const profileContainer = document.getElementById('profile-container');
        const profileDropdown = document.getElementById('profile-dropdown');
        let dropdownTimeout;

        function showDropdown() {
            clearTimeout(dropdownTimeout);
            profileDropdown.classList.remove('hidden');
            // Force reflow
            profileDropdown.offsetHeight;
            profileDropdown.classList.remove('opacity-0', 'scale-95');
            profileDropdown.classList.add('opacity-100', 'scale-100');
        }

        function hideDropdown() {
            profileDropdown.classList.remove('opacity-100', 'scale-100');
            profileDropdown.classList.add('opacity-0', 'scale-95');
            dropdownTimeout = setTimeout(() => {
                profileDropdown.classList.add('hidden');
            }, 200); // Match transition duration
        }

        // Show dropdown on hover
        profileContainer.addEventListener('mouseenter', showDropdown);
        profileDropdown.addEventListener('mouseenter', showDropdown);

        // Hide dropdown when mouse leaves both elements
        profileContainer.addEventListener('mouseleave', function(e) {
            // Check if mouse is moving to dropdown
            const rect = profileDropdown.getBoundingClientRect();
            const isOverDropdown = e.clientX >= rect.left && e.clientX <= rect.right &&
                                 e.clientY >= rect.top && e.clientY <= rect.bottom;

            if (!isOverDropdown) {
                hideDropdown();
            }
        });

        profileDropdown.addEventListener('mouseleave', hideDropdown);
    </script>

    @stack('scripts')
</body>
</html>