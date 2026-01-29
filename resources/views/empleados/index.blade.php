@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between mb-3">
        <h2>Listado de Empleados</h2>
        <a href="{{ route('empleados.create') }}" class="btn btn-primary">Nuevo Empleado</a>
    </div>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Cargo</th>
                <th>Email</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($empleados as $empleado)
            <tr>
                <td>{{ $empleado->nombre }} {{ $empleado->apellidos }}</td>
                <td>{{ $empleado->cargo }}</td>
                <td>{{ $empleado->email }}</td>
                <td>
                    <span class="badge {{ $empleado->activo ? 'bg-success' : 'bg-danger' }}">
                        {{ $empleado->activo ? 'Activo' : 'Inactivo' }}
                    </span>
                </td>
                <td>
                    <form action="{{ route('empleados.destroy', $empleado->id) }}" method="POST">
                        <a href="{{ route('empleados.show', $empleado->id) }}" class="btn btn-sm btn-info">Ver</a>
                        <a href="{{ route('empleados.edit', $empleado->id) }}" class="btn btn-sm btn-warning">Editar</a>
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Borrar empleado?')">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection