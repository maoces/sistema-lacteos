<x-layouts.app>
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl p-4">
        {{-- Encabezado y botón --}}
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-bold text-neutral-800 dark:text-neutral-100">Reportes de Producción</h1>
            <a href="{{ route('reportes.create') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 transition">
                + Nuevo Reporte
            </a>
        </div>

        {{-- Contenedor de la Tabla --}}
        <div class="relative h-full flex-1 overflow-hidden rounded-xl border border-neutral-200 bg-white dark:border-neutral-700 dark:bg-neutral-900">
            <div class="overflow-x-auto p-4">
                <table class="w-full text-left text-sm">
                    <thead class="bg-neutral-50 text-neutral-600 dark:bg-neutral-800 dark:text-neutral-400">
                        <tr>
                            <th class="px-4 py-3 font-semibold">Fecha</th>
                            <th class="px-4 py-3 font-semibold">Producto</th>
                            <th class="px-4 py-3 font-semibold">Leche (L)</th>
                            <th class="px-4 py-3 font-semibold text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">
                        @foreach($reportes as $reporte)
                        <tr class="hover:bg-neutral-50 dark:hover:bg-neutral-800/50 transition">
                            <td class="px-4 py-3 text-neutral-700 dark:text-neutral-300">{{ $reporte->fecha_proceso }}</td>
                            <td class="px-4 py-3 font-medium text-neutral-900 dark:text-white">{{ $reporte->producto_elaborado }}</td>
                            <td class="px-4 py-3 text-neutral-700 dark:text-neutral-300">{{ $reporte->litros_leche_usados }} L</td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex justify-center gap-3">
                                    <a href="{{ route('reportes.edit', $reporte) }}" class="text-indigo-600 hover:text-indigo-800 dark:text-indigo-400">Editar</a>
                                    <form action="{{ route('reportes.destroy', $reporte) }}" method="POST" onsubmit="return confirm('¿Eliminar?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700">Borrar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-4">
                    {{ $reportes->links() }}
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
