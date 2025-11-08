@extends('layouts.app')

@section('contenido')
<div class="container mt-4">
    <h2>Lista de clientes</h2>

    <a href="{{ route('clientes.create') }}" class="btn btn-success mb-3">+ Nuevo cliente</a>

    @if($clientes->count())
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Teléfono</th>
                    <th>Correo</th>
                    <th>Vehículo</th>
                    <th>Fecha registro</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($clientes as $cliente)
                    <tr>
                        <td>{{ $cliente->id }}</td>
                        <td>{{ $cliente->nombre }}</td>
                        <td>{{ $cliente->telefono }}</td>
                        <td>{{ $cliente->correo }}</td>
                        <td>{{ $cliente->vehiculo }}</td>
                        <td>{{ $cliente->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No hay clientes registrados.</p>
    @endif
</div>
@endsection
