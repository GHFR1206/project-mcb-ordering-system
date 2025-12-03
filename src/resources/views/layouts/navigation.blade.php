 <nav class="flex-1 overflow-y-auto py-4">
     <ul class="space-y-1 px-3">
         <li>
             <a href="{{ route('mainpage.dashboard') }}"
                 class="{{ request()->routeIs('mainpage.dashboard') ? 'flex items-center gap-3 px-4 py-3 bg-red-50 text-brand-red rounded-xl font-semibold transition-colors' : 'flex items-center gap-3 px-4 py-3 text-gray-500 hover:bg-gray-50 hover:text-gray-900 rounded-xl font-medium transition-colors group' }}">
                 <i class="fas fa-th-large w-5"></i>
                 <span>Dashboard</span>
             </a>
         </li>

         <li>
             <a href="{{ route('products.index') }}"
                 class="{{ request()->routeIs('products.index') ? 'flex items-center gap-3 px-4 py-3 bg-red-50 text-brand-red rounded-xl font-semibold transition-colors' : 'flex items-center gap-3 px-4 py-3 text-gray-500 hover:bg-gray-50 hover:text-gray-900 rounded-xl font-medium transition-colors group' }}">
                 <i class="fas fa-utensils w-5 group-hover:text-brand-red transition-colors"></i>
                 <span>Menu Makanan</span>
             </a>
         </li>

         <li>
             <a href="{{ route('category.index') }}"
                 class="{{ request()->routeIs('category.index') ? 'flex items-center gap-3 px-4 py-3 bg-red-50 text-brand-red rounded-xl font-semibold transition-colors' : 'flex items-center gap-3 px-4 py-3 text-gray-500 hover:bg-gray-50 hover:text-gray-900 rounded-xl font-medium transition-colors group' }}">
                 <i class="fas fa-receipt w-5 group-hover:text-brand-red transition-colors"></i>
                 <span>Kategori</span>
             </a>
         </li>

         <li>
             <a href="{{ route('orders.index') }}"
                 class="{{ request()->routeIs('orders.index') ? 'flex items-center gap-3 px-4 py-3 bg-red-50 text-brand-red rounded-xl font-semibold transition-colors' : 'flex items-center gap-3 px-4 py-3 text-gray-500 hover:bg-gray-50 hover:text-gray-900 rounded-xl font-medium transition-colors group' }}">
                 <i class="fas fa-users w-5 group-hover:text-brand-red transition-colors"></i>
                 <span>Pemesanan</span>
             </a>
         </li>

         <li>
             <a href="{{ route('invoices.index') }}"
                 class="{{ request()->routeIs('invoices.index') ? 'flex items-center gap-3 px-4 py-3 bg-red-50 text-brand-red rounded-xl font-semibold transition-colors' : 'flex items-center gap-3 px-4 py-3 text-gray-500 hover:bg-gray-50 hover:text-gray-900 rounded-xl font-medium transition-colors group' }}">
                 <i class="fas fa-file-invoice w-5 group-hover:text-brand-red transition-colors"></i>
                 <span>Invoice</span>
             </a>
         </li>
     </ul>
 </nav>
