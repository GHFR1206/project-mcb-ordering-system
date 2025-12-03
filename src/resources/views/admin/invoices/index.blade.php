<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
            <div>
                <h1 class="text-2xl font-black text-gray-800">Laporan Keuangan</h1>
                <p class="text-sm text-gray-500">Rekapitulasi pembayaran dan invoice.</p>
            </div>

            <div class="bg-brand-red text-white px-6 py-3 rounded-2xl shadow-lg shadow-red-200 flex flex-col items-end">
                <span class="text-xs font-medium opacity-80">Total Pendapatan (Sesuai Filter)</span>
                <span class="text-2xl font-black">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</span>
            </div>
        </div>

        <form method="GET" action="{{ route('invoices.index') }}"
            class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 mb-6 grid grid-cols-1 md:grid-cols-4 gap-4 items-end">

            <div>
                <label class="text-xs font-bold text-gray-500 uppercase mb-1">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ request('start_date') }}"
                    class="w-full border-gray-200 rounded-xl text-sm focus:border-brand-red focus:ring-brand-red">
            </div>
            <div>
                <label class="text-xs font-bold text-gray-500 uppercase mb-1">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ request('end_date') }}"
                    class="w-full border-gray-200 rounded-xl text-sm focus:border-brand-red focus:ring-brand-red">
            </div>

            <div>
                <label class="text-xs font-bold text-gray-500 uppercase mb-1">Metode Bayar</label>
                <select name="payment_method"
                    class="w-full border-gray-200 rounded-xl text-sm focus:border-brand-red focus:ring-brand-red bg-white">
                    <option value="">Semua</option>
                    <option value="Cash" {{ request('payment_method') == 'Cash' ? 'selected' : '' }}>Cash</option>
                    <option value="QRIS" {{ request('payment_method') == 'QRIS' ? 'selected' : '' }}>QRIS</option>
                </select>
            </div>

            <div class="flex gap-2">

                <button type="submit" ...><i class="fas fa-filter"></i></button>
                <a href="{{ route('invoices.index') }}" ...><i class="fas fa-undo"></i></a>

                <div class="h-10 w-lg bg-gray-300 mx-1"></div> <a
                    href="{{ route('invoices.export.excel', request()->all()) }}" target="_blank"
                    class="bg-green-600 text-white px-5 py-2.5 rounded-xl hover:bg-green-700 transition shadow-sm"
                    title="Export Excel">
                    <i class="fas fa-file-excel"></i>
                </a>

                <a href="{{ route('invoices.export.pdf', request()->all()) }}" target="_blank"
                    class="bg-red-600 text-white px-5 py-2.5 rounded-xl hover:bg-red-700 transition shadow-sm"
                    title="Export PDF">
                    <i class="fas fa-file-pdf"></i>
                </a>
            </div>
        </form>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-500 font-bold">
                        <tr>
                            <th class="px-6 py-4">No. Invoice</th>
                            <th class="px-6 py-4">Tgl. Transaksi</th>
                            <th class="px-6 py-4">No. Order</th>
                            <th class="px-6 py-4">Metode</th>
                            <th class="px-6 py-4 text-right">Total Bayar</th>
                            <th class="px-6 py-4 text-right">Kembalian</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        @forelse($invoices as $inv)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 font-bold text-gray-800">
                                    {{ $inv->invoice_number }}
                                </td>
                                <td class="px-6 py-4 text-gray-600">
                                    {{ $inv->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('order.show', $inv->order_id) }}"
                                        class="text-blue-500 hover:underline font-medium">
                                        #{{ $inv->order->order_number ?? '-' }}
                                    </a>
                                </td>
                                <td class="px-6 py-4">
                                    @if ($inv->payment_method == 'Cash')
                                        <span
                                            class="inline-flex items-center gap-1 bg-green-50 text-green-700 px-2 py-1 rounded text-xs font-bold border border-green-100">
                                            <i class="fas fa-money-bill"></i> Cash
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center gap-1 bg-blue-50 text-blue-700 px-2 py-1 rounded text-xs font-bold border border-blue-100">
                                            <i class="fas fa-qrcode"></i> QRIS
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right font-black text-gray-800">
                                    Rp {{ number_format($inv->amount_paid, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-right text-gray-500">
                                    Rp {{ number_format($inv->change, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-10 text-center text-gray-400">
                                    <div class="flex flex-col items-center justify-center">
                                        <i class="fas fa-file-invoice-dollar text-4xl mb-3 opacity-50"></i>
                                        <p>Belum ada data transaksi.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-4 border-t border-gray-100">
                {{ $invoices->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
