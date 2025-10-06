<?php

namespace App\Http\Controllers;

use App\Models\medicamentoM;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class MedicamentoController extends Controller
{
    public function buscar(Request $request): JsonResponse
    {
        $termino = $request->input('termino', '');

        if (strlen($termino) < 2) {
            return response()->json([]);
        }

        $medicamentos = medicamentoM::activos()
            ->conStock()
            ->where(function ($query) use ($termino) {
                $query->where('nombre', 'LIKE', "%{$termino}%")
                      ->orWhere('codigo_medicamento', 'LIKE', "%{$termino}%")
                      ->orWhere('laboratorio', 'LIKE', "%{$termino}%");
            })
            ->orderBy('nombre')
            ->limit(15)
            ->get(['id', 'nombre', 'precio', 'stock', 'codigo_medicamento', 'laboratorio']);

        return response()->json($medicamentos);
    }

    public function verificarDisponibilidad(Request $request): JsonResponse
    {
        $medicamentos = $request->input('medicamentos', []);
        $disponibilidad = [];
        $totalGeneral = 0;

        foreach ($medicamentos as $item) {
            $medicamento = medicamentoM::activos()->find($item['id']);
            
            if (!$medicamento) {
                $disponibilidad[] = [
                    'id' => $item['id'],
                    'disponible' => false,
                    'mensaje' => 'Medicamento no encontrado',
                    'stock_disponible' => 0,
                    'subtotal' => 0
                ];
                continue;
            }

            $cantidadSolicitada = (int) $item['cantidad'];
            $stockDisponible = $medicamento->stock;
            $disponible = $stockDisponible >= $cantidadSolicitada;
            $subtotal = $disponible ? ($cantidadSolicitada * $medicamento->precio) : 0;

            $disponibilidad[] = [
                'id' => $medicamento->id,
                'nombre' => $medicamento->nombre,
                'cantidad_solicitada' => $cantidadSolicitada,
                'stock_disponible' => $stockDisponible,
                'disponible' => $disponible,
                'precio_unitario' => $medicamento->precio,
                'subtotal' => $subtotal,
                'mensaje' => $disponible 
                    ? '✅ Disponible' 
                    : "❌ Solo hay {$stockDisponible} unidades disponibles"
            ];

            if ($disponible) {
                $totalGeneral += $subtotal;
            }
        }

        return response()->json([
            'success' => true,
            'disponibilidad' => $disponibilidad,
            'total' => $totalGeneral,
            'resumen' => [
                'items_disponibles' => collect($disponibilidad)->where('disponible', true)->count(),
                'items_no_disponibles' => collect($disponibilidad)->where('disponible', false)->count(),
                'total_items' => count($disponibilidad)
            ]
        ]);
    }
}