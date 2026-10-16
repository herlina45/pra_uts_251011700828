<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'product_code' => 'BC001',
                'name' => 'Handuk Anak',
                'category' => 'Handuk',
                'description' => 'Handuk anak dengan bahan lembut dan motif ceria, cocok digunakan sehari-hari.',
                'price' => 25000,
                'stock' => 20,
                'size' => '50 x 100 cm',
                'material' => 'Katun',
                'image' => 'handuk-anak.jpg',
                'is_featured' => false,
            ],
            [
                'product_code' => 'BC002',
                'name' => 'Handuk Pantai',
                'category' => 'Handuk',
                'description' => 'Handuk berukuran besar yang nyaman digunakan saat berenang atau berlibur ke pantai.',
                'price' => 45000,
                'stock' => 15,
                'size' => '70 x 140 cm',
                'material' => 'Microfiber',
                'image' => 'handuk-pantai.jpg',
                'is_featured' => true,
            ],
            [
                'product_code' => 'BC003',
                'name' => 'Handuk Premium',
                'category' => 'Handuk',
                'description' => 'Handuk premium dengan tekstur lembut dan daya serap yang baik untuk kebutuhan sehari-hari.',
                'price' => 55000,
                'stock' => 18,
                'size' => '70 x 140 cm',
                'material' => 'Katun Premium',
                'image' => 'handuk-premium.jpg',
                'is_featured' => true,
            ],
            [
                'product_code' => 'BC004',
                'name' => 'Handuk Kimono',
                'category' => 'Handuk',
                'description' => 'Handuk model kimono yang praktis dan nyaman digunakan setelah mandi atau saat bersantai.',
                'price' => 75000,
                'stock' => 12,
                'size' => 'All Size',
                'material' => 'Katun',
                'image' => 'handuk-kimono.jpg',
                'is_featured' => true,
            ],
            [
                'product_code' => 'BC005',
                'name' => 'Selimut Anak',
                'category' => 'Selimut',
                'description' => 'Selimut anak dengan motif menarik dan bahan lembut untuk menemani waktu istirahat.',
                'price' => 50000,
                'stock' => 20,
                'size' => '100 x 140 cm',
                'material' => 'Polyester',
                'image' => 'selimut-anak.jpg',
                'is_featured' => false,
            ],
            [
                'product_code' => 'BC006',
                'name' => 'Selimut Bulu',
                'category' => 'Selimut',
                'description' => 'Selimut berbulu yang terasa lembut dan hangat, cocok digunakan saat cuaca dingin.',
                'price' => 95000,
                'stock' => 15,
                'size' => '150 x 200 cm',
                'material' => 'Polyester Fleece',
                'image' => 'selimut-bulu.jpg',
                'is_featured' => true,
            ],
            [
                'product_code' => 'BC007',
                'name' => 'Selimut Hotel',
                'category' => 'Selimut',
                'description' => 'Selimut bergaya hotel dengan tampilan sederhana dan nyaman untuk melengkapi tempat tidur.',
                'price' => 120000,
                'stock' => 10,
                'size' => '180 x 200 cm',
                'material' => 'Polyester',
                'image' => 'selimut-hotel.jpg',
                'is_featured' => false,
            ],
            [
                'product_code' => 'BC008',
                'name' => 'Sprei Bunga',
                'category' => 'Sprei',
                'description' => 'Sprei bermotif bunga yang memberikan kesan segar dan mempercantik tampilan kamar tidur.',
                'price' => 110000,
                'stock' => 14,
                'size' => '160 x 200 cm',
                'material' => 'Microfiber',
                'image' => 'sprei-bunga.jpe',
                'is_featured' => true,
            ],
            [
                'product_code' => 'BC009',
                'name' => 'Sprei Hotel',
                'category' => 'Sprei',
                'description' => 'Sprei dengan desain sederhana dan rapi untuk menciptakan suasana kamar seperti hotel.',
                'price' => 150000,
                'stock' => 10,
                'size' => '180 x 200 cm',
                'material' => 'Katun Polycotton',
                'image' => 'sprei-hotel.png',
                'is_featured' => false,
            ],
            [
                'product_code' => 'BC010',
                'name' => 'Sprei Polos',
                'category' => 'Sprei',
                'description' => 'Sprei polos dengan tampilan minimalis yang mudah dipadukan dengan berbagai dekorasi kamar.',
                'price' => 100000,
                'stock' => 16,
                'size' => '160 x 200 cm',
                'material' => 'Microfiber',
                'image' => 'sprei-polos.jpe',
                'is_featured' => false,
            ],
        ];

        foreach ($products as $product) {
            \App\Models\Product::create($product);
        }
    }
}
