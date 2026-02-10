<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Cliente;
use Illuminate\Http\Request;

class PedidoController extends Controller
{
    public function index()
    {
        $pedidos = Pedido::with('cliente')->get();
        return view('pedidos.index', compact('pedidos'));
    }

    public function create()
    {
        $clientes = Cliente::all();
        return view('pedidos.create', compact('clientes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'cliente_id'    => 'required|exists:clientes,id',
            'numero_pedido' => 'required|string|unique:pedidos,numero_pedido',
            'fecha'         => 'required|date',
            'total'         => 'required|numeric|min:0',
            'estado'        => 'required|in:Pendiente,Pagado,Cancelado',
            'notas'         => 'nullable|string',
        ]);
        Pedido::create($validated);

        return redirect()->route('pedidos.index')
            ->with('success', 'Pedido creado con éxito.');
    }

    public function show(Pedido $pedido)
    {
        return view('pedidos.show', compact('pedido'));
    }

    public function edit(Pedido $pedido)
    {
        $clientes = Cliente::all();
        return view('pedidos.edit', compact('pedido', 'clientes'));
    }

    public function update(Request $request, Pedido $pedido)
    {
        $validated = $request->validate([
            'cliente_id'    => 'required|exists:clientes,id',
            'total'         => 'required|numeric|min:0',
            'estado'        => 'required|in:Pendiente,Pagado,Cancelado',
        ]);

        $pedido->update($validated);

        return redirect()->route('pedidos.index')
            ->with('success', 'Pedido actualizado correctamente.');
    }

    public function destroy(Pedido $pedido)
    {
        abort_unless(auth()->check() && auth()->user()->isAdmin(), 403);
        $pedido->delete();
        return redirect()->route('pedidos.index')
            ->with('success', 'Pedido eliminado.');
    }
}