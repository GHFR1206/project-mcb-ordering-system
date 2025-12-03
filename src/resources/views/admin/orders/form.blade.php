<x-app-layout>
    <div class="max-w-5xl mx-auto px-4 py-12">
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">

            <div class="px-8 py-6 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
                <h1 class="text-xl font-black text-gray-800">Edit Pesanan #{{ $order->order_number }}</h1>
                <span
                    class="px-3 py-1 bg-white border rounded text-xs font-bold text-gray-500">{{ $order->status }}</span>
            </div>

            <form action="{{ route('order.update', $order->id) }}" method="POST" class="p-8 space-y-8">
                @csrf
                @method('PUT')

                <div class="grid">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Email Pelanggan</label>
                        <input type="email" name="customer_email" value="{{ $order->customer_email }}"
                            class="w-full px-4 py-2 border rounded-xl">

                        <input type="hidden" name="dining_option" value="{{ $order->dining_option }}">
                    </div>
                </div>

                <hr class="border-gray-100">

                <div>
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="font-bold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-utensils text-brand-red"></i> Item Menu
                        </h3>
                        <button type="button" onclick="addItemRow()"
                            class="px-4 py-2 bg-green-100 text-green-700 rounded-lg text-sm font-bold hover:bg-green-200 transition">
                            <i class="fas fa-plus mr-1"></i> Tambah Menu
                        </button>
                    </div>

                    <div class="border border-gray-200 rounded-xl overflow-hidden">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-gray-50 text-gray-500 font-bold border-b border-gray-200">
                                <tr>
                                    <th class="px-4 py-3">Nama Produk</th>
                                    <th class="px-4 py-3 w-24 text-center">Qty</th>
                                    <th class="px-4 py-3 w-16 text-center">Hapus</th>
                                </tr>
                            </thead>
                            <tbody id="order-items-body" class="divide-y divide-gray-100">

                                @foreach ($order->items as $index => $item)
                                    <tr class="item-row">
                                        <td class="px-4 py-2">
                                            <select name="items[{{ $index }}][product_id]"
                                                class="w-full border-gray-200 rounded-lg text-sm focus:border-brand-red focus:ring-brand-red">
                                                @foreach ($products as $p)
                                                    <option value="{{ $p->id }}"
                                                        {{ $item->product_id == $p->id ? 'selected' : '' }}>
                                                        {{ $p->name }} - Rp {{ number_format($p->price) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td class="px-4 py-2 text-center">
                                            <input type="number" name="items[{{ $index }}][quantity]"
                                                value="{{ $item->quantity }}" min="1"
                                                class="w-20 text-center border-gray-200 rounded-lg">
                                        </td>
                                        <td class="px-4 py-2 text-center">
                                            <button type="button" onclick="removeRow(this)"
                                                class="text-red-500 hover:text-red-700">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-4 pt-4 border-t border-gray-100">
                    <a href="{{ route('orders.index') }}"
                        class="px-6 py-3 border border-gray-200 rounded-xl text-gray-600 font-bold hover:bg-gray-50">
                        Batal
                    </a>
                    <button type="submit"
                        class="px-6 py-3 bg-brand-red text-white rounded-xl font-bold shadow-lg shadow-red-200 hover:bg-red-700 transition">
                        Simpan & Hitung Ulang
                    </button>
                </div>

            </form>
        </div>
    </div>

    <script type="module">
        @if (session('success'))
            toastr.success("{{ session('success') }}");
        @endif
        @if (session('error'))
            toastr.error("{{ session('error') }}");
        @endif
    </script>

    <script>
        // 1. DEFINISI VARIABLE OPTIONS (INI YANG SEBELUMNYA MISSING)
        // Kita generate string HTML option dari PHP di sini
        const productOptions = `
            <option value="" disabled selected>Pilih Produk...</option>
            @foreach ($products as $p)
                <option value="{{ $p->id }}">{{ $p->name }} - Rp {{ number_format($p->price) }}</option>
            @endforeach
        `;

        // 2. FUNGSI TAMBAH BARIS
        function addItemRow() {
            const tbody = document.getElementById('order-items-body');

            // Generate ID Unik (Timestamp) agar index array tidak bentrok
            const uniqueId = Date.now();

            const row = document.createElement('tr');
            row.className = 'item-row animate-fade-in-up bg-yellow-50';

            // Perhatikan name="items[${uniqueId}][...]"
            row.innerHTML = `
                <td class="px-4 py-2">
                    <select name="items[${uniqueId}][product_id]" class="w-full border-gray-200 rounded-lg text-sm focus:border-brand-red focus:ring-brand-red" required>
                        ${productOptions} </select>
                </td>
                <td class="px-4 py-2 text-center">
                    <input type="number" name="items[${uniqueId}][quantity]" value="1" min="1" class="w-20 text-center border-gray-200 rounded-lg" required>
                </td>
                <td class="px-4 py-2 text-center">
                    <button type="button" onclick="removeRow(this)" class="text-red-500 hover:text-red-700">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </td>
            `;

            tbody.appendChild(row);
        }

        // 3. FUNGSI HAPUS BARIS
        function removeRow(btn) {
            const row = btn.closest('tr');
            if (document.querySelectorAll('.item-row').length > 1) {
                row.remove();
            } else {
                alert("Minimal harus ada 1 menu.");
            }
        }
    </script>
</x-app-layout>
