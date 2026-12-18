<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'demo@example.com'],
            [
                'name' => 'Utente Demo',
                'password' => bcrypt('password'),
            ]
        );

        $this->call(BookshelfSeeder::class);
        $this->call(CatalogImagesSeeder::class);
    }
}
