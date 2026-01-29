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
                <div class="card-body p-5">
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
                            <label for="apellido" class="form-label" style="font-weight: 600; color: #333; margin-bottom: 12px; font-size: 1rem;">
                                <i class="fas fa-user me-2" style="color: #fa709a;"></i>Apellido
                            </label>
                            <input type="text" class="form-control @error('apellido') is-invalid @enderror" 
                                   id="apellido" name="apellido" value="{{ $empleado->apellido }}" required
                                   style="border-radius: 10px; border: 2px solid #e0e0e0; padding: 12px 15px; font-size: 1rem; transition: all 0.3s ease;">
                            @error('apellido')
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

                        <!-- Puesto -->
                        <div class="mb-4">
                            <label for="puesto" class="form-label" style="font-weight: 600; color: #333; margin-bottom: 12px; font-size: 1rem;">
                                <i class="fas fa-briefcase me-2" style="color: #fa709a;"></i>Puesto
                            </label>
                            <input type="text" class="form-control @error('puesto') is-invalid @enderror" 
                                   id="puesto" name="puesto" value="{{ $empleado->puesto }}" required
                                   style="border-radius: 10px; border: 2px solid #e0e0e0; padding: 12px 15px; font-size: 1rem; transition: all 0.3s ease;">
                            @error('puesto')
                                <div class="invalid-feedback" style="display: block;">
                                    <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Estado -->
                        <div class="mb-4">
                            <label for="estado" class="form-label" style="font-weight: 600; color: #333; margin-bottom: 12px; font-size: 1rem;">
                                <i class="fas fa-toggle-on me-2" style="color: #fa709a;"></i>Estado
                            </label>
                            <select class="form-control @error('estado') is-invalid @enderror" 
                                    id="estado" name="estado" required
                                    style="border-radius: 10px; border: 2px solid #e0e0e0; padding: 12px 15px; font-size: 1rem; transition: all 0.3s ease;">
                                <option value="activo" {{ $empleado->estado === 'activo' ? 'selected' : '' }}>Activo</option>
                                <option value="inactivo" {{ $empleado->estado === 'inactivo' ? 'selected' : '' }}>Inactivo</option>
                            </select>
                            @error('estado')
                                <div class="invalid-feedback" style="display: block;">
                                    <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                                </div>
                            @enderror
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
