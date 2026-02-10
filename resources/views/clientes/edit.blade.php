@extends('layouts.app')

@section('content_header_title', 'Editar Cliente')

@section('content_body')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Header -->
            <div class="card border-0 shadow-lg mb-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 20px; padding: 30px;">
                <div>
                    <h1 class="text-white mb-2" style="font-size: 2rem; font-weight: 700;">
                        <i class="fas fa-edit me-3"></i>Editar Cliente
                    </h1>
                    <p class="text-light" style="opacity: 0.9;">Actualiza los datos del cliente</p>
                </div>
            </div>

            <!-- Form Card -->
            <div class="card border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
                <div class="card-body p-5">
                    <form action="{{ route('clientes.update', $cliente->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Nombre -->
                        <div class="mb-4">
                            <label for="nombre" class="form-label" style="font-weight: 600; color: #333; margin-bottom: 12px; font-size: 1rem;">
                                <i class="fas fa-user me-2" style="color: #667eea;"></i>Nombre
                            </label>
                            <input type="text" class="form-control @error('nombre') is-invalid @enderror" 
                                   id="nombre" name="nombre" value="{{ $cliente->nombre }}" required
                                   style="border-radius: 10px; border: 2px solid #e0e0e0; padding: 12px 15px; font-size: 1rem; transition: all 0.3s ease;">
                            @error('nombre')
                                <div class="invalid-feedback" style="display: block;">
                                    <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="mb-4">
                            <label for="email" class="form-label" style="font-weight: 600; color: #333; margin-bottom: 12px; font-size: 1rem;">
                                <i class="fas fa-envelope me-2" style="color: #667eea;"></i>Email
                            </label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                   id="email" name="email" value="{{ $cliente->email }}" required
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
                                <i class="fas fa-phone me-2" style="color: #667eea;"></i>Teléfono
                            </label>
                            <input type="text" class="form-control @error('telefono') is-invalid @enderror" 
                                   id="telefono" name="telefono" value="{{ $cliente->telefono }}" required
                                   style="border-radius: 10px; border: 2px solid #e0e0e0; padding: 12px 15px; font-size: 1rem; transition: all 0.3s ease;">
                            @error('telefono')
                                <div class="invalid-feedback" style="display: block;">
                                    <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Dirección -->
                        <div class="mb-4">
                            <label for="direccion" class="form-label" style="font-weight: 600; color: #333; margin-bottom: 12px; font-size: 1rem;">
                                <i class="fas fa-map-marker-alt me-2" style="color: #667eea;"></i>Dirección
                            </label>
                            <textarea class="form-control @error('direccion') is-invalid @enderror" 
                                      id="direccion" name="direccion" rows="3" required
                                      style="border-radius: 10px; border: 2px solid #e0e0e0; padding: 12px 15px; font-size: 1rem; transition: all 0.3s ease;">{{ $cliente->direccion }}</textarea>
                            @error('direccion')
                                <div class="invalid-feedback" style="display: block;">
                                    <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="foto" class="form-label" style="font-weight: 600; color: #333; margin-bottom: 12px; font-size: 1rem;">
                                <i class="fas fa-camera me-2" style="color: #667eea;"></i>Foto del cliente
                            </label>
                            <input type="file" class="form-control file-input @error('foto') is-invalid @enderror"
                                   id="foto" name="foto" accept="image/*"
                                   style="border-radius: 10px; border: 2px solid #e0e0e0; padding: 12px 15px; font-size: 1rem; transition: all 0.3s ease;">
                            @error('foto')
                                <div class="invalid-feedback" style="display: block;">
                                    <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                                </div>
                            @enderror
                            @if($cliente->foto)
                                <div class="mt-3">
                                    <img src="{{ asset('storage/' . $cliente->foto) }}" alt="Foto actual"
                                         style="width: 72px; height: 72px; border-radius: 50%; object-fit: cover; border: 2px solid #e0e0e0;">
                                </div>
                            @endif
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex gap-2 justify-content-center mt-5">
                            <a href="{{ route('clientes.index') }}" class="btn btn-lg" style="background: #f0f0f0; color: #333; border-radius: 12px; padding: 12px 30px; font-weight: 600; transition: all 0.3s ease; text-decoration: none;">
                                <i class="fas fa-arrow-left me-2"></i>Cancelar
                            </a>
                            <button type="submit" class="btn btn-lg" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; border-radius: 12px; padding: 12px 40px; font-weight: 600; transition: all 0.3s ease;">
                                <i class="fas fa-save me-2"></i>Actualizar Cliente
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    input:focus, textarea:focus {
        border-color: #667eea !important;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        outline: none;
    }
    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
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
