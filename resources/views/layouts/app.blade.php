<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            @if(session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi Kesalahan!',
                    text: "{{ session('error') }}",
                    confirmButtonColor: '#0284c7',
                });
            @endif

            @if($errors->any())
                Swal.fire({
                    icon: 'warning',
                    title: 'Periksa Kembali Input Anda',
                    html: `{!! implode('<br>', $errors->all()) !!}`,
                    confirmButtonColor: '#0284c7',
                });
            @endif

            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: "{{ session('success') }}",
                    confirmButtonColor: '#0284c7',
                });
            @endif
        </script>
        <!-- TEMA GLOBAL & ANIMASI HALUS SWEETALERT2 (FORGET-ME-NOT) -->
    <style>
        /* Latar belakang overlay dengan efek kaca buram (glassmorphism) */
        .swal2-container.swal2-backdrop-show {
            background: rgba(15, 23, 42, 0.55) !important;
            backdrop-filter: blur(5px);
            -webkit-backdrop-filter: blur(5px);
            transition: background 0.25s ease;
        }

        /* Kartu utama popup */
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
            letter-spacing: -0.01em;
        }

        .fmn-swal-html {
            color: #475569 !important;
            font-size: 0.9rem !important;
            line-height: 1.55 !important;
        }

        /* Tombol Utama (Gradasi Biru Langit Forget-Me-Not) */
        .fmn-swal-confirm {
            background: linear-gradient(to right, #0ea5e9, #2563eb) !important;
            color: #ffffff !important;
            font-weight: 700 !important;
            font-size: 0.875rem !important;
            padding: 0.65rem 1.5rem !important;
            border-radius: 0.85rem !important;
            box-shadow: 0 6px 15px -3px rgba(14, 165, 233, 0.4) !important;
            border: none !important;
            transition: transform 0.15s ease, box-shadow 0.15s ease, filter 0.15s ease !important;
        }
        .fmn-swal-confirm:hover {
            filter: brightness(1.06);
            transform: translateY(-1px);
            box-shadow: 0 10px 20px -4px rgba(14, 165, 233, 0.5) !important;
        }

        /* Tombol Hapus / Bahaya (Jika confirmButtonColor merah #ef4444) */
        .fmn-swal-danger {
            background: linear-gradient(to right, #ef4444, #dc2626) !important;
            color: #ffffff !important;
            font-weight: 700 !important;
            font-size: 0.875rem !important;
            padding: 0.65rem 1.5rem !important;
            border-radius: 0.85rem !important;
            box-shadow: 0 6px 15px -3px rgba(239, 68, 68, 0.35) !important;
            border: none !important;
            transition: transform 0.15s ease, filter 0.15s ease !important;
        }
        .fmn-swal-danger:hover {
            filter: brightness(1.06);
            transform: translateY(-1px);
        }

        /* Tombol Batal */
        .fmn-swal-cancel {
            background-color: #f1f5f9 !important;
            color: #475569 !important;
            font-weight: 700 !important;
            font-size: 0.875rem !important;
            padding: 0.65rem 1.35rem !important;
            border-radius: 0.85rem !important;
            border: 1px solid #e2e8f0 !important;
            transition: background-color 0.15s ease !important;
        }
        .fmn-swal-cancel:hover {
            background-color: #e2e8f0 !important;
        }

        /* Penyesuaian warna ikon dengan palet Forget-Me-Not */
        .swal2-icon.swal2-info {
            border-color: #38bdf8 !important;
            color: #0284c7 !important;
        }
        .swal2-icon.swal2-warning {
            border-color: #facc15 !important;
            color: #eab308 !important;
        }
        .swal2-icon.swal2-success {
            border-color: #10b981 !important;
            color: #10b981 !important;
        }
        .swal2-icon.swal2-success [class^='swal2-success-line'] {
            background-color: #10b981 !important;
        }
        .swal2-icon.swal2-success .swal2-success-ring {
            border-color: rgba(16, 185, 129, 0.25) !important;
        }
        .swal2-timer-progress-bar {
            background: linear-gradient(to right, #38bdf8, #2563eb) !important;
        }

        /* Animasi Masuk & Keluar Halus (Spring Pop) */
        @keyframes fmnSwalIn {
            0% {
                opacity: 0;
                transform: translateY(14px) scale(0.94);
            }
            70% {
                opacity: 1;
                transform: translateY(-2px) scale(1.01);
            }
            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        @keyframes fmnSwalOut {
            0% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
            100% {
                opacity: 0;
                transform: translateY(10px) scale(0.95);
            }
        }
        .fmn-swal-show {
            animation: fmnSwalIn 0.28s cubic-bezier(0.22, 1, 0.36, 1) forwards !important;
        }
        .fmn-swal-hide {
            animation: fmnSwalOut 0.18s ease-in forwards !important;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof Swal === 'undefined') return;

            // Terapkan tema Forget-Me-Not secara otomatis ke semua pemanggilan Swal.fire()
            const originalFire = Swal.fire.bind(Swal);
            Swal.fire = function (...args) {
                let opts = typeof args[0] === 'object' && args[0] !== null
                    ? { ...args[0] }
                    : { title: args[0], text: args[1], icon: args[2] };

                const isDanger = opts.confirmButtonColor && opts.confirmButtonColor.toLowerCase().includes('ef4444');

                opts.customClass = {
                    popup: 'fmn-swal-popup',
                    title: 'fmn-swal-title',
                    htmlContainer: 'fmn-swal-html',
                    confirmButton: isDanger ? 'fmn-swal-danger' : 'fmn-swal-confirm',
                    cancelButton: 'fmn-swal-cancel',
                    ...(opts.customClass || {})
                };

                opts.showClass = opts.showClass || { popup: 'fmn-swal-show' };
                opts.hideClass = opts.hideClass || { popup: 'fmn-swal-hide' };
                opts.buttonsStyling = false;

                return originalFire(opts);
            };

            // Notifikasi Otomatis dari Session Laravel
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: @json(session('success')),
                    timer: 2600,
                    timerProgressBar: true,
                    showConfirmButton: false
                });
            @endif

            @if(session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi Kesalahan',
                    text: @json(session('error')),
                    confirmButtonText: 'Mengerti'
                });
            @endif

            @if($errors->any())
                Swal.fire({
                    icon: 'warning',
                    title: 'Periksa Kembali Input Anda',
                    text: @json($errors->first()),
                    confirmButtonText: 'Perbaiki'
                });
            @endif
        });
    </script>
    </body>
</html>
   
