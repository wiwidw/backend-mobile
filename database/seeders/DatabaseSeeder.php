<?php

namespace Database\Seeders;

use App\Enums\FoodListingStatus;
use App\Enums\UserRole;
use App\Enums\VerificationStatus;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * DatabaseSeeder menyuntikkan data dummy yang cukup untuk menguji
 * seluruh endpoint API mobile (user).
 *
 * Data yang dibuat:
 * - 1 akun user demo (untuk login & test)
 * - 2 akun merchant demo
 * - 2 profil merchant terhubung ke akun merchant
 * - 3 kategori makanan
 * - 6 food listing (3 per merchant)
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            CategorySeeder::class,
            MerchantProfileSeeder::class,
            FoodListingSeeder::class,
        ]);
    }
}
