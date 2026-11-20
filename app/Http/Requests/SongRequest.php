<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SongRequest extends FormRequest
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
            // Crear: el título no puede repetirse.
            return [
                'title' => 'required|string|max:255|unique:songs,title',
                'album' => 'nullable|string|max:255',
                'duration_in_seconds' => 'nullable|integer|min:0',
                'release_date' => 'nullable|date',
                'genre' => 'nullable|string|max:100',
                // artist_ids no es una columna de songs, se usa solo para el pivote.
                'artist_ids' => 'nullable|array',
                'artist_ids.*' => 'exists:artists,id',
            ];
        } elseif (request()->isMethod('put') || request()->isMethod('patch')) {
            // Editar: la misma regla, pero ignora la canción que se está editando
            // (si no, chocaría con su propio título). Se usa ->id porque el binding
            // de la ruta entrega el modelo Song, no el número.
            return [
                'title' => 'required|string|max:255|unique:songs,title,'.$this->route('song')->id,
                'album' => 'nullable|string|max:255',
                'duration_in_seconds' => 'nullable|integer|min:0',
                'release_date' => 'nullable|date',
                'genre' => 'nullable|string|max:100',
                'artist_ids' => 'nullable|array',
                'artist_ids.*' => 'exists:artists,id',
            ];
        }

        // El resource solo llega por POST (crear) y PUT/PATCH (editar).
        return [];
    }
}
