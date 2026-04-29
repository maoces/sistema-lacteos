<x-layouts.app>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Reporte de Producción') }} #{{ $reporte->id }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('reportes.update', $reporte) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="fecha_proceso" class="block text-sm font-medium text-gray-700">Fecha de Proceso</label>
                            <input type="date" name="fecha_proceso" id="fecha_proceso"
                                value="{{ old('fecha_proceso', $reporte->fecha_proceso) }}"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            @error('fecha_proceso') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="producto_elaborado" class="block text-sm font-medium text-gray-700">Producto Elaborado</label>
                            <input type="text" name="producto_elaborado" id="producto_elaborado"
                                value="{{ old('producto_elaborado', $reporte->producto_elaborado) }}"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            @error('producto_elaborado') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="litros_leche_usados" class="block text-sm font-medium text-gray-700">Litros de Leche Usados</label>
                            <input type="number" step="0.01" name="litros_leche_usados" id="litros_leche_usados"
                                value="{{ old('litros_leche_usados', $reporte->litros_leche_usados) }}"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            @error('litros_leche_usados') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="cantidad_obtenida" class="block text-sm font-medium text-gray-700">Cantidad Obtenida (Kg/Lts)</label>
                            <input type="number" step="0.01" name="cantidad_obtenida" id="cantidad_obtenida"
                                value="{{ old('cantidad_obtenida', $reporte->cantidad_obtenida) }}"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            @error('cantidad_obtenida') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="ph_leche" class="block text-sm font-medium text-gray-700">pH de la Leche</label>
                            <input type="number" step="0.01" name="ph_leche" id="ph_leche"
                                value="{{ old('ph_leche', $reporte->ph_leche) }}"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            @error('ph_leche') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="temperatura_pasteurizacion" class="block text-sm font-medium text-gray-700">Temperatura (°C)</label>
                            <input type="number" step="0.01" name="temperatura_pasteurizacion" id="temperatura_pasteurizacion"
                                value="{{ old('temperatura_pasteurizacion', $reporte->temperatura_pasteurizacion) }}"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            @error('temperatura_pasteurizacion') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="mt-6">
                        <label for="observaciones" class="block text-sm font-medium text-gray-700">Observaciones</label>
                        <textarea name="observaciones" id="observaciones" rows="3"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">{{ old('observaciones', $reporte->observaciones) }}</textarea>
                        @error('observaciones') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div class="mt-8 flex items-center justify-end">
                        <a href="{{ route('reportes.index') }}" class="text-sm text-gray-600 underline hover:text-gray-900 mr-4">
                            Cancelar
                        </a>
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition">
                            Actualizar Reporte
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-layouts.app>
