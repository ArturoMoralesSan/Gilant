<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RolesAndPermissionsSeeder::class,
            MenuSeeder::class,
            UserSeeder::class,

            // Contenido del sitio de Grupo Gilant (idempotentes).
            GilantPortfolioSeeder::class,
            GilantFaqSeeder::class,
        ]);
    }
}
