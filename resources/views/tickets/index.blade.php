@extends('layouts.app')

@section('content_header_title', 'Tickets')

@section('content_body')
<div class="container-fluid">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-lg" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 20px; padding: 30px;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="text-white mb-2" style="font-size: 2.5rem; font-weight: 700;">
                            <i class="fas fa-receipt me-3"></i>Gesión de Tickets
                        </h1>
                        <p class="text-light" style="opacity: 0.9;">Administra todos tus tickets y facturas de manera eficiente</p>
                    </div>
                    <a href="{{ route('tickets.create') }}" class="btn btn-light btn-lg" style="border-radius: 15px; padding: 12px 30px; font-weight: 600;">
                        <i class="fas fa-plus me-2"></i>Nuevo Ticket
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Messages -->
    @if ($message = Session::get('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 15px; border: none; background: linear-gradient(135deg, #84fab0 0%, #8fd3f4 100%); color: #fff; font-weight: 500;">
            <i class="fas fa-check-circle me-2"></i>{{ $message }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Tickets Table -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 datatable" style="font-size: 0.95rem;">
                            <thead>
                                <tr style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                                    <th class="py-3 px-4" style="border: none;"><i class="fas fa-hashtag me-2"></i>N° Factura</th>
                                    <th class="py-3 px-4" style="border: none;"><i class="fas fa-user me-2"></i>Cliente</th>
                                    <th class="py-3 px-4" style="border: none;"><i class="fas fa-calendar me-2"></i>Fecha</th>
                                    <th class="py-3 px-4" style="border: none;"><i class="fas fa-dollar-sign me-2"></i>Total</th>
                                    <th class="py-3 px-4" style="border: none;"><i class="fas fa-flag me-2"></i>Estado</th>
                                    <th class="py-3 px-4" style="border: none; text-align: center;">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($tickets as $ticket)
                                <tr style="border-bottom: 1px solid #f0f0f0; transition: all 0.3s ease;">
                                    <td class="py-4 px-4">
                                        <span style="font-weight: 600; color: #667eea;">{{ $ticket->numero_factura }}</span>
                                    </td>
                                    <td class="py-4 px-4">
                                        <div style="display: flex; align-items: center; gap: 10px;">
                                            <div style="width: 40px; height: 40px; border-radius: 50%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">
                                                {{ substr($ticket->cliente->nombre ?? 'N/A', 0, 1) }}
                                            </div>
                                            <span>{{ $ticket->cliente->nombre ?? 'N/A' }}</span>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4">
                                        <span style="color: #666;">{{ $ticket->fecha->format('d/m/Y') }}</span>
                                    </td>
                                    <td class="py-4 px-4">
                                        <span style="font-weight: 600; color: #27ae60; font-size: 1.05rem;">${{ number_format($ticket->total, 2) }}</span>
                                    </td>
                                    <td class="py-4 px-4">
                                        @if($ticket->estado === 'Pagada')
                                            <span class="badge" style="background: linear-gradient(135deg, #84fab0 0%, #8fd3f4 100%); color: #fff; padding: 8px 15px; border-radius: 20px; font-weight: 600;">
                                                <i class="fas fa-check-circle me-1"></i>Pagada
                                            </span>
                                        @elseif($ticket->estado === 'Pendiente')
                                            <span class="badge" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); color: #fff; padding: 8px 15px; border-radius: 20px; font-weight: 600;">
                                                <i class="fas fa-clock me-1"></i>Pendiente
                                            </span>
                                        @else
                                            <span class="badge" style="background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%); color: #fff; padding: 8px 15px; border-radius: 20px; font-weight: 600;">
                                                <i class="fas fa-times-circle me-1"></i>Cancelada
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-4">
                                        <div style="display: flex; gap: 8px; justify-content: center;">
                                            <a href="{{ route('tickets.show', $ticket->id) }}" class="btn btn-sm" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; border-radius: 10px; padding: 6px 12px; transition: all 0.3s ease;">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('tickets.edit', $ticket->id) }}" class="btn btn-sm" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; border: none; border-radius: 10px; padding: 6px 12px; transition: all 0.3s ease;">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            @if(auth()->check() && auth()->user()->isAdmin())
                                                <form action="{{ route('tickets.destroy', $ticket->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('¿Estás seguro?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm" style="background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%); color: white; border: none; border-radius: 10px; padding: 6px 12px; transition: all 0.3s ease;">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="py-5 text-center">
                                        <div style="color: #999;">
                                            <i class="fas fa-inbox" style="font-size: 3rem; margin-bottom: 15px; opacity: 0.5;"></i>
                                            <p style="margin-top: 10px; font-size: 1.1rem;">No hay tickets disponibles</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    table tbody tr:hover {
        background-color: #f8f9fa !important;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
</style>
@endsection
