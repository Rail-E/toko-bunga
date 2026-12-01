<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Forget-Me-Not — Masuk & Daftar</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col md:flex-row bg-white">
            
            <!-- BAGIAN KIRI: Gradasi Biru Muda + Bunga Forget-Me-Not + Nama Brand -->
            <div class="w-full md:w-5/12 bg-gradient-to-br from-sky-400 via-sky-500 to-blue-600 text-white flex flex-col justify-center items-center p-10 text-center relative overflow-hidden">
                <!-- Dekorasi Cahaya Biru Lembut -->
                <div class="absolute -top-16 -left-16 w-64 h-64 bg-white/15 rounded-full blur-2xl"></div>
                <div class="absolute -bottom-20 -right-20 w-72 h-72 bg-sky-300/20 rounded-full blur-2xl"></div>

                <div class="relative z-10 flex flex-col items-center">
                    <!-- Ikon Bunga Forget-Me-Not (Kelopak Biru Muda & Pusat Kuning) -->
                    <div class="w-28 h-28 bg-white/20 backdrop-blur-sm rounded-3xl flex items-center justify-center shadow-lg mb-6 border border-white/40">
                        <svg class="w-16 h-16 drop-shadow" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="50" cy="24" r="18" fill="#BAE6FD"/>
                            <circle cx="75" cy="42" r="18" fill="#BAE6FD"/>
                            <circle cx="65" cy="71" r="18" fill="#BAE6FD"/>
                            <circle cx="35" cy="71" r="18" fill="#BAE6FD"/>
                            <circle cx="25" cy="42" r="18" fill="#BAE6FD"/>
                            <circle cx="50" cy="50" r="12" fill="#FACC15" stroke="#FEF08A" stroke-width="3"/>
                        </svg>
                    </div>
                    <h1 class="text-4xl lg:text-5xl font-extrabold tracking-tight drop-shadow-sm">
                        Forget-Me-Not
                    </h1>
                </div>
            </div>

            <!-- BAGIAN KANAN: Kotak Form Lebih Besar -->
            <div class="w-full md:w-7/12 flex flex-col justify-center items-center p-6 sm:p-12 bg-sky-50/60">
                <div class="w-full max-w-lg bg-white p-10 sm:p-12 rounded-3xl shadow-xl border border-sky-100">
                    {{ $slot }}
                </div>
            </div>

        </div>

        <!-- SweetAlert2 untuk Validasi Error -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            @if($errors->any())
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal Memproses!',
                    html: `{!! implode('<br>', $errors->all()) !!}`,
                    confirmButtonColor: '#0284c7',
                });
            @endif
        </script>
    </body>
</html>