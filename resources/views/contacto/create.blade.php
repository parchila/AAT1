@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Formulario de Contacto</h2>

    {{-- Mensaje de éxito --}}
    @if(session('success'))
        <div class="alert alert-success mt-3">
            {{ session('success') }}
        </div>
    @endif

    {{-- Formulario --}}
    <form action="{{ route('contacto.store') }}" method="POST" class="mt-4">
        @csrf
        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre:</label>
            <input type="text" name="nombre" id="nombre"
                   value="{{ old('nombre') }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="correo" class="form-label">Correo electrónico:</label>
            <input type="email" name="correo" id="correo"
                   value="{{ old('correo') }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="mensaje" class="form-label">Mensaje:</label>
            <textarea name="mensaje" id="mensaje" rows="4"
                      class="form-control" required>{{ old('mensaje') }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Enviar mensaje</button>
    </form>
</div>
@endsection
