@extends('layouts.app')

@section('title', 'Detalle de Solicitud')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-file-alt me-2"></i>Solicitud #{{ $pedido->numero_pedido }}</h1>
    <a href="{{ route('pedidos.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i>Volver al Historial
    </a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-pills me-2"></i>Medicamentos Solicitados</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Medicamento</th>
                                <th>Laboratorio</th>
                                <th>Cantidad</th>
                                <th>Precio Unitario</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pedido->lineasPedido as $linea)
                                <tr>
                                    <td>
                                        <strong>{{ $linea->medicamento->nombre }}</strong><br>
                                        <small class="text-muted">
                                            Código: {{ $linea->medicamento->codigo_medicamento }}
                                        </small>
                                    </td>
                                    <td>{{ $linea->medicamento->laboratorio }}</td>
                                    <td>
                                        <span class="badge bg-primary">{{ $linea->cantidad }}</span>
                                    </td>
                                    <td>${{ number_format($linea->precio_unitario, 2) }}</td>
                                    <td><strong>${{ number_format($linea->subtotal, 2) }}</strong></td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="table-success">
                                <th colspan="4" class="text-end">Total:</th>
                                <th>${{ number_format($pedido->total, 2) }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <!-- Información de la solicitud -->
        <div class="card mb-4">
            <div class="card-header">
                <h6><i class="fas fa-info-circle me-2"></i>Información de la Solicitud</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>Número:</strong><br>
                    <code>{{ $pedido->numero_pedido }}</code>
                </div>
                
                <div class="mb-3">
                    <strong>Estado:</strong><br>
                    @php
                        $badgeClass = match($pedido->estado) {
                            'pendiente' => 'bg-warning',
                            'procesando' => 'bg-info',
                            'completado' => 'bg-success',
                            'cancelado' => 'bg-danger',
                            default => 'bg-secondary'
                        };
                    @endphp
                    <span class="badge {{ $badgeClass }}">
                        {{ ucfirst($pedido->estado) }}
                    </span>
                </div>
                
                <div class="mb-3">
                    <strong>Fecha de Solicitud:</strong><br>
                    {{ $pedido->fecha_pedido->format('d/m/Y H:i:s') }}
                </div>
                
                <div class="mb-3">
                    <strong>Total:</strong><br>
                    <h4 class="text-success">${{ number_format($pedido->total, 2) }}</h4>
                </div>
                
                @if($pedido->observaciones)
                    <div class="mb-3">
                        <strong>Observaciones:</strong><br>
                        <div class="alert alert-light">
                            {{ $pedido->observaciones }}
                        </div>
                    </div>
                @endif
            </div>
        </div>
        
        <!-- Resumen -->
        <div class="card">
            <div class="card-header">
                <h6><i class="fas fa-chart-pie me-2"></i>Resumen</h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <div class="border rounded p-2">
                            <h5 class="text-primary">{{ $pedido->lineasPedido->count() }}</h5>
                            <small>Tipos de Medicamentos</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="border rounded p-2">
                            <h5 class="text-info">{{ $pedido->lineasPedido->sum('cantidad') }}</h5>
                            <small>Cantidad Total</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Información sobre persistencia de datos -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h6><i class="fas fa-database me-2"></i>Información de Persistencia de Datos</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Datos Guardados Automáticamente:</h6>
                        <ul>
                            <li>Solicitud registrada en la base de datos</li>
                            <li>Stock actualizado para cada medicamento</li>
                            <li>Historial de cambios preservado</li>
                            <li>Relaciones entre tablas mantenidas</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6>Detalles Técnicos:</h6>
                        <ul>
                            <li><strong>ID de Solicitud:</strong> {{ $pedido->id }}</li>
                            <li><strong>Creado:</strong> {{ $pedido->created_at->format('d/m/Y H:i:s') }}</li>
                            <li><strong>Actualizado:</strong> {{ $pedido->updated_at->format('d/m/Y H:i:s') }}</li>
                            <li><strong>Líneas de Pedido:</strong> {{ $pedido->lineasPedido->count() }} registros</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection