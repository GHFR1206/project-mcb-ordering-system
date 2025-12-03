<x-app-layout>
    <div class="max-w-4xl mx-auto pb-20 px-4">

        <div class="flex items-center gap-4 mb-8 mt-4">
            <a href="{{ route('category.index') }}"
                class="w-10 h-10 flex items-center justify-center rounded-xl bg-white border border-gray-200 text-gray-500 hover:text-brand-red hover:border-brand-red transition-all shadow-sm">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="text-2xl font-black text-gray-800">
                    {{ isset($category) ? 'Edit Kategori' : 'Tambah Kategori Baru' }}
                </h1>
                <p class="text-sm text-gray-500">
                    {{ isset($category) ? 'Perbarui detail kategori menu.' : 'Buat kategori baru untuk menu restoran.' }}
                </p>
            </div>
        </div>

        <form action="{{ isset($category) ? route('category.update', $category->id) : route('category.store') }}"
            method="POST" enctype="multipart/form-data">

            @csrf
            @if (isset($category))
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                <div class="md:col-span-1">
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 sticky top-4">
                        <label class="block text-sm font-bold text-gray-700 mb-4">Ikon / Gambar Kategori</label>

                        <div
                            class="w-full aspect-square bg-gray-50 rounded-xl border-2 border-dashed border-gray-300 flex flex-col items-center justify-center overflow-hidden relative group hover:border-brand-red transition-colors cursor-pointer">

                            @php
                                $hasImage = isset($category) && $category->image;
                                $imageUrl = $hasImage ? asset('storage/' . $category->image) : '#';
                            @endphp

                            <img id="img-preview" src="{{ $imageUrl }}"
                                class="{{ $hasImage ? '' : 'hidden' }} absolute inset-0 w-full h-full object-cover z-10">

                            <div id="upload-placeholder" class="text-center p-4 {{ $hasImage ? 'hidden' : '' }}">
                                <i class="fas fa-cloud-upload-alt text-3xl text-gray-300 mb-2"></i>
                                <p class="text-xs text-gray-400 font-medium">Klik untuk upload</p>
                            </div>

                            <input type="file" name="image" id="file-input"
                                class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-20" accept="image/*"
                                onchange="previewImage(event)">
                        </div>
                        <p class="text-[10px] text-gray-400 mt-2 text-center">Format: JPG, PNG. Max: 2MB.</p>
                        @error('image')
                            <p class="text-xs text-red-500 mt-1 text-center">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="md:col-span-2 space-y-6">

                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                        <h3 class="font-bold text-gray-800 mb-6 border-b border-gray-100 pb-2">Informasi Umum</h3>

                        <div class="space-y-5">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Nama Kategori <span
                                        class="text-red-500">*</span></label>
                                <input type="text" name="name" id="nameInput"
                                    value="{{ old('name', $category->name ?? '') }}"
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-brand-red focus:ring-1 focus:ring-brand-red transition-all"
                                    placeholder="Contoh: Burger & Wraps">
                                @error('name')
                                    <span class="text-xs text-red-500">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Slug URL</label>
                                <div class="flex items-center">

                                    <input type="text" name="slug" id="slugInput"
                                        value="{{ old('slug', $category->slug ?? '') }}"
                                        class="w-full px-4 py-3 border border-gray-200 rounded-r-xl text-sm bg-gray-50 text-gray-500 focus:outline-none focus:border-brand-red"
                                        readonly>
                                </div>
                                @error('slug')
                                    <span class="text-xs text-red-500">{{ $message }}</span>
                                @enderror
                            </div>

                            <div
                                class="flex items-center justify-between p-4 border border-gray-100 rounded-xl bg-gray-50/50">
                                <div>
                                    <span class="block text-sm font-bold text-gray-700">Status Aktif</span>
                                    <span class="text-xs text-gray-500">Jika mati, kategori tidak akan muncul di menu
                                        pelanggan.</span>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="hidden" name="is_active" value="0">
                                    <input type="checkbox" name="is_active" value="1" class="sr-only peer"
                                        {{ old('is_active', $category->is_active ?? true) ? 'checked' : '' }}>

                                    <div
                                        class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-500">
                                    </div>
                                </label>
                            </div>

                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <a href="{{ route('category.index') }}"
                            class="flex-1 py-3 border border-gray-200 rounded-xl text-sm font-bold text-gray-600 text-center hover:bg-gray-50">
                            Batal
                        </a>
                        <button type="submit"
                            class="flex-1 py-3 bg-brand-red hover:bg-red-700 text-white rounded-xl font-bold shadow-lg shadow-red-200 transition-all">
                            {{ isset($category) ? 'Simpan Perubahan' : 'Buat Kategori' }}
                        </button>
                    </div>

                </div>
            </div>
        </form>
    </div>

    <script>
        // 1. Image Preview Logic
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

        // 2. Auto Slug Logic
        const nameInput = document.getElementById('nameInput');
        const slugInput = document.getElementById('slugInput');

        if (nameInput && slugInput) {
            nameInput.addEventListener('input', function() {
                let theSlug = this.value.toLowerCase();
                theSlug = theSlug
                    .replace(/[^a-z0-9 -]/g, '') // Hapus karakter aneh
                    .trim()
                    .replace(/\s+/g, '-') // Spasi jadi dash
                    .replace(/-+/g, '-'); // Dash ganda jadi satu
                slugInput.value = theSlug;
            });
        }
    </script>
</x-app-layout>
