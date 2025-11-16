<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Shop;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Create Categories - Khusus Alat Kesehatan
        $categories = [
            ['name' => 'Alat Medis'],
            ['name' => 'Alat Terapi'],
            ['name' => 'Suplemen & Vitamin'],
            ['name' => 'Alat Kebersihan'],
            ['name' => 'Alat Monitoring'],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(['name' => $cat['name']], $cat);
        }

        // Create a medical equipment shop
        $shop = Shop::updateOrCreate(
            ['name' => 'MediCare Health Store'],
            [
                'user_id' => 1, // Admin user
                'description' => 'Toko Alat Kesehatan Terpercaya - Menyediakan berbagai alat kesehatan berkualitas untuk kebutuhan medis dan kesehatan keluarga Anda',
                'address' => 'Jl. Kesehatan No. 123, Jakarta Pusat 10110',
                'phone' => '021-5551234',
            ]
        );

        // Get categories
        $alatMedis = Category::where('name', 'Alat Medis')->first();
        $alatTerapi = Category::where('name', 'Alat Terapi')->first();
        $suplemen = Category::where('name', 'Suplemen & Vitamin')->first();
        $alatKebersihan = Category::where('name', 'Alat Kebersihan')->first();
        $alatMonitoring = Category::where('name', 'Alat Monitoring')->first();

        // Create Products - Khusus Alat Kesehatan
        $products = [
            // Alat Medis
            [
                'shop_id' => $shop->id,
                'category_id' => $alatMedis->id,
                'name' => 'Termometer Digital Infrared',
                'description' => 'Termometer non-contact dengan teknologi infrared, hasil akurat dalam 1 detik. Cocok untuk semua anggota keluarga.',
                'price' => 185000,
                'stock' => 150,
                'image_url' => 'https://images.unsplash.com/photo-1584515979956-d9f6e5d09982?w=500',
            ],
            [
                'shop_id' => $shop->id,
                'category_id' => $alatMonitoring->id,
                'name' => 'Tensimeter Digital Otomatis',
                'description' => 'Alat ukur tekanan darah otomatis dengan layar LCD besar, memory 2 pengguna, dan deteksi detak jantung tidak teratur.',
                'price' => 425000,
                'stock' => 80,
                'image_url' => 'https://images.unsplash.com/photo-1615461066841-6116e61058f4?w=500',
            ],
            [
                'shop_id' => $shop->id,
                'category_id' => $alatMonitoring->id,
                'name' => 'Pulse Oximeter Digital',
                'description' => 'Alat pengukur saturasi oksigen (SpO2) dan detak jantung, portabel dengan layar OLED, akurasi tinggi.',
                'price' => 165000,
                'stock' => 120,
                'image_url' => 'https://images.unsplash.com/photo-1631549916768-4119b2e5f926?w=500',
            ],
            [
                'shop_id' => $shop->id,
                'category_id' => $alatTerapi->id,
                'name' => 'Nebulizer Portable',
                'description' => 'Alat uap untuk terapi pernapasan, cocok untuk asma dan gangguan pernapasan lainnya. Suara sangat halus.',
                'price' => 385000,
                'stock' => 60,
                'image_url' => 'https://images.unsplash.com/photo-1603398938378-e54eab446dde?w=500',
            ],
            [
                'shop_id' => $shop->id,
                'category_id' => $alatKebersihan->id,
                'name' => 'Masker N95 (Box isi 20)',
                'description' => 'Masker pelindung standar N95 dengan 5 lapisan filter. Efektif melindungi dari virus, bakteri, dan polusi.',
                'price' => 125000,
                'stock' => 200,
                'image_url' => 'https://images.unsplash.com/photo-1603273092913-b8f2a38da75e?w=500',
            ],
            [
                'shop_id' => $shop->id,
                'category_id' => $alatMonitoring->id,
                'name' => 'Timbangan Badan Digital',
                'description' => 'Timbangan digital akurat hingga 0.1kg dengan layar LCD, kapasitas 180kg, auto on/off.',
                'price' => 145000,
                'stock' => 95,
                'image_url' => 'https://images.unsplash.com/photo-1591946614720-90a587da4a36?w=500',
            ],
            [
                'shop_id' => $shop->id,
                'category_id' => $alatMedis->id,
                'name' => 'Kotak P3K Lengkap',
                'description' => 'First aid kit lengkap berisi perban, plester, antiseptik, gunting medis, dan perlengkapan P3K lainnya.',
                'price' => 275000,
                'stock' => 110,
                'image_url' => 'https://images.unsplash.com/photo-1603398938418-b6d60c4c0f9e?w=500',
            ],
            [
                'shop_id' => $shop->id,
                'category_id' => $alatKebersihan->id,
                'name' => 'Hand Sanitizer 500ml (6 Botol)',
                'description' => 'Hand sanitizer gel dengan kandungan alkohol 70%, vitamin E, dan aloe vera. Membunuh 99.9% kuman.',
                'price' => 195000,
                'stock' => 180,
                'image_url' => 'https://images.unsplash.com/photo-1584744982491-665216d95f8b?w=500',
            ],
            [
                'shop_id' => $shop->id,
                'category_id' => $alatMonitoring->id,
                'name' => 'Alat Tes Gula Darah',
                'description' => 'Glucometer digital untuk monitoring gula darah mandiri. Termasuk 25 strip test dan lancet.',
                'price' => 295000,
                'stock' => 70,
                'image_url' => 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=500',
            ],
            [
                'shop_id' => $shop->id,
                'category_id' => $alatTerapi->id,
                'name' => 'Bantal Terapi Leher',
                'description' => 'Bantal memory foam ortopedis untuk mengurangi nyeri leher dan meningkatkan kualitas tidur.',
                'price' => 225000,
                'stock' => 85,
                'image_url' => 'https://images.unsplash.com/photo-1601526763368-e86ff2d29a9e?w=500',
            ],
            [
                'shop_id' => $shop->id,
                'category_id' => $alatTerapi->id,
                'name' => 'Alat Pijat Elektrik',
                'description' => 'Massager elektrik portabel dengan 6 mode pijat dan 9 tingkat intensitas, untuk leher, punggung, dan kaki.',
                'price' => 485000,
                'stock' => 50,
                'image_url' => 'https://images.unsplash.com/photo-1612528443702-f6741f70a049?w=500',
            ],
            [
                'shop_id' => $shop->id,
                'category_id' => $suplemen->id,
                'name' => 'Vitamin C 1000mg (100 Tablet)',
                'description' => 'Suplemen vitamin C dosis tinggi untuk meningkatkan daya tahan tubuh dan antioksidan.',
                'price' => 145000,
                'stock' => 250,
                'image_url' => 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=500',
            ],
            [
                'shop_id' => $shop->id,
                'category_id' => $alatMedis->id,
                'name' => 'Stetoskop Profesional',
                'description' => 'Stetoskop akustik dengan kualitas suara jernih, diafragma ganda, cocok untuk dokter dan perawat.',
                'price' => 350000,
                'stock' => 45,
                'image_url' => 'https://images.unsplash.com/photo-1584982751601-97dcc096659c?w=500',
            ],
            [
                'shop_id' => $shop->id,
                'category_id' => $alatKebersihan->id,
                'name' => 'Sarung Tangan Medis Latex (Box 100)',
                'description' => 'Sarung tangan latex berkualitas tinggi, tidak mudah robek, ambidextrous. 100 pcs per box.',
                'price' => 85000,
                'stock' => 300,
                'image_url' => 'https://images.unsplash.com/photo-1603398938990-14e1c6e5d1ba?w=500',
            ],
            [
                'shop_id' => $shop->id,
                'category_id' => $alatMedis->id,
                'name' => 'Plester Luka Steril (50 Strip)',
                'description' => 'Plester luka dengan bantalan anti-lengket, breathable, tersedia berbagai ukuran.',
                'price' => 45000,
                'stock' => 400,
                'image_url' => 'https://images.unsplash.com/photo-1603398938373-f47c39eb86cd?w=500',
            ],
            [
                'shop_id' => $shop->id,
                'category_id' => $suplemen->id,
                'name' => 'Multivitamin Keluarga (60 Tablet)',
                'description' => 'Multivitamin lengkap untuk seluruh keluarga. Mengandung vitamin A, B, C, D, E, dan mineral penting.',
                'price' => 175000,
                'stock' => 200,
                'image_url' => 'https://images.unsplash.com/photo-1550572017-4c5d14a88ab0?w=500',
            ],
            [
                'shop_id' => $shop->id,
                'category_id' => $suplemen->id,
                'name' => 'Omega-3 Fish Oil (100 Softgel)',
                'description' => 'Suplemen omega-3 dari minyak ikan laut dalam, baik untuk jantung dan otak.',
                'price' => 245000,
                'stock' => 150,
                'image_url' => 'https://images.unsplash.com/photo-1526947425960-945c6e72858f?w=500',
            ],
            [
                'shop_id' => $shop->id,
                'category_id' => $alatTerapi->id,
                'name' => 'Alat Terapi Panas Dingin',
                'description' => 'Kompres gel untuk terapi panas dan dingin, efektif mengurangi nyeri otot dan bengkak.',
                'price' => 95000,
                'stock' => 130,
                'image_url' => 'https://images.unsplash.com/photo-1587854692152-cbe660dbde88?w=500',
            ],
            [
                'shop_id' => $shop->id,
                'category_id' => $alatMonitoring->id,
                'name' => 'Alat Tes Kolesterol 3 in 1',
                'description' => 'Alat tes kolesterol, asam urat, dan gula darah dalam satu device. Termasuk 25 strip test.',
                'price' => 495000,
                'stock' => 55,
                'image_url' => 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=500',
            ],
            [
                'shop_id' => $shop->id,
                'category_id' => $alatKebersihan->id,
                'name' => 'Antiseptik Spray 250ml',
                'description' => 'Spray antiseptik untuk luka ringan, efektif membunuh kuman dan bakteri.',
                'price' => 65000,
                'stock' => 220,
                'image_url' => 'https://images.unsplash.com/photo-1585435557343-3b092031a831?w=500',
            ],
            [
                'shop_id' => $shop->id,
                'category_id' => $alatMedis->id,
                'name' => 'Gunting Medis Stainless',
                'description' => 'Gunting medis dari stainless steel berkualitas tinggi, tajam dan tahan karat.',
                'price' => 75000,
                'stock' => 160,
                'image_url' => 'https://images.unsplash.com/photo-1603398938166-dc7050fe4e1e?w=500',
            ],
            [
                'shop_id' => $shop->id,
                'category_id' => $suplemen->id,
                'name' => 'Kalsium + Vitamin D (90 Tablet)',
                'description' => 'Suplemen kalsium dengan vitamin D untuk kesehatan tulang dan gigi.',
                'price' => 135000,
                'stock' => 180,
                'image_url' => 'https://images.unsplash.com/photo-1607619662634-3ac55ec0e216?w=500',
            ],
            [
                'shop_id' => $shop->id,
                'category_id' => $alatTerapi->id,
                'name' => 'Korset Penyangga Punggung',
                'description' => 'Korset medis untuk menopang punggung, mengurangi nyeri pinggang, bahan elastis dan breathable.',
                'price' => 285000,
                'stock' => 70,
                'image_url' => 'https://images.unsplash.com/photo-1612528443702-f6741f70a049?w=500',
            ],
            [
                'shop_id' => $shop->id,
                'category_id' => $alatMedis->id,
                'name' => 'Perban Elastis 10cm x 4.5m',
                'description' => 'Perban elastis untuk membalut luka atau memberikan kompresi pada area cedera.',
                'price' => 55000,
                'stock' => 250,
                'image_url' => 'https://images.unsplash.com/photo-1603398938033-15e21c48e122?w=500',
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['name' => $product['name']],
                $product
            );
        }

        echo "✅ Created/Updated medical equipment categories, shop, and products successfully!\n";
        echo "📦 Total Products: " . Product::count() . "\n";
        echo "🏷️  Total Categories: " . Category::count() . "\n";
        echo "🏥 MediCare Health Store - Toko Alat Kesehatan Terpercaya\n";
    }
}
