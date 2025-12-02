<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>McB</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Custom scrollbar untuk area menu */
        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }

        .custom-scroll::-webkit-scrollbar {
            width: 6px;
        }

        .custom-scroll::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .custom-scroll::-webkit-scrollbar-thumb {
            background: #d1d5db;
            border-radius: 10px;
        }
    </style>
</head>

<body class="bg-brand-gray text-brand-dark font-sans h-screen flex flex-col overflow-hidden">

    <header class="bg-white shadow-sm z-50 shrink-0 relative">
        <div class="px-6 py-4 flex justify-between items-center max-w-7xl mx-auto w-full">
            <div class="flex items-center gap-2 group cursor-pointer">
                <i
                    class="fas fa-hamburger text-2xl text-brand-red transform transition-transform group-hover:rotate-12"></i>
                <h1 class="text-2xl font-black text-brand-red tracking-tight">
                    Mc<span
                        class="bg-brand-yellow text-brand-red px-2 py-0.5 rounded-md transform -skew-x-12 inline-block ml-1">Laravel</span>
                </h1>
            </div>

            <div class="relative">
                <button onclick="alert('Keranjang dibuka!')"
                    class="w-12 h-12 rounded-full bg-brand-red text-white shadow-lg shadow-red-200 hover:shadow-red-300 hover:scale-105 transition-all duration-300 flex items-center justify-center group">
                    <i id="cart-icon" class="fas fa-shopping-cart text-lg transition-transform"></i>
                </button>
                <span id="cart-count"
                    class="absolute -top-1 -right-1 bg-brand-yellow text-brand-red border-2 border-white w-6 h-6 flex items-center justify-center rounded-full text-xs font-extrabold shadow-sm transition-transform duration-300 scale-0">
                    0
                </span>
            </div>
        </div>
    </header>

    <div class="flex flex-1 flex-col md:flex-row overflow-hidden max-w-7xl mx-auto w-full">

        <aside class="w-full md:w-72 bg-white md:border-r border-gray-100 flex-shrink-0 z-40">
            <nav class="p-4 flex md:flex-col gap-3 overflow-x-auto md:overflow-visible scrollbar-hide snap-x">
                @php
                    $navClass =
                        'category-btn w-full text-left px-5 py-3 rounded-xl font-semibold text-gray-500 hover:bg-red-50 hover:text-brand-red transition-all duration-300 flex items-center gap-3 whitespace-nowrap snap-start border border-transparent hover:border-red-100';
                    $activeClass = 'bg-red-50 text-brand-red border-red-100 shadow-sm ring-1 ring-red-100';
                @endphp


                <button onclick="filterMenu('all')" class="{{ $navClass }} active" data-category="all">
                    <i class="fas fa-th-large w-5"></i> Semua Menu
                </button>
                @foreach ($category as $c)
                    <button onclick="filterMenu({{ $c->slug }})" class="{{ $navClass }}"
                        data-category="{{ $c->slug }}">
                        <i
                            class="fas 
                            @switch($c->slug)
                        @case('burger')
                            fa-hamburger
                            @break
                        @case('chicken')
                            fa-drumstick-bite
                            @break
                        @case('drink')
                            fa-coffee
                            @break
                        @case('dessert')
                            fa-ice-cream
                            @break
                        @case('snack')
                            fa-cookie
                            @break
                        @default
                        fa-hashtag
                            
                    @endswitch  w-5"></i>
                        {{ $c->name }}
                    </button>
                @endforeach
            </nav>
        </aside>

        <main class="flex-1 overflow-y-auto custom-scroll p-4 md:p-8 bg-brand-gray scroll-smooth" id="main-scroll">

            <div class="flex justify-between items-end mb-8">
                <div>
                    <h2 id="section-title" class="text-3xl font-extrabold text-gray-800">Semua Menu</h2>
                    <p class="text-gray-400 text-sm mt-1">Pilih makanan favoritmu sekarang</p>
                </div>
            </div>

            <div id="menu-container" class="grid grid-cols-2 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 pb-10">
                @foreach ($product as $p)
                    <div class="group bg-white rounded-2xl p-3 shadow-sm hover:shadow-xl hover:-translate-y-2 transition-all duration-300 border border-transparent hover:border-red-100 flex flex-col h-full opacity-0 animate-fade-in-up"
                        style="animation-delay: ${index * 100}ms">
                        <div class="h-40 bg-gray-100 rounded-xl overflow-hidden relative mb-4">
                            <img src="{{ $p->image }}" alt="{{ $p->name }}"
                                class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                            <div class="absolute inset-0 bg-black/5 group-hover:bg-transparent transition-colors"></div>
                        </div>

                        <div class="flex flex-col flex-1 px-1">
                            <h3 class="font-bold text-lg text-gray-800 leading-tight mb-1">{{ $p->name }}</h3>
                            <p class="text-xs text-gray-500 line-clamp-2 mb-4 flex-1">{{ $p->description }}</p>

                            <div
                                class="flex items-center justify-between mt-auto pt-3 border-t border-dashed border-gray-100">
                                <span class="font-black text-lg text-gray-900">Rp{{ number_format($p->price) }}</span>
                                <button onclick="addToCart(this)"
                                    class="w-10 h-10 rounded-full bg-brand-yellow text-brand-dark flex items-center justify-center shadow-md hover:bg-[#e6b225] hover:scale-110 active:scale-90 transition-all duration-200">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>

        </main>
    </div>

    <script>
        let cartCount = 0;
        const container = document.getElementById('menu-container');
        const titleEl = document.getElementById('section-title');
        const cartBadge = document.getElementById('cart-count');
        const cartIcon = document.getElementById('cart-icon');



        // Filter Logic
        function filterMenu(cat) {
            // Scroll to top
            document.getElementById('main-scroll').scrollTo({
                top: 0,
                behavior: 'smooth'
            });

            renderMenu(cat);

            // Update Title
            const titles = {
                'all': 'Semua Menu',
                'burger': 'Burger',
                'chicken': 'Ayam & Nasi',
                'drink': 'Minuman',
                'dessert': 'Dessert'
            };
            titleEl.textContent = titles[cat];

            // Update Active State
            document.querySelectorAll('.category-btn').forEach(btn => {
                // Kita manipulasi class string Tailwind secara manual di JS
                if (btn.dataset.category === cat) {
                    btn.classList.add('bg-red-50', 'text-brand-red', 'border-red-100', 'shadow-sm', 'ring-1',
                        'ring-red-100');
                    btn.classList.remove('text-gray-500', 'border-transparent');
                } else {
                    btn.classList.remove('bg-red-50', 'text-brand-red', 'border-red-100', 'shadow-sm', 'ring-1',
                        'ring-red-100');
                    btn.classList.add('text-gray-500', 'border-transparent');
                }
            });
        }

        // Cart Logic
        function addToCart(btn) {
            cartCount++;
            cartBadge.textContent = cartCount;
            cartBadge.classList.remove('scale-0'); // Show badge

            // Animasi Cart Icon
            cartIcon.parentElement.classList.add('scale-110'); // Tombol membesar
            setTimeout(() => cartIcon.parentElement.classList.remove('scale-110'), 150);

            // Animasi Ikon lompat (custom Tailwind animation di config)
            cartIcon.classList.add('animate-bounce-icon');
            setTimeout(() => cartIcon.classList.remove('animate-bounce-icon'), 600);
        }

        // Init
        renderMenu('all');
    </script>
</body>

</html>
