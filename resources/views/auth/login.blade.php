@php
    // Credenciales de prueba precargadas solo en entornos que no sean producción.
    $usuarioPrueba = app()->environment('production') ? null : config('jibas.login_prueba.usuario');
    $passwordPrueba = app()->environment('production') ? null : config('jibas.login_prueba.password');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('components.meta-social')
    <link rel="icon" type="image/svg+xml" href="{{ $faviconUrl }}">
    <title>Iniciar sesión · {{ $nombreComercial }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>
        (function () {
            const stored = localStorage.getItem('theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (stored === 'dark' || (!stored && prefersDark)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
</head>
<body class="flex min-h-full flex-col bg-stone-100 font-sans dark:bg-stone-900">
    <div class="flex flex-1 items-center justify-center px-4 py-12">
        <div class="w-full max-w-sm">
            <div class="mb-8 text-center">
                @if ($logoUrl = $negocio?->logoOptimizadoUrl())
                    <img src="{{ $logoUrl }}"
                         alt="Logo de {{ $nombreComercial }}"
                         class="mx-auto mb-3 block size-14 rounded-2xl object-cover ring-1 ring-stone-200 dark:ring-stone-600">
                @else
                    <div class="mx-auto mb-3 flex size-14 items-center justify-center rounded-2xl bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-300" aria-hidden="true">
<svg class="size-8" viewBox="144 84 1012 1056" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M 385,98 L 356,115 L 338,131 L 320,155 L 298,199 L 277,222 L 262,232 L 241,241 L 165,255 L 152,264 L 147,272 L 144,286 L 146,316 L 156,353 L 172,382 L 196,408 L 224,426 L 251,436 L 282,441 L 332,442 L 347,453 L 354,474 L 352,530 L 352,819 L 346,932 L 336,1033 L 331,1044 L 308,1050 L 293,1057 L 272,1075 L 260,1097 L 260,1121 L 271,1134 L 289,1139 L 466,1139 L 484,1133 L 493,1124 L 497,1112 L 530,888 L 533,886 L 559,914 L 601,946 L 642,970 L 648,994 L 660,1019 L 679,1043 L 651,1047 L 631,1054 L 616,1063 L 602,1077 L 594,1091 L 591,1102 L 592,1118 L 601,1131 L 610,1136 L 624,1139 L 849,1139 L 878,1132 L 906,1115 L 931,1086 L 945,1054 L 952,1008 L 998,991 L 1027,976 L 1052,959 L 1090,924 L 1122,880 L 1143,833 L 1150,807 L 1155,774 L 1155,739 L 1152,715 L 1136,661 L 1111,618 L 1093,596 L 1074,578 L 1058,566 L 1031,551 L 1007,543 L 997,545 L 1018,589 L 1031,636 L 1035,671 L 1032,728 L 1023,769 L 1003,818 L 978,857 L 942,893 L 928,839 L 912,799 L 893,764 L 866,726 L 828,687 L 784,652 L 668,578 L 622,544 L 601,522 L 583,495 L 569,462 L 560,422 L 534,414 L 500,393 L 476,368 L 461,344 L 451,314 L 450,295 L 454,284 L 458,287 L 466,326 L 478,350 L 504,380 L 521,392 L 550,406 L 580,412 L 611,409 L 629,396 L 635,378 L 632,245 L 621,199 L 600,159 L 591,147 L 557,116 L 527,99 L 502,90 L 470,84 L 441,84 L 411,89 Z M 418,836 L 421,841 L 422,874 L 420,954 L 415,1026 L 410,1054 L 407,1058 L 398,1061 L 409,943 L 414,839 Z" />
                        </svg>
                    </div>
                @endif
                <h1 class="text-xl font-semibold text-stone-900 dark:text-stone-100">{{ $nombreComercial }}</h1>
                <p class="mt-1 text-sm text-stone-500 dark:text-stone-400">Inicia sesión para continuar</p>
            </div>

            <div class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm dark:border-stone-700 dark:bg-stone-800">
                @if ($errors->any())
                    <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 dark:border-red-900 dark:bg-red-900/30 dark:text-red-300" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                @if (session('aviso_terminos'))
                    <div class="mb-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800 dark:border-amber-900 dark:bg-amber-900/20 dark:text-amber-200" role="alert">
                        {{ session('aviso_terminos') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="login" class="mb-1 block text-sm font-medium text-stone-700 dark:text-stone-300">Usuario o correo electrónico</label>
                        <input id="login"
                               name="login"
                               type="text"
                               value="{{ old('login', $usuarioPrueba) }}"
                               required
                               autofocus
                               autocomplete="username"
                               class="w-full rounded-xl border border-stone-300 bg-white px-3 py-2.5 text-sm shadow-sm focus:border-amber-500 focus:ring-amber-500 dark:border-stone-600 dark:bg-stone-900 dark:text-stone-100 dark:focus:border-amber-500">
                    </div>

                    <div>
                        <label for="password" class="mb-1 block text-sm font-medium text-stone-700 dark:text-stone-300">Contraseña</label>
                        <div class="relative">
                            <input id="password"
                                   name="password"
                                   value="{{ old('password', $passwordPrueba) }}"
                                   type="password"
                                   required
                                   autocomplete="current-password"
                                   class="w-full rounded-xl border border-stone-300 bg-white px-3 py-2.5 pr-11 text-sm shadow-sm focus:border-amber-500 focus:ring-amber-500 dark:border-stone-600 dark:bg-stone-900 dark:text-stone-100 dark:focus:border-amber-500">
                            <x-password-toggle target="password" />
                        </div>
                    </div>

                    <label class="flex items-center gap-2 text-sm text-stone-600 dark:text-stone-300">
                        <input name="remember" type="checkbox" value="1" @checked(old('remember')) class="size-4 rounded border-stone-300 text-amber-500 focus:ring-amber-500 dark:border-stone-600 dark:bg-stone-900">
                        Recordarme
                    </label>

                    <p class="text-center text-xs text-stone-500 dark:text-stone-400">
                        <button type="button"
                                data-abrir-terminos="#modal-terminos"
                                class="font-semibold text-amber-700 underline decoration-amber-300 underline-offset-4 hover:text-amber-800 dark:text-amber-400 dark:decoration-amber-700 dark:hover:text-amber-300">
                            Ver términos y condiciones
                        </button>
                    </p>

                    <p class="text-center text-[11px] text-stone-400 dark:text-stone-500">
                        Si es tu primer ingreso o hay una versión nueva, te pediremos aceptarlos al continuar.
                    </p>

                    <button type="submit"
                            class="w-full rounded-xl bg-amber-500 px-5 py-2.5 text-sm font-semibold text-stone-900 hover:bg-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2 dark:focus:ring-offset-stone-800">
                        Iniciar sesión
                    </button>
                </form>
            </div>
        </div>
    </div>

    <footer class="px-4 pb-6 text-center text-xs text-stone-500 dark:text-stone-400">
        <p>&copy; {{ date('Y') }} SofCruz. Todos los derechos reservados.</p>
        <p class="mt-1">
            <button type="button"
                    data-abrir-terminos="#modal-terminos"
                    class="underline decoration-stone-300 underline-offset-4 hover:text-stone-800 dark:decoration-stone-600 dark:hover:text-stone-200">
                Términos y privacidad
            </button>
        </p>
    </footer>

    <x-terminos-modal />

    <script>
        // Si el navegador restaura esta página desde bfcache, vuelve a pedirla
        // al servidor: el middleware "guest" redirigirá a /ventas si hay sesión.
        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                window.location.reload();
            }
        });
    </script>
</body>
</html>
