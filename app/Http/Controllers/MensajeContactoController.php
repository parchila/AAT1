<?php

namespace App\Http\Controllers;

use App\Models\MensajeContacto;
use Illuminate\Http\Request;

class MensajeContactoController extends Controller
{
    /**
     * Muestra todos los mensajes enviados
     */
    public function index()
    {
        $mensajes = MensajeContacto::latest()->get();
        return view('contacto.index', compact('mensajes'));
    }

    /**
     * Muestra el formulario de contacto
     */
    public function create()
    {
        return view('contacto.create');
    }

    /**
     * Guarda un nuevo mensaje en la base de datos
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|max:100',
            'correo' => 'required|email',
            'mensaje' => 'required'
        ]);

        // ✅ Solo tomamos los campos que existen en la tabla
        MensajeContacto::create($request->only(['nombre', 'correo', 'mensaje']));

        // ✅ Redirige con mensaje de éxito
        return redirect()
            ->route('contacto.create')
            ->with('success', 'Mensaje enviado correctamente.');
    }
}
