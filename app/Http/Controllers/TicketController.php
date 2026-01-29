<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Cliente;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::with('cliente')->get();
        return view('tickets.index', compact('tickets'));
    }

    public function create()
    {
        $clientes = Cliente::all();
        return view('tickets.create', compact('clientes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'numero_factura' => 'required|string|unique:tickets',
            'cliente_id' => 'required|exists:clientes,id',
            'fecha' => 'required|date',
            'total' => 'required|numeric|min:0',
            'estado' => 'required|in:Pagada,Pendiente,Cancelada',
        ]);

        Ticket::create($validated);
        return redirect()->route('tickets.index')->with('success', 'Ticket creado exitosamente');
    }

    public function show(Ticket $ticket)
    {
        $ticket->load('cliente');
        return view('tickets.show', compact('ticket'));
    }

    public function edit(Ticket $ticket)
    {
        $clientes = Cliente::all();
        return view('tickets.edit', compact('ticket', 'clientes'));
    }

    public function update(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            'numero_factura' => 'required|string|unique:tickets,numero_factura,' . $ticket->id,
            'cliente_id' => 'required|exists:clientes,id',
            'fecha' => 'required|date',
            'total' => 'required|numeric|min:0',
            'estado' => 'required|in:Pagada,Pendiente,Cancelada',
        ]);

        $ticket->update($validated);
        return redirect()->route('tickets.index')->with('success', 'Ticket actualizado exitosamente');
    }

    public function destroy(Ticket $ticket)
    {
        $ticket->delete();
        return redirect()->route('tickets.index')
            ->with('success', 'Ticket eliminado correctamente');
    }
}
