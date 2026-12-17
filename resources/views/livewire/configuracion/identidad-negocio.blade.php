<div>
    @if (session('status'))
        <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-300" role="status">
            {{ session('status') }}
        </div>
    @endif

    <form wire:submit="guardar" class="space-y-5">
        <div class="grid gap-5 lg:grid-cols-2">
            <section class="min-w-0 rounded-2xl border border-stone-200 bg-white p-4 shadow-sm dark:border-stone-700 dark:bg-stone-800 sm:p-5">
                <h2 class="text-base font-semibold text-stone-900 dark:text-stone-100">Identidad visual del negocio</h2>
                <p class="mt-1 text-sm text-stone-500 dark:text-stone-400">
                    El nombre comercial es obligatorio. El eslogan y el logo son opcionales.
                </p>

                <div class="mt-3 space-y-4">
                    <div class="flex flex-col items-center gap-2">
                        <div class="relative">
                            @if ($logo_nuevo && $logo_nuevo->isPreviewable())
                                <button type="button"
                                        wire:click="abrirImagenLogo"
                                        data-preservar-scroll
                                        title="Ampliar logo"
                                        aria-label="Ampliar logo"
                                        class="group relative flex size-16 items-center justify-center overflow-hidden rounded-lg ring-2 ring-amber-400 transition-all hover:scale-105 focus-visible:ring-2 focus-visible:ring-amber-500">
                                    <img src="{{ $logo_nuevo->temporaryUrl() }}"
                                         alt="Vista previa del logo seleccionado"
                                         class="size-full rounded-xl object-cover">
                                    <span class="absolute inset-0 flex items-center justify-center bg-stone-900/40 text-white opacity-0 transition-opacity group-hover:opacity-100">
                                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                                            <path d="M10.5 7.5v6m-3-3h6" />
                                        </svg>
                                    </span>
                                </button>
                            @elseif ($logo_actual)
                                <button type="button"
                                        wire:click="abrirImagenLogo"
                                        data-preservar-scroll
                                        title="Ampliar logo"
                                        aria-label="Ampliar logo"
                                        class="group relative flex size-16 items-center justify-center overflow-hidden rounded-lg ring-1 ring-stone-200 transition-all hover:scale-105 hover:ring-amber-400 focus-visible:ring-2 focus-visible:ring-amber-500 dark:ring-stone-600">
                                    <img src="{{ $urlLogoActual }}"
                                         alt="Logo de {{ $nombre_comercial }}"
                                         class="size-full rounded-xl object-cover">
                                    <span class="absolute inset-0 flex items-center justify-center bg-stone-900/40 text-white opacity-0 transition-opacity group-hover:opacity-100">
                                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                                            <path d="M10.5 7.5v6m-3-3h6" />
                                        </svg>
                                    </span>
                                </button>
                            @else
                                <div class="flex size-16 items-center justify-center rounded-xl bg-stone-100 text-stone-400 ring-1 ring-stone-200 dark:bg-stone-700 dark:text-stone-500 dark:ring-stone-600" aria-hidden="true">
                                    <svg class="size-8" viewBox="144 84 1012 1056" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M 385,98 L 356,115 L 338,131 L 320,155 L 298,199 L 277,222 L 262,232 L 241,241 L 165,255 L 152,264 L 147,272 L 144,286 L 146,316 L 156,353 L 172,382 L 196,408 L 224,426 L 251,436 L 282,441 L 332,442 L 347,453 L 354,474 L 352,530 L 352,819 L 346,932 L 336,1033 L 331,1044 L 308,1050 L 293,1057 L 272,1075 L 260,1097 L 260,1121 L 271,1134 L 289,1139 L 466,1139 L 484,1133 L 493,1124 L 497,1112 L 530,888 L 533,886 L 559,914 L 601,946 L 642,970 L 648,994 L 660,1019 L 679,1043 L 651,1047 L 631,1054 L 616,1063 L 602,1077 L 594,1091 L 591,1102 L 592,1118 L 601,1131 L 610,1136 L 624,1139 L 849,1139 L 878,1132 L 906,1115 L 931,1086 L 945,1054 L 952,1008 L 998,991 L 1027,976 L 1052,959 L 1090,924 L 1122,880 L 1143,833 L 1150,807 L 1155,774 L 1155,739 L 1152,715 L 1136,661 L 1111,618 L 1093,596 L 1074,578 L 1058,566 L 1031,551 L 1007,543 L 997,545 L 1018,589 L 1031,636 L 1035,671 L 1032,728 L 1023,769 L 1003,818 L 978,857 L 942,893 L 928,839 L 912,799 L 893,764 L 866,726 L 828,687 L 784,652 L 668,578 L 622,544 L 601,522 L 583,495 L 569,462 L 560,422 L 534,414 L 500,393 L 476,368 L 461,344 L 451,314 L 450,295 L 454,284 L 458,287 L 466,326 L 478,350 L 504,380 L 521,392 L 550,406 L 580,412 L 611,409 L 629,396 L 635,378 L 632,245 L 621,199 L 600,159 L 591,147 L 557,116 L 527,99 L 502,90 L 470,84 L 441,84 L 411,89 Z M 418,836 L 421,841 L 422,874 L 420,954 L 415,1026 L 410,1054 L 407,1058 L 398,1061 L 409,943 L 414,839 Z" />
                                    </svg>
                                </div>
                            @endif
                        </div>

                        <label class="cursor-pointer rounded-lg bg-stone-100 px-2.5 py-1 text-xs font-medium text-stone-700 hover:bg-stone-200 dark:bg-stone-700 dark:text-stone-200 dark:hover:bg-stone-600">
                            Elegir logo…
                            <input type="file" wire:model="logo_nuevo" accept="image/png,image/jpeg,image/webp" class="hidden">
                        </label>

                        @error('logo_nuevo')
                            <p class="text-xs text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
                        @enderror

                        @if ($logo_actual && ! $logo_nuevo && ! $confirmarEliminacionLogo)
                            <button type="button"
                                    wire:click="$set('confirmarEliminacionLogo', true)"
                                    class="text-xs font-medium text-red-600 hover:underline dark:text-red-400">
                                Quitar logo
                            </button>
                        @endif

                        @if ($confirmarEliminacionLogo)
                            <div class="rounded-xl border border-red-200 bg-red-50 p-2 text-center dark:border-red-900 dark:bg-red-900/30">
                                <p class="text-xs font-medium text-red-800 dark:text-red-300">¿Quitar el logo actual?</p>
                                <div class="mt-2 flex justify-center gap-2">
                                    <button type="button"
                                            wire:click="eliminarLogo"
                                            class="rounded-lg bg-red-600 px-2.5 py-1 text-xs font-semibold text-white hover:bg-red-500">
                                        Sí, quitar
                                    </button>
                                    <button type="button"
                                            wire:click="$set('confirmarEliminacionLogo', false)"
                                            class="rounded-lg bg-stone-200 px-2.5 py-1 text-xs font-semibold text-stone-700 hover:bg-stone-300 dark:bg-stone-600 dark:text-stone-200 dark:hover:bg-stone-500">
                                        Cancelar
                                    </button>
                                </div>
                            </div>
                        @endif

                        <p class="max-w-32 text-center text-[11px] leading-tight text-stone-400 dark:text-stone-500">
                            PNG, JPG o WebP. Máx. 5 MB. Se optimiza automáticamente (máx. 512 px).
                        </p>
                    </div>

                    <div class="space-y-3">
                        <div>
                            <label for="nombre_comercial" class="mb-1 block text-sm font-medium text-stone-700 dark:text-stone-300">
                                Nombre comercial <span class="text-red-500" aria-hidden="true">*</span>
                            </label>
                            <input id="nombre_comercial"
                                   type="text"
                                   wire:model="nombre_comercial"
                                   class="w-full rounded-xl border border-stone-300 bg-white px-3 py-1.5 text-sm shadow-sm focus:border-amber-500 focus:ring-amber-500 dark:border-stone-600 dark:bg-stone-900 dark:text-stone-100 dark:focus:border-amber-500"
                                   placeholder="Ej: Mi tienda">
                            @error('nombre_comercial')
                                <p class="mt-1 text-xs text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="eslogan" class="mb-1 block text-sm font-medium text-stone-700 dark:text-stone-300">
                                Eslogan <span class="text-xs font-normal text-stone-400">(opcional)</span>
                            </label>
                            <input id="eslogan"
                                   type="text"
                                   wire:model="eslogan"
                                   class="w-full rounded-xl border border-stone-300 bg-white px-3 py-1.5 text-sm shadow-sm focus:border-amber-500 focus:ring-amber-500 dark:border-stone-600 dark:bg-stone-900 dark:text-stone-100 dark:focus:border-amber-500"
                                   placeholder="Ej: Calidad y buen precio">
                            @error('eslogan')
                                <p class="mt-1 text-xs text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <p class="mb-1 text-sm font-medium text-stone-700 dark:text-stone-300">
                                Método de pago por defecto
                            </p>
                            <div class="grid grid-cols-2 gap-2" role="group" aria-label="Método de pago por defecto">
                                @foreach ([\App\Enums\MetodoPago::Efectivo, \App\Enums\MetodoPago::Qr] as $metodoPago)
                                    <label @class([
                                        'cursor-pointer rounded-xl border px-3 py-2 text-center text-sm font-semibold transition',
                                        'border-amber-500 bg-amber-500 text-stone-900' => $metodo_pago_predeterminado === $metodoPago->value,
                                        'border-stone-300 text-stone-600 hover:bg-stone-100 dark:border-stone-600 dark:text-stone-300 dark:hover:bg-stone-700' => $metodo_pago_predeterminado !== $metodoPago->value,
                                    ])>
                                        <input type="radio"
                                               wire:model.live="metodo_pago_predeterminado"
                                               value="{{ $metodoPago->value }}"
                                               class="sr-only">
                                        {{ $metodoPago->etiqueta() }}
                                    </label>
                                @endforeach
                            </div>
                            <p class="mt-1 text-[11px] text-stone-400 dark:text-stone-500">
                                Se preseleccionará al abrir el modal de cobro.
                            </p>
                            @error('metodo_pago_predeterminado')
                                <p class="mt-1 text-xs text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <p class="mb-1 text-sm font-medium text-stone-700 dark:text-stone-300">
                                Imprimir ticket por defecto
                            </p>
                            <label class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-stone-300 bg-white px-3 py-2 text-sm font-medium text-stone-700 hover:bg-stone-50 dark:border-stone-600 dark:bg-stone-900 dark:text-stone-200 dark:hover:bg-stone-800">
                                <input type="checkbox"
                                       wire:model="imprimir_ticket_predeterminado"
                                       class="size-4 rounded border-stone-300 text-amber-500 focus:ring-amber-500 dark:border-stone-600 dark:bg-stone-900">
                                Resaltar «Imprimir ticket» al registrar la venta
                            </label>
                            <p class="mt-1 text-[11px] text-stone-400 dark:text-stone-500">
                                Si no está activo, la opción «Ahora no» quedará seleccionada por defecto dentro del modal.
                            </p>
                        </div>

                        <div>
                            <p class="mb-1 text-sm font-medium text-stone-700 dark:text-stone-300">
                                Mostrar modal de impresión
                            </p>
                            <label class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-stone-300 bg-white px-3 py-2 text-sm font-medium text-stone-700 hover:bg-stone-50 dark:border-stone-600 dark:bg-stone-900 dark:text-stone-200 dark:hover:bg-stone-800">
                                <input type="checkbox"
                                       wire:model="mostrar_modal_impresion"
                                       class="size-4 rounded border-stone-300 text-amber-500 focus:ring-amber-500 dark:border-stone-600 dark:bg-stone-900">
                                Mostrar el modal «Venta registrada» al cobrar
                            </label>
                            <p class="mt-1 text-[11px] text-stone-400 dark:text-stone-500">
                                Si está activo, al registrar la venta aparecerá el modal para imprimir el ticket. Si no, la venta se guardará sin interrumpir.
                            </p>
                            @error('mostrar_modal_impresion')
                                <p class="mt-1 text-xs text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="stock-min" class="mb-1 block text-sm font-medium text-stone-700 dark:text-stone-300">
                                Stock mínimo por defecto
                            </label>
                            <input id="stock-min"
                                   type="number"
                                   step="1"
                                   min="0"
                                   max="999999"
                                   wire:model="stock_min"
                                   class="w-full rounded-xl border border-stone-300 bg-white px-3 py-1.5 text-sm shadow-sm focus:border-amber-500 focus:ring-amber-500 dark:border-stone-600 dark:bg-stone-900 dark:text-stone-100 dark:focus:border-amber-500">
                            <p class="mt-1 text-[11px] text-stone-400 dark:text-stone-500">
                                Se sugerirá al crear un producto. Cada producto puede tener un valor propio.
                            </p>
                            @error('stock_min')
                                <p class="mt-1 text-xs text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <p class="mb-1 text-sm font-medium text-stone-700 dark:text-stone-300">
                                Stock negativo
                            </p>
                            <label class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-stone-300 bg-white px-3 py-2 text-sm font-medium text-stone-700 hover:bg-stone-50 dark:border-stone-600 dark:bg-stone-900 dark:text-stone-200 dark:hover:bg-stone-800">
                                <input type="checkbox"
                                       wire:model="permitir_stock_negativo"
                                       class="size-4 rounded border-stone-300 text-amber-500 focus:ring-amber-500 dark:border-stone-600 dark:bg-stone-900">
                                Permitir vender con stock negativo
                            </label>
                            <p class="mt-1 text-[11px] text-stone-400 dark:text-stone-500">
                                Si está activo, la venta avisará pero podrá cobrarse aunque el stock quede negativo. Si no, se bloqueará el cobro hasta ajustar la cantidad.
                            </p>
                            @error('permitir_stock_negativo')
                                <p class="mt-1 text-xs text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="mt-5 flex justify-end">
                    <button type="submit"
                            class="rounded-xl bg-amber-500 px-5 py-2.5 text-sm font-semibold text-stone-900 hover:bg-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2 dark:focus:ring-offset-stone-900">
                        Guardar cambios
                    </button>
                </div>
            </section>

            <section class="min-w-0 rounded-2xl border border-stone-200 bg-white p-4 shadow-sm dark:border-stone-700 dark:bg-stone-800 sm:p-5">
                <h2 class="text-base font-semibold text-stone-900 dark:text-stone-100">QR de pago</h2>
                <p class="mt-1 text-sm text-stone-500 dark:text-stone-400">
                    Esta imagen se mostrará al cajero cuando seleccione QR como forma de pago.
                </p>

                <div class="mt-3 space-y-4">
                    <div class="flex flex-col items-center gap-2">
                        <div class="relative">
                            @if ($qr_nuevo && $qr_nuevo->isPreviewable())
                                <button type="button"
                                        wire:click="abrirImagenQr"
                                        data-preservar-scroll
                                        title="Ampliar QR de pago"
                                        aria-label="Ampliar QR de pago"
                                        class="group relative flex size-24 items-center justify-center overflow-hidden rounded-lg bg-white p-2 ring-2 ring-amber-400 transition-all hover:scale-105 focus-visible:ring-2 focus-visible:ring-amber-500">
                                    <img src="{{ $qr_nuevo->temporaryUrl() }}"
                                         alt="Vista previa del QR de pago seleccionado"
                                         class="size-full rounded-xl object-contain">
                                    <span class="absolute inset-0 flex items-center justify-center rounded-lg bg-stone-900/40 text-white opacity-0 transition-opacity group-hover:opacity-100">
                                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                                            <path d="M10.5 7.5v6m-3-3h6" />
                                        </svg>
                                    </span>
                                </button>
                            @elseif ($qr_actual)
                                <button type="button"
                                        wire:click="abrirImagenQr"
                                        data-preservar-scroll
                                        title="Ampliar QR de pago"
                                        aria-label="Ampliar QR de pago"
                                        class="group relative flex size-24 items-center justify-center overflow-hidden rounded-lg bg-white p-2 ring-1 ring-stone-200 transition-all hover:scale-105 hover:ring-amber-400 focus-visible:ring-2 focus-visible:ring-amber-500 dark:ring-stone-600">
                                    <img src="{{ $urlQrActual }}"
                                         alt="QR de pago de {{ $nombre_comercial }}"
                                         class="size-full rounded-xl object-contain">
                                    <span class="absolute inset-0 flex items-center justify-center rounded-lg bg-stone-900/40 text-white opacity-0 transition-opacity group-hover:opacity-100">
                                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                                            <path d="M10.5 7.5v6m-3-3h6" />
                                        </svg>
                                    </span>
                                </button>
                            @else
                                <div class="flex size-24 items-center justify-center rounded-xl bg-stone-100 text-stone-400 ring-1 ring-stone-200 dark:bg-stone-700 dark:text-stone-500 dark:ring-stone-600" aria-hidden="true">
                                    <svg class="size-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="3" y="3" width="7" height="7" rx="1" />
                                        <rect x="14" y="3" width="7" height="7" rx="1" />
                                        <rect x="3" y="14" width="7" height="7" rx="1" />
                                        <path d="M14 14h3v3h-3zM20 14h1M14 20h1M18 18h3v3h-3z" />
                                    </svg>
                                </div>
                            @endif
                        </div>

                        <label class="cursor-pointer rounded-lg bg-stone-100 px-2.5 py-1 text-xs font-medium text-stone-700 hover:bg-stone-200 dark:bg-stone-700 dark:text-stone-200 dark:hover:bg-stone-600">
                            Elegir QR…
                            <input type="file" wire:model="qr_nuevo" accept="image/png,image/jpeg,image/webp" class="hidden">
                        </label>

                        @error('qr_nuevo')
                            <p class="text-xs text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
                        @enderror

                        @if ($qr_actual && ! $qr_nuevo && ! $confirmarEliminacionQr)
                            <button type="button"
                                    wire:click="$set('confirmarEliminacionQr', true)"
                                    class="text-xs font-medium text-red-600 hover:underline dark:text-red-400">
                                Quitar QR
                            </button>
                        @endif

                        @if ($confirmarEliminacionQr)
                            <div class="rounded-xl border border-red-200 bg-red-50 p-2 text-center dark:border-red-900 dark:bg-red-900/30">
                                <p class="text-xs font-medium text-red-800 dark:text-red-300">¿Quitar el QR actual?</p>
                                <div class="mt-2 flex justify-center gap-2">
                                    <button type="button"
                                            wire:click="eliminarQr"
                                            class="rounded-lg bg-red-600 px-2.5 py-1 text-xs font-semibold text-white hover:bg-red-500">
                                        Sí, quitar
                                    </button>
                                    <button type="button"
                                            wire:click="$set('confirmarEliminacionQr', false)"
                                            class="rounded-lg bg-stone-200 px-2.5 py-1 text-xs font-semibold text-stone-700 hover:bg-stone-300 dark:bg-stone-600 dark:text-stone-200 dark:hover:bg-stone-500">
                                        Cancelar
                                    </button>
                                </div>
                            </div>
                        @endif

                        <p class="max-w-40 text-center text-[11px] leading-tight text-stone-400 dark:text-stone-500">
                            PNG, JPG o WebP. Máx. 5 MB. Se guarda sin pérdida de calidad.
                        </p>
                    </div>

                    <div class="space-y-2 text-sm text-stone-500 dark:text-stone-400">
                        <p>Sube la imagen del QR que usas para cobrar pagos por transferencia.</p>
                        <p>Usa una imagen cuadrada, nítida y con el código completo para que el cliente pueda escanearla sin problemas.</p>
                        <p class="text-xs text-stone-400 dark:text-stone-500">
                            Si no hay un QR configurado, el cajero verá un aviso pero podrá registrar el cobro igualmente.
                        </p>
                    </div>
                </div>
            </section>
        </div>
    </form>

    <x-modal-configuracion id="modal-imagen-identidad"
                           :titulo="$tituloImagenAmpliada"
                           descripcion="Vista ampliada de la imagen configurada."
                           cerrar="cerrarImagenAmpliada"
                           ancho="max-w-3xl"
                           :abierto="$urlImagenAmpliada !== null">
        @if ($urlImagenAmpliada)
            <img src="{{ $urlImagenAmpliada }}"
                 alt="Imagen ampliada: {{ $tituloImagenAmpliada }}"
                 class="{{ $imagenAmpliada === 'qr'
                     ? 'mx-auto aspect-square w-4/5 max-h-[70vh] max-w-xs rounded-xl bg-white object-contain p-2 sm:max-w-sm sm:p-3 md:max-w-md lg:max-w-lg xl:max-w-xl'
                     : 'mx-auto max-h-[70vh] w-auto max-w-full rounded-xl object-contain' }}">
        @endif
    </x-modal-configuracion>
</div>
