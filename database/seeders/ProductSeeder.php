<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::pluck('id', 'slug');

        // [slug kategori, nama, harga (Rp), berat (gram), stok, deskripsi]
        $products = [
            ['power-tools', 'Bor Cordless 20V', 850000, 1700, 25, 'Bor tanpa kabel 20V dengan baterai lithium-ion, cocok untuk pekerjaan rumah dan bengkel.'],
            ['power-tools', 'Gerinda Tangan 4 Inci', 450000, 1800, 18, 'Gerinda tangan 4 inci untuk memotong dan menghaluskan logam.'],
            ['power-tools', 'Kompresor Angin 1 HP', 1850000, 15000, 6, 'Kompresor angin 1 HP untuk cat semprot dan pompa ban.'],
            ['hand-tools', 'Kunci Pas Set 12 Pcs', 185000, 1200, 40, 'Satu set kunci pas ukuran 8 sampai 24 mm dengan finishing krom.'],
            ['hand-tools', 'Tang Kombinasi 8 Inci', 65000, 350, 60, 'Tang kombinasi 8 inci dengan gagang berinsulasi.'],
            ['hand-tools', 'Obeng Set 6 Pcs', 55000, 400, 75, 'Set obeng plus dan minus enam ukuran dengan ujung magnetik.'],
            ['hand-tools', 'Palu Besi 500 Gram', 70000, 700, 30, 'Palu besi 500 gram dengan gagang anti selip.'],
            ['alat-ukur', 'Meteran 5 Meter', 25000, 200, 100, 'Meteran gulung 5 meter dengan pengunci.'],
            ['alat-ukur', 'Waterpass 60 cm', 85000, 600, 35, 'Waterpass aluminium 60 cm dengan tiga tabung level.'],
            ['alat-ukur', 'Jangka Sorong Digital', 120000, 150, 20, 'Jangka sorong digital dengan ketelitian 0,01 mm.'],
            ['aksesoris', 'Mata Bor Besi 8 mm', 15000, 50, 200, 'Mata bor HSS 8 mm untuk besi dan baja ringan.'],
            ['aksesoris', 'Mata Gerinda Potong 4 Inci', 12000, 40, 150, 'Mata gerinda potong 4 inci untuk besi dan stainless.'],
            ['keselamatan-kerja', 'Sarung Tangan Kerja', 30000, 120, 90, 'Sarung tangan kerja berlapis karet untuk genggaman kuat.'],
            ['keselamatan-kerja', 'Helm Safety', 45000, 350, 50, 'Helm proyek dengan tali pengatur ukuran.'],
            ['keselamatan-kerja', 'Kacamata Safety', 25000, 60, 80, 'Kacamata pelindung anti gores untuk pekerjaan bengkel.'],
        ];

        foreach ($products as [$categorySlug, $name, $price, $weight, $stock, $description]) {
            Product::firstOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'category_id' => $categories[$categorySlug],
                    'name' => $name,
                    'description' => $description,
                    'price' => $price,
                    'weight_gram' => $weight,
                    'stock' => $stock,
                ]
            );
        }
    }
}