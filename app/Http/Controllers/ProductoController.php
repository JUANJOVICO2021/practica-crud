<?php

namespace App\Http\Controllers;

use App\Models\Producto; // <-- Importa el MODELO
use Illuminate\Http\Request;

// [CONTROLADOR] Coordina el flujo entre las peticiones, el Modelo y las Vistas
class ProductoController extends Controller
{
    // CONSULTA (Read): obtiene todos los registros y los envía a la VISTA
    public function index()
    {
        $productos = Producto::orderBy('id', 'desc')->get(); // [MODELO]
        return view('productos.index', compact('productos')); // [VISTA]
    }

    // Muestra formulario de REGISTRO
    public function create()
    {
        return view('productos.create'); // [VISTA]
    }

    // REGISTRO (Create): valida y guarda un nuevo registro en MySQL
    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:120',
            'precio' => 'required|numeric|min:0',
            'stock'  => 'required|integer|min:0',
        ]);

        Producto::create($datos); // [MODELO] Inserta en la tabla 'productos'

        return redirect()->route('productos.index')
            ->with('exito', 'Producto registrado correctamente.');
    }

    // Muestra formulario de MODIFICACIÓN con los datos actuales
    public function edit(Producto $producto) // [MODELO] Busca por ID automáticamente
    {
        return view('productos.edit', compact('producto')); // [VISTA]
    }

    // MODIFICACIÓN (Update): valida y actualiza el registro existente
    public function update(Request $request, Producto $producto)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:120',
            'precio' => 'required|numeric|min:0',
            'stock'  => 'required|integer|min:0',
        ]);

        $producto->update($datos); // [MODELO] Actualiza en MySQL

        return redirect()->route('productos.index')
            ->with('exito', 'Producto actualizado correctamente.');
    }

    // ELIMINACIÓN (Delete): borra el registro de la base de datos
    public function destroy(Producto $producto)
    {
        $producto->delete(); // [MODELO] Elimina de MySQL

        return redirect()->route('productos.index')
            ->with('exito', 'Producto eliminado correctamente.');
    }
}