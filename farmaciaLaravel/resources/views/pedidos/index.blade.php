@extends('layouts.app')

@section('title', 'Historial de Solicitudes')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-list me-2"></i>Historial de Solicitudes</h1>
    <a href="{{ route('pedidos.create') }}" class="btn btn-success">
        <i class="fas fa-plus-circle me-1"></i>Nueva Solicitud
    </a>
</div>

@if($pedidos->count() > 0)
    <div class="row">
        @foreach($pedidos as $pedido)
            <div class="col-12 mb-4">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-0">Solicitud #{{ $pedido->numero_pedido }}</h6>
                            <small class="text-muted">{{ $pedido->fecha_pedido->format('d/m/Y H:i') }}</small>
                        </div>
                        <div>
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
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-8">
                                <h6>Medicamentos Solicitados:</h6>
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Medicamento</th>
                                                <th>Cantidad</th>
                                                <th>Precio Unit.</th>
                                                <th>Subtotal</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($pedido->lineasPedido as $linea)
                                                <tr>
                                                    <td>
                                                        <strong>{{ $linea->medicamento->nombre }}</strong><br>
                                                        <small class="text-muted">{{ $linea->medicamento->codigo_medicamento }}</small>
                                                    </td>
                                                    <td>{{ $linea->cantidad }}</td>
                                                    <td>${{ number_format($linea->precio_unitario, 2) }}</td>
                                                    <td><strong>${{ number_format($linea->subtotal, 2) }}</strong></td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h5>Total</h5>
                                        <h3 class="text-success">${{ number_format($pedido->total, 2) }}</h3>
                                        
                                        @if($pedido->observaciones)
                                            <hr>
                                            <h6>Observaciones:</h6>
                                            <p class="small text-muted">{{ $pedido->observaciones }}</p>
                                        @endif
                                        
                                        <hr>
                                        <a href="{{ route('pedidos.show', $pedido->id) }}" class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-eye me-1"></i>Ver Detalle
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="fas fa-clipboard-list fa-4x text-muted mb-4"></i>
                    <h4>No hay solicitudes registradas</h4>
                    <p class="text-muted mb-4">Aún no se han creado solicitudes de medicamentos en el sistema.</p>
                    <a href="{{ route('pedidos.create') }}" class="btn btn-success btn-lg">
                        <i class="fas fa-plus-circle me-2"></i>Crear Primera Solicitud
                    </a>
                </div>
            </div>
        </div>
    </div>
@endif

<!-- Estadísticas simples -->
<div class="row mt-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body text-center">
                <h4>{{ $pedidos->count() }}</h4>
                <small>Total Solicitudes</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body text-center">
                <h4>{{ $pedidos->where('estado', 'pendiente')->count() }}</h4>
                <small>Pendientes</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body text-center">
                <h4>{{ $pedidos->where('estado', 'completado')->count() }}</h4>
                <small>Completadas</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body text-center">
                <h4>${{ number_format($pedidos->sum('total'), 2) }}</h4>
                <small>Total Solicitado</small>
            </div>
        </div>
    </div>
</div>
@endsection