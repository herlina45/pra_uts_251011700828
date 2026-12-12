<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminGalleryController extends Controller
{
    private string $imageFolder = 'images/galleries';

    /**
     * Tampilkan daftar galeri di halaman admin.
     */
    public function index(): View
    {
        $galleries = Gallery::orderByDesc('id')->get();

        return view('admin.galleries.index', compact('galleries'));
    }

    /**
     * Tampilkan form tambah galeri.
     */
    public function create(): View
    {
        return view('admin.galleries.create');
    }

    /**
     * Simpan item galeri baru beserta upload gambar.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
            'caption' => ['nullable', 'string', 'max:500'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'title.required' => 'Judul galeri wajib diisi.',
            'title.max' => 'Judul galeri maksimal 255 karakter.',
            'category.max' => 'Kategori galeri maksimal 100 karakter.',
            'caption.max' => 'Keterangan galeri maksimal 500 karakter.',
            'image.required' => 'Gambar galeri wajib diunggah.',
            'image.image' => 'File yang diunggah harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $imageName = $this->uploadGalleryImage($request->file('image'), $validated['title']);

        Gallery::create([
            'title' => trim($validated['title']),
            'category' => $validated['category'] ? trim($validated['category']) : null,
            'caption' => $validated['caption'] ? trim($validated['caption']) : null,
            'image' => $imageName,
        ]);

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Data galeri berhasil ditambahkan.');
    }

    /**
     * Tampilkan form edit galeri.
     */
    public function edit(Gallery $gallery): View
    {
        return view('admin.galleries.edit', compact('gallery'));
    }

    /**
     * Perbarui data galeri dan ganti gambar bila ada file baru.
     */
    public function update(Request $request, Gallery $gallery): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
            'caption' => ['nullable', 'string', 'max:500'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'title.required' => 'Judul galeri wajib diisi.',
            'title.max' => 'Judul galeri maksimal 255 karakter.',
            'category.max' => 'Kategori galeri maksimal 100 karakter.',
            'caption.max' => 'Keterangan galeri maksimal 500 karakter.',
            'image.image' => 'File yang diunggah harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $imageName = $gallery->image;

        if ($request->hasFile('image')) {
            $newImageName = $this->uploadGalleryImage($request->file('image'), $validated['title']);
            $this->deleteGalleryImage($gallery->image);
            $imageName = $newImageName;
        }

        $gallery->update([
            'title' => trim($validated['title']),
            'category' => $validated['category'] ? trim($validated['category']) : null,
            'caption' => $validated['caption'] ? trim($validated['caption']) : null,
            'image' => $imageName,
        ]);

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Data galeri berhasil diperbarui.');
    }

    /**
     * Hapus data galeri beserta file gambarnya.
     */
    public function destroy(Gallery $gallery): RedirectResponse
    {
        $this->deleteGalleryImage($gallery->image);
        $gallery->delete();

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Data galeri berhasil dihapus.');
    }

    /**
     * Simpan file gambar galeri ke public/images/galleries.
     */
    private function uploadGalleryImage($file, string $title): string
    {
        $directory = public_path($this->imageFolder);

        if (!File::isDirectory($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        $extension = strtolower($file->getClientOriginalExtension());
        $slug = Str::slug($title) ?: 'galeri';
        $filename = $slug . '-' . time() . '-' . Str::random(5) . '.' . $extension;

        $file->move($directory, $filename);

        return $filename;
    }

    /**
     * Hapus file gambar galeri lama jika ada.
     */
    private function deleteGalleryImage(?string $filename): void
    {
        if (empty($filename)) {
            return;
        }

        $safeName = basename($filename);
        $fullPath = public_path($this->imageFolder . DIRECTORY_SEPARATOR . $safeName);

        if (File::exists($fullPath) && File::isFile($fullPath)) {
            File::delete($fullPath);
        }
    }
}