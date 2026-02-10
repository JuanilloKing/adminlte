@extends('layouts.app')

@section('content_header_title', 'Clientes')

@section('content_body')
<div class="container-fluid">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-lg" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 20px; padding: 30px;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="text-white mb-2" style="font-size: 2.5rem; font-weight: 700;">
                            <i class="fas fa-users me-3"></i>Gestión de Clientes
                        </h1>
                        <p class="text-light" style="opacity: 0.9;">Administra todos tus clientes y sus datos de contacto</p>
                    </div>
                    <a href="{{ route('clientes.create') }}" class="btn btn-light btn-lg" style="border-radius: 15px; padding: 12px 30px; font-weight: 600;">
                        <i class="fas fa-plus me-2"></i>Nuevo Cliente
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

    <!-- Clientes Table -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 datatable" style="font-size: 0.95rem;">
                            <thead>
                                <tr style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                                    <th class="py-3 px-4" style="border: none;"><i class="fas fa-id-card me-2"></i>ID</th>
                                    <th class="py-3 px-4" style="border: none;"><i class="fas fa-user me-2"></i>Nombre</th>
                                    <th class="py-3 px-4" style="border: none;"><i class="fas fa-envelope me-2"></i>Email</th>
                                    <th class="py-3 px-4" style="border: none;"><i class="fas fa-phone me-2"></i>Teléfono</th>
                                    <th class="py-3 px-4" style="border: none;"><i class="fas fa-map-marker-alt me-2"></i>Dirección</th>
                                    <th class="py-3 px-4" style="border: none; text-align: center;">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($clientes as $cliente)
                                <tr style="border-bottom: 1px solid #f0f0f0; transition: all 0.3s ease;">
                                    <td class="py-4 px-4">
                                        <span style="font-weight: 600; color: #667eea;">#{{ $cliente->id }}</span>
                                    </td>
                                    <td class="py-4 px-4">
                                        <div style="display: flex; align-items: center; gap: 10px;">
                                            @if($cliente->foto)
                                                <img src="{{ asset('storage/' . $cliente->foto) }}" alt="Foto de {{ $cliente->nombre }}"
                                                     style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                                            @else
                                                <div style="width: 40px; height: 40px; border-radius: 50%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">
                                                    {{ substr($cliente->nombre, 0, 1) }}
                                                </div>
                                            @endif
                                            <span style="font-weight: 500;">{{ $cliente->nombre }}</span>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4">
                                        <span style="color: #666;">{{ $cliente->email }}</span>
                                    </td>
                                    <td class="py-4 px-4">
                                        <span style="color: #666;">{{ $cliente->telefono }}</span>
                                    </td>
                                    <td class="py-4 px-4">
                                        <span style="color: #666;">{{ $cliente->direccion ?? 'N/A' }}</span>
                                    </td>
                                    <td class="py-4 px-4">
                                        <div style="display: flex; gap: 8px; justify-content: center;">
                                            <a href="{{ route('clientes.show', $cliente->id) }}" class="btn btn-sm" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; border-radius: 10px; padding: 6px 12px; transition: all 0.3s ease;">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('clientes.edit', $cliente->id) }}" class="btn btn-sm" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; border: none; border-radius: 10px; padding: 6px 12px; transition: all 0.3s ease;">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            @if(auth()->check() && auth()->user()->isAdmin())
                                                <form action="{{ route('clientes.destroy', $cliente->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('¿Estás seguro?');">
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
                                            <p style="margin-top: 10px; font-size: 1.1rem;">No hay clientes disponibles</p>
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