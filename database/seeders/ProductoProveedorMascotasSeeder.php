<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProductoProveedorMascotasSeeder extends Seeder
{
    /**
     * Directorio de imágenes en la raíz del proyecto.
     */
    private string $directorioOrigen = 'mundo_mascota_imagenes_productos';

    /**
     * Directorio de imágenes en el almacenamiento público.
     */
    private string $directorioDestino = 'mundo_mascota_imagenes_productos';

    public function run(): void
    {
        DB::transaction(function () {
            $negocio = DB::table('negocios')
                ->where('nombre_comercial', 'Mundo Mascota')
                ->first();

            if (!$negocio) {
                throw new \RuntimeException(
                    'No se encontró el negocio Mundo Mascota.'
                );
            }

            /*
             * Categorías de productos.
             */
            $categorias = [
                'perros' => 'Alimentos para perros',
                'gatos' => 'Alimentos para gatos',
            ];

            $categoriaIds = [];

            foreach ($categorias as $key => $nombre) {
                DB::table('categorias')->updateOrInsert(
                    [
                        'negocio_id' => $negocio->id,
                        'nombre' => $nombre,
                    ],
                    [
                        'activa' => true,
                        'orden' => $key === 'perros' ? 1 : 2,
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );

                $categoriaIds[$key] = DB::table('categorias')
                    ->where('negocio_id', $negocio->id)
                    ->where('nombre', $nombre)
                    ->value('id');
            }

            /*
             * Catálogo de alimentos.
             * [Nombre del producto, Precio en Bs.]
             */
            $productos = [
                'perros' => [
                    ['Drago Adulto 20 kg', 160],
                    ['Drago Cachorro 20 kg', 170],
                    ['Dog Star Adulto 20 kg', 160],
                    ['Dog Star Cachorro 20 kg', 170],
                    ['Huesito Adulto 20 kg', 170],
                    ['Huesito Cachorro 20 kg', 180],
                    ['Sabueso Adulto 20 kg', 175],
                    ['Sabueso Cachorro 20 kg', 185],
                    ['Festín Adulto 20 kg', 200],
                    ['Especial Dog Adulto 20 kg', 260],
                    ['Raza Adulto 22 kg', 290],
                    ['Mican Adulto 21 kg', 260],
                    ['Mican Cachorro 21 kg', 270],
                    ['Cibau Medi Puppy 15 kg', 530],
                    ['Cibau Medium Adulto 15 kg', 490],
                    ['Cibau Mini Adulto 15 kg', 530],
                    ['Cibau Maxi Adulto 15 kg', 500],
                    ['Podium Adulto 23 kg', 360],
                    ['Podium Cachorro 23 kg', 380],
                    ['Primocao Adulto 20 kg', 420],
                    ['Primocao Cachorro 20 kg', 420],
                    ['Beny Adulto 25 kg', 280],
                    ['Beny Cachorro 25 kg', 370],
                    ['Japi Adulto 25 kg', 360],
                    ['Japi Cachorro 25 kg', 450],
                    ['Knino Adulto 20 kg', 230],
                    ['Knino Cachorro Raza Mediana 20 kg', 240],
                    ['Monello Adulto 25 kg', 490],
                    ['Monello Adulto Tradicional 25 kg', 490],
                    ['Monello Cachorro 25 kg', 550],
                    ['Escopet Adulto 20 kg', 490],
                    ['Escopet Cachorro 20 kg', 530],
                ],

                'gatos' => [
                    ['Micifuz 10 kg', 130],
                    ['Bigote Adulto 20 kg', 230],
                    ['Ktito Adulto 15 kg', 220],
                    ['Ktito Gatitos 15 kg', 220],
                    ['Podium Adulto 15 kg', 310],
                    ['Podium Gatitos 10 kg', 250],
                    ['Podium Castrado 10 kg', 280],
                    ['Japi Gato Adulto 25 kg', 380],
                    ['Monello Adulto 15 kg', 450],
                    ['Primogato Adulto 15 kg', 410],
                    ['Primogato Gatitos 15 kg', 410],
                    ['Primogato Gatito 10 kg', 290],
                    ['Primogato Castrado 15 kg', 405],
                    ['Beny Gato Adulto 25 kg', 405],
                    ['Chet Cat 25 kg', 600],
                    ['Matisse Castrado Salmón 7.5 kg', 400],
                    ['Matisse Castrado Pollo 7.5 kg', 400],
                    ['Matisse Castrado Salmón 15 kg', 550],
                    ['Gati 15 kg', 330],
                    ['Sabrocito Adulto 20 kg', 330],
                ],
            ];

            /*
             * Registrar productos e imágenes.
             */
            $contador = 0;

            foreach ($productos as $tipo => $items) {
                foreach ($items as [$nombre, $precio]) {
                    $contador++;

                    $imagen = $this->obtenerImagen($contador);

                    $descripcion = $tipo === 'perros'
                        ? 'Alimento balanceado para perros. Presentación según el nombre del producto.'
                        : 'Alimento balanceado para gatos. Presentación según el nombre del producto.';

                    DB::table('productos')->updateOrInsert(
                        [
                            'categoria_id' => $categoriaIds[$tipo],
                            'nombre' => $nombre,
                        ],
                        [
                            'descripcion' => $descripcion,
                            'imagen' => $imagen,
                            'precio' => $precio,
                            'updated_at' => now(),
                            'created_at' => now(),
                        ]
                    );
                }
            }

            if ($contador !== 52) {
                throw new \RuntimeException(
                    "Se esperaban 52 productos, pero se procesaron {$contador}."
                );
            }
        });

        $this->command?->info(
            'Catálogo Mundo Mascota registrado correctamente: 32 alimentos para perros y 20 para gatos.'
        );
    }

    /**
     * Busca y copia la imagen correspondiente al producto.
     */
    private function obtenerImagen(int $numero): string
    {
        $directorioOrigen = base_path($this->directorioOrigen);

        $patron = $directorioOrigen
            . DIRECTORY_SEPARATOR
            . sprintf('%02d_', $numero)
            . '*.jpg';

        $archivos = glob($patron);

        if (empty($archivos)) {
            throw new \RuntimeException(
                "No se encontró la imagen número {$numero} "
                . "en la carpeta {$this->directorioOrigen}."
            );
        }

        if (count($archivos) > 1) {
            throw new \RuntimeException(
                "Se encontraron varias imágenes para el producto número {$numero}."
            );
        }

        $archivoOrigen = $archivos[0];

        $nombreArchivo = basename($archivoOrigen);

        $rutaDestino = $this->directorioDestino
            . '/'
            . $nombreArchivo;

        $contenido = file_get_contents($archivoOrigen);

        if ($contenido === false) {
            throw new \RuntimeException(
                "No se pudo leer la imagen: {$nombreArchivo}."
            );
        }

        $guardado = Storage::disk('public')->put(
            $rutaDestino,
            $contenido
        );

        if (!$guardado) {
            throw new \RuntimeException(
                "No se pudo copiar la imagen: {$nombreArchivo}."
            );
        }

        return $rutaDestino;
    }
}
