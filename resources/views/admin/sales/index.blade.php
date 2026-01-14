<!-- ================================== -->
<!-- resources/views/admin/sales/index.blade.php -->
<!-- ================================== -->
@extends('admin.layouts.app')

@section('title', 'Penjualan - Admin Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-white">Penjualan</h1>
            <p class="text-gray-400 mt-1">Kelola pesanan dan transaksi</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('admin.sales.export', request()->query()) }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition flex items-center space-x-2">
                <i class="fas fa-download"></i>
                <span>Export CSV</span>
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-[#1a1a1a] rounded-lg p-6 border border-gray-800">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-sm mb-1">Total Penjualan</p>
                    <p class="text-3xl font-bold text-white">{{ $stats['total_orders'] }}</p>
                </div>
                <div class="bg-blue-600/20 p-4 rounded-lg">
                    <i class="fas fa-shopping-cart text-blue-600 text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-[#1a1a1a] rounded-lg p-6 border border-gray-800">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-sm mb-1">Pending</p>
                    <p class="text-3xl font-bold text-yellow-400">{{ $stats['pending_orders'] }}</p>
                </div>
                <div class="bg-yellow-600/20 p-4 rounded-lg">
                    <i class="fas fa-clock text-yellow-600 text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-[#1a1a1a] rounded-lg p-6 border border-gray-800">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-sm mb-1">Completed</p>
                    <p class="text-3xl font-bold text-green-400">{{ $stats['completed_orders'] }}</p>
                </div>
                <div class="bg-green-600/20 p-4 rounded-lg">
                    <i class="fas fa-check-circle text-green-600 text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-[#1a1a1a] rounded-lg p-6 border border-gray-800">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-sm mb-1">Total Pendapatan</p>
                    <p class="text-3xl font-bold text-green-400">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</p>
                </div>
                <div class="bg-green-600/20 p-4 rounded-lg">
                    <i class="fas fa-dollar-sign text-green-600 text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-[#1a1a1a] rounded-lg p-6 border border-gray-800">
        <h3 class="text-lg font-bold text-white mb-4">Filter Penjualan</h3>
        <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">Cari</label>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="ID Pesanan, Nama Customer..."
                       class="w-full bg-[#0a0a0a] border border-gray-800 rounded-lg px-4 py-2 text-white placeholder-gray-500 focus:outline-none focus:border-red-600 transition">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">Status</label>
                <select name="status" class="w-full bg-[#0a0a0a] border border-gray-800 rounded-lg px-4 py-2 text-white focus:outline-none focus:border-red-600 transition">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="processing" {{ request('status') === 'processing' ? 'selected' : '' }}>Processing</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    <option value="refunded" {{ request('status') === 'refunded' ? 'selected' : '' }}>Refunded</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">Dari Tanggal</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}"
                       class="w-full bg-[#0a0a0a] border border-gray-800 rounded-lg px-4 py-2 text-white focus:outline-none focus:border-red-600 transition">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">Sampai Tanggal</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}"
                       class="w-full bg-[#0a0a0a] border border-gray-800 rounded-lg px-4 py-2 text-white focus:outline-none focus:border-red-600 transition">
            </div>

            <div class="flex items-end space-x-2">
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-lg transition flex-1 font-semibold">
                    <i class="fas fa-search mr-2"></i>Filter
                </button>
                <a href="{{ route('admin.sales.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition" title="Reset">
                    <i class="fas fa-redo"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Orders Table -->
    <div class="bg-[#1a1a1a] rounded-lg border border-gray-800 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-[#0a0a0a] border-b border-gray-800">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-400">ID Pesanan</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-400">Customer</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-400">Produk</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-400">Tanggal</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-400">Total</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-400">Status</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-400">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    @forelse($orders as $order)
                    <tr class="hover:bg-[#0a0a0a] transition">
                        <td class="px-6 py-4 text-sm">
                            <div class="font-semibold text-white">{{ $order->order_number }}</div>
                            <div class="text-gray-400 text-xs">{{ $order->payment_method ?? 'N/A' }}</div>
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <div class="font-semibold text-white">{{ $order->customer_name }}</div>
                            <div class="text-gray-400 text-xs">{{ $order->customer_email }}</div>
                        </td>
                        <td class="px-6 py-4 text-sm">
                            @if($order->items->first())
                                <div class="font-semibold text-white">{{ $order->items->first()->product_name }}</div>
                                @if($order->items->count() > 1)
                                    <div class="text-gray-400 text-xs">+{{ $order->items->count() - 1 }} produk lainnya</div>
                                @endif
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-400">
                            {{ $order->created_at->format('d M Y') }}
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <span class="text-green-400 font-semibold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                        </td>
                        <td class="px-6 py-4 text-sm">
                            @if($order->status === 'completed')
                                <span class="px-3 py-1 bg-green-600/20 text-green-400 rounded-full text-xs">Completed</span>
                            @elseif($order->status === 'pending')
                                <span class="px-3 py-1 bg-yellow-600/20 text-yellow-400 rounded-full text-xs">Pending</span>
                            @elseif($order->status === 'paid')
                                <span class="px-3 py-1 bg-blue-600/20 text-blue-400 rounded-full text-xs">Paid</span>
                            @elseif($order->status === 'processing')
                                <span class="px-3 py-1 bg-indigo-600/20 text-indigo-400 rounded-full text-xs">Processing</span>
                            @elseif($order->status === 'cancelled')
                                <span class="px-3 py-1 bg-red-600/20 text-red-400 rounded-full text-xs">Cancelled</span>
                            @else
                                <span class="px-3 py-1 bg-gray-600/20 text-gray-400 rounded-full text-xs">{{ ucfirst($order->status) }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <div class="flex space-x-2">
                                <a href="{{ route('admin.sales.show', $order) }}"
                                   class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-xs transition">
                                    Lihat
                                </a>
                                @if(in_array($order->status, ['pending', 'paid']))
                                <form action="{{ route('admin.sales.update-status', $order) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" onchange="this.form.submit()"
                                            class="bg-gray-600 hover:bg-gray-700 text-white px-2 py-1 rounded text-xs">
                                        <option value="">Ubah Status</option>
                                        <option value="paid">Mark as Paid</option>
                                        <option value="processing">Processing</option>
                                        <option value="completed">Completed</option>
                                        <option value="cancelled">Cancelled</option>
                                    </select>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-gray-400">
                            <i class="fas fa-shopping-cart text-4xl mb-4"></i>
                            <p>Belum ada pesanan</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($orders->hasPages())
        <div class="px-6 py-4 border-t border-gray-800">
            {{ $orders->links() }}
        </div>
        @endif
    </div>
</div>
@endsection