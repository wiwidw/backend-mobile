<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

/**
 * CategorySeeder membuat kategori-kategori yang tampil di halaman dashboard UI:
 * SEMUA, NASI, ROTI, MIE (sesuai UI design yang sudah ada).
 */
class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categoryNames = [
            'Nasi',
            'Roti & Kue',
            'Mie',
            'Minuman',
            'Snack',
        ];

        foreach ($categoryNames as $categoryName) {
            Category::firstOrCreate(
                ['name' => $categoryName]
            );
        }
    }
}
