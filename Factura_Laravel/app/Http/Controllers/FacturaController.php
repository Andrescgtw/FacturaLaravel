<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FacturaController extends Controller
{
    public function index()
    {
        return view('factura'); // ← Nombre de la vista sin .blade.php
    }


    public function calcular(Request $request)
    {
        $request->validate([
            'cliente' => 'required|string',
            'producto' => 'required|string',
            'cantidad' => 'required|numeric|min:1',
            'precio' => 'required|numeric|min:0',
            'iva' => 'nullable|numeric|min:0',
        ]);

        $cliente = $request->input('cliente');
        $producto = $request->input('producto');
        $cantidad = $request->input('cantidad');
        $precio = $request->input('precio');
        $iva = $request->input('iva', 12);

        $subtotal = $cantidad * $precio;
        $valorIva = $subtotal * ($iva / 100);
        $total = $subtotal + $valorIva;

        return view('factura', compact('cliente', 'producto', 'cantidad', 'precio', 'iva', 'subtotal', 'valorIva', 'total'));
    }
}
