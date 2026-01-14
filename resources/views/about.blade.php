@extends('layouts.app')

@section('title', 'Tentang Kami - GoLanding')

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
        <div class="max-w-4xl mx-auto text-center animate-fade-in-up">
            <div class="inline-block mb-6 animate-zoom-in">
                <span class="inline-flex items-center gap-2 bg-gradient-to-r from-red-600/15 to-red-500/15 backdrop-blur-md text-red-300 px-4 py-2 rounded-full text-sm font-semibold border border-red-500/25 shadow-lg shadow-red-500/5 transition-smooth hover:shadow-red-500/15 hover:border-red-500/40">
                    <span class="bg-gradient-to-r from-red-400 to-red-300 bg-clip-text text-transparent font-bold">
                        Tentang Kami
                    </span>
                </span>
            </div>
            <h1 class="text-5xl md:text-6xl lg:text-7xl font-black mb-6 leading-tight tracking-tight">
                <span class="text-white">Tentang</span> <span class="bg-gradient-to-r from-red-400 via-red-500 to-red-600 bg-clip-text text-transparent animate-gradient-x">GoLanding</span>
            </h1>
            <p class="text-lg md:text-xl text-gray-300 max-w-2xl mx-auto leading-relaxed font-light transition-smooth hover:text-gray-200">
                Platform terpercaya untuk template website berkualitas tinggi sejak 2024
            </p>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="py-24 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-b from-transparent via-red-900/3 to-transparent"></div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div class="animate-fade-in-left">
                <h2 class="text-4xl lg:text-5xl font-black mb-8 leading-tight">
                    <span class="text-white">Siapa</span> <span class="bg-gradient-to-r from-red-400 to-red-600 bg-clip-text text-transparent">Kami?</span>
                </h2>
                <p class="text-gray-300 mb-6 leading-relaxed text-lg font-light">
                    GoLanding adalah platform marketplace template website yang didirikan pada tahun 2024 dengan misi untuk
                    membantu individu, desainer, dan perusahaan dalam menciptakan website yang menakjubkan dengan mudah dan cepat.
                </p>
                <p class="text-gray-300 mb-6 leading-relaxed text-lg font-light">
                    Kami percaya bahwa setiap orang berhak memiliki website yang profesional tanpa harus mengeluarkan biaya
                    yang mahal. Oleh karena itu, kami menyediakan berbagai template website berkualitas tinggi dengan harga
                    terjangkau dan beberapa template gratis untuk memulai.
                </p>
                <p class="text-gray-300 leading-relaxed text-lg font-light">
                    Tim kami terdiri dari desainer dan developer berpengalaman yang terus berinovasi untuk memberikan
                    pengalaman terbaik kepada pengguna kami.
                </p>
            </div>

            <div class="relative animate-fade-in-right">
                <div class="bg-gradient-to-br from-gray-900/70 to-gray-900/50 backdrop-blur-xl rounded-2xl p-8 border border-red-900/15 shadow-2xl shadow-red-600/10 hover:shadow-red-600/20 transition-smooth">
                    <div class="grid grid-cols-2 gap-6">
                        <div class="text-center p-4 rounded-xl bg-gradient-to-br from-red-600/10 to-red-500/5 border border-red-500/15 hover:border-red-400/30 transition-smooth hover:bg-gradient-to-br hover:from-red-600/15 hover:to-red-500/10">
                            <div class="text-4xl font-black bg-gradient-to-r from-red-400 to-red-600 bg-clip-text text-transparent mb-2">500+</div>
                            <div class="text-gray-400 font-medium">Template</div>
                        </div>
                        <div class="text-center p-4 rounded-xl bg-gradient-to-br from-red-600/10 to-red-500/5 border border-red-500/15 hover:border-red-400/30 transition-smooth hover:bg-gradient-to-br hover:from-red-600/15 hover:to-red-500/10">
                            <div class="text-4xl font-black bg-gradient-to-r from-red-400 to-red-600 bg-clip-text text-transparent mb-2">1000+</div>
                            <div class="text-gray-400 font-medium">Pengguna</div>
                        </div>
                        <div class="text-center p-4 rounded-xl bg-gradient-to-br from-red-600/10 to-red-500/5 border border-red-500/15 hover:border-red-400/30 transition-smooth hover:bg-gradient-to-br hover:from-red-600/15 hover:to-red-500/10">
                            <div class="text-4xl font-black bg-gradient-to-r from-red-400 to-red-600 bg-clip-text text-transparent mb-2">50+</div>
                            <div class="text-gray-400 font-medium">Kategori</div>
                        </div>
                        <div class="text-center p-4 rounded-xl bg-gradient-to-br from-red-600/10 to-red-500/5 border border-red-500/15 hover:border-red-400/30 transition-smooth hover:bg-gradient-to-br hover:from-red-600/15 hover:to-red-500/10">
                            <div class="text-4xl font-black bg-gradient-to-r from-red-400 to-red-600 bg-clip-text text-transparent mb-2">4.8★</div>
                            <div class="text-gray-400 font-medium">Rating</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mission Section -->
<section class="py-24 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-b from-transparent via-red-900/3 to-transparent"></div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center mb-16 animate-on-scroll">
            <h2 class="text-4xl lg:text-5xl font-black mb-6 leading-tight">
                <span class="text-white">Misi &</span> <span class="bg-gradient-to-r from-red-400 to-red-600 bg-clip-text text-transparent">Visi Kami</span>
            </h2>
            <p class="text-lg md:text-xl text-gray-300 max-w-2xl mx-auto leading-relaxed font-light">
                Komitmen kami untuk memberikan solusi website terbaik
            </p>
        </div>

        <div class="grid md:grid-cols-2 gap-8 max-w-5xl mx-auto">
            <div class="group relative bg-gradient-to-br from-gray-900/70 to-gray-900/50 backdrop-blur-xl rounded-2xl overflow-hidden border border-red-900/15 hover:border-red-600/30 transition-smooth hover:shadow-xl hover:shadow-red-600/15 p-8 animate-on-scroll-scale">
                <div class="absolute inset-0 bg-gradient-to-br from-red-600/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                <div class="relative z-10">
                    <div class="flex items-center mb-6">
                        <div class="w-14 h-14 bg-gradient-to-br from-red-600/20 to-red-500/10 rounded-full flex items-center justify-center mr-4 group-hover:from-red-600/30 group-hover:to-red-500/20 transition-smooth">
                            <svg class="w-7 h-7 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-white">Misi Kami</h3>
                    </div>
                    <p class="text-gray-300 leading-relaxed text-lg font-light">
                        Memberikan akses mudah dan terjangkau kepada semua orang untuk memiliki website profesional
                        yang dapat meningkatkan bisnis dan personal branding mereka.
                    </p>
                </div>
            </div>

            <div class="group relative bg-gradient-to-br from-gray-900/70 to-gray-900/50 backdrop-blur-xl rounded-2xl overflow-hidden border border-red-900/15 hover:border-red-600/30 transition-smooth hover:shadow-xl hover:shadow-red-600/15 p-8 animate-on-scroll-scale">
                <div class="absolute inset-0 bg-gradient-to-br from-red-600/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                <div class="relative z-10">
                    <div class="flex items-center mb-6">
                        <div class="w-14 h-14 bg-gradient-to-br from-red-600/20 to-red-500/10 rounded-full flex items-center justify-center mr-4 group-hover:from-red-600/30 group-hover:to-red-500/20 transition-smooth">
                            <svg class="w-7 h-7 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-white">Visi Kami</h3>
                    </div>
                    <p class="text-gray-300 leading-relaxed text-lg font-light">
                        Menjadi platform terdepan dalam penyediaan template website yang inovatif dan berkualitas,
                        membantu jutaan orang mewujudkan ide website mereka.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="py-24 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-b from-transparent via-red-900/3 to-transparent"></div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center mb-16 animate-on-scroll">
            <h2 class="text-4xl lg:text-5xl font-black mb-6 leading-tight">
                <span class="text-white">Tim</span> <span class="bg-gradient-to-r from-red-400 to-red-600 bg-clip-text text-transparent">Kami</span>
            </h2>
            <p class="text-lg md:text-xl text-gray-300 max-w-2xl mx-auto leading-relaxed font-light">
                Bertemu dengan tim profesional di balik GoLanding
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-8 max-w-5xl mx-auto">
            <div class="group text-center bg-gradient-to-br from-gray-900/70 to-gray-900/50 backdrop-blur-xl rounded-2xl p-8 border border-red-900/15 hover:border-red-600/30 transition-smooth hover:shadow-xl hover:shadow-red-600/15 animate-on-scroll-scale">
                <div class="w-32 h-32 bg-gradient-to-br from-red-600 to-red-700 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:shadow-lg group-hover:shadow-red-600/40 transition-smooth">
                    <span class="text-white text-3xl font-black">GD</span>
                </div>
                <h3 class="text-2xl font-bold mb-2 text-white">GoLanding Dev</h3>
                <p class="text-red-400 font-semibold mb-4">Founder & CEO</p>
                <p class="text-gray-300 text-base leading-relaxed font-light">
                    Berpengalaman dalam pengembangan web dan desain UI/UX selama 5+ tahun
                </p>
            </div>

            <div class="group text-center bg-gradient-to-br from-gray-900/70 to-gray-900/50 backdrop-blur-xl rounded-2xl p-8 border border-red-900/15 hover:border-red-600/30 transition-smooth hover:shadow-xl hover:shadow-red-600/15 animate-on-scroll-scale">
                <div class="w-32 h-32 bg-gradient-to-br from-red-500 to-orange-600 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:shadow-lg group-hover:shadow-red-600/40 transition-smooth">
                    <span class="text-white text-3xl font-black">DS</span>
                </div>
                <h3 class="text-2xl font-bold mb-2 text-white">Design Studio</h3>
                <p class="text-red-400 font-semibold mb-4">Lead Designer</p>
                <p class="text-gray-300 text-base leading-relaxed font-light">
                    Spesialis dalam desain interface yang user-friendly dan modern
                </p>
            </div>

            <div class="group text-center bg-gradient-to-br from-gray-900/70 to-gray-900/50 backdrop-blur-xl rounded-2xl p-8 border border-red-900/15 hover:border-red-600/30 transition-smooth hover:shadow-xl hover:shadow-red-600/15 animate-on-scroll-scale">
                <div class="w-32 h-32 bg-gradient-to-br from-red-600 to-red-700 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:shadow-lg group-hover:shadow-red-600/40 transition-smooth">
                    <span class="text-white text-3xl font-black">TS</span>
                </div>
                <h3 class="text-2xl font-bold mb-2 text-white">Tech Support</h3>
                <p class="text-red-400 font-semibold mb-4">Customer Support</p>
                <p class="text-gray-300 text-base leading-relaxed font-light">
                    Siap membantu Anda dengan dukungan teknis 24/7
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="py-24 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-b from-transparent via-red-900/3 to-transparent"></div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center mb-16 animate-on-scroll">
            <h2 class="text-4xl lg:text-5xl font-black mb-6 leading-tight">
                <span class="text-white">Hubungi</span> <span class="bg-gradient-to-r from-red-400 to-red-600 bg-clip-text text-transparent">Kami</span>
            </h2>
            <p class="text-lg md:text-xl text-gray-300 max-w-2xl mx-auto leading-relaxed font-light">
                Ada pertanyaan? Kami siap membantu Anda
            </p>
        </div>

        <div class="max-w-5xl mx-auto">
            <div class="grid md:grid-cols-3 gap-8">
                <div class="group text-center bg-gradient-to-br from-gray-900/70 to-gray-900/50 backdrop-blur-xl rounded-2xl p-8 border border-red-900/15 hover:border-red-600/30 transition-smooth hover:shadow-xl hover:shadow-red-600/15 animate-on-scroll-scale">
                    <div class="w-16 h-16 bg-gradient-to-br from-red-600/20 to-red-500/10 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:from-red-600/30 group-hover:to-red-500/20 transition-smooth">
                        <svg class="w-8 h-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold mb-3 text-white">Email</h3>
                    <p class="text-gray-300 font-light">golanding123@gmail.com</p>
                </div>

                <div class="group text-center bg-gradient-to-br from-gray-900/70 to-gray-900/50 backdrop-blur-xl rounded-2xl p-8 border border-red-900/15 hover:border-red-600/30 transition-smooth hover:shadow-xl hover:shadow-red-600/15 animate-on-scroll-scale">
                    <div class="w-16 h-16 bg-gradient-to-br from-red-600/20 to-red-500/10 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:from-red-600/30 group-hover:to-red-500/20 transition-smooth">
                        <svg class="w-8 h-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold mb-3 text-white">Telepon</h3>
                    <p class="text-gray-300 font-light">(0755) 21200</p>
                </div>

                <div class="group text-center bg-gradient-to-br from-gray-900/70 to-gray-900/50 backdrop-blur-xl rounded-2xl p-8 border border-red-900/15 hover:border-red-600/30 transition-smooth hover:shadow-xl hover:shadow-red-600/15 animate-on-scroll-scale">
                    <div class="w-16 h-16 bg-gradient-to-br from-red-600/20 to-red-500/10 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:from-red-600/30 group-hover:to-red-500/20 transition-smooth">
                        <svg class="w-8 h-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold mb-3 text-white">Alamat</h3>
                    <p class="text-gray-300 font-light">Jl. Lorem Ipsum No.1<br>Sit Amet, Indonesia</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection