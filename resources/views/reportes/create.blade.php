<x-layouts.app>
    @if ($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
    <form action="{{ route('reportes.store') }}" method="POST" class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl p-4">
        @csrf
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-bold text-neutral-800 dark:text-neutral-100">Registrar Producción</h1>
            <button type="submit" class="rounded-lg bg-indigo-600 px-6 py-2 text-sm font-medium text-white hover:bg-indigo-700 transition">
                Guardar
            </button>
        </div>

        <div class="grid auto-rows-min gap-4 md:grid-cols-3">
            {{-- Bloque 1: Datos Básicos --}}
            <div class="rounded-xl border border-neutral-200 p-4 dark:border-neutral-700">
                <label class="block text-xs font-semibold uppercase text-neutral-500 mb-2">Información General</label>
                <input type="date" name="fecha_proceso" required class="w-full rounded-lg border-neutral-300 dark:bg-neutral-800 dark:border-neutral-600 mb-3">
                <input type="text" name="producto_elaborado" placeholder="Producto (ej. Queso)" required class="w-full rounded-lg border-neutral-300 dark:bg-neutral-800 dark:border-neutral-600">
            </div>

            {{-- Bloque 2: Volúmenes --}}
            <div class="rounded-xl border border-neutral-200 p-4 dark:border-neutral-700">
                <label class="block text-xs font-semibold uppercase text-neutral-500 mb-2">Cantidades</label>
                <input type="number" step="0.01" name="litros_leche_usados" placeholder="Litros usados" required class="w-full rounded-lg border-neutral-300 dark:bg-neutral-800 dark:border-neutral-600 mb-3">
                <input type="number" step="0.01" name="cantidad_obtenida" placeholder="Cantidad obtenida" class="w-full rounded-lg border-neutral-300 dark:bg-neutral-800 dark:border-neutral-600">
            </div>

            {{-- Bloque 3: Calidad --}}
            <div class="rounded-xl border border-neutral-200 p-4 dark:border-neutral-700">
                <label class="block text-xs font-semibold uppercase text-neutral-500 mb-2">Parámetros</label>
                <input type="number" step="0.01" name="ph_leche" placeholder="pH de la leche" class="w-full rounded-lg border-neutral-300 dark:bg-neutral-800 dark:border-neutral-600 mb-3">
                <input type="number" step="0.1" name="temperatura_pasteurizacion" placeholder="Temp. (°C)" class="w-full rounded-lg border-neutral-300 dark:bg-neutral-800 dark:border-neutral-600">
            </div>
        </div>

        {{-- Observaciones --}}
        <div class="relative h-full flex-1 rounded-xl border border-neutral-200 dark:border-neutral-700">
            <textarea name="observaciones" placeholder="Observaciones adicionales del proceso..." class="h-full w-full rounded-xl border-none p-4 focus:ring-0 dark:bg-neutral-900 dark:text-neutral-100"></textarea>
        </div>
    </form>
</x-layouts.app>
