<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InicioController extends Controller
{
    public function index(): string
    {
        return 'Página inicial do stand';
    }
}
