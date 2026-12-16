@extends('layouts.app')

@section('titulo', 'Registro')

@section('contenido')

    <div class="tarjeta-auth">

        <div class="panel-info">
            <span class="marca">TECHSTORE</span>

            <h1>Comienza a gestionar.</h1>

            <p>
                Crea tu cuenta y accede a nuestro
                sistema de gestión de inventario.
            </p>

            <span>Organización, tecnología y control.</span>
        </div>

        <div class="panel-formulario">

            <h2 class="fw-bold">Crear cuenta</h2>
            <p class="text-muted">Completa tus datos personales.</p>

            <form action="{{ route('registro.guardar') }}" method="POST">

                @csrf

                <div class="mb-3">
                    <label class="form-label">Nombre completo</label>

                    <input type="text" name="name" class="form-control" value="{{ old('name') }}"
                        placeholder="Ingresa tu nombre">

                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Correo electrónico</label>

                    <input type="email" name="email" class="form-control" value="{{ old('email') }}"
                        placeholder="correo@ejemplo.com">

                    @error('email')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Contraseña</label>

                    <input type="password" name="password" class="form-control" placeholder="Mínimo 8 caracteres">

                    @error('password')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">Confirmar contraseña</label>

                    <input type="password" name="password_confirmation" class="form-control"
                        placeholder="Repite tu contraseña">
                </div>

                <button class="btn btn-primary w-100">
                    Crear cuenta
                </button>

            </form>

            <p class="text-center mt-4">
                ¿Ya tienes una cuenta?
                <a href="{{ route('login') }}">Iniciar sesión</a>
            </p>

        </div>
    </div>

@endsection