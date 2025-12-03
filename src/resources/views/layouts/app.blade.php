<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        @if (request()->routeIs('mainpage.dashboard'))
            Dashboard - McB
        @elseif(request()->routeIs('products.index'))
            Products - McB
        @elseif(request()->routeIs('category.index'))
            Categories - McB
        @elseif(request()->routeIs('pesanan.index'))
            Pesanan - McB
        @else
            McB
        @endif
    </title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 font-sans text-gray-800">

    <div class="flex h-screen overflow-hidden">

        @include('components.sidebar')

        <main class="flex-1 flex flex-col h-screen overflow-hidden relative overflow-y-auto pt-7">

            {{-- <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-6 z-10">
                <button onclick="toggleSidebar()" class="md:hidden text-gray-500 hover:text-brand-red">
                    <i class="fas fa-bars text-xl"></i>
                </button>

                <div class="hidden md:flex items-center bg-gray-100 rounded-lg px-4 py-2 w-96">
                    <i class="fas fa-search text-gray-400 mr-3"></i>
                    <input type="text" placeholder="Cari pesanan, menu, atau pelanggan..."
                        class="bg-transparent border-none outline-none text-sm w-full text-gray-600 placeholder-gray-400">
                </div>

                <div class="flex items-center gap-4">
                    <button class="relative p-2 text-gray-400 hover:text-gray-600 transition">
                        <i class="fas fa-bell"></i>
                        <span
                            class="absolute top-1 right-1 w-2 h-2 bg-brand-red rounded-full border border-white"></span>
                    </button>
                    <button class="md:hidden">
                        <img src="https://ui-avatars.com/api/?name=A&background=DA291C&color=fff"
                            class="w-8 h-8 rounded-full">
                    </button>
                </div>
            </header> --}}

            {{ $slot }}
        </main>
    </div>



    <script>
        // 1. Sidebar Toggle Logic for Mobile
        const sidebar = document.getElementById('sidebar');

        function toggleSidebar() {
            sidebar.classList.toggle('hidden');
            sidebar.classList.toggle('absolute'); // Agar floating di mobile
            sidebar.classList.toggle('h-full');
        }

        // 2. Chart.js Configuration
        const ctx = document.getElementById('salesChart').getContext('2d');

        // Buat Gradient Merah
        const gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(218, 41, 28, 0.2)'); // Brand Red transparant
        gradient.addColorStop(1, 'rgba(218, 41, 28, 0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
                datasets: [{
                    label: 'Penjualan (Ribuan)',
                    data: [1200, 1900, 3000, 2500, 3200, 4500, 3800],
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
                    } // Sembunyikan legenda
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            borderDash: [2, 4],
                            color: '#f0f0f0'
                        },
                        ticks: {
                            font: {
                                family: "'Poppins', sans-serif",
                                size: 10
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            font: {
                                family: "'Poppins', sans-serif",
                                size: 10
                            }
                        }
                    }
                }
            }
        });
    </script>
</body>

</html>
