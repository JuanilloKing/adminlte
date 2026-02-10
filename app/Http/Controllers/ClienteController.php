<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ClienteController extends Controller
{
public function index()
{
    $clientes = Cliente::all();
    return view('clientes.index', compact('clientes'));
}

public function create()
{
    return view('clientes.create');
}

public function store(Request $request)
{
    $validated = $request->validate([
        'nombre' => 'required|string|max:255',
        'email' => 'required|email|unique:clientes',
        'telefono' => 'required|string',
        'direccion' => 'nullable|string',
        'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    if ($request->hasFile('foto')) {
        $validated['foto'] = $request->file('foto')->store('clientes', 'public');
    }

    Cliente::create($validated);
    return redirect()->route('clientes.index')->with('success', 'Cliente creado');
}

public function show(Cliente $cliente)
{
    return view('clientes.show', compact('cliente'));
}

public function edit(Cliente $cliente)
{
    return view('clientes.edit', compact('cliente'));
}

public function update(Request $request, Cliente $cliente)
{
    $validated = $request->validate([
        'nombre' => 'required|string|max:255',
        'email' => 'required|email|unique:clientes,email,' . $cliente->id,
        'telefono' => 'required|string',
        'direccion' => 'nullable|string',
        'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    if ($request->hasFile('foto')) {
        if ($cliente->foto) {
            Storage::disk('public')->delete($cliente->foto);
        }
        $validated['foto'] = $request->file('foto')->store('clientes', 'public');
    }

    $cliente->update($validated);
    return redirect()->route('clientes.index')->with('success', 'Cliente actualizado');
}

public function destroy(Cliente $cliente)
{
    abort_unless(auth()->check() && auth()->user()->isAdmin(), 403);
    $cliente->delete();
    return redirect()->route('clientes.index')
        ->with('success', 'Cliente enviado a la papelera correctamente.');
}
}