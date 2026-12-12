<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // panggil seeder admin statis
        $this->call([
            AdminSeeder::class,
        ]);

        // OPTIONAL: bikin test member tanpa factory (karena tabel users kamu custom)
        User::updateOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test Member',
                'password' => Hash::make('member12345'),
                'role' => 'member',
                'is_active' => true,
            ]
        );
    }
}
