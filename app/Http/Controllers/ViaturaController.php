<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class ViaturaController extends Controller
{
    public function index(Request $request): View
    {
        return view('viaturas.index', [
            'viaturas' => collect(),
            'combustiveis' => collect(),
            'combustivel' => $request->query('combustivel'),
        ]);
    }

    public function show(string $viatura): string
    {
        return 'Detalhe da viatura ' . e($viatura);
    }
}
