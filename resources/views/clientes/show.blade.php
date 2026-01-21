@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Detalles del Cliente</h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label>Nombre:</label>
                        <p>{{ $cliente->nombre }}</p>
                    </div>
                    <div class="form-group">
                        <label>Email:</label>
                        <p>{{ $cliente->email }}</p>
                    </div>
                    <div class="form-group">
                        <label>Teléfono:</label>
                        <p>{{ $cliente->telefono }}</p>
                    </div>
                    <div class="form-group">
                        <label>Dirección:</label>
                        <p>{{ $cliente->direccion }}</p>
                    </div>
                    <div class="form-group">
                        <label>Fecha de Creación:</label>
                        <p>{{ $cliente->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="{{ route('clientes.edit', $cliente->id) }}" class="btn btn-warning">Editar</a>
                    <a href="{{ route('clientes.index') }}" class="btn btn-secondary">Volver</a>
                    <form action="{{ route('clientes.destroy', $cliente->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('¿Está seguro?')">Eliminar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection