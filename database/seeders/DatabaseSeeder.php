<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Nur für die lokale Entwicklung: ein Admin zum Ausprobieren.
        User::factory()->admin()->create([
            'username' => 'Admin',
            'email' => 'admin@example.com',
        ]);
    }
}
