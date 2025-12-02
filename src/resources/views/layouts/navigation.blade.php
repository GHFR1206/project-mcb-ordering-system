 <nav class="flex-1 overflow-y-auto py-4">
     <ul class="space-y-1 px-3">
         <li>
             <a href="{{ route('mainpage.dashboard') }}"
                 class="{{ request()->routeIs('mainpage.dashboard') ? 'items-center gap-3 px-4 py-3 bg-red-50 text-brand-red rounded-xl font-semibold transition-colors' : 'flex items-center gap-3 px-4 py-3 text-gray-500 hover:bg-gray-50 hover:text-gray-900 rounded-xl font-medium transition-colors group' }}">
                 <i class="fas fa-th-large w-5"></i>
                 <span>Dashboard</span>
             </a>
         </li>

         <li>
             <a href="{{ route('products.index') }}"
                 class="{{ request()->routeIs('products.index') ? 'items-center gap-3 px-4 py-3 bg-red-50 text-brand-red rounded-xl font-semibold transition-colors' : 'flex items-center gap-3 px-4 py-3 text-gray-500 hover:bg-gray-50 hover:text-gray-900 rounded-xl font-medium transition-colors group' }}">
                 <i class="fas fa-utensils w-5 group-hover:text-brand-red transition-colors"></i>
                 <span>Menu Makanan</span>
             </a>
         </li>

         <li>
             <a href="#"
                 class="{{ request()->routeIs('category.index') ? 'items-center gap-3 px-4 py-3 bg-red-50 text-brand-red rounded-xl font-semibold transition-colors' : 'flex items-center gap-3 px-4 py-3 text-gray-500 hover:bg-gray-50 hover:text-gray-900 rounded-xl font-medium transition-colors group' }}">
                 <i class="fas fa-receipt w-5 group-hover:text-brand-red transition-colors"></i>
                 <span>Pesanan Masuk</span>
                 <span class="ml-auto bg-brand-red text-white text-xs font-bold px-2 py-0.5 rounded-full">3</span>
             </a>
         </li>

         <li>
             <a href="#"
                 class="{{ request()->routeIs('pesanan.index') ? 'items-center gap-3 px-4 py-3 bg-red-50 text-brand-red rounded-xl font-semibold transition-colors' : 'flex items-center gap-3 px-4 py-3 text-gray-500 hover:bg-gray-50 hover:text-gray-900 rounded-xl font-medium transition-colors group' }}">
                 <i class="fas fa-users w-5 group-hover:text-brand-red transition-colors"></i>
                 <span>Pelanggan</span>
             </a>
         </li>
     </ul>

     <div class="px-3 mt-8">
         <p class="px-4 text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Laporan</p>
         <a href="#"
             class="flex items-center gap-3 px-4 py-2 text-gray-500 hover:text-gray-900 rounded-xl font-medium text-sm">
             <i class="fas fa-chart-line w-5"></i> Penjualan
         </a>
         <a href="#"
             class="flex items-center gap-3 px-4 py-2 text-gray-500 hover:text-gray-900 rounded-xl font-medium text-sm">
             <i class="fas fa-file-invoice w-5"></i> Invoice
         </a>
     </div>
 </nav>
