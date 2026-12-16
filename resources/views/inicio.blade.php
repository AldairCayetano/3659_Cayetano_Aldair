
@extends('layouts.app')

@section('titulo', 'Inicio')

@section('contenido')

<div class="card border-0 shadow-sm p-5">

    <h2 class="fw-bold">
        Bienvenido, {{ Auth::user()->name }}
    </h2>

    <p class="text-muted">
        Sistema de Gestión de Inventario - TechStore S.A.C.
    </p>

    <div class="alert alert-success">
        Has iniciado sesión correctamente.
    </div>

    <p>
        Aquí se mostrará el mantenimiento de productos.
    </p>

</div>

@endsection
