<!-- ================================== -->
<!-- resources/views/admin/withdrawals/index.blade.php -->
<!-- ================================== -->
@extends('admin.layouts.app')

@section('title', 'Penarikan - Admin Dashboard')

@section('content')
<div class="space-y-6">
    @if (session('success'))
        <div class="bg-green-600/10 border border-green-600/30 rounded-lg p-4">
            <div class="flex items-center space-x-3">
                <i class="fas fa-check-circle text-green-400 text-xl"></i>
                <p class="text-green-400">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    @if (session('error'))
        <div class="bg-red-600/10 border border-red-600/30 rounded-lg p-4">
            <div class="flex items-center space-x-3">
                <i class="fas fa-exclamation-circle text-red-400 text-xl"></i>
                <p class="text-red-400">{{ session('error') }}</p>
            </div>
        </div>
    @endif

    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-white">Penarikan Dana</h1>
            <p class="text-gray-400 mt-1">Kelola permintaan penarikan dana</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('admin.withdrawals.create') }}"
               class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-lg transition flex items-center space-x-2">
                <i class="fas fa-plus"></i>
                <span>Ajukan Penarikan</span>
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-[#1a1a1a] rounded-lg p-6 border border-gray-800">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-sm mb-1">Total Saldo</p>
                    <p class="text-3xl font-bold text-green-400">Rp {{ number_format($stats['total_balance'], 0, ',', '.') }}</p>
                </div>
                <div class="bg-green-600/20 p-4 rounded-lg">
                    <i class="fas fa-dollar-sign text-green-600 text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-[#1a1a1a] rounded-lg p-6 border border-gray-800">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-sm mb-1">Total Ditarik</p>
                    <p class="text-3xl font-bold text-blue-400">Rp {{ number_format($stats['total_withdrawn'], 0, ',', '.') }}</p>
                </div>
                <div class="bg-blue-600/20 p-4 rounded-lg">
                    <i class="fas fa-wallet text-blue-600 text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-[#1a1a1a] rounded-lg p-6 border border-gray-800">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-sm mb-1">Saldo Tersedia</p>
                    <p class="text-3xl font-bold text-yellow-400">Rp {{ number_format($stats['available_balance'], 0, ',', '.') }}</p>
                </div>
                <div class="bg-yellow-600/20 p-4 rounded-lg">
                    <i class="fas fa-piggy-bank text-yellow-600 text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-[#1a1a1a] rounded-lg p-6 border border-gray-800">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-sm mb-1">Pending</p>
                    <p class="text-3xl font-bold text-orange-400">Rp {{ number_format($stats['pending_amount'], 0, ',', '.') }}</p>
                </div>
                <div class="bg-orange-600/20 p-4 rounded-lg">
                    <i class="fas fa-clock text-orange-600 text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Withdrawals Table -->
    <div class="bg-[#1a1a1a] rounded-lg border border-gray-800 overflow-hidden">
        <div class="p-6 border-b border-gray-800">
            <h2 class="text-xl font-bold text-white">Riwayat Penarikan</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-[#0a0a0a] border-b border-gray-800">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-400">ID</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-400">Jumlah</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-400">Metode</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-400">Rekening</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-400">Tanggal</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-400">Status</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-400">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    @forelse($withdrawals as $withdrawal)
                    <tr class="hover:bg-[#0a0a0a] transition">
                        <td class="px-6 py-4 text-sm">
                            <span class="font-semibold text-white">#{{ $withdrawal->id }}</span>
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <span class="text-green-400 font-semibold">Rp {{ number_format($withdrawal->amount, 0, ',', '.') }}</span>
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <span class="text-white">{{ ucfirst(str_replace('_', ' ', $withdrawal->method)) }}</span>
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <span class="text-gray-400">{{ $withdrawal->account_info }}</span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-400">
                            {{ $withdrawal->created_at->format('d M Y') }}
                        </td>
                        <td class="px-6 py-4 text-sm">
                            @if($withdrawal->status === 'completed')
                                <span class="px-3 py-1 bg-green-600/20 text-green-400 rounded-full text-xs">Completed</span>
                            @elseif($withdrawal->status === 'pending')
                                <span class="px-3 py-1 bg-yellow-600/20 text-yellow-400 rounded-full text-xs">Pending</span>
                            @elseif($withdrawal->status === 'processing')
                                <span class="px-3 py-1 bg-blue-600/20 text-blue-400 rounded-full text-xs">Processing</span>
                            @elseif($withdrawal->status === 'rejected')
                                <span class="px-3 py-1 bg-red-600/20 text-red-400 rounded-full text-xs">Rejected</span>
                            @else
                                <span class="px-3 py-1 bg-gray-600/20 text-gray-400 rounded-full text-xs">{{ ucfirst($withdrawal->status) }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <a href="{{ route('admin.withdrawals.show', $withdrawal->id) }}"
                               class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-xs transition">
                                Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-gray-400">
                            <i class="fas fa-wallet text-4xl mb-4"></i>
                            <p>Belum ada riwayat penarikan</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Information -->
    <div class="bg-blue-600/10 border border-blue-600/30 rounded-lg p-6">
        <div class="flex items-start space-x-4">
            <div class="bg-blue-600/20 p-3 rounded-lg">
                <i class="fas fa-info-circle text-blue-600 text-xl"></i>
            </div>
            <div>
                <h3 class="font-bold text-lg text-blue-400 mb-2">Informasi Penarikan</h3>
                <ul class="text-gray-300 space-y-1 text-sm">
                    <li>• Minimal penarikan: Rp 50.000</li>
                    <li>• Biaya admin: Rp 2.500 per transaksi</li>
                    <li>• Proses penarikan: 1-3 hari kerja</li>
                    <li>• Dana akan ditransfer ke rekening yang terdaftar</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection