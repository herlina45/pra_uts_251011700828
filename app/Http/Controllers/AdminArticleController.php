<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminArticleController extends Controller
{
    private string $imageFolder = 'images/articles';

    /**
     * Tampilkan daftar artikel di halaman admin.
     */
    public function index(): View
    {
        $articles = Article::orderByDesc('id')->get();

        return view('admin.articles.index', compact('articles'));
    }

    /**
     * Tampilkan form tambah artikel.
     */
    public function create(): View
    {
        return view('admin.articles.create');
    }

    /**
     * Simpan artikel baru dengan status default draft.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'status' => ['nullable', Rule::in(['draft', 'published'])],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'title.required' => 'Judul artikel wajib diisi.',
            'title.max' => 'Judul artikel maksimal 255 karakter.',
            'excerpt.max' => 'Ringkasan artikel maksimal 500 karakter.',
            'content.required' => 'Isi artikel wajib diisi.',
            'status.in' => 'Status artikel harus berupa draft atau published.',
            'image.image' => 'File yang diunggah harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $status = $validated['status'] ?? 'draft';
        $imageName = null;

        if ($request->hasFile('image')) {
            $imageName = $this->uploadArticleImage($request->file('image'), $validated['title']);
        }

        Article::create([
            'title' => trim($validated['title']),
            'slug' => Article::generateUniqueSlug($validated['title']),
            'excerpt' => $validated['excerpt'] ? trim($validated['excerpt']) : null,
            'content' => $validated['content'],
            'image' => $imageName,
            'status' => $status,
            'published_at' => $status === 'published' ? now() : null,
        ]);

        return redirect()
            ->route('admin.articles.index')
            ->with('success', 'Artikel berhasil ditambahkan.');
    }

    /**
     * Tampilkan form edit artikel.
     */
    public function edit(Article $article): View
    {
        return view('admin.articles.edit', compact('article'));
    }

    /**
     * Perbarui data artikel dan kelola penggantian gambar.
     */
    public function update(Request $request, Article $article): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'title.required' => 'Judul artikel wajib diisi.',
            'title.max' => 'Judul artikel maksimal 255 karakter.',
            'excerpt.max' => 'Ringkasan artikel maksimal 500 karakter.',
            'content.required' => 'Isi artikel wajib diisi.',
            'status.required' => 'Status artikel wajib dipilih.',
            'status.in' => 'Status artikel harus berupa draft atau published.',
            'image.image' => 'File yang diunggah harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $imageName = $article->image;

        if ($request->hasFile('image')) {
            $newImageName = $this->uploadArticleImage($request->file('image'), $validated['title']);
            $this->deleteArticleImage($article->image);
            $imageName = $newImageName;
        }

        $publishedAt = $article->published_at;
        if ($validated['status'] === 'published' && !$publishedAt) {
            $publishedAt = now();
        } elseif ($validated['status'] === 'draft') {
            $publishedAt = null;
        }

        $article->update([
            'title' => trim($validated['title']),
            'slug' => Article::generateUniqueSlug($validated['title'], $article->id),
            'excerpt' => $validated['excerpt'] ? trim($validated['excerpt']) : null,
            'content' => $validated['content'],
            'image' => $imageName,
            'status' => $validated['status'],
            'published_at' => $publishedAt,
        ]);

        return redirect()
            ->route('admin.articles.index')
            ->with('success', 'Artikel berhasil diperbarui.');
    }

    /**
     * Hapus artikel beserta gambarnya jika ada.
     */
    public function destroy(Article $article): RedirectResponse
    {
        $this->deleteArticleImage($article->image);
        $article->delete();

        return redirect()
            ->route('admin.articles.index')
            ->with('success', 'Artikel berhasil dihapus.');
    }

    /**
     * Simpan file gambar artikel ke public/images/articles.
     */
    private function uploadArticleImage($file, string $title): string
    {
        $directory = public_path($this->imageFolder);

        if (!File::isDirectory($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        $extension = strtolower($file->getClientOriginalExtension());
        $slug = Str::slug($title) ?: 'artikel';
        $filename = $slug . '-' . time() . '-' . Str::random(5) . '.' . $extension;

        $file->move($directory, $filename);

        return $filename;
    }

    /**
     * Hapus file gambar artikel lama jika ada.
     */
    private function deleteArticleImage(?string $filename): void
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