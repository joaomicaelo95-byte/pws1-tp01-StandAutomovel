<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class MarcaController extends Controller
{
    public function index(): View
    {
        return view('marcas.index', ['marcas' => collect()]);
    }

    public function show(string $marca): string
    {
        return 'Página da marca ' . e($marca);
    }
}
