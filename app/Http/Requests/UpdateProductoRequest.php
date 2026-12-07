<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductoRequest extends FormRequest
{
    public function authorize(): bool
    {
        $producto = $this->route('producto');

        return $producto !== null
            && ($this->user()?->can('update', $producto) ?? false);
    }

    public function rules(): array
    {
        $producto = $this->route('producto');

        // Limitar a cinco imágenes en total por producto.
        $imagenesExistentes = $producto
            ? $producto->imagenes()->count()
            : 0;

        $maxImagenesNuevas = max(0, 5 - $imagenesExistentes);

        return [
            'nombre' => ['sometimes', 'required', 'string', 'max:150'],
            'descripcion' => ['sometimes', 'required', 'string', 'max:2000'],
            'precio' => ['sometimes', 'required', 'numeric', 'min:0.01', 'max:99999999.99'],
            'existencia' => ['sometimes', 'required', 'integer', 'min:0', 'max:2147483647'],

            'categorias' => ['sometimes', 'array'],
            'categorias.*' => ['integer', 'exists:categorias,id'],

            'imagenes' => ['nullable', 'array', 'max:' . $maxImagenesNuevas],
            'imagenes.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'imagenes.max' => 'No puedes agregar más imágenes. Cada producto permite un máximo de 5 imágenes.',
            'imagenes.*.image' => 'Cada archivo debe ser una imagen válida.',
            'imagenes.*.mimes' => 'Las imágenes deben ser JPG, JPEG, PNG o WEBP.',
            'imagenes.*.max' => 'Cada imagen debe pesar máximo 2 MB.',
        ];
    }
}
