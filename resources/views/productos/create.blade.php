@extends('layouts.app')

@section('titulo', 'Nuevo producto')

@section('contenido')

    <div class="formulario-producto">

        <a href="{{ route('productos.index') }}">
            &larr; Volver al inventario
        </a>

        <h2 class="fw-bold mt-3">
            Registrar producto
        </h2>

        <p class="text-muted">
            Completa los datos para agregar un nuevo producto.
        </p>

        <div class="tarjeta-inventario mt-4">

            <form action="{{ route('productos.store') }}" method="POST" novalidate>

                @csrf

                @include('productos.formulario', [
                    'textoBoton' => 'Guardar producto'
                ])

            </form>

        </div>

    </div>

@endsection