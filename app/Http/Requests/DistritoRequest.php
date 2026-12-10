<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\MensajesEnEspanol;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DistritoRequest extends FormRequest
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
        $id = $this->route('distrito')?->id;

        return [
            'nombre' => ['required', 'string', 'max:80', Rule::unique('distritos', 'nombre')->ignore($id)],
            'provincia' => ['required', 'string', 'max:80'],
            'latitud' => ['required', 'numeric', 'between:-90,90'],
            'longitud' => ['required', 'numeric', 'between:-180,180'],
            'activo' => ['boolean'],
        ];
    }
}
