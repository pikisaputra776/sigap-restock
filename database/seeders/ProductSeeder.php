<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $titles = [
            ['prefix' => 'MUT-WIB', 'name' => 'Al-Muttaqin', 'edition' => 'WIB'],
            ['prefix' => 'HAF-TT4', 'name' => 'Hafazan', 'edition' => 'Tahfiz Tajwid 4 Kode'],
            ['prefix' => 'HAF-PK', 'name' => 'Hafazan', 'edition' => 'Perkata'],
            ['prefix' => 'HAF-BG4', 'name' => 'Hafazan', 'edition' => 'Beginner 4 Kode'],
        ];
        $sizes = ['A4', 'A5'];
        $colors = ['Merah' => 'MRH', 'Biru' => 'BIR', 'Hitam' => 'HTM', 'Hijau' => 'HJU'];

        foreach ($titles as $title) {
            foreach ($sizes as $size) {
                foreach ($colors as $color => $colorCode) {
                    $code = $title['prefix'] . '-' . $size . '-' . $colorCode;
                    $product = Product::firstOrNew(['code' => $code]);
                    $product->fill([
                        'name' => $title['name'],
                        'edition' => $title['edition'],
                        'size' => $size,
                        'color' => $color,
                        'unit' => 'pcs',
                        'is_active' => true,
                    ]);
                    if (! $product->exists) {
                        $product->stock = 0;
                        $product->minimum_stock = 0;
                        $product->target_stock = 0;
                    }
                    $product->save();
                }
            }
        }
    }
}