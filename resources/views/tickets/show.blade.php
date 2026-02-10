@extends('layouts.app')

@section('content_header_title', 'Detalle Ticket')
@section('content_header_subtitle', $ticket->numero_factura)

@section('content_body')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <!-- Back Button -->
            <a href="{{ route('tickets.index') }}" class="btn btn-outline-secondary mb-4" style="border-radius: 10px;">
                <i class="fas fa-arrow-left me-2"></i>Volver
            </a>

            <!-- Ticket Card -->
            <div class="card border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
                <!-- Header with Gradient -->
                <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 30px; color: white;">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h2 style="margin: 0; font-weight: 700;">
                                <i class="fas fa-receipt me-2"></i>{{ $ticket->numero_factura }}
                            </h2>
                            <p style="margin-top: 10px; opacity: 0.9; margin-bottom: 0;">Información del ticket</p>
                        </div>
                        <div style="text-align: right;">
                            @if($ticket->estado === 'Pagada')
                                <span class="badge" style="background: linear-gradient(135deg, #84fab0 0%, #8fd3f4 100%); color: #fff; padding: 10px 18px; border-radius: 20px; font-weight: 600; font-size: 0.9rem;">
                                    <i class="fas fa-check-circle me-1"></i>Pagada
                                </span>
                            @elseif($ticket->estado === 'Pendiente')
                                <span class="badge" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); color: #fff; padding: 10px 18px; border-radius: 20px; font-weight: 600; font-size: 0.9rem;">
                                    <i class="fas fa-clock me-1"></i>Pendiente
                                </span>
                            @else
                                <span class="badge" style="background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%); color: #fff; padding: 10px 18px; border-radius: 20px; font-weight: 600; font-size: 0.9rem;">
                                    <i class="fas fa-times-circle me-1"></i>Cancelada
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="card-body p-5">
                    <!-- Info Grid -->
                    <div class="row mb-5">
                        <!-- Cliente -->
                        <div class="col-md-6 mb-4">
                            <div style="background: #f8f9fa; padding: 20px; border-radius: 15px;">
                                <label style="font-weight: 600; color: #667eea; font-size: 0.85rem; text-transform: uppercase;">
                                    <i class="fas fa-user me-2"></i>Cliente
                                </label>
                                <p style="margin-top: 10px; margin-bottom: 0; font-size: 1.1rem; font-weight: 600; color: #333;">
                                    {{ $ticket->cliente->nombre ?? 'N/A' }}
                                </p>
                                <p style="margin-top: 5px; margin-bottom: 0; color: #999; font-size: 0.9rem;">
                                    {{ $ticket->cliente->email ?? 'N/A' }}
                                </p>
                            </div>
                        </div>

                        <!-- Fecha -->
                        <div class="col-md-6 mb-4">
                            <div style="background: #f8f9fa; padding: 20px; border-radius: 15px;">
                                <label style="font-weight: 600; color: #667eea; font-size: 0.85rem; text-transform: uppercase;">
                                    <i class="fas fa-calendar me-2"></i>Fecha
                                </label>
                                <p style="margin-top: 10px; margin-bottom: 0; font-size: 1.1rem; font-weight: 600; color: #333;">
                                    {{ $ticket->fecha->format('d/m/Y') }}
                                </p>
                            </div>
                        </div>

                        <!-- Total -->
                        <div class="col-md-6 mb-4">
                            <div style="background: linear-gradient(135deg, #84fab0 0%, #8fd3f4 100%); padding: 20px; border-radius: 15px;">
                                <label style="font-weight: 600; color: #fff; font-size: 0.85rem; text-transform: uppercase;">
                                    <i class="fas fa-dollar-sign me-2"></i>Total
                                </label>
                                <p style="margin-top: 10px; margin-bottom: 0; font-size: 1.5rem; font-weight: 700; color: #fff;">
                                    ${{ number_format($ticket->total, 2) }}
                                </p>
                            </div>
                        </div>

                        <!-- Estado -->
                        <div class="col-md-6 mb-4">
                            <div style="background: #f8f9fa; padding: 20px; border-radius: 15px;">
                                <label style="font-weight: 600; color: #667eea; font-size: 0.85rem; text-transform: uppercase;">
                                    <i class="fas fa-flag me-2"></i>Estado
                                </label>
                                <p style="margin-top: 10px; margin-bottom: 0; font-size: 1.1rem; font-weight: 600; color: #333;">
                                    {{ $ticket->estado }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Metadata -->
                    <div style="background: #f8f9fa; padding: 15px; border-radius: 10px; margin-top: 20px;">
                        <p style="margin: 0; color: #999; font-size: 0.85rem;">
                            <i class="fas fa-info-circle me-2"></i>
                            Creado: {{ $ticket->created_at->format('d/m/Y H:i') }} | 
                            Actualizado: {{ $ticket->updated_at->format('d/m/Y H:i') }}
                        </p>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex gap-3 mt-5">
                        <a href="{{ route('tickets.edit', $ticket->id) }}" class="btn btn-lg flex-grow-1" 
                           style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; border: none; border-radius: 10px; font-weight: 600; padding: 12px;">
                            <i class="fas fa-edit me-2"></i>Editar
                        </a>
                        @if(auth()->check() && auth()->user()->isAdmin())
                            <form action="{{ route('tickets.destroy', $ticket->id) }}" method="POST" class="flex-grow-1" 
                                  onsubmit="return confirm('¿Estás seguro de que deseas eliminar este ticket?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-lg w-100" 
                                        style="background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%); color: white; border: none; border-radius: 10px; font-weight: 600; padding: 12px;">
                                    <i class="fas fa-trash me-2"></i>Eliminar
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
