<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $productos = Producto::all();
        return view('productos.index', compact('productos'));
    }
    public function create()
    {
        return view('productos.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'precio' => 'required|decimal:0,2',
            'stock' => 'required|integer',
            'ficha_pdf' => 'nullable|mimes:pdf|max:5120',
        ]);
        if ($request->hasFile('ficha_pdf')) {
            $validated['ficha_pdf'] = $request->file('ficha_pdf')->store('productos/pdf', 'public');
        }
        Producto::create($validated);
        return redirect()->route('productos.index')->with('success', 'Producto creado');
    }

    public function show(Producto $producto)
    {
        return view('productos.show', compact('producto'));
    }

    public function edit(Producto $producto)
    {
        return view('productos.edit', compact('producto'));
    }

    public function update(Request $request, Producto $producto)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'precio' => 'required|decimal:0,2',
            'stock' => 'required|integer',
            'ficha_pdf' => 'nullable|mimes:pdf|max:5120',
        ]);
        if ($request->hasFile('ficha_pdf')) {
            if ($producto->ficha_pdf) {
                Storage::disk('public')->delete($producto->ficha_pdf);
            }
            $validated['ficha_pdf'] = $request->file('ficha_pdf')->store('productos/pdf', 'public');
        }
        $producto->update($validated);
        return redirect()->route('productos.index')->with('success', 'Producto actualizado');
    }

    public function destroyPdf(Producto $producto)
    {
        abort_unless(auth()->check() && auth()->user()->isAdmin(), 403);
        if ($producto->ficha_pdf) {
            Storage::disk('public')->delete($producto->ficha_pdf);
            $producto->update(['ficha_pdf' => null]);
        }

        return redirect()->back()->with('success', 'PDF eliminado correctamente.');
    }

    public function destroy(Producto $producto)
    {
        abort_unless(auth()->check() && auth()->user()->isAdmin(), 403);
        if ($producto->ficha_pdf) {
            Storage::disk('public')->delete($producto->ficha_pdf);
        }
        $producto->delete();
        return redirect()->route('productos.index')
            ->with('success', 'Producto enviado a la papelera correctamente.');
    }
}