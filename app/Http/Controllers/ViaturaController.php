<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ViaturaController extends Controller
{
    public function index(): string
    {
        return 'Listagem de viaturas';
    }

    public function show(string $viatura): string
    {
        return 'Detalhe da viatura ' . e($viatura);
    }
}
