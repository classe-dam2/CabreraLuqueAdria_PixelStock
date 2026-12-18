<div>
    <!-- Simplicity is the consequence of refined emotions. - Jean D'Alembert -->
</div>
{{-- PLANTILLA DE LLISTAT: copia-la a la carpeta del teu model i canvia els camps --}}
{{-- El controlador li ha de passar $elements amb compact('elements') --}}
@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3">Productes @isset($plataforma) de {{ $plataforma->value }} @endisset</h1>

    </div>

    <table class="table table-striped bg-white">
        <thead>
        <tr>
            <th>SKU</th>
            <th>Nom</th>
            <th>Plataforma</th>
            <th>Preu</th>
            <th>Categoria</th>

        </tr>
        </thead>
        <tbody>
        @forelse ($elements as $element)
            <tr>
                <td>{{ $element->sku }}</td>
                <td>{{ $element->nom }}</td>
                <td>{{ $element->plataforma }}</td>
                <td>{{ $element->preu_venda }}€</td>
                <td>{{ $element->categoria->nom }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="3" class="text-muted">No hi ha cap element.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
@endsection
