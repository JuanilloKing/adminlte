@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Editar Empleado: {{ $empleado->nombre }}</h2>
<form action="{{ route('empleados.update', $empleado->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Nombre</label>
        <input type="text" name="nombre" value="{{ $empleado->nombre }}" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Cargo</label>
        <input type="text" name="cargo" value="{{ $empleado->cargo }}" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Salario</label>
        <input type="number" step="0.01" name="salario" value="{{ $empleado->salario }}" class="form-control">
    </div>

    <div class="mb-3">
        <label>Fecha de Contratación</label>
        <input type="date" name="fecha_contratacion" value="{{ $empleado->fecha_contratacion }}" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Estado</label>
        <select name="activo" class="form-control">
            <option value="1" {{ $empleado->activo ? 'selected' : '' }}>Activo</option>
            <option value="0" {{ !$empleado->activo ? 'selected' : '' }}>Inactivo</option>
        </select>
    </div>

    <button type="submit" class="btn btn-primary">Actualizar Empleado</button>
</form></div>
@endsection