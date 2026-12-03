<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            [
                'name' => 'Roti Senja Bakery',
                'email' => 'merchant@replate.test',
                'role' => User::ROLE_MERCHANT,
                'address' => 'Jl. Melati No. 12, Bandung',
                'phone' => '081200000001',
            ],
            [
                'name' => 'Warung Kenyang',
                'email' => 'merchant2@replate.test',
                'role' => User::ROLE_MERCHANT,
                'address' => 'Jl. Kenanga No. 5, Bandung',
                'phone' => '081200000002',
            ],
            [
                'name' => 'Customer Demo',
                'email' => 'customer@replate.test',
                'role' => User::ROLE_CUSTOMER,
                'address' => null,
                'phone' => null,
            ],
            [
                'name' => 'Customer Demo 2',
                'email' => 'customer2@replate.test',
                'role' => User::ROLE_CUSTOMER,
                'address' => null,
                'phone' => null,
            ],
        ];

        // role, address, dan phone sengaja tidak ada di #[Fillable] pada model
        // User, jadi seeder memakai unguarded() untuk melewati aturan itu.
        // Ini hanya dipakai di seeder, tidak pernah di controller.
        User::unguarded(function () use ($accounts) {
            foreach ($accounts as $account) {
                User::updateOrCreate(
                    ['email' => $account['email']],
                    $account + [
                        'password' => 'password',
                        'email_verified_at' => now(),
                    ],
                );
            }
        });
    }
}