<?php

namespace Database\Seeders;

use App\Enums\FoodListingStatus;
use App\Models\Category;
use App\Models\FoodListing;
use App\Models\MerchantProfile;
use Illuminate\Database\Seeder;

/**
 * FoodListingSeeder membuat menu-menu dummy sesuai yang terlihat di UI:
 * - Chocolate Croissant (Amanda Bakery)
 * - Spaghetti Bolognaise (Sorak Sorai Restaurant)
 * + beberapa listing tambahan untuk testing filter kategori.
 *
 * Semua listing dibuat dengan status 'available' supaya langsung
 * muncul di endpoint GET /api/v1/food-listings.
 */
class FoodListingSeeder extends Seeder
{
    public function run(): void
    {
        $amandaBakery  = MerchantProfile::whereHas('user', fn ($query) => $query->where('email', 'merchant1@ecoeats.test'))->first();
        $sorakSorai    = MerchantProfile::whereHas('user', fn ($query) => $query->where('email', 'merchant2@ecoeats.test'))->first();

        $categoryRoti  = Category::where('name', 'Roti & Kue')->first();
        $categoryNasi  = Category::where('name', 'Nasi')->first();
        $categoryMie   = Category::where('name', 'Mie')->first();
        $categorySnack = Category::where('name', 'Snack')->first();

        if (! $amandaBakery || ! $sorakSorai) {
            $this->command->warn('MerchantProfileSeeder belum dijalankan. Lewati FoodListingSeeder.');
            return;
        }

        $foodListings = [
            // Amanda Bakery
            [
                'merchant_id'    => $amandaBakery->id,
                'category_id'    => $categoryRoti?->id,
                'name'           => 'Chocolate Croissant',
                'description'    => 'Croissant dengan isian coklat leleh dan taburan almond slice. Sisa produksi hari ini.',
                'original_price' => 25000,
                'discount_price' => 15000,
                'stock'          => 10,
                'pickup_start'   => '17:00:00',
                'pickup_end'     => '21:00:00',
                'status'         => FoodListingStatus::AVAILABLE->value,
            ],
            [
                'merchant_id'    => $amandaBakery->id,
                'category_id'    => $categoryRoti?->id,
                'name'           => 'Roti Tawar Gandum',
                'description'    => 'Roti tawar gandum whole wheat, cocok untuk sarapan. Dipanggang segar setiap hari.',
                'original_price' => 20000,
                'discount_price' => 12000,
                'stock'          => 5,
                'pickup_start'   => '16:00:00',
                'pickup_end'     => '20:00:00',
                'status'         => FoodListingStatus::AVAILABLE->value,
            ],
            [
                'merchant_id'    => $amandaBakery->id,
                'category_id'    => $categorySnack?->id,
                'name'           => 'Kue Sus Vla Vanilla',
                'description'    => 'Kue sus dengan vla vanilla creamy di dalamnya. Sisa dari display toko.',
                'original_price' => 18000,
                'discount_price' => 10000,
                'stock'          => 8,
                'pickup_start'   => '15:00:00',
                'pickup_end'     => '19:00:00',
                'status'         => FoodListingStatus::AVAILABLE->value,
            ],

            // Sorak Sorai Restaurant
            [
                'merchant_id'    => $sorakSorai->id,
                'category_id'    => $categoryMie?->id,
                'name'           => 'Spaghetti Bolognaise',
                'description'    => 'Spaghetti dengan saus tomat segar dan potongan ayam cincang dan jamur.',
                'original_price' => 45000,
                'discount_price' => 25000,
                'stock'          => 5,
                'pickup_start'   => '17:00:00',
                'pickup_end'     => '21:00:00',
                'status'         => FoodListingStatus::AVAILABLE->value,
            ],
            [
                'merchant_id'    => $sorakSorai->id,
                'category_id'    => $categoryNasi?->id,
                'name'           => 'Nasi Goreng Spesial',
                'description'    => 'Nasi goreng dengan telur, ayam suwir, dan kerupuk udang. Porsi jumbo.',
                'original_price' => 35000,
                'discount_price' => 20000,
                'stock'          => 7,
                'pickup_start'   => '18:00:00',
                'pickup_end'     => '22:00:00',
                'status'         => FoodListingStatus::AVAILABLE->value,
            ],
            [
                'merchant_id'    => $sorakSorai->id,
                'category_id'    => $categoryNasi?->id,
                'name'           => 'Nasi Kuning Komplit',
                'description'    => 'Nasi kuning dengan ayam goreng, tempe orek, dan sambal. Sisa dari event catering.',
                'original_price' => 30000,
                'discount_price' => 18000,
                'stock'          => 4,
                'pickup_start'   => '16:30:00',
                'pickup_end'     => '20:30:00',
                'status'         => FoodListingStatus::AVAILABLE->value,
            ],
        ];

        foreach ($foodListings as $listingData) {
            FoodListing::firstOrCreate(
                [
                    'merchant_id' => $listingData['merchant_id'],
                    'name'        => $listingData['name'],
                ],
                $listingData
            );
        }
    }
}
