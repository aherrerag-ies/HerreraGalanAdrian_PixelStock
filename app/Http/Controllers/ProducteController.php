<?php

namespace App\Http\Controllers;

use App\Models\Producte;
use App\Enums\Plataforma;
class ProducteController extends Controller
{
    public function index()
    {
        $elements = Producte::orderBy('nom')->get();

        return view('productes.index', compact('elements'));
    }

    public function perPlataforma(Plataforma $plataforma)
    {
        $elements = Producte::where('plataforma', $plataforma->value)
            ->orderBy('nom')
            ->get();

        return view('productes.index', compact('elements', 'plataforma'));
    }

}
