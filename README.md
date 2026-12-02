# Forget-Me-Not — Aplikasi Web Pemesanan Produk Toko Bunga

**Forget-Me-Not** adalah aplikasi web e-commerce pemesanan bunga berbasis **Laravel** dan **MySQL** dengan sistem alur verifikasi bertingkat antara **Pembeli** dan **Admin**. Aplikasi ini dibangun sebagai studi kasus sistem penjualan produk toko bunga yang mencakup manajemen akun, katalog produk, verifikasi pesanan sebelum pembayaran, unggah bukti pembayaran, serta manajemen pengumuman multimedia.

---

## Fitur Utama

### 1. Pembeli
* **Registrasi & Status Akun:** Pendaftaran akun baru dengan status awal menunggu persetujuan (*pending*) serta pengecekan status verifikasi akun.
* **Otentikasi:** Login dan logout berbasis sesi dengan pembatasan akses apabila akun belum disetujui Admin.
* **Katalog & Pemesanan Bunga:** Melihat daftar produk bunga beserta detail harga/stok dan melakukan pemesanan produk.
* **Pelacakan Status Pesanan:** Memantau progres pesanan secara *real-time* (Menunggu Verifikasi Pesanan, Disetujui/Siap Bayar, Menunggu Verifikasi Pembayaran, Selesai, atau Ditolak).
* **Konfirmasi Pembayaran:** Mengunggah bukti transfer/pembayaran setelah pesanan diverifikasi oleh Admin.
* **Pengumuman Multimedia:** Melihat informasi promo dan pengumuman terbaru melalui *carousel* interaktif yang mendukung gambar maupun video.

### 2. Admin
* **Otorisasi Admin:** Akses khusus dashboard pengelolaan toko bunga berdasarkan `role` pengguna.
* **Verifikasi Pendaftaran Akun:** Menerima (*approve*) atau menolak (*reject*) pendaftaran akun pembeli baru.
* **Verifikasi Pemesanan Produk:** Memeriksa pesanan masuk sebelum pembeli melanjutkan ke tahap pembayaran.
* **Verifikasi Pembayaran:** Memeriksa bukti pembayaran yang diunggah pembeli dan memperbarui status transaksi.
* **Manajemen Produk & Pengumuman (CRUD):** Menambah, mengubah, mencari, mengurutkan, dan menghapus data produk bunga serta pengumuman toko (termasuk unggah media gambar/video).

---

## Spesifikasi & Dependensi

* **Backend Framework:** Laravel 13 (PHP 8.2+)
* **Database:** MySQL (`db_toko_bunga`)
* **Frontend & Styling:** Blade Templates, Tailwind CSS, Vite
* **Library Eksternal:**
  * `realrashid/sweet-alert` & **SweetAlert2** (notifikasi alert validasi, pesan error, dan dialog konfirmasi hapus data)
* **Lingkungan Pengembangan:** Laragon, Visual Studio Code, Composer, Node.js & NPM
* **Version Control:** Git & GitHub

---

## Struktur Tabel Database

Aplikasi menggunakan database MySQL `db_toko_bunga` dengan 4 tabel utama (di luar tabel sistem bawaan Laravel):

1. **`users`**: Menyimpan data pengguna (`name`, `email`, `password`, `role` [`admin`/`pembeli`], `status_akun` [`pending`/`approved`/`rejected`]).
2. **`products`**: Menyimpan katalog produk bunga (`nama_produk`, `deskripsi`, `harga`, `stok`, `gambar`).
3. **`orders`**: Menyimpan transaksi pemesanan dan pembayaran (`user_id`, `product_id`, `jumlah`, `total_harga`, `status_pesanan`, `bukti_pembayaran`).
4. **`announcements`**: Menyimpan informasi pengumuman toko (`judul`, `konten`, `media`, `tipe_media` [`image`/`video`]).

---

## Use Case Diagram
![alt text](<Use Case LSP.png>)

---

## Dokumentasi Penggunaan AI 

Dokumentasi penggunaan AI untuk LSP: 
https://share.gemini.google/lVC05yOZdvpC 

Dokumentasi penggunaan AI untuk evaluasi ketentuan & README:
https://share.gemini.google/eP1eTGeEYMyl 

---

## Panduan Instalasi Lokal

Ikuti langkah-langkah berikut untuk menjalankan proyek di komputer lokal (menggunakan Laragon / XAMPP):

### 1. Clone Repositori
```bash
git clone [https://github.com/username-anda/toko-bunga.git](https://github.com/username-anda/toko-bunga.git)
cd toko-bunga

