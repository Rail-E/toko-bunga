<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\Announcement;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $sort = $request->get('sort', 'waktu');
        $direction = $request->get('direction', 'desc') === 'asc' ? 'asc' : 'desc';

        $queryPembeli = User::where('role', 'pembeli');

        if ($sort === 'status') {
            // Mengelompokkan berdasarkan kategori status (pending, diterima, ditolak)
            $queryPembeli->orderBy('status_akun', $direction)->orderBy('updated_at', 'desc');
        } elseif ($sort === 'nama') {
            $queryPembeli->orderBy('name', $direction);
        } elseif ($sort === 'email') {
            $queryPembeli->orderBy('email', $direction);
        } else {
            // Default: urutkan berdasarkan waktu (updated_at / waktu daftar & verifikasi)
            $queryPembeli->orderBy('updated_at', $direction);
        }

        $pembeli = $queryPembeli->get();
        $products = Product::latest()->get();
        $orders = Order::with(['user', 'product'])->latest()->get();
        $announcements = Announcement::latest()->get();

        return view('admin.dashboard', compact('pembeli', 'products', 'orders', 'announcements', 'sort', 'direction'));
    }

    // Verifikasi Pendaftaran Akun Pembeli (Terima / Tolak)
    public function verifikasiAkun(Request $request, $id)
    {
        $request->validate([
            'status_akun' => 'required|in:diterima,ditolak',
        ]);

        $user = User::where('role', 'pembeli')->findOrFail($id);
        // update() otomatis memperbarui kolom updated_at menjadi waktu verifikasi saat ini
        $user->update(['status_akun' => $request->status_akun]);

        return back()->with('success', "Status akun {$user->name} berhasil diubah menjadi {$request->status_akun}.")
                     ->with('active_tab', 'akun');
    }

    // Hapus Akun Pembeli
    public function hapusAkun($id)
    {
        $user = User::where('role', 'pembeli')->findOrFail($id);
        $nama = $user->name;
        $user->delete();

        return back()->with('success', "Akun pembeli {$nama} berhasil dihapus.")
                     ->with('active_tab', 'akun');
    }

    // Verifikasi Pemesanan Produk (Terima / Tolak)
    public function verifikasiPesanan(Request $request, $id)
    {
        $request->validate([
            'status_pesanan' => 'required|in:diterima,ditolak',
        ]);

        $order = Order::with('product')->findOrFail($id);

        if ($request->status_pesanan === 'diterima' && $order->status_pesanan !== 'diterima') {
            if ($order->product->stok < $order->jumlah) {
                return back()->with('error', 'Stok bunga tidak mencukupi untuk menerima pesanan ini!')
                             ->with('active_tab', 'pesanan');
            }
            $order->product->decrement('stok', $order->jumlah);
        }

        $order->update(['status_pesanan' => $request->status_pesanan]);

        return back()->with('success', "Status pesanan #{$order->id} diubah menjadi {$request->status_pesanan}.")
                     ->with('active_tab', 'pesanan');
    }

    // Verifikasi Bukti Pembayaran (Terima / Tolak)
    public function verifikasiPembayaran(Request $request, $id)
    {
        $request->validate([
            'status_pembayaran' => 'required|in:diterima,ditolak',
        ]);

        $order = Order::findOrFail($id);
        $order->update(['status_pembayaran' => $request->status_pembayaran]);

        return back()->with('success', "Status pembayaran pesanan #{$order->id} diubah menjadi {$request->status_pembayaran}.")
                     ->with('active_tab', 'pesanan');
    }
}