<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pedido extends Model
{
    use HasFactory;

    protected $table = 'pedidos';

    // Estados del pedido
    const ESTADO_PENDIENTE = 'pendiente';
    const ESTADO_PROCESANDO = 'procesando';
    const ESTADO_COMPLETADO = 'completado';
    const ESTADO_CANCELADO = 'cancelado';

    protected $fillable = [
        'user_id',
        'numero_pedido',
        'estado',
        'total',
        'fecha_pedido',
        'observaciones'
    ];

    protected $casts = [
        'fecha_pedido' => 'datetime',
        'total' => 'decimal:2',
    ];

    // Relaciones
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function lineasPedido(): HasMany
    {
        return $this->hasMany(LineaPedido::class);
    }

    // Scopes
    public function scopePendientes($query)
    {
        return $query->where('estado', self::ESTADO_PENDIENTE);
    }

    public function scopeCompletados($query)
    {
        return $query->where('estado', self::ESTADO_COMPLETADO);
    }

    // Métodos útiles
    public static function generarNumeroPedido(): string
    {
        $prefijo = 'PED-';
        $timestamp = now()->format('Ymd');
        $secuencial = str_pad(self::whereDate('created_at', today())->count() + 1, 4, '0', STR_PAD_LEFT);
        
        return $prefijo . $timestamp . '-' . $secuencial;
    }

    public function calcularTotal(): float
    {
        return $this->lineasPedido()->sum('subtotal');
    }
}