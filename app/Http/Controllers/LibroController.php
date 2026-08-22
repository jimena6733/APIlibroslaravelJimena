<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use Illuminate\Http\Request;

class LibroController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');
        $libros = [];

        if ($buscar) {
            $libros = Libro::buscar($buscar);
        }

        return view('libros.index', compact('buscar', 'libros'));
    }
}