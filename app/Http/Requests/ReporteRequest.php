<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\MensajesEnEspanol;
use App\Models\Reporte;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validación del formulario de reporte (crear y editar).
 * La autorización la resuelve ReportePolicy en el controlador.
 */
class ReporteRequest extends FormRequest
{
    use MensajesEnEspanol;

    /**
     * Límites aproximados de Huancayo metropolitano (Huancayo, El Tambo, Chilca
     * y alrededores). Evita reportes ubicados fuera del ámbito del proyecto.
     */
    public const LATITUD_MIN = -12.20;
    public const LATITUD_MAX = -11.95;
    public const LONGITUD_MIN = -75.35;
    public const LONGITUD_MAX = -75.10;

    public function authorize(): bool
    {
        return true;
    }

    /** Los checkbox no marcados no se envían: se normalizan a true/false. */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'anonimo' => $this->boolean('anonimo'),
            'denuncio_pnp' => $this->boolean('denuncio_pnp'),
        ]);
    }

    public function rules(): array
    {
        $esNuevo = $this->isMethod('post');

        return [
            'titulo' => ['required', 'string', 'min:5', 'max:120'],
            'descripcion' => ['required', 'string', 'min:20', 'max:2000'],
            'categoria_id' => ['required', Rule::exists('categorias', 'id')->where('activo', true)],
            'distrito_id' => ['required', Rule::exists('distritos', 'id')->where('activo', true)],
            'direccion_referencia' => ['nullable', 'string', 'max:160'],
            'latitud' => ['required', 'numeric', 'between:'.self::LATITUD_MIN.','.self::LATITUD_MAX],
            'longitud' => ['required', 'numeric', 'between:'.self::LONGITUD_MIN.','.self::LONGITUD_MAX],
            'fecha_hecho' => ['required', 'date', 'before_or_equal:today', 'after_or_equal:'.now()->subYear()->toDateString()],
            'franja_horaria' => ['required', Rule::in(array_keys(Reporte::FRANJAS))],
            'anonimo' => ['boolean'],
            'denuncio_pnp' => ['boolean'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            // Declaración de veracidad solo al crear el reporte.
            'declaracion' => $esNuevo ? ['accepted'] : ['nullable'],
        ];
    }

    public function attributes(): array
    {
        return [
            'titulo' => 'título',
            'descripcion' => 'descripción',
            'categoria_id' => 'tipo de delito',
            'distrito_id' => 'distrito',
            'direccion_referencia' => 'referencia',
            'latitud' => 'ubicación (latitud)',
            'longitud' => 'ubicación (longitud)',
            'fecha_hecho' => 'fecha del hecho',
            'franja_horaria' => 'franja horaria',
            'foto' => 'foto',
            'declaracion' => 'la declaración de veracidad',
        ];
    }

    protected function mensajesAdicionales(): array
    {
        return [
            'latitud.required' => 'Marca en el mapa el lugar aproximado del hecho.',
            'longitud.required' => 'Marca en el mapa el lugar aproximado del hecho.',
            'latitud.between' => 'La ubicación debe estar dentro de Huancayo metropolitano.',
            'longitud.between' => 'La ubicación debe estar dentro de Huancayo metropolitano.',
            'foto.max' => 'La foto no debe pesar más de 2 MB.',
        ];
    }
}
