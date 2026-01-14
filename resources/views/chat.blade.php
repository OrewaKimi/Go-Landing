@extends('layouts.app')

@section('title', 'Live Chat - GoLanding')

@section('content')
<div class="min-h-screen bg-gray-950 pt-20 pb-8">
    <div class="w-full px-4">
        <div class="max-w-7xl mx-auto">
            <!-- Header -->
            <div class="mb-8 text-center animate-fade-in-up">
                <h1 class="text-4xl md:text-5xl font-black mb-4 leading-tight">
                    <span class="text-white">Live Chat</span> <span class="bg-gradient-to-r from-red-400 to-red-600 bg-clip-text text-transparent">Chatbot</span>
                </h1>
                <p class="text-lg text-gray-300">Tim kami siap membantu menjawab pertanyaan Anda</p>
            </div>

            <!-- Chat Container -->
            <div class="bg-gradient-to-br from-gray-900/70 to-gray-900/50 backdrop-blur-xl border border-red-900/15 rounded-3xl overflow-hidden shadow-2xl shadow-red-600/10 animate-fade-in-up animation-delay-200 flex flex-col min-h-[600px] max-h-[750px]">
                <!-- Chat Header -->
                <div class="bg-gradient-to-r from-red-600/20 to-red-500/10 border-b border-red-900/15 p-6">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-gradient-to-br from-red-600/30 to-red-500/20 rounded-full flex items-center justify-center">
                                <svg class="w-6 h-6 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-xl font-bold text-white">Support Bot</h2>
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                                    <span class="text-sm text-gray-400">Online</span>
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('help') }}" class="text-gray-400 hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Chat Messages Area -->
                <div id="chat-messages" class="flex-1 overflow-y-auto p-8 space-y-4 bg-gradient-to-b from-gray-900/30 to-transparent flex flex-col">
                    <!-- Initial Message -->
                    <div class="flex gap-4 animate-fade-in-up">
                        <div class="w-8 h-8 bg-gradient-to-br from-red-600/30 to-red-500/20 rounded-full flex-shrink-0 flex items-center justify-center">
                            <svg class="w-4 h-4 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                            </svg>
                        </div>
                        <div class="flex-1">
                            <div class="bg-red-600/15 border border-red-500/20 rounded-lg p-4 text-gray-200 leading-relaxed">
                                <p class="font-semibold text-red-300 mb-2">Halo! 👋</p>
                                <p>Saya adalah Support Bot GoLanding. Saya siap membantu menjawab pertanyaan tentang template, pembelian, atau masalah teknis lainnya.</p>
                                <p class="mt-3 text-sm text-gray-400">Pilih pertanyaan di bawah atau ketik pertanyaan Anda sendiri</p>
                            </div>
                            <span class="text-xs text-gray-500 mt-2 inline-block">Sekarang</span>
                        </div>
                    </div>

                    <!-- Questions Suggestions -->
                    <div class="flex gap-4 mt-6">
                        <div class="w-8 h-8 flex-shrink-0"></div>
                        <div class="flex-1 space-y-2">
                            <p class="text-xs text-gray-400 font-semibold mb-3">PERTANYAAN POPULER</p>
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                                <button onclick="quickQuestion('Bagaimana cara membeli template?')" class="text-left bg-gradient-to-br from-gray-800/50 to-gray-900/50 hover:from-red-600/20 hover:to-red-500/10 border border-red-900/20 hover:border-red-600/40 rounded-lg p-4 transition-all duration-200 group hover:scale-105">
                                    <p class="text-base font-medium text-gray-300 group-hover:text-red-300 transition-colors">💳 Bagaimana cara membeli?</p>
                                </button>
                                <button onclick="quickQuestion('Apakah ada dukungan teknis?')" class="text-left bg-gradient-to-br from-gray-800/50 to-gray-900/50 hover:from-red-600/20 hover:to-red-500/10 border border-red-900/20 hover:border-red-600/40 rounded-lg p-4 transition-all duration-200 group hover:scale-105">
                                    <p class="text-base font-medium text-gray-300 group-hover:text-red-300 transition-colors">🔧 Dukungan teknis?</p>
                                </button>
                                <button onclick="quickQuestion('Bisakah template dikustomisasi?')" class="text-left bg-gradient-to-br from-gray-800/50 to-gray-900/50 hover:from-red-600/20 hover:to-red-500/10 border border-red-900/20 hover:border-red-600/40 rounded-lg p-4 transition-all duration-200 group hover:scale-105">
                                    <p class="text-base font-medium text-gray-300 group-hover:text-red-300 transition-colors">✏️ Kustomisasi?</p>
                                </button>
                                <button onclick="quickQuestion('Berapa lama proses refund?')" class="text-left bg-gradient-to-br from-gray-800/50 to-gray-900/50 hover:from-red-600/20 hover:to-red-500/10 border border-red-900/20 hover:border-red-600/40 rounded-lg p-4 transition-all duration-200 group hover:scale-105">
                                    <p class="text-base font-medium text-gray-300 group-hover:text-red-300 transition-colors">💰 Refund?</p>
                                </button>
                                <button onclick="quickQuestion('Apakah ada template gratis?')" class="text-left bg-gradient-to-br from-gray-800/50 to-gray-900/50 hover:from-red-600/20 hover:to-red-500/10 border border-red-900/20 hover:border-red-600/40 rounded-lg p-4 transition-all duration-200 group hover:scale-105">
                                    <p class="text-base font-medium text-gray-300 group-hover:text-red-300 transition-colors">🎁 Template gratis?</p>
                                </button>
                                <button onclick="toggleMoreQuestions()" class="text-left bg-gradient-to-br from-gray-800/50 to-gray-900/50 hover:from-red-600/20 hover:to-red-500/10 border border-red-900/20 hover:border-red-600/40 rounded-lg p-4 transition-all duration-200 group hover:scale-105">
                                    <p class="text-base font-medium text-gray-300 group-hover:text-red-300 transition-colors">📋 Lihat lebih banyak</p>
                                </button>
                            </div>

                            <!-- More Questions Container -->
                            <div id="more-questions" class="hidden grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 mt-3">
                                <button onclick="quickQuestion('Metode pembayaran apa saja yang tersedia?')" class="text-left bg-gradient-to-br from-gray-800/50 to-gray-900/50 hover:from-red-600/20 hover:to-red-500/10 border border-red-900/20 hover:border-red-600/40 rounded-lg p-4 transition-all duration-200 group hover:scale-105">
                                    <p class="text-base font-medium text-gray-300 group-hover:text-red-300 transition-colors">💳 Metode pembayaran?</p>
                                </button>
                                <button onclick="quickQuestion('Berapa harga template?')" class="text-left bg-gradient-to-br from-gray-800/50 to-gray-900/50 hover:from-red-600/20 hover:to-red-500/10 border border-red-900/20 hover:border-red-600/40 rounded-lg p-4 transition-all duration-200 group hover:scale-105">
                                    <p class="text-base font-medium text-gray-300 group-hover:text-red-300 transition-colors">💵 Berapa harga?</p>
                                </button>
                                <button onclick="quickQuestion('Apakah template sudah responsif?')" class="text-left bg-gradient-to-br from-gray-800/50 to-gray-900/50 hover:from-red-600/20 hover:to-red-500/10 border border-red-900/20 hover:border-red-600/40 rounded-lg p-4 transition-all duration-200 group hover:scale-105">
                                    <p class="text-base font-medium text-gray-300 group-hover:text-red-300 transition-colors">📱 Responsif?</p>
                                </button>
                                <button onclick="quickQuestion('Teknologi apa yang digunakan?')" class="text-left bg-gradient-to-br from-gray-800/50 to-gray-900/50 hover:from-red-600/20 hover:to-red-500/10 border border-red-900/20 hover:border-red-600/40 rounded-lg p-4 transition-all duration-200 group hover:scale-105">
                                    <p class="text-base font-medium text-gray-300 group-hover:text-red-300 transition-colors">⚙️ Teknologi?</p>
                                </button>
                                <button onclick="quickQuestion('Syarat dan ketentuan refund?')" class="text-left bg-gradient-to-br from-gray-800/50 to-gray-900/50 hover:from-red-600/20 hover:to-red-500/10 border border-red-900/20 hover:border-red-600/40 rounded-lg p-4 transition-all duration-200 group hover:scale-105">
                                    <p class="text-base font-medium text-gray-300 group-hover:text-red-300 transition-colors">📄 Syarat refund?</p>
                                </button>
                                <button onclick="quickQuestion('Bagaimana cara download template setelah pembelian?')" class="text-left bg-gradient-to-br from-gray-800/50 to-gray-900/50 hover:from-red-600/20 hover:to-red-500/10 border border-red-900/20 hover:border-red-600/40 rounded-lg p-4 transition-all duration-200 group hover:scale-105">
                                    <p class="text-base font-medium text-gray-300 group-hover:text-red-300 transition-colors">⬇️ Cara download?</p>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="flex-1"></div>
                </div>

                <!-- Chat Input Area -->
                <div class="border-t border-red-900/15 bg-gradient-to-r from-red-600/5 to-red-500/5 p-6">
                    <div class="flex gap-4">
                        <input 
                            type="text" 
                            id="chat-input"
                            placeholder="Ketik pertanyaan Anda..." 
                            class="flex-1 bg-gray-900/50 border border-red-500/20 rounded-lg px-5 py-4 text-white placeholder-gray-500 focus:outline-none focus:border-red-500/50 focus:ring-1 focus:ring-red-500/20 transition-all text-base"
                        >
                        <button 
                            onclick="sendMessage()"
                            class="bg-gradient-to-r from-red-600 to-red-500 hover:from-red-500 hover:to-red-600 text-white px-8 py-4 rounded-lg font-medium transition-all duration-300 hover:scale-105 shadow-lg shadow-red-500/20 hover:shadow-red-500/40 flex items-center justify-center gap-2 text-base"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                            </svg>
                            <span class="hidden sm:inline">Kirim</span>
                        </button>
                    </div>
                </div>
            </div>


        </div>
    </div>
</div>

<script>
const responses = {
    'bagaimana cara membeli template?': 'Untuk membeli template, Anda perlu membuat akun terlebih dahulu. Setelah login, pilih template yang diinginkan, klik tombol "Add to Cart", lalu lakukan checkout. Pembayaran dapat dilakukan melalui berbagai metode yang tersedia seperti kartu kredit, transfer bank, atau e-wallet.',
    'metode pembayaran apa saja yang tersedia?': 'Kami menyediakan berbagai metode pembayaran untuk kemudahan Anda, antara lain: Kartu Kredit (Visa, Mastercard, American Express), Transfer Bank, E-wallet (GCash, Dana, OVO), dan Cryptocurrency. Semua metode pembayaran diproses dengan aman menggunakan enkripsi SSL.',
    'berapa harga template?': 'Harga template kami bervariasi tergantung pada fitur dan kompleksitas template. Template gratis tersedia tanpa biaya, sementara template premium berkisar dari $10 hingga $99. Anda dapat melihat harga lengkap di halaman produk kami untuk setiap template.',
    'apakah ada dukungan teknis?': 'Ya, kami menyediakan dukungan teknis 24/7 melalui email dan live chat. Setiap template juga dilengkapi dengan dokumentasi lengkap dan file README yang menjelaskan cara instalasi dan penggunaan. Tim kami siap membantu Anda dalam waktu maksimal 24 jam.',
    'bisakah template dikustomisasi?': 'Ya, semua template dapat dikustomisasi sesuai kebutuhan Anda. Template dibangun dengan kode yang bersih dan terstruktur, sehingga mudah dimodifikasi. Kami juga menyediakan layanan kustomisasi berbayar jika Anda membutuhkan bantuan profesional.',
    'apakah template sudah responsif?': 'Ya, semua template di GoLanding sudah dioptimalkan untuk semua ukuran perangkat (desktop, tablet, dan mobile). Template menggunakan teknologi responsive design yang akan menyesuaikan tampilan secara otomatis sesuai dengan ukuran layar pengguna.',
    'teknologi apa yang digunakan?': 'Template kami menggunakan teknologi web modern seperti HTML5, CSS3, JavaScript, dan framework seperti Bootstrap, Tailwind CSS, atau framework JavaScript populer. Setiap template dioptimalkan untuk performa, SEO, dan aksesibilitas.',
    'berapa lama proses refund?': 'Refund dapat diminta dalam waktu 30 hari setelah pembelian dengan syarat template belum didownload. Proses refund biasanya memakan waktu 5-7 hari kerja untuk dikembalikan ke rekening Anda. Untuk template gratis, refund tidak berlaku.',
    'syarat dan ketentuan refund?': 'Syarat refund kami: 1) Refund hanya berlaku untuk template berbayar, 2) Harus diminta dalam 30 hari setelah pembelian, 3) Template belum boleh didownload atau digunakan, 4) Pembeli harus memberikan alasan yang jelas, 5) Refund akan diproses dalam 5-7 hari kerja. Silakan hubungi kami untuk informasi lebih lanjut.',
    'apakah ada template gratis?': 'Ya, kami menyediakan beberapa template gratis berkualitas untuk membantu Anda memulai. Template gratis memiliki fitur yang sama dengan template berbayar, namun dengan opsi kustomisasi yang lebih terbatas. Anda dapat mengakses template gratis langsung dari halaman produk kami.',
    'bagaimana cara download template setelah pembelian?': 'Setelah pembayaran berhasil, Anda akan menerima email konfirmasi dengan link download. Anda juga dapat mengakses template yang sudah dibeli melalui dashboard akun Anda di menu "Pesanan Saya". Link download tersedia selama 30 hari. Jika link sudah expired, hubungi tim support kami.',
};

function sendMessage() {
    const input = document.getElementById('chat-input');
    const message = input.value.trim();
    
    if (!message) return;
    
    addMessage(message, 'user');
    input.value = '';
    
    setTimeout(() => {
        const response = getResponse(message);
        addMessage(response, 'bot');
    }, 500);
}

function quickQuestion(question) {
    document.getElementById('chat-input').value = question;
    setTimeout(() => {
        sendMessage();
    }, 100);
}

function addMessage(text, type) {
    const messagesContainer = document.getElementById('chat-messages');
    const messageDiv = document.createElement('div');
    messageDiv.className = `flex gap-4 animate-fade-in-up ${type === 'user' ? 'justify-end' : ''}`;
    
    if (type === 'user') {
        messageDiv.innerHTML = `
            <div class="max-w-xs bg-gradient-to-r from-red-600 to-red-500 rounded-lg p-4 text-white">
                <p>${text}</p>
            </div>
        `;
    } else {
        messageDiv.innerHTML = `
            <div class="w-8 h-8 bg-gradient-to-br from-red-600/30 to-red-500/20 rounded-full flex-shrink-0 flex items-center justify-center">
                <svg class="w-4 h-4 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                </svg>
            </div>
            <div class="flex-1 max-w-xs">
                <div class="bg-red-600/15 border border-red-500/20 rounded-lg p-4 text-gray-200 leading-relaxed">
                    <p>${text}</p>
                </div>
                <span class="text-xs text-gray-500 mt-2 inline-block">Sekarang</span>
            </div>
        `;
    }
    
    messagesContainer.appendChild(messageDiv);
    messagesContainer.scrollTop = messagesContainer.scrollHeight;
}

function getResponse(message) {
    const lowerMessage = message.toLowerCase();
    
    for (const [key, value] of Object.entries(responses)) {
        if (lowerMessage.includes(key.split('?')[0])) {
            return value;
        }
    }
    
    return 'Terima kasih atas pertanyaan Anda! Pertanyaan ini tidak tersedia dalam database kami. Silakan hubungi tim support kami di golanding123@gmail.com atau coba pertanyaan lain yang mungkin dapat kami bantu.';
}

function toggleMoreQuestions() {
    const moreQuestionsContainer = document.getElementById('more-questions');
    moreQuestionsContainer.classList.toggle('hidden');
}

document.getElementById('chat-input').addEventListener('keypress', function(event) {
    if (event.key === 'Enter') {
        sendMessage();
    }
});
</script>
@endsection
