@extends('layouts.app')

@section('content_header_title', 'Editar Producto')

@section('content_body')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Header -->
            <div class="card border-0 shadow-lg mb-4" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); border-radius: 20px; padding: 30px;">
                <div>
                    <h1 class="text-white mb-2" style="font-size: 2rem; font-weight: 700;">
                        <i class="fas fa-edit me-3"></i>Editar Producto
                    </h1>
                    <p class="text-light" style="opacity: 0.9;">Actualiza los detalles del producto</p>
                </div>
            </div>

            <!-- Form Card -->
            <div class="card border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
                <div class="card-body p-5">
                    <form action="{{ route('productos.update', $producto->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Nombre -->
                        <div class="mb-4">
                            <label for="nombre" class="form-label" style="font-weight: 600; color: #333; margin-bottom: 12px; font-size: 1rem;">
                                <i class="fas fa-box me-2" style="color: #f5576c;"></i>Nombre del Producto
                            </label>
                            <input type="text" class="form-control @error('nombre') is-invalid @enderror" 
                                   id="nombre" name="nombre" value="{{ $producto->nombre }}" required
                                   style="border-radius: 10px; border: 2px solid #e0e0e0; padding: 12px 15px; font-size: 1rem; transition: all 0.3s ease;">
                            @error('nombre')
                                <div class="invalid-feedback" style="display: block;">
                                    <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Descripción -->
                        <div class="mb-4">
                            <label for="descripcion" class="form-label" style="font-weight: 600; color: #333; margin-bottom: 12px; font-size: 1rem;">
                                <i class="fas fa-align-left me-2" style="color: #f5576c;"></i>Descripción
                            </label>
                            <textarea class="form-control @error('descripcion') is-invalid @enderror" 
                                      id="descripcion" name="descripcion" rows="4" required
                                      style="border-radius: 10px; border: 2px solid #e0e0e0; padding: 12px 15px; font-size: 1rem; transition: all 0.3s ease;">{{ $producto->descripcion }}</textarea>
                            @error('descripcion')
                                <div class="invalid-feedback" style="display: block;">
                                    <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="row">
                            <!-- Precio -->
                            <div class="col-md-6 mb-4">
                                <label for="precio" class="form-label" style="font-weight: 600; color: #333; margin-bottom: 12px; font-size: 1rem;">
                                    <i class="fas fa-dollar-sign me-2" style="color: #f5576c;"></i>Precio
                                </label>
                                <input type="number" class="form-control @error('precio') is-invalid @enderror" 
                                       id="precio" name="precio" value="{{ $producto->precio }}" step="0.01" required
                                       style="border-radius: 10px; border: 2px solid #e0e0e0; padding: 12px 15px; font-size: 1rem; transition: all 0.3s ease;">
                                @error('precio')
                                    <div class="invalid-feedback" style="display: block;">
                                        <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Stock -->
                            <div class="col-md-6 mb-4">
                                <label for="stock" class="form-label" style="font-weight: 600; color: #333; margin-bottom: 12px; font-size: 1rem;">
                                    <i class="fas fa-cubes me-2" style="color: #f5576c;"></i>Stock
                                </label>
                                <input type="number" class="form-control @error('stock') is-invalid @enderror" 
                                       id="stock" name="stock" value="{{ $producto->stock }}" required
                                       style="border-radius: 10px; border: 2px solid #e0e0e0; padding: 12px 15px; font-size: 1rem; transition: all 0.3s ease;">
                                @error('stock')
                                    <div class="invalid-feedback" style="display: block;">
                                        <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="ficha_pdf" class="form-label" style="font-weight: 600; color: #333; margin-bottom: 12px; font-size: 1rem;">
                                <i class="fas fa-file-pdf me-2" style="color: #f5576c;"></i>Ficha PDF (opcional)
                            </label>
                            <input type="file" class="form-control file-input @error('ficha_pdf') is-invalid @enderror"
                                   id="ficha_pdf" name="ficha_pdf" accept="application/pdf"
                                   style="border-radius: 10px; border: 2px solid #e0e0e0; padding: 12px 15px; font-size: 1rem; transition: all 0.3s ease;">
                            @error('ficha_pdf')
                                <div class="invalid-feedback" style="display: block;">
                                    <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                                </div>
                            @enderror
                            @if($producto->ficha_pdf)
                                <div class="mt-3">
                                    <a href="{{ asset('storage/' . $producto->ficha_pdf) }}" target="_blank" class="btn btn-sm"
                                       style="background: #f0f0f0; color: #333; border-radius: 10px; padding: 8px 14px; text-decoration: none;">
                                        <i class="fas fa-file-pdf me-2"></i>Ver PDF actual
                                    </a>
                                    @if(auth()->check() && auth()->user()->isAdmin())
                                        <form action="{{ route('productos.pdf.destroy', $producto->id) }}" method="POST" style="display: inline-block; margin-left: 8px;" onsubmit="return confirm('¿Eliminar el PDF?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm"
                                                    style="background: #ff6b6b; color: #fff; border-radius: 10px; padding: 8px 14px; border: none;">
                                                <i class="fas fa-trash me-2"></i>Eliminar PDF
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            @endif
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex gap-2 justify-content-center mt-5">
                            <a href="{{ route('productos.index') }}" class="btn btn-lg" style="background: #f0f0f0; color: #333; border-radius: 12px; padding: 12px 30px; font-weight: 600; transition: all 0.3s ease; text-decoration: none;">
                                <i class="fas fa-arrow-left me-2"></i>Cancelar
                            </a>
                            <button type="submit" class="btn btn-lg" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; border: none; border-radius: 12px; padding: 12px 40px; font-weight: 600; transition: all 0.3s ease;">
                                <i class="fas fa-save me-2"></i>Actualizar Producto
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
        border-color: #f5576c !important;
        box-shadow: 0 0 0 0.2rem rgba(245, 87, 108, 0.25);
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
