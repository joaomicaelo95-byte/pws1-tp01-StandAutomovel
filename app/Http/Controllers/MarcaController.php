<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MarcaController extends Controller
{
    public function index(): string
    {
        return 'Lista de marcas';
    }

    public function show(string $marca): string
    {
        return 'Página da marca ' . e($marca);
    }
}
