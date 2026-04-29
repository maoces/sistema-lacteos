<x-layouts.app>
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Detalles del Item</h1>
        <div class="flex gap-3">
            <a href="{{ route('administracion.edit', $administracion) }}" class="flex items-center gap-2 px-4 py-2 bg-yellow-600 hover:bg-yellow-700 text-white rounded-lg transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Editar
            </a>
            <a href="{{ route('administracion.index') }}" class="flex items-center gap-2 px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Volver
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Información Principal -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-6">Información del Item</h2>

            <div class="space-y-4">
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Nombre del Item</label>
                    <p class="text-lg text-gray-900 dark:text-white mt-1">{{ $administracion->nombre_item }}</p>
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Categoría</label>
                    <p class="text-lg text-gray-900 dark:text-white mt-1">{{ $administracion->categoria }}</p>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Cantidad Disponible</label>
                        <p class="text-lg text-gray-900 dark:text-white mt-1 font-semibold">{{ $administracion->cantidad_disponible }}</p>
                    </div>

                    <div>
                        <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Unidad de Medida</label>
                        <p class="text-lg text-gray-900 dark:text-white mt-1">{{ $administracion->unidad_medida }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Estado y Detalles -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-6">Estado y Detalles</h2>

            <div class="space-y-4">
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Estado del Equipo</label>
                    <div class="mt-2">
                        <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold {{ $administracion->estado_equipo === 'activo' ? 'bg-green-100 text-green-800' : ($administracion->estado_equipo === 'inactivo' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                            {{ ucfirst($administracion->estado_equipo) }}
                        </span>
                    </div>
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Fecha de Creación</label>
                    <p class="text-gray-900 dark:text-white mt-1">{{ $administracion->created_at->format('d/m/Y H:i') }}</p>
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Última Actualización</label>
                    <p class="text-gray-900 dark:text-white mt-1">{{ $administracion->updated_at->format('d/m/Y H:i') }}</p>
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">ID del Registro</label>
                    <p class="text-gray-900 dark:text-white mt-1 font-mono text-sm">{{ $administracion->id }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Sección de Acciones -->
    <div class="mt-6 bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Acciones</h2>
        <div class="flex gap-4">
            <a href="{{ route('administracion.edit', $administracion) }}" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition">
                Editar Item
            </a>
            <form action="{{ route('administracion.destroy', $administracion) }}" method="POST" style="display: inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-6 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg transition" onclick="return confirm('¿Estás seguro de que deseas eliminar este item? Esta acción no se puede deshacer.')">
                    Eliminar Item
                </button>
            </form>
        </div>
    </div>
</x-layouts.app>
