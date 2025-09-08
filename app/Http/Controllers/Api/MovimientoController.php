<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Movimiento;
use Illuminate\Http\Request;

class MovimientoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $movimientos = Movimiento::orderBy('created_at', 'desc')->get();
        $ingresos = Movimiento::where('tipo', 'Ingreso')->sum('monto');
        $gastos = Movimiento::where('tipo', 'Gasto')->sum('monto');
        $balance = $ingresos - $gastos;

        return response()->json([
            'movimientos' => $movimientos,
            'balance' => $balance,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'tipo' => 'required|in:Ingreso,Gasto',
            'descripcion' => 'required|string',
            'monto' => 'required|numeric|min:0.01',
        ]);

        $movimiento = Movimiento::create($data);

        return response()->json($movimiento, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
