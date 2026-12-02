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

        <style>
        .swal2-container.swal2-backdrop-show {
            background: rgba(15, 23, 42, 0.55) !important;
            backdrop-filter: blur(5px);
            -webkit-backdrop-filter: blur(5px);
        }
        .fmn-swal-popup {
            border-radius: 1.75rem !important;
            border: 1px solid #e0f2fe !important;
            box-shadow: 0 25px 50px -12px rgba(2, 132, 199, 0.22) !important;
            padding: 1.75rem 1.5rem !important;
            font-family: inherit !important;
        }
        .fmn-swal-title {
            color: #0f172a !important;
            font-weight: 800 !important;
            font-size: 1.35rem !important;
        }
        .fmn-swal-html {
            color: #475569 !important;
            font-size: 0.9rem !important;
            line-height: 1.55 !important;
        }
        .fmn-swal-confirm {
            background: linear-gradient(to right, #0ea5e9, #2563eb) !important;
            color: #ffffff !important;
            font-weight: 700 !important;
            font-size: 0.875rem !important;
            padding: 0.65rem 1.5rem !important;
            border-radius: 0.85rem !important;
            box-shadow: 0 6px 15px -3px rgba(14, 165, 233, 0.4) !important;
            border: none !important;
            transition: transform 0.15s ease, filter 0.15s ease !important;
        }
        .fmn-swal-confirm:hover {
            filter: brightness(1.06);
            transform: translateY(-1px);
        }
        .swal2-timer-progress-bar {
            background: linear-gradient(to right, #38bdf8, #2563eb) !important;
        }
        @keyframes fmnSwalIn {
            0% { opacity: 0; transform: translateY(14px) scale(0.94); }
            70% { opacity: 1; transform: translateY(-2px) scale(1.01); }
            100% { opacity: 1; transform: translateY(0) scale(1); }
        }
        @keyframes fmnSwalOut {
            0% { opacity: 1; transform: translateY(0) scale(1); }
            100% { opacity: 0; transform: translateY(10px) scale(0.95); }
        }
        .fmn-swal-show { animation: fmnSwalIn 0.28s cubic-bezier(0.22, 1, 0.36, 1) forwards !important; }
        .fmn-swal-hide { animation: fmnSwalOut 0.18s ease-in forwards !important; }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof Swal === 'undefined') return;

            const originalFire = Swal.fire.bind(Swal);
            Swal.fire = function (...args) {
                let opts = typeof args[0] === 'object' && args[0] !== null
                    ? { ...args[0] }
                    : { title: args[0], text: args[1], icon: args[2] };

                opts.customClass = {
                    popup: 'fmn-swal-popup',
                    title: 'fmn-swal-title',
                    htmlContainer: 'fmn-swal-html',
                    confirmButton: 'fmn-swal-confirm',
                    ...(opts.customClass || {})
                };
                opts.showClass = opts.showClass || { popup: 'fmn-swal-show' };
                opts.hideClass = opts.hideClass || { popup: 'fmn-swal-hide' };
                opts.buttonsStyling = false;

                return originalFire(opts);
            };

            @if(session('status'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: @json(session('status')),
                    timer: 2600,
                    timerProgressBar: true,
                    showConfirmButton: false
                });
            @endif

            @if($errors->any())
                Swal.fire({
                    icon: 'error',
                    title: 'Login Gagal',
                    text: @json($errors->first()),
                    confirmButtonText: 'Coba Lagi'
                });
            @endif
        });
    </script>
    </body>
</html>