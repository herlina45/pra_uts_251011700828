<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminCompanyProfileController extends Controller
{
    private string $logoFolder = 'images/company';

    /**
     * Tampilkan profil utama Butik Ceria.
     */
    public function index(): View
    {
        $profile = CompanyProfile::orderBy('id')->first();

        return view('admin.company-profile.index', compact('profile'));
    }

    /**
     * Tampilkan form buat profil utama jika belum ada.
     */
    public function create(): View|RedirectResponse
    {
        $existingProfile = CompanyProfile::orderBy('id')->first();

        if ($existingProfile) {
            return redirect()
                ->route('admin.company-profile.edit', $existingProfile)
                ->with('error', 'Profil utama Butik Ceria sudah ada. Silakan perbarui data yang tersedia.');
        }

        return view('admin.company-profile.create');
    }

    /**
     * Simpan profil utama Butik Ceria.
     */
    public function store(Request $request): RedirectResponse
    {
        $existingProfile = CompanyProfile::orderBy('id')->first();

        if ($existingProfile) {
            return redirect()
                ->route('admin.company-profile.edit', $existingProfile)
                ->with('error', 'Profil utama Butik Ceria sudah ada. Silakan perbarui data yang tersedia.');
        }

        $validated = $this->validateProfile($request);
        $logoName = null;

        if ($request->hasFile('logo')) {
            $logoName = $this->uploadLogo($request->file('logo'), $validated['company_name']);
        }

        CompanyProfile::create([
            'company_name' => trim($validated['company_name']),
            'tagline' => !empty($validated['tagline']) ? trim($validated['tagline']) : null,
            'about' => trim($validated['about']),
            'vision' => !empty($validated['vision']) ? trim($validated['vision']) : null,
            'mission' => !empty($validated['mission']) ? trim($validated['mission']) : null,
            'address' => !empty($validated['address']) ? trim($validated['address']) : null,
            'phone' => !empty($validated['phone']) ? trim($validated['phone']) : null,
            'email' => !empty($validated['email']) ? trim($validated['email']) : null,
            'whatsapp' => !empty($validated['whatsapp']) ? trim($validated['whatsapp']) : null,
            'instagram' => !empty($validated['instagram']) ? trim($validated['instagram']) : null,
            'logo' => $logoName,
        ]);

        return redirect()
            ->route('admin.company-profile.index')
            ->with('success', 'Profil perusahaan berhasil disimpan.');
    }

    /**
     * Tampilkan form edit profil utama Butik Ceria.
     */
    public function edit(CompanyProfile $companyProfile): View
    {
        return view('admin.company-profile.edit', ['profile' => $companyProfile]);
    }

    /**
     * Perbarui profil utama Butik Ceria dan ganti logo bila diunggah.
     */
    public function update(Request $request, CompanyProfile $companyProfile): RedirectResponse
    {
        $validated = $this->validateProfile($request);
        $logoName = $companyProfile->logo;

        if ($request->hasFile('logo')) {
            $newLogoName = $this->uploadLogo($request->file('logo'), $validated['company_name']);
            $this->deleteLogo($companyProfile->logo);
            $logoName = $newLogoName;
        }

        $companyProfile->update([
            'company_name' => trim($validated['company_name']),
            'tagline' => !empty($validated['tagline']) ? trim($validated['tagline']) : null,
            'about' => trim($validated['about']),
            'vision' => !empty($validated['vision']) ? trim($validated['vision']) : null,
            'mission' => !empty($validated['mission']) ? trim($validated['mission']) : null,
            'address' => !empty($validated['address']) ? trim($validated['address']) : null,
            'phone' => !empty($validated['phone']) ? trim($validated['phone']) : null,
            'email' => !empty($validated['email']) ? trim($validated['email']) : null,
            'whatsapp' => !empty($validated['whatsapp']) ? trim($validated['whatsapp']) : null,
            'instagram' => !empty($validated['instagram']) ? trim($validated['instagram']) : null,
            'logo' => $logoName,
        ]);

        return redirect()
            ->route('admin.company-profile.index')
            ->with('success', 'Profil perusahaan berhasil diperbarui.');
    }

    /**
     * Hapus profil perusahaan beserta file logonya jika ada.
     */
    public function destroy(CompanyProfile $companyProfile): RedirectResponse
    {
        $this->deleteLogo($companyProfile->logo);
        $companyProfile->delete();

        return redirect()
            ->route('admin.company-profile.index')
            ->with('success', 'Profil perusahaan berhasil dihapus.');
    }

    /**
     * Aturan validasi form profil perusahaan.
     */
    private function validateProfile(Request $request): array
    {
        return $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'about' => ['required', 'string'],
            'vision' => ['nullable', 'string'],
            'mission' => ['nullable', 'string'],
            'address' => ['nullable', 'string'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'whatsapp' => ['nullable', 'string', 'max:50'],
            'instagram' => ['nullable', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'company_name.required' => 'Nama perusahaan wajib diisi.',
            'company_name.max' => 'Nama perusahaan maksimal 255 karakter.',
            'tagline.max' => 'Tagline maksimal 255 karakter.',
            'about.required' => 'Deskripsi tentang perusahaan wajib diisi.',
            'phone.max' => 'Nomor telepon maksimal 50 karakter.',
            'email.email' => 'Format email perusahaan tidak valid.',
            'email.max' => 'Email maksimal 255 karakter.',
            'whatsapp.max' => 'Nomor WhatsApp maksimal 50 karakter.',
            'instagram.max' => 'Akun Instagram maksimal 255 karakter.',
            'logo.image' => 'File logo harus berupa gambar.',
            'logo.mimes' => 'Format logo harus JPG, JPEG, PNG, atau WEBP.',
            'logo.max' => 'Ukuran logo maksimal 2 MB.',
        ]);
    }

    /**
     * Simpan file logo baru ke public/images/company.
     */
    private function uploadLogo($file, string $companyName): string
    {
        $directory = public_path($this->logoFolder);

        if (!File::isDirectory($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        $extension = strtolower($file->getClientOriginalExtension());
        $slug = Str::slug($companyName) ?: 'logo-perusahaan';
        $filename = $slug . '-' . time() . '-' . Str::random(5) . '.' . $extension;

        $file->move($directory, $filename);

        return $filename;
    }

    /**
     * Hapus file logo lama jika ada.
     */
    private function deleteLogo(?string $filename): void
    {
        if (empty($filename)) {
            return;
        }

        $safeName = basename($filename);
        $fullPath = public_path($this->logoFolder . DIRECTORY_SEPARATOR . $safeName);

        if (File::exists($fullPath) && File::isFile($fullPath)) {
            File::delete($fullPath);
        }
    }
}