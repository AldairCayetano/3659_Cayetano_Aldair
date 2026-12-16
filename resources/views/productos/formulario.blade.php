<div class="row">

    <div class="col-md-6 mb-3">
        <label class="form-label">Código del producto</label>

        <input type="text" name="codigo" class="form-control @error('codigo') is-invalid @enderror"
            value="{{ old('codigo', $producto->codigo ?? '') }}" placeholder="Ejemplo: TEC001">

        @error('codigo')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Nombre del producto</label>

        <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror"
            value="{{ old('nombre', $producto->nombre ?? '') }}" placeholder="Ejemplo: Laptop ASUS TUF">

        @error('nombre')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Categoría</label>

        <select name="categoria" class="form-select @error('categoria') is-invalid @enderror">

            <option value="">Selecciona una categoría</option>

            @foreach(['Laptops', 'Computadoras', 'Monitores', 'Periféricos', 'Componentes', 'Accesorios', 'Otros'] as $categoria)

                <option value="{{ $categoria }}" @selected(old('categoria', $producto->categoria ?? '') == $categoria)>

                    {{ $categoria }}

                </option>

            @endforeach

        </select>

        @error('categoria')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Precio (S/)</label>

        <input type="number" name="precio" step="0.01" class="form-control @error('precio') is-invalid @enderror"
            value="{{ old('precio', $producto->precio ?? '') }}" placeholder="0.00">

        @error('precio')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Stock</label>

        <input type="number" name="stock" class="form-control @error('stock') is-invalid @enderror"
            value="{{ old('stock', $producto->stock ?? '') }}" placeholder="Cantidad disponible">

        @error('stock')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Estado</label>

        <select name="estado" class="form-select @error('estado') is-invalid @enderror">

            <option value="Activo" @selected(old('estado', $producto->estado ?? 'Activo') == 'Activo')>
                Activo
            </option>

            <option value="Inactivo" @selected(old('estado', $producto->estado ?? '') == 'Inactivo')>
                Inactivo
            </option>

        </select>

        @error('estado')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

</div>

<hr class="my-4">

<div class="d-flex justify-content-end gap-2">

    <a href="{{ route('productos.index') }}" class="btn btn-outline-secondary">
        Cancelar
    </a>

    <button type="submit" class="btn btn-primary">
        {{ $textoBoton }}
    </button>

</div>