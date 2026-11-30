<header class="topo">
    <div class="contentor">
        <nav aria-label="Navegação principal">
            <a href="{{ route('inicio') }}" class="marca">{{ config('app.name') }}</a>
            <ul>
                <li><a href="{{ route('inicio') }}"
                    @if (request()->routeIs('inicio')) aria-current="page" @endif>Início</a></li>
                <li><a href="{{ route('viaturas.index') }}"
                    @if (request()->routeIs('viaturas.*')) aria-current="page" @endif>Viaturas</a></li>
                <li><a href="{{ route('marcas.index') }}"
                    @if (request()->routeIs('marcas.*')) aria-current="page" @endif>Marcas</a></li>
            </ul>
        </nav>
    </div>
</header>