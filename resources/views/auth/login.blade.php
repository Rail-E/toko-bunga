<x-guest-layout>
    <div class="mb-5">
        <a href="{{ route('home') }}"
        class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-slate-500 hover:text-sky-600 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            <span>Kembali ke Beranda</span>
        </a>
    </div>
    
    <div class="mb-8">
        <div class="inline-block px-3 py-1 rounded-full bg-sky-100 text-sky-700 text-xs font-bold uppercase tracking-wider mb-2">
            Portal Pelanggan & Admin
        </div>
        <h2 class="text-3xl font-extrabold text-gray-800">Selamat Datang</h2>
        <p class="text-base text-gray-500 mt-1">Masuk ke akun Forget-Me-Not Anda.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-base font-semibold text-gray-700 mb-2">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                   placeholder="nama@email.com"
                   class="w-full rounded-xl border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 text-base py-3.5 px-4">
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-base font-semibold text-gray-700 mb-2">Password</label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                   placeholder="••••••••"
                   class="w-full rounded-xl border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 text-base py-3.5 px-4">
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between pt-1">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" name="remember"
                       class="w-4 h-4 rounded border-gray-300 text-sky-600 shadow-sm focus:ring-sky-500">
                <span class="ms-2 text-sm text-gray-600">Ingat saya</span>
            </label>
        </div>

        <!-- Tombol Login -->
        <div class="pt-2">
            <button type="submit"
                    class="w-full bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-600 hover:to-blue-700 text-white text-base font-bold py-3.5 px-5 rounded-xl shadow-md transition duration-150">
                Login
            </button>
        </div>

        <!-- Link ke Registrasi -->
        <div class="text-center pt-5 border-t border-gray-100">
            <p class="text-base text-gray-600">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-bold text-sky-600 hover:text-sky-700 underline">
                    Registrasi sekarang
                </a>
            </p>
        </div>
    </form>
</x-guest-layout>