@extends('layouts.app')

@section('titulo', $marca->nome)

@section('conteudo')
    <p><a href="{{ route('marcas.index') }}" class="botao">← Voltar às marcas</a></p>

    <h1>{{ $marca->nome }}</h1>
    <p>{{ $marca->pais }}</p>
    @if ($marca->descricao)
        <p>{{ $marca->descricao }}</p>
    @endif

    <h2>Viaturas {{ $marca->nome }}</h2>
    @if ($viaturas->isEmpty())
        <x-alerta tipo="aviso">Esta marca ainda não tem viaturas.</x-alerta>
    @else
        <div class="grelha">
            @foreach ($viaturas as $viatura)
                <x-cartao-viatura :viatura="$viatura" />
            @endforeach
        </div>
    @endif
@endsection