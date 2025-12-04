<x-guest-layout>
    <div class="p-2">

        <div class="text-center mb-8">
            <div class="flex justify-center mb-4">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center animate-bounce-icon">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 640 640"><!--!Font Awesome Free v7.1.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.-->
                        <path
                            d="M96 128C96 110.3 110.3 96 128 96L480 96C550.7 96 608 153.3 608 224C608 294.7 550.7 352 480 352C480 405 437 448 384 448L192 448C139 448 96 405 96 352L96 128zM544 224C544 188.7 515.3 160 480 160L480 288C515.3 288 544 259.3 544 224zM96 512L480 512C497.7 512 512 526.3 512 544C512 561.7 497.7 576 480 576L96 576C78.3 576 64 561.7 64 544C64 526.3 78.3 512 96 512z" />
                    </svg>

                </div>
            </div>

            <h1 class="text-3xl font-black text-brand-red tracking-tight">
                McB<span
                    class="bg-brand-yellow text-brand-red px-2 py-0.5 rounded-md transform -skew-x-12 inline-block ml-1">Admin</span>
            </h1>
            <p class="text-gray-500 text-sm mt-2 font-medium">Masuk untuk mengelola restoran</p>
        </div>

        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="block text-xs font-bold text-gray-700 uppercase mb-2 ml-1">Email
                    Address</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <i class="fas fa-envelope text-gray-400"></i>
                    </div>
                    <input id="email"
                        class="block w-full pl-11 pr-4 py-3 rounded-xl border border-gray-200 bg-white text-gray-900 placeholder-gray-400 focus:border-brand-red focus:ring-brand-red focus:ring-1 transition-all text-sm font-medium"
                        type="email" name="email" :value="old('email')" required autofocus autocomplete="username"
                        placeholder="nama@email.com" />
                </div>
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-brand-red text-xs font-bold" />
            </div>

            <div>
                <label for="password" class="block text-xs font-bold text-gray-700 uppercase mb-2 ml-1">Password</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <i class="fas fa-lock text-gray-400"></i>
                    </div>
                    <input id="password"
                        class="block w-full pl-11 pr-4 py-3 rounded-xl border border-gray-200 bg-white text-gray-900 placeholder-gray-400 focus:border-brand-red focus:ring-brand-red focus:ring-1 transition-all text-sm font-medium"
                        type="password" name="password" required autocomplete="current-password"
                        placeholder="••••••••" />
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-brand-red text-xs font-bold" />
            </div>

            <div class="flex items-center justify-between mt-4">
                <label for="remember_me" class="inline-flex items-center cursor-pointer group">
                    <input id="remember_me" type="checkbox"
                        class="rounded border-gray-300 text-brand-red shadow-sm focus:ring-brand-red bg-white cursor-pointer"
                        name="remember">
                    <span class="ms-2 text-sm text-gray-600 group-hover:text-gray-900 transition font-medium">Ingat
                        saya</span>
                </label>
            </div>

            <button
                class="w-full py-3.5 bg-brand-red text-white rounded-xl font-bold text-lg shadow-lg hover:brightness-110 hover:scale-[1.02] transition-all duration-200 flex items-center justify-center gap-2">
                <span>Masuk Dashboard</span>
                <i class="fas fa-arrow-right text-sm"></i>
            </button>
        </form>

        <div class="mt-8 text-center">
            <p class="text-xs text-gray-400">© {{ date('Y') }} McBAdmin System</p>
        </div>
    </div>
</x-guest-layout>
