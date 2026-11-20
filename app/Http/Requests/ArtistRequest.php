<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ArtistRequest extends FormRequest
{
    // La ruta ya está detrás del middleware 'auth', así que aquí siempre se permite.
    public function authorize(): bool
    {
        return true;
    }

    // Forma del material de clase: una rama para crear y otra para editar.
    public function rules(): array
    {
        if (request()->isMethod('post')) {
            // Crear: el nombre no puede repetirse.
            return [
                'name' => 'required|string|max:255|unique:artists,name',
                'genre' => 'nullable|string|max:100',
                'bio' => 'nullable|string',
                'country' => 'nullable|string|max:100',
                'image_path' => 'nullable|string|max:255',
            ];
        } elseif (request()->isMethod('put') || request()->isMethod('patch')) {
            // Editar: la misma regla, pero ignora el artista que se está editando
            // (si no, chocaría con su propio nombre). Se usa ->id porque el binding
            // de la ruta entrega el modelo Artist, no el número.
            return [
                'name' => 'required|string|max:255|unique:artists,name,'.$this->route('artist')->id,
                'genre' => 'nullable|string|max:100',
                'bio' => 'nullable|string',
                'country' => 'nullable|string|max:100',
                'image_path' => 'nullable|string|max:255',
            ];
        }

        // El resource solo llega por POST (crear) y PUT/PATCH (editar).
        return [];
    }
}
