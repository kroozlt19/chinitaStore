<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@chinitastore.com'],
            [
                'name' => 'Administradora Chinita',
                'password' => Hash::make('password'),
                'phone' => '+51 999 111 222',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        $admin->syncRoles(['admin']);

        $customer = User::updateOrCreate(
            ['email' => 'cliente@demo.com'],
            [
                'name' => 'Cliente Demo',
                'password' => Hash::make('password'),
                'phone' => '+51 988 777 666',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        $customer->syncRoles(['cliente']);
    }
}
