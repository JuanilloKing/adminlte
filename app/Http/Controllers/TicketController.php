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
            'cliente_id' => 'required|exists:clientes,id',
            'fecha' => 'required|date',
            'total' => 'required|numeric|min:0',
            'estado' => 'required|in:Pagada,Pendiente,Cancelada',
        ]);

        // Generar número de factura automáticamente
        $lastTicket = Ticket::latest('id')->first();
        $nextNumber = ($lastTicket ? $lastTicket->id : 0) + 1;
        $validated['numero_factura'] = 'FACT-' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);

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
        abort_unless(auth()->check() && auth()->user()->isAdmin(), 403);
        $ticket->delete();
        return redirect()->route('tickets.index')
            ->with('success', 'Ticket eliminado correctamente');
    }
}
