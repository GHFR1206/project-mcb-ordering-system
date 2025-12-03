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
        <div class="flex-1 flex flex-col h-screen overflow-hidden relative">

            <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-6 z-10 shrink-0">

                <div class="flex items-center gap-4">
                    <button onclick="toggleSidebar()" class="md:hidden text-gray-500 hover:text-brand-red">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    <h2 class="font-bold text-gray-700 text-sm hidden md:block">
                        Panel Admin
                    </h2>
                </div>

                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-2 cursor-pointer">
                        <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name ?? 'Admin' }}&background=DA291C&color=fff"
                            class="w-8 h-8 rounded-full border border-gray-200">
                        <span
                            class="text-sm font-semibold text-gray-700 hidden md:block">{{ Auth::user()->name ?? 'Admin' }}</span>
                    </div>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto p-6 scroll-smooth bg-gray-50">
                {{ $slot }}
            </main>

        </div>
    </div>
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
