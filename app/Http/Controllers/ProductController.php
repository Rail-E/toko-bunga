<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'nama_bunga' => 'required|string|max:255',
            'deskripsi'  => 'required|string',
            'harga'      => 'required|integer|min:1000',
            'stok'       => 'required|integer|min:0',
            'gambar'     => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'harga.min'    => 'Harga bunga minimal Rp 1.000.',
            'stok.min'     => 'Stok tidak boleh kurang dari 0.',
            'gambar.image' => 'File yang diunggah harus berupa gambar.',
            'gambar.max'   => 'Ukuran foto bunga maksimal 2 MB.',
        ]);

        $path = $request->file('gambar')->store('bunga', 'public');

        Product::create([
            'nama_bunga' => $request->nama_bunga,
            'deskripsi'  => $request->deskripsi,
            'harga'      => $request->harga,
            'stok'       => $request->stok,
            'gambar'     => $path,
        ]);

        return back()->with('success', 'Produk bunga berhasil diperbarui!')->with('active_tab', 'produk');
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'nama_bunga' => 'required|string|max:255',
            'deskripsi'  => 'required|string',
            'harga'      => 'required|integer|min:1000',
            'stok'       => 'required|integer|min:0',
            'gambar'     => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'nama_bunga.required' => 'Nama bunga wajib diisi.',
            'deskripsi.required'  => 'Deskripsi bunga wajib diisi.',
            'harga.min'           => 'Harga bunga minimal Rp 1.000.',
            'stok.min'            => 'Stok tidak boleh kurang dari 0.',
            'gambar.image'        => 'File yang diunggah harus berupa gambar.',
            'gambar.mimes'        => 'Format foto harus jpeg, png, jpg, atau webp.',
            'gambar.max'          => 'Ukuran foto bunga maksimal 2 MB.',
        ]);

        $gambarPath = $product->gambar;

        // Hanya ganti foto jika admin memilih file gambar baru
        if ($request->hasFile('gambar')) {
            if ($product->gambar) {
                Storage::disk('public')->delete($product->gambar);
            }
            $gambarPath = $request->file('gambar')->store('produk_bunga', 'public');
        }

        $product->update([
            'nama_bunga' => $request->nama_bunga,
            'deskripsi'  => $request->deskripsi,
            'harga'      => $request->harga,
            'stok'       => $request->stok,
            'gambar'     => $gambarPath,
        ]);

        return back()->with('success', 'Produk bunga berhasil diperbarui!')
                     ->with('active_tab', 'produk');
    }

    public function destroy(Product $product)
    {
        if (\App\Models\Order::where('product_id', $product->id)->exists()) {
            return back()->with('error', "Produk \"{$product->nama_bunga}\" tidak dapat dihapus karena sudah memiliki riwayat pesanan.")
                        ->with('active_tab', 'produk');
        }

        if ($product->gambar) {
            Storage::disk('public')->delete($product->gambar);
        }
        $product->delete();

        return back()->with('success', 'Produk bunga berhasil dihapus!')
                    ->with('active_tab', 'produk');
    }
}