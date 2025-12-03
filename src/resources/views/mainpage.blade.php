<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>McB - Order Now</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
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

        @keyframes bounceIcon {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.3);
            }

            100% {
                transform: scale(1);
            }
        }

        .animate-bounce-icon {
            animation: bounceIcon 0.3s ease-in-out;
        }

        /* Animasi Modal Welcome */
        @keyframes slideUp {
            from {
                transform: translateY(100%);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
    </style>
</head>

<body class="bg-brand-gray text-brand-dark font-sans h-screen flex flex-col overflow-hidden">

    <div id="welcome-modal"
        class="fixed inset-0 bg-brand-red z-[100] flex flex-col items-center justify-center p-4 transition-transform duration-500">
        <div
            class="bg-white p-8 rounded-3xl shadow-2xl max-w-lg w-full text-center space-y-6 animate-[slideUp_0.5s_ease-out]">

            <div class="flex items-center justify-center gap-2 mb-4">
                <h1 class="text-4xl font-black text-brand-red tracking-tight">
                    Mc<span
                        class="bg-brand-yellow text-brand-red px-2 py-1 rounded-lg transform -skew-x-12 inline-block ml-1">B</span>
                </h1>
            </div>

            <h2 class="text-2xl font-bold text-gray-800">Selamat Datang!</h2>
            <p class="text-gray-500">Silakan isi data diri Anda untuk memulai pesanan.</p>

            <form onsubmit="startOrder(event)" class="space-y-6 text-left">

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Alamat Email</label>
                    <input type="email" id="input-customer-email" required
                        class="w-full px-5 py-3 rounded-xl border-2 border-gray-200 focus:border-brand-red focus:ring-0 font-medium transition-colors"
                        placeholder="nama@email.com">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-3">Mau Makan Di mana?</label>
                    <div class="grid grid-cols-2 gap-4">
                        <label class="cursor-pointer">
                            <input type="radio" name="dining_opt" value="dine_in" class="peer sr-only" required
                                checked>
                            <div
                                class="p-4 rounded-xl border-2 border-gray-200 peer-checked:border-brand-red peer-checked:bg-red-50 hover:bg-gray-50 transition-all flex flex-col items-center gap-2 text-gray-400 peer-checked:text-brand-red">
                                <i class="fas fa-utensils text-3xl"></i>
                                <span class="font-bold text-sm">Makan Sini</span>
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="dining_opt" value="takeaway" class="peer sr-only" required>
                            <div
                                class="p-4 rounded-xl border-2 border-gray-200 peer-checked:border-brand-red peer-checked:bg-red-50 hover:bg-gray-50 transition-all flex flex-col items-center gap-2 text-gray-400 peer-checked:text-brand-red">
                                <i class="fas fa-shopping-bag text-3xl"></i>
                                <span class="font-bold text-sm">Bawa Pulang</span>
                            </div>
                        </label>
                    </div>
                </div>

                <button type="submit"
                    class="w-full py-4 bg-brand-yellow text-brand-red rounded-xl font-black text-xl shadow-lg hover:brightness-95 hover:scale-[1.02] transition-all">
                    MULAI PESANAN
                </button>
            </form>
        </div>

        <p class="text-white/80 mt-8 text-sm font-medium">Self-Service Kiosk v1.0</p>
    </div>

    @php
        $productsJson = $product
            ->map(function ($p) {
                return [
                    'id' => $p->id,
                    'name' => $p->name,
                    'description' => $p->description,
                    'price' => $p->price,
                    'category_slug' => $p->category?->slug ?? 'other',
                    'image' => $p->image
                        ? asset('storage/' . $p->image)
                        : 'https://placehold.co/400x300/e0e0e0/999?text=No+Image',
                ];
            })
            ->values();
    @endphp

    <div id="cart-backdrop" onclick="toggleCart()"
        class="fixed inset-0 bg-black/50 backdrop-blur-sm z-[60] hidden transition-opacity opacity-0"></div>

    <div id="cart-drawer"
        class="fixed inset-y-0 right-0 w-full max-w-md bg-white shadow-2xl flex flex-col h-full z-[70] transform translate-x-full transition-transform duration-300 ease-in-out">
        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50">
            <h2 class="text-xl font-black text-gray-800">Pesanan Kamu</h2>
            <button onclick="toggleCart()" class="text-gray-400 hover:text-gray-600"><i
                    class="fas fa-times text-xl"></i></button>
        </div>
        <div id="cart-items-container" class="flex-1 overflow-y-auto p-6 space-y-6"></div>
        <div id="cart-empty-state" class="hidden flex-col items-center justify-center h-full text-gray-400 opacity-60">
            <i class="fas fa-hamburger text-6xl mb-4"></i>
            <p>Keranjang masih kosong nih.</p>
        </div>

        <form action="{{ route('mainpage.checkout') }}" method="POST">
            @csrf
            <input type="hidden" name="cart_data" id="cart-input-data">

            <input type="hidden" name="customer_email" id="form-customer-email">
            <input type="hidden" name="dining_option" id="form-dining-option">
            <input type="hidden" name="note" id="form-customer-note">


            <div class="overflow-y-auto p-6 space-y-6">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Catatan Pesanan (Opsional)</label>
                    <textarea id="input-customer-note" name="note" rows="2"
                        class="w-full px-5 py-3 rounded-xl border-2 border-gray-200 focus:border-brand-red focus:ring-0 resize-none text-sm"
                        placeholder="Contoh: Jangan pedas, es sedikit, tanpa acar..."></textarea>
                </div>
            </div>



            <div id="cart-footer" class="border-t border-gray-100 p-6 bg-gray-50 hidden">
                <div class="space-y-2 mb-6 text-sm">
                    <div class="flex justify-between text-gray-600"><span>Subtotal</span><span class="font-bold"
                            id="cart-subtotal">Rp 0</span></div>
                    <div class="flex justify-between text-gray-600"><span>Pajak (10%)</span><span class="font-bold"
                            id="cart-tax">Rp 0</span></div>
                    <div
                        class="flex justify-between text-xl font-black text-gray-900 border-t border-gray-200 pt-2 mt-2">
                        <span>Total</span><span class="text-brand-red" id="cart-grandtotal">Rp 0</span>
                    </div>
                </div>

                <button type="submit"
                    class="w-full py-4 bg-brand-red text-white rounded-xl font-bold text-lg shadow-lg hover:bg-red-700 transition-all flex items-center justify-center gap-3">
                    <span>Bayar Sekarang</span> <i class="fas fa-arrow-right"></i>
                </button>
        </form>
    </div>
    </div>

    <header class="bg-white shadow-sm z-50 shrink-0 relative">
        <div class="px-6 py-4 flex justify-between items-center max-w-7xl mx-auto w-full">
            <div class="flex items-center gap-2 group cursor-pointer">
                <i
                    class="fas fa-mug-saucer text-2xl text-brand-red transform transition-transform group-hover:rotate-12"></i>
                <h1 class="text-2xl font-black text-brand-red tracking-tight">
                    Mc<span
                        class="bg-brand-yellow text-brand-red px-2 py-0.5 rounded-md transform -skew-x-12 inline-block ml-1">B</span>
                </h1>
            </div>
            <div class="relative">
                <button onclick="toggleCart()"
                    class="w-12 h-12 rounded-full bg-brand-red text-white shadow-lg shadow-red-200 hover:shadow-red-300 hover:scale-105 transition-all duration-300 flex items-center justify-center group">
                    <i id="cart-icon" class="fas fa-shopping-cart text-lg transition-transform"></i>
                </button>
                <span id="cart-badge"
                    class="absolute -top-1 -right-1 bg-brand-yellow text-brand-red border-2 border-white w-6 h-6 flex items-center justify-center rounded-full text-xs font-extrabold shadow-sm transition-transform duration-300 scale-0">0</span>
            </div>
        </div>
    </header>

    <div class="flex flex-1 flex-col md:flex-row overflow-hidden max-w-7xl mx-auto w-full">
        <aside class="w-full md:w-72 bg-white md:border-r border-gray-100 flex-shrink-0 z-40">
            <nav class="p-4 flex md:flex-col gap-3 overflow-x-auto md:overflow-visible scrollbar-hide snap-x">
                @php
                    $navClass =
                        'category-btn w-full text-left px-5 py-3 rounded-xl font-semibold text-gray-500 hover:bg-red-50 hover:text-brand-red transition-all duration-300 flex items-center gap-3 whitespace-nowrap snap-start border border-transparent hover:border-red-100';
                @endphp
                <button onclick="filterMenu('all')"
                    class="{{ $navClass }} bg-red-50 text-brand-red border-red-100 shadow-sm ring-1 ring-red-100"
                    data-category="all">
                    <i class="fas fa-th-large w-5"></i> Semua Menu
                </button>
                @foreach ($category as $c)
                    <button onclick="filterMenu('{{ $c->slug }}')" class="{{ $navClass }}"
                        data-category="{{ $c->slug }}">
                        <i
                            class="fas
                        @switch($c->slug)
                            @case('main-course') fa-drumstick-bite @break
                            @case('minuman') fa-coffee @break
                            @case('dessert') fa-ice-cream @break
                            @case('camilan') fa-cookie @break
                            @default fa-hashtag
                        @endswitch
                        w-5"></i>
                        {{ $c->name }}
                    </button>
                @endforeach
            </nav>
        </aside>

        <main class="flex-1 overflow-y-auto custom-scroll p-4 md:p-8 bg-brand-gray scroll-smooth" id="main-scroll">
            <div class="flex flex-col md:flex-row justify-between items-end mb-8 gap-4">
                <div>
                    <h2 id="section-title" class="text-3xl font-extrabold text-gray-800">Semua Menu</h2>
                    <p class="text-gray-400 text-sm mt-1">Pilih makanan favoritmu sekarang</p>
                </div>
                <div class="relative w-full md:w-64">
                    <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                    <input type="text" oninput="handleSearch(this.value)" placeholder="Cari menu..."
                        class="w-full pl-10 pr-4 py-2 bg-white border border-gray-200 rounded-xl focus:outline-none focus:border-brand-red focus:ring-1 focus:ring-brand-red text-sm">
                </div>
            </div>
            <div id="menu-container"
                class="grid grid-cols-2 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 pb-10"></div>
        </main>
    </div>

    <script>
        const allProducts = @json($productsJson);
        let currentCategory = 'all';
        let currentSearch = '';
        let cart = JSON.parse(localStorage.getItem('mcd_cart')) || [];

        let sessionData = {
            email: '',
            dining_option: 'dine_in',
            note: '',
        };



        function startOrder(e) {

            const emailEl = document.getElementById('input-customer-email');
            const diningEl = document.querySelector('input[name="dining_opt"]:checked');
            const noteEl = document.getElementById('input-customer-note');

            if (!noteEl) {
                alert('Error: Elemen textarea note tidak ditemukan!');
                return;
            }

            const email = emailEl.value;
            const dining = diningEl.value;
            const note = noteEl.value;

            sessionData = {
                email: email,
                dining_option: dining,
                note: note
            };
            localStorage.setItem('mcd_session', JSON.stringify(sessionData));

            const modal = document.getElementById('welcome-modal');
            modal.style.transform = 'translateY(-100%)';

            updateCheckoutForm();

            if (window.toastr) toastr.info(
                `Halo! Selamat memesan untuk ${dining === 'dine_in' ? 'Makan Di Sini' : 'Bawa Pulang'}.`);
        }

        function checkSession() {
            const savedSession = localStorage.getItem('mcd_session');
            if (savedSession) {
                sessionData = JSON.parse(savedSession);
                updateCheckoutForm();

                document.getElementById('welcome-modal').style.display = 'none';
            }
        }

        // DEBUGGGGGGGGGGGGGGGGGGGGGGGGGGGG
        // function debugCheckout(e) {
        //     // 1. STOP PROSES SUBMIT (REM TANGAN)
        //     e.preventDefault();

        //     console.group("🛑 DEBUGGING CHECKOUT DATA");

        //     // 2. Cek Data di Local Storage
        //     console.log("📂 Local Storage (mcd_session):", JSON.parse(localStorage.getItem('mcd_session')));
        //     console.log("🛒 Local Storage (mcd_cart):", JSON.parse(localStorage.getItem('mcd_cart')));

        //     // 3. Cek Data yang Siap Dikirim (Input Hidden)
        //     console.log("📧 Input Hidden [Email]:", document.getElementById('form-customer-email').value);
        //     console.log("🍽️ Input Hidden [Dining]:", document.getElementById('form-dining-option').value);
        //     console.log("📝 Input Hidden [Note]:", document.getElementById('form-customer-note').value);
        //     console.log("📝 Input Note:", document.getElementById('input-customer-note').value);
        //     console.log("📝 Session Note:", note);
        //     console.log("📝 Session Note2:", sessionData.note);
        //     console.log("📦 Input Hidden [Cart Data]:", document.getElementById('cart-input-data').value);

        //     console.groupEnd();

        //     // Notifikasi visual
        //     alert("Proses distop untuk debugging. Cek Inspect Element -> Console!");
        // }

        function updateCheckoutForm() {
            if (sessionData) {
                const emailInput = document.getElementById('form-customer-email');
                const diningInput = document.getElementById('form-dining-option');
                const noteInput = document.getElementById('form-customer-note');

                if (emailInput) emailInput.value = sessionData.email;
                if (diningInput) diningInput.value = sessionData.dining_option;

                if (noteInput) {
                    noteInput.value = sessionData.note || '';
                }
            }
        }

        function renderProducts() {
            const container = document.getElementById('menu-container');
            container.innerHTML = '';

            const filtered = allProducts.filter(item => {
                const matchCat = currentCategory === 'all' || item.category_slug === currentCategory;
                const matchSearch = item.name.toLowerCase().includes(currentSearch.toLowerCase());
                return matchCat && matchSearch;
            });

            if (filtered.length === 0) {
                container.innerHTML =
                    `<div class="col-span-full flex flex-col items-center justify-center py-10 text-gray-400"><i class="fas fa-search text-4xl mb-3"></i><p>Menu tidak ditemukan.</p></div>`;
                return;
            }

            filtered.forEach((item, index) => {
                const formattedPrice = new Intl.NumberFormat('id-ID').format(item.price);
                const delay = index * 50;
                const html = `
                    <div class="group bg-white rounded-2xl p-3 shadow-sm hover:shadow-xl hover:-translate-y-2 transition-all duration-300 border border-transparent hover:border-red-100 flex flex-col h-full" 
                         style="animation: fadeInUp 0.5s ease forwards ${delay}ms; opacity: 0;">
                        <div class="h-40 bg-gray-100 rounded-xl overflow-hidden relative mb-4">
                            <img src="${item.image}" alt="${item.name}" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                            <div class="absolute inset-0 bg-black/5 group-hover:bg-transparent transition-colors"></div>
                        </div>
                        <div class="flex flex-col flex-1 px-1">
                            <h3 class="font-bold text-lg text-gray-800 leading-tight mb-1">${item.name}</h3>
                            <p class="text-xs text-gray-500 line-clamp-2 mb-4 flex-1">${item.description || 'Menu andalan kami.'}</p>
                            <div class="flex items-center justify-between mt-auto pt-3 border-t border-dashed border-gray-100">
                                <span class="font-black text-lg text-gray-900">Rp${formattedPrice}</span>
                                <button onclick="addToCart(${item.id})" class="w-10 h-10 rounded-full bg-brand-yellow text-brand-dark flex items-center justify-center shadow-md hover:bg-[#e6b225] hover:scale-110 active:scale-90 transition-all duration-200"><i class="fas fa-plus"></i></button>
                            </div>
                        </div>
                    </div>`;
                container.innerHTML += html;
            });
        }

        const style = document.createElement('style');
        style.innerHTML =
            `@keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }`;
        document.head.appendChild(style);

        function filterMenu(cat) {
            currentCategory = cat;
            document.getElementById('main-scroll').scrollTo({
                top: 0,
                behavior: 'smooth'
            });
            document.getElementById('section-title').textContent = cat === 'all' ? 'Semua Menu' : cat.charAt(0)
                .toUpperCase() + cat.slice(1);

            document.querySelectorAll('.category-btn').forEach(btn => {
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
            renderProducts();
        }

        function handleSearch(val) {
            currentSearch = val;
            renderProducts();
        }

        function addToCart(id) {
            const product = allProducts.find(p => p.id === id);
            if (!product) return;
            const existingItem = cart.find(item => item.id === id);
            if (existingItem) {
                existingItem.quantity++;
            } else {
                cart.push({
                    ...product,
                    quantity: 1
                });
            }
            saveAndRenderCart();
            if (window.toastr) toastr.success(`${product.name} masuk keranjang!`);
            const icon = document.getElementById('cart-icon');
            icon.classList.add('animate-bounce-icon');
            setTimeout(() => icon.classList.remove('animate-bounce-icon'), 300);
        }

        function updateQty(id, change) {
            const item = cart.find(i => i.id === id);
            if (!item) return;
            item.quantity += change;
            if (item.quantity <= 0) {
                cart = cart.filter(i => i.id !== id);
            }
            saveAndRenderCart();
        }

        function saveAndRenderCart() {
            localStorage.setItem('mcd_cart', JSON.stringify(cart));
            document.getElementById('cart-input-data').value = JSON.stringify(cart);
            updateCheckoutForm();

            const badge = document.getElementById('cart-badge');
            badge.innerText = cart.length;
            if (cart.length > 0) badge.classList.remove('scale-0');
            else badge.classList.add('scale-0');

            const container = document.getElementById('cart-items-container');
            const emptyState = document.getElementById('cart-empty-state');
            const footer = document.getElementById('cart-footer');

            container.innerHTML = '';
            let subtotal = 0;

            if (cart.length === 0) {
                emptyState.classList.remove('hidden');
                emptyState.classList.add('flex');
                footer.classList.add('hidden');
            } else {
                emptyState.classList.add('hidden');
                emptyState.classList.remove('flex');
                footer.classList.remove('hidden');
                cart.forEach(item => {
                    const totalItem = item.price * item.quantity;
                    subtotal += totalItem;
                    container.innerHTML += `
                        <div class="flex gap-4 items-center animate-fade-in-up">
                            <div class="w-14 h-14 bg-gray-100 rounded-lg overflow-hidden shrink-0"><img src="${item.image}" class="w-full h-full object-cover"></div>
                            <div class="flex-1"><h4 class="font-bold text-gray-800 text-sm line-clamp-1">${item.name}</h4><p class="text-brand-red font-bold text-sm">Rp${new Intl.NumberFormat('id-ID').format(totalItem)}</p></div>
                            <div class="flex items-center gap-2 bg-gray-100 rounded-full px-2 py-1">
                                <button onclick="updateQty(${item.id}, -1)" class="w-5 h-5 flex items-center justify-center bg-white rounded-full text-xs shadow hover:text-red-500"><i class="fas fa-minus"></i></button>
                                <span class="text-xs font-bold w-4 text-center">${item.quantity}</span>
                                <button onclick="updateQty(${item.id}, 1)" class="w-5 h-5 flex items-center justify-center bg-brand-yellow rounded-full text-xs shadow hover:brightness-90"><i class="fas fa-plus"></i></button>
                            </div>
                        </div>`;
                });
                const tax = subtotal * 0.1;
                document.getElementById('cart-subtotal').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(
                    subtotal);
                document.getElementById('cart-tax').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(tax);
                document.getElementById('cart-grandtotal').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(
                    subtotal + tax);
            }
        }

        function toggleCart() {
            const drawer = document.getElementById('cart-drawer');
            const backdrop = document.getElementById('cart-backdrop');
            if (drawer.classList.contains('translate-x-full')) {
                drawer.classList.remove('translate-x-full');
                backdrop.classList.remove('hidden');
                setTimeout(() => backdrop.classList.remove('opacity-0'), 10);
            } else {
                drawer.classList.add('translate-x-full');
                backdrop.classList.add('opacity-0');
                setTimeout(() => backdrop.classList.add('hidden'), 300);
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            renderProducts();
            saveAndRenderCart();
            checkSession();

            toastr.options = {
                "closeButton": true,
                "progressBar": true,
                "positionClass": "toast-bottom-right",
                "timeOut": "3000",
                "showMethod": "slideDown",
                "hideMethod": "slideUp"
            };

            @if (session('success'))
                toastr.success("{{ session('success') }}");
            @endif
            @if (session('error'))
                toastr.error("{{ session('error') }}");
            @endif
        });
    </script>
</body>

</html>
