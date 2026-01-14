<!-- ================================== -->
<!-- resources/views/admin/analytics/index.blade.php -->
<!-- ================================== -->
@extends('admin.layouts.app')

@section('title', 'Analytics - Admin Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-white">Analytics</h1>
            <p class="text-gray-400 mt-1">Analisis mendalam terhadap performa dan insight bisnis Anda</p>
        </div>
        <div class="flex space-x-3">
            <select id="timeRange" class="bg-[#1a1a1a] border border-gray-800 rounded-lg px-4 py-2 text-white focus:outline-none focus:border-red-600 transition font-semibold">
                <option value="7d">7 Hari Terakhir</option>
                <option value="30d" selected>30 Hari Terakhir</option>
                <option value="90d">90 Hari Terakhir</option>
                <option value="1y">1 Tahun Terakhir</option>
            </select>
        </div>
    </div>

    <!-- Revenue Analytics -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Revenue Chart -->
        <div class="bg-[#1a1a1a] rounded-lg p-6 border border-gray-800">
            <h2 class="text-xl font-bold text-white mb-6">Revenue Trend</h2>
            <div class="relative h-80">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        <!-- Revenue by Payment Method -->
        <div class="bg-[#1a1a1a] rounded-lg p-6 border border-gray-800">
            <h2 class="text-xl font-bold text-white mb-6">Revenue by Payment Method</h2>
            <div class="relative h-80">
                <canvas id="paymentMethodChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Sales Analytics -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Orders by Status -->
        <div class="bg-[#1a1a1a] rounded-lg p-6 border border-gray-800">
            <h2 class="text-xl font-bold text-white mb-6">Orders by Status</h2>
            <div class="relative h-80">
                <canvas id="orderStatusChart"></canvas>
            </div>
        </div>

        <!-- Sales by Category -->
        <div class="bg-[#1a1a1a] rounded-lg p-6 border border-gray-800">
            <h2 class="text-xl font-bold text-white mb-6">Sales by Category</h2>
            <div class="relative h-80">
                <canvas id="categoryChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Product Performance -->
    <div class="bg-[#1a1a1a] rounded-lg p-6 border border-gray-800">
        <h2 class="text-xl font-bold text-white mb-6">Top Performing Products</h2>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="border-b border-gray-800">
                    <tr>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-400">Product</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-400">Sales</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-400">Revenue</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-400">Trend</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    @forelse($productPerformance['top_products']->take(5) as $product)
                    <tr class="hover:bg-[#0a0a0a] transition">
                        <td class="px-4 py-3">
                            <div class="flex items-center space-x-3">
                                <div class="aspect-video w-12 bg-gray-800 rounded overflow-hidden">
                                    <img src="{{ \App\Helpers\ImageHelper::getImageSrc($product->image) }}"
                                        alt="{{ $product->name }}" class="w-full h-full object-cover">
                                </div>
                                <div>
                                    <p class="font-semibold text-white">{{ $product->name }}</p>
                                    <p class="text-gray-400 text-sm">{{ $product->category }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <span class="text-blue-400 font-semibold">{{ $product->sales_count ?? 0 }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <span class="text-green-400 font-semibold">Rp {{ number_format($product->total_revenue ?? 0, 0, ',', '.') }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center">
                                <i class="fas fa-arrow-up text-green-400 mr-1"></i>
                                <span class="text-green-400 text-sm">+12%</span>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-gray-400">
                            Belum ada data produk
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Customer Insights -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Customer Acquisition -->
        <div class="bg-[#1a1a1a] rounded-lg p-6 border border-gray-800">
            <h2 class="text-xl font-bold text-white mb-6">Customer Acquisition (30 Hari)</h2>
            <div class="relative h-64">
                <canvas id="customerAcquisitionChart"></canvas>
            </div>
        </div>

        <!-- Customer Metrics -->
        <div class="bg-[#1a1a1a] rounded-lg p-6 border border-gray-800">
            <h2 class="text-xl font-bold text-white mb-6">Customer Insights</h2>
            <div class="space-y-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-400 text-sm">Total Customers</p>
                        <p class="text-2xl font-bold text-white">{{ $customerInsights['total_customers'] }}</p>
                    </div>
                    <div class="bg-blue-600/20 p-3 rounded-lg">
                        <i class="fas fa-users text-blue-600 text-xl"></i>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-400 text-sm">Repeat Customers</p>
                        <p class="text-2xl font-bold text-green-400">{{ $customerInsights['repeat_customers'] }}</p>
                    </div>
                    <div class="bg-green-600/20 p-3 rounded-lg">
                        <i class="fas fa-redo text-green-600 text-xl"></i>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-400 text-sm">Repeat Customer Rate</p>
                        <p class="text-2xl font-bold text-yellow-400">{{ $customerInsights['repeat_customer_rate'] }}%</p>
                    </div>
                    <div class="bg-yellow-600/20 p-3 rounded-lg">
                        <i class="fas fa-percentage text-yellow-600 text-xl"></i>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-400 text-sm">Avg Order Value</p>
                        <p class="text-2xl font-bold text-purple-400">Rp {{ number_format($salesData['average_order_value'], 0, ',', '.') }}</p>
                    </div>
                    <div class="bg-purple-600/20 p-3 rounded-lg">
                        <i class="fas fa-dollar-sign text-purple-600 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Conversion Funnel -->
    <div class="bg-[#1a1a1a] rounded-lg p-6 border border-gray-800">
        <h2 class="text-xl font-bold text-white mb-6">Conversion Funnel</h2>
        <div class="space-y-4">
            <div class="flex items-center justify-between p-4 bg-[#0a0a0a] rounded-lg">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-blue-600/20 rounded-lg flex items-center justify-center">
                        <i class="fas fa-eye text-blue-600"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-white">Visitors</p>
                        <p class="text-gray-400 text-sm">Pengunjung website</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-2xl font-bold text-blue-400">10,000</p>
                    <p class="text-gray-400 text-sm">100%</p>
                </div>
            </div>

            <div class="flex items-center justify-between p-4 bg-[#0a0a0a] rounded-lg">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-yellow-600/20 rounded-lg flex items-center justify-center">
                        <i class="fas fa-shopping-cart text-yellow-600"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-white">Orders</p>
                        <p class="text-gray-400 text-sm">Pesanan berhasil</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-2xl font-bold text-yellow-400">{{ $salesData['total_orders'] }}</p>
                    <p class="text-gray-400 text-sm">{{ $salesData['conversion_rate'] }}%</p>
                </div>
            </div>

            <div class="flex items-center justify-between p-4 bg-[#0a0a0a] rounded-lg">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-green-600/20 rounded-lg flex items-center justify-center">
                        <i class="fas fa-check-circle text-green-600"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-white">Completed</p>
                        <p class="text-gray-400 text-sm">Pesanan selesai</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-2xl font-bold text-green-400">{{ $salesData['completed_orders'] }}</p>
                    <p class="text-gray-400 text-sm">{{ $salesData['total_orders'] > 0 ? round(($salesData['completed_orders'] / $salesData['total_orders']) * 100, 1) : 0 }}%</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Hidden data container -->
<div id="analytics-data" style="display: none;"
     data-monthly-revenue='@json($revenueData["monthly"])'
     data-payment-method='@json($revenueData["by_payment_method"])'
     data-order-status='@json($salesData["orders_by_status"])'
     data-category='@json($salesData["sales_by_category"])'
     data-customer='@json($customerInsights["customer_acquisition"])'>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Get data from hidden container
const analyticsContainer = document.getElementById('analytics-data');
const analyticsData = {
    monthlyRevenue: JSON.parse(analyticsContainer.dataset.monthlyRevenue),
    paymentMethodData: JSON.parse(analyticsContainer.dataset.paymentMethod),
    orderStatusData: JSON.parse(analyticsContainer.dataset.orderStatus),
    categoryData: JSON.parse(analyticsContainer.dataset.category),
    customerData: JSON.parse(analyticsContainer.dataset.customer)
};
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Revenue Chart
    const revenueCtx = document.getElementById('revenueChart');
    const monthlyRevenue = analyticsData.monthlyRevenue;
    new Chart(revenueCtx, {
        type: 'line',
        data: {
            labels: monthlyRevenue.map(item => item.month),
            datasets: [{
                label: 'Revenue',
                data: monthlyRevenue.map(item => item.revenue),
                borderColor: '#ef4444',
                backgroundColor: 'rgba(239, 68, 68, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#1a1a1a' },
                    ticks: {
                        color: '#9ca3af',
                        callback: function(value) {
                            return 'Rp' + value.toLocaleString('id-ID');
                        }
                    }
                },
                x: {
                    grid: { display: false },
                    ticks: { color: '#9ca3af' }
                }
            }
        }
    });

    // Payment Method Chart
    const paymentCtx = document.getElementById('paymentMethodChart');
    const paymentMethodData = window.analyticsData.paymentMethodData;
    new Chart(paymentCtx, {
        type: 'doughnut',
        data: {
            labels: paymentMethodData.map(item => item.payment_method),
            datasets: [{
                data: paymentMethodData.map(item => item.revenue),
                backgroundColor: ['#ef4444', '#3b82f6', '#10b981', '#f59e0b', '#8b5cf6'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { color: '#9ca3af' }
                }
            }
        }
    });

    // Order Status Chart
    const statusCtx = document.getElementById('orderStatusChart');
    const orderStatusData = window.analyticsData.orderStatusData;
    new Chart(statusCtx, {
        type: 'bar',
        data: {
            labels: orderStatusData.map(item => item.status),
            datasets: [{
                label: 'Orders',
                data: orderStatusData.map(item => item.count),
                backgroundColor: '#3b82f6',
                borderRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#1a1a1a' },
                    ticks: { color: '#9ca3af' }
                },
                x: {
                    grid: { display: false },
                    ticks: { color: '#9ca3af' }
                }
            }
        }
    });

    // Category Chart
    const categoryCtx = document.getElementById('categoryChart');
    const categoryData = window.analyticsData.categoryData;
    new Chart(categoryCtx, {
        type: 'pie',
        data: {
            labels: categoryData.map(item => item.category),
            datasets: [{
                data: categoryData.map(item => item.revenue),
                backgroundColor: ['#ef4444', '#3b82f6', '#10b981', '#f59e0b', '#8b5cf6', '#ec4899'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { color: '#9ca3af' }
                }
            }
        }
    });

    // Customer Acquisition Chart
    const customerCtx = document.getElementById('customerAcquisitionChart');
    const customerData = window.analyticsData.customerData;
    new Chart(customerCtx, {
        type: 'line',
        data: {
            labels: customerData.map(item => new Date(item.date).toLocaleDateString('id-ID', { month: 'short', day: 'numeric' })),
            datasets: [{
                label: 'New Customers',
                data: customerData.map(item => item.new_customers),
                borderColor: '#10b981',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#1a1a1a' },
                    ticks: { color: '#9ca3af' }
                },
                x: {
                    grid: { display: false },
                    ticks: { color: '#9ca3af' }
                }
            }
        }
    });
});
</script>
@endpush
@endsection