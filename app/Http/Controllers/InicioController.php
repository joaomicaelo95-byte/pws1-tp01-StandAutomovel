<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Marca;
use App\Models\Viatura;

class InicioController extends Controller
{
    public function index(): View
    {
        return view('inicio', [
            'viaturas' => Viatura::with('marca')->orderByDesc('data_matricula')->limit(3)->get(),
            'marcas' => Marca::withCount('viaturas')->orderBy('nome')->get(),
        ]);
    }
}
