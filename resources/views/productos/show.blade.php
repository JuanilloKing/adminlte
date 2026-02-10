@extends('layouts.app')

@section('content_header_title', 'Detalles del Producto')

@section('content_body')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Header -->
            <div class="card border-0 shadow-lg mb-4" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); border-radius: 20px; padding: 30px;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="text-white mb-2" style="font-size: 2rem; font-weight: 700;">
                            <i class="fas fa-box me-3"></i>{{ $producto->nombre }}
                        </h1>
                        <p class="text-light" style="opacity: 0.9;">ID: #{{ $producto->id }}</p>
                    </div>
                </div>
            </div>

            <!-- Details Card -->
            <div class="card border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
                <div class="card-body p-5">
                    <!-- Descripción -->
                    <div class="mb-5">
                        <h5 style="font-weight: 600; color: #333; margin-bottom: 15px;">
                            <i class="fas fa-align-left me-2" style="color: #f5576c;"></i>Descripción
                        </h5>
                        <p style="color: #666; line-height: 1.6; font-size: 1.05rem;">{{ $producto->descripcion }}</p>
                    </div>

                    <!-- Datos Principales -->
                    <div class="row">
                        <div class="col-md-6 mb-5">
                            <div style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); border-radius: 15px; padding: 20px; color: white;">
                                <h6 style="font-weight: 600; margin-bottom: 10px; opacity: 0.9;">
                                    <i class="fas fa-dollar-sign me-2"></i>Precio
                                </h6>
                                <h2 style="font-size: 2rem; font-weight: 700;">
                                    ${{ number_format($producto->precio, 2) }}
                                </h2>
                            </div>
                        </div>
                        <div class="col-md-6 mb-5">
                            <div style="background: linear-gradient(135deg, #84fab0 0%, #8fd3f4 100%); border-radius: 15px; padding: 20px; color: white;">
                                <h6 style="font-weight: 600; margin-bottom: 10px; opacity: 0.9;">
                                    <i class="fas fa-cubes me-2"></i>Stock Disponible
                                </h6>
                                <h2 style="font-size: 2rem; font-weight: 700;">
                                    {{ $producto->stock }}
                                </h2>
                            </div>
                        </div>
                    </div>

                    <!-- Ficha PDF -->
                    <div class="mb-4">
                        <h5 style="font-weight: 600; color: #333; margin-bottom: 15px;">
                            <i class="fas fa-file-pdf me-2" style="color: #f5576c;"></i>Ficha del Producto
                        </h5>
                        @if($producto->ficha_pdf)
                            <a href="{{ asset('storage/' . $producto->ficha_pdf) }}" target="_blank" class="btn btn-sm"
                               style="background: #f0f0f0; color: #333; border-radius: 10px; padding: 8px 14px; text-decoration: none;">
                                <i class="fas fa-download me-2"></i>Descargar PDF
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
                        @else
                            <p style="color: #999; margin-bottom: 0;">Sin PDF adjunto.</p>
                        @endif
                    </div>

                    <!-- Timestamps -->
                    <div class="row text-muted" style="border-top: 1px solid #e0e0e0; padding-top: 20px; margin-top: 20px;">
                        <div class="col-md-6">
                            <small>
                                <i class="fas fa-calendar me-2"></i>
                                <strong>Creado:</strong> {{ $producto->created_at->format('d/m/Y H:i') }}
                            </small>
                        </div>
                        <div class="col-md-6">
                            <small>
                                <i class="fas fa-sync me-2"></i>
                                <strong>Actualizado:</strong> {{ $producto->updated_at->format('d/m/Y H:i') }}
                            </small>
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="d-flex gap-2 justify-content-center mt-5">
                        <a href="{{ route('productos.index') }}" class="btn btn-lg" style="background: #f0f0f0; color: #333; border-radius: 12px; padding: 12px 30px; font-weight: 600; transition: all 0.3s ease; text-decoration: none;">
                            <i class="fas fa-arrow-left me-2"></i>Volver
                        </a>
                        <a href="{{ route('productos.edit', $producto->id) }}" class="btn btn-lg" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; border: none; border-radius: 12px; padding: 12px 40px; font-weight: 600; transition: all 0.3s ease; text-decoration: none;">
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
