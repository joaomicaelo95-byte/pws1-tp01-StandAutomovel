<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Marca;

class MarcaController extends Controller
{
    public function index(): View
    {
        return view('marcas.index', [
            'marcas' => Marca::withCount('viaturas')->orderBy('nome')->get(),
        ]);
    }

    public function show(Marca $marca): View
    {
        return view('marcas.show', [
            'marca' => $marca,
            'viaturas' => $marca->viaturas()->with('marca')->orderBy('preco')->get(),
        ]);
    }
}
