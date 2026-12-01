<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div class="flex items-center gap-3">
                <span class="px-3 py-1 rounded-full bg-gray-100 text-gray-700 text-xs font-extrabold uppercase tracking-wider">
                    Pengaturan Akun
                </span>
                <h2 class="font-extrabold text-2xl text-gray-800 leading-tight">
                    Profil Akun — Forget-Me-Not
                </h2>
            </div>
            <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 text-sm font-bold text-sky-600 hover:text-sky-700">
                <span>← Kembali ke Dashboard</span>
            </a>
        </div>
    </x-slot>

    <div class="py-10 bg-sky-50/60 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Kartu Ringkasan Identitas Pengguna -->
            <div class="bg-white p-6 sm:p-8 rounded-3xl shadow-sm border border-sky-100 flex flex-col sm:flex-row items-center gap-5">
                <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-sky-500 to-blue-600 text-white flex items-center justify-center text-3xl font-extrabold shadow-md shrink-0">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div class="text-center sm:text-left flex-1">
                    <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2">
                        <h3 class="text-xl font-extrabold text-gray-900">{{ Auth::user()->name }}</h3>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold uppercase bg-sky-100 text-sky-700">
                            {{ Auth::user()->role }}
                        </span>
                        @if(Auth::user()->role === 'pembeli')
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold
                                {{ Auth::user()->status_akun === 'diterima' ? 'bg-emerald-100 text-emerald-700' : (Auth::user()->status_akun === 'ditolak' ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-700') }}">
                                {{ ucfirst(Auth::user()->status_akun) }}
                            </span>
                        @endif
                    </div>
                    <p class="text-sm text-gray-500 mt-1">{{ Auth::user()->email }}</p>
                    <p class="text-xs text-gray-400 mt-1">Bergabung sejak {{ Auth::user()->created_at->timezone('Asia/Jakarta')->format('d M Y') }}</p>
                </div>
            </div>

            <!-- 1. Form Update Informasi Profil (Nama & Email) -->
            <div class="p-6 sm:p-8 bg-white shadow-sm rounded-3xl border border-sky-100">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <!-- 2. Form Ganti Password -->
            <div class="p-6 sm:p-8 bg-white shadow-sm rounded-3xl border border-sky-100">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <!-- 3. Form Hapus Akun -->
            <div class="p-6 sm:p-8 bg-white shadow-sm rounded-3xl border border-red-100">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>

        </div>
    </div>
</x-app-layout>