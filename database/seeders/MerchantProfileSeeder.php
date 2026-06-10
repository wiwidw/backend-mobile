<?php

namespace Database\Seeders;

use App\Enums\VerificationStatus;
use App\Models\MerchantProfile;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * MerchantProfileSeeder membuat profil merchant untuk akun merchant yang sudah ada.
 * Koordinat mengacu pada lokasi Solo/Surakarta (sesuai UI: "Jl. Honggowongso, Laweyan, Solo").
 * Status verification_status di-set 'approved' supaya food listing mereka muncul di API.
 */
class MerchantProfileSeeder extends Seeder
{
    public function run(): void
    {
        $merchantProfiles = [
            [
                'email'            => 'merchant1@ecoeats.test',
                'business_name'    => 'Amanda Bakery',
                'business_address' => 'Jl. Honggowongso No. 76 A, Laweyan, Solo',
                'latitude'         => -7.5691,
                'longitude'        => 110.8046,
                'verification_status' => VerificationStatus::APPROVED->value,
                'verified_at'      => now(),
            ],
            [
                'email'            => 'merchant2@ecoeats.test',
                'business_name'    => 'Sorak Sorai Restaurant',
                'business_address' => 'Jl. Slamet Riyadi No. 120, Laweyan, Solo',
                'latitude'         => -7.5705,
                'longitude'        => 110.8123,
                'verification_status' => VerificationStatus::APPROVED->value,
                'verified_at'      => now(),
            ],
        ];

        foreach ($merchantProfiles as $profileData) {
            $merchantUser = User::where('email', $profileData['email'])->first();

            if (! $merchantUser) {
                continue;
            }

            MerchantProfile::firstOrCreate(
                ['user_id' => $merchantUser->id],
                [
                    'business_name'       => $profileData['business_name'],
                    'business_address'    => $profileData['business_address'],
                    'latitude'            => $profileData['latitude'],
                    'longitude'           => $profileData['longitude'],
                    'verification_status' => $profileData['verification_status'],
                    'verified_at'         => $profileData['verified_at'],
                ]
            );
        }
    }
}
