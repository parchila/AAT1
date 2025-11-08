@extends('layouts.app')
@section('titulo', 'Nuevo producto')

@section('contenido')
<h2>Agregar producto</h2>

<form action="{{ route('productos.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label>Marca</label>
        <input type="text" name="marca" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Medida</label>
        <input type="text" name="medida" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Precio</label>
        <input type="number" name="precio" step="0.01" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Stock</label>
        <input type="number" name="stock" class="form-control">
    </div>
    <div class="mb-3">
        <label>Imagen</label>
        <input type="file" name="imagen" class="form-control">
    </div>
    <button type="submit" class="btn btn-success">Guardar</button>
</form>
@endsection
