@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Registrar Nuevo Empleado</h2>
    <form action="{{ route('empleados.store') }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Nombre</label>
                <input type="text" name="nombre" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Apellidos</label>
                <input type="text" name="apellidos" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Cargo</label>
                <input type="text" name="cargo" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Salario</label>
                <input type="number" step="0.01" name="salario" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label>Fecha de Contratación</label>
                <input type="date" name="fecha_contratacion" class="form-control" required>
            </div>
        </div>
        <button type="submit" class="btn btn-success">Guardar Empleado</button>
        <a href="{{ route('empleados.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection