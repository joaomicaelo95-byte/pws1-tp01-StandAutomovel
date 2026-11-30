@extends('layouts.app')

@section('titulo', $viatura->marca->nome . ' ' . $viatura->modelo)

@section('conteudo')
    <p><a href="{{ route('viaturas.index') }}" class="botao">← Voltar às viaturas</a></p>

    <h1>{{ $viatura->marca->nome }} {{ $viatura->modelo }}</h1>
    <p class="preco-detalhe">{{ number_format($viatura->preco, 0, ',', '.') }} €</p>

    <dl class="ficha">
        <dt>Marca</dt>
        <dd><a href="{{ route('marcas.show', $viatura->marca->slug) }}">{{ $viatura->marca->nome }}</a></dd>
        <dt>Combustível</dt>
        <dd>{{ $viatura->combustivel }}</dd>
        <dt>Quilómetros</dt>
        <dd>{{ number_format($viatura->quilometros, 0, ',', '.') }} km</dd>
        <dt>Matrícula</dt>
        <dd>{{ $viatura->data_matricula->format('m/Y') }}</dd>
    </dl>

    <h2>Descrição</h2>
    <p>{{ $viatura->descricao }}</p>
@endsection