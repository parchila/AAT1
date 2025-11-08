@extends('layouts.app')

@section('contenido')
<div class="container mt-4">
    <h2>Registrar nuevo cliente</h2>

    @if(session('success'))
        <div class="alert alert-success mt-3">{{ session('success') }}</div>
    @endif

    <form action="{{ route('clientes.store') }}" method="POST" class="mt-3">
        @csrf

        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre:</label>
            <input type="text" name="nombre" id="nombre" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="telefono" class="form-label">Teléfono:</label>
            <input type="text" name="telefono" id="telefono" class="form-control">
        </div>

        <div class="mb-3">
            <label for="correo" class="form-label">Correo:</label>
            <input type="email" name="correo" id="correo" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="vehiculo" class="form-label">Vehículo:</label>
            <input type="text" name="vehiculo" id="vehiculo" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Guardar cliente</button>
    </form>
</div>
@endsection
