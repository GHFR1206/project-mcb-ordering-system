<x-app-layout>
    <div class="max-w-5xl mx-auto pb-20">

        <div class="flex items-center gap-4 mb-8">
            <a href="/admin/products"
                class="w-10 h-10 flex items-center justify-center rounded-xl bg-white border border-gray-200 text-gray-500 hover:text-brand-red hover:border-brand-red transition-all shadow-sm">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="text-2xl font-black text-gray-800">
                    {{ isset($product) ? 'Edit Menu: ' . $product->name : 'Tambah Menu Baru' }}
                </h1>
                <p class="text-sm text-gray-500">
                    {{ isset($product) ? 'Perbarui informasi detail menu.' : 'Isi detail makanan dengan lengkap.' }}

                </p>
            </div>
        </div>

        <form action="{{ isset($product) ? route('product.update', $product->id) : route('product.store') }}"
            method="POST" enctype="multipart/form-data">
            @csrf
            @if (isset($product))
                @method('PUT')
            @endif
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                <div class="lg:col-span-2 space-y-6">

                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                        <h3 class="font-bold text-gray-800 mb-4 border-b border-gray-100 pb-2">Informasi Dasar</h3>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Nama Menu <span
                                        class="text-red-500">*</span></label>
                                <input type="text" name="name" id="nameInput"
                                    value="{{ old('name', $product->name ?? '') }}"
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-brand-red focus:ring-1 focus:ring-brand-red transition-all"
                                    placeholder="Misal: Big Mac" onchange="slugChange()">
                                @error('name')
                                    <span class="text-xs text-red-500">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-2">Kategori <span
                                            class="text-red-500">*</span></label>
                                    <select name="category_id"
                                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-brand-red bg-white">
                                        <option value="" disabled selected>Pilih Kategori</option>
                                        @foreach ($category as $cat)
                                            <option value="{{ $cat->id }}"
                                                {{ old('category_id', $product->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                                                {{ $cat->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                        <span class="text-xs text-red-500">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-2">Slug (URL) <span
                                            class="text-gray-400 text-xs font-normal">(Auto-generated)</span></label>
                                    <input type="text" name="slug" id="slugInput"
                                        value="{{ old('slug', $product->slug ?? '') }}"
                                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm bg-gray-50 text-gray-500"
                                        placeholder="big-mac" readonly>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Deskripsi Singkat</label>
                                <textarea name="description" rows="4"
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-brand-red transition-all"
                                    placeholder="Jelaskan rasa, bahan utama, dan keunggulan menu ini...">{{ old('description', $product->description ?? '') }}</textarea>
                                <p class="text-xs text-gray-400 mt-1 text-right">0/150 karakter</p>
                                @error('description')
                                    <span class="text-xs text-red-500">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                        <h3 class="font-bold text-gray-800 mb-4 border-b border-gray-100 pb-2">Harga & Inventaris</h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Harga Jual (Rp) <span
                                        class="text-red-500">*</span></label>
                                <div class="relative">
                                    <span class="absolute left-4 top-3 text-gray-500 font-bold text-sm">Rp</span>
                                    <input type="number" name="price"
                                        value="{{ old('price', $product->price ?? '') }}"
                                        class="w-full pl-12 pr-4 py-3 border border-gray-200 rounded-xl text-sm font-bold text-gray-800 focus:outline-none focus:border-brand-red"
                                        placeholder="0">
                                    @error('price')
                                        <span class="text-xs text-red-500">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Status Stok</label>
                                <select name="is_available"
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-brand-red bg-white">
                                    <option value="1"
                                        {{ old('is_available', $product->is_available ?? 1) == 1 ? 'selected' : '' }}>
                                        Tersedia (Ready Stock)</option>
                                    <option value="0"
                                        {{ old('is_available', $product->is_available ?? 1) == 0 ? 'selected' : '' }}>
                                        Habis (Out of Stock)</option>
                                </select>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="space-y-6">

                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                        <h3 class="font-bold text-gray-800 mb-4">Foto Produk</h3>

                        @php
                            $hasImage = isset($product) && $product->image;
                            $imageUrl = $hasImage ? asset('storage/' . $product->image) : '#';
                        @endphp

                        <div
                            class="w-full aspect-square bg-gray-50 rounded-xl border-2 border-dashed border-gray-300 flex flex-col items-center justify-center overflow-hidden relative group mb-4">
                            <img id="img-preview" src="{{ $imageUrl }}"
                                class="{{ $hasImage ? '' : 'hidden' }} absolute inset-0 w-full h-full object-cover hidden">

                            <div id="upload-placeholder" class="text-center p-4 {{ $hasImage ? 'hidden' : '' }}">
                                <i class="fas fa-cloud-upload-alt text-3xl text-gray-300 mb-2"></i>
                                <p class="text-xs text-gray-400">Drag & drop atau klik untuk upload</p>
                            </div>

                            <input type="file" name="image" id="file-input"
                                class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" accept="image/*"
                                onchange="previewImage(event)">
                        </div>

                        <p class="text-xs text-gray-400 text-center">Format: JPG, PNG. Max: 2MB.</p>
                    </div>

                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                        <h3 class="font-bold text-gray-800 mb-4">Publikasi</h3>

                        <hr class="border-gray-100 my-4">

                        <button type="submit"
                            class="w-full py-3 bg-brand-red hover:bg-red-700 text-white rounded-xl font-bold shadow-lg shadow-red-200 transition-all flex items-center justify-center gap-2">
                            <i class="fas fa-save"></i> {{ isset($product) ? 'Simpan Perubahan' : 'Buat Menu Baru' }}
                        </button>
                        <a href="/admin/products"
                            class="block w-full text-center py-3 mt-3 text-gray-500 font-semibold hover:text-gray-800 text-sm">
                            Batal
                        </a>
                    </div>

                </div>
            </div>
        </form>
    </div>

    <script>
        function previewImage(event) {
            const input = event.target;
            const preview = document.getElementById('img-preview');
            const placeholder = document.getElementById('upload-placeholder');

            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                    placeholder.classList.add('hidden');
                }

                reader.readAsDataURL(input.files[0]);
            }
        }

        const nameInput = document.getElementById('nameInput');
        const slugInput = document.getElementById('slugInput');

        nameInput.addEventListener('input', function() {
            let theSlug = this.value.toLowerCase();

            theSlug = theSlug
                .replace(/[^a-z0-9 -]/g, '')
                .trim()
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-');

            slugInput.value = theSlug;
        });
    </script>
</x-app-layout>
