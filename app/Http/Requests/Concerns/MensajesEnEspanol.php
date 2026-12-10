<?php

namespace App\Http\Requests\Concerns;

/**
 * Mensajes de validación en español compartidos por todos los formularios.
 */
trait MensajesEnEspanol
{
    public function messages(): array
    {
        return array_merge([
            'required' => 'El campo :attribute es obligatorio.',
            'string' => 'El campo :attribute debe ser texto.',
            'max' => 'El campo :attribute no debe superar :max caracteres.',
            'min' => 'El campo :attribute debe tener al menos :min caracteres.',
            'email' => 'Ingresa un correo electrónico válido.',
            'unique' => 'Ese :attribute ya está registrado.',
            'exists' => 'El valor seleccionado en :attribute no es válido.',
            'in' => 'El valor seleccionado en :attribute no es válido.',
            'numeric' => 'El campo :attribute debe ser un número.',
            'between' => 'El campo :attribute debe estar entre :min y :max.',
            'date' => 'El campo :attribute no es una fecha válida.',
            'before_or_equal' => 'La :attribute no puede ser una fecha futura.',
            'after_or_equal' => 'La :attribute no puede tener más de un año de antigüedad.',
            'confirmed' => 'La confirmación de :attribute no coincide.',
            'accepted' => 'Debes aceptar :attribute.',
            'image' => 'El archivo debe ser una imagen.',
            'mimes' => 'La imagen debe ser JPG, PNG o WEBP.',
            'regex' => 'El formato de :attribute no es válido.',
            'boolean' => 'El campo :attribute no es válido.',
        ], $this->mensajesAdicionales());
    }

    /** Cada formulario puede añadir o sobrescribir mensajes. */
    protected function mensajesAdicionales(): array
    {
        return [];
    }
}
