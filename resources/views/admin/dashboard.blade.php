<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div class="flex items-center gap-3">
                <span class="px-3 py-1 rounded-full bg-gray-100 text-gray-700 text-xs font-extrabold uppercase tracking-wider">
                    Panel Administrator
                </span>
                <h2 class="font-extrabold text-2xl text-gray-800 leading-tight">
                    Dashboard Admin — Forget-Me-Not
                </h2>
            </div>
            <p class="text-sm text-sky-700 font-medium">Kelola verifikasi pelanggan, produk bunga, pesanan, & pengumuman</p>
        </div>
    </x-slot>

    @php
        $pendingCount = $pembeli->where('status_akun', 'pending')->count();
        $pembeliList = $pembeli->map(function ($u) {
            $isPending = $u->status_akun === 'pending';
            $waktuObj = $isPending ? $u->created_at : $u->updated_at;
            return [
                'id'             => $u->id,
                'name'           => $u->name,
                'email'          => $u->email,
                'status_akun'    => $u->status_akun,
                'timestamp'      => $waktuObj->timestamp,
                'waktu_label'    => $isPending ? 'Didaftarkan:' : 'Diverifikasi (' . ucfirst($u->status_akun) . '):',
                'waktu_text'     => $waktuObj->timezone('Asia/Jakarta')->format('d M Y, H:i') . ' WIB',
                'url_verifikasi' => route('admin.verifikasi.akun', $u->id),
                'url_hapus'      => route('admin.hapus.akun', $u->id),
            ];
        })->values();
    @endphp

    <div class="py-8 bg-sky-50/60 min-h-screen" x-data="{ tab: '{{ session('active_tab', old('active_tab', 'akun')) }}' }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- STATISTIK -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white p-5 rounded-2xl shadow-sm border border-sky-100 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase text-gray-400">Akun Pending</p>
                        <p class="text-2xl font-extrabold text-sky-600 mt-1">{{ $pendingCount }}</p>
                    </div>
                    <div class="w-11 h-11 rounded-xl bg-gray-100 text-gray-500 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-2xl shadow-sm border border-sky-100 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase text-gray-400">Total Pesanan</p>
                        <p class="text-2xl font-extrabold text-sky-600 mt-1">{{ $orders->count() }}</p>
                    </div>
                    <div class="w-11 h-11 rounded-xl bg-gray-100 text-gray-500 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-2xl shadow-sm border border-sky-100 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase text-gray-400">Katalog Bunga</p>
                        <p class="text-2xl font-extrabold text-sky-600 mt-1">{{ $products->count() }}</p>
                    </div>
                    <div class="w-11 h-11 rounded-xl bg-gray-100 text-gray-500 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-2xl shadow-sm border border-sky-100 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase text-gray-400">Pengumuman Aktif</p>
                        <p class="text-2xl font-extrabold text-sky-600 mt-1">{{ $announcements->count() }}</p>
                    </div>
                    <div class="w-11 h-11 rounded-xl bg-gray-100 text-gray-500 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                    </div>
                </div>
            </div>

            <!-- NAVIGASI TAB -->
            <div class="flex flex-wrap gap-2.5 bg-white p-2.5 rounded-2xl shadow-sm border border-sky-100">
                @foreach([
                    'akun'       => "1. Verifikasi Akun ($pendingCount)",
                    'pesanan'    => "2. Verifikasi Pesanan & Pembayaran ({$orders->count()})",
                    'produk'     => '3. Kelola Produk Bunga',
                    'pengumuman' => '4. Kelola Pengumuman',
                ] as $key => $label)
                    <button type="button" @click="tab = '{{ $key }}'"
                            :class="tab === '{{ $key }}' ? 'bg-gradient-to-r from-sky-500 to-blue-600 text-white shadow-sm' : 'text-gray-600 hover:bg-sky-50'"
                            class="px-4 py-2.5 rounded-xl text-sm font-bold transition">
                        {{ $label }}
                    </button>
                @endforeach
            </div>

            <!-- TAB 1: AKUN -->
            <div x-show="tab === 'akun'"
                 x-data='{
                    users: @json($pembeliList),
                    searchAkun: "",
                    sortCol: "waktu",
                    sortDir: "desc",
                    toggleSort(col) {
                        this.sortDir = this.sortCol === col ? (this.sortDir === "asc" ? "desc" : "asc") : (col === "waktu" ? "desc" : "asc");
                        this.sortCol = col;
                    },
                    get filteredUsers() {
                        const q = this.searchAkun.trim().toLowerCase();
                        const list = q ? this.users.filter(u => `${u.name} ${u.email} ${u.status_akun}`.toLowerCase().includes(q)) : [...this.users];
                        const dir = this.sortDir === "asc" ? 1 : -1;
                        return list.sort((a, b) => {
                            if (this.sortCol === "waktu") return (a.timestamp - b.timestamp) * dir;
                            if (this.sortCol === "status") return a.status_akun.localeCompare(b.status_akun) * dir || (b.timestamp - a.timestamp);
                            return a[this.sortCol].localeCompare(b[this.sortCol], "id", { sensitivity: "base" }) * dir;
                        });
                    }
                 }'
                 class="bg-white p-6 rounded-2xl shadow-sm border border-sky-100">

                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-4">
                    <div>
                        <h3 class="text-lg font-extrabold text-gray-800">Daftar Pendaftaran Akun Pembeli</h3>
                        <p class="text-xs text-gray-500">Klik judul kolom untuk mengurutkan atau cari akun di samping.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-3 w-full md:w-auto">
                        <div class="relative flex-1 md:w-72">
                            <input type="text" x-model="searchAkun" placeholder="Cari nama, email, atau status..."
                                   class="w-full pl-3.5 pr-8 py-2 rounded-xl border-gray-300 focus:border-sky-500 focus:ring-sky-500 text-xs sm:text-sm">
                            <button type="button" x-show="searchAkun" @click="searchAkun = ''"
                                    class="absolute inset-y-0 right-0 pr-2.5 flex items-center text-gray-400 hover:text-gray-600 text-xs font-bold">✕</button>
                        </div>
                        <span class="text-xs font-semibold px-3 py-1.5 rounded-full bg-gray-100 text-gray-700 shrink-0">
                            <span x-text="filteredUsers.length"></span> / <span x-text="users.length"></span> Akun
                        </span>
                    </div>
                </div>

                <div class="overflow-x-auto rounded-xl border border-gray-200">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-sky-50 text-sky-900 uppercase text-xs font-bold select-none">
                            <tr>
                                @foreach(['name' => 'Nama Pembeli', 'email' => 'Email', 'status' => 'Status Akun', 'waktu' => 'Waktu Daftar / Verifikasi'] as $col => $title)
                                    <th class="px-4 py-3.5 text-left">
                                        <button type="button" @click="toggleSort('{{ $col }}')" class="inline-flex items-center gap-1 hover:text-sky-600 uppercase font-bold">
                                            <span>{{ $title }}</span>
                                            <span class="text-[10px]" x-text="sortCol === '{{ $col }}' ? (sortDir === 'asc' ? '▲' : '▼') : '↕'"></span>
                                        </button>
                                    </th>
                                @endforeach
                                <th class="px-4 py-3.5 text-left">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            <template x-if="filteredUsers.length === 0">
                                <tr><td colspan="5" class="px-4 py-8 text-center text-gray-500" x-text="users.length ? 'Tidak ada akun yang cocok.' : 'Belum ada pembeli mendaftar.'"></td></tr>
                            </template>
                            <template x-for="user in filteredUsers" :key="user.id">
                                <tr class="hover:bg-sky-50/40 transition">
                                    <td class="px-4 py-3.5 font-semibold text-gray-800" x-text="user.name"></td>
                                    <td class="px-4 py-3.5 text-gray-600" x-text="user.email"></td>
                                    <td class="px-4 py-3.5">
                                        <span class="px-2.5 py-1 text-xs rounded-full font-bold capitalize"
                                              :class="user.status_akun === 'diterima' ? 'bg-emerald-100 text-emerald-700' : (user.status_akun === 'ditolak' ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-700')"
                                              x-text="user.status_akun"></span>
                                    </td>
                                    <td class="px-4 py-3.5 text-xs text-gray-600">
                                        <span class="block font-semibold" :class="user.status_akun === 'pending' ? 'text-gray-700' : 'text-sky-700'" x-text="user.waktu_label"></span>
                                        <span x-text="user.waktu_text"></span>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <form :action="user.url_verifikasi" method="POST">@csrf @method('PATCH')
                                                <input type="hidden" name="status_akun" value="diterima">
                                                <button type="submit" class="bg-sky-600 hover:bg-sky-700 text-white text-xs px-3 py-1.5 rounded-lg font-bold shadow-sm transition">Terima</button>
                                            </form>
                                            <form :action="user.url_verifikasi" method="POST">@csrf @method('PATCH')
                                                <input type="hidden" name="status_akun" value="ditolak">
                                                <button type="submit" class="bg-gray-500 hover:bg-gray-600 text-white text-xs px-3 py-1.5 rounded-lg font-bold shadow-sm transition">Tolak</button>
                                            </form>
                                            <form :action="user.url_hapus" method="POST"
                                                  @submit.prevent="Swal.fire({ title: 'Hapus Akun Pembeli?', text: `Akun &quot;${user.name}&quot; akan dihapus permanen!`, icon: 'warning', showCancelButton: true, confirmButtonColor: '#ef4444', cancelButtonColor: '#6b7280', confirmButtonText: 'Ya, Hapus', cancelButtonText: 'Batal' }).then(r => { if (r.isConfirmed) $el.submit(); })">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white text-xs px-3 py-1.5 rounded-lg font-bold shadow-sm transition">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- TAB 2: PESANAN -->
            <div x-show="tab === 'pesanan'" x-data="{ searchPesanan: '' }" class="bg-white p-6 rounded-2xl shadow-sm border border-sky-100">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-4">
                    <div>
                        <h3 class="text-lg font-extrabold text-gray-800">Daftar Pesanan Masuk</h3>
                        <p class="text-xs text-gray-500">Cari pesanan berdasarkan pembeli, bunga, nomor telepon, atau status.</p>
                    </div>
                    <div class="relative w-full md:w-80">
                        <input type="text" x-model="searchPesanan" placeholder="Cari pembeli, bunga, atau no. telp..."
                               class="w-full pl-3.5 pr-8 py-2 rounded-xl border-gray-300 focus:border-sky-500 focus:ring-sky-500 text-xs sm:text-sm">
                        <button type="button" x-show="searchPesanan" @click="searchPesanan = ''"
                                class="absolute inset-y-0 right-0 pr-2.5 flex items-center text-gray-400 hover:text-gray-600 text-xs font-bold">✕</button>
                    </div>
                </div>

                <div class="overflow-x-auto rounded-xl border border-gray-200">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-sky-50 text-sky-900 uppercase text-xs font-bold">
                            <tr>
                                <th class="px-4 py-3.5 text-left">Pembeli & Pengambilan</th>
                                <th class="px-4 py-3.5 text-left">Produk & Total</th>
                                <th class="px-4 py-3.5 text-left">Status Pesanan</th>
                                <th class="px-4 py-3.5 text-left">Bukti & Status Bayar</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            @forelse($orders as $order)
                                @php
                                    $telpOrder = $order->no_telepon ?? ($order->user->no_telepon ?? '');
                                    $haystack = strtolower("#{$order->id} {$order->user->name} {$telpOrder} {$order->product->nama_bunga} {$order->status_pesanan} {$order->status_pembayaran}");
                                @endphp
                                <tr x-show="{{ json_encode($haystack) }}.includes(searchPesanan.trim().toLowerCase())" class="hover:bg-sky-50/40 transition">
                                    <td class="px-4 py-3.5">
                                        <span class="font-semibold text-gray-800 block">{{ $order->user->name }}</span>
                                        <span class="text-xs text-gray-500 block">Telp: {{ $telpOrder ?: '-' }}</span>
                                        @if($order->waktu_pengambilan)
                                            <span class="text-xs font-semibold text-sky-700 block mt-0.5">Ambil: {{ $order->waktu_pengambilan->format('d M Y, H:i') }} WIB</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <span class="font-semibold text-gray-800">{{ $order->product->nama_bunga }}</span>
                                        <span class="text-xs text-gray-500 block">{{ $order->jumlah }} buket • Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span>
                                    </td>
                                    <td class="px-4 py-3.5 space-y-2">
                                        <span class="inline-block px-2.5 py-1 text-xs rounded-full font-bold {{ $order->status_pesanan === 'diterima' ? 'bg-emerald-100 text-emerald-700' : ($order->status_pesanan === 'ditolak' ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-700') }}">
                                            {{ ucfirst($order->status_pesanan) }}
                                        </span>
                                        <div class="flex gap-1.5">
                                            <form action="{{ route('admin.verifikasi.pesanan', $order->id) }}" method="POST">@csrf @method('PATCH')
                                                <input type="hidden" name="status_pesanan" value="diterima">
                                                <button type="submit" class="bg-sky-600 hover:bg-sky-700 text-white text-xs px-2.5 py-1 rounded-lg font-bold">Terima</button>
                                            </form>
                                            <form action="{{ route('admin.verifikasi.pesanan', $order->id) }}" method="POST">@csrf @method('PATCH')
                                                <input type="hidden" name="status_pesanan" value="ditolak">
                                                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white text-xs px-2.5 py-1 rounded-lg font-bold">Tolak</button>
                                            </form>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3.5 space-y-2">
                                        <span class="inline-block px-2.5 py-1 text-xs rounded-full font-bold {{ $order->status_pembayaran === 'diterima' ? 'bg-emerald-100 text-emerald-700' : ($order->status_pembayaran === 'ditolak' ? 'bg-red-100 text-red-700' : 'bg-sky-100 text-sky-700') }}">
                                            {{ str_replace('_', ' ', ucfirst($order->status_pembayaran)) }}
                                        </span>
                                        @if($order->bukti_pembayaran)
                                            <div><a href="{{ asset('storage/' . $order->bukti_pembayaran) }}" target="_blank" class="text-xs text-sky-600 font-bold underline hover:text-sky-800">Lihat Bukti Transfer</a></div>
                                            <div class="flex gap-1.5">
                                                <form action="{{ route('admin.verifikasi.pembayaran', $order->id) }}" method="POST">@csrf @method('PATCH')
                                                    <input type="hidden" name="status_pembayaran" value="diterima">
                                                    <button type="submit" class="bg-sky-600 hover:bg-sky-700 text-white text-xs px-2.5 py-1 rounded-lg font-bold">Valid</button>
                                                </form>
                                                <form action="{{ route('admin.verifikasi.pembayaran', $order->id) }}" method="POST">@csrf @method('PATCH')
                                                    <input type="hidden" name="status_pembayaran" value="ditolak">
                                                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white text-xs px-2.5 py-1 rounded-lg font-bold">Tolak</button>
                                                </form>
                                            </div>
                                        @else
                                            <span class="block text-xs text-gray-400">Belum ada bukti</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-4 py-8 text-center text-gray-500">Belum ada pesanan masuk.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- TAB 3: PRODUK -->
            <div x-show="tab === 'produk'" x-data="{ searchProduk: '' }" class="space-y-6">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-sky-100">
                    <h3 class="text-lg font-extrabold text-gray-800 mb-4">Tambah Produk Bunga Baru</h3>
                    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @csrf
                        <input type="hidden" name="active_tab" value="produk">
                        <input type="hidden" name="form_source" value="tambah_produk">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Nama Bunga</label>
                            <input type="text" name="nama_bunga" value="{{ old('form_source') === 'tambah_produk' ? old('nama_bunga') : '' }}" placeholder="Contoh: Buket Forget-Me-Not Biru" required class="w-full rounded-xl border-gray-300 focus:border-sky-500 focus:ring-sky-500 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Harga (Rp)</label>
                            <input type="number" name="harga" value="{{ old('form_source') === 'tambah_produk' ? old('harga') : '' }}" placeholder="150000" required class="w-full rounded-xl border-gray-300 focus:border-sky-500 focus:ring-sky-500 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Stok</label>
                            <input type="number" name="stok" value="{{ old('form_source') === 'tambah_produk' ? old('stok') : '' }}" placeholder="10" required class="w-full rounded-xl border-gray-300 focus:border-sky-500 focus:ring-sky-500 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Foto Bunga</label>
                            <input type="file" name="gambar" accept="image/*" required class="w-full text-sm text-gray-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-sky-100 file:text-sky-700 hover:file:bg-sky-200">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold text-gray-700 mb-1">Deskripsi</label>
                            <textarea name="deskripsi" rows="2" placeholder="Deskripsi rangkaian bunga..." required class="w-full rounded-xl border-gray-300 focus:border-sky-500 focus:ring-sky-500 text-sm">{{ old('form_source') === 'tambah_produk' ? old('deskripsi') : '' }}</textarea>
                        </div>
                        <div class="md:col-span-2">
                            <button type="submit" class="bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-600 hover:to-blue-700 text-white text-sm font-bold px-5 py-2.5 rounded-xl shadow-sm transition">Simpan Produk</button>
                        </div>
                    </form>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-sky-100">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
                        <div>
                            <h3 class="text-lg font-extrabold text-gray-800">Daftar Produk Bunga</h3>
                            <p class="text-xs text-gray-500">Total {{ $products->count() }} produk terdaftar</p>
                        </div>
                        <div class="relative w-full sm:w-80">
                            <input type="text" x-model="searchProduk" placeholder="Cari nama produk bunga..." class="w-full pl-3.5 pr-8 py-2 rounded-xl border-gray-300 focus:border-sky-500 focus:ring-sky-500 text-sm">
                            <button type="button" x-show="searchProduk" @click="searchProduk = ''" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 text-xs font-bold">✕</button>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @forelse($products as $product)
                            <div x-show="{{ json_encode(strtolower($product->nama_bunga)) }}.includes(searchProduk.trim().toLowerCase())"
                                 class="border border-sky-100 rounded-xl p-4 flex gap-4 items-start bg-sky-50/30">
                                <img src="{{ asset('storage/' . $product->gambar) }}" class="w-24 h-24 object-cover rounded-xl border border-sky-200">
                                <div class="flex-1">
                                    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-2">
                                        @csrf @method('PUT')
                                        <input type="hidden" name="active_tab" value="produk">
                                        <input type="text" name="nama_bunga" value="{{ $product->nama_bunga }}" required class="w-full rounded-lg border-gray-300 text-sm font-bold focus:border-sky-500 focus:ring-sky-500">
                                        <div class="flex gap-2">
                                            <input type="number" name="harga" value="{{ $product->harga }}" required class="w-1/2 rounded-lg border-gray-300 text-xs focus:border-sky-500 focus:ring-sky-500">
                                            <input type="number" name="stok" value="{{ $product->stok }}" required class="w-1/2 rounded-lg border-gray-300 text-xs focus:border-sky-500 focus:ring-sky-500">
                                        </div>
                                        <textarea name="deskripsi" rows="2" required class="w-full rounded-lg border-gray-300 text-xs focus:border-sky-500 focus:ring-sky-500">{{ $product->deskripsi }}</textarea>
                                        <input type="file" name="gambar" accept="image/*" class="text-xs text-gray-600">
                                        <div class="pt-1"><button type="submit" class="bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold px-3 py-1.5 rounded-lg">Update</button></div>
                                    </form>
                                    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="mt-2 form-hapus" data-title="Hapus Produk Bunga?" data-text="Produk &quot;{{ $product->nama_bunga }}&quot; akan dihapus permanen!">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white text-xs font-bold px-3 py-1.5 rounded-lg transition">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">Belum ada produk bunga yang ditambahkan.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- TAB 4: PENGUMUMAN -->
            <div x-show="tab === 'pengumuman'" class="space-y-6">

                <!-- PENGATURAN BANNER SLIDE PERTAMA (WELCOME) -->
                @php
                    $hasWelcomeBanner = \Illuminate\Support\Facades\Storage::disk('public')->exists('banners/welcome-banner.jpg');
                @endphp
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-sky-100 space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <span class="text-[11px] font-extrabold uppercase tracking-wider text-sky-600">Slide 1 (Halaman Utama)</span>
                            <h3 class="text-lg font-extrabold text-gray-800">Banner Utama — Welcome to Forget-Me-Not</h3>
                            <p class="text-xs text-gray-500">Ganti latar belakang slide pertama dengan gambar promosi/toko (JPG/PNG/WEBP, maks 3MB).</p>
                        </div>
                        <span class="text-xs font-bold px-3 py-1 rounded-full self-start sm:self-auto {{ $hasWelcomeBanner ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-600' }}">
                            {{ $hasWelcomeBanner ? 'Menggunakan Banner Custom' : 'Menggunakan Latar Default' }}
                        </span>
                    </div>

                    @if($hasWelcomeBanner)
                        <img src="{{ asset('storage/banners/welcome-banner.jpg') }}?v={{ filemtime(storage_path('app/public/banners/welcome-banner.jpg')) }}"
                             alt="Banner Utama"
                             class="w-full max-h-52 object-cover rounded-xl border border-sky-200">
                    @endif

                    <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                        <form action="{{ route('admin.welcome-banner.update') }}" method="POST" enctype="multipart/form-data" class="flex-1 flex flex-col sm:flex-row gap-3">
                            @csrf
                            <input type="file" name="welcome_banner" accept="image/*" required
                                   class="flex-1 text-sm text-gray-600 bg-gray-50 rounded-xl border border-gray-300 p-1.5 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-sky-100 file:text-sky-700 hover:file:bg-sky-200">
                            <button type="submit"
                                    class="bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-600 hover:to-blue-700 text-white text-xs sm:text-sm font-bold px-5 py-2.5 rounded-xl shadow-sm transition shrink-0">
                                Simpan Banner Utama
                            </button>
                        </form>

                        @if($hasWelcomeBanner)
                            <form action="{{ route('admin.welcome-banner.destroy') }}" method="POST"
                                  class="form-hapus"
                                  data-title="Reset Banner Utama?"
                                  data-text="Gambar banner custom akan dihapus dan slide pertama kembali ke latar biru default.">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        class="w-full sm:w-auto bg-red-500 hover:bg-red-600 text-white text-xs sm:text-sm font-bold px-4 py-2.5 rounded-xl transition">
                                    Reset ke Default
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
                <div x-data="{
                        judulText: {{ json_encode(old('judul', '')) }},
                        isiText: {{ json_encode(old('isi', '')) }},
                        get wordCount() { const t = this.isiText.trim(); return t ? t.split(/\s+/).length : 0; }
                     }"
                     class="bg-white p-6 rounded-2xl shadow-sm border border-sky-100">
                    <h3 class="text-lg font-extrabold text-gray-800 mb-4">Tambah Pengumuman Baru</h3>
                    <form action="{{ route('admin.announcements.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <input type="hidden" name="active_tab" value="pengumuman">
                        <div>
                            <div class="flex justify-between items-center mb-1">
                                <label class="block text-xs font-bold text-gray-700">Judul Pengumuman</label>
                                <span class="text-[11px] text-gray-400" x-text="`${judulText.length}/80 karakter`"></span>
                            </div>
                            <input type="text" name="judul" x-model="judulText" maxlength="80" placeholder="Contoh: Promo Spesial Akhir Pekan" required class="w-full rounded-xl border-gray-300 focus:border-sky-500 focus:ring-sky-500 text-sm">
                        </div>
                        <div>
                            <div class="flex justify-between items-center mb-1">
                                <label class="block text-xs font-bold text-gray-700">Isi Pengumuman (Maksimal 40 Kata)</label>
                                <span class="text-[11px] font-bold" :class="wordCount > 40 ? 'text-red-600' : 'text-sky-600'" x-text="`${wordCount}/40 kata`"></span>
                            </div>
                            <textarea name="isi" x-model="isiText" rows="3" maxlength="300" placeholder="Tulis detail informasi atau promo toko..." required class="w-full rounded-xl border-gray-300 focus:border-sky-500 focus:ring-sky-500 text-sm"></textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Gambar Banner Full-Screen (Opsional, maks 3MB)</label>
                            <input type="file" name="gambar" accept="image/*" class="w-full text-sm text-gray-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-sky-100 file:text-sky-700 hover:file:bg-sky-200">
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Link Video YouTube (Opsional)</label>
                                <input type="url" name="video_url" value="{{ old('video_url') }}" placeholder="https://www.youtube.com/watch?v=..." class="w-full rounded-xl border-gray-300 focus:border-sky-500 focus:ring-sky-500 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Atau Upload File Video MP4 (Opsional, maks 20MB)</label>
                                <input type="file" name="video_file" accept="video/mp4,video/webm" class="w-full text-sm text-gray-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-sky-100 file:text-sky-700 hover:file:bg-sky-200">
                            </div>
                        </div>
                        <button type="submit" class="bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-600 hover:to-blue-700 text-white text-sm font-bold px-5 py-2.5 rounded-xl shadow-sm transition">Publikasikan Pengumuman</button>
                    </form>
                </div>

                <div x-data="{ searchPengumuman: '' }" class="bg-white p-6 rounded-2xl shadow-sm border border-sky-100 space-y-4">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                        <div>
                            <h3 class="text-lg font-extrabold text-gray-800">Daftar Pengumuman</h3>
                            <p class="text-xs text-gray-500">Cari pengumuman berdasarkan judul atau isi teks.</p>
                        </div>
                        <div class="relative w-full md:w-72">
                            <input type="text" x-model="searchPengumuman" placeholder="Cari judul atau isi pengumuman..." class="w-full pl-3.5 pr-8 py-2 rounded-xl border-gray-300 focus:border-sky-500 focus:ring-sky-500 text-xs sm:text-sm">
                            <button type="button" x-show="searchPengumuman" @click="searchPengumuman = ''" class="absolute inset-y-0 right-0 pr-2.5 flex items-center text-gray-400 hover:text-gray-600 text-xs font-bold">✕</button>
                        </div>
                    </div>

                    @forelse($announcements as $item)
                        <div x-show="{{ json_encode(strtolower($item->judul . ' ' . $item->isi)) }}.includes(searchPengumuman.trim().toLowerCase())"
                             class="border border-sky-100 rounded-xl p-4 space-y-3 bg-sky-50/30">
                            @if($item->gambar)
                                <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->judul }}" class="w-full max-h-48 object-cover rounded-xl border border-sky-200">
                            @endif
                            <form action="{{ route('admin.announcements.update', $item->id) }}" method="POST" enctype="multipart/form-data" class="space-y-2">
                                @csrf @method('PUT')
                                <input type="hidden" name="active_tab" value="pengumuman">
                                <input type="text" name="judul" value="{{ $item->judul }}" maxlength="80" class="w-full rounded-lg border-gray-300 text-sm font-bold focus:border-sky-500 focus:ring-sky-500">
                                <textarea name="isi" rows="2" maxlength="300" class="w-full rounded-lg border-gray-300 text-sm focus:border-sky-500 focus:ring-sky-500">{{ $item->isi }}</textarea>
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Ganti Gambar Banner (Opsional, maks 3MB)</label>
                                    <input type="file" name="gambar" accept="image/*" class="w-full text-xs text-gray-600 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-sky-100 file:text-sky-700 hover:file:bg-sky-200">
                                </div>
                                <input type="text" name="video_url" value="{{ $item->video_url }}" placeholder="URL Video" class="w-full rounded-lg border-gray-300 text-xs focus:border-sky-500 focus:ring-sky-500">
                                <input type="file" name="video_file" accept="video/mp4,video/webm" class="text-xs text-gray-600">
                                <div class="pt-1"><button type="submit" class="bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold px-3.5 py-1.5 rounded-lg transition">Update Pengumuman</button></div>
                            </form>
                            <form action="{{ route('admin.announcements.destroy', $item->id) }}" method="POST" class="form-hapus" data-title="Hapus Pengumuman?" data-text="Pengumuman &quot;{{ $item->judul }}&quot; akan dihapus permanen!">
                                @csrf @method('DELETE')
                                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white text-xs font-bold px-3.5 py-1.5 rounded-lg transition">Hapus</button>
                            </form>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">Belum ada pengumuman yang dipublikasikan.</p>
                    @endforelse
                </div>
            </div>

        </div>
    </div>

    <script>
        document.addEventListener('submit', function (e) {
            const form = e.target.closest('.form-hapus');
            if (!form) return;
            e.preventDefault();
            Swal.fire({
                title: form.dataset.title,
                text: form.dataset.text,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
            }).then(res => { if (res.isConfirmed) form.submit(); });
        });
    </script>
</x-app-layout>