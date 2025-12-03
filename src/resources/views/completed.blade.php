<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Order Selesai #{{ $order->order_number }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 font-sans min-h-screen flex flex-col items-center justify-center p-4">

    <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl overflow-hidden relative">

        <div class="bg-brand-red h-4 rounded-t-3xl"></div>

        <div class="p-8 text-center">

            <div
                class="w-20 h-20 bg-green-100 text-green-500 rounded-full flex items-center justify-center mx-auto mb-6 shadow-sm animate-bounce">
                <i class="fas fa-check text-4xl"></i>
            </div>

            <h1 class="text-2xl font-black text-gray-800 mb-2">Pesanan Diterima!</h1>

            @if ($order->status == 'pending')
                <div class="bg-orange-50 text-orange-600 px-4 py-2 rounded-lg text-sm font-bold mb-6 inline-block">
                    <i class="fas fa-cash-register mr-1"></i> Silakan Bayar di Kasir
                </div>
            @else
                <p class="text-gray-500 text-sm mb-6">Mohon tunggu pesanan Anda disiapkan.</p>
            @endif

            <div class="bg-gray-50 rounded-2xl p-6 border-2 border-dashed border-gray-200 mb-8">
                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Nomor Pesanan</p>
                <h2 class="text-md font-black text-brand-red tracking-tighter leading-none">
                    {{ $order->order_number }}
                </h2>
                <div
                    class="mt-4 inline-block px-3 py-1 bg-brand-yellow text-brand-red text-xs font-bold rounded-full uppercase">
                    {{ $order->dining_option == 'dine_in' ? 'Makan Di Sini' : 'Bawa Pulang' }}
                </div>
            </div>

            <div class="text-left space-y-3 mb-8 bg-gray-50 p-4 rounded-xl">
                @foreach ($order->items as $item)
                    <div class="flex justify-between text-sm text-gray-700">
                        <span><span class="font-bold">{{ $item->quantity }}x</span> {{ $item->product->name }}</span>
                        <span class="font-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                    </div>
                @endforeach

                <div class="border-t border-gray-200 pt-3 mt-3 flex justify-between items-center">
                    <span class="text-gray-500 font-medium">Total Tagihan</span>
                    <span class="text-xl font-black text-gray-800">Rp
                        {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                </div>
            </div>

            <a href="{{ route('mainpage.index') }}"
                class="block w-full py-4 bg-brand-red text-white rounded-xl font-bold text-lg shadow-lg hover:bg-red-700 transition-all transform hover:scale-[1.02]">
                Pesanan Baru
            </a>

            <div class="mt-6 text-sm text-gray-400 flex justify-center items-center gap-2">
                <i class="fas fa-clock animate-pulse"></i>
                <span>Kembali otomatis dalam <span id="countdown" class="font-bold text-brand-red">10</span>
                    detik</span>
            </div>
        </div>
    </div>

    <script>
        // Jalankan saat halaman selesai dimuat
        document.addEventListener('DOMContentLoaded', () => {
            localStorage.removeItem('mcd_cart');
            localStorage.removeItem('mcd_session');

            let timeLeft = 10;
            const countdownEl = document.getElementById('countdown');
            const mainPageUrl = "{{ route('mainpage.index') }}";

            const timer = setInterval(() => {
                timeLeft--;

                if (countdownEl) {
                    countdownEl.innerText = timeLeft;
                }
                // Jika waktu habis, pindah halama
                if (timeLeft <= 0) {
                    clearInterval(timer);
                    window.location.href = mainPageUrl;
                }
            }, 1000);
        });
    </script>

</body>

</html>
