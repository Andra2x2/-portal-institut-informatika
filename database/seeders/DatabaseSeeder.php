<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(DummyPortalSeeder::class);
        $this->call(AdminAccountSeeder::class);
    }
}
