@extends('layouts.app')

@section('content_header_title', 'Editar Empleado')

@section('content_body')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Header -->
            <div class="card border-0 shadow-lg mb-4" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); border-radius: 20px; padding: 30px;">
                <div>
                    <h1 class="text-white mb-2" style="font-size: 2rem; font-weight: 700;">
                        <i class="fas fa-edit me-3"></i>Editar Empleado
                    </h1>
                    <p class="text-light" style="opacity: 0.9;">Actualiza los datos del empleado</p>
                </div>
            </div>

            <!-- Form Card -->
            <div class="card border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
                <div class="card-body p-5 vh-100">
                    <form action="{{ route('empleados.update', $empleado->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Nombre -->
                        <div class="mb-4">
                            <label for="nombre" class="form-label" style="font-weight: 600; color: #333; margin-bottom: 12px; font-size: 1rem;">
                                <i class="fas fa-user me-2" style="color: #fa709a;"></i>Nombre
                            </label>
                            <input type="text" class="form-control @error('nombre') is-invalid @enderror" 
                                   id="nombre" name="nombre" value="{{ $empleado->nombre }}" required
                                   style="border-radius: 10px; border: 2px solid #e0e0e0; padding: 12px 15px; font-size: 1rem; transition: all 0.3s ease;">
                            @error('nombre')
                                <div class="invalid-feedback" style="display: block;">
                                    <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Apellido -->
                        <div class="mb-4">
                            <label for="apellidos" class="form-label" style="font-weight: 600; color: #333; margin-bottom: 12px; font-size: 1rem;">
                                <i class="fas fa-user me-2" style="color: #fa709a;"></i>Apellidos
                            </label>
                            <input type="text" class="form-control @error('apellidos') is-invalid @enderror" 
                                   id="apellidos" name="apellidos" value="{{ $empleado->apellidos }}" required
                                   style="border-radius: 10px; border: 2px solid #e0e0e0; padding: 12px 15px; font-size: 1rem; transition: all 0.3s ease;">
                            @error('apellidos')
                                <div class="invalid-feedback" style="display: block;">
                                    <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="mb-4">
                            <label for="email" class="form-label" style="font-weight: 600; color: #333; margin-bottom: 12px; font-size: 1rem;">
                                <i class="fas fa-envelope me-2" style="color: #fa709a;"></i>Email
                            </label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                   id="email" name="email" value="{{ $empleado->email }}" required
                                   style="border-radius: 10px; border: 2px solid #e0e0e0; padding: 12px 15px; font-size: 1rem; transition: all 0.3s ease;">
                            @error('email')
                                <div class="invalid-feedback" style="display: block;">
                                    <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Teléfono -->
                        <div class="mb-4">
                            <label for="telefono" class="form-label" style="font-weight: 600; color: #333; margin-bottom: 12px; font-size: 1rem;">
                                <i class="fas fa-phone me-2" style="color: #fa709a;"></i>Teléfono
                            </label>
                            <input type="text" class="form-control @error('telefono') is-invalid @enderror" 
                                   id="telefono" name="telefono" value="{{ $empleado->telefono }}" required
                                   style="border-radius: 10px; border: 2px solid #e0e0e0; padding: 12px 15px; font-size: 1rem; transition: all 0.3s ease;">
                            @error('telefono')
                                <div class="invalid-feedback" style="display: block;">
                                    <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Cargo -->
                        <div class="mb-4">
                            <label for="cargo" class="form-label" style="font-weight: 600; color: #333; margin-bottom: 12px; font-size: 1rem;">
                                <i class="fas fa-briefcase me-2" style="color: #fa709a;"></i>Cargo
                            </label>
                            <input type="text" class="form-control @error('cargo') is-invalid @enderror" 
                                   id="cargo" name="cargo" value="{{ $empleado->cargo }}" required
                                   style="border-radius: 10px; border: 2px solid #e0e0e0; padding: 12px 15px; font-size: 1rem; transition: all 0.3s ease;">
                            @error('cargo')
                                <div class="invalid-feedback" style="display: block;">
                                    <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Salario -->
                        <div class="mb-4">
                            <label for="salario" class="form-label" style="font-weight: 600; color: #333; margin-bottom: 12px; font-size: 1rem;">
                                <i class="fas fa-money-bill-wave me-2" style="color: #fa709a;"></i>Salario
                            </label>
                            <input type="number" step="0.01" class="form-control @error('salario') is-invalid @enderror" 
                                   id="salario" name="salario" value="{{ $empleado->salario }}"
                                   style="border-radius: 10px; border: 2px solid #e0e0e0; padding: 12px 15px; font-size: 1rem; transition: all 0.3s ease;">
                            @error('salario')
                                <div class="invalid-feedback" style="display: block;">
                                    <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Fecha de Contratación -->
                        <div class="mb-4">
                            <label for="fecha_contratacion" class="form-label" style="font-weight: 600; color: #333; margin-bottom: 12px; font-size: 1rem;">
                                <i class="fas fa-calendar me-2" style="color: #fa709a;"></i>Fecha de Contratación
                            </label>
                            <input type="date" class="form-control @error('fecha_contratacion') is-invalid @enderror" 
                                   id="fecha_contratacion" name="fecha_contratacion" value="{{ $empleado->fecha_contratacion }}" required
                                   style="border-radius: 10px; border: 2px solid #e0e0e0; padding: 12px 15px; font-size: 1rem; transition: all 0.3s ease;">
                            @error('fecha_contratacion')
                                <div class="invalid-feedback" style="display: block;">
                                    <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Estado -->
                        <div class="form-group mb-4">
                            <label for="activo" style="font-weight: 600; color: #333;">
                                <i class="fas fa-toggle-on me-2" style="color: #fa709a;"></i>Estado
                            </label>
                            
                            <select class="form-control select2 @error('activo') is-invalid @enderror" 
                                    id="activo" 
                                    name="activo" 
                                    required>
                                <option value="1" {{ $empleado->activo == 1 ? 'selected' : '' }}>Activo</option>
                                <option value="0" {{ $empleado->activo == 0 ? 'selected' : '' }}>Inactivo</option>
                            </select>

                            @error('activo')
                                <span class="invalid-feedback" role="alert" style="display: block;">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="row mt-5">
                            <div class="col-md-6">
                                <a href="{{ route('empleados.index') }}" class="btn btn-block btn-default">
                                    <i class="fas fa-times-circle"></i> Cancelar
                                </a>
                            </div>
                            <div class="col-md-6">
                                <button type="submit" class="btn btn-block text-white" style="background-color: #fa709a;">
                                    <i class="fas fa-save"></i> Guardar Cambios
                                </button>
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex gap-2 justify-content-center mt-5">
                            <a href="{{ route('empleados.index') }}" class="btn btn-lg" style="background: #f0f0f0; color: #333; border-radius: 12px; padding: 12px 30px; font-weight: 600; transition: all 0.3s ease; text-decoration: none;">
                                <i class="fas fa-arrow-left me-2"></i>Cancelar
                            </a>
                            <button type="submit" class="btn btn-lg" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); color: white; border: none; border-radius: 12px; padding: 12px 40px; font-weight: 600; transition: all 0.3s ease;">
                                <i class="fas fa-save me-2"></i>Actualizar Empleado
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    input:focus, textarea:focus, select:focus {
        border-color: #fa709a !important;
        box-shadow: 0 0 0 0.2rem rgba(250, 112, 154, 0.25);
        outline: none;
    }
    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
</style>
@endsection
