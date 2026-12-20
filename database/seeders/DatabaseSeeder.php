<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed only sample village content ([CONTOH]).
     * No default admin/editor account is created for security.
     */
    public function run(): void
    {
        $this->call([
            SampleDataSeeder::class,
        ]);
    }
}
