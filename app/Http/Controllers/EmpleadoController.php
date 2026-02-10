<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use Illuminate\Http\Request;

class EmpleadoController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!auth()->check() || !auth()->user()->isAdmin()) {
                abort(403);
            }
            return $next($request);
        })->except(['index']);
    }

    public function index()
        {
        $empleados = Empleado::all();
        return view('empleados.index', compact('empleados'));
        }

        public function create()
        {
        return view('empleados.create');
        }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre'             => 'required|string|max:255',
            'apellidos'          => 'required|string|max:255',
            'email'              => 'required|email|unique:empleados,email',
            'cargo'              => 'required|string|max:255',
            'telefono'           => 'nullable|string|max:20',
            'salario'            => 'nullable|numeric|min:0',
            'fecha_contratacion' => 'required|date',
        ]);

        // Creamos el empleado con todos los datos validados
        Empleado::create($validated);

        return redirect()->route('empleados.index')
            ->with('success', 'Empleado creado correctamente.');
    }

        public function show(Empleado $empleado)
        {
        return view('empleados.show', compact('empleado'));
        }

        public function edit(Empleado $empleado)
        {
        return view('empleados.edit', compact('empleado'));
        }

        public function update(Request $request, Empleado $empleado)
        {
         $validated = $request->validate([
            'nombre'             => 'required|string|max:255',
            'apellidos'          => 'required|string|max:255',
            'email'              => 'required|email|unique:empleados,email,' . $empleado->id,
            'cargo'              => 'required|string|max:255',
            'salario'            => 'nullable|numeric|min:0',
            'fecha_contratacion' => 'required|date',
            'activo'             => 'required|boolean',
        ]);
        $empleado->update($validated);
        return redirect()->route('empleados.index')->with('success', 'Empleado actualizado');
        }

        public function destroy(Empleado $empleado)
        {
    $empleado->delete();
    return redirect()->route('empleados.index')->with('success', 'Empleado eliminado');
        }
}