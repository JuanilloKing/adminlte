@extends('layouts.app')

@section('content_header_title', 'Editar Pedido')

@section('content_body')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-lg mb-4" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); border-radius: 20px; padding: 30px;">
                <div>
                    <h1 class="text-white mb-2" style="font-size: 2rem; font-weight: 700;">
                        <i class="fas fa-edit me-3"></i>Editar Pedido
                    </h1>
                    <p class="text-light" style="opacity: 0.9;">Actualiza los detalles del pedido</p>
                </div>
            </div>

            <div class="card border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
                <div class="card-body p-5">
                    <form action="{{ route('pedidos.update', $pedido->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="cliente_id" class="form-label" style="font-weight: 600; color: #333; margin-bottom: 12px;">
                                <i class="fas fa-user me-2" style="color: #4facfe;"></i>Cliente
                            </label>
                            
                            <select class="form-control @error('cliente_id') is-invalid @enderror" 
                                    id="cliente_id" 
                                    name="cliente_id" 
                                    required
                                    style="border-radius: 10px; border: 2px solid #e0e0e0; height: auto !important; padding: 8px 12px; font-size: 1rem; transition: all 0.3s ease;">
                                @foreach($clientes as $cliente)
                                    <option value="{{ $cliente->id }}" {{ $pedido->cliente_id == $cliente->id ? 'selected' : '' }}>
                                        {{ $cliente->nombre }}
                                    </option>
                                @endforeach
                            </select>

                            @error('cliente_id')
                                <div class="invalid-feedback" style="display: block;">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="fecha" class="form-label" style="font-weight: 600; color: #333; margin-bottom: 12px;">
                                <i class="fas fa-calendar me-2" style="color: #4facfe;"></i>Fecha
                            </label>
                            <input type="date" class="form-control @error('fecha') is-invalid @enderror" id="fecha" name="fecha" value="{{ $pedido->fecha }}" required
                                   style="border-radius: 10px; border: 2px solid #e0e0e0; padding: 12px 15px; transition: all 0.3s ease;">
                        </div>

                        <div class="mb-4">
                            <label for="total" class="form-label" style="font-weight: 600; color: #333; margin-bottom: 12px;">
                                <i class="fas fa-dollar-sign me-2" style="color: #4facfe;"></i>Total
                            </label>
                            <input type="number" class="form-control @error('total') is-invalid @enderror" id="total" name="total" value="{{ $pedido->total }}" step="0.01" required
                                   style="border-radius: 10px; border: 2px solid #e0e0e0; padding: 12px 15px; transition: all 0.3s ease;">
                        </div>

                        <div class="mb-4">
                            <label for="estado" class="form-label" style="font-weight: 600; color: #333; margin-bottom: 12px;">
                                <i class="fas fa-flag me-2" style="color: #4facfe;"></i>Estado
                            </label>
                            
                            <select class="form-control @error('estado') is-invalid @enderror" 
                                    id="estado" 
                                    name="estado" 
                                    required
                                    style="border-radius: 10px; border: 2px solid #e0e0e0; height: auto !important; padding: 10px 15px; font-size: 1rem; transition: all 0.3s ease; line-height: 1.5;">
                                <option value="Pendiente" {{ $pedido->estado === 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
                                <option value="Pagado" {{ $pedido->estado === 'Pagado' ? 'selected' : '' }}>Pagado</option>
                                <option value="Cancelado" {{ $pedido->estado === 'Cancelado' ? 'selected' : '' }}>Cancelado</option>
                            </select>

                            @error('estado')
                                <div class="invalid-feedback" style="display: block;">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2 justify-content-center mt-5">
                            <a href="{{ route('pedidos.index') }}" class="btn btn-lg" style="background: #f0f0f0; color: #333; border-radius: 12px; padding: 12px 30px; font-weight: 600; transition: all 0.3s ease; text-decoration: none;">
                                <i class="fas fa-arrow-left me-2"></i>Cancelar
                            </a>
                            <button type="submit" class="btn btn-lg" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; border: none; border-radius: 12px; padding: 12px 40px; font-weight: 600; transition: all 0.3s ease;">
                                <i class="fas fa-save me-2"></i>Actualizar Pedido
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    input:focus, select:focus {
        border-color: #4facfe !important;
        box-shadow: 0 0 0 0.2rem rgba(79, 172, 254, 0.25);
        outline: none;
    }
    .btn:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0,0,0,0.2); }
</style>
@endsection
