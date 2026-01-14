@extends('layouts.app')

@section('title', 'Bantuan & Dukungan - GoLanding')

@section('content')
<!-- Hero Section -->
<section class="relative min-h-[60vh] flex items-center py-20 overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-red-900/20 via-transparent to-red-800/10"></div>
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_30%_20%,rgba(239,68,68,0.1),transparent_60%)]"></div>
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_70%_80%,rgba(239,68,68,0.08),transparent_60%)]"></div>

    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-1/4 left-1/4 w-3 h-3 bg-red-500 rounded-full animate-float opacity-60"></div>
        <div class="absolute top-1/3 right-1/4 w-2 h-2 bg-red-400 rounded-full animate-float-delayed opacity-40"></div>
        <div class="absolute bottom-1/4 left-1/3 w-2.5 h-2.5 bg-red-600 rounded-full animate-float-slow opacity-50"></div>
    </div>

    <div class="container mx-auto px-4 relative z-10">
        <div class="max-w-3xl mx-auto text-center animate-fade-in-up">
            <div class="inline-block mb-6 animate-zoom-in">
                <span class="inline-flex items-center gap-2 bg-gradient-to-r from-red-600/15 to-red-500/15 backdrop-blur-md text-red-300 px-4 py-2 rounded-full text-sm font-semibold border border-red-500/25 shadow-lg shadow-red-500/5 transition-smooth hover:shadow-red-500/15 hover:border-red-500/40">
                    <div class="relative">
                        <div class="w-2 h-2 bg-red-500 rounded-full animate-pulse"></div>
                        <div class="absolute inset-0 w-2 h-2 bg-red-400 rounded-full animate-ping opacity-75"></div>
                    </div>
                    <span class="bg-gradient-to-r from-red-400 to-red-300 bg-clip-text text-transparent font-bold">
                        Pusat Bantuan 24/7
                    </span>
                </span>
            </div>
            <h1 class="text-5xl md:text-6xl lg:text-7xl font-black mb-6 leading-tight tracking-tight">
                <span class="text-white">Bantuan &</span>
                <span class="bg-gradient-to-r from-red-400 via-red-500 to-red-600 bg-clip-text text-transparent animate-gradient-x"> Dukungan</span>
            </h1>
            <p class="text-lg md:text-xl text-gray-300 max-w-2xl mx-auto leading-relaxed font-light transition-smooth hover:text-gray-200">
                Temukan jawaban cepat atau hubungi tim kami
            </p>
        </div>
    </div>
</section>

<!-- Search Bar -->
<section class="py-8 -mt-4 relative z-10">
    <div class="container mx-auto px-4">
        <div class="max-w-2xl mx-auto animate-fade-in-up animation-delay-200">
            <div class="relative group">
                <div class="absolute inset-0 bg-gradient-to-r from-red-600/15 to-red-500/15 rounded-2xl blur-xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                <div class="relative bg-gray-900/60 backdrop-blur-xl border border-red-500/20 rounded-2xl shadow-2xl shadow-red-500/5 hover:shadow-red-500/15 transition-smooth hover:border-red-400/40 hover:bg-gray-900/80">
                    <div class="absolute inset-y-0 left-6 flex items-center pointer-events-none">
                        <svg class="w-6 h-6 text-gray-400 group-focus-within:text-red-400 transition-all duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input 
                        type="text" 
                        placeholder="Cari pertanyaan atau topik..." 
                        class="w-full bg-transparent pl-16 pr-6 py-5 text-white placeholder-gray-400 focus:outline-none focus:ring-0 text-lg rounded-2xl transition-smooth">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-24 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-b from-transparent via-red-900/3 to-transparent"></div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center mb-16 animate-on-scroll">
            <h2 class="text-4xl lg:text-5xl font-black mb-6 leading-tight">
                <span class="text-white">Pertanyaan</span> <span class="bg-gradient-to-r from-red-400 to-red-600 bg-clip-text text-transparent">Umum</span>
            </h2>
            <p class="text-lg md:text-xl text-gray-300 max-w-2xl mx-auto leading-relaxed font-light">
                Jawaban untuk pertanyaan yang sering ditanyakan
            </p>
        </div>

        <div class="max-w-3xl mx-auto space-y-4">
            <details class="group bg-gradient-to-br from-gray-900/70 to-gray-900/50 backdrop-blur-xl border border-red-900/15 hover:border-red-600/30 rounded-xl p-6 transition-all duration-200 hover:shadow-xl hover:shadow-red-600/10">
                <summary class="font-semibold cursor-pointer text-white flex items-center justify-between gap-4">
                    <span class="flex-1">Bagaimana cara membeli template?</span>
                    <svg class="w-5 h-5 text-gray-400 transition-transform group-open:rotate-180 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </summary>
                <p class="mt-4 text-gray-300 leading-relaxed text-base font-light">
                    Untuk membeli template, Anda perlu membuat akun terlebih dahulu. Setelah login, pilih template yang diinginkan,
                    klik tombol "Add to Cart", lalu lakukan checkout. Pembayaran dapat dilakukan melalui berbagai metode yang tersedia.
                </p>
            </details>

            <details class="group bg-gradient-to-br from-gray-900/70 to-gray-900/50 backdrop-blur-xl border border-red-900/15 hover:border-red-600/30 rounded-xl p-6 transition-all duration-200 hover:shadow-xl hover:shadow-red-600/10">
                <summary class="font-semibold cursor-pointer text-white flex items-center justify-between gap-4">
                    <span class="flex-1">Apakah template sudah responsif?</span>
                    <svg class="w-5 h-5 text-gray-400 transition-transform group-open:rotate-180 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </summary>
                <p class="mt-4 text-gray-300 leading-relaxed text-base font-light">
                    Ya, semua template di GoLanding sudah dioptimalkan untuk semua ukuran perangkat (desktop, tablet, dan mobile).
                    Template menggunakan teknologi responsive design yang akan menyesuaikan tampilan secara otomatis.
                </p>
            </details>

            <details class="group bg-gradient-to-br from-gray-900/70 to-gray-900/50 backdrop-blur-xl border border-red-900/15 hover:border-red-600/30 rounded-xl p-6 transition-all duration-200 hover:shadow-xl hover:shadow-red-600/10">
                <summary class="font-semibold cursor-pointer text-white flex items-center justify-between gap-4">
                    <span class="flex-1">Bagaimana cara download template setelah pembelian?</span>
                    <svg class="w-5 h-5 text-gray-400 transition-transform group-open:rotate-180 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </summary>
                <p class="mt-4 text-gray-300 leading-relaxed text-base font-light">
                    Setelah pembayaran berhasil, Anda akan menerima email konfirmasi dengan link download. Anda juga dapat
                    mengakses template yang sudah dibeli melalui dashboard akun Anda di menu "Pesanan Saya".
                </p>
            </details>

            <details class="group bg-gradient-to-br from-gray-900/70 to-gray-900/50 backdrop-blur-xl border border-red-900/15 hover:border-red-600/30 rounded-xl p-6 transition-all duration-200 hover:shadow-xl hover:shadow-red-600/10">
                <summary class="font-semibold cursor-pointer text-white flex items-center justify-between gap-4">
                    <span class="flex-1">Apakah ada dukungan teknis?</span>
                    <svg class="w-5 h-5 text-gray-400 transition-transform group-open:rotate-180 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </summary>
                <p class="mt-4 text-gray-300 leading-relaxed text-base font-light">
                    Ya, kami menyediakan dukungan teknis melalui email dan live chat. Setiap template juga dilengkapi dengan
                    dokumentasi lengkap dan file README yang menjelaskan cara instalasi dan penggunaan.
                </p>
            </details>

            <details class="group bg-gradient-to-br from-gray-900/70 to-gray-900/50 backdrop-blur-xl border border-red-900/15 hover:border-red-600/30 rounded-xl p-6 transition-all duration-200 hover:shadow-xl hover:shadow-red-600/10">
                <summary class="font-semibold cursor-pointer text-white flex items-center justify-between gap-4">
                    <span class="flex-1">Bisakah saya request refund?</span>
                    <svg class="w-5 h-5 text-gray-400 transition-transform group-open:rotate-180 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </summary>
                <p class="mt-4 text-gray-300 leading-relaxed text-base font-light">
                    Refund dapat diminta dalam waktu 30 hari setelah pembelian dengan syarat template belum didownload.
                    Untuk template gratis, refund tidak berlaku. Silakan hubungi tim dukungan kami untuk proses refund.
                </p>
            </details>

            <details class="group bg-gradient-to-br from-gray-900/70 to-gray-900/50 backdrop-blur-xl border border-red-900/15 hover:border-red-600/30 rounded-xl p-6 transition-all duration-200 hover:shadow-xl hover:shadow-red-600/10">
                <summary class="font-semibold cursor-pointer text-white flex items-center justify-between gap-4">
                    <span class="flex-1">Apakah template bisa dikustomisasi?</span>
                    <svg class="w-5 h-5 text-gray-400 transition-transform group-open:rotate-180 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </summary>
                <p class="mt-4 text-gray-300 leading-relaxed text-base font-light">
                    Ya, semua template dapat dikustomisasi sesuai kebutuhan Anda. Template dibangun dengan kode yang bersih
                    dan terstruktur, sehingga mudah dimodifikasi. Kami juga menyediakan layanan kustomisasi berbayar jika diperlukan.
                </p>
            </details>

            <details class="group bg-gradient-to-br from-gray-900/70 to-gray-900/50 backdrop-blur-xl border border-red-900/15 hover:border-red-600/30 rounded-xl p-6 transition-all duration-200 hover:shadow-xl hover:shadow-red-600/10">
                <summary class="font-semibold cursor-pointer text-white flex items-center justify-between gap-4">
                    <span class="flex-1">Teknologi apa yang digunakan?</span>
                    <svg class="w-5 h-5 text-gray-400 transition-transform group-open:rotate-180 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </summary>
                <p class="mt-4 text-gray-300 leading-relaxed text-base font-light">
                    Template kami menggunakan teknologi web modern seperti HTML5, CSS3, JavaScript, dan framework seperti
                    Bootstrap, Tailwind CSS, atau framework JavaScript populer. Setiap template dioptimalkan untuk performa dan SEO.
                </p>
            </details>

            <details class="group bg-gradient-to-br from-gray-900/70 to-gray-900/50 backdrop-blur-xl border border-red-900/15 hover:border-red-600/30 rounded-xl p-6 transition-all duration-200 hover:shadow-xl hover:shadow-red-600/10">
                <summary class="font-semibold cursor-pointer text-white flex items-center justify-between gap-4">
                    <span class="flex-1">Apakah ada template gratis?</span>
                    <svg class="w-5 h-5 text-gray-400 transition-transform group-open:rotate-180 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </summary>
                <p class="mt-4 text-gray-300 leading-relaxed text-base font-light">
                    Ya, kami menyediakan beberapa template gratis berkualitas untuk membantu Anda memulai. Template gratis
                    memiliki fitur yang sama dengan template berbayar, namun dengan opsi kustomisasi yang lebih terbatas.
                </p>
            </details>
        </div>
    </div>
</section>

<!-- Contact Support Section -->
<section class="py-24 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-b from-transparent via-red-900/3 to-transparent"></div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center mb-16 animate-on-scroll">
            <h2 class="text-4xl lg:text-5xl font-black mb-6 leading-tight">
                <span class="text-white">Butuh Bantuan</span> <span class="bg-gradient-to-r from-red-400 to-red-600 bg-clip-text text-transparent">Lebih Lanjut?</span>
            </h2>
            <p class="text-lg md:text-xl text-gray-300 max-w-2xl mx-auto leading-relaxed font-light">
                Tim dukungan kami siap membantu Anda
            </p>
        </div>

        <div class="grid md:grid-cols-2 gap-8 max-w-3xl mx-auto">
            <!-- Email Support -->
            <div class="group bg-gradient-to-br from-gray-900/70 to-gray-900/50 backdrop-blur-xl border border-red-900/15 hover:border-red-600/30 rounded-2xl p-8 transition-all duration-200 hover:shadow-xl hover:shadow-red-600/15 animate-on-scroll-scale">
                <div class="flex items-start gap-4 mb-6">
                    <div class="w-14 h-14 bg-gradient-to-br from-red-600/20 to-red-500/10 rounded-xl flex items-center justify-center flex-shrink-0 group-hover:from-red-600/30 group-hover:to-red-500/20 transition-colors">
                        <svg class="w-7 h-7 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-white mb-1">Email Support</h3>
                        <span class="text-xs text-gray-400 font-light">Respon dalam 24 jam</span>
                    </div>
                </div>
                <p class="text-gray-300 text-base mb-6 leading-relaxed font-light">
                    Kirim email untuk pertanyaan teknis, masalah pembelian, atau dukungan lainnya.
                </p>
                <a href="mailto:golanding123@gmail.com" class="inline-flex items-center gap-2 text-red-400 hover:text-red-300 font-medium text-base transition-colors">
                    golanding123@gmail.com
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                    </svg>
                </a>
            </div>

            <!-- Live Chat -->
            <div class="group bg-gradient-to-br from-gray-900/70 to-gray-900/50 backdrop-blur-xl border border-red-900/15 hover:border-red-600/30 rounded-2xl p-8 transition-all duration-200 hover:shadow-xl hover:shadow-red-600/15 animate-on-scroll-scale">
                <div class="flex items-start gap-4 mb-6">
                    <div class="w-14 h-14 bg-gradient-to-br from-red-600/20 to-red-500/10 rounded-xl flex items-center justify-center flex-shrink-0 group-hover:from-red-600/30 group-hover:to-red-500/20 transition-colors">
                        <svg class="w-7 h-7 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-white mb-1">Live Chat</h3>
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                            <span class="text-xs text-gray-400 font-light">Online sekarang</span>
                        </div>
                    </div>
                </div>
                <p class="text-gray-300 text-base mb-6 leading-relaxed font-light">
                    Chat langsung dengan tim dukungan kami untuk bantuan cepat dan real-time.
                </p>
                <a href="{{ route('chat') }}" class="inline-flex items-center gap-2 text-red-400 hover:text-red-300 font-medium text-base transition-colors">
                    Mulai Chat
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Quick Links Section -->
<section class="py-24 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-b from-transparent via-red-900/3 to-transparent"></div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center mb-16 animate-on-scroll">
            <h2 class="text-4xl lg:text-5xl font-black mb-6 leading-tight">
                <span class="text-white">Link</span> <span class="bg-gradient-to-r from-red-400 to-red-600 bg-clip-text text-transparent">Berguna</span>
            </h2>
            <p class="text-lg md:text-xl text-gray-300 max-w-2xl mx-auto leading-relaxed font-light">
                Akses cepat ke halaman penting
            </p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 max-w-4xl mx-auto">
            <!-- Products Link -->
            <a href="{{ route('products') }}" class="group bg-gradient-to-br from-gray-900/70 to-gray-900/50 backdrop-blur-xl border border-red-900/15 hover:border-red-600/30 rounded-xl p-6 transition-all duration-200 hover:shadow-xl hover:shadow-red-600/15 hover:-translate-y-1 animate-on-scroll-scale">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-red-600/20 to-red-500/10 rounded-xl flex items-center justify-center flex-shrink-0 group-hover:from-red-600/30 group-hover:to-red-500/20 transition-colors">
                        <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold mb-1 text-white group-hover:text-red-400 transition-colors">Semua Produk</h3>
                        <p class="text-gray-400 text-xs font-light">Jelajahi template</p>
                    </div>
                </div>
            </a>

            <!-- About Link -->
            <a href="{{ route('about') }}" class="group bg-gradient-to-br from-gray-900/70 to-gray-900/50 backdrop-blur-xl border border-red-900/15 hover:border-red-600/30 rounded-xl p-6 transition-all duration-200 hover:shadow-xl hover:shadow-red-600/15 hover:-translate-y-1 animate-on-scroll-scale">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-red-600/20 to-red-500/10 rounded-xl flex items-center justify-center flex-shrink-0 group-hover:from-red-600/30 group-hover:to-red-500/20 transition-colors">
                        <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold mb-1 text-white group-hover:text-red-400 transition-colors">Tentang Kami</h3>
                        <p class="text-gray-400 text-xs font-light">Kenali GoLanding</p>
                    </div>
                </div>
            </a>

            <!-- Support Link -->
            <a href="mailto:golanding123@gmail.com" class="group bg-gradient-to-br from-gray-900/70 to-gray-900/50 backdrop-blur-xl border border-red-900/15 hover:border-red-600/30 rounded-xl p-6 transition-all duration-200 hover:shadow-xl hover:shadow-red-600/15 hover:-translate-y-1 sm:col-span-2 lg:col-span-1 animate-on-scroll-scale">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-red-600/20 to-red-500/10 rounded-xl flex items-center justify-center flex-shrink-0 group-hover:from-red-600/30 group-hover:to-red-500/20 transition-colors">
                        <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192L5.636 18.364M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold mb-1 text-white group-hover:text-red-400 transition-colors">Dukungan</h3>
                        <p class="text-gray-400 text-xs font-light">Hubungi tim kami</p>
                    </div>
                </div>
            </a>
        </div>
    </div>
</section>
@endsection