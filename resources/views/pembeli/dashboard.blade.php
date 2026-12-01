<x-app-layout>
    <style>
        html {
            scroll-behavior: smooth;
        }
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>

    <div class="bg-sky-50/60 min-h-screen">

        <!-- ========================================================= -->
        <!-- SECTION 1: BERANDA FULL-SCREEN (SLIDING CAROUSEL)         -->
        <!-- ========================================================= -->
        <section id="beranda"
                 x-data="{
                    activeSlide: 0,
                    totalSlides: {{ $announcements->count() + 1 }},
                    timer: null,
                    init() {
                        this.startTimer();
                    },
                    startTimer() {
                        if (this.totalSlides > 1) {
                            this.timer = setInterval(() => {
                                this.activeSlide = (this.activeSlide + 1) % this.totalSlides;
                            }, 5000);
                        }
                    },
                    resetTimer() {
                        clearInterval(this.timer);
                        this.startTimer();
                    },
                    goTo(index) {
                        this.activeSlide = index;
                        this.resetTimer();
                    },
                    prev() {
                        this.activeSlide = (this.activeSlide - 1 + this.totalSlides) % this.totalSlides;
                        this.resetTimer();
                    },
                    next() {
                        this.activeSlide = (this.activeSlide + 1) % this.totalSlides;
                        this.resetTimer();
                    }
                 }"
                 class="relative w-full min-h-[calc(100vh-5rem)] flex flex-col justify-between overflow-hidden bg-gradient-to-br from-sky-500 via-sky-600 to-blue-700 text-white scroll-mt-20">

            <!-- TRACK SLIDER HORIZONTAL (BERGESER KE SAMPING) -->
            <div class="absolute inset-0 z-0 flex transition-transform duration-700 ease-in-out"
                 :style="`transform: translateX(-${activeSlide * 100}%)`">

                <!-- SLIDE 0: WELCOME TO FORGET-ME-NOT -->
                <div class="relative w-full h-full shrink-0 flex items-center bg-gradient-to-br from-sky-500 via-sky-600 to-blue-700 overflow-hidden">
                    <!-- Cahaya Dekoratif Lembut -->
                    <div class="absolute -top-24 -left-24 w-96 h-96 bg-white/10 rounded-full blur-3xl pointer-events-none"></div>
                    <div class="absolute bottom-0 right-10 w-[30rem] h-[30rem] bg-sky-300/15 rounded-full blur-3xl pointer-events-none"></div>

                    <div class="relative z-10 w-full px-6 sm:px-12 lg:px-16 py-16 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                        <!-- Kiri: Teks Sambutan -->
                        <div class="lg:col-span-7 space-y-5">
                            <span class="inline-block px-3.5 py-1 rounded-full bg-white/20 backdrop-blur-sm text-xs font-extrabold uppercase tracking-wider">
                                Florist
                            </span>
                            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-tight drop-shadow-md">
                                Welcome to <br class="hidden sm:inline"> Forget-Me-Not
                            </h1>
                            <p class="text-sky-100 text-base sm:text-lg leading-relaxed max-w-xl">
                                Hadirkan kehangatan dan ketulusan di setiap momen istimewa dengan rangkaian bunga segar pilihan terbaik kami.
                            </p>
                            <div class="pt-2 flex flex-wrap items-center gap-3">
                                <a href="#katalog"
                                   class="inline-flex items-center gap-2 bg-white text-sky-700 hover:bg-sky-50 font-extrabold text-sm sm:text-base px-7 py-3.5 rounded-full shadow-lg transition">
                                    <span>Lihat Katalog</span>
                                </a>
                                @if($announcements->count() > 0)
                                    <button type="button" @click="next()"
                                            class="inline-flex items-center gap-2 bg-white/15 hover:bg-white/25 border border-white/30 text-white font-bold text-sm sm:text-base px-6 py-3.5 rounded-full backdrop-blur-sm transition">
                                        <span>Info & Promo ({{ $announcements->count() }}) →</span>
                                    </button>
                                @endif
                            </div>
                        </div>

                        <!-- Kanan: Ilustrasi Rangkaian Bunga Forget-Me-Not -->
                        <div class="lg:col-span-5 flex justify-center lg:justify-end">
                            <div class="relative w-64 h-64 sm:w-80 sm:h-80 lg:w-96 lg:h-96 flex items-center justify-center">
                                <div class="absolute inset-4 rounded-full bg-white/15 backdrop-blur-md border border-white/30 shadow-2xl"></div>

                                <svg class="relative z-10 w-56 h-56 sm:w-72 sm:h-72 lg:w-80 lg:h-80 drop-shadow-xl" viewBox="0 0 240 240" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <!-- Tangkai & Daun -->
                                    <path d="M120 125 C118 165, 112 195, 105 225" stroke="#86EFAC" stroke-width="6" stroke-linecap="round"/>
                                    <path d="M116 168 C90 155, 68 165, 62 185 C82 190, 102 182, 116 168 Z" fill="#4ADE80"/>
                                    <path d="M114 185 C140 172, 165 180, 172 200 C150 205, 130 198, 114 185 Z" fill="#86EFAC"/>

                                    <!-- Kuntum Bunga Kiri Atas -->
                                    <g transform="translate(58, 72) scale(0.55)">
                                        <circle cx="50" cy="22" r="20" fill="#BAE6FD"/>
                                        <circle cx="77" cy="42" r="20" fill="#BAE6FD"/>
                                        <circle cx="67" cy="73" r="20" fill="#BAE6FD"/>
                                        <circle cx="33" cy="73" r="20" fill="#BAE6FD"/>
                                        <circle cx="23" cy="42" r="20" fill="#BAE6FD"/>
                                        <circle cx="50" cy="50" r="13" fill="#FACC15" stroke="#FEF08A" stroke-width="3"/>
                                    </g>

                                    <!-- Kuntum Bunga Kanan Atas -->
                                    <g transform="translate(135, 62) scale(0.5)">
                                        <circle cx="50" cy="22" r="20" fill="#E0F2FE"/>
                                        <circle cx="77" cy="42" r="20" fill="#E0F2FE"/>
                                        <circle cx="67" cy="73" r="20" fill="#E0F2FE"/>
                                        <circle cx="33" cy="73" r="20" fill="#E0F2FE"/>
                                        <circle cx="23" cy="42" r="20" fill="#E0F2FE"/>
                                        <circle cx="50" cy="50" r="13" fill="#FACC15" stroke="#FEF08A" stroke-width="3"/>
                                    </g>

                                    <!-- Bunga Utama Forget-Me-Not di Tengah -->
                                    <g transform="translate(65, 65) scale(1.1)">
                                        <circle cx="50" cy="20" r="22" fill="#E0F2FE"/>
                                        <circle cx="79" cy="41" r="22" fill="#BAE6FD"/>
                                        <circle cx="68" cy="75" r="22" fill="#E0F2FE"/>
                                        <circle cx="32" cy="75" r="22" fill="#BAE6FD"/>
                                        <circle cx="21" cy="41" r="22" fill="#E0F2FE"/>
                                        <circle cx="50" cy="50" r="14" fill="#FACC15" stroke="#FEF08A" stroke-width="4"/>
                                    </g>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SLIDE 1..N: PENGUMUMAN DARI ADMIN -->
                @foreach($announcements as $index => $item)
                    @php
                        $slideIdx = $index + 1;
                        $hasValidVideo = $item->video_url && (str_starts_with($item->video_url, 'storage/') || str_starts_with($item->video_url, 'http'));
                    @endphp
                    <div class="relative w-full h-full shrink-0 flex items-center overflow-hidden">
                        <!-- Background Gambar / Gradasi -->
                        @if($item->gambar)
                            <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->judul }}" class="absolute inset-0 w-full h-full object-cover object-center">
                            <div class="absolute inset-0 bg-gradient-to-r from-slate-950/85 via-sky-950/55 to-transparent"></div>
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-slate-950/20"></div>
                        @else
                            <div class="absolute inset-0 bg-gradient-to-br from-sky-600 via-blue-700 to-slate-900"></div>
                        @endif

                        <!-- Konten Teks & Video Pengumuman -->
                        <div class="relative z-10 w-full px-6 sm:px-12 lg:px-16 py-16 grid grid-cols-1 {{ $hasValidVideo ? 'lg:grid-cols-12' : '' }} gap-8 items-center">
                            <div class="{{ $hasValidVideo ? 'lg:col-span-7' : 'max-w-2xl' }} space-y-4">
                                <div class="flex items-center gap-2.5">
                                    <span class="px-3 py-1 rounded-full bg-sky-500/80 backdrop-blur-sm text-xs font-extrabold uppercase tracking-wider">
                                        Pengumuman {{ $slideIdx }}
                                    </span>
                                    <span class="text-xs text-sky-200 font-medium">{{ $item->created_at->format('d M Y') }}</span>
                                </div>

                                <h2 class="text-3xl sm:text-5xl font-extrabold leading-tight drop-shadow-md">
                                    {{ $item->judul }}
                                </h2>

                                <p class="text-sky-100 text-sm sm:text-lg leading-relaxed whitespace-pre-line max-w-xl">
                                    {{ $item->isi }}
                                </p>

                                <div class="pt-3">
                                    <a href="#katalog"
                                       class="inline-flex items-center gap-2 bg-white text-slate-900 hover:bg-sky-50 font-extrabold text-sm sm:text-base px-7 py-3 rounded-full shadow-lg transition">
                                        <span>Lihat Katalog</span>
                                    </a>
                                </div>
                            </div>

                            @if($hasValidVideo)
                                <div class="lg:col-span-5 rounded-2xl overflow-hidden shadow-2xl border-2 border-white/30 bg-black/50 backdrop-blur-sm">
                                    @if(str_starts_with($item->video_url, 'storage/'))
                                        <video controls class="w-full h-56 sm:h-64 object-cover">
                                            <source src="{{ asset($item->video_url) }}" type="video/mp4">
                                        </video>
                                    @else
                                        <iframe class="w-full h-56 sm:h-64" src="{{ $item->video_url }}" frameborder="0" allowfullscreen></iframe>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

           <!-- BAR STATUS AKUN MELAYANG DI ATAS -->
            <div class="relative z-20 w-full px-4 sm:px-8 lg:px-10 pt-6 pointer-events-none">
                <div class="pointer-events-auto inline-flex flex-wrap items-center gap-3 bg-slate-900/25 backdrop-blur-md border border-white/30 px-4 py-2 rounded-full text-xs sm:text-sm shadow-sm text-white">
                    <span>Halo, <strong>{{ $user->name }}</strong></span>
                    <span class="opacity-50">|</span>
                    @if($user->status_akun === 'diterima')
                        <span class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full bg-white text-sky-700 font-extrabold shadow-sm">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            Akun Terverifikasi
                        </span>
                    @elseif($user->status_akun === 'pending')
                        <span class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full bg-white/90 text-gray-700 font-extrabold shadow-sm">
                            <span class="w-2 h-2 rounded-full bg-gray-400"></span>
                            Menunggu Verifikasi Admin
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full bg-red-600 text-white font-extrabold shadow-sm">
                            <span class="w-2 h-2 rounded-full bg-white"></span>
                            Pendaftaran Ditolak
                        </span>
                    @endif
                </div>
            </div>

            <!-- TOMBOL PANAH KIRI & KANAN -->
            @if($announcements->count() > 0)
                <button type="button" @click="prev()" aria-label="Slide Sebelumnya"
                        class="hidden sm:flex absolute left-4 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-black/25 hover:bg-white text-white hover:text-sky-700 border border-white/25 backdrop-blur-sm items-center justify-center transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                    </svg>
                </button>

                <button type="button" @click="next()" aria-label="Slide Berikutnya"
                        class="hidden sm:flex absolute right-4 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-black/25 hover:bg-white text-white hover:text-sky-700 border border-white/25 backdrop-blur-sm items-center justify-center transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>
            @endif

            <!-- DERETAN THUMBNAIL PREVIEW DI BAGIAN BAWAH (TANPA SCROLLBAR) -->
            <div class="relative z-20 w-full px-6 sm:px-10 lg:px-14 pb-7 mt-auto flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <a href="#katalog" class="hidden md:inline-flex items-center gap-2 text-xs font-bold uppercase tracking-widest text-sky-200 hover:text-white transition">
                    <span>Scroll ke Katalog</span>
                    <span class="animate-bounce">↓</span>
                </a>

                <div class="flex items-center gap-3 no-scrollbar overflow-x-auto py-1 px-1">
                    <!-- Thumbnail 0: Welcome Card -->
                    <button type="button"
                            @click="goTo(0)"
                            :class="activeSlide === 0 ? 'ring-2 ring-white scale-105 opacity-100' : 'opacity-65 hover:opacity-95'"
                            class="relative w-24 h-14 sm:w-28 sm:h-16 rounded-xl overflow-hidden bg-gradient-to-br from-sky-400 to-blue-600 border border-white/40 shadow-lg shrink-0 transition-all duration-200 p-2 flex items-end text-left">
                        <span class="text-[10px] font-extrabold text-white leading-tight">Welcome</span>
                        <div x-show="activeSlide === 0" class="absolute bottom-0 inset-x-0 h-1 bg-white"></div>
                    </button>

                    <!-- Thumbnail 1..N: Pengumuman -->
                    @foreach($announcements as $index => $item)
                        @php $slideIdx = $index + 1; @endphp
                        <button type="button"
                                @click="goTo({{ $slideIdx }})"
                                :class="activeSlide === {{ $slideIdx }} ? 'ring-2 ring-white scale-105 opacity-100' : 'opacity-65 hover:opacity-95'"
                                class="relative w-24 h-14 sm:w-28 sm:h-16 rounded-xl overflow-hidden bg-slate-800 border border-white/30 shadow-lg shrink-0 transition-all duration-200 group text-left">
                            @if($item->gambar)
                                <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->judul }}" class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-black/25 group-hover:bg-black/10 transition"></div>
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-sky-500 to-blue-700 p-2 flex items-end">
                                    <span class="text-[10px] font-bold text-white line-clamp-2 leading-tight">{{ $item->judul }}</span>
                                </div>
                            @endif
                            <div x-show="activeSlide === {{ $slideIdx }}" class="absolute bottom-0 inset-x-0 h-1 bg-sky-300"></div>
                        </button>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- ========================================================= -->
        <!-- SECTION 2: KATALOG PRODUK (TANPA FRAME + PANAH KIRI/KANAN) -->
        <!-- ========================================================= -->
        @php
            $productNamesLower = $products->map(fn($p) => strtolower($p->nama_bunga))->values();
        @endphp

        <section id="katalog"
                 x-data='{
                    showAll: false,
                    search: "",
                    productNames: @json($productNamesLower),
                    orderModal: false,
                    selectedProduct: { id: null, nama: "", harga: 0, stok: 0, deskripsi: "", gambar: "" },
                    qty: 1,
                    phone: "{{ $user->no_telepon ?? "" }}",
                    pickupTime: "",
                    get hasSearchResult() {
                        const q = this.search.trim().toLowerCase();
                        if (q === "") return this.productNames.length > 0;
                        return this.productNames.some(name => name.includes(q));
                    },
                    scrollLeft() {
                        this.$refs.carouselRow.scrollBy({ left: -620, behavior: "smooth" });
                    },
                    scrollRight() {
                        this.$refs.carouselRow.scrollBy({ left: 620, behavior: "smooth" });
                    },
                    openOrder(product) {
                        @if($user->status_akun !== "diterima")
                            Swal.fire({
                                icon: "warning",
                                title: "Akun Belum Diverifikasi",
                                text: "Anda baru dapat memesan bunga setelah akun Anda disetujui oleh Admin.",
                                confirmButtonColor: "#0284c7"
                            });
                            return;
                        @endif
                        if (product.stok < 1) {
                            Swal.fire({
                                icon: "error",
                                title: "Stok Habis",
                                text: "Maaf, stok bunga ini sedang kosong.",
                                confirmButtonColor: "#0284c7"
                            });
                            return;
                        }
                        this.selectedProduct = product;
                        this.qty = 1;
                        this.orderModal = true;
                    }
                 }'
                 class="w-full min-h-[calc(100vh-5rem)] flex flex-col justify-start py-14 px-6 sm:px-10 lg:px-14 bg-white border-t border-sky-100 scroll-mt-20">

            <div class="w-full max-w-[1440px] mx-auto">
                <!-- Header Katalog & Search Bar (Terkunci di Atas) -->
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
                    <div>
                        <span class="text-xs font-extrabold uppercase tracking-wider text-sky-600">Koleksi Bunga Segar</span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 mt-1">Koleksi Bunga Kami</h2>
                        <p class="text-sm text-gray-500 mt-1">Temukan rangkaian bunga yang paling pas untukmu. Klik foto bunga untuk memesan.</p>
                    </div>

                    <!-- Search Bar Pencarian Produk -->
                    <div class="relative w-full md:w-80">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-gray-400 pointer-events-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/>
                            </svg>
                        </span>
                        <input type="text"
                               x-model="search"
                               @input="if(search.trim() !== '') showAll = true"
                               placeholder="Cari nama bunga..."
                               class="w-full pl-10 pr-9 py-2.5 rounded-full border-gray-300 bg-gray-50 focus:bg-white focus:border-sky-500 focus:ring-sky-500 text-sm">
                        <button type="button" x-show="search !== ''" @click="search = ''"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-gray-600 text-xs font-bold">
                            ✕
                        </button>
                    </div>
                </div>

                @if($products->isEmpty())
                    <div class="bg-sky-50/60 rounded-3xl border border-sky-100 p-12 text-center">
                        <h3 class="text-lg font-extrabold text-gray-800">Stok Produk Bunga Sedang Kosong</h3>
                        <p class="text-sm text-gray-500 mt-1">Belum ada produk bunga yang tersedia di katalog saat ini.</p>
                    </div>
                @else
                    <!-- EMPTY STATE SAAT HASIL PENCARIAN TIDAK DITEMUKAN -->
                    <div x-show="showAll && !hasSearchResult"
                         style="display: none;"
                         class="bg-sky-50/60 rounded-3xl border border-sky-100 p-12 text-center">
                        <h3 class="text-lg font-extrabold text-gray-800">Produk Bunga Tidak Ditemukan</h3>
                        <p class="text-sm text-gray-500 mt-1">
                            Tidak ada bunga yang cocok dengan kata kunci "<span class="font-bold text-gray-700" x-text="search"></span>".
                        </p>
                        <button type="button" @click="search = ''; showAll = false"
                                class="mt-5 px-6 py-2.5 rounded-full bg-sky-600 hover:bg-sky-700 text-white text-sm font-bold shadow-sm transition">
                            Reset Pencarian
                        </button>
                    </div>

                    <!-- MODE 1: BARIS HORIZONTAL TANPA FRAME + PANAH BULAT DI UJUNG KIRI & KANAN -->
                    <div x-show="!showAll" class="relative group/carousel">

                        <!-- Tombol Panah Bulat di Ujung Kiri -->
                        <button type="button"
                                @click="scrollLeft()"
                                aria-label="Geser Kiri"
                                class="hidden sm:flex absolute -left-4 top-[38%] -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-slate-900/80 hover:bg-slate-900 text-white shadow-lg items-center justify-center transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </button>

                        <!-- Deretan 1 Baris Produk -->
                        <div x-ref="carouselRow" class="flex gap-5 overflow-x-auto no-scrollbar snap-x snap-mandatory scroll-smooth">
                            @foreach($products as $product)
                                @php
                                    $isHabis = $product->stok < 1;
                                    $productPayload = [
                                        'id'        => $product->id,
                                        'nama'      => $product->nama_bunga,
                                        'harga'     => $product->harga,
                                        'stok'      => $product->stok,
                                        'deskripsi' => $product->deskripsi,
                                        'gambar'    => asset('storage/' . $product->gambar),
                                    ];
                                @endphp
                                <div @click='openOrder(@json($productPayload))'
                                     class="min-w-[240px] sm:min-w-[270px] max-w-[270px] snap-start {{ $isHabis ? 'cursor-not-allowed' : 'cursor-pointer' }} group shrink-0">
                                    <!-- Foto Bunga -->
                                    <div class="relative w-full h-72 sm:h-80 overflow-hidden bg-gray-900">
                                        <img src="{{ asset('storage/' . $product->gambar) }}"
                                             alt="{{ $product->nama_bunga }}"
                                             class="w-full h-full object-cover transition duration-300 {{ $isHabis ? 'opacity-40 grayscale-[30%]' : 'group-hover:scale-105' }}">

                                        <span class="absolute top-3 right-3 text-xs font-bold px-2.5 py-1 rounded-full shadow-sm {{ $isHabis ? 'bg-red-100 text-red-700' : 'bg-white/90 backdrop-blur-sm text-gray-700' }}">
                                            Stok: {{ $product->stok }}
                                        </span>

                                        @if($isHabis)
                                            <div class="absolute inset-0 flex items-center justify-center p-4">
                                                <span class="px-4 py-1.5 rounded-full bg-slate-900/80 text-white text-xs sm:text-sm font-extrabold uppercase tracking-widest border border-white/30 shadow-md">
                                                    Stok Habis
                                                </span>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Kotak Putih Selebar Gambar di Bawah Gambar untuk Nama Produk & Harga -->
                                    <div class="w-full bg-white py-3.5 px-2 text-center">
                                        <h3 class="font-extrabold text-base sm:text-lg uppercase tracking-wide truncate transition {{ $isHabis ? 'text-gray-400' : 'text-gray-900 group-hover:text-sky-600' }}">
                                            {{ $product->nama_bunga }}
                                        </h3>
                                        <p class="text-sm sm:text-base font-bold mt-1 {{ $isHabis ? 'text-gray-400' : 'text-sky-600' }}">
                                            Rp {{ number_format($product->harga, 0, ',', '.') }}
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Tombol Panah Bulat di Ujung Kanan -->
                        <button type="button"
                                @click="scrollRight()"
                                aria-label="Geser Kanan"
                                class="hidden sm:flex absolute -right-4 top-[38%] -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-slate-900/80 hover:bg-slate-900 text-white shadow-lg items-center justify-center transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                            </svg>
                        </button>

                        <!-- Panah Ke Bawah untuk Menampilkan Semua Produk -->
                        <div class="mt-6 flex justify-center">
                            <button type="button" @click="showAll = true"
                                    class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-sky-50 hover:bg-sky-100 text-sky-700 font-bold text-sm border border-sky-200 transition">
                                <span>Tampilkan Semua Produk ({{ $products->count() }})</span>
                                <svg class="w-4 h-4 animate-bounce" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- MODE 2: TAMPILAN SEMUA PRODUK (GRID LENGKAP TANPA FLICKER) -->
                    <div x-show="showAll && hasSearchResult" style="display: none;">
                        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6">
                            @foreach($products as $product)
                                @php
                                    $isHabis = $product->stok < 1;
                                    $productPayload = [
                                        'id'        => $product->id,
                                        'nama'      => $product->nama_bunga,
                                        'harga'     => $product->harga,
                                        'stok'      => $product->stok,
                                        'deskripsi' => $product->deskripsi,
                                        'gambar'    => asset('storage/' . $product->gambar),
                                    ];
                                @endphp
                                <div x-show="{{ json_encode(strtolower($product->nama_bunga)) }}.includes(search.trim().toLowerCase())"
                                     @click='openOrder(@json($productPayload))'
                                     class="{{ $isHabis ? 'cursor-not-allowed' : 'cursor-pointer' }} group">
                                    <!-- Foto Bunga -->
                                    <div class="relative w-full h-72 sm:h-80 overflow-hidden bg-gray-900">
                                        <img src="{{ asset('storage/' . $product->gambar) }}"
                                             alt="{{ $product->nama_bunga }}"
                                             class="w-full h-full object-cover transition duration-300 {{ $isHabis ? 'opacity-40 grayscale-[30%]' : 'group-hover:scale-105' }}">

                                        <span class="absolute top-3 right-3 text-xs font-bold px-2.5 py-1 rounded-full shadow-sm {{ $isHabis ? 'bg-red-100 text-red-700' : 'bg-white/90 backdrop-blur-sm text-gray-700' }}">
                                            Stok: {{ $product->stok }}
                                        </span>

                                        @if($isHabis)
                                            <div class="absolute inset-0 flex items-center justify-center p-4">
                                                <span class="px-4 py-1.5 rounded-full bg-slate-900/80 text-white text-xs sm:text-sm font-extrabold uppercase tracking-widest border border-white/30 shadow-md">
                                                    Stok Habis
                                                </span>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Kotak Putih Selebar Gambar di Bawah Gambar untuk Nama Produk & Harga -->
                                    <div class="w-full bg-white py-3.5 px-2 text-center">
                                        <h3 class="font-extrabold text-base sm:text-lg uppercase tracking-wide truncate transition {{ $isHabis ? 'text-gray-400' : 'text-gray-900 group-hover:text-sky-600' }}">
                                            {{ $product->nama_bunga }}
                                        </h3>
                                        <p class="text-sm sm:text-base font-bold mt-1 {{ $isHabis ? 'text-gray-400' : 'text-sky-600' }}">
                                            Rp {{ number_format($product->harga, 0, ',', '.') }}
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Tombol Panah Ke Atas untuk Kembali ke Mode 1 Baris -->
                        <div class="mt-8 flex justify-center">
                            <button type="button" @click="showAll = false; search = ''"
                                    class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-sm transition">
                                <span>Tampilkan 1 Baris Saja</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                @endif
            </div>

            <!-- ========================================================= -->
            <!-- MODAL FORM PEMESANAN (MUNCUL SAAT FOTO BUNGA DIKLIK)       -->
            <!-- ========================================================= -->
            <div x-show="orderModal"
                 x-transition.opacity
                 style="display: none;"
                 class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
                <div @click.away="orderModal = false"
                     class="bg-white w-full max-w-lg rounded-3xl shadow-2xl border border-sky-100 overflow-hidden">

                    <div class="relative h-52 bg-gray-100">
                        <img :src="selectedProduct.gambar" :alt="selectedProduct.nama" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-slate-900/20 to-transparent"></div>
                        <button type="button" @click="orderModal = false"
                                class="absolute top-4 right-4 w-9 h-9 rounded-full bg-white/90 hover:bg-white text-gray-700 font-bold flex items-center justify-center shadow">
                            ✕
                        </button>
                        <div class="absolute bottom-4 left-6 right-6 text-white">
                            <span class="px-2.5 py-0.5 rounded-full bg-sky-500/90 text-xs font-bold">
                                Stok Tersedia: <span x-text="selectedProduct.stok"></span>
                            </span>
                            <h3 class="text-2xl font-extrabold mt-1" x-text="selectedProduct.nama"></h3>
                            <p class="text-sky-200 font-bold text-base">
                                Rp <span x-text="Number(selectedProduct.harga).toLocaleString('id-ID')"></span> / buket
                            </p>
                        </div>
                    </div>

                    <form action="{{ route('pembeli.order.store') }}" method="POST" class="p-6 space-y-4">
                        @csrf
                        <input type="hidden" name="product_id" :value="selectedProduct.id">

                        <p class="text-xs text-gray-500 bg-sky-50 p-3 rounded-xl border border-sky-100" x-text="selectedProduct.deskripsi"></p>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Jumlah Bunga yang Dipesan</label>
                            <input type="number" name="jumlah" x-model="qty" min="1" :max="selectedProduct.stok" required
                                   class="w-full rounded-xl border-gray-300 focus:border-sky-500 focus:ring-sky-500 text-sm py-2.5 px-3.5">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Kapan Bunga Akan Diambil</label>
                            <input type="datetime-local" name="waktu_pengambilan" x-model="pickupTime" required
                                   class="w-full rounded-xl border-gray-300 focus:border-sky-500 focus:ring-sky-500 text-sm py-2.5 px-3.5">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">
                                Nomor Telepon / WhatsApp
                                <span class="text-xs font-normal text-gray-400">(Dapat diubah jika diperlukan)</span>
                            </label>
                            <input type="tel" name="no_telepon" x-model="phone" required placeholder="Contoh: 081234567890"
                                   class="w-full rounded-xl border-gray-300 focus:border-sky-500 focus:ring-sky-500 text-sm py-2.5 px-3.5">
                        </div>

                        <div class="flex items-center justify-between pt-2 border-t border-gray-100">
                            <span class="text-sm font-semibold text-gray-600">Total Pembayaran:</span>
                            <span class="text-xl font-extrabold text-sky-600">
                                Rp <span x-text="Number(selectedProduct.harga * (qty || 1)).toLocaleString('id-ID')"></span>
                            </span>
                        </div>

                        <div class="flex gap-3 pt-2">
                            <button type="button" @click="orderModal = false"
                                    class="w-1/3 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-bold py-3 rounded-xl transition">
                                Batal
                            </button>
                            <button type="submit"
                                    class="w-2/3 bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-600 hover:to-blue-700 text-white text-sm font-bold py-3 rounded-xl shadow-md transition">
                                Konfirmasi Pesanan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </section>

        <!-- ========================================================= -->
        <!-- SECTION 3: RIWAYAT PESANAN & KONFIRMASI PEMBAYARAN        -->
        <!-- ========================================================= -->
        @php
            $countSemua      = $orders->count();
            $countPerluBayar = $orders->where('status_pesanan', 'diterima')->whereIn('status_pembayaran', ['belum_bayar', 'ditolak'])->count();
            $countDiproses   = $orders->filter(fn($o) => $o->status_pesanan === 'pending' || $o->status_pembayaran === 'menunggu_verifikasi')->count();
            $countSelesai    = $orders->where('status_pembayaran', 'diterima')->count();
            $countDitolak    = $orders->where('status_pesanan', 'ditolak')->count();

            // Penomoran posisi 0..N per masing-masing kategori filter agar batas maksimal 4 selalu akurat
            $posCounters = [
                'semua'          => 0,
                'perlu_tindakan' => 0,
                'proses'         => 0,
                'selesai'        => 0,
                'ditolak'        => 0,
            ];
        @endphp

        <section id="riwayat-pesanan"
                 x-data="{
                    filterStatus: 'semua',
                    showAllOrders: false,
                    counts: {
                        semua: {{ $countSemua }},
                        perlu_tindakan: {{ $countPerluBayar }},
                        proses: {{ $countDiproses }},
                        selesai: {{ $countSelesai }},
                        ditolak: {{ $countDitolak }}
                    },
                    setFilter(status) {
                        this.filterStatus = status;
                        this.showAllOrders = false;
                    }
                 }"
                 class="w-full min-h-[calc(100vh-5rem)] flex flex-col justify-start py-14 px-6 sm:px-10 lg:px-14 bg-sky-50/70 border-t border-sky-100 scroll-mt-20">

            <div class="w-full max-w-[1440px] mx-auto space-y-8">
                <!-- Header & Filter Pill Tabs (Terkunci di Atas) -->
                <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
                    <div>
                        <span class="text-xs font-extrabold uppercase tracking-wider text-sky-600">Transaksi Anda</span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 mt-1">Riwayat Pesanan & Pembayaran</h2>
                        <p class="text-sm text-gray-500 mt-1">Pantau status persetujuan pesanan dan unggah bukti pembayaran setelah pesanan diterima Admin.</p>
                    </div>

                    <!-- Filter Status Instan -->
                    <div class="flex flex-wrap gap-2 bg-white p-1.5 rounded-2xl border border-sky-100 shadow-sm self-start lg:self-auto">
                        <button type="button" @click="setFilter('semua')"
                                :class="filterStatus === 'semua' ? 'bg-sky-600 text-white shadow-sm' : 'text-gray-600 hover:bg-sky-50'"
                                class="px-4 py-2 rounded-xl text-xs font-bold transition">
                            Semua ({{ $countSemua }})
                        </button>
                        <button type="button" @click="setFilter('perlu_tindakan')"
                                :class="filterStatus === 'perlu_tindakan' ? 'bg-sky-600 text-white shadow-sm' : 'text-gray-600 hover:bg-sky-50'"
                                class="px-4 py-2 rounded-xl text-xs font-bold transition">
                            Perlu Bayar ({{ $countPerluBayar }})
                        </button>
                        <button type="button" @click="setFilter('proses')"
                                :class="filterStatus === 'proses' ? 'bg-sky-600 text-white shadow-sm' : 'text-gray-600 hover:bg-sky-50'"
                                class="px-4 py-2 rounded-xl text-xs font-bold transition">
                            Diproses ({{ $countDiproses }})
                        </button>
                        <button type="button" @click="setFilter('selesai')"
                                :class="filterStatus === 'selesai' ? 'bg-sky-600 text-white shadow-sm' : 'text-gray-600 hover:bg-sky-50'"
                                class="px-4 py-2 rounded-xl text-xs font-bold transition">
                            Selesai ({{ $countSelesai }})
                        </button>
                        @if($countDitolak > 0)
                            <button type="button" @click="setFilter('ditolak')"
                                    :class="filterStatus === 'ditolak' ? 'bg-sky-600 text-white shadow-sm' : 'text-gray-600 hover:bg-sky-50'"
                                    class="px-4 py-2 rounded-xl text-xs font-bold transition">
                                Ditolak ({{ $countDitolak }})
                            </button>
                        @endif
                    </div>
                </div>

                <!-- EMPTY STATE DINAMIS SESUAI KATEGORI TAB YANG KOSONG -->
                <div x-show="counts[filterStatus] === 0"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 translate-y-1"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     style="display: none;"
                     class="bg-white rounded-3xl border border-sky-100 p-12 text-center shadow-sm">
                    <div class="w-16 h-16 mx-auto rounded-2xl bg-sky-50 text-sky-500 flex items-center justify-center mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                    </div>

                    <template x-if="filterStatus === 'semua'">
                        <div>
                            <h3 class="text-lg font-extrabold text-gray-800">Belum Ada Pesanan</h3>
                            <p class="text-sm text-gray-500 mt-1 max-w-md mx-auto">Anda belum memiliki riwayat pesanan bunga. Silakan pilih rangkaian bunga favorit Anda pada katalog di atas.</p>
                        </div>
                    </template>

                    <template x-if="filterStatus === 'perlu_tindakan'">
                        <div>
                            <h3 class="text-lg font-extrabold text-gray-800">Tidak Ada Pesanan yang Perlu Dibayar</h3>
                            <p class="text-sm text-gray-500 mt-1 max-w-md mx-auto">Saat ini tidak ada tagihan yang menunggu pembayaran. Form unggah bukti bayar akan muncul di sini setelah pesanan disetujui Admin.</p>
                        </div>
                    </template>

                    <template x-if="filterStatus === 'proses'">
                        <div>
                            <h3 class="text-lg font-extrabold text-gray-800">Tidak Ada Pesanan yang Sedang Diproses</h3>
                            <p class="text-sm text-gray-500 mt-1 max-w-md mx-auto">Tidak ada pesanan baru maupun bukti pembayaran yang sedang menunggu verifikasi dari Admin.</p>
                        </div>
                    </template>

                    <template x-if="filterStatus === 'selesai'">
                        <div>
                            <h3 class="text-lg font-extrabold text-gray-800">Belum Ada Pesanan yang Selesai</h3>
                            <p class="text-sm text-gray-500 mt-1 max-w-md mx-auto">Pesanan dengan pembayaran yang telah terverifikasi lunas akan ditampilkan pada bagian ini.</p>
                        </div>
                    </template>

                    <a href="#katalog" class="inline-flex items-center gap-2 mt-6 px-6 py-2.5 rounded-full bg-sky-600 hover:bg-sky-700 text-white text-sm font-bold shadow-sm transition">
                        <span>Lihat Katalog Bunga ↑</span>
                    </a>
                </div>

                <!-- Daftar Kartu Riwayat Pesanan (Maksimal 4 Item Awal + Expandable) -->
                @if($orders->isNotEmpty())
                    <div x-show="counts[filterStatus] > 0" class="space-y-6">
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            @foreach($orders as $order)
                                @php
                                    $kategori = 'proses';
                                    if ($order->status_pembayaran === 'diterima') {
                                        $kategori = 'selesai';
                                    } elseif ($order->status_pesanan === 'diterima' && in_array($order->status_pembayaran, ['belum_bayar', 'ditolak'])) {
                                        $kategori = 'perlu_tindakan';
                                    } elseif ($order->status_pesanan === 'ditolak') {
                                        $kategori = 'ditolak';
                                    }

                                    // Catat urutan kartu di tab "semua" dan di tab kategorinya sendiri
                                    $posSemua    = $posCounters['semua']++;
                                    $posKategori = $posCounters[$kategori]++;
                                @endphp

                                <div x-show="(filterStatus === 'semua' && (showAllOrders || {{ $posSemua }} < 4)) || (filterStatus === '{{ $kategori }}' && (showAllOrders || {{ $posKategori }} < 4))"
                                     class="bg-white rounded-3xl border border-sky-100 shadow-sm hover:shadow-md transition-shadow duration-200 overflow-hidden flex flex-col justify-between">

                                    <!-- Bagian Atas Kartu: Header ID, Tanggal & Badge Status -->
                                    <div>
                                        <div class="px-6 py-4 bg-sky-50/60 border-b border-sky-100 flex flex-wrap items-center justify-between gap-2">
                                            <div class="flex items-center gap-2.5 text-xs">
                                                <span class="font-extrabold text-sky-800 bg-sky-100 px-2.5 py-1 rounded-lg">
                                                    Pesanan #{{ $order->id }}
                                                </span>
                                                <span class="text-gray-500 font-medium">
                                                    {{ $order->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
                                                </span>
                                            </div>

                                            <!-- Badge Status Utama -->
                                            @if($order->status_pembayaran === 'diterima')
                                                <span class="px-3 py-1 text-xs rounded-full bg-emerald-100 text-emerald-700 font-extrabold">
                                                    Lunas & Siap Diambil
                                                </span>
                                            @elseif($order->status_pesanan === 'ditolak')
                                                <span class="px-3 py-1 text-xs rounded-full bg-red-100 text-red-700 font-extrabold">
                                                    Pesanan Ditolak
                                                </span>
                                            @elseif($order->status_pembayaran === 'ditolak')
                                                <span class="px-3 py-1 text-xs rounded-full bg-red-100 text-red-700 font-extrabold">
                                                    Bukti Bayar Ditolak
                                                </span>
                                            @elseif($order->status_pembayaran === 'menunggu_verifikasi')
                                                <span class="px-3 py-1 text-xs rounded-full bg-sky-100 text-sky-700 font-extrabold">
                                                    Verifikasi Pembayaran
                                                </span>
                                            @elseif($order->status_pesanan === 'diterima')
                                                <span class="px-3 py-1 text-xs rounded-full bg-sky-600 text-white font-extrabold">
                                                    Menunggu Pembayaran
                                                </span>
                                            @else
                                                <span class="px-3 py-1 text-xs rounded-full bg-gray-100 text-gray-700 font-extrabold">
                                                    Menunggu Persetujuan Admin
                                                </span>
                                            @endif
                                        </div>

                                        <!-- Bagian Tengah Kartu: Thumbnail Bunga & Rincian Pesanan -->
                                        <div class="p-6 flex flex-col sm:flex-row gap-5 items-start">
                                            <img src="{{ asset('storage/' . $order->product->gambar) }}"
                                                 alt="{{ $order->product->nama_bunga }}"
                                                 class="w-full sm:w-28 h-36 sm:h-28 object-cover rounded-2xl border border-sky-100 shrink-0">

                                            <div class="flex-1 w-full space-y-2">
                                                <div class="flex flex-wrap items-start justify-between gap-2">
                                                    <div>
                                                        <h3 class="text-lg font-extrabold text-gray-900">{{ $order->product->nama_bunga }}</h3>
                                                        <p class="text-xs text-gray-500">{{ $order->jumlah }} buket × Rp {{ number_format($order->product->harga, 0, ',', '.') }}</p>
                                                    </div>
                                                    <div class="text-left sm:text-right">
                                                        <span class="text-[11px] uppercase font-bold text-gray-400 block">Total Harga</span>
                                                        <span class="text-lg font-extrabold text-sky-600">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span>
                                                    </div>
                                                </div>

                                                <!-- Detail Jadwal Pengambilan & Nomor Telepon -->
                                                <div class="pt-2 grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs text-gray-600 bg-gray-50 p-3 rounded-xl border border-gray-100">
                                                    <div>
                                                        <span class="font-bold text-gray-700 block">Waktu Pengambilan:</span>
                                                        <span>{{ $order->waktu_pengambilan ? $order->waktu_pengambilan->format('d M Y, H:i') . ' WIB' : '-' }}</span>
                                                    </div>
                                                    <div>
                                                        <span class="font-bold text-gray-700 block">No. Telepon / WA:</span>
                                                        <span>{{ $order->no_telepon ?? ($user->no_telepon ?? '-') }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Indikator Progres 3 Langkah -->
                                        <div class="px-6 pb-4">
                                            <div class="grid grid-cols-3 gap-2 text-[11px] font-bold text-center">
                                                <div class="py-1.5 px-2 rounded-lg {{ $order->status_pesanan === 'diterima' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($order->status_pesanan === 'ditolak' ? 'bg-red-50 text-red-700 border border-red-200' : 'bg-sky-50 text-sky-700 border border-sky-200') }}">
                                                    1. Pesanan: {{ ucfirst($order->status_pesanan) }}
                                                </div>
                                                <div class="py-1.5 px-2 rounded-lg {{ in_array($order->status_pembayaran, ['menunggu_verifikasi', 'diterima']) ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($order->status_pembayaran === 'ditolak' ? 'bg-red-50 text-red-700 border border-red-200' : 'bg-gray-50 text-gray-500 border border-gray-200') }}">
                                                    2. Bukti: {{ $order->bukti_pembayaran ? 'Terunggah' : 'Belum Ada' }}
                                                </div>
                                                <div class="py-1.5 px-2 rounded-lg {{ $order->status_pembayaran === 'diterima' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-gray-50 text-gray-500 border border-gray-200' }}">
                                                    3. Bayar: {{ $order->status_pembayaran === 'diterima' ? 'Diterima' : 'Belum Lunas' }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Bagian Bawah Kartu: Area Upload Bukti Transfer / Status Aksi -->
                                    <div class="px-6 py-4 bg-gray-50/80 border-t border-gray-100">
                                        @if($order->status_pesanan === 'diterima' && in_array($order->status_pembayaran, ['belum_bayar', 'ditolak']))
                                            <form action="{{ route('pembeli.order.bayar', $order->id) }}" method="POST" enctype="multipart/form-data" class="space-y-2.5">
                                                @csrf
                                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                                    <label class="text-xs font-extrabold text-sky-800">
                                                        {{ $order->status_pembayaran === 'ditolak' ? 'Unggah Ulang Bukti Pembayaran:' : 'Unggah Bukti Pembayaran (JPG/PNG, maks 2MB):' }}
                                                    </label>
                                                </div>
                                                <div class="flex flex-col sm:flex-row gap-2.5">
                                                    <input type="file" name="bukti_pembayaran" accept="image/*" required
                                                           class="flex-1 text-xs text-gray-600 bg-white rounded-xl border border-gray-300 p-1.5 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-sky-100 file:text-sky-700 hover:file:bg-sky-200">
                                                    <button type="submit"
                                                            class="bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-600 hover:to-blue-700 text-white text-xs font-bold px-5 py-2.5 rounded-xl shadow-sm transition shrink-0">
                                                        Kirim Bukti Bayar
                                                    </button>
                                                </div>
                                            </form>
                                        @elseif($order->bukti_pembayaran)
                                            <div class="flex items-center justify-between">
                                                <span class="text-xs text-gray-500">Bukti pembayaran telah dikirimkan.</span>
                                                <a href="{{ asset('storage/' . $order->bukti_pembayaran) }}" target="_blank"
                                                   class="inline-flex items-center gap-1.5 text-xs font-bold text-sky-600 hover:text-sky-700 bg-sky-50 hover:bg-sky-100 px-3.5 py-2 rounded-xl border border-sky-200 transition">
                                                    <span>Lihat Bukti Transfer</span>
                                                    <span>↗</span>
                                                </a>
                                            </div>
                                        @elseif($order->status_pesanan === 'ditolak')
                                            <p class="text-xs text-red-600 font-semibold">Pesanan ini telah ditolak oleh Admin.</p>
                                        @else
                                            <p class="text-xs text-gray-500">Form unggah bukti pembayaran akan muncul otomatis setelah pesanan disetujui Admin.</p>
                                        @endif
                                    </div>

                                </div>
                            @endforeach
                        </div>

                        <!-- Tombol Panah Ke Bawah / Ke Atas (Muncul Jika Pesanan di Kategori Aktif > 4) -->
                        <div x-show="counts[filterStatus] > 4" class="pt-2 flex justify-center">
                            <button type="button"
                                    x-show="!showAllOrders"
                                    @click="showAllOrders = true"
                                    class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-white hover:bg-sky-100 text-sky-700 font-bold text-sm border border-sky-200 shadow-sm transition">
                                <span>Tampilkan Semua Pesanan (<span x-text="counts[filterStatus]"></span>)</span>
                                <svg class="w-4 h-4 animate-bounce" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>

                            <button type="button"
                                    x-show="showAllOrders"
                                    @click="showAllOrders = false"
                                    style="display: none;"
                                    class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-gray-200/80 hover:bg-gray-300/80 text-gray-700 font-bold text-sm transition">
                                <span>Tampilkan 4 Pesanan Saja</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                @endif
            </div>
        </section>

        <!-- ========================================================= -->
        <!-- SECTION 4: FOOTER                                         -->
        <!-- ========================================================= -->
        <footer class="w-full bg-slate-950 text-white py-14 px-6 border-t border-slate-900">
            <div class="max-w-5xl mx-auto flex flex-col items-center text-center space-y-8">

                <!-- Deretan Link Navigasi Atas (Beranda, Katalog, Riwayat) -->
                <nav class="flex flex-wrap items-center justify-center gap-8 sm:gap-12 text-sm sm:text-base font-semibold text-gray-300">
                    <a href="#beranda" class="hover:text-sky-400 transition">Beranda</a>
                    <a href="#katalog" class="hover:text-sky-400 transition">Katalog</a>
                    <a href="#riwayat-pesanan" class="hover:text-sky-400 transition">Riwayat</a>
                </nav>

                <!-- Logo & Brand Forget-Me-Not di Tengah -->
                <a href="#beranda" class="inline-flex items-center gap-3.5 group">
                    <div class="w-11 h-11 bg-sky-500/15 rounded-2xl flex items-center justify-center border border-sky-400/30 group-hover:scale-105 transition">
                        <svg class="w-6 h-6" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="50" cy="24" r="18" fill="#BAE6FD"/>
                            <circle cx="75" cy="42" r="18" fill="#BAE6FD"/>
                            <circle cx="65" cy="71" r="18" fill="#BAE6FD"/>
                            <circle cx="35" cy="71" r="18" fill="#BAE6FD"/>
                            <circle cx="25" cy="42" r="18" fill="#BAE6FD"/>
                            <circle cx="50" cy="50" r="12" fill="#FACC15" stroke="#FEF08A" stroke-width="3"/>
                        </svg>
                    </div>
                    <span class="text-2xl sm:text-3xl font-extrabold tracking-widest uppercase text-white">
                        Forget-Me-Not
                    </span>
                </a>

                <!-- Copyright -->
                <p class="text-xs sm:text-sm text-gray-400">
                    Copyright © {{ date('Y') }} Forget-Me-Not Florist. All Rights Reserved.
                </p>

            </div>
        </footer>
    </div>
</x-app-layout>