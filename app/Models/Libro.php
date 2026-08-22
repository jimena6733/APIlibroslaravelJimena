<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Http;

class Libro extends Model
{
    /**
     * Busca libros en Google Books.
     *
     * @param string $texto Texto escrito por el usuario.
     * @return array Resultados enviados por Google Books.
     */
    public static function buscar($texto)
    {
        $apiKey = env('GOOGLE_BOOKS_API_KEY');

        $respuesta = Http::get(
            'https://www.googleapis.com/books/v1/volumes',
            [
                'q' => $texto,
                'key' => $apiKey,
            ]
        );

        if ($respuesta->successful()) {
            return $respuesta->json();
        }

        return [];
    }
}