<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\MensajesEnEspanol;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoriaRequest extends FormRequest
{
    use MensajesEnEspanol;

    public function authorize(): bool
    {
        return true; // el acceso ya lo controla el middleware rol:admin
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['activo' => $this->boolean('activo')]);
    }

    public function rules(): array
    {
        $id = $this->route('categoria')?->id;

        return [
            'nombre' => ['required', 'string', 'max:80', Rule::unique('categorias', 'nombre')->ignore($id)],
            'descripcion' => ['nullable', 'string', 'max:255'],
            'color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'activo' => ['boolean'],
        ];
    }

    public function attributes(): array
    {
        return ['nombre' => 'nombre', 'descripcion' => 'descripción', 'color' => 'color'];
    }
}
