<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class StoreAdministracionReques extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nombre_item' => 'required|string|max:255',
            'categoria' => ['required', Rule::in(['insumo', 'maquinaria', 'herramienta'])],
            'cantidad_disponible' => 'required|numeric|min:0',
            'unidad_medida' => 'required|string|max:20', // Cambiado a required para coincidir con la vista
            'estado_equipo' => ['required', Rule::in(['activo', 'inactivo', 'mantenimiento'])],
        ];
    }
}
