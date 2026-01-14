
<!-- ================================== -->
<!-- resources/views/admin/dashboard.blade.php -->
<!-- ================================== -->
@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
<!-- Stats Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Template -->
    <div class="bg-[#1a1a1a] rounded-lg p-6 border border-gray-800 hover:border-red-600/50 transition">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-400 text-sm mb-1">Total Template</p>
                <p class="text-4xl font-bold text-white">{{ $stats['total_products'] }}</p>
                <p class="text-green-400 text-sm mt-1">
                    <i class="fas fa-check-circle mr-1"></i>{{ $stats['active_products'] }} aktif
                </p>
            </div>
            <div class="bg-red-600/20 p-4 rounded-lg">
                <i class="fas fa-cube text-red-600 text-3xl"></i>
            </div>
        </div>
    </div>

    <!-- Total Penjualan -->
    <div class="bg-[#1a1a1a] rounded-lg p-6 border border-gray-800 hover:border-orange-600/50 transition">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-400 text-sm mb-1">Total Penjualan</p>
                <p class="text-4xl font-bold text-white">{{ $stats['total_orders'] }}</p>
                <p class="text-yellow-400 text-sm mt-1">
                    <i class="fas fa-clock mr-1"></i>{{ $stats['pending_orders'] }} pending
                </p>
            </div>
            <div class="bg-orange-600/20 p-4 rounded-lg">
                <i class="fas fa-shopping-cart text-orange-600 text-3xl"></i>
            </div>
        </div>
    </div>

    <!-- Pendapatan -->
    <div class="bg-[#1a1a1a] rounded-lg p-6 border border-gray-800 hover:border-green-600/50 transition">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-400 text-sm mb-1">Total Pendapatan</p>
                <p class="text-4xl font-bold text-white">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</p>
                <p class="text-green-400 text-sm mt-1">
                    <i class="fas fa-arrow-up mr-1"></i>Rp {{ number_format($stats['today_revenue'], 0, ',', '.') }} hari ini
                </p>
            </div>
            <div class="bg-green-600/20 p-4 rounded-lg">
                <i class="fas fa-dollar-sign text-green-600 text-3xl"></i>
            </div>
        </div>
    </div>

    <!-- Rating -->
    <div class="bg-[#1a1a1a] rounded-lg p-6 border border-gray-800 hover:border-yellow-600/50 transition">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-400 text-sm mb-1">Rating Rata-rata</p>
                <p class="text-4xl font-bold text-white">4.5</p>
                <p class="text-yellow-400 text-sm mt-1">
                    <i class="fas fa-star mr-1"></i>Dari 127 review
                </p>
            </div>
            <div class="bg-yellow-600/20 p-4 rounded-lg">
                <i class="fas fa-star text-yellow-600 text-3xl"></i>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Ringkasan Pendapatan Chart -->
    <div class="lg:col-span-2 bg-[#1a1a1a] rounded-lg p-6 border border-gray-800">
        <h2 class="text-xl font-bold mb-6 text-white">Ringkasan Pendapatan</h2>
        
        <div class="relative h-80">
            <canvas id="revenueChart"></canvas>
        </div>
    </div>

    <!-- Top Templates -->
    <div class="bg-[#1a1a1a] rounded-lg p-6 border border-gray-800">
        <h2 class="text-xl font-bold mb-6 text-white">Top Templates</h2>
        
        <div class="space-y-4">
            @forelse($topProducts->take(4) as $product)
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <p class="font-semibold text-sm">{{ $product->name }}</p>
                    <p class="text-xs text-gray-400">{{ $product->order_items_count }} Penjualan</p>
                </div>
                <div class="text-right">
                    @if($product->discount_price)
                    <p class="text-green-400 font-bold text-sm">Rp {{ number_format($product->discount_price, 0, ',', '.') }}</p>
                    @else
                    <p class="text-green-400 font-bold text-sm">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    @endif
                </div>
            </div>
            @empty
            <p class="text-center text-gray-400 py-8">Belum ada data</p>
            @endforelse
        </div>
    </div>
</div>

<!-- Transaksi Terbaru -->
<div class="mt-6 bg-[#1a1a1a] rounded-lg border border-gray-800">
    <div class="p-6 border-b border-gray-800">
        <h2 class="text-xl font-bold text-white">Transaksi Terbaru</h2>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-[#0a0a0a] border-b border-gray-800">
                <tr>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-400">ID</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-400">Templates</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-400">Pembeli</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-400">Tanggal</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-400">Harga</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-400">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-800">
                @forelse($recentOrders as $order)
                <tr class="hover:bg-[#0a0a0a] transition">
                    <td class="px-6 py-4 text-sm">{{ $order->order_number }}</td>
                    <td class="px-6 py-4 text-sm">
                        @if($order->items->first())
                            {{ $order->items->first()->product_name }}
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm">{{ $order->customer_name }}</td>
                    <td class="px-6 py-4 text-sm">{{ $order->created_at->format('d M Y') }}</td>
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
                        @else
                        <span class="px-3 py-1 bg-gray-600/20 text-gray-400 rounded-full text-xs">{{ ucfirst($order->status) }}</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                        Belum ada transaksi
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<div id="chart-data" data-revenue="{{ json_encode($monthlyRevenue) }}" style="display: none;"></div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Revenue Chart
const ctx = document.getElementById('revenueChart');
const chartDataElement = document.getElementById('chart-data');
const monthlyData = JSON.parse(chartDataElement.dataset.revenue);

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: monthlyData.map(item => item.month),
        datasets: [{
            label: 'Pendapatan (Rp)',
            data: monthlyData.map(item => item.revenue),
            backgroundColor: '#ef4444',
            borderRadius: 4,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    color: '#1a1a1a'
                },
                ticks: {
                    color: '#9ca3af',
                    callback: function(value) {
                        return 'Rp' + value.toLocaleString('id-ID');
                    }
                }
            },
            x: {
                grid: {
                    display: false
                },
                ticks: {
                    color: '#9ca3af'
                }
            }
        }
    }
});
</script>
@endpush