@extends('layouts.app')
@section('title', 'Layanan Tidak Tersedia - GoLanding')
@section('content')
<style>
    .error-number { font-size: 180px; font-weight: 900; background: linear-gradient(135deg, rgba(239,68,68,0.15), rgba(220,38,38,0.1)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
    .float-animation { animation: float 6s ease-in-out infinite; }
    @keyframes float { 0%, 100% { transform: translateY(0px); } 50% { transform: translateY(-20px); } }
    .pulse-slow { animation: pulseSlow 3s ease-in-out infinite; }
    @keyframes pulseSlow { 0%, 100% { opacity: 0.5; } 50% { opacity: 1; } }
    .maintenance-icon { animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite; }
    @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.5; } }
</style>

<section class="min-h-screen flex items-center justify-center py-12 px-4 relative overflow-hidden">
    <!-- Animated Background -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-20 left-10 w-40 h-40 bg-yellow-600/10 rounded-full blur-3xl float-animation"></div>
        <div class="absolute bottom-20 right-10 w-56 h-56 bg-yellow-500/5 rounded-full blur-3xl float-animation" style="animation-delay: 1s;"></div>
        <div class="absolute top-1/2 left-1/3 w-32 h-32 bg-yellow-900/5 rounded-full blur-3xl pulse-slow"></div>
    </div>

    <div class="container mx-auto relative z-10">
        <div class="max-w-3xl mx-auto text-center">
            <!-- Maintenance Icon -->
            <div class="mb-6 flex justify-center">
                <div class="w-24 h-24 bg-yellow-600/20 rounded-full flex items-center justify-center maintenance-icon">
                    <i class="fas fa-tools text-yellow-400 text-5xl"></i>
                </div>
            </div>

            <!-- Error Code -->
            <div class="mb-6 overflow-hidden">
                <div class="error-number leading-none">503</div>
            </div>

            <!-- Error Title -->
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-black text-white mb-4 leading-tight">
                <span class="block mb-2">Sedang Dalam</span>
                <span class="block bg-gradient-to-r from-yellow-400 via-yellow-500 to-yellow-600 bg-clip-text text-transparent">Pemeliharaan</span>
            </h1>

            <!-- Error Message -->
            <p class="text-gray-300 text-lg md:text-xl mb-10 max-w-2xl mx-auto leading-relaxed">
                Kami sedang melakukan pemeliharaan sistem untuk memberikan layanan yang lebih baik dan lebih cepat. Terima kasih atas kesabaran Anda!
            </p>

            <!-- Maintenance Schedule -->
            <div class="mb-12 bg-gradient-to-r from-yellow-900/20 to-yellow-800/10 border border-yellow-500/20 rounded-2xl p-6 backdrop-blur-sm inline-block">
                <p class="text-gray-400 text-sm mb-2">Perkiraan selesai:</p>
                <p class="text-2xl font-bold text-white">
                    <i class="fas fa-clock text-yellow-400 mr-2"></i>
                    <span id="eta">Beberapa jam lagi</span>
                </p>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col md:flex-row gap-4 justify-center mb-12">
                <button onclick="location.reload()" class="inline-flex items-center justify-center gap-2 bg-yellow-600 hover:bg-yellow-500 px-8 py-4 rounded-xl text-white font-bold text-lg transition-all duration-300 shadow-lg shadow-yellow-600/30 hover:scale-105">
                    <i class="fas fa-redo"></i>
                    Cek Lagi
                </button>
                <a href="https://status.golanding.com" target="_blank" class="inline-flex items-center justify-center gap-2 bg-gray-900/40 hover:bg-gray-900/60 border border-gray-700/50 px-8 py-4 rounded-xl text-white font-bold text-lg transition-all duration-300">
                    <i class="fas fa-chart-line"></i>
                    Status Sistem
                </a>
            </div>

            <!-- Notification Options -->
            <div class="bg-gradient-to-r from-blue-900/20 to-blue-800/10 border border-blue-500/20 rounded-2xl p-8 backdrop-blur-sm">
                <h3 class="text-white font-bold text-lg mb-4 flex items-center justify-center gap-2">
                    <i class="fas fa-bell text-blue-400"></i>
                    Dapatkan Notifikasi
                </h3>
                <p class="text-gray-400 mb-6">Kami akan memberitahu Anda segera setelah layanan kembali normal.</p>
                
                <div class="space-y-3">
                    <div class="flex items-center gap-3">
                        <input type="email" id="email-notify" placeholder="Masukkan email Anda" 
                            class="flex-1 bg-gray-900/40 border border-gray-700/50 rounded-lg px-4 py-2.5 text-white placeholder-gray-500 focus:outline-none focus:border-blue-500 transition">
                        <button onclick="subscribeNotification()" class="bg-blue-600 hover:bg-blue-500 px-6 py-2.5 rounded-lg text-white font-bold transition">
                            Subscribe
                        </button>
                    </div>
                    <p class="text-xs text-gray-500">Kami tidak akan pernah membagikan email Anda kepada pihak lain.</p>
                </div>
            </div>

            <!-- Support Section -->
            <div class="mt-10">
                <p class="text-gray-400 text-sm mb-4">Untuk pertanyaan mendesak, hubungi kami:</p>
                <div class="flex flex-col md:flex-row gap-6 justify-center">
                    <a href="mailto:golanding123@gmail.com" class="inline-flex items-center gap-2 text-red-400 hover:text-red-300 font-semibold transition-colors">
                        <i class="fas fa-envelope"></i>
                        golanding123@gmail.com
                    </a>
                    <a href="https://wa.me/+62812345678" target="_blank" class="inline-flex items-center gap-2 text-green-400 hover:text-green-300 font-semibold transition-colors">
                        <i class="fab fa-whatsapp"></i>
                        WhatsApp Support
                    </a>
                </div>
            </div>

            <!-- Tips -->
            <div class="mt-10 bg-green-900/20 border border-green-500/20 rounded-xl p-6">
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 bg-green-600/30 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-lightbulb text-green-400"></i>
                    </div>
                    <div class="text-left">
                        <p class="text-white font-semibold mb-2">💡 Tips Berguna</p>
                        <ul class="text-gray-400 text-sm space-y-1">
                            <li>• Bookmark halaman ini untuk referensi nanti</li>
                            <li>• Ikuti media sosial kami untuk update terbaru</li>
                            <li>• Cek email Anda untuk notifikasi pemeliharaan</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function subscribeNotification() {
    const email = document.getElementById('email-notify').value;
    if (email) {
        alert('Terima kasih! Anda akan menerima notifikasi segera setelah layanan kembali normal.');
        document.getElementById('email-notify').value = '';
    }
}
</script>
@endsection
