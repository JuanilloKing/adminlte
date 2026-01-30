@extends('layouts.app')

@section('content_header_title', 'Detalles del Empleado')

@section('content_body')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Header -->
            <div class="card border-0 shadow-lg mb-4" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); border-radius: 20px; padding: 30px;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="text-white mb-2" style="font-size: 2rem; font-weight: 700;">
                            <i class="fas fa-user me-3"></i>{{ $empleado->nombre }} {{ $empleado->apellidos }}
                        </h1>
                        <p class="text-light" style="opacity: 0.9;">ID: #{{ $empleado->id }}</p>
                    </div>
                </div>
            </div>

            <!-- Details Card -->
            <div class="card border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
                <div class="card-body p-5">
                    <!-- Datos Principales -->
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <h6 style="font-weight: 600; color: #333; margin-bottom: 10px;">
                                <i class="fas fa-envelope me-2" style="color: #fa709a;"></i>Email
                            </h6>
                            <p style="color: #666; font-size: 1rem;">{{ $empleado->email }}</p>
                        </div>
                        <div class="col-md-6 mb-4">
                            <h6 style="font-weight: 600; color: #333; margin-bottom: 10px;">
                                <i class="fas fa-phone me-2" style="color: #fa709a;"></i>Teléfono
                            </h6>
                            <p style="color: #666; font-size: 1rem;">{{ $empleado->telefono }}</p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <h6 style="font-weight: 600; color: #333; margin-bottom: 10px;">
                                <i class="fas fa-briefcase me-2" style="color: #fa709a;"></i>Cargo
                            </h6>
                            <p style="color: #666; font-size: 1rem;">{{ $empleado->cargo }}</p>
                        </div>
                        <div class="col-md-6 mb-4">
                            <h6 style="font-weight: 600; color: #333; margin-bottom: 10px;">
                                <i class="fas fa-toggle-on me-2" style="color: #fa709a;"></i>Estado
                            </h6>
                            <span class="badge" style="background: linear-gradient(135deg, {{ $empleado->activo == 1 ? '#84fab0 0%, #8fd3f4' : '#ff6b6b 0%, #ee5a6f' }} 100%); color: white; padding: 8px 12px; border-radius: 20px;">
                                {{ $empleado->activo == 1 ? 'Activo' : 'Inactivo' }}
                            </span>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <h6 style="font-weight: 600; color: #333; margin-bottom: 10px;">
                                <i class="fas fa-money-bill-wave me-2" style="color: #fa709a;"></i>Salario
                            </h6>
                            <p style="color: #666; font-size: 1rem;">${{ number_format($empleado->salario, 2) }}</p>
                        </div>
                        <div class="col-md-6 mb-4">
                            <h6 style="font-weight: 600; color: #333; margin-bottom: 10px;">
                                <i class="fas fa-calendar me-2" style="color: #fa709a;"></i>Fecha de Contratación
                            </h6>
                            <p style="color: #666; font-size: 1rem;">{{ \Carbon\Carbon::parse($empleado->fecha_contratacion)->format('d/m/Y') }}</p>
                        </div>
                    </div>

                    <!-- Timestamps -->
                    <div class="row text-muted" style="border-top: 1px solid #e0e0e0; padding-top: 20px; margin-top: 20px;">
                        <div class="col-md-6">
                            <small>
                                <i class="fas fa-calendar me-2"></i>
                                <strong>Creado:</strong> {{ $empleado->created_at->format('d/m/Y H:i') }}
                            </small>
                        </div>
                        <div class="col-md-6">
                            <small>
                                <i class="fas fa-sync me-2"></i>
                                <strong>Actualizado:</strong> {{ $empleado->updated_at->format('d/m/Y H:i') }}
                            </small>
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="d-flex gap-2 justify-content-center mt-5">
                        <a href="{{ route('empleados.index') }}" class="btn btn-lg" style="background: #f0f0f0; color: #333; border-radius: 12px; padding: 12px 30px; font-weight: 600; transition: all 0.3s ease; text-decoration: none;">
                            <i class="fas fa-arrow-left me-2"></i>Volver
                        </a>
                        <a href="{{ route('empleados.edit', $empleado->id) }}" class="btn btn-lg" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); color: white; border: none; border-radius: 12px; padding: 12px 40px; font-weight: 600; transition: all 0.3s ease; text-decoration: none;">
                            <i class="fas fa-edit me-2"></i>Editar
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
</style>
@endsection
