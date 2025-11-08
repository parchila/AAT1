@extends('layouts.app')
@section('titulo', 'Productos')

@section('contenido')
<h2>Lista de productos</h2>
<a href="{{ route('productos.create') }}" class="btn btn-primary mb-3">Agregar producto</a>

<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Marca</th>
            <th>Medida</th>
            <th>Precio</th>
            <th>Stock</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($productos as $p)
        <tr>
            <td>{{ $p->id }}</td>
            <td>{{ $p->marca }}</td>
            <td>{{ $p->medida }}</td>
            <td>Q{{ $p->precio }}</td>
            <td>{{ $p->stock }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
