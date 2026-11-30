@extends('layouts.app')

@section('titulo', 'Viaturas')

@section('conteudo')
    <h1>Viaturas</h1>

    <nav class="filtro" aria-label="Filtrar por combustível">
        <a href="{{ route('viaturas.index') }}"
           @if (! $combustivel) aria-current="true" @endif>Todas</a>
        @foreach ($combustiveis as $tipo)
            <a href="{{ route('viaturas.index', ['combustivel' => $tipo]) }}"
               @if ($combustivel === $tipo) aria-current="true" @endif>{{ ucfirst($tipo) }}</a>
        @endforeach
    </nav>

    @if ($viaturas->isEmpty())
        <x-alerta tipo="aviso">Não há viaturas para mostrar.</x-alerta>
    @else
        <div class="grelha">
            @foreach ($viaturas as $viatura)
                <x-cartao-viatura :viatura="$viatura" />
            @endforeach
        </div>
    @endif
@endsection