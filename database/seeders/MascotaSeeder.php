<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MascotasSeeder extends Seeder
{
    public function run(): void
    {
        $negocio = DB::table('negocios')
            ->where('nombre_comercial', 'Mundo Mascota')
            ->first();

        if ($negocio === null) {
            DB::table('negocios')->insert([
                'nombre_comercial' => 'Mundo Mascota',
                'eslogan' => 'Todo lo que tu mascota necesita',
                'logo' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->call([
            CategoriaMascotasSeeder::class,
            ProductoMascotasSeeder::class,
            PromocionMascotasSeeder::class,
        ]);

        $this->command->info('Catálogo Mundo Mascota generado correctamente.');
    }
}
