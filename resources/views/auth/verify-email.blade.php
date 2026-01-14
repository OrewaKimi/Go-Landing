@extends('layouts.auth')

@section('title', 'Verifikasi Email - GoLanding')

@section('content')
<section class="min-h-screen flex items-center justify-center py-20 px-4">
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute top-0 right-0 w-1/2 h-1/2 bg-gradient-to-br from-red-600/20 to-transparent blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-1/2 h-1/2 bg-gradient-to-tr from-red-900/20 to-transparent blur-3xl"></div>
    </div>
    
    <div class="relative z-10 w-full max-w-md">
        <div class="bg-gray-900/50 backdrop-blur-md border border-red-900/30 rounded-2xl p-8 shadow-2xl">
            <h2 class="text-3xl font-bold mb-2 gradient-text text-center">Verifikasi Email</h2>
            <p class="text-gray-400 text-center mb-8">Kami telah mengirim kode verifikasi ke email Anda</p>
            
            @if ($message = Session::get('error'))
                <div class="bg-red-900/20 border border-red-600 rounded-lg p-4 mb-6">
                    <p class="text-red-400 text-sm">{{ $message }}</p>
                </div>
            @endif

            <form action="{{ route('verify-email.post', $user->id) }}" method="POST" class="mt-8 space-y-6">
                @csrf
                
                <div>
                    <label class="block text-sm font-medium mb-2 text-white">Email</label>
                    <input type="email" value="{{ $user->email }}" disabled
                        class="w-full bg-gray-800/50 border border-red-900/30 rounded-lg px-4 py-3 text-gray-500 placeholder-gray-500 focus:outline-none"
                        placeholder="example@email.com">
                </div>
                
                <div>
                    <label class="block text-sm font-medium mb-2 text-white">Kode Verifikasi (6 Digit)</label>
                    <input type="text" name="code" value="{{ old('code') }}" maxlength="6" inputmode="numeric" required
                        class="w-full bg-gray-800/50 border @error('code') border-red-500 @else border-red-900/30 @enderror rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-red-600 text-center text-2xl tracking-widest"
                        placeholder="000000">
                    @error('code')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="bg-gray-800/30 border border-gray-700/30 rounded-lg p-4">
                    <p class="text-gray-400 text-sm">
                        <span class="text-gray-500">Kode verifikasi dikirim ke:</span><br>
                        <span class="text-white font-semibold">{{ $user->email }}</span>
                    </p>
                </div>
                
                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-3 rounded-lg transition">
                    Verifikasi Email
                </button>
                
                <div class="text-center text-sm text-gray-400">
                    Tidak menerima kode? 
                    <a href="#" class="text-red-600 hover:text-red-500 font-semibold">Kirim ulang</a>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
