<?php

namespace Database\Seeders;

use App\Models\User;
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
        // User::factory(10)->create();

       $this->call([
            UserSeeder::class,
            AddACLSeeder::class,
            AdminHomeSeeder::class,
            EsporteSeeder::class,   // quebra: admin_home sem as colunas mandante/placar/...
            CursoOficinaSeeder::class,
            EventosCalendarioExemploSeeder::class,
            FutebolCategoriasExemploSeeder::class,
            EsporteModalidadesExemploSeeder::class,
        ]);
    }
}
