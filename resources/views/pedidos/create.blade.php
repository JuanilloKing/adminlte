@extends('layouts.app')

@section('content_header_title', 'Crear Pedido')

@section('content_body')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Header -->
            <div class="card border-0 shadow-lg mb-4" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); border-radius: 20px; padding: 30px;">
                <div>
                    <h1 class="text-white mb-2" style="font-size: 2rem; font-weight: 700;">
                        <i class="fas fa-shopping-cart me-3"></i>Crear Nuevo Pedido
                    </h1>
                    <p class="text-light" style="opacity: 0.9;">Registra una nueva orden de compra</p>
                </div>
            </div>

            <!-- Form Card -->
            <div class="card border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
                <div class="card-body p-5">
                    <form action="{{ route('pedidos.store') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label for="numero_pedido" class="form-label" style="font-weight: 600; color: #333; margin-bottom: 12px; font-size: 1rem;">
                                <i class="fas fa-hashtag me-2" style="color: #4facfe;"></i>Número de Pedido
                            </label>
                            <input type="text" class="form-control @error('numero_pedido') is-invalid @enderror" 
                                id="numero_pedido" name="numero_pedido" value="{{ old('numero_pedido') }}" required placeholder="Ej: PED-0001"
                                style="border-radius: 10px; border: 2px solid #e0e0e0; padding: 12px 15px; font-size: 1rem; transition: all 0.3s ease;">
                            @error('numero_pedido')
                                <div class="invalid-feedback" style="display: block;">
                                    <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Cliente -->
                        <div class="mb-4">
                            <label for="cliente_id" class="form-label" style="font-weight: 600; color: #333; margin-bottom: 12px; font-size: 1rem;">
                                <i class="fas fa-user me-2" style="color: #4facfe;"></i>Cliente
                            </label>
                            <select class="form-control @error('cliente_id') is-invalid @enderror" 
                                    id="cliente_id" name="cliente_id" required
                                    style="border-radius: 10px; border: 2px solid #e0e0e0; font-size: 1rem; transition: all 0.3s ease; appearance: none; 
                                        /* Ajustes críticos */
                                        height: auto !important; 
                                        padding: 10px 15px !important; 
                                        line-height: 1.5;
                                        /* Icono de flecha */
                                        background-image: url('data:image/svg+xml;charset=UTF-8,%3csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 24 24%22 fill=%22none%22 stroke=%22%234facfe%22 stroke-width=%222%22 stroke-linecap=%22round%22 stroke-linejoin=%22round%22%3e%3cpolyline points=%226 9 12 15 18 9%22%3e%3c/polyline%3e%3c/svg%3e'); 
                                        background-repeat: no-repeat; 
                                        background-position: right 1rem center; 
                                        background-size: 1.2em; 
                                        padding-right: 3rem !important;">
                                <option value="">Selecciona un cliente</option>
                                @foreach($clientes as $cliente)
                                    <option value="{{ $cliente->id }}" {{ (isset($pedido) && $pedido->cliente_id == $cliente->id) || old('cliente_id') == $cliente->id ? 'selected' : '' }}>
                                        {{ $cliente->nombre }}
                                    </option>
                                @endforeach
                            </select>
                            @error('cliente_id')
                                <div class="invalid-feedback" style="display: block;">
                                    <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Fecha -->
                        <div class="mb-4">
                            <label for="fecha" class="form-label" style="font-weight: 600; color: #333; margin-bottom: 12px; font-size: 1rem;">
                                <i class="fas fa-calendar me-2" style="color: #4facfe;"></i>Fecha
                            </label>
                            <input type="date" class="form-control @error('fecha') is-invalid @enderror" 
                                   id="fecha" name="fecha" value="{{ old('fecha') }}" required
                                   style="border-radius: 10px; border: 2px solid #e0e0e0; padding: 12px 15px; font-size: 1rem; transition: all 0.3s ease;">
                            @error('fecha')
                                <div class="invalid-feedback" style="display: block;">
                                    <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Total -->
                        <div class="mb-4">
                            <label for="total" class="form-label" style="font-weight: 600; color: #333; margin-bottom: 12px; font-size: 1rem;">
                                <i class="fas fa-dollar-sign me-2" style="color: #4facfe;"></i>Total
                            </label>
                            <input type="number" class="form-control @error('total') is-invalid @enderror" 
                                   id="total" name="total" value="{{ old('total') }}" step="0.01" required
                                   style="border-radius: 10px; border: 2px solid #e0e0e0; padding: 12px 15px; font-size: 1rem; transition: all 0.3s ease;">
                            @error('total')
                                <div class="invalid-feedback" style="display: block;">
                                    <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Estado -->
                        <div class="mb-4">
                            <label for="estado" class="form-label" style="font-weight: 600; color: #333; margin-bottom: 12px; font-size: 1rem;">
                                <i class="fas fa-flag me-2" style="color: #4facfe;"></i>Estado
                            </label>
                            <select class="form-control @error('estado') is-invalid @enderror" 
                                    id="estado" name="estado" required
                                    style="border-radius: 10px; border: 2px solid #e0e0e0; font-size: 1rem; transition: all 0.3s ease; appearance: none; 
                                        /* Solución al texto cortado */
                                        height: auto !important; 
                                        padding: 10px 15px !important; 
                                        line-height: 1.5;
                                        /* Flecha personalizada */
                                        background-image: url('data:image/svg+xml;charset=UTF-8,%3csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 24 24%22 fill=%22none%22 stroke=%22%234facfe%22 stroke-width=%222%22 stroke-linecap=%22round%22 stroke-linejoin=%22round%22%3e%3cpolyline points=%226 9 12 15 18 9%22%3e%3c/polyline%3e%3c/svg%3e'); 
                                        background-repeat: no-repeat; 
                                        background-position: right 1rem center; 
                                        background-size: 1.2em; 
                                        padding-right: 3rem !important;">
                                <option value="">Selecciona un estado</option>
                                <option value="Pendiente" {{ (isset($pedido) && $pedido->estado === 'Pendiente') || old('estado') === 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
                                <option value="Pagado" {{ (isset($pedido) && $pedido->estado === 'Pagado') || old('estado') === 'Pagado' ? 'selected' : '' }}>Pagado</option>
                                <option value="Cancelado" {{ (isset($pedido) && $pedido->estado === 'Cancelado') || old('estado') === 'Cancelado' ? 'selected' : '' }}>Cancelado</option>
                            </select>
                            @error('estado')
                                <div class="invalid-feedback" style="display: block;">
                                    <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>
                        <!-- Buttons -->
                        <div class="d-flex gap-2 justify-content-center mt-5">
                            <a href="{{ route('pedidos.index') }}" class="btn btn-lg" style="background: #f0f0f0; color: #333; border-radius: 12px; padding: 12px 30px; font-weight: 600; transition: all 0.3s ease; text-decoration: none;">
                                <i class="fas fa-arrow-left me-2"></i>Cancelar
                            </a>
                            <button type="submit" class="btn btn-lg" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; border: none; border-radius: 12px; padding: 12px 40px; font-weight: 600; transition: all 0.3s ease;">
                                <i class="fas fa-check-circle me-2"></i>Crear Pedido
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
        border-color: #4facfe !important;
        box-shadow: 0 0 0 0.2rem rgba(79, 172, 254, 0.25);
        outline: none;
    }
    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
</style>
@endsection
