@extends('layouts.app')

@section('titulo', 'Início')

@section('conteudo')
    <section class="destaque">
        <h1>{{ config('app.name') }}</h1>
        <p>Carros usados com garantia, no coração de Gaia.</p>
        <a href="{{ route('viaturas.index') }}" class="botao">Ver viaturas</a>
    </section>

    <h2>Viaturas em destaque</h2>
    @if ($viaturas->isEmpty())
        <x-alerta>Ainda não há viaturas disponíveis.</x-alerta>
    @else
        <div class="grelha">
            @foreach ($viaturas as $viatura)
                {{-- aqui entra o cartão da viatura --}}
            @endforeach
        </div>
    @endif

    <h2>Marcas</h2>
    @if ($marcas->isEmpty())
        <x-alerta>Ainda não há marcas.</x-alerta>
    @else
        <ul class="lista-marcas">
            @foreach ($marcas as $marca)
                <li><a href="{{ route('marcas.show', $marca->slug) }}">{{ $marca->nome }} ({{ $marca->viaturas_count }})</a></li>
            @endforeach
        </ul>
    @endif
@endsection