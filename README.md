# Butik Ceria

Website company profile dan katalog produk untuk Butik Ceria, usaha yang menyediakan berbagai perlengkapan rumah tangga seperti handuk, selimut, dan sprei.

## Fitur

- Halaman Beranda
- Katalog produk
- Filter produk berdasarkan kategori
- Detail informasi produk
- Halaman Tentang Kami yang berisi visi dan misi
- Halaman Kontak
- Database produk dengan gambar masing-masing

## Teknologi

- Laravel
- PHP
- MySQL
- Bootstrap 5
- NPM

## Persyaratan

Pastikan perangkat sudah memiliki:
- PHP dengan versi yang sesuai dengan project
- Composer
- Node.js dan NPM
- MySQL melalui XAMPP atau aplikasi sejenis

## Cara Menjalankan Project

1. Clone repository:

   ```bash
   git clone URL_REPOSITORY
   ```

2. Masuk ke folder project:

   ```bash
   cd NAMA_FOLDER_PROJECT
   ```

3. Install dependency PHP:

   ```bash
   composer install
   ```

4. Buat file `.env` berdasarkan `.env.example`:

   ```bash
   cp .env.example .env
   ```

   Sesuaikan konfigurasi database di file `.env` dengan database MySQL lokal.

5. Generate application key:

   ```bash
   php artisan key:generate
   ```

6. Buat database MySQL dengan nama sesuai konfigurasi `.env`, kemudian jalankan migration:

   ```bash
   php artisan migrate
   ```

7. Isi data awal produk:

   ```bash
   php artisan db:seed --class=ProductSeeder
   ```

8. Install dependency frontend dan build asset:

   ```bash
   npm install
   npm run build
   ```

9. Jalankan server Laravel:

   ```bash
   php artisan serve
   ```

10. Buka alamat lokal yang ditampilkan di terminal pada browser.

## Catatan

- Pastikan konfigurasi database sudah benar sebelum menjalankan migration dan seeder.
- Jika database sudah berisi data, periksa isi seeder sebelum menjalankannya kembali agar tidak terjadi duplikasi.
- Gambar produk disimpan di folder `public/images/produk/`.
- File `.env` tidak boleh diunggah ke repository publik karena dapat berisi informasi sensitif.