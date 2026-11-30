@extends('layouts.app')

@section('titulo', 'Marcas')

@section('conteudo')
    <h1>Marcas</h1>

    @if ($marcas->isEmpty())
        <x-alerta>Ainda não há marcas.</x-alerta>
    @else
        <div class="grelha">
            @foreach ($marcas as $marca)
                <article class="cartao">
                    <h3><a href="{{ route('marcas.show', $marca->slug) }}">{{ $marca->nome }}</a></h3>
                    <p>{{ $marca->pais }} · {{ $marca->viaturas_count }} {{ $marca->viaturas_count === 1 ? 'viatura' : 'viaturas' }}</p>
                </article>
            @endforeach
        </div>
    @endif
@endsection