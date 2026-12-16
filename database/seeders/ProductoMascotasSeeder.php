<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class ProductoMascotasSeeder extends Seeder
{
    public function run(): void
    {
        $negocioId = DB::table('negocios')
            ->where('nombre_comercial', 'Mundo Mascota')
            ->value('id');

        if ($negocioId === null) {
            throw new RuntimeException('No existe el negocio Mundo Mascota.');
        }

        $categorias = Categoria::query()
            ->where('negocio_id', $negocioId)
            ->pluck('id', 'nombre');

        $productos = [
            // =====================================================
            // ALIMENTOS PARA PERROS
            // =====================================================

            [
                'categoria' => 'Alimentos para perros',
                'nombre' => 'Dog Chow Adultos Medianos y Grandes',
                'precio' => 285.00,
                'descripcion' => 'Marca: Purina Dog Chow.
Tipo de mascota: Perro adulto mediano y grande.
Presentación: Bolsa de 15 kg.
Ingredientes: Maíz, harina de carne y hueso, harina de subproductos de pollo, arroz, grasas animales, pulpa de remolacha, vitaminas y minerales.
Descripción: Alimento balanceado completo para el mantenimiento diario de perros adultos de razas medianas y grandes.',
            ],
            [
                'categoria' => 'Alimentos para perros',
                'nombre' => 'Dog Chow Cachorros',
                'precio' => 295.00,
                'descripcion' => 'Marca: Purina Dog Chow.
Tipo de mascota: Perro cachorro.
Presentación: Bolsa de 15 kg.
Ingredientes: Cereales, harina de pollo, harina de subproductos de pollo, arroz, grasas animales, vitaminas, calcio y fósforo.
Descripción: Alimento balanceado formulado para acompañar el crecimiento y desarrollo de cachorros.',
            ],
            [
                'categoria' => 'Alimentos para perros',
                'nombre' => 'Pedigree Adulto Carne y Vegetales',
                'precio' => 265.00,
                'descripcion' => 'Marca: Pedigree.
Tipo de mascota: Perro adulto.
Presentación: Bolsa de 15 kg.
Ingredientes: Cereales, harina de carne, subproductos animales, vegetales, grasas, vitaminas y minerales.
Descripción: Alimento completo para perros adultos con sabor a carne y vegetales.',
            ],
            [
                'categoria' => 'Alimentos para perros',
                'nombre' => 'Royal Canin Mini Adult',
                'precio' => 390.00,
                'descripcion' => 'Marca: Royal Canin.
Tipo de mascota: Perro pequeño adulto.
Presentación: Bolsa de 3 kg.
Ingredientes: Proteínas de ave deshidratadas, arroz, maíz, grasas animales, fibras vegetales, aceite de pescado y vitaminas.
Descripción: Alimento especializado para perros adultos de razas pequeñas.',
            ],
            [
                'categoria' => 'Alimentos para perros',
                'nombre' => 'Royal Canin Maxi Adult',
                'precio' => 560.00,
                'descripcion' => 'Marca: Royal Canin.
Tipo de mascota: Perro grande adulto.
Presentación: Bolsa de 15 kg.
Ingredientes: Proteínas de ave deshidratadas, arroz, maíz, grasas animales, fibras vegetales, aceite de pescado y minerales.
Descripción: Nutrición completa para perros adultos de razas grandes.',
            ],
            [
                'categoria' => 'Alimentos para perros',
                'nombre' => 'Pro Plan Adult Complete',
                'precio' => 485.00,
                'descripcion' => 'Marca: Purina Pro Plan.
Tipo de mascota: Perro adulto.
Presentación: Bolsa de 15 kg.
Ingredientes: Pollo, arroz, harina de pollo, maíz, grasas animales, aceite de pescado, vitaminas y minerales.
Descripción: Alimento balanceado premium para perros adultos.',
            ],
            [
                'categoria' => 'Alimentos para perros',
                'nombre' => 'Dogui Adultos',
                'precio' => 175.00,
                'descripcion' => 'Marca: Dogui.
Tipo de mascota: Perro adulto.
Presentación: Bolsa de 15 kg.
Ingredientes: Cereales, harinas de origen animal, grasas, fibras, vitaminas y minerales.
Descripción: Alimento económico para la alimentación cotidiana de perros adultos.',
            ],
            [
                'categoria' => 'Alimentos para perros',
                'nombre' => 'Monello Adulto',
                'precio' => 320.00,
                'descripcion' => 'Marca: Monello.
Tipo de mascota: Perro adulto.
Presentación: Bolsa de 15 kg.
Ingredientes: Harina de vísceras de aves, cereales, arroz, grasas animales, pulpa de remolacha, vitaminas y minerales.
Descripción: Alimento completo para el mantenimiento nutricional de perros adultos.',
            ],
            [
                'categoria' => 'Alimentos para perros',
                'nombre' => 'Excellent Adulto',
                'precio' => 310.00,
                'descripcion' => 'Marca: Excellent.
Tipo de mascota: Perro adulto.
Presentación: Bolsa de 15 kg.
Ingredientes: Proteínas de pollo, maíz, arroz, grasas animales, fibras vegetales, vitaminas y minerales.
Descripción: Alimento balanceado para perros adultos de diferentes tamaños.',
            ],
            [
                'categoria' => 'Alimentos para perros',
                'nombre' => 'Eukanuba Adult Small Breed',
                'precio' => 430.00,
                'descripcion' => 'Marca: Eukanuba.
Tipo de mascota: Perro pequeño adulto.
Presentación: Bolsa de 7,5 kg.
Ingredientes: Pollo, harina de pollo, maíz, trigo, grasas animales, pulpa de remolacha, aceite de pescado y vitaminas.
Descripción: Alimento especializado para perros adultos de razas pequeñas.',
            ],

            // =====================================================
            // ALIMENTOS PARA GATOS
            // =====================================================

            [
                'categoria' => 'Alimentos para gatos',
                'nombre' => 'Whiskas Adulto Pescado',
                'precio' => 185.00,
                'descripcion' => 'Marca: Whiskas.
Tipo de mascota: Gato adulto.
Presentación: Bolsa de 10 kg.
Ingredientes: Cereales, harina de pescado, harinas de origen animal, grasas, taurina, vitaminas y minerales.
Descripción: Alimento seco completo para gatos adultos con sabor a pescado.',
            ],
            [
                'categoria' => 'Alimentos para gatos',
                'nombre' => 'Whiskas Gatitos',
                'precio' => 195.00,
                'descripcion' => 'Marca: Whiskas.
Tipo de mascota: Gato cachorro.
Presentación: Bolsa de 10 kg.
Ingredientes: Cereales, harina de pollo, harina de pescado, grasas animales, taurina, calcio, vitaminas y minerales.
Descripción: Alimento balanceado para gatitos en etapa de crecimiento.',
            ],
            [
                'categoria' => 'Alimentos para gatos',
                'nombre' => 'Cat Chow Adultos',
                'precio' => 205.00,
                'descripcion' => 'Marca: Purina Cat Chow.
Tipo de mascota: Gato adulto.
Presentación: Bolsa de 10 kg.
Ingredientes: Cereales, harina de pollo, harina de pescado, grasas animales, fibras vegetales, taurina y vitaminas.
Descripción: Alimento completo para la nutrición diaria de gatos adultos.',
            ],
            [
                'categoria' => 'Alimentos para gatos',
                'nombre' => 'Royal Canin Fit 32',
                'precio' => 390.00,
                'descripcion' => 'Marca: Royal Canin.
Tipo de mascota: Gato adulto.
Presentación: Bolsa de 4 kg.
Ingredientes: Proteínas de ave deshidratadas, arroz, maíz, grasas animales, fibras vegetales, aceite de pescado y minerales.
Descripción: Alimento para gatos adultos con actividad moderada.',
            ],
            [
                'categoria' => 'Alimentos para gatos',
                'nombre' => 'Royal Canin Kitten',
                'precio' => 410.00,
                'descripcion' => 'Marca: Royal Canin.
Tipo de mascota: Gato cachorro.
Presentación: Bolsa de 4 kg.
Ingredientes: Proteínas de ave deshidratadas, arroz, grasas animales, maíz, proteínas vegetales, aceite de pescado y vitaminas.
Descripción: Alimento para gatitos en crecimiento.',
            ],
            [
                'categoria' => 'Alimentos para gatos',
                'nombre' => 'Pro Plan Adult Gato',
                'precio' => 350.00,
                'descripcion' => 'Marca: Purina Pro Plan.
Tipo de mascota: Gato adulto.
Presentación: Bolsa de 3 kg.
Ingredientes: Pollo, harina de pollo, arroz, maíz, grasas animales, harina de pescado, taurina y vitaminas.
Descripción: Alimento premium completo para gatos adultos.',
            ],
            [
                'categoria' => 'Alimentos para gatos',
                'nombre' => 'Excellent Gato Adulto',
                'precio' => 235.00,
                'descripcion' => 'Marca: Excellent.
Tipo de mascota: Gato adulto.
Presentación: Bolsa de 10 kg.
Ingredientes: Harina de pollo, cereales, harina de pescado, grasas animales, taurina, vitaminas y minerales.
Descripción: Alimento seco para el mantenimiento nutricional de gatos adultos.',
            ],
            [
                'categoria' => 'Alimentos para gatos',
                'nombre' => 'Monello Gatos Adultos',
                'precio' => 250.00,
                'descripcion' => 'Marca: Monello.
Tipo de mascota: Gato adulto.
Presentación: Bolsa de 10 kg.
Ingredientes: Harina de vísceras de aves, cereales, harina de pescado, grasas animales, taurina, vitaminas y minerales.
Descripción: Alimento completo para gatos adultos.',
            ],
            [
                'categoria' => 'Alimentos para gatos',
                'nombre' => 'Cat Chow Esterilizados',
                'precio' => 225.00,
                'descripcion' => 'Marca: Purina Cat Chow.
Tipo de mascota: Gato adulto esterilizado.
Presentación: Bolsa de 8 kg.
Ingredientes: Cereales, harina de pollo, harina de pescado, fibras vegetales, grasas, taurina, vitaminas y minerales.
Descripción: Alimento formulado para ayudar al mantenimiento del peso de gatos esterilizados.',
            ],
            [
                'categoria' => 'Alimentos para gatos',
                'nombre' => 'Royal Canin Indoor 27',
                'precio' => 420.00,
                'descripcion' => 'Marca: Royal Canin.
Tipo de mascota: Gato adulto de interior.
Presentación: Bolsa de 4 kg.
Ingredientes: Proteínas de ave deshidratadas, arroz, maíz, grasas animales, fibras vegetales, aceite de pescado y minerales.
Descripción: Alimento para gatos adultos que viven principalmente dentro del hogar.',
            ],

            // =====================================================
            // SNACKS Y PREMIOS
            // =====================================================

            [
                'categoria' => 'Snacks y premios',
                'nombre' => 'Pedigree Dentastix',
                'precio' => 48.00,
                'descripcion' => 'Marca: Pedigree.
Tipo de mascota: Perro adulto.
Presentación: Paquete de 7 unidades.
Ingredientes: Cereales, almidones, proteínas vegetales, minerales y aditivos tecnológicos.
Descripción: Snack masticable para complementar la higiene oral del perro.',
            ],
            [
                'categoria' => 'Snacks y premios',
                'nombre' => 'Galletas para Perros Dog Chow',
                'precio' => 35.00,
                'descripcion' => 'Marca: Purina Dog Chow.
Tipo de mascota: Perro adulto.
Presentación: Paquete de 500 g.
Ingredientes: Cereales, harinas de origen animal, grasas, vitaminas y minerales.
Descripción: Galletas para premiar y complementar la alimentación del perro.',
            ],
            [
                'categoria' => 'Snacks y premios',
                'nombre' => 'Churu para Gatos Atún',
                'precio' => 65.00,
                'descripcion' => 'Marca: Inaba.
Tipo de mascota: Gato adulto.
Presentación: Paquete de 4 tubos.
Ingredientes: Atún, agua, tapioca, extracto de pescado y taurina.
Descripción: Premio húmedo cremoso para gatos.',
            ],

            // =====================================================
            // ACCESORIOS PARA PERROS
            // =====================================================

            [
                'categoria' => 'Accesorios para perros',
                'nombre' => 'Collar Ajustable para Perro',
                'precio' => 45.00,
                'descripcion' => 'Marca: Genérico.
Tipo de mascota: Perro.
Presentación: Unidad.
Material: Nylon resistente con hebilla plástica.
Descripción: Collar ajustable para perros pequeños y medianos.',
            ],
            [
                'categoria' => 'Accesorios para perros',
                'nombre' => 'Correa de Nylon para Perro',
                'precio' => 55.00,
                'descripcion' => 'Marca: Genérico.
Tipo de mascota: Perro.
Presentación: Unidad de 1,5 metros.
Material: Nylon reforzado y mosquetón metálico.
Descripción: Correa resistente para paseos y control de mascotas.',
            ],
            [
                'categoria' => 'Accesorios para perros',
                'nombre' => 'Arnés Ajustable para Perro',
                'precio' => 85.00,
                'descripcion' => 'Marca: Genérico.
Tipo de mascota: Perro pequeño y mediano.
Presentación: Unidad.
Material: Nylon acolchado y hebillas ajustables.
Descripción: Arnés ergonómico para paseos.',
            ],
            [
                'categoria' => 'Accesorios para perros',
                'nombre' => 'Plato de Acero Inoxidable',
                'precio' => 40.00,
                'descripcion' => 'Marca: Genérico.
Tipo de mascota: Perro.
Presentación: Unidad de 700 ml.
Material: Acero inoxidable.
Descripción: Recipiente lavable para alimentos y agua.',
            ],
            [
                'categoria' => 'Accesorios para perros',
                'nombre' => 'Comedero Doble para Perro',
                'precio' => 75.00,
                'descripcion' => 'Marca: Genérico.
Tipo de mascota: Perro.
Presentación: Unidad.
Material: Plástico resistente con dos recipientes.
Descripción: Comedero doble para servir alimento y agua.',
            ],
            [
                'categoria' => 'Accesorios para perros',
                'nombre' => 'Bozal Ajustable para Perro',
                'precio' => 60.00,
                'descripcion' => 'Marca: Genérico.
Tipo de mascota: Perro.
Presentación: Unidad.
Material: Nylon y malla transpirable.
Descripción: Accesorio de control para paseos y visitas veterinarias. Debe permitir el jadeo adecuado.',
            ],

            // =====================================================
            // ACCESORIOS PARA GATOS
            // =====================================================

            [
                'categoria' => 'Accesorios para gatos',
                'nombre' => 'Collar con Cascabel para Gato',
                'precio' => 30.00,
                'descripcion' => 'Marca: Genérico.
Tipo de mascota: Gato.
Presentación: Unidad.
Material: Nylon ajustable con cascabel.
Descripción: Collar ligero y ajustable para gatos.',
            ],
            [
                'categoria' => 'Accesorios para gatos',
                'nombre' => 'Arenero Sanitario para Gato',
                'precio' => 120.00,
                'descripcion' => 'Marca: Genérico.
Tipo de mascota: Gato.
Presentación: Unidad.
Material: Plástico resistente.
Descripción: Bandeja sanitaria para gatos de fácil limpieza.',
            ],
            [
                'categoria' => 'Accesorios para gatos',
                'nombre' => 'Pala para Arena Sanitaria',
                'precio' => 18.00,
                'descripcion' => 'Marca: Genérico.
Tipo de mascota: Gato.
Presentación: Unidad.
Material: Plástico.
Descripción: Pala para retirar residuos de la arena sanitaria.',
            ],
            [
                'categoria' => 'Accesorios para gatos',
                'nombre' => 'Rascador para Gatos',
                'precio' => 150.00,
                'descripcion' => 'Marca: Genérico.
Tipo de mascota: Gato.
Presentación: Unidad.
Material: Cartón corrugado y sisal.
Descripción: Accesorio para que el gato pueda rascar y ejercitar sus uñas.',
            ],
            [
                'categoria' => 'Accesorios para gatos',
                'nombre' => 'Fuente de Agua para Gatos',
                'precio' => 210.00,
                'descripcion' => 'Marca: Genérico.
Tipo de mascota: Gato.
Presentación: Unidad de 2 litros.
Material: Plástico con bomba eléctrica.
Descripción: Fuente de circulación de agua para incentivar el consumo de agua.',
            ],

            // =====================================================
            // HIGIENE Y CUIDADO
            // =====================================================

            [
                'categoria' => 'Higiene y cuidado',
                'nombre' => 'Shampoo para Perros',
                'precio' => 55.00,
                'descripcion' => 'Marca: Genérico.
Tipo de mascota: Perro.
Presentación: Frasco de 500 ml.
Ingredientes: Base limpiadora suave, acondicionadores y fragancia.
Descripción: Shampoo para la higiene y limpieza del pelaje canino.',
            ],
            [
                'categoria' => 'Higiene y cuidado',
                'nombre' => 'Arena Sanitaria para Gatos',
                'precio' => 65.00,
                'descripcion' => 'Marca: Genérico.
Tipo de mascota: Gato.
Presentación: Bolsa de 5 kg.
Ingredientes: Bentonita natural.
Descripción: Arena aglomerante para bandejas sanitarias de gatos.',
            ],
            [
                'categoria' => 'Higiene y cuidado',
                'nombre' => 'Toallitas Húmedas para Mascotas',
                'precio' => 35.00,
                'descripcion' => 'Marca: Genérico.
Tipo de mascota: Perro y gato.
Presentación: Paquete de 50 unidades.
Ingredientes: Agua purificada, agentes limpiadores suaves y humectantes.
Descripción: Toallitas para limpieza externa de patas y pelaje.',
            ],

            // =====================================================
            // CAMAS Y TRANSPORTADORAS
            // =====================================================

            [
                'categoria' => 'Camas y transportadoras',
                'nombre' => 'Cama Acolchada para Perro',
                'precio' => 180.00,
                'descripcion' => 'Marca: Genérico.
Tipo de mascota: Perro pequeño y mediano.
Presentación: Unidad.
Material: Tela y relleno de fibra sintética.
Descripción: Cama acolchada para el descanso de mascotas.',
            ],
            [
                'categoria' => 'Camas y transportadoras',
                'nombre' => 'Transportadora para Gatos',
                'precio' => 220.00,
                'descripcion' => 'Marca: Genérico.
Tipo de mascota: Gato.
Presentación: Unidad.
Material: Plástico resistente con puerta metálica.
Descripción: Transportadora para viajes y visitas veterinarias.',
            ],

            // =====================================================
            // JUGUETES PARA MASCOTAS
            // =====================================================

            [
                'categoria' => 'Juguetes para mascotas',
                'nombre' => 'Pelota de Goma para Perro',
                'precio' => 25.00,
                'descripcion' => 'Marca: Genérico.
Tipo de mascota: Perro.
Presentación: Unidad.
Material: Goma resistente.
Descripción: Juguete para actividades recreativas y ejercicio.',
            ],
            [
                'categoria' => 'Juguetes para mascotas',
                'nombre' => 'Ratón de Juguete para Gato',
                'precio' => 15.00,
                'descripcion' => 'Marca: Genérico.
Tipo de mascota: Gato.
Presentación: Unidad.
Material: Tela sintética y relleno.
Descripción: Juguete pequeño para estimular el instinto de juego del gato.',
            ],
            [
                'categoria' => 'Juguetes para mascotas',
                'nombre' => 'Cuerda Mordedora para Perro',
                'precio' => 35.00,
                'descripcion' => 'Marca: Genérico.
Tipo de mascota: Perro.
Presentación: Unidad.
Material: Algodón trenzado.
Descripción: Juguete para juegos interactivos y entretenimiento.',
            ],
            [
                'categoria' => 'Juguetes para mascotas',
                'nombre' => 'Varita con Plumas para Gato',
                'precio' => 22.00,
                'descripcion' => 'Marca: Genérico.
Tipo de mascota: Gato.
Presentación: Unidad.
Material: Plástico, cuerda y plumas sintéticas.
Descripción: Juguete interactivo para estimular la actividad física del gato.',
            ],
        ];

        // Imágenes disponibles en la carpeta imagenes_productos_mascotas.
        // Para esta demostración se reutilizan imágenes visualmente similares
        // cuando no existe una fotografía específica para cada producto.
        $imagenes = [
            // Alimentos para perros
            'Dog Chow Adultos Medianos y Grandes' => 'dog-chow-adultos.jpg',
            'Dog Chow Cachorros' => 'dog-chow-adultos.jpg',
            'Pedigree Adulto Carne y Vegetales' => 'pedigree-adulto.jpg',
            'Royal Canin Mini Adult' => 'royal-canin-mini-adult.jpg',
            'Royal Canin Maxi Adult' => 'royal-canin-mini-adult.jpg',
            'Pro Plan Adult Complete' => 'pro-plan-adulto.jpg',
            'Dogui Adultos' => 'dog-chow-adultos.jpg',
            'Monello Adulto' => 'pro-plan-adulto.jpg',
            'Excellent Adulto' => 'pedigree-adulto.jpg',
            'Eukanuba Adult Small Breed' => 'pro-plan-adulto.jpg',

            // Alimentos para gatos
            'Whiskas Adulto Pescado' => 'whiskas-adulto.jpg',
            'Whiskas Gatitos' => 'whiskas-sobre-pollo.jpg',
            'Cat Chow Adultos' => 'friskies-adulto.jpg',
            'Royal Canin Fit 32' => 'royal-canin-indoor.jpg',
            'Royal Canin Kitten' => 'royal-canin-indoor.jpg',
            'Pro Plan Adult Gato' => 'purina-one-gato.jpg',
            'Excellent Gato Adulto' => 'purina-one-gato.jpg',
            'Monello Gatos Adultos' => 'friskies-adulto.jpg',
            'Cat Chow Esterilizados' => 'friskies-adulto.jpg',
            'Royal Canin Indoor 27' => 'royal-canin-indoor.jpg',

            // Snacks y premios
            'Pedigree Dentastix' => 'dentastix.jpg',
            'Galletas para Perros Dog Chow' => 'milk-bone-biscuits.jpg',
            'Churu para Gatos Atún' => 'felix-snacks.jpg',

            // Accesorios para perros
            'Collar Ajustable para Perro' => 'collar-azul.jpg',
            'Correa de Nylon para Perro' => 'correa-retractil.jpg',
            'Arnés Ajustable para Perro' => 'arnes.jpg',
            'Plato de Acero Inoxidable' => 'collar-azul.jpg',
            'Comedero Doble para Perro' => 'collar-azul.jpg',
            'Bozal Ajustable para Perro' => 'arnes.jpg',

            // Accesorios para gatos
            'Collar con Cascabel para Gato' => 'collar-azul.jpg',
            'Arenero Sanitario para Gato' => 'transportadora.jpg',
            'Pala para Arena Sanitaria' => 'transportadora.jpg',
            'Rascador para Gatos' => 'juguete-cuerda.jpg',
            'Fuente de Agua para Gatos' => 'transportadora.jpg',

            // Higiene y cuidado
            'Shampoo para Perros' => 'pedigree-adulto.jpg',
            'Arena Sanitaria para Gatos' => 'transportadora.jpg',
            'Toallitas Húmedas para Mascotas' => 'whiskas-sobre-pollo.jpg',

            // Camas y transportadoras
            'Cama Acolchada para Perro' => 'cama-mascota.jpg',
            'Transportadora para Gatos' => 'transportadora.jpg',

            // Juguetes para mascotas
            'Pelota de Goma para Perro' => 'juguete-cuerda.jpg',
            'Ratón de Juguete para Gato' => 'felix-snacks.jpg',
            'Cuerda Mordedora para Perro' => 'juguete-cuerda.jpg',
            'Varita con Plumas para Gato' => 'felix-snacks.jpg',
        ];

        $registrados = 0;

        foreach ($productos as $producto) {
            $categoriaId = $categorias->get($producto['categoria']);

            if ($categoriaId === null) {
                throw new RuntimeException(
                    "No existe la categoría: {$producto['categoria']}"
                );
            }

            $datos = [
                'descripcion' => $producto['descripcion'],
                'precio' => $producto['precio'],
            ];

            // Copia la imagen a storage/app/public/productos y guarda
            // una ruta relativa compatible con el disco público de Laravel.
            $nombreImagen = $imagenes[$producto['nombre']] ?? null;

            if ($nombreImagen !== null) {
                $rutaOrigen = base_path('imagenes_productos_mascotas/' . $nombreImagen);

                if (is_file($rutaOrigen)) {
                    Storage::disk('public')->put(
                        'productos/' . $nombreImagen,
                        file_get_contents($rutaOrigen)
                    );

                    $datos['imagen'] = 'productos/' . $nombreImagen;
                } else {
                    $this->command->warn(
                        "No se encontró la imagen {$nombreImagen} para {$producto['nombre']}."
                    );
                }
            }

            Producto::updateOrCreate(
                [
                    'categoria_id' => $categoriaId,
                    'nombre' => $producto['nombre'],
                ],
                $datos
            );

            $registrados++;
        }

        $this->command->info(
            "{$registrados} productos registrados correctamente."
        );
    }
}
