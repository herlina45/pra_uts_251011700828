<?php

namespace Database\Seeders;

use App\Models\CompanyProfile;
use Illuminate\Database\Seeder;

class CompanyProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            'company_name' => 'Butik Ceria',
            'tagline' => 'Handuk, selimut, dan sprei yang nyaman untuk melengkapi hari-hari di rumah.',
            'about' => 'Butik Ceria adalah usaha yang menyediakan perlengkapan rumah tangga berupa handuk, selimut, dan sprei.',
            'vision' => 'Menjadi usaha perlengkapan rumah tangga yang terpercaya dengan menyediakan produk berkualitas, nyaman digunakan, dan sesuai dengan kebutuhan pelanggan.',
            'mission' => "1. Menyediakan handuk, selimut, dan sprei dengan kualitas yang baik dan pilihan yang beragam.\n2. Memberikan pelayanan yang ramah serta membantu pelanggan menemukan produk yang sesuai dengan kebutuhannya.\n3. Menawarkan produk dengan harga yang wajar dan mampu bersaing.",
            'address' => 'Jl. Melati No. 15, Tangerang Selatan, Banten',
            'phone' => '0812-3456-7890',
            'email' => 'butikceria@example.com',
            'whatsapp' => '0812-3456-7890',
            'instagram' => '@butikceria',
            'logo' => 'logo.jpg',
        ];

        $existing = CompanyProfile::orderBy('id')->first();

        if ($existing) {
            $existing->update($data);
        } else {
            CompanyProfile::create($data);
        }
    }
}