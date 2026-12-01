<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AnnouncementController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'judul'      => 'required|string|max:80',
            'isi'        => [
                'required',
                'string',
                'max:300',
                function ($attribute, $value, $fail) {
                    if (str_word_count(strip_tags($value)) > 40) {
                        $fail('Isi pengumuman maksimal 40 kata.');
                    }
                },
            ],
            'gambar'     => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'video_url'  => 'nullable|string|max:255',
            'video_file' => 'nullable|mimes:mp4,webm|max:20480',
        ], [
            'judul.max' => 'Judul pengumuman maksimal 80 karakter.',
            'isi.max'   => 'Isi pengumuman maksimal 300 karakter (maksimal 40 kata).',
        ]);

        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('pengumuman_gambar', 'public');
        }

        $videoPath = $request->video_url;
        if ($request->hasFile('video_file')) {
            $videoPath = 'storage/' . $request->file('video_file')->store('pengumuman_video', 'public');
        }

        Announcement::create([
            'judul'     => $request->judul,
            'isi'       => $request->isi,
            'gambar'    => $gambarPath,
            'video_url' => $videoPath,
        ]);

        return back()->with('success', 'Pengumuman berhasil ditambahkan!')
                     ->with('active_tab', 'pengumuman');
    }

    public function updateWelcomeBanner(Request $request)
    {
        $request->validate([
            'welcome_banner' => 'required|image|mimes:jpeg,png,jpg,webp|max:3072',
        ], [
            'welcome_banner.required' => 'Pilih file gambar banner terlebih dahulu.',
            'welcome_banner.image'    => 'File harus berupa gambar.',
            'welcome_banner.max'      => 'Ukuran banner maksimal 3MB.',
        ]);

        // Hapus banner lama jika ada, lalu simpan dengan nama tetap agar mudah dideteksi
        Storage::disk('public')->delete('banners/welcome-banner.jpg');
        $request->file('welcome_banner')->storeAs('banners', 'welcome-banner.jpg', 'public');

        return back()->with([
            'success'    => 'Banner utama (Welcome) berhasil diperbarui!',
            'active_tab' => 'pengumuman',
        ]);
    }

    public function destroyWelcomeBanner()
    {
        Storage::disk('public')->delete('banners/welcome-banner.jpg');

        return back()->with([
            'success'    => 'Banner utama dikembalikan ke tampilan default.',
            'active_tab' => 'pengumuman',
        ]);
    }

    public function update(Request $request, Announcement $announcement)
    {
        $request->validate([
            'judul'      => 'required|string|max:255',
            'isi'        => 'required|string',
            'gambar'     => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'video_url'  => 'nullable|string',
            'video_file' => 'nullable|mimetypes:video/mp4,video/webm|max:20480',
        ]);

        $gambarPath = $announcement->gambar;
        if ($request->hasFile('gambar')) {
            if ($announcement->gambar) {
                Storage::disk('public')->delete($announcement->gambar);
            }
            $gambarPath = $request->file('gambar')->store('pengumuman_gambar', 'public');
        }

        $videoPath = $request->filled('video_url') ? $request->video_url : $announcement->video_url;
        if ($request->hasFile('video_file')) {
            if ($announcement->video_url && str_starts_with($announcement->video_url, 'storage/')) {
                Storage::disk('public')->delete(str_replace('storage/', '', $announcement->video_url));
            }
            $videoPath = 'storage/' . $request->file('video_file')->store('pengumuman_video', 'public');
        }

        $announcement->update([
            'judul'     => $request->judul,
            'isi'       => $request->isi,
            'gambar'    => $gambarPath,
            'video_url' => $videoPath,
        ]);

        return back()->with('success', 'Pengumuman berhasil diperbarui!')
                     ->with('active_tab', 'pengumuman');
    }

    public function destroy(Announcement $announcement)
    {
        if ($announcement->gambar) {
            Storage::disk('public')->delete($announcement->gambar);
        }
        if ($announcement->video_url && str_starts_with($announcement->video_url, 'storage/')) {
            Storage::disk('public')->delete(str_replace('storage/', '', $announcement->video_url));
        }
        $announcement->delete();

        return back()->with('success', 'Pengumuman berhasil dihapus!')
                     ->with('active_tab', 'pengumuman');
    }
}