@props(['viatura'])

<article {{ $attributes->merge(['class' => 'cartao']) }}>
    <span class="etiqueta">{{ $viatura->combustivel }}</span>
    <h3>
        <a href="{{ route('viaturas.show', $viatura->id) }}">{{ $viatura->marca->nome }} {{ $viatura->modelo }}</a>
    </h3>
    <p class="preco">{{ number_format($viatura->preco, 0, ',', '.') }} €</p>
    <p>{{ $viatura->data_matricula->format('m/Y') }} · {{ number_format($viatura->quilometros, 0, ',', '.') }} km</p>
</article>