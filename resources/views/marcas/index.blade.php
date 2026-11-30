@extends('layouts.app')

@section('titulo', 'Marcas')

@section('conteudo')
    <h1>Marcas</h1>

    @if ($marcas->isEmpty())
        <x-alerta>Ainda não há marcas.</x-alerta>
    @else
        <div class="grelha">
            @foreach ($marcas as $marca)
                <!-- marcas -->
            @endforeach
        </div>
    @endif
@endsection