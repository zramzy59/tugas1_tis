<?php

namespace Database\Seeders;

use App\Models\Product;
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
                'name'        => 'Laptop Pro 15"',
                'description' => 'Laptop performa tinggi dengan layar 15 inci, RAM 16GB, SSD 512GB.',
                'price'       => 15999000,
                'stock'       => 25,
                'category'    => 'Electronics',
                'is_active'   => true,
            ],
            [
                'name'        => 'Mechanical Keyboard RGB',
                'description' => 'Keyboard mekanikal dengan switch Cherry MX Red dan lampu RGB.',
                'price'       => 899000,
                'stock'       => 50,
                'category'    => 'Accessories',
                'is_active'   => true,
            ],
            [
                'name'        => 'Monitor 27" 4K',
                'description' => 'Monitor IPS 4K resolusi 3840x2160, refresh rate 144Hz.',
                'price'       => 6500000,
                'stock'       => 15,
                'category'    => 'Electronics',
                'is_active'   => true,
            ],
            [
                'name'        => 'Mouse Wireless',
                'description' => 'Mouse nirkabel ergonomis dengan baterai tahan lama hingga 18 bulan.',
                'price'       => 450000,
                'stock'       => 100,
                'category'    => 'Accessories',
                'is_active'   => true,
            ],
            [
                'name'        => 'Webcam Full HD',
                'description' => 'Webcam 1080p untuk video conference dan streaming.',
                'price'       => 650000,
                'stock'       => 0,
                'category'    => 'Electronics',
                'is_active'   => false,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        $this->command->info('✅ ' . count($products) . ' produk berhasil di-seed.');
    }
}
