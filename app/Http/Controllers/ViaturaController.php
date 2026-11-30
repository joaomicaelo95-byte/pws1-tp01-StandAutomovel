<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Viatura;

class ViaturaController extends Controller
{
    public function index(Request $request): View
    {
        $combustivel = $request->query('combustivel');

        $viaturas = Viatura::with('marca')
            ->when($combustivel, fn ($consulta) => $consulta->where('combustivel', $combustivel))
            ->orderBy('preco')
            ->get();

        return view('viaturas.index', [
            'viaturas' => $viaturas,
            'combustiveis' => Viatura::distinct()->orderBy('combustivel')->pluck('combustivel'),
            'combustivel' => $combustivel,
        ]);
    }

    public function show(string $viatura): string
    {
        return 'Detalhe da viatura ' . e($viatura);
    }
}
