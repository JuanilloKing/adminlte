@extends('layouts.app')

@section('content_header_title', 'Crear Cliente')
@section('content_header_subtitle', 'Nuevo registro')

@section('content_body')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <!-- Back Button -->
            <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary mb-4" style="border-radius: 10px;">
                <i class="fas fa-arrow-left me-2"></i>Volver
            </a>

            <!-- Form Card -->
            <div class="card border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
                <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 30px; color: white;">
                    <h2 style="margin: 0; font-weight: 700;">
                        <i class="fas fa-user-plus me-2"></i>Crear Nuevo Cliente
                    </h2>
                    <p style="margin-top: 10px; opacity: 0.9;">Ingresa los datos del nuevo cliente</p>
                </div>

                <div class="card-body p-5">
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

                    <form action="{{ route('clientes.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-4">
                            <label for="nombre" class="form-label" style="font-weight: 600; color: #333; font-size: 0.95rem;">
                                <i class="fas fa-user me-2" style="color: #667eea;"></i>Nombre
                            </label>
                            <input type="text" class="form-control @error('nombre') is-invalid @enderror" 
                                   id="nombre" name="nombre" 
                                   value="{{ old('nombre') }}" required
                                   style="border-radius: 10px; border: 2px solid #e0e0e0; padding: 12px; transition: all 0.3s ease;">
                            @error('nombre')
                                <div class="invalid-feedback d-block" style="color: #e74c3c;">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="email" class="form-label" style="font-weight: 600; color: #333; font-size: 0.95rem;">
                                <i class="fas fa-envelope me-2" style="color: #667eea;"></i>Email
                            </label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                   id="email" name="email" 
                                   value="{{ old('email') }}" required
                                   style="border-radius: 10px; border: 2px solid #e0e0e0; padding: 12px; transition: all 0.3s ease;">
                            @error('email')
                                <div class="invalid-feedback d-block" style="color: #e74c3c;">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="telefono" class="form-label" style="font-weight: 600; color: #333; font-size: 0.95rem;">
                                <i class="fas fa-phone me-2" style="color: #667eea;"></i>Teléfono
                            </label>
                            <input type="text" class="form-control @error('telefono') is-invalid @enderror" 
                                   id="telefono" name="telefono" 
                                   value="{{ old('telefono') }}" required
                                   style="border-radius: 10px; border: 2px solid #e0e0e0; padding: 12px; transition: all 0.3s ease;">
                            @error('telefono')
                                <div class="invalid-feedback d-block" style="color: #e74c3c;">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="direccion" class="form-label" style="font-weight: 600; color: #333; font-size: 0.95rem;">
                                <i class="fas fa-map-marker-alt me-2" style="color: #667eea;"></i>Dirección
                            </label>
                            <input type="text" class="form-control @error('direccion') is-invalid @enderror" 
                                   id="direccion" name="direccion" 
                                   value="{{ old('direccion') }}"
                                   style="border-radius: 10px; border: 2px solid #e0e0e0; padding: 12px; transition: all 0.3s ease;">
                            @error('direccion')
                                <div class="invalid-feedback d-block" style="color: #e74c3c;">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="foto" class="form-label" style="font-weight: 600; color: #333; font-size: 0.95rem;">
                                <i class="fas fa-camera me-2" style="color: #667eea;"></i>Foto del cliente
                            </label>
                            <input type="file" class="form-control file-input @error('foto') is-invalid @enderror"
                                   id="foto" name="foto" accept="image/*"
                                   style="border-radius: 10px; border: 2px solid #e0e0e0; padding: 12px; transition: all 0.3s ease;">
                            @error('foto')
                                <div class="invalid-feedback d-block" style="color: #e74c3c;">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-3 mt-5">
                            <button type="submit" class="btn btn-lg flex-grow-1" 
                                    style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; border-radius: 10px; font-weight: 600; padding: 12px;">
                                <i class="fas fa-save me-2"></i>Guardar Cliente
                            </button>
                            <a href="{{ route('clientes.index') }}" class="btn btn-lg btn-outline-secondary" 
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

    .file-input {
        padding: 6px 12px;
        height: auto;
        line-height: 1.4;
    }

    .file-input::-webkit-file-upload-button {
        margin-right: 10px;
    }
</style>
@endsection