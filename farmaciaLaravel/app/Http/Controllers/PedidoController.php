<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\LineaPedido;
use App\Models\medicamentoM;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class PedidoController extends Controller
{
    /**
     * Mostrar lista de pedidos
     */
    /**
     * Mostrar lista de pedidos
     */
    public function index(): View
    {
        $pedidos = Pedido::with(['user', 'lineasPedido.medicamento'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('pedidos.index', compact('pedidos'));
    }

    /**
     * Mostrar formulario para crear nuevo pedido
     */
    public function create(): View
    {
        $medicamentos = medicamentoM::activos()->conStock()->orderBy('nombre')->get();
        return view('pedidos.create', compact('medicamentos'));
    }

    /**
     * Mostrar detalles de un pedido específico
     */
    public function show($id): View
    {
        $pedido = Pedido::with(['user', 'lineasPedido.medicamento'])
            ->findOrFail($id);

        return view('pedidos.show', compact('pedido'));
    }

    /**
     * Crear nuevo pedido
     */
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'medicamentos' => 'required|array|min:1',
            'medicamentos.*.id' => 'required|integer|exists:medicamentos,id',
            'medicamentos.*.cantidad' => 'required|integer|min:1',
            'observaciones' => 'nullable|string|max:1000'
        ], [
            'medicamentos.required' => 'Debes seleccionar al menos un medicamento.',
            'medicamentos.*.id.required' => 'Debes seleccionar un medicamento válido.',
            'medicamentos.*.cantidad.min' => 'La cantidad debe ser al menos 1.',
        ]);

        try {
            return DB::transaction(function () use ($validated, $request) {
                // Verificar disponibilidad de stock
                $medicamentosData = [];
                $total = 0;

                foreach ($validated['medicamentos'] as $item) {
                    $medicamento = medicamentoM::lockForUpdate()->find($item['id']);
                    
                    if (!$medicamento || !$medicamento->activo) {
                        throw new \Exception("El medicamento no está disponible.");
                    }

                    $cantidadSolicitada = (int) $item['cantidad'];
                    
                    if ($medicamento->stock < $cantidadSolicitada) {
                        throw new \Exception("No hay suficiente stock para {$medicamento->nombre}. Stock disponible: {$medicamento->stock}");
                    }

                    $subtotal = $cantidadSolicitada * $medicamento->precio;
                    $medicamentosData[] = [
                        'medicamento' => $medicamento,
                        'cantidad' => $cantidadSolicitada,
                        'precio_unitario' => $medicamento->precio,
                        'subtotal' => $subtotal
                    ];
                    
                    $total += $subtotal;
                }

                // Crear el pedido
                $pedido = Pedido::create([
                    'user_id' => 1, // Por ahora usar usuario fijo, luego usar auth()->id()
                    'numero_pedido' => Pedido::generarNumeroPedido(),
                    'estado' => Pedido::ESTADO_PENDIENTE,
                    'total' => $total,
                    'fecha_pedido' => now(),
                    'observaciones' => $validated['observaciones'] ?? null
                ]);

                // Crear líneas de pedido y actualizar stock
                foreach ($medicamentosData as $data) {
                    LineaPedido::create([
                        'pedido_id' => $pedido->id,
                        'medicamento_id' => $data['medicamento']->id,
                        'cantidad' => $data['cantidad'],
                        'precio_unitario' => $data['precio_unitario'],
                        'subtotal' => $data['subtotal']
                    ]);

                    // Actualizar stock
                    $data['medicamento']->decrement('stock', $data['cantidad']);
                }

                // Actualizar estado a completado
                $pedido->update(['estado' => Pedido::ESTADO_COMPLETADO]);

                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => true,
                        'message' => 'Pedido creado exitosamente',
                        'pedido_id' => $pedido->id,
                        'numero_pedido' => $pedido->numero_pedido
                    ]);
                }

                return redirect()->route('pedidos.show', $pedido->id)
                    ->with('success', 'Pedido creado exitosamente.');
            });

        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 422);
            }

            return redirect()->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }


}
