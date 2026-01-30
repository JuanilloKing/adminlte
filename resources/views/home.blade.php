@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Welcome Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-lg" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 20px; padding: 40px; color: white;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 style="font-size: 2.5rem; font-weight: 700; margin: 0;">
                            <i class="fas fa-chart-line me-3"></i>Bienvenido de Nuevo
                        </h1>
                        <p style="opacity: 0.9; margin-top: 10px; font-size: 1.1rem;">{{ auth()->user()->name }}</p>
                    </div>
                    <div style="font-size: 4rem; opacity: 0.3;">
                        <i class="fas fa-briefcase"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <!-- Clientes -->
        <div class="col-md-6 col-lg-6 mb-4">
            <div class="card border-0 shadow-lg" style="border-radius: 15px; overflow: hidden; transition: all 0.3s ease;">
                <div style="background: linear-gradient(135deg, #84fab0 0%, #8fd3f4 100%); padding: 30px; color: white;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p style="margin: 0; opacity: 0.9; font-size: 0.9rem;">CLIENTES</p>
                            <h3 style="margin: 10px 0 0 0; font-weight: 700;">{{ \App\Models\Cliente::count() }}</h3>
                        </div>
                        <div style="font-size: 2.5rem; opacity: 0.3;">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                </div>
                <div class="card-body p-3">
                    <a href="{{ route('clientes.index') }}" class="btn btn-sm" style="background: #f0f0f0; color: #333; border-radius: 8px; text-decoration: none; width: 100%;">
                        <i class="fas fa-arrow-right me-2"></i>Ver Detalles
                    </a>
                </div>
            </div>
        </div>

        <!-- Productos -->
        <div class="col-md-6 col-lg-6 mb-4">
            <div class="card border-0 shadow-lg" style="border-radius: 15px; overflow: hidden; transition: all 0.3s ease;">
                <div style="background: linear-gradient(135deg, #ffa751 0%, #ffe259 100%); padding: 30px; color: white;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p style="margin: 0; opacity: 0.9; font-size: 0.9rem;">PRODUCTOS</p>
                            <h3 style="margin: 10px 0 0 0; font-weight: 700;">{{ \App\Models\Producto::count() }}</h3>
                        </div>
                        <div style="font-size: 2.5rem; opacity: 0.3;">
                            <i class="fas fa-boxes"></i>
                        </div>
                    </div>
                </div>
                <div class="card-body p-3">
                    <a href="{{ route('productos.index') }}" class="btn btn-sm" style="background: #f0f0f0; color: #333; border-radius: 8px; text-decoration: none; width: 100%;">
                        <i class="fas fa-arrow-right me-2"></i>Ver Detalles
                    </a>
                </div>
            </div>
        </div>

        <!-- Empleados -->
        <div class="col-md-6 col-lg-6 mb-4">
            <div class="card border-0 shadow-lg" style="border-radius: 15px; overflow: hidden; transition: all 0.3s ease;">
                <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 30px; color: white;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p style="margin: 0; opacity: 0.9; font-size: 0.9rem;">EMPLEADOS</p>
                            <h3 style="margin: 10px 0 0 0; font-weight: 700;">{{ \App\Models\Empleado::count() }}</h3>
                        </div>
                        <div style="font-size: 2.5rem; opacity: 0.3;">
                            <i class="fas fa-user-tie"></i>
                        </div>
                    </div>
                </div>
                <div class="card-body p-3">
                    <a href="{{ route('empleados.index') }}" class="btn btn-sm" style="background: #f0f0f0; color: #333; border-radius: 8px; text-decoration: none; width: 100%;">
                        <i class="fas fa-arrow-right me-2"></i>Ver Detalles
                    </a>
                </div>
            </div>
        </div>

        <!-- Pedidos -->
        <div class="col-md-6 col-lg-6 mb-4">
            <div class="card border-0 shadow-lg" style="border-radius: 15px; overflow: hidden; transition: all 0.3s ease;">
                <div style="background: linear-gradient(135deg, #ff9a56 0%, #ff6a88 100%); padding: 30px; color: white;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p style="margin: 0; opacity: 0.9; font-size: 0.9rem;">PEDIDOS</p>
                            <h3 style="margin: 10px 0 0 0; font-weight: 700;">{{ \App\Models\Pedido::count() }}</h3>
                        </div>
                        <div style="font-size: 2.5rem; opacity: 0.3;">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                    </div>
                </div>
                <div class="card-body p-3">
                    <a href="{{ route('pedidos.index') }}" class="btn btn-sm" style="background: #f0f0f0; color: #333; border-radius: 8px; text-decoration: none; width: 100%;">
                        <i class="fas fa-arrow-right me-2"></i>Ver Detalles
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Second Row -->
    <div class="row mb-4 justify-content-center">
        <!-- Tickets -->
        <div class="col-md-6 col-lg-6 mb-4">
            <div class="card border-0 shadow-lg" style="border-radius: 15px; overflow: hidden; transition: all 0.3s ease;">
                <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 30px; color: white;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p style="margin: 0; opacity: 0.9; font-size: 0.9rem;">TICKETS</p>
                            <h3 style="margin: 10px 0 0 0; font-weight: 700;">{{ \App\Models\Ticket::count() }}</h3>
                        </div>
                        <div style="font-size: 2.5rem; opacity: 0.3;">
                            <i class="fas fa-ticket-alt"></i>
                        </div>
                    </div>
                </div>
                <div class="card-body p-3">
                    <a href="{{ route('tickets.index') }}" class="btn btn-sm" style="background: #f0f0f0; color: #333; border-radius: 8px; text-decoration: none; width: 100%;">
                        <i class="fas fa-arrow-right me-2"></i>Ver Detalles
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Data Section -->
    <div class="row">
        <!-- Recent Clients -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-lg" style="border-radius: 15px; overflow: hidden;">
                <div style="background: linear-gradient(135deg, #84fab0 0%, #8fd3f4 100%); padding: 20px; color: white;">
                    <h6 style="margin: 0; font-weight: 700;">
                        <i class="fas fa-users me-2"></i>Últimos Clientes
                    </h6>
                </div>
                <div class="table-responsive" style="max-height: 300px;">
                    <table class="table table-hover mb-0">
                        <thead style="background: #f5f5f5; position: sticky; top: 0;">
                            <tr>
                                <th style="border: none; font-weight: 600;">Nombre</th>
                                <th style="border: none; font-weight: 600;">Email</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach(\App\Models\Cliente::latest()->take(5)->get() as $cliente)
                                <tr>
                                    <td style="border: none; padding: 12px;">{{ $cliente->nombre }} {{ $cliente->apellidos }}</td>
                                    <td style="border: none; padding: 12px; color: #666; font-size: 0.9rem;">{{ $cliente->email }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Recent Orders -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-lg" style="border-radius: 15px; overflow: hidden;">
                <div style="background: linear-gradient(135deg, #ff9a56 0%, #ff6a88 100%); padding: 20px; color: white;">
                    <h6 style="margin: 0; font-weight: 700;">
                        <i class="fas fa-shopping-cart me-2"></i>Últimos Pedidos
                    </h6>
                </div>
                <div class="table-responsive" style="max-height: 300px;">
                    <table class="table table-hover mb-0">
                        <thead style="background: #f5f5f5; position: sticky; top: 0;">
                            <tr>
                                <th style="border: none; font-weight: 600;">Número</th>
                                <th style="border: none; font-weight: 600;">Estado</th>
                                <th style="border: none; font-weight: 600;">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach(\App\Models\Pedido::latest()->take(5)->get() as $pedido)
                                <tr>
                                    <td style="border: none; padding: 12px;">{{ $pedido->numero_pedido }}</td>
                                    <td style="border: none; padding: 12px;">
                                        @php
                                            $badgeColor = $pedido->estado === 'entregado' ? '#84fab0' : ($pedido->estado === 'pendiente' ? '#ffe259' : '#ff6a88');
                                        @endphp
                                        <span class="badge" style="background: {{ $badgeColor }}; color: white; border-radius: 4px; padding: 4px 8px;">
                                            {{ ucfirst($pedido->estado) }}
                                        </span>
                                    </td>
                                    <td style="border: none; padding: 12px; font-weight: 600;">${{ number_format($pedido->total, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.2) !important;
    }

    .btn-sm:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.15);
    }

    .table-hover tbody tr:hover {
        background-color: #f5f5f5;
    }
</style>
@endsection
