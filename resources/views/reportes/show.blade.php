<x-layouts.app>
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl p-4">
        {{-- Encabezado con acciones --}}
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-xl font-bold text-neutral-800 dark:text-neutral-100">Detalles del Reporte</h1>
                <p class="text-sm text-neutral-500">Información técnica de la producción registrada.</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('reportes.index') }}" class="rounded-lg border border-neutral-300 px-4 py-2 text-sm font-medium text-neutral-700 hover:bg-neutral-50 dark:border-neutral-700 dark:text-neutral-300 dark:hover:bg-neutral-800 transition">
                    Volver
                </a>
                <a href="{{ route('reportes.edit', $reporte) }}" class="rounded-lg bg-yellow-500 px-4 py-2 text-sm font-medium text-white hover:bg-yellow-600 transition">
                    Editar
                </a>
            </div>
        </div>

        {{-- Panel de Detalles Técnicos --}}
        <div class="grid auto-rows-min gap-4 md:grid-cols-3">
            {{-- Producto e Insumos --}}
            <div class="rounded-xl border border-neutral-200 bg-white p-4 dark:border-neutral-700 dark:bg-neutral-900">
                <dt class="text-xs font-semibold uppercase text-neutral-500 mb-1">Producto Elaborado</dt>
                <dd class="text-lg font-bold text-neutral-900 dark:text-white">{{ $reporte->producto_elaborado }}</dd>

                <dt class="text-xs font-semibold uppercase text-neutral-500 mt-4 mb-1">Leche Utilizada</dt>
                <dd class="text-neutral-700 dark:text-neutral-300">{{ $reporte->litros_leche_usados }} Litros</dd>
            </div>

            {{-- Parámetros de Calidad --}}
            <div class="rounded-xl border border-neutral-200 bg-white p-4 dark:border-neutral-700 dark:bg-neutral-900">
                <dt class="text-xs font-semibold uppercase text-neutral-500 mb-1">Control de pH</dt>
                <dd class="text-lg font-medium text-neutral-900 dark:text-white">{{ $reporte->ph_leche ?? 'N/A' }}</dd>

                <dt class="text-xs font-semibold uppercase text-neutral-500 mt-4 mb-1">Temperatura de Pasteurización</dt>
                <dd class="text-neutral-700 dark:text-neutral-300">{{ $reporte->temperatura_pasteurizacion ?? 'N/A' }} °C</dd>
            </div>

            {{-- Información de Registro --}}
            <div class="rounded-xl border border-neutral-200 bg-white p-4 dark:border-neutral-700 dark:bg-neutral-900">
                <dt class="text-xs font-semibold uppercase text-neutral-500 mb-1">Fecha de Proceso</dt>
                <dd class="text-neutral-700 dark:text-neutral-300">{{ $reporte->fecha_proceso }}</dd>

                <dt class="text-xs font-semibold uppercase text-neutral-500 mt-4 mb-1">Responsable</dt>
                <dd class="text-neutral-700 dark:text-neutral-300">{{ $reporte->user->name ?? 'Usuario no asignado' }}</dd>
            </div>
        </div>

        {{-- Bloque de Observaciones --}}
        <div class="relative h-full flex-1 rounded-xl border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-900">
            <h3 class="text-xs font-semibold uppercase text-neutral-500 mb-4">Observaciones Adicionales</h3>
            <p class="text-neutral-700 dark:text-neutral-300 italic whitespace-pre-line">
                {{ $reporte->observaciones ?? 'Sin observaciones adicionales registradas para este proceso.' }}
            </p>
        </div>
    </div>
</x-layouts.app>
