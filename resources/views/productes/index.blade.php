
@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3">
            @isset($plataforma)
                Productes de {{ $plataforma->value }}
            @else
                Productes
            @endisset
        </h1>
    </div>

    <p>
        {{ $elements->count() }}
        {{ $elements->count() === 1 ? 'producte' : 'productes' }}
    </p>

    <table class="table table-striped bg-white">
        <thead>
        <tr>
            <th>SKU</th>
            <th>Nom</th>
            <th>Plataforma</th>
            <th>Preu de venda</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($elements as $element)
            <tr>
                <td>{{ $element->sku }}</td>
                <td>{{ $element->nom }}</td>
                <td>{{ $element->plataforma->value }}</td>
                <td>
                    {{ number_format($element->preu_venda, 2, ',', '.') }} €
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="text-muted">
                    No hi ha cap producte.
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
@endsection
