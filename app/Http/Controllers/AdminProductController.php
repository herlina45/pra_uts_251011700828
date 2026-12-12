<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class AdminProductController extends Controller
{
    private string $imageFolder = 'images/products';

    /**
     * Tampilkan daftar produk di halaman admin.
     */
    public function index(): View
    {
        $products = Product::orderByDesc('id')->get();

        return view('admin.products.index', compact('products'));
    }

    /**
     * Tampilkan form tambah produk.
     */
    public function create(): View
    {
        return view('admin.products.create');
    }

    /**
     * Simpan produk baru beserta upload gambar.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_code' => ['required', 'string', 'max:50', 'unique:products,product_code'],
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'price' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'size' => ['required', 'string', 'max:100'],
            'material' => ['required', 'string', 'max:100'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_featured' => ['nullable', 'boolean'],
        ], [
            'product_code.required' => 'Kode produk wajib diisi.',
            'product_code.unique' => 'Kode produk sudah digunakan.',
            'name.required' => 'Nama produk wajib diisi.',
            'category.required' => 'Kategori produk wajib diisi.',
            'description.required' => 'Deskripsi produk wajib diisi.',
            'price.required' => 'Harga produk wajib diisi.',
            'price.integer' => 'Harga harus berupa angka bulat.',
            'price.min' => 'Harga tidak boleh kurang dari 0.',
            'stock.required' => 'Stok produk wajib diisi.',
            'stock.integer' => 'Stok harus berupa angka bulat.',
            'stock.min' => 'Stok tidak boleh kurang dari 0.',
            'size.required' => 'Ukuran produk wajib diisi.',
            'material.required' => 'Bahan produk wajib diisi.',
            'image.required' => 'Gambar produk wajib diunggah.',
            'image.image' => 'File yang diunggah harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $imageName = $this->uploadProductImage($request->file('image'), $validated['name']);

        Product::create([
            'product_code' => trim($validated['product_code']),
            'name' => trim($validated['name']),
            'category' => trim($validated['category']),
            'description' => $validated['description'],
            'price' => (int) $validated['price'],
            'stock' => (int) $validated['stock'],
            'size' => trim($validated['size']),
            'material' => trim($validated['material']),
            'image' => $imageName,
            'is_featured' => $request->boolean('is_featured'),
        ]);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    /**
     * Tampilkan form edit produk.
     */
    public function edit(Product $product): View
    {
        return view('admin.products.edit', compact('product'));
    }

    /**
     * Perbarui data produk dan ganti gambar bila ada file baru.
     */
    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'product_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('products', 'product_code')->ignore($product->id),
            ],
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'price' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'size' => ['required', 'string', 'max:100'],
            'material' => ['required', 'string', 'max:100'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_featured' => ['nullable', 'boolean'],
        ], [
            'product_code.required' => 'Kode produk wajib diisi.',
            'product_code.unique' => 'Kode produk sudah digunakan produk lain.',
            'name.required' => 'Nama produk wajib diisi.',
            'category.required' => 'Kategori produk wajib diisi.',
            'description.required' => 'Deskripsi produk wajib diisi.',
            'price.required' => 'Harga produk wajib diisi.',
            'price.integer' => 'Harga harus berupa angka bulat.',
            'price.min' => 'Harga tidak boleh kurang dari 0.',
            'stock.required' => 'Stok produk wajib diisi.',
            'stock.integer' => 'Stok harus berupa angka bulat.',
            'stock.min' => 'Stok tidak boleh kurang dari 0.',
            'size.required' => 'Ukuran produk wajib diisi.',
            'material.required' => 'Bahan produk wajib diisi.',
            'image.image' => 'File yang diunggah harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $imageName = $product->image;

        if ($request->hasFile('image')) {
            $newImageName = $this->uploadProductImage($request->file('image'), $validated['name']);
            $this->deleteProductImage($product->image);
            $imageName = $newImageName;
        }

        $product->update([
            'product_code' => trim($validated['product_code']),
            'name' => trim($validated['name']),
            'category' => trim($validated['category']),
            'description' => $validated['description'],
            'price' => (int) $validated['price'],
            'stock' => (int) $validated['stock'],
            'size' => trim($validated['size']),
            'material' => trim($validated['material']),
            'image' => $imageName,
            'is_featured' => $request->boolean('is_featured'),
        ]);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Data produk berhasil diperbarui.');
    }

    /**
     * Hapus produk beserta file gambarnya.
     */
    public function destroy(Product $product): RedirectResponse
    {
        $this->deleteProductImage($product->image);
        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    /**
     * Export laporan data produk ke PDF.
     */
    public function exportPdf(): Response|RedirectResponse
    {
        $products = Product::orderBy('id')->get();
        $printedAt = now()->format('d-m-Y H:i');

        if (!class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            return redirect()
                ->route('admin.products.index')
                ->with('error', 'Package DomPDF (barryvdh/laravel-dompdf) belum terinstal. Jalankan: composer require barryvdh/laravel-dompdf');
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.products.pdf', [
            'products' => $products,
            'printedAt' => $printedAt,
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-produk-butik-ceria-' . now()->format('Ymd_His') . '.pdf');
    }

    /**
     * Simpan file gambar baru ke public/images/products.
     */
    private function uploadProductImage($file, string $productName): string
    {
        $directory = public_path($this->imageFolder);

        if (!File::isDirectory($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        $extension = strtolower($file->getClientOriginalExtension());
        $slug = Str::slug($productName) ?: 'produk';
        $filename = $slug . '-' . time() . '-' . Str::random(5) . '.' . $extension;

        $file->move($directory, $filename);

        return $filename;
    }

    /**
     * Hapus file gambar lama jika ada di folder public/images/products.
     */
    private function deleteProductImage(?string $filename): void
    {
        if (empty($filename)) {
            return;
        }

        // Cegah traversal path; hanya ambil basename
        $safeName = basename($filename);
        $fullPath = public_path($this->imageFolder . DIRECTORY_SEPARATOR . $safeName);

        if (File::exists($fullPath) && File::isFile($fullPath)) {
            File::delete($fullPath);
        }
    }
}