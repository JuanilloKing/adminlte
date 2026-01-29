@extends('layouts.app')

@section('content_header_title', 'Detalles del Pedido')

@section('content_body')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-lg mb-4" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); border-radius: 20px; padding: 30px;">
                <div>
                    <h1 class="text-white mb-2" style="font-size: 2rem; font-weight: 700;">
                        <i class="fas fa-shopping-cart me-3"></i>Pedido #{{ $pedido->id }}
                    </h1>
                    <p class="text-light" style="opacity: 0.9;">Referencia: {{ $pedido->cliente->nombre }}</p>
                </div>
            </div>

            <div class="card border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
                <div class="card-body p-5">
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <h6 style="font-weight: 600; color: #333; margin-bottom: 10px;">
                                <i class="fas fa-user me-2" style="color: #4facfe;"></i>Cliente
                            </h6>
                            <p style="color: #666; font-size: 1rem;">{{ $pedido->cliente->nombre }}</p>
                        </div>
                        <div class="col-md-6 mb-4">
                            <h6 style="font-weight: 600; color: #333; margin-bottom: 10px;">
                                <i class="fas fa-calendar me-2" style="color: #4facfe;"></i>Fecha
                            </h6>
                            <p style="color: #666; font-size: 1rem;">{{ $pedido->fecha }}</p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-5">
                            <div style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); border-radius: 15px; padding: 20px; color: white;">
                                <h6 style="font-weight: 600; margin-bottom: 10px; opacity: 0.9;">Total</h6>
                                <h2 style="font-size: 2rem; font-weight: 700;">${{ number_format($pedido->total, 2) }}</h2>
                            </div>
                        </div>
                        <div class="col-md-6 mb-5">
                            <div style="background: linear-gradient(135deg, #84fab0 0%, #8fd3f4 100%); border-radius: 15px; padding: 20px; color: white;">
                                <h6 style="font-weight: 600; margin-bottom: 10px; opacity: 0.9;">Estado</h6>
                                <h2 style="font-size: 1.5rem; font-weight: 700;">{{ $pedido->estado }}</h2>
                            </div>
                        </div>
                    </div>

                    <div class="row text-muted" style="border-top: 1px solid #e0e0e0; padding-top: 20px; margin-top: 20px;">
                        <div class="col-md-6"><small><i class="fas fa-calendar me-2"></i><strong>Creado:</strong> {{ $pedido->created_at->format('d/m/Y H:i') }}</small></div>
                        <div class="col-md-6"><small><i class="fas fa-sync me-2"></i><strong>Actualizado:</strong> {{ $pedido->updated_at->format('d/m/Y H:i') }}</small></div>
                    </div>

                    <div class="d-flex gap-2 justify-content-center mt-5">
                        <a href="{{ route('pedidos.index') }}" class="btn btn-lg" style="background: #f0f0f0; color: #333; border-radius: 12px; padding: 12px 30px; font-weight: 600; transition: all 0.3s ease; text-decoration: none;">
                            <i class="fas fa-arrow-left me-2"></i>Volver
                        </a>
                        <a href="{{ route('pedidos.edit', $pedido->id) }}" class="btn btn-lg" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; border: none; border-radius: 12px; padding: 12px 40px; font-weight: 600; transition: all 0.3s ease; text-decoration: none;">
                            <i class="fas fa-edit me-2"></i>Editar
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .btn:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0,0,0,0.2); }
</style>
@endsection
