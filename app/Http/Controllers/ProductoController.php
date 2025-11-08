<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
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
        $request->validate([
            'marca' => 'required|max:100',
            'medida' => 'required|max:50',
            'precio' => 'required|numeric',
            'stock' => 'nullable|integer',
            'imagen' => 'nullable|image|max:2048'
        ]);

        $producto = new Producto();
        $producto->marca = $request->marca;
        $producto->medida = $request->medida;
        $producto->precio = $request->precio;
        $producto->stock = $request->stock ?? 0;

        if ($request->hasFile('imagen')) {
            $producto->imagen = $request->file('imagen')->store('productos', 'public');
        }

        $producto->save();

        return redirect()->route('productos.index')->with('success', 'Producto creado correctamente');
    }
}
