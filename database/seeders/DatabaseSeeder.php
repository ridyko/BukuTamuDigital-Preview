<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            SettingSeeder::class, // Harus jalan pertama — set domain dll
            UserSeeder::class,
            VisitorSeeder::class,
        ]);
    }
}
