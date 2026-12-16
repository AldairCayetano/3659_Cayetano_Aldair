@extends('layouts.app')

@section('titulo', 'Editar producto')

@section('contenido')

    <div class="formulario-producto">

        <a href="{{ route('productos.index') }}">
            &larr; Volver al inventario
        </a>

        <h2 class="fw-bold mt-3">
            Editar producto
        </h2>

        <p class="text-muted">
            Actualiza los datos de {{ $producto->nombre }}.
        </p>

        <div class="tarjeta-inventario mt-4">

            <form action="{{ route('productos.update', $producto->id) }}" method="POST" novalidate>

                @csrf
                @method('PUT')

                @include('productos.formulario', [
                    'textoBoton' => 'Guardar cambios'
                ])

            </form>

        </div>

    </div>

@endsection