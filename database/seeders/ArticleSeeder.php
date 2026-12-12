<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $articles = [
            [
                'title' => 'Tips Merawat Handuk Katun Agar Tetap Lembut dan Awet',
                'slug' => 'tips-merawat-handuk-katun-agar-tetap-lembut-dan-awet',
                'excerpt' => 'Langkah sederhana mencuci dan mengeringkan handuk katun agar daya serapnya tetap optimal dan serat kainnya tidak cepat kasar.',
                'content' => "Handuk berbahan katun dikenal nyaman di kulit dan memiliki daya serap yang baik jika dirawat dengan cara yang tepat.\n\nBeberapa kebiasaan yang bisa diterapkan di rumah antara lain:\n1. Pisahkan pencucian handuk dari pakaian yang memiliki resleting atau kaitan tajam agar serat benang tidak mudah tertarik.\n2. Gunakan deterjen secukupnya dan hindari penggunaan pemutih berlebih untuk menjaga warna tetap cerah.\n3. Jemur handuk di tempat yang memiliki sirkulasi udara baik hingga benar-benar kering sebelum disimpan agar tidak mudah bau apek.",
                'image' => 'handuk-putih.jpg',
                'status' => 'published',
                'published_at' => now()->subDays(3),
            ],
            [
                'title' => 'Memilih Bahan Sprei yang Nyaman untuk Tidur Lebih Nyenyak',
                'slug' => 'memilih-bahan-sprei-yang-nyaman-untuk-tidur-lebih-nyenyak',
                'excerpt' => 'Panduan singkat membedakan karakter sprei katun polycotton dan microfiber sesuai kebutuhan suhu kamar sehari-hari.',
                'content' => "Kualitas tidur sangat dipengaruhi oleh kenyamanan perlengkapan tempat tidur yang digunakan setiap malam.\n\nDi Butik Ceria tersedia beberapa pilihan bahan sprei seperti katun polycotton dan microfiber. Bahan microfiber terasa ringan, halus, dan mudah dirawat, sementara katun polycotton memberikan keseimbangan antara sirkulasi udara dan kerapian tampilan kamar tidur.",
                'image' => null,
                'status' => 'published',
                'published_at' => now()->subDay(),
            ],
            [
                'title' => 'Rencana Koleksi Selimut Motif Musim Hujan',
                'slug' => 'rencana-koleksi-selimut-motif-musim-hujan',
                'excerpt' => 'Draf catatan persiapan pilihan selimut hangat untuk melengkapi kebutuhan keluarga saat cuaca dingin.',
                'content' => "Catatan draf untuk rencana penambahan variasi selimut hangat seperti selimut bulu dan selimut anak dengan motif yang lebih beragam.\n\nPerlu pengecekan stok dan foto katalog sebelum dipublikasikan ke halaman pengunjung.",
                'image' => null,
                'status' => 'draft',
                'published_at' => null,
            ],
        ];

        foreach ($articles as $article) {
            Article::updateOrCreate(
                ['slug' => $article['slug']],
                $article
            );
        }
    }
}