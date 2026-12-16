@extends('layouts.app')

@section('titulo', 'Inventario')

@section('contenido')

    <div class="encabezado-inventario">

        <div>
            <span class="etiqueta-panel">PANEL DE ADMINISTRACIÓN</span>

            <h2 class="fw-bold mt-2">
                Inventario de productos
            </h2>

            <p class="text-muted">
                Bienvenido, {{ Auth::user()->name }}.
                Administra los productos de TechStore.
            </p>
        </div>

        <a href="{{ route('productos.create') }}" class="btn btn-primary">
            + Nuevo producto
        </a>

    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="tarjeta-estadistica tarjeta-azul">
                <p>Total de productos</p>
                <h2>{{ $total }}</h2>
                <small>Productos registrados</small>
            </div>
        </div>

        <div class="col-md-4">
            <div class="tarjeta-estadistica tarjeta-verde">
                <p>Productos activos</p>
                <h2>{{ $activos }}</h2>
                <small>Disponibles en el catálogo</small>
            </div>
        </div>

        <div class="col-md-4">
            <div class="tarjeta-estadistica tarjeta-naranja">
                <p>Productos sin stock</p>
                <h2>{{ $sinStock }}</h2>
                <small>Pendientes de reposición</small>
            </div>
        </div>

    </div>

    <div class="tarjeta-inventario">

        <h5 class="fw-bold mb-3">Listado de productos</h5>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Categoría</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($productos as $producto)

                        <tr>
                            <td class="fw-bold">
                                {{ $producto->codigo }}
                            </td>

                            <td>{{ $producto->nombre }}</td>

                            <td>{{ $producto->categoria }}</td>

                            <td>
                                S/ {{ number_format($producto->precio, 2) }}
                            </td>

                            <td>{{ $producto->stock }}</td>

                            <td>
                                @if($producto->estado == 'Activo')
                                    <span class="badge bg-success">
                                        Activo
                                    </span>
                                @else
                                    <span class="badge bg-secondary">
                                        Inactivo
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex gap-2">

                                    <a href="{{ route('productos.edit', $producto->id) }}"
                                        class="btn btn-outline-primary btn-sm">
                                        Editar
                                    </a>

                                    <form action="{{ route('productos.destroy', $producto->id) }}" method="POST"
                                        onsubmit="return confirm('¿Estás seguro de eliminar este producto?');">

                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-outline-danger btn-sm">
                                            Eliminar
                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">

                                No hay productos registrados.
                                Registra tu primer producto.

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

@endsection