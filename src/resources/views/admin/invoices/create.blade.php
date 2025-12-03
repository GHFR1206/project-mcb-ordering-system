<x-app-layout>
    <div class="max-w-xl mx-auto px-4 py-12">
        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">

            <div class="bg-brand-red px-8 py-6 text-white text-center">
                <h2 class="text-lg font-bold opacity-90">Tagihan Order #{{ $order->order_number }}</h2>
                <h1 class="text-4xl font-black mt-2">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</h1>
            </div>

            <form action="{{ route('invoice.store', $order->id) }}" method="POST" class="p-8 space-y-6">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Metode Pembayaran</label>
                    <div class="grid grid-cols-2 gap-4">
                        <label class="cursor-pointer">
                            <input type="radio" name="payment_method" value="Cash" class="peer sr-only" checked>
                            <div
                                class="py-3 px-4 rounded-xl border-2 border-gray-200 text-center font-bold text-gray-500 peer-checked:border-brand-red peer-checked:bg-red-50 peer-checked:text-brand-red transition">
                                <i class="fas fa-money-bill-wave mr-2"></i> Tunai (Cash)
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="payment_method" value="QRIS" class="peer sr-only">
                            <div
                                class="py-3 px-4 rounded-xl border-2 border-gray-200 text-center font-bold text-gray-500 peer-checked:border-brand-red peer-checked:bg-red-50 peer-checked:text-brand-red transition">
                                <i class="fas fa-qrcode mr-2"></i> QRIS
                            </div>
                        </label>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Uang Diterima (Rp)</label>
                    <input type="number" id="amount_paid" name="amount_paid"
                        class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 text-lg font-bold focus:border-brand-red focus:ring-0"
                        placeholder="0" min="{{ $order->total_amount }}" required>
                    @error('amount_paid')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div class="bg-gray-50 p-4 rounded-xl border border-gray-200 flex justify-between items-center">
                    <span class="text-gray-500 font-bold">Kembalian</span>
                    <span id="change_display" class="text-xl font-black text-gray-800">Rp 0</span>
                </div>

                <button type="submit"
                    class="w-full py-4 bg-brand-red text-white rounded-xl font-bold text-lg shadow-lg hover:bg-red-700 transition transform hover:scale-[1.02]">
                    PROSES PEMBAYARAN
                </button>

                <div class="text-center">
                    <a href="{{ route('orders.index') }}" class="text-sm text-gray-400 hover:text-gray-600">Batal</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        const totalAmount = {{ $order->total_amount }};
        const inputPay = document.getElementById('amount_paid');
        const displayChange = document.getElementById('change_display');

        inputPay.addEventListener('input', function() {
            const paid = parseFloat(this.value) || 0;
            const change = paid - totalAmount;

            if (change >= 0) {
                displayChange.innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(change);
                displayChange.classList.remove('text-red-500');
                displayChange.classList.add('text-gray-800');
            } else {
                displayChange.innerText = 'Kurang Rp ' + new Intl.NumberFormat('id-ID').format(Math.abs(change));
                displayChange.classList.add('text-red-500');
                displayChange.classList.remove('text-gray-800');
            }
        });
    </script>
</x-app-layout>
