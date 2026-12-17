@props(['exception' => null])

@php
    $codigo = method_exists($exception, 'getStatusCode') ? (int) $exception->getStatusCode() : 500;

    $catalogo = [
        400 => ['titulo' => 'Solicitud no válida', 'mensaje' => 'No pudimos entender los datos enviados. Revisa el formulario e inténtalo de nuevo.'],
        401 => ['titulo' => 'Inicio de sesión requerido', 'mensaje' => 'Necesitas iniciar sesión para continuar.'],
        402 => ['titulo' => 'Pago requerido', 'mensaje' => 'Esta acción requiere una suscripción o pago vigente. Comunícate con el administrador.'],
        403 => ['titulo' => 'Acceso denegado', 'mensaje' => 'No tienes permiso para realizar esta acción. Si crees que es un error, comunícate con el administrador.'],
        404 => ['titulo' => 'Página no encontrada', 'mensaje' => 'La página o el recurso que buscas no existe o fue movido.'],
        419 => ['titulo' => 'Sesión caducada', 'mensaje' => 'Tu sesión de seguridad expiró. Recarga la página y vuelve a intentarlo.'],
        429 => ['titulo' => 'Demasiadas solicitudes', 'mensaje' => 'Has realizado demasiados intentos. Espera un momento y vuelve a intentarlo.'],
        500 => ['titulo' => 'Error del servidor', 'mensaje' => 'Ocurrió un problema inesperado. Ya fuimos notificados; inténtalo de nuevo en unos minutos.'],
        503 => ['titulo' => 'Servicio no disponible', 'mensaje' => 'El servicio está en mantenimiento o no está disponible temporalmente. Vuelve a intentarlo más tarde.'],
    ];

    $detalle = $catalogo[$codigo] ?? ($codigo >= 500
        ? ['titulo' => 'No pudimos atender tu solicitud', 'mensaje' => 'Hay un problema temporal con el servidor. Vuelve a intentarlo en unos minutos.']
        : ['titulo' => 'No pudimos completar la solicitud', 'mensaje' => 'La solicitud no se pudo procesar. Revisa lo intentado o vuelve a la pantalla principal.']);

    // Los errores 5xx nunca deben filtrar mensajes internos (rutas, SQL, etc.).
    // En producción tampoco se muestra el mensaje original de errores 4xx.
    if ($codigo < 500 && config('app.debug')) {
        $mensajePersonalizado = method_exists($exception, 'getMessage') ? trim($exception->getMessage()) : '';

        $mensajesGenericos = [
            'This action is unauthorized.',
            'Unauthenticated.',
            'Forbidden',
            'Forbidden.',
            'Not Found',
            'Bad Request',
            'Unauthorized',
            'Payment Required',
            'Too Many Requests',
            'Internal Server Error',
            'Service Unavailable',
        ];

        if ($mensajePersonalizado !== '' && ! in_array($mensajePersonalizado, $mensajesGenericos, true)) {
            $detalle['mensaje'] = $mensajePersonalizado;
        }
    }

    $esRecarga = $codigo === 419;
    $iniciarSesion = auth()->guest() && in_array($codigo, [401, 403], true);

    $accion = match (true) {
        $esRecarga => ['etiqueta' => 'Recargar página', 'url' => null],
        $iniciarSesion => ['etiqueta' => 'Iniciar sesión', 'url' => route('login')],
        default => ['etiqueta' => 'Volver a ventas', 'url' => route('ventas.index')],
    };
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('components.meta-social')
    <link rel="icon" type="image/svg+xml" href="{{ $faviconUrl }}">
    <title>{{ $detalle['titulo'] }} · {{ config('app.name') }}</title>
    <script>
        (function () {
            const stored = localStorage.getItem('theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (stored === 'dark' || (!stored && prefersDark)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
    <style>
        :root {
            color-scheme: light;
            --fondo: #f5f5f4;
            --panel: #ffffff;
            --texto: #1c1917;
            --suave: #57534e;
            --borde: #e7e5e4;
            --acento: #b45309;
            --acento-claro: #fef3c7;
            --acento-texto: #92400e;
        }

        html.dark {
            color-scheme: dark;
            --fondo: #1c1917;
            --panel: #292524;
            --texto: #f5f5f4;
            --suave: #a8a29e;
            --borde: #44403c;
            --acento: #fbbf24;
            --acento-claro: #78350f;
            --acento-texto: #fcd34d;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100dvh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            background: var(--fondo);
            color: var(--texto);
            font-family: ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif;
        }

        main { width: 100%; max-width: 32rem; }

        .marca {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .75rem;
            margin-bottom: 1.5rem;
            font-weight: 600;
        }

        .icono {
            width: 2.5rem;
            height: 2.5rem;
            display: grid;
            place-items: center;
            border-radius: .75rem;
            background: var(--acento-claro);
            color: var(--acento-texto);
        }

        .tarjeta {
            background: var(--panel);
            border: 1px solid var(--borde);
            border-radius: 1rem;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 12px 32px rgba(0, 0, 0, .06);
        }

        .codigo {
            font-size: 3.5rem;
            font-weight: 800;
            line-height: 1;
            letter-spacing: -.05em;
            color: var(--acento-texto);
        }

        h1 { margin: .875rem 0 .5rem; font-size: 1.5rem; }

        p {
            margin: 0 auto 1.75rem;
            max-width: 26rem;
            color: var(--suave);
            line-height: 1.6;
        }

        .accion {
            display: inline-block;
            border: 0;
            border-radius: .75rem;
            padding: .75rem 1.25rem;
            background: var(--acento);
            color: #1c1917;
            font: inherit;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .accion:hover { filter: brightness(1.08); }

        footer {
            margin-top: 1.5rem;
            text-align: center;
            font-size: .75rem;
            color: var(--suave);
        }

        footer a { color: inherit; text-underline-offset: 4px; }
    </style>
</head>
<body>
    <main>
        <div class="marca">
            <span class="icono" aria-hidden="true">
                <svg width="24" height="24" viewBox="144 84 1012 1056" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M 385,98 L 356,115 L 338,131 L 320,155 L 298,199 L 277,222 L 262,232 L 241,241 L 165,255 L 152,264 L 147,272 L 144,286 L 146,316 L 156,353 L 172,382 L 196,408 L 224,426 L 251,436 L 282,441 L 332,442 L 347,453 L 354,474 L 352,530 L 352,819 L 346,932 L 336,1033 L 331,1044 L 308,1050 L 293,1057 L 272,1075 L 260,1097 L 260,1121 L 271,1134 L 289,1139 L 466,1139 L 484,1133 L 493,1124 L 497,1112 L 530,888 L 533,886 L 559,914 L 601,946 L 642,970 L 648,994 L 660,1019 L 679,1043 L 651,1047 L 631,1054 L 616,1063 L 602,1077 L 594,1091 L 591,1102 L 592,1118 L 601,1131 L 610,1136 L 624,1139 L 849,1139 L 878,1132 L 906,1115 L 931,1086 L 945,1054 L 952,1008 L 998,991 L 1027,976 L 1052,959 L 1090,924 L 1122,880 L 1143,833 L 1150,807 L 1155,774 L 1155,739 L 1152,715 L 1136,661 L 1111,618 L 1093,596 L 1074,578 L 1058,566 L 1031,551 L 1007,543 L 997,545 L 1018,589 L 1031,636 L 1035,671 L 1032,728 L 1023,769 L 1003,818 L 978,857 L 942,893 L 928,839 L 912,799 L 893,764 L 866,726 L 828,687 L 784,652 L 668,578 L 622,544 L 601,522 L 583,495 L 569,462 L 560,422 L 534,414 L 500,393 L 476,368 L 461,344 L 451,314 L 450,295 L 454,284 L 458,287 L 466,326 L 478,350 L 504,380 L 521,392 L 550,406 L 580,412 L 611,409 L 629,396 L 635,378 L 632,245 L 621,199 L 600,159 L 591,147 L 557,116 L 527,99 L 502,90 L 470,84 L 441,84 L 411,89 Z M 418,836 L 421,841 L 422,874 L 420,954 L 415,1026 L 410,1054 L 407,1058 L 398,1061 L 409,943 L 414,839 Z" />
                </svg>
            </span>
            <span>{{ config('app.name') }}</span>
        </div>

        <section class="tarjeta">
            <div class="codigo">{{ $codigo }}</div>
            <h1>{{ $detalle['titulo'] }}</h1>
            <p>{{ $detalle['mensaje'] }}</p>

            @if ($esRecarga)
                <button type="button" class="accion" onclick="window.location.reload()">{{ $accion['etiqueta'] }}</button>
            @else
                <a class="accion" href="{{ $accion['url'] }}">{{ $accion['etiqueta'] }}</a>
            @endif
        </section>

        <footer>
            <p>
                &copy; {{ date('Y') }} SofCruz. Todos los derechos reservados.
                <span aria-hidden="true">·</span>
                <a href="{{ route('terminos.index') }}">Términos y privacidad</a>
            </p>
        </footer>
    </main>
</body>
</html>
