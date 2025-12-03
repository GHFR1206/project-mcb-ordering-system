<x-guest-layout>
    <div class="p-2">

        <div class="text-center mb-8">
            <div class="flex justify-center mb-4">
                <div class="w-16 h-16 bg-red-50 rounded-full flex items-center justify-center animate-bounce-icon">
                    <i class="fas fa-hamburger text-3xl text-[#DA291C]"></i>
                </div>
            </div>

            <h1 class="text-3xl font-black text-[#DA291C] tracking-tight">
                McB<span
                    class="bg-[#FFC72C] text-[#DA291C] px-2 py-0.5 rounded-md transform -skew-x-12 inline-block ml-1">Admin</span>
            </h1>
            <p class="text-gray-400 text-sm mt-2">Masuk untuk mengelola restoran</p>
        </div>

        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="block text-xs font-bold text-gray-500 uppercase mb-2 ml-1">Email
                    Address</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <i class="fas fa-envelope text-gray-300"></i>
                    </div>
                    <input id="email"
                        class="block w-full pl-11 pr-4 py-3 rounded-xl border border-gray-200 focus:border-[#DA291C] focus:ring-[#DA291C] focus:ring-1 transition-all text-sm font-medium"
                        type="email" name="email" :value="old('email')" required autofocus autocomplete="username"
                        placeholder="nama@email.com" />
                </div>
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-500 text-xs font-bold" />
            </div>

            <div>
                <label for="password" class="block text-xs font-bold text-gray-500 uppercase mb-2 ml-1">Password</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <i class="fas fa-lock text-gray-300"></i>
                    </div>
                    <input id="password"
                        class="block w-full pl-11 pr-4 py-3 rounded-xl border border-gray-200 focus:border-[#DA291C] focus:ring-[#DA291C] focus:ring-1 transition-all text-sm font-medium"
                        type="password" name="password" required autocomplete="current-password"
                        placeholder="••••••••" />
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-500 text-xs font-bold" />
            </div>

            <div class="flex items-center justify-between mt-4">
                <label for="remember_me" class="inline-flex items-center cursor-pointer group">
                    <input id="remember_me" type="checkbox"
                        class="rounded border-gray-300 text-[#DA291C] shadow-sm focus:ring-[#DA291C] cursor-pointer"
                        name="remember">
                    <span class="ms-2 text-sm text-gray-500 group-hover:text-gray-700 transition">Ingat saya</span>
                </label>

                @if (Route::has('password.request'))
                    <a class="text-sm text-[#DA291C] font-bold hover:underline hover:text-red-700 transition"
                        href="{{ route('password.request') }}">
                        Lupa password?
                    </a>
                @endif
            </div>

            <button
                class="w-full py-3.5 bg-[#DA291C] text-white rounded-xl font-bold text-lg shadow-lg shadow-red-200 hover:bg-[#b52217] hover:scale-[1.02] transition-all duration-200 flex items-center justify-center gap-2">
                <span>Masuk Dashboard</span>
                <i class="fas fa-arrow-right text-sm"></i>
            </button>
        </form>

        <div class="mt-8 text-center">
            <p class="text-xs text-gray-400">© {{ date('Y') }} McAdmin System</p>
        </div>
    </div>

    <style>
        @keyframes bounceIcon {

            0%,
            100% {
                transform: translateY(-5%);
            }

            50% {
                transform: translateY(5%);
            }
        }

        .animate-bounce-icon {
            animation: bounceIcon 2s infinite ease-in-out;
        }
    </style>
</x-guest-layout>
