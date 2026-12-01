<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PembeliController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $announcements = Announcement::latest()->get();
        $products = Product::orderByRaw('stok = 0 ASC')->latest()->get();
        $orders = Order::with('product')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return view('pembeli.dashboard', compact('user', 'announcements', 'products', 'orders'));
    }

    // Melakukan Pemesanan Produk Bunga
    public function storeOrder(Request $request)
    {
        $user = Auth::user();

        if ($user->status_akun !== 'diterima') {
            return back()->with('error', 'Akun Anda belum diverifikasi oleh Admin sehingga belum dapat memesan.');
        }

        $request->validate([
            'product_id'        => 'required|exists:products,id',
            'jumlah'            => 'required|integer|min:1',
            'no_telepon'        => 'required|string|max:20',
            'waktu_pengambilan' => 'required|date|after:now',
        ], [
            'no_telepon.required'        => 'Nomor telepon wajib diisi.',
            'waktu_pengambilan.required' => 'Waktu pengambilan bunga wajib diisi.',
            'waktu_pengambilan.after'    => 'Waktu pengambilan harus lebih dari waktu saat ini.',
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($product->stok < $request->jumlah) {
            return back()->with('error', "Stok {$product->nama_bunga} tidak mencukupi (Sisa stok: {$product->stok}).");
        }

        // Simpan nomor telepon ke profil jika user belum pernah mengisinya
        if (empty($user->no_telepon)) {
            $user->update(['no_telepon' => $request->no_telepon]);
        }

        Order::create([
            'user_id'           => $user->id,
            'product_id'        => $product->id,
            'jumlah'            => $request->jumlah,
            'total_harga'       => $product->harga * $request->jumlah,
            'no_telepon'        => $request->no_telepon,
            'waktu_pengambilan' => $request->waktu_pengambilan,
            'status_pesanan'    => 'pending',
            'status_pembayaran' => 'belum_bayar',
        ]);

        return back()->with('success', 'Pesanan berhasil dibuat! Silakan tunggu verifikasi Admin sebelum mengunggah bukti bayar.');
    }

    // Melakukan Konfirmasi Pembayaran (Upload Bukti Transfer)
    public function konfirmasiPembayaran(Request $request, $id)
    {
        $user = Auth::user();
        $order = Order::where('user_id', $user->id)->findOrFail($id);

        if ($order->status_pesanan !== 'diterima') {
            return back()->with('error', 'Pesanan Anda belum diverifikasi/diterima oleh Admin.');
        }

        $request->validate([
            'bukti_pembayaran' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $path = $request->file('bukti_pembayaran')->store('bukti_bayar', 'public');

        $order->update([
            'bukti_pembayaran'  => $path,
            'status_pembayaran' => 'menunggu_verifikasi',
        ]);

        return back()->with('success', 'Bukti pembayaran berhasil diunggah dan sedang menunggu verifikasi Admin.');
    }
}