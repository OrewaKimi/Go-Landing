<!-- ================================== -->
<!-- resources/views/admin/withdrawals/show.blade.php -->
<!-- ================================== -->
@extends('admin.layouts.app')

@section('title', 'Detail Penarikan - Admin Dashboard')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center space-x-4 mb-6">
        <a href="{{ route('admin.withdrawals.index') }}" class="text-gray-400 hover:text-white">
            <i class="fas fa-arrow-left"></i>
        </a>
        <div>
            <h1 class="text-3xl font-bold text-white">Detail Penarikan</h1>
            <p class="text-gray-400 mt-1">#{{ $withdrawal->id }}</p>
        </div>
    </div>

    <!-- Status Card -->
    <div class="bg-[#1a1a1a] rounded-lg p-6 border border-gray-800">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-bold text-white">Status Penarikan</h2>
            @if($withdrawal->status === 'completed')
                <span class="px-4 py-2 bg-green-600/20 text-green-400 rounded-full text-sm border border-green-600/30">
                    <i class="fas fa-check-circle mr-2"></i>Completed
                </span>
            @elseif($withdrawal->status === 'pending')
                <span class="px-4 py-2 bg-yellow-600/20 text-yellow-400 rounded-full text-sm border border-yellow-600/30">
                    <i class="fas fa-clock mr-2"></i>Pending
                </span>
            @elseif($withdrawal->status === 'processing')
                <span class="px-4 py-2 bg-blue-600/20 text-blue-400 rounded-full text-sm border border-blue-600/30">
                    <i class="fas fa-cog mr-2"></i>Processing
                </span>
            @elseif($withdrawal->status === 'rejected')
                <span class="px-4 py-2 bg-red-600/20 text-red-400 rounded-full text-sm border border-red-600/30">
                    <i class="fas fa-times-circle mr-2"></i>Rejected
                </span>
            @else
                <span class="px-4 py-2 bg-gray-600/20 text-gray-400 rounded-full text-sm border border-gray-600/30">
                    {{ ucfirst($withdrawal->status) }}
                </span>
            @endif
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h3 class="text-sm text-gray-400 mb-1">Jumlah Penarikan</h3>
                <p class="text-2xl font-bold text-green-400">Rp {{ number_format($withdrawal->amount, 0, ',', '.') }}</p>
            </div>
            <div>
                <h3 class="text-sm text-gray-400 mb-1">Biaya Admin</h3>
                <p class="text-xl font-semibold text-red-400">Rp 2.500</p>
            </div>
            <div>
                <h3 class="text-sm text-gray-400 mb-1">Total Diterima</h3>
                <p class="text-xl font-semibold text-blue-400">Rp {{ number_format($withdrawal->amount - 2500, 0, ',', '.') }}</p>
            </div>
            <div>
                <h3 class="text-sm text-gray-400 mb-1">Tanggal Pengajuan</h3>
                <p class="text-lg font-semibold text-white">{{ $withdrawal->created_at->format('d F Y, H:i') }}</p>
            </div>
        </div>
    </div>

    <!-- Withdrawal Details -->
    <div class="bg-[#1a1a1a] rounded-lg p-6 border border-gray-800">
        <h2 class="text-xl font-bold text-white mb-6">Detail Penarikan</h2>
        <div class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h3 class="text-sm text-gray-400 mb-1">Metode Penarikan</h3>
                    <p class="font-semibold text-white">{{ ucfirst(str_replace('_', ' ', $withdrawal->method)) }}</p>
                </div>
                <div>
                    <h3 class="text-sm text-gray-400 mb-1">Rekening Tujuan</h3>
                    <p class="font-semibold text-white">{{ $withdrawal->account_info }}</p>
                </div>
            </div>

            @if($withdrawal->processed_at)
            <div>
                <h3 class="text-sm text-gray-400 mb-1">Tanggal Diproses</h3>
                <p class="font-semibold text-white">{{ $withdrawal->processed_at->format('d F Y, H:i') }}</p>
            </div>
            @endif

            @if($withdrawal->notes)
            <div>
                <h3 class="text-sm text-gray-400 mb-1">Catatan</h3>
                <p class="text-gray-300">{{ $withdrawal->notes }}</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Timeline -->
    <div class="bg-[#1a1a1a] rounded-lg p-6 border border-gray-800">
        <h2 class="text-xl font-bold text-white mb-6">Timeline</h2>
        <div class="space-y-4">
            <!-- Submitted -->
            <div class="flex items-start space-x-4">
                <div class="bg-blue-600/20 p-2 rounded-full">
                    <i class="fas fa-paper-plane text-blue-600"></i>
                </div>
                <div class="flex-1">
                    <h3 class="font-semibold text-white">Pengajuan Diajukan</h3>
                    <p class="text-gray-400 text-sm">{{ $withdrawal->created_at->format('d F Y, H:i') }}</p>
                    <p class="text-gray-300 text-sm">Permintaan penarikan telah diajukan dan menunggu verifikasi</p>
                </div>
            </div>

            @if(in_array($withdrawal->status, ['processing', 'completed', 'rejected']))
            <!-- Processing -->
            <div class="flex items-start space-x-4">
                <div class="bg-yellow-600/20 p-2 rounded-full">
                    <i class="fas fa-cog text-yellow-600"></i>
                </div>
                <div class="flex-1">
                    <h3 class="font-semibold text-white">Sedang Diproses</h3>
                    <p class="text-gray-400 text-sm">{{ $withdrawal->processed_at ? $withdrawal->processed_at->format('d F Y, H:i') : 'Diproses' }}</p>
                    <p class="text-gray-300 text-sm">Tim keuangan sedang memproses permintaan penarikan Anda</p>
                </div>
            </div>
            @endif

            @if($withdrawal->status === 'completed')
            <!-- Completed -->
            <div class="flex items-start space-x-4">
                <div class="bg-green-600/20 p-2 rounded-full">
                    <i class="fas fa-check-circle text-green-600"></i>
                </div>
                <div class="flex-1">
                    <h3 class="font-semibold text-white">Selesai</h3>
                    <p class="text-gray-400 text-sm">{{ $withdrawal->processed_at ? $withdrawal->processed_at->format('d F Y, H:i') : 'Sudah selesai' }}</p>
                    <p class="text-gray-300 text-sm">Dana telah berhasil ditransfer ke rekening tujuan</p>
                </div>
            </div>
            @elseif($withdrawal->status === 'rejected')
            <!-- Rejected -->
            <div class="flex items-start space-x-4">
                <div class="bg-red-600/20 p-2 rounded-full">
                    <i class="fas fa-times-circle text-red-600"></i>
                </div>
                <div class="flex-1">
                    <h3 class="font-semibold text-white">Ditolak</h3>
                    <p class="text-gray-400 text-sm">{{ $withdrawal->processed_at ? $withdrawal->processed_at->format('d F Y, H:i') : 'Ditolak' }}</p>
                    <p class="text-gray-300 text-sm">Permintaan penarikan ditolak. Silakan hubungi support untuk informasi lebih lanjut.</p>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Actions -->
    <div class="flex space-x-4">
        <a href="{{ route('admin.withdrawals.index') }}"
           class="flex-1 bg-gray-600 hover:bg-gray-700 text-white font-semibold py-3 px-6 rounded-lg transition text-center">
            Kembali
        </a>
        @if($withdrawal->status === 'pending')
        <button class="flex-1 bg-red-600 hover:bg-red-700 text-white font-semibold py-3 px-6 rounded-lg transition">
            <i class="fas fa-envelope mr-2"></i>Hubungi Support
        </button>
        @endif
    </div>
</div>
@endsection