<x-app-layout>
    <div class="flex-1 overflow-y-auto p-6 scroll-smooth">
        <div class="max-w-7xl mx-auto">
            <div class="flex justify-between items-end mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Dashboard Overview</h1>
                    <p class="text-gray-500 text-sm">Ringkasan performa restoran hari ini!</p>
                </div>
                <button
                    class="bg-brand-red hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-medium shadow-sm transition flex items-center gap-2">
                    <i class="fas fa-plus"></i> Tambah Menu
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex flex-col">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <p class="text-xs font-semibold text-gray-400 uppercase">Total Pendapatan</p>
                            <h3 class="text-2xl font-black text-gray-800 mt-1">Rp 12.5jt</h3>
                        </div>
                        <div class="p-2 bg-green-50 text-green-600 rounded-lg">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                    </div>
                    <span class="text-xs text-green-600 font-medium bg-green-50 px-2 py-1 rounded w-max">
                        <i class="fas fa-arrow-up mr-1"></i> +12% dari kemarin
                    </span>
                </div>

                <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex flex-col">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <p class="text-xs font-semibold text-gray-400 uppercase">Total Pesanan</p>
                            <h3 class="text-2xl font-black text-gray-800 mt-1">145</h3>
                        </div>
                        <div class="p-2 bg-blue-50 text-blue-600 rounded-lg">
                            <i class="fas fa-shopping-bag"></i>
                        </div>
                    </div>
                    <span class="text-xs text-blue-600 font-medium bg-blue-50 px-2 py-1 rounded w-max">
                        <i class="fas fa-arrow-up mr-1"></i> +5 order baru
                    </span>
                </div>

                <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex flex-col">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <p class="text-xs font-semibold text-gray-400 uppercase">Menu Aktif</p>
                            <h3 class="text-2xl font-black text-gray-800 mt-1">48</h3>
                        </div>
                        <div class="p-2 bg-brand-yellow/20 text-yellow-600 rounded-lg">
                            <i class="fas fa-hamburger"></i>
                        </div>
                    </div>
                    <span class="text-xs text-gray-500 font-medium">Update terakhir: 1 jam lalu</span>
                </div>

                <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex flex-col">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <p class="text-xs font-semibold text-gray-400 uppercase">Pelanggan</p>
                            <h3 class="text-2xl font-black text-gray-800 mt-1">2.4k</h3>
                        </div>
                        <div class="p-2 bg-purple-50 text-purple-600 rounded-lg">
                            <i class="fas fa-user-friends"></i>
                        </div>
                    </div>
                    <span class="text-xs text-purple-600 font-medium bg-purple-50 px-2 py-1 rounded w-max">
                        +14 Member Baru
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">

                <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 lg:col-span-2">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="font-bold text-gray-800">Analitik Penjualan</h3>
                        <select
                            class="text-xs border-gray-200 rounded-md text-gray-500 bg-gray-50 px-2 py-1 outline-none">
                            <option>Minggu Ini</option>
                            <option>Bulan Ini</option>
                        </select>
                    </div>
                    <div class="h-64">
                        <canvas id="salesChart"></canvas>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
                    <h3 class="font-bold text-gray-800 mb-4">Menu Terlaris 🔥</h3>
                    <div class="space-y-4">
                        <div class="flex items-center gap-3">
                            <img src="https://placehold.co/100x100/orange/white?text=BM"
                                class="w-12 h-12 rounded-lg object-cover">
                            <div class="flex-1">
                                <h4 class="font-bold text-sm text-gray-800">Big Mac</h4>
                                <p class="text-xs text-gray-500">120 terjual</p>
                            </div>
                            <span class="font-bold text-sm text-gray-800">Rp 5.4jt</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <img src="https://placehold.co/100x100/red/white?text=P"
                                class="w-12 h-12 rounded-lg object-cover">
                            <div class="flex-1">
                                <h4 class="font-bold text-sm text-gray-800">PaNas 1</h4>
                                <p class="text-xs text-gray-500">98 terjual</p>
                            </div>
                            <span class="font-bold text-sm text-gray-800">Rp 3.7jt</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <img src="https://placehold.co/100x100/blue/white?text=MCF"
                                class="w-12 h-12 rounded-lg object-cover">
                            <div class="flex-1">
                                <h4 class="font-bold text-sm text-gray-800">McFlurry Oreo</h4>
                                <p class="text-xs text-gray-500">85 terjual</p>
                            </div>
                            <span class="font-bold text-sm text-gray-800">Rp 1.2jt</span>
                        </div>
                    </div>
                    <button
                        class="w-full mt-6 py-2 text-xs font-semibold text-brand-red border border-red-100 rounded-lg hover:bg-red-50 transition">
                        Lihat Semua Menu
                    </button>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-5 border-b border-gray-100 flex justify-between items-center">
                    <h3 class="font-bold text-gray-800">Pesanan Terbaru</h3>
                    <a href="#" class="text-sm text-brand-red font-semibold hover:underline">Lihat
                        Semua</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-gray-600">
                        <thead class="bg-gray-50 text-xs uppercase font-semibold text-gray-500">
                            <tr>
                                <th class="px-6 py-4">ID Order</th>
                                <th class="px-6 py-4">Pelanggan</th>
                                <th class="px-6 py-4">Menu</th>
                                <th class="px-6 py-4">Total</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4">Waktu</th>
                                <th class="px-6 py-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 font-bold text-gray-800">#ORD-001</td>
                                <td class="px-6 py-4">Budi Santoso</td>
                                <td class="px-6 py-4 truncate max-w-xs">2x Big Mac, 1x Cola</td>
                                <td class="px-6 py-4 font-semibold">Rp 105.000</td>
                                <td class="px-6 py-4">
                                    <span
                                        class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-bold">Cooking</span>
                                </td>
                                <td class="px-6 py-4 text-gray-400">Baru saja</td>
                                <td class="px-6 py-4">
                                    <button class="text-gray-400 hover:text-brand-red transition"><i
                                            class="fas fa-eye"></i></button>
                                </td>
                            </tr>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 font-bold text-gray-800">#ORD-002</td>
                                <td class="px-6 py-4">Siti Aminah</td>
                                <td class="px-6 py-4 truncate max-w-xs">1x PaNas Spesial</td>
                                <td class="px-6 py-4 font-semibold">Rp 42.000</td>
                                <td class="px-6 py-4">
                                    <span
                                        class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">Completed</span>
                                </td>
                                <td class="px-6 py-4 text-gray-400">5 menit lalu</td>
                                <td class="px-6 py-4">
                                    <button class="text-gray-400 hover:text-brand-red transition"><i
                                            class="fas fa-eye"></i></button>
                                </td>
                            </tr>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 font-bold text-gray-800">#ORD-003</td>
                                <td class="px-6 py-4">Joko Anwar</td>
                                <td class="px-6 py-4 truncate max-w-xs">3x McFlurry Oreo</td>
                                <td class="px-6 py-4 font-semibold">Rp 45.000</td>
                                <td class="px-6 py-4">
                                    <span
                                        class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-bold">Cancelled</span>
                                </td>
                                <td class="px-6 py-4 text-gray-400">10 menit lalu</td>
                                <td class="px-6 py-4">
                                    <button class="text-gray-400 hover:text-brand-red transition"><i
                                            class="fas fa-eye"></i></button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
