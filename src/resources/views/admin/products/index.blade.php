<x-app-layout>
    <div class="max-w-7xl mx-8 pb-20">

        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
            <div>
                <h1 class="text-2xl font-black text-gray-800">Manajemen Produk</h1>
                <p class="text-sm text-gray-500 mt-1">Kelola daftar menu, harga, dan ketersediaan stok.</p>
            </div>
            <a href="{{ route('product.create') }}"
                class="bg-brand-red hover:bg-red-700 text-white px-5 py-2.5 rounded-xl font-semibold shadow-lg shadow-red-200 transition-all flex items-center gap-2">
                <i class="fas fa-plus"></i> Tambah Produk Baru
            </a>
        </div>

        <form method="GET" action="{{ route('products.index') }}"
            class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 mb-6 flex flex-col md:flex-row gap-4 justify-between items-center">

            @if (request('sort'))
                <input type="hidden" name="sort" value="{{ request('sort') }}">
                <input type="hidden" name="direction" value="{{ request('direction') }}">
            @endif

            <div class="relative w-full md:w-96">
                <i class="fas fa-search absolute left-4 top-3.5 text-gray-400"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama produk..."
                    class="w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-100 text-gray-800 text-sm rounded-xl focus:outline-none focus:ring-2 focus:ring-red-100 focus:border-brand-red transition-all">
            </div>

            <div class="flex gap-3 w-full md:w-auto">
                <select name="category" onchange="this.form.submit()"
                    class="px-4 pr-8 py-3 bg-gray-50 border border-gray-100 text-gray-600 text-sm rounded-xl focus:outline-none focus:ring-2 focus:ring-red-100 cursor-pointer">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>

                <select name="status" onchange="this.form.submit()"
                    class="px-4 pr-8 py-3 bg-gray-50 border border-gray-100 text-gray-600 text-sm rounded-xl focus:outline-none focus:ring-2 focus:ring-red-100 cursor-pointer">
                    <option value="">Status: Semua</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Non-Aktif</option>
                </select>
            </div>
        </form>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr
                            class="bg-gray-50 border-b border-gray-100 text-xs uppercase text-gray-500 font-bold tracking-wider">

                            <th class="px-6 py-4 rounded-tl-2xl cursor-pointer hover:bg-gray-100 transition-colors"
                                onclick="window.location.href='{{ request()->fullUrlWithQuery(['sort' => 'name', 'direction' => request('direction') === 'asc' ? 'desc' : 'asc']) }}'">
                                <div class="flex items-center gap-1">
                                    Produk
                                    @if (request('sort') == 'name')
                                        <i
                                            class="fas fa-sort-{{ request('direction') == 'asc' ? 'up' : 'down' }} text-brand-red"></i>
                                    @else
                                        <i class="fas fa-sort text-gray-300"></i>
                                    @endif
                                </div>
                            </th>

                            <th class="px-6 py-4 cursor-pointer hover:bg-gray-100 transition-colors"
                                onclick="window.location.href='{{ request()->fullUrlWithQuery(['sort' => 'category_id', 'direction' => request('direction') === 'asc' ? 'desc' : 'asc']) }}'">
                                <div class="flex items-center gap-1">
                                    Kategori
                                    @if (request('sort') == 'category_id')
                                        <i
                                            class="fas fa-sort-{{ request('direction') == 'asc' ? 'up' : 'down' }} text-brand-red"></i>
                                    @endif
                                </div>
                            </th>

                            <th class="px-6 py-4 cursor-pointer hover:bg-gray-100 transition-colors"
                                onclick="window.location.href='{{ request()->fullUrlWithQuery(['sort' => 'price', 'direction' => request('direction') === 'asc' ? 'desc' : 'asc']) }}'">
                                <div class="flex items-center gap-1">
                                    Harga
                                    @if (request('sort') == 'price')
                                        <i
                                            class="fas fa-sort-{{ request('direction') == 'asc' ? 'up' : 'down' }} text-brand-red"></i>
                                    @endif
                                </div>
                            </th>

                            <th class="px-6 py-4 text-center cursor-pointer hover:bg-gray-100 transition-colors"
                                onclick="window.location.href='{{ request()->fullUrlWithQuery(['sort' => 'is_available', 'direction' => request('direction') === 'asc' ? 'desc' : 'asc']) }}'">
                                <div class="flex items-center justify-center gap-1">
                                    Stok
                                    @if (request('sort') == 'is_available')
                                        <i
                                            class="fas fa-sort-{{ request('direction') == 'asc' ? 'up' : 'down' }} text-brand-red"></i>
                                    @endif
                                </div>
                            </th>

                            <th class="px-6 py-4 text-center rounded-tr-2xl">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">

                        @forelse ($products as $p)
                            <tr class="hover:bg-gray-50 transition-colors group">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-4">
                                        <div
                                            class="w-16 h-16 rounded-xl overflow-hidden bg-gray-100 border border-gray-200 shrink-0">
                                            <img src="{{ $p->image ? asset('storage/' . $p->image) : 'https://placehold.co/100' }}"
                                                class="w-full h-full object-cover">
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-gray-900 text-base">{{ $p->name }}</h4>
                                            <p class="text-gray-400 text-xs line-clamp-1 w-48">{{ $p->description }}.
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span
                                        class="px-3 py-1 rounded-full text-xs font-bold bg-orange-100 text-orange-700">
                                        {{ $p->category->name }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 font-bold text-gray-800">Rp
                                    {{ number_format($p->price, 0, ',', '.') }}</td>
                                <td class="px-6 py-4 text-center">
                                    <label class="relative inline-flex items-center cursor-default">
                                        <input type="checkbox" disabled {{ $p->is_available ? 'checked' : '' }}
                                            class="sr-only peer">
                                        <div
                                            class="w-11 h-6 bg-gray-200 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-500">
                                        </div>
                                    </label>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('product.edit', $p->id) }}"
                                            class="w-8 h-8 rounded-lg flex items-center justify-center text-blue-500 hover:bg-blue-50 transition-colors"
                                            title="Edit">
                                            <i class="fas fa-pencil-alt"></i>
                                        </a>
                                        <form id="delete-form-{{ $p->id }}"
                                            action="{{ route('product.delete', $p->id) }}" method="POST"
                                            class="inline-block">
                                            @csrf
                                            @method('DELETE')

                                            <button type="button"
                                                onclick="confirmDelete(event, 'delete-form-{{ $p->id }}')"
                                                class="w-8 h-8 rounded-lg flex items-center justify-center text-red-500 hover:bg-red-50 transition-colors"
                                                title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                    <div class="flex flex-col items-center justify-center">
                                        <i class="fas fa-box-open text-4xl mb-3 text-gray-300"></i>
                                        <p>Tidak ada produk yang ditemukan.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            <script>
                function confirmDelete(event, formId) {
                    event.preventDefault();
                    Swal.fire({
                        title: 'Yakin hapus data ini?',
                        text: "Data yang dihapus tidak bisa dikembalikan!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#DA291C',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Ya, Hapus!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            document.getElementById(formId).submit();
                        }
                    })
                }
            </script>

            <script type="module">
                @if (session('success'))
                    toastr.success("{{ session('success') }}");
                @endif
                @if (session('error'))
                    toastr.error("{{ session('error') }}");
                @endif
            </script>
        </div>
    </div>
</x-app-layout>
