@extends('layouts.app')

@section('titulo', 'Iniciar sesión')

@section('contenido')

    <div class="tarjeta-auth">

        <div class="panel-info">
            <span class="marca">TECHSTORE</span>
            <h1>Controla tu inventario.</h1>

            <p>
                Administra tus productos de manera
                rápida, segura y organizada.
            </p>

            <span>Sistema de gestión comercial</span>
        </div>

        <div class="panel-formulario">

            <h2 class="fw-bold">Bienvenido</h2>
            <p class="text-muted mb-4">
                Inicia sesión para continuar.
            </p>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('login.ingresar') }}" method="POST">

                @csrf

                <div class="mb-3">
                    <label class="form-label">Correo electrónico</label>

                    <input type="email" name="email" class="form-control" value="{{ old('email') }}"
                        placeholder="correo@ejemplo.com">

                    @error('email')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">Contraseña</label>

                    <input type="password" name="password" class="form-control" placeholder="Ingresa tu contraseña">

                    @error('password')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <button class="btn btn-primary w-100">
                    Iniciar sesión
                </button>

            </form>

            <p class="text-center mt-4">
                ¿No tienes una cuenta?
                <a href="{{ route('registro') }}">Regístrate</a>
            </p>

        </div>
    </div>

@endsection