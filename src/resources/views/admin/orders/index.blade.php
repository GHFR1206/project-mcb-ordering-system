<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-black text-gray-800">Riwayat Pesanan</h1>
                <p class="text-sm text-gray-500">Pantau semua pesanan masuk dari pelanggan.</p>
            </div>
            <a href="{{ route('mainpage.index') }}" target="_blank"
                class="bg-brand-red text-white px-4 py-2 rounded-xl font-bold text-sm shadow-md hover:bg-red-700 transition">
                <i class="fas fa-desktop mr-2"></i> Buka Kiosk
            </a>
        </div>

        <form method="GET" action="{{ route('orders.index') }}"
            class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 mb-6 flex flex-col md:flex-row gap-4 justify-between items-center">

            @if (request('sort_by'))
                <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                <input type="hidden" name="sort_direction" value="{{ request('sort_direction') }}">
            @endif

            <div class="relative w-full md:w-96">
                <button type="submit"
                    class="absolute left-4 top-3.5 text-gray-400 hover:text-brand-red transition-colors z-10">
                    <i class="fas fa-search"></i>
                </button>

                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari No. Order / Nama... (Enter)"
                    class="w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-100 text-gray-800 text-sm rounded-xl focus:outline-none focus:ring-2 focus:ring-red-100 focus:border-brand-red transition-all">
            </div>

            <div class="w-full md:w-auto">
                <select name="status" onchange="this.form.submit()"
                    class="w-full md:w-48 px-4 py-3 bg-gray-50 border border-gray-100 text-gray-600 text-sm rounded-xl focus:outline-none focus:ring-2 focus:ring-red-100 cursor-pointer">
                    <option value="">Semua Status</option>
                    @foreach (['pending', 'completed', 'cancelled'] as $status)
                        <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                            {{ ucfirst($status) }}
                        </option>
                    @endforeach
                </select>
            </div>
        </form>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500 font-bold">
                    <tr>
                        <th class="px-6 py-4 cursor-pointer hover:bg-gray-100 transition group"
                            onclick="window.location.href='{{ request()->fullUrlWithQuery(['sort_by' => 'order_number', 'sort_direction' => request('sort_direction') === 'asc' ? 'desc' : 'asc']) }}'">
                            <div class="flex items-center justify-between">
                                <span>No. Order</span>
                                @if (request('sort_by') == 'order_number')
                                    <i
                                        class="fas fa-sort-{{ request('sort_direction') == 'asc' ? 'up' : 'down' }} text-brand-red"></i>
                                @else
                                    <i class="fas fa-sort text-gray-300 opacity-0 group-hover:opacity-50"></i>
                                @endif
                            </div>
                        </th>

                        <th class="px-6 py-4 hover:bg-gray-100 transition group">
                            <div class="flex items-center justify-between gap-2">
                                <span>Pelanggan</span>

                            </div>
                        </th>

                        <th class="px-6 py-4">Tipe</th>

                        <th class="px-6 py-4 cursor-pointer hover:bg-gray-100 transition group"
                            onclick="window.location.href='{{ request()->fullUrlWithQuery(['sort_by' => 'total_amount', 'sort_direction' => request('sort_direction') === 'asc' ? 'desc' : 'asc']) }}'">
                            <div class="flex items-center justify-between gap-2">
                                <span>Total</span>
                                @if (request('sort_by') == 'total_amount')
                                    <i
                                        class="fas fa-sort-{{ request('sort_direction') == 'asc' ? 'up' : 'down' }} text-brand-red"></i>
                                @else
                                    <i class="fas fa-sort text-gray-300 opacity-0 group-hover:opacity-50"></i>
                                @endif
                            </div>
                        </th>

                        <th class="px-6 py-4 text-center cursor-pointer hover:bg-gray-100 transition group"
                            onclick="window.location.href='{{ request()->fullUrlWithQuery(['sort_by' => 'status', 'sort_direction' => request('sort_direction') === 'asc' ? 'desc' : 'asc']) }}'">
                            <div class="inline-flex items-center gap-2">
                                <span>Status</span>
                                @if (request('sort_by') == 'status')
                                    <i
                                        class="fas fa-sort-{{ request('sort_direction') == 'asc' ? 'up' : 'down' }} text-brand-red"></i>
                                @else
                                    <i class="fas fa-sort text-gray-300 opacity-0 group-hover:opacity-50"></i>
                                @endif
                            </div>
                        </th>

                        <th class="px-6 py-4 text-center cursor-pointer hover:bg-gray-100 transition group"
                            onclick="window.location.href='{{ request()->fullUrlWithQuery(['sort_by' => 'created_at', 'sort_direction' => request('sort_direction') === 'asc' ? 'desc' : 'asc']) }}'">
                            <div class="inline-flex items-center gap-2">
                                <span>Tanggal</span>
                                @if (request('sort_by') == 'created_at' || !request('sort_by'))
                                    <i
                                        class="fas fa-sort-{{ request('sort_direction', 'desc') == 'asc' ? 'up' : 'down' }} text-brand-red"></i>
                                @else
                                    <i class="fas fa-sort text-gray-300 opacity-0 group-hover:opacity-50"></i>
                                @endif
                            </div>
                        </th>

                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @forelse($orders as $order)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 font-bold text-gray-800">
                                {{ $order->order_number }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-semibold">{{ $order->customer_email }}</div>
                                <div class="text-xs text-gray-400">{{ $order->customer_email ?? '-' }}</div>
                            </td>
                            <td class="px-6 py-4">
                                @if ($order->dining_option == 'dine_in')
                                    <span class="bg-blue-50 text-blue-600 px-2 py-1 rounded text-xs font-bold"><i
                                            class="fas fa-utensils mr-1"></i> Dine In</span>
                                @else
                                    <span class="bg-orange-50 text-orange-600 px-2 py-1 rounded text-xs font-bold"><i
                                            class="fas fa-shopping-bag mr-1"></i> Take Away</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 font-bold text-gray-800">Rp
                                {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-center">
                                @php
                                    $statusClass = match ($order->status) {
                                        'pending' => 'bg-yellow-100 text-yellow-800',
                                        'completed' => 'bg-gray-100 text-gray-800',
                                        'cancelled' => 'bg-red-100 text-red-800',
                                        default => 'bg-gray-100 text-gray-800',
                                    };
                                @endphp
                                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase {{ $statusClass }}">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center text-gray-500">
                                {{ $order->created_at->format('d M Y H:i') }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-2">

                                    @if ($order->status == 'pending')
                                        <a href="{{ route('invoice.create', $order->id) }}"
                                            class="w-8 h-8 flex items-center justify-center rounded-lg bg-green-100 text-green-600 hover:bg-green-600 hover:text-white transition"
                                            title="Proses Pembayaran">
                                            <i class="fas fa-cash-register"></i>
                                        </a>
                                    @endif

                                    <a href="{{ route('order.show', $order->id) }}" ...>
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <a href="{{ route('order.edit', $order->id) }}" ...>
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-gray-400">Belum ada pesanan masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    </div>
</x-app-layout>
