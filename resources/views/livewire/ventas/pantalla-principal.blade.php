<div
    x-data="{
        carritoAbierto: false,
        qrAmpliado: false,
        cobrandoConEnter: false,

        async cobrarConEnter(event) {
            if (event.target instanceof Element && event.target.closest('button, a, input[type=checkbox], input[type=radio]')) {
                return;
            }

            const modal = document.querySelector('[aria-labelledby=titulo-pago]');

            if (! modal || (event.target !== document.body && ! modal.contains(event.target))) {
                return;
            }

            event.preventDefault();

            if (this.cobrandoConEnter) {
                return;
            }

            this.cobrandoConEnter = true;

            try {
                for (const id of ['montoRecibido', 'glosa', 'cliente']) {
                    const campo = document.getElementById(id);

                    if (campo) {
                        await this.$wire.set(id, campo.value);
                    }
                }

                await this.$wire.call('cobrar');
            } finally {
                this.cobrandoConEnter = false;
            }
        },
    }"
    x-on:keydown.escape.window="carritoAbierto = false; qrAmpliado = false"
>
    @if (session('status'))
        <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-300" role="status">
            {{ session('status') }}
        </div>
    @endif

    @include('livewire.ventas._venta-registrada')

    @if ($negocio === null)
        <div class="mx-auto max-w-lg rounded-2xl border border-stone-200 bg-white p-8 text-center shadow-sm dark:border-stone-700 dark:bg-stone-800">
            <div class="mx-auto mb-4 flex size-14 items-center justify-center rounded-2xl bg-stone-100 text-stone-400 dark:bg-stone-700 dark:text-stone-500" aria-hidden="true">
                <svg class="size-7" viewBox="144 84 1012 1056" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M 385,98 L 356,115 L 338,131 L 320,155 L 298,199 L 277,222 L 262,232 L 241,241 L 165,255 L 152,264 L 147,272 L 144,286 L 146,316 L 156,353 L 172,382 L 196,408 L 224,426 L 251,436 L 282,441 L 332,442 L 347,453 L 354,474 L 352,530 L 352,819 L 346,932 L 336,1033 L 331,1044 L 308,1050 L 293,1057 L 272,1075 L 260,1097 L 260,1121 L 271,1134 L 289,1139 L 466,1139 L 484,1133 L 493,1124 L 497,1112 L 530,888 L 533,886 L 559,914 L 601,946 L 642,970 L 648,994 L 660,1019 L 679,1043 L 651,1047 L 631,1054 L 616,1063 L 602,1077 L 594,1091 L 591,1102 L 592,1118 L 601,1131 L 610,1136 L 624,1139 L 849,1139 L 878,1132 L 906,1115 L 931,1086 L 945,1054 L 952,1008 L 998,991 L 1027,976 L 1052,959 L 1090,924 L 1122,880 L 1143,833 L 1150,807 L 1155,774 L 1155,739 L 1152,715 L 1136,661 L 1111,618 L 1093,596 L 1074,578 L 1058,566 L 1031,551 L 1007,543 L 997,545 L 1018,589 L 1031,636 L 1035,671 L 1032,728 L 1023,769 L 1003,818 L 978,857 L 942,893 L 928,839 L 912,799 L 893,764 L 866,726 L 828,687 L 784,652 L 668,578 L 622,544 L 601,522 L 583,495 L 569,462 L 560,422 L 534,414 L 500,393 L 476,368 L 461,344 L 451,314 L 450,295 L 454,284 L 458,287 L 466,326 L 478,350 L 504,380 L 521,392 L 550,406 L 580,412 L 611,409 L 629,396 L 635,378 L 632,245 L 621,199 L 600,159 L 591,147 L 557,116 L 527,99 L 502,90 L 470,84 L 441,84 L 411,89 Z M 418,836 L 421,841 L 422,874 L 420,954 L 415,1026 L 410,1054 L 407,1058 L 398,1061 L 409,943 L 414,839 Z" />
                </svg>
            </div>
            <h2 class="text-lg font-semibold text-stone-900 dark:text-stone-100">Tu usuario no tiene un negocio asignado</h2>
            <p class="mt-2 text-sm text-stone-500 dark:text-stone-400">
                Contacta al superadministrador para que te asigne a un negocio y puedas empezar a vender.
            </p>
        </div>
    @else
        <div class="lg:grid lg:grid-cols-[minmax(0,1fr)_22rem] lg:items-start lg:gap-6">
            <livewire:ventas.catalogo
                :cantidades-por-producto="$cantidadesPorProducto"
                :cantidades-promocion="$cantidadesPromocion"
            />

            <aside class="mt-6 hidden lg:mt-0 lg:block" aria-label="Detalle de la venta">
                <div class="sticky top-6 flex max-h-[calc(100dvh-10rem)] flex-col overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm dark:border-stone-700 dark:bg-stone-800">
                    @include('livewire.ventas._detalle-venta', ['prefijo' => 'escritorio', 'mostrarCerrar' => false])
                </div>
            </aside>
        </div>

        @include('livewire.ventas._barra-carrito-movil')

        <div x-cloak x-show="carritoAbierto" class="fixed inset-0 z-40 lg:hidden" role="dialog" aria-modal="true" aria-label="Detalle de la venta">
            <div
                x-show="carritoAbierto"
                x-transition.opacity
                class="absolute inset-0 bg-stone-900/60 backdrop-blur-sm"
                x-on:click="carritoAbierto = false"
            ></div>

            <div
                x-show="carritoAbierto"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="translate-x-full"
                x-transition:enter-end="translate-x-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="translate-x-0"
                x-transition:leave-end="translate-x-full"
                class="absolute inset-y-0 right-0 flex w-full max-w-sm flex-col overflow-hidden bg-white shadow-xl dark:bg-stone-800"
            >
                @include('livewire.ventas._detalle-venta', ['prefijo' => 'movil', 'mostrarCerrar' => true])
            </div>
        </div>
    @endif

    @include('livewire.ventas._modal-pago')

        @include('livewire.ventas._cancelar-venta')

        @include('livewire.ventas._modal-sin-caja')
</div>
