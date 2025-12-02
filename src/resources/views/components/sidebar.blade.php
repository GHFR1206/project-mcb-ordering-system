<aside id="sidebar"
    class="bg-white w-64 border-r border-gray-200 hidden md:flex flex-col transition-all duration-300 z-20 fixed md:relative h-full">
    <div class="h-16 flex items-center justify-center border-b border-gray-100">
        <div class="flex items-center gap-2 text-brand-red font-black text-xl">
            <i class="fas fa-hamburger text-2xl"></i>
            <span>McAdmin</span>
        </div>
    </div>

    @include('layouts.navigation')

    <div class="border-t border-gray-100 p-4">
        <div class="flex items-center gap-3 cursor-pointer hover:bg-gray-50 p-2 rounded-lg transition">
            <img src="https://ui-avatars.com/api/?name=Admin+McD&background=FFC72C&color=DA291C" alt="Admin"
                class="w-10 h-10 rounded-full border border-gray-200">
            <div class="flex-1 min-w-0">
                <p class="text-sm font-bold text-gray-900 truncate">Manager Store</p>
                <p class="text-xs text-gray-500 truncate">admin@mcd.com</p>
            </div>
            <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
        </div>
    </div>
</aside>
