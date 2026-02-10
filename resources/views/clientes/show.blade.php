@extends('layouts.app')

@section('content_header_title', 'Detalle Cliente')
@section('content_header_subtitle', $cliente->nombre)

@section('content_body')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <!-- Back Button -->
            <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary mb-4" style="border-radius: 10px;">
                <i class="fas fa-arrow-left me-2"></i>Volver
            </a>

            <!-- Cliente Card -->
            <div class="card border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
                <!-- Header with Gradient -->
                <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 30px; color: white;">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h2 style="margin: 0; font-weight: 700;">
                                <i class="fas fa-user me-2"></i>{{ $cliente->nombre }}
                            </h2>
                            <p style="margin-top: 10px; opacity: 0.9; margin-bottom: 0;">Información del cliente</p>
                        </div>
                    </div>
                </div>

                <div class="card-body p-5">
                    <!-- Info Grid -->
                    <div class="row mb-5">
                        <!-- Email -->
                        <div class="col-md-6 mb-4">
                            <div style="background: #f8f9fa; padding: 20px; border-radius: 15px;">
                                <label style="font-weight: 600; color: #667eea; font-size: 0.85rem; text-transform: uppercase;">
                                    <i class="fas fa-envelope me-2"></i>Email
                                </label>
                                <p style="margin-top: 10px; margin-bottom: 0; font-size: 1.1rem; font-weight: 600; color: #333;">
                                    {{ $cliente->email }}
                                </p>
                            </div>
                        </div>

                        <!-- Teléfono -->
                        <div class="col-md-6 mb-4">
                            <div style="background: #f8f9fa; padding: 20px; border-radius: 15px;">
                                <label style="font-weight: 600; color: #667eea; font-size: 0.85rem; text-transform: uppercase;">
                                    <i class="fas fa-phone me-2"></i>Teléfono
                                </label>
                                <p style="margin-top: 10px; margin-bottom: 0; font-size: 1.1rem; font-weight: 600; color: #333;">
                                    {{ $cliente->telefono }}
                                </p>
                            </div>
                        </div>

                        <!-- Dirección -->
                        <div class="col-md-12 mb-4">
                            <div style="background: #f8f9fa; padding: 20px; border-radius: 15px;">
                                <label style="font-weight: 600; color: #667eea; font-size: 0.85rem; text-transform: uppercase;">
                                    <i class="fas fa-map-marker-alt me-2"></i>Dirección
                                </label>
                                <p style="margin-top: 10px; margin-bottom: 0; font-size: 1.1rem; font-weight: 600; color: #333;">
                                    {{ $cliente->direccion ?? 'N/A' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Metadata -->
                    <div style="background: #f8f9fa; padding: 15px; border-radius: 10px; margin-top: 20px;">
                        <p style="margin: 0; color: #999; font-size: 0.85rem;">
                            <i class="fas fa-info-circle me-2"></i>
                            Creado: {{ $cliente->created_at->format('d/m/Y H:i') }} | 
                            Actualizado: {{ $cliente->updated_at->format('d/m/Y H:i') }}
                        </p>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex gap-3 mt-5">
                        <a href="{{ route('clientes.edit', $cliente->id) }}" class="btn btn-lg flex-grow-1" 
                           style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; border: none; border-radius: 10px; font-weight: 600; padding: 12px;">
                            <i class="fas fa-edit me-2"></i>Editar
                        </a>
                        @if(auth()->check() && auth()->user()->isAdmin())
                            <form action="{{ route('clientes.destroy', $cliente->id) }}" method="POST" class="flex-grow-1" 
                                  onsubmit="return confirm('¿Estás seguro?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-lg w-100" 
                                        style="background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%); color: white; border: none; border-radius: 10px; font-weight: 600; padding: 12px;">
                                    <i class="fas fa-trash me-2"></i>Eliminar
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection