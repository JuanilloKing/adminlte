@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Nuevo Pedido</h2>
    <form action="{{ route('pedidos.store') }}" method="POST" class="card p-4 shadow-sm">
        @csrf
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Cliente</label>
                <select name="cliente_id" class="form-select" required>
                    <option value="">Seleccione un cliente...</option>
                    @foreach($clientes as $cliente)
                        <option value="{{ $cliente->id }}">{{ $cliente->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Código de Pedido</label>
                <input type="text" name="numero_pedido" class="form-control" placeholder="PED-100" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Fecha</label>
                <input type="date" name="fecha" class="form-control" value="{{ date('Y-m-d') }}" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Total (€)</label>
                <input type="number" step="0.01" name="total" class="form-control" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Estado</label>
                <select name="estado" class="form-select">
                    <option value="Pendiente">Pendiente</option>
                    <option value="Pagado">Pagado</option>
                    <option value="Cancelado">Cancelado</option>
                </select>
            </div>
            <div class="col-md-12 mb-3">
                <label class="form-label">Notas</label>
                <textarea name="notas" class="form-control" rows="3"></textarea>
            </div>
        </div>
        <div class="mt-3">
            <button type="submit" class="btn btn-success">Guardar Pedido</button>
            <a href="{{ route('pedidos.index') }}" class="btn btn-secondary">Volver</a>
        </div>
    </form>
</div>
@endsection