@props([
    'title' => 'Términos y privacidad',
    'negocio' => null,
    'nombreComercial' => null,
])

@php
    $nombreComercial = $nombreComercial ?? $negocio?->nombre_comercial ?? config('app.name');
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('components.meta-social')
    <link rel="icon" type="image/svg+xml" href="{{ $faviconUrl }}">
    <title>{{ $title }} · {{ $nombreComercial }}</title>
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
<body class="h-dvh overflow-hidden bg-stone-100 font-sans text-stone-900 dark:bg-stone-900 dark:text-stone-100">
    <div class="flex h-full min-h-0 flex-col">
        <header class="shrink-0 border-b border-stone-200 bg-white/90 backdrop-blur dark:border-stone-700 dark:bg-stone-800/90">
            <div class="mx-auto flex w-full max-w-4xl items-center justify-between gap-4 px-4 py-3 sm:px-6">
                <a href="{{ url('/') }}"
                   class="-m-1 flex min-w-0 items-center gap-3 rounded-lg p-1 hover:bg-stone-100 dark:hover:bg-stone-700/60">
                    @if ($logoUrl = $negocio?->logoOptimizadoUrl())
                        <img src="{{ $logoUrl }}"
                             alt="Logo de {{ $nombreComercial }}"
                             class="size-9 shrink-0 rounded-xl object-cover ring-1 ring-stone-200 dark:ring-stone-600">
                    @else
                        <div class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-300" aria-hidden="true">
                            <svg class="size-5" viewBox="144 84 1012 1056" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M 385,98 L 356,115 L 338,131 L 320,155 L 298,199 L 277,222 L 262,232 L 241,241 L 165,255 L 152,264 L 147,272 L 144,286 L 146,316 L 156,353 L 172,382 L 196,408 L 224,426 L 251,436 L 282,441 L 332,442 L 347,453 L 354,474 L 352,530 L 352,819 L 346,932 L 336,1033 L 331,1044 L 308,1050 L 293,1057 L 272,1075 L 260,1097 L 260,1121 L 271,1134 L 289,1139 L 466,1139 L 484,1133 L 493,1124 L 497,1112 L 530,888 L 533,886 L 559,914 L 601,946 L 642,970 L 648,994 L 660,1019 L 679,1043 L 651,1047 L 631,1054 L 616,1063 L 602,1077 L 594,1091 L 591,1102 L 592,1118 L 601,1131 L 610,1136 L 624,1139 L 849,1139 L 878,1132 L 906,1115 L 931,1086 L 945,1054 L 952,1008 L 998,991 L 1027,976 L 1052,959 L 1090,924 L 1122,880 L 1143,833 L 1150,807 L 1155,774 L 1155,739 L 1152,715 L 1136,661 L 1111,618 L 1093,596 L 1074,578 L 1058,566 L 1031,551 L 1007,543 L 997,545 L 1018,589 L 1031,636 L 1035,671 L 1032,728 L 1023,769 L 1003,818 L 978,857 L 942,893 L 928,839 L 912,799 L 893,764 L 866,726 L 828,687 L 784,652 L 668,578 L 622,544 L 601,522 L 583,495 L 569,462 L 560,422 L 534,414 L 500,393 L 476,368 L 461,344 L 451,314 L 450,295 L 454,284 L 458,287 L 466,326 L 478,350 L 504,380 L 521,392 L 550,406 L 580,412 L 611,409 L 629,396 L 635,378 L 632,245 L 621,199 L 600,159 L 591,147 L 557,116 L 527,99 L 502,90 L 470,84 L 441,84 L 411,89 Z M 418,836 L 421,841 L 422,874 L 420,954 L 415,1026 L 410,1054 L 407,1058 L 398,1061 L 409,943 L 414,839 Z" />
                            </svg>
                        </div>
                    @endif
                    <span class="truncate text-sm font-semibold">{{ $nombreComercial }}</span>
                </a>

                @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="rounded-lg px-3 py-2 text-sm font-medium text-stone-600 hover:bg-stone-100 hover:text-stone-900 dark:text-stone-300 dark:hover:bg-stone-700 dark:hover:text-white">
                            Cerrar sesión
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="rounded-lg px-3 py-2 text-sm font-medium text-stone-600 hover:bg-stone-100 hover:text-stone-900 dark:text-stone-300 dark:hover:bg-stone-700 dark:hover:text-white">
                        Iniciar sesión
                    </a>
                @endauth
            </div>
        </header>

        <div class="min-h-0 flex-1 overflow-y-auto">
            <main class="mx-auto w-full max-w-4xl px-4 py-8 sm:px-6 sm:py-12">
                {{ $slot }}
            </main>
        </div>

        <footer class="shrink-0 border-t border-stone-200 py-4 text-center text-xs text-stone-500 dark:border-stone-700 dark:text-stone-400">
            <p>
                &copy; {{ date('Y') }} SofCruz. Todos los derechos reservados.
                <span aria-hidden="true">·</span>
                <button type="button"
                        data-abrir-terminos="#modal-terminos"
                        class="underline decoration-stone-300 underline-offset-4 hover:text-stone-800 dark:decoration-stone-600 dark:hover:text-stone-200">
                    Términos y privacidad
                </button>
            </p>
        </footer>
    </div>

    <x-terminos-modal />
</body>
</html>
