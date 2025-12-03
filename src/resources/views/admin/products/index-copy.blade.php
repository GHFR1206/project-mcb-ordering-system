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

        <div
            class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 mb-6 flex flex-col md:flex-row gap-4 justify-between items-center">
            <div class="relative w-full md:w-96">
                <i class="fas fa-search absolute left-4 top-3.5 text-gray-400"></i>
                <input type="text" placeholder="Cari nama produk..."
                    class="w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-100 text-gray-800 text-sm rounded-xl focus:outline-none focus:ring-2 focus:ring-red-100 focus:border-brand-red transition-all">
            </div>

            <div class="flex gap-3 w-full md:w-auto">
                <select
                    class="px-4 py-3 bg-gray-50 border border-gray-100 text-gray-600 text-sm rounded-xl focus:outline-none focus:ring-2 focus:ring-red-100 cursor-pointer">
                    <option value="">Semua Kategori</option>
                    <option value="burger">Burger</option>
                    <option value="chicken">Ayam</option>
                    <option value="drink">Minuman</option>
                </select>
                <select
                    class="px-4 py-3 bg-gray-50 border border-gray-100 text-gray-600 text-sm rounded-xl focus:outline-none focus:ring-2 focus:ring-red-100 cursor-pointer">
                    <option value="">Status: Semua</option>
                    <option value="active">Aktif</option>
                    <option value="inactive">Non-Aktif</option>
                </select>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr
                            class="bg-gray-50 border-b border-gray-100 text-xs uppercase text-gray-500 font-bold tracking-wider">
                            <th class="px-6 py-4 rounded-tl-2xl">Produk</th>
                            <th class="px-6 py-4">Kategori</th>
                            <th class="px-6 py-4">Harga</th>
                            <th class="px-6 py-4 text-center">Stok</th>
                            <th class="px-6 py-4 text-center rounded-tr-2xl">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">

                        @foreach ($product as $p)
                            <tr class="hover:bg-gray-50 transition-colors group">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-4">
                                        <div
                                            class="w-16 h-16 rounded-xl overflow-hidden bg-gray-100 border border-gray-200">
                                            <img src="{{ $p->image }}" class="w-full h-full object-cover">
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
                                <td class="px-6 py-4 font-bold text-gray-800">Rp{{ number_format($p->price) }}</td>
                                <td class="px-6 py-4 text-center">
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" checked class="sr-only peer">
                                        <div
                                            class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-500">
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
                        @endforeach

                    </tbody>
                </table>
            </div>
            <script>
                function confirmDelete(event, formId) {
                    event.preventDefault(); // Cegah form submit langsung

                    Swal.fire({
                        title: 'Yakin hapus data ini?',
                        text: "Data yang dihapus tidak bisa dikembalikan!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#DA291C', // Warna Merah Brand
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Ya, Hapus!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Cari form berdasarkan ID dan submit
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

                @if (session('info'))
                    toastr.info("{{ session('info') }}");
                @endif

                @if (session('warning'))
                    toastr.warning("{{ session('warning') }}");
                @endif
            </script>
</x-app-layout>
