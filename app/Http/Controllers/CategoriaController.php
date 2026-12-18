<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producte;

class CategoriaController extends Controller
{
    public function index()
    {
        $elements = Categoria::withCount('productes')->get();

        return view('categories.index', compact('elements'));
    }

    public function perCategoria(Categoria $categoria)
    {
        $elements = Producte::whereRelation('categoria', 'nom', '=', $categoria->nom)->with('categoria')->get();

        return view('productes.index', compact('elements', 'categoria'));

    }
}
