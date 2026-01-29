@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow">
        <div class="card-header bg-info text-white">
            <h4>Detalles del Pedido: {{ $pedido->numero_pedido }}</h4>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Cliente:</strong> {{ $pedido->cliente->nombre }}</p>
                    <p><strong>Email Cliente:</strong> {{ $pedido->cliente->email }}</p>
                    <p><strong>Fecha del Pedido:</strong> {{ $pedido->fecha }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Importe Total:</strong> {{ number_format($pedido->total, 2) }} €</p>
                    <p><strong>Estado:</strong> {{ $pedido->estado }}</p>
                    <p><strong>Notas:</strong> {{ $pedido->notas ?? 'Sin observaciones' }}</p>
                </div>
            </div>
        </div>
        <div class="card-footer text-end">
            <a href="{{ route('pedidos.index') }}" class="btn btn-secondary">Volver</a>
            <a href="{{ route('pedidos.edit', $pedido->id) }}" class="btn btn-warning">Editar</a>
        </div>
    </div>
</div>
@endsection