@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between mb-3">
        <h2>Gestión de Pedidos</h2>
        <a href="{{ route('pedidos.create') }}" class="btn btn-primary">Nuevo Pedido</a>
    </div>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Nº Pedido</th>
                <th>Cliente</th>
                <th>Fecha</th>
                <th>Total</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pedidos as $pedido)
            <tr>
                <td>{{ $pedido->numero_pedido }}</td>
                <td>{{ $pedido->cliente->nombre }}</td>
                <td>{{ $pedido->fecha }}</td>
                <td>{{ number_format($pedido->total, 2) }}€</td>
                <td>
                    <span class="badge {{ $pedido->estado == 'Pagado' ? 'bg-success' : ($pedido->estado == 'Pendiente' ? 'bg-warning text-dark' : 'bg-danger') }}">
                        {{ $pedido->estado }}
                    </span>
                </td>
                <td>
                    <form action="{{ route('pedidos.destroy', $pedido->id) }}" method="POST">
                        <a href="{{ route('pedidos.show', $pedido->id) }}" class="btn btn-sm btn-info">Ver</a>
                        <a href="{{ route('pedidos.edit', $pedido->id) }}" class="btn btn-sm btn-warning">Editar</a>
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Borrar pedido?')">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection