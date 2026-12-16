<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class CategoriaMascotasSeeder extends Seeder
{
    public function run(): void
    {
        $negocioId = DB::table('negocios')
            ->where('nombre_comercial', 'Mundo Mascota')
            ->value('id');

        if ($negocioId === null) {
            throw new RuntimeException(
                'No existe el negocio Mundo Mascota. Ejecuta primero el seeder del negocio.'
            );
        }

        $categorias = [
            ['nombre' => 'Alimentos para perros', 'orden' => 1],
            ['nombre' => 'Alimentos para gatos', 'orden' => 2],
            ['nombre' => 'Snacks y premios', 'orden' => 3],
            ['nombre' => 'Accesorios para perros', 'orden' => 4],
            ['nombre' => 'Accesorios para gatos', 'orden' => 5],
            ['nombre' => 'Higiene y cuidado', 'orden' => 6],
            ['nombre' => 'Camas y transportadoras', 'orden' => 7],
            ['nombre' => 'Juguetes para mascotas', 'orden' => 8],
        ];

        foreach ($categorias as $categoria) {
            Categoria::updateOrCreate(
                [
                    'negocio_id' => $negocioId,
                    'nombre' => $categoria['nombre'],
                ],
                [
                    'activa' => true,
                    'orden' => $categoria['orden'],
                ]
            );
        }

        $this->command->info('Categorías de mascotas registradas correctamente.');
    }
}
