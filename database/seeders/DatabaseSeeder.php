<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** Akun admin tidak di-seed; buat dengan `php artisan admin:create`. */
    public function run(): void
    {
        $this->call(PortfolioSeeder::class);
    }
}
