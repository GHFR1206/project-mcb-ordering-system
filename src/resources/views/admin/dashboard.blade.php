<x-app-layout>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <div class="mb-8">
            <h1 class="text-2xl font-black text-gray-800">Dashboard Overview</h1>
            <p class="text-sm text-gray-500">Ringkasan performa restoran hari ini!</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between">
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Pendapatan (Hari Ini)</p>
                    <h3 class="text-2xl font-black text-gray-800 mt-1">Rp {{ number_format($todayRevenue, 0, ',', '.') }}
                    </h3>
                </div>
                <div class="mt-4 flex items-center text-xs font-bold text-green-600 bg-green-50 px-2 py-1 rounded w-max">
                    <i class="fas fa-arrow-up mr-1"></i> Data Realtime
                </div>
            </div>

            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between">
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Pesanan (Hari Ini)</p>
                    <h3 class="text-2xl font-black text-gray-800 mt-1">{{ $todayOrders }}</h3>
                </div>
                <div class="mt-4 flex items-center text-xs font-bold text-blue-600 bg-blue-50 px-2 py-1 rounded w-max">
                    <i class="fas fa-shopping-bag mr-1"></i> Transaksi Masuk
                </div>
            </div>

            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between">
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Menu Aktif</p>
                    <h3 class="text-2xl font-black text-gray-800 mt-1">{{ $totalMenu }}</h3>
                </div>
                <div
                    class="mt-4 flex items-center text-xs font-bold text-yellow-600 bg-yellow-50 px-2 py-1 rounded w-max">
                    <i class="fas fa-hamburger mr-1"></i> Siap Dijual
                </div>
            </div>

            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between">
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Pelanggan Unik</p>
                    <h3 class="text-2xl font-black text-gray-800 mt-1">{{ number_format($totalCustomers) }}</h3>
                </div>
                <div
                    class="mt-4 flex items-center text-xs font-bold text-purple-600 bg-purple-50 px-2 py-1 rounded w-max">
                    <i class="fas fa-users mr-1"></i> Total Email Terdata
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <div class="lg:col-span-2 bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="font-bold text-gray-800">Analitik Penjualan (7 Hari Terakhir)</h3>
                    <span class="text-xs bg-gray-100 text-gray-500 px-2 py-1 rounded">Berdasarkan Invoice</span>
                </div>
                <div class="h-80 w-full">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <h3 class="font-bold text-gray-800 mb-6 flex items-center gap-2">
                    <i class="fas fa-fire text-brand-red"></i> Menu Terlaris
                </h3>
                <div class="space-y-5">
                    @forelse($topProducts as $index => $item)
                        <div class="flex items-center gap-4">
                            <div
                                class="w-10 h-10 rounded-full bg-brand-yellow flex items-center justify-center text-brand-red font-black text-sm">
                                #{{ $index + 1 }}
                            </div>
                            <div class="flex-1">
                                <h4 class="font-bold text-gray-800 text-sm">
                                    {{ $item->product->name ?? 'Produk Terhapus' }}
                                </h4>
                                <p class="text-xs text-gray-500">{{ $item->total_qty }}x Terjual</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-gray-400 text-sm">Belum ada data penjualan.</p>
                    @endforelse
                </div>

                <div class="mt-8 pt-6 border-t border-gray-100 text-center">
                    <a href="{{ route('orders.index') }}" class="text-sm font-bold text-brand-red hover:underline">Lihat
                        Semua Pesanan</a>
                </div>
            </div>
        </div>

        <div class="mt-8 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                <h3 class="font-bold text-gray-800">Pesanan Terbaru Masuk</h3>
                <a href="{{ route('orders.index') }}"
                    class="text-xs font-bold bg-gray-100 px-3 py-1 rounded-lg hover:bg-gray-200 transition">Lihat
                    Semua</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 text-gray-500 font-bold uppercase text-xs">
                        <tr>
                            <th class="px-6 py-3">ID Order</th>
                            <th class="px-6 py-3">Pelanggan</th>
                            <th class="px-6 py-3">Total</th>
                            <th class="px-6 py-3 text-center">Status</th>
                            <th class="px-6 py-3 text-center">Waktu</th>
                            <th class="px-6 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($recentOrders as $order)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-3 font-bold text-gray-800">
                                    {{ $order->order_number }}
                                </td>
                                <td class="px-6 py-3">
                                    {{ $order->customer_email ?? 'Guest' }}
                                </td>
                                <td class="px-6 py-3 font-bold text-gray-800">
                                    Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-3 text-center">
                                    @php
                                        $statusColor = match ($order->status) {
                                            'pending' => 'bg-yellow-100 text-yellow-800',
                                            'paid' => 'bg-blue-100 text-blue-800',
                                            'completed' => 'bg-green-100 text-green-800',
                                            'cancelled' => 'bg-red-100 text-red-800',
                                            default => 'bg-gray-100 text-gray-800',
                                        };
                                    @endphp
                                    <span
                                        class="px-3 py-1 rounded-full text-[10px] font-bold uppercase {{ $statusColor }}">
                                        {{ $order->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-3 text-center text-gray-500">
                                    {{ $order->created_at->diffForHumans() }}
                                </td>
                                <td class="px-6 py-3 text-center">
                                    <a href="{{ route('order.show', $order->id) }}"
                                        class="text-gray-400 hover:text-brand-red">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('salesChart').getContext('2d');

            // Data dari Controller Laravel
            const labels = @json($chartLabels);
            const data = @json($chartData);

            // Buat Gradient Merah
            const gradient = ctx.createLinearGradient(0, 0, 0, 400);
            gradient.addColorStop(0, 'rgba(218, 41, 28, 0.5)'); // Brand Red transparant
            gradient.addColorStop(1, 'rgba(218, 41, 28, 0)');

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Pendapatan (Rp)',
                        data: data,
                        borderColor: '#DA291C', // Brand Red
                        backgroundColor: gradient,
                        borderWidth: 2,
                        pointBackgroundColor: '#fff',
                        pointBorderColor: '#DA291C',
                        pointHoverBackgroundColor: '#DA291C',
                        pointHoverBorderColor: '#fff',
                        fill: true,
                        tension: 0.4 // Garis lengkung halus
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return 'Rp ' + new Intl.NumberFormat('id-ID').format(context.raw);
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                borderDash: [2, 4],
                                color: '#f0f0f0'
                            },
                            ticks: {
                                callback: function(value) {
                                    return 'Rp ' + value / 1000 + 'k'; // Singkat angka
                                }
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        });
    </script>
</x-app-layout>
