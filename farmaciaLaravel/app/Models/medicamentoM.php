<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class medicamentoM extends Model
{
    use HasFactory;

    protected $table = 'medicamentos';
    protected $primaryKey = 'id';

    public $incrementing = true;

    protected $fillable = [
        'nombre',
        'descripcion',
        'precio',
        'stock',
        'codigo_medicamento',
        'laboratorio',
        'fecha_vencimiento',
        'activo'
    ];

    protected $casts = [
        'fecha_vencimiento' => 'date',
        'activo' => 'boolean',
        'precio' => 'decimal:2',
    ];

    public $timestamps = true;

    // Scopes para facilitar consultas
    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    public function scopeConStock($query)
    {
        return $query->where('stock', '>', 0);
    }

    public function scopeStockBajo($query, $limite = 10)
    {
        return $query->where('stock', '<=', $limite);
    }
}
