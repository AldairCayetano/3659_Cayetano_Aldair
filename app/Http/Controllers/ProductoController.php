<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductoController extends Controller
{
    // Listar productos
    public function index()
    {
        $productos = Producto::orderBy('id', 'desc')->get();

        $total = Producto::count();

        $activos = Producto::where('estado', 'Activo')->count();

        $sinStock = Producto::where('stock', 0)->count();

        return view('productos.index', compact(
            'productos', 'total', 'activos', 'sinStock'
        ));
    }

    // Mostrar formulario de registro
    public function create()
    {
        return view('productos.create');
    }

    // Guardar producto
    public function store(Request $request)
    {
        $datos = $this->validarProducto($request);

        Producto::create($datos);

        return redirect()->route('productos.index')
            ->with('success', 'Producto registrado correctamente.');
    }

    // Mostrar formulario de edición
    public function edit(Producto $producto)
    {
        return view('productos.edit', compact('producto'));
    }

    // Actualizar producto
    public function update(Request $request, Producto $producto)
    {
        $datos = $this->validarProducto($request, $producto);

        $producto->update($datos);

        return redirect()->route('productos.index')
            ->with('success', 'Producto actualizado correctamente.');
    }

    // Eliminar producto
    public function destroy(Producto $producto)
    {
        $producto->delete();

        return redirect()->route('productos.index')
            ->with('success', 'Producto eliminado correctamente.');
    }

    // Validar los datos del formulario
    private function validarProducto(Request $request, $producto = null)
    {
        $codigoUnico = Rule::unique('productos', 'codigo');

        if ($producto != null) {
            $codigoUnico->ignore($producto->id);
        }

        return $request->validate([
            'codigo' => ['required', 'string', 'max:20', $codigoUnico],
            'nombre' => 'required|string|max:100',
            'categoria' => 'required|string|max:80',
            'precio' => 'required|numeric|min:0.01|max:99999999.99|decimal:0,2',
            'stock' => 'required|integer|min:0|max:2147483647',
            'estado' => 'required|in:Activo,Inactivo'
        ], [
            'required' => 'Este campo es obligatorio.',
            'codigo.unique' => 'Este código ya está registrado.',
            'max' => 'El valor supera el límite permitido.',
            'precio.numeric' => 'Ingresa un precio válido.',
            'precio.min' => 'El precio debe ser mayor que cero.',
            'precio.decimal' => 'Utiliza máximo dos decimales.',
            'stock.integer' => 'El stock debe ser un número entero.',
            'stock.min' => 'El stock no puede ser negativo.',
            'estado.in' => 'Selecciona un estado válido.'
        ]);
    }
}
