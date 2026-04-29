<x-layouts.app>
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Crear Nuevo Item</h1>
        <p class="text-gray-600 dark:text-gray-400 mt-2">Completa el formulario para añadir un nuevo item al inventario
        </p>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 max-w-2xl">
        <form action="{{ route('administracion.store') }}" method="POST">
            @csrf

            <div class="mb-6">
                <label for="nombre_item" class="block text-sm font-medium text-gray-900 dark:text-white mb-2">
                    Nombre del Item
                </label>
                <input type="text" id="nombre_item" name="nombre_item"
                    class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white @error('nombre_item') border-red-500 @enderror"
                    placeholder="Ej: Queso Fresco" value="{{ old('nombre_item') }}" required>
                @error('nombre_item')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="categoria" class="block text-sm font-medium text-gray-900 dark:text-white mb-2">
                    Categoría
                </label>
                <select id="categoria" name="categoria"
                    class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white @error('categoria') border-red-500 @enderror"
                    required>
                    <option value="">Selecciona una categoría</option>
                    <option value="insumo" {{ old('categoria') === 'insumo' ? 'selected' : '' }}>Insumo</option>
                    <option value="maquinaria" {{ old('categoria') === 'maquinaria' ? 'selected' : '' }}>Maquinaria
                    </option>
                    <option value="herramienta" {{ old('categoria') === 'herramienta' ? 'selected' : '' }}>Herramienta
                    </option>
                </select>
                @error('categoria')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="cantidad_disponible"
                        class="block text-sm font-medium text-gray-900 dark:text-white mb-2">
                        Cantidad Disponible
                    </label>
                    <input type="number" id="cantidad_disponible" name="cantidad_disponible" step="0.01"
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white @error('cantidad_disponible') border-red-500 @enderror"
                        placeholder="0.00" value="{{ old('cantidad_disponible') }}" required>
                    @error('cantidad_disponible')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="unidad_medida" class="block text-sm font-medium text-gray-900 dark:text-white mb-2">
                        Unidad de Medida
                    </label>
                    <input type="text" id="unidad_medida" name="unidad_medida"
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white @error('unidad_medida') border-red-500 @enderror"
                        placeholder="Ej: kg, litro, unidad" value="{{ old('unidad_medida') }}" required>
                    @error('unidad_medida')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mb-6">
                <label for="estado_equipo" class="block text-sm font-medium text-gray-900 dark:text-white mb-2">
                    Estado del Equipo
                </label>
                <select id="estado_equipo" name="estado_equipo"
                    class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white @error('estado_equipo') border-red-500 @enderror"
                    required>
                    <option value="">Selecciona un estado</option>
                    <option value="activo" {{ old('estado_equipo') === 'activo' ? 'selected' : '' }}>Activo</option>
                    <option value="inactivo" {{ old('estado_equipo') === 'inactivo' ? 'selected' : '' }}>Inactivo
                    </option>
                    <option value="mantenimiento" {{ old('estado_equipo') === 'mantenimiento' ? 'selected' : '' }}>
                        Mantenimiento</option>
                </select>
                @error('estado_equipo')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-4">
                <button type="submit"
                    class="flex-1 px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition">
                    Crear Item
                </button>
                <a href="{{ route('administracion.index') }}"
                    class="flex-1 px-6 py-2 bg-gray-300 hover:bg-gray-400 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-900 dark:text-white font-medium rounded-lg transition text-center">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</x-layouts.app>
