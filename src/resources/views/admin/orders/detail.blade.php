<x-app-layout>
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <div class="mb-6">
            <a href="{{ route('orders.index') }}"
                class="text-gray-500 hover:text-brand-red text-sm flex items-center gap-2">
                <i class="fas fa-arrow-left"></i> Kembali ke Daftar
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
                        <h2 class="font-bold text-gray-800">Item Pesanan</h2>
                        <span class="text-xs font-bold bg-white border border-gray-200 px-2 py-1 rounded text-gray-500">
                            {{ $order->items->count() }} Items
                        </span>
                    </div>

                    <div class="p-6">
                        @foreach ($order->items as $item)
                            <div class="flex items-start gap-4 mb-6 last:mb-0">
                                <div class="w-16 h-16 bg-gray-100 rounded-lg overflow-hidden shrink-0">
                                    @if ($item->product && $item->product->image)
                                        <img src="{{ asset('storage/' . $item->product->image) }}"
                                            class="w-full h-full object-cover">
                                    @else
                                        <div class="flex items-center justify-center h-full text-gray-300"><i
                                                class="fas fa-image"></i></div>
                                    @endif
                                </div>

                                <div class="flex-1">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <h4 class="font-bold text-gray-800">{{ $item->product_name }}</h4>
                                            <p class="text-xs text-gray-500">Harga Satuan: Rp
                                                {{ number_format($item->unit_price, 0, ',', '.') }}</p>
                                        </div>
                                        <div class="text-right">
                                            <p class="font-bold text-gray-900">Rp
                                                {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                                            <p class="text-xs text-gray-500">Qty: x{{ $item->quantity }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @if (!$loop->last)
                                <hr class="border-dashed border-gray-100 mb-6">
                            @endif
                        @endforeach
                    </div>

                    <div class="bg-gray-50 px-6 py-4 border-t border-gray-100">
                        <div class="flex justify-between text-sm mb-2">
                            <span class="text-gray-500">Subtotal</span>
                            <span class="font-semibold">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-sm mb-4">
                            <span class="text-gray-500">Pajak (10%)</span>
                            <span class="font-semibold">Rp {{ number_format($order->tax, 0, ',', '.') }}</span>
                        </div>
                        <div
                            class="flex justify-between text-xl font-black text-gray-800 pt-4 border-t border-gray-200">
                            <span>Total Bayar</span>
                            <span class="text-brand-red">Rp
                                {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4">Informasi Order</h3>

                    <div class="space-y-4">
                        <div>
                            <label class="text-xs text-gray-400 block">No. Order / Antrian</label>
                            <p class="font-bold text-lg text-gray-800">{{ $order->order_number }} <span
                                    class="text-gray-300">|</span> <span
                                    class="text-brand-red">{{ $order->queue_number }}</span></p>
                        </div>

                        <div>
                            <label class="text-xs text-gray-400 block">Pelanggan</label>
                            <p class="font-semibold text-gray-800">{{ $order->customer_name }}</p>
                            <p class="text-sm text-gray-500">{{ $order->customer_email ?? '-' }}</p>
                        </div>

                        <div>
                            <label class="text-xs text-gray-400 block">Catatan</label>
                            <p
                                class="text-sm text-gray-600 bg-yellow-50 p-3 rounded-lg border border-yellow-100 italic">
                                "{{ $order->note ?? 'Tidak ada catatan.' }}"
                            </p>
                        </div>

                        <div>
                            <label class="text-xs text-gray-400 block mb-1">Status Pesanan</label>
                            <span
                                class="inline-block px-3 py-1 rounded-full text-xs font-bold uppercase bg-gray-100 text-gray-800 border border-gray-200">
                                {{ $order->status }}
                            </span>
                        </div>
                    </div>

                    <div class="mt-8 pt-6 border-t border-gray-100">
                        <a href="{{ route('order.edit', $order->id) }}"
                            class="block w-full py-3 bg-brand-red text-white text-center rounded-xl font-bold shadow-lg shadow-red-100 hover:bg-red-700 transition">
                            Update Status
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
