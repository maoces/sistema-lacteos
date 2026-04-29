<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreReporteRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Cambia esto según tus necesidades de autorización
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'fecha_proceso' => 'required|date',
            'producto_elaborado' => 'required|string|max:255',
            'litros_leche_usados' => 'required|numeric|min:0',
            'cantidad_obtenida' => 'nullable|numeric|min:0',
            'ph_leche' => 'nullable|numeric|between:0,14',
            'temperatura_pasteurizacion' => 'nullable|numeric',
            'observaciones' => 'nullable|string',
        ];
    }
}
