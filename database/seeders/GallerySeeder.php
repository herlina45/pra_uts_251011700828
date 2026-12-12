<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $galleries = [
            [
                'title' => 'Koleksi Handuk Keluarga',
                'category' => 'Handuk',
                'caption' => 'Pilihan handuk lembut untuk kebutuhan harian di rumah.',
                'image' => 'koleksi-handuk.jpg',
            ],
            [
                'title' => 'Pilihan Selimut Hangat',
                'category' => 'Selimut',
                'caption' => 'Beragam ukuran dan bahan selimut untuk menemani waktu istirahat.',
                'image' => 'selimut-koleksi.jpg',
            ],
            [
                'title' => 'Nuansa Kamar dengan Sprei Ceria',
                'category' => 'Sprei',
                'caption' => 'Tampilan kamar tidur yang rapi dan nyaman dengan koleksi sprei.',
                'image' => 'sprei-galeri.jpg',
            ],
        ];

        foreach ($galleries as $gallery) {
            Gallery::firstOrCreate(
                ['title' => $gallery['title']],
                $gallery
            );
        }
    }
}