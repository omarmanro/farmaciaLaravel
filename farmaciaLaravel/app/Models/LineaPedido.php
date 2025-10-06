<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LineaPedido extends Model
{
    use HasFactory;

    protected $table = 'lineas_pedido';

    protected $fillable = [
        'pedido_id',
        'medicamento_id',
        'cantidad',
        'precio_unitario',
        'subtotal'
    ];

    protected $casts = [
        'precio_unitario' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    // Relaciones
    public function pedido(): BelongsTo
    {
        return $this->belongsTo(Pedido::class);
    }

    public function medicamento(): BelongsTo
    {
        return $this->belongsTo(medicamentoM::class, 'medicamento_id');
    }

    // Eventos del modelo
    protected static function boot()
    {
        parent::boot();

        // Calcular subtotal automáticamente antes de guardar
        static::saving(function ($lineaPedido) {
            $lineaPedido->subtotal = $lineaPedido->cantidad * $lineaPedido->precio_unitario;
        });
    }
}