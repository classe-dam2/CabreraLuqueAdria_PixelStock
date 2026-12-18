<?php

namespace App\Http\Controllers;

use App\Enums\Plataforma;
use App\Models\Producte;

class ProducteController extends Controller
{
    public function index()
    {
        $elements = Producte::with('categoria')->orderBy('nom')->get();

        return view('productes.index', compact('elements'));
    }

    public function perPlataforma(Plataforma $plataforma)
    {
        $elements = Producte::where('plataforma', $plataforma)->orderBy('nom')->get();

        return view('productes.index', compact('elements', 'plataforma'));
    }
}
