<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    /**
     * Mostrar lista de clientes
     */
    public function index()
    {
        $clientes = Cliente::latest()->get();
        return view('clientes.index', compact('clientes')); 
    }

    /**
     * Mostrar formulario para crear nuevo cliente
     */
    public function create()
    {
        return view('clientes.create');
    }

    /**
     * Guardar un nuevo cliente
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|max:100',
            'telefono' => 'nullable|max:20',
            'correo' => 'required|email|unique:clientes,correo',
            'vehiculo' => 'nullable|max:100',
        ]);

        Cliente::create($request->only(['nombre', 'telefono', 'correo', 'vehiculo']));

        return redirect()
            ->route('clientes.create')
            ->with('success', 'Cliente guardado correctamente.');
    }
}
