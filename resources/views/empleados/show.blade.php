@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">
            <h3>Ficha del Empleado</h3>
        </div>
        <div class="card-body">
            <p><strong>ID:</strong> {{ $empleado->id }}</p>
            <p><strong>Nombre Completo:</strong> {{ $empleado->nombre }} {{ $empleado->apellidos }}</p>
            <p><strong>Email:</strong> {{ $empleado->email }}</p>
            <p><strong>Cargo:</strong> {{ $empleado->cargo }}</p>
            <p><strong>Salario:</strong> {{ number_format($empleado->salario, 2) }}€</p>
            <p><strong>Fecha de Alta:</strong> {{ $empleado->fecha_contratacion }}</p>
        </div>
        <div class="card-footer">
            <a href="{{ route('empleados.index') }}" class="btn btn-secondary">Volver al listado</a>
            <a href="{{ route('empleados.edit', $empleado->id) }}" class="btn btn-warning">Editar Datos</a>
        </div>
    </div>
</div>
@endsection