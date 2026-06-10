<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * UserSeeder membuat akun-akun demo:
 * - 1 user biasa (pembeli) untuk testing login di Postman
 * - 2 merchant (pemilik toko) sebagai pemilik food listing
 * - 1 admin
 *
 * Kredensial login user demo:
 *   email    : user@ecoeats.test
 *   password : password123
 */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        $demoAccounts = [
            [
                'name'          => 'Budi Santoso',
                'email'         => 'user@ecoeats.test',
                'username'      => 'budi_santoso',
                'phone'         => '081234567890',
                'password_hash' => Hash::make('password123'),
                'role'          => UserRole::USER->value,
            ],
            [
                'name'          => 'Amanda Bakery',
                'email'         => 'merchant1@ecoeats.test',
                'username'      => 'amanda_bakery',
                'phone'         => '081234567891',
                'password_hash' => Hash::make('password123'),
                'role'          => UserRole::MERCHANT->value,
            ],
            [
                'name'          => 'Sorak Sorai Restaurant',
                'email'         => 'merchant2@ecoeats.test',
                'username'      => 'sorak_sorai',
                'phone'         => '081234567892',
                'password_hash' => Hash::make('password123'),
                'role'          => UserRole::MERCHANT->value,
            ],
            [
                'name'          => 'Admin EcoEats',
                'email'         => 'admin@ecoeats.test',
                'username'      => 'admin_ecoeats',
                'phone'         => '081234567893',
                'password_hash' => Hash::make('password123'),
                'role'          => UserRole::ADMIN->value,
            ],
        ];

        foreach ($demoAccounts as $accountData) {
            User::firstOrCreate(
                ['email' => $accountData['email']],
                $accountData
            );
        }
    }
}
