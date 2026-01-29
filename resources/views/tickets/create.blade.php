@extends('layouts.app')

@section('content_header_title', 'Crear Ticket')
@section('content_header_subtitle', 'Nuevo registro')

@section('content_body')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <!-- Back Button -->
            <a href="{{ route('tickets.index') }}" class="btn btn-outline-secondary mb-4" style="border-radius: 10px;">
                <i class="fas fa-arrow-left me-2"></i>Volver
            </a>

            <!-- Form Card -->
            <div class="card border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
                <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 30px; color: white;">
                    <h2 style="margin: 0; font-weight: 700;">
                        <i class="fas fa-plus-circle me-2"></i>Crear Nuevo Ticket
                    </h2>
                    <p style="margin-top: 10px; opacity: 0.9;">Ingresa los datos del nuevo ticket</p>
                </div>

                <div class="card-body p-5">
                    <!-- Validation Errors -->
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius: 15px; border: none;">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            <strong>Error de validación:</strong>
                            <ul style="margin-top: 10px; margin-bottom: 0;">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('tickets.store') }}" method="POST">
                        @csrf

                        <!-- Número de Factura -->
                        <div class="mb-4">
                            <label for="numero_factura" class="form-label" style="font-weight: 600; color: #333; font-size: 0.95rem;">
                                <i class="fas fa-hashtag me-2" style="color: #667eea;"></i>Número de Factura
                            </label>
                            <input type="text" class="form-control @error('numero_factura') is-invalid @enderror" 
                                   id="numero_factura" name="numero_factura" 
                                   value="{{ old('numero_factura') }}" required
                                   style="border-radius: 10px; border: 2px solid #e0e0e0; padding: 12px; transition: all 0.3s ease;"
                                   placeholder="FACT-001">
                            @error('numero_factura')
                                <div class="invalid-feedback d-block" style="color: #e74c3c;">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Cliente -->
                        <div class="mb-4">
                            <label for="cliente_id" class="form-label" style="font-weight: 600; color: #333; font-size: 0.95rem;">
                                <i class="fas fa-user me-2" style="color: #667eea;"></i>Cliente
                            </label>
                            <select class="form-select @error('cliente_id') is-invalid @enderror" 
                                    id="cliente_id" name="cliente_id" required
                                    style="border-radius: 10px; border: 2px solid #e0e0e0; padding: 12px; transition: all 0.3s ease;">
                                <option value="">-- Seleccionar Cliente --</option>
                                @foreach($clientes as $cliente)
                                    <option value="{{ $cliente->id }}" {{ old('cliente_id') == $cliente->id ? 'selected' : '' }}>
                                        {{ $cliente->nombre }}
                                    </option>
                                @endforeach
                            </select>
                            @error('cliente_id')
                                <div class="invalid-feedback d-block" style="color: #e74c3c;">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Fecha -->
                        <div class="mb-4">
                            <label for="fecha" class="form-label" style="font-weight: 600; color: #333; font-size: 0.95rem;">
                                <i class="fas fa-calendar me-2" style="color: #667eea;"></i>Fecha
                            </label>
                            <input type="date" class="form-control @error('fecha') is-invalid @enderror" 
                                   id="fecha" name="fecha" 
                                   value="{{ old('fecha') }}" required
                                   style="border-radius: 10px; border: 2px solid #e0e0e0; padding: 12px; transition: all 0.3s ease;">
                            @error('fecha')
                                <div class="invalid-feedback d-block" style="color: #e74c3c;">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Total -->
                        <div class="mb-4">
                            <label for="total" class="form-label" style="font-weight: 600; color: #333; font-size: 0.95rem;">
                                <i class="fas fa-dollar-sign me-2" style="color: #667eea;"></i>Total
                            </label>
                            <input type="number" class="form-control @error('total') is-invalid @enderror" 
                                   id="total" name="total" 
                                   value="{{ old('total') }}" step="0.01" min="0" required
                                   style="border-radius: 10px; border: 2px solid #e0e0e0; padding: 12px; transition: all 0.3s ease;"
                                   placeholder="0.00">
                            @error('total')
                                <div class="invalid-feedback d-block" style="color: #e74c3c;">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Estado -->
                        <div class="mb-4">
                            <label for="estado" class="form-label" style="font-weight: 600; color: #333; font-size: 0.95rem;">
                                <i class="fas fa-flag me-2" style="color: #667eea;"></i>Estado
                            </label>
                            <select class="form-select @error('estado') is-invalid @enderror" 
                                    id="estado" name="estado" required
                                    style="border-radius: 10px; border: 2px solid #e0e0e0; padding: 12px; transition: all 0.3s ease;">
                                <option value="">-- Seleccionar Estado --</option>
                                <option value="Pagada" {{ old('estado') == 'Pagada' ? 'selected' : '' }}>Pagada</option>
                                <option value="Pendiente" {{ old('estado') == 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
                                <option value="Cancelada" {{ old('estado') == 'Cancelada' ? 'selected' : '' }}>Cancelada</option>
                            </select>
                            @error('estado')
                                <div class="invalid-feedback d-block" style="color: #e74c3c;">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex gap-3 mt-5">
                            <button type="submit" class="btn btn-lg flex-grow-1" 
                                    style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; border-radius: 10px; font-weight: 600; padding: 12px;">
                                <i class="fas fa-save me-2"></i>Guardar Ticket
                            </button>
                            <a href="{{ route('tickets.index') }}" class="btn btn-lg btn-outline-secondary" 
                               style="border-radius: 10px; border: 2px solid #e0e0e0; font-weight: 600; padding: 12px;">
                                <i class="fas fa-times me-2"></i>Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .form-control:focus,
    .form-select:focus {
        border-color: #667eea !important;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25) !important;
    }

    .form-control:hover,
    .form-select:hover {
        border-color: #667eea !important;
    }
</style>
@endsection
