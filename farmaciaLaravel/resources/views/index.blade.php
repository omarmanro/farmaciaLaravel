@extends('layouts.app')

@section('title', 'Farmacia - Prototipo de Solicitud de Medicamentos')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="card bg-primary text-white">
            <div class="card-body text-center py-4">
                <i class="fas fa-pills fa-3x mb-3"></i>
                <h2>Sistema de Solicitud de Medicamentos</h2>
                <p class="lead mb-4">Prototipo para demostrar funcionalidad de solicitud y persistencia de datos</p>
                <div class="d-flex gap-3 justify-content-center">
                    <a href="{{ route('medicamentos.index') }}" class="btn btn-light btn-lg">
                        <i class="fas fa-pills me-2"></i>Ver Medicamentos Disponibles
                    </a>
                    <a href="{{ route('pedidos.create') }}" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-plus-circle me-2"></i>Solicitar Medicamentos
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Funcionalidades principales -->
<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="fas fa-search fa-3x text-primary mb-3"></i>
                <h5>Consultar Medicamentos</h5>
                <p class="text-muted mb-3">Busca y verifica la disponibilidad de medicamentos en el inventario</p>
                                    <a href="{{ route('pedidos.create') }}" class="btn btn-light btn-lg">
                        <i class="fas fa-pills me-1"></i>Solicitar Medicamentos
                    </a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="fas fa-clipboard-list fa-3x text-success mb-3"></i>
                <h5>Solicitar Medicamentos</h5>
                <p class="text-muted mb-3">Crea solicitudes de medicamentos con verificación automática de stock</p>
                <a href="{{ route('pedidos.create') }}" class="btn btn-success">Nueva Solicitud</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="fas fa-database fa-3x text-info mb-3"></i>
                <h5>Persistencia de Datos</h5>
                <p class="text-muted mb-3">Todas las solicitudes y cambios de stock se guardan automáticamente</p>
                <a href="{{ route('pedidos.index') }}" class="btn btn-info">Ver Historial</a>
            </div>
        </div>
    </div>
</div>

<!-- Información del prototipo -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-info-circle me-2"></i>Acerca de este Prototipo</h5>
            </div>
            <div class="card-body">
                <p><strong>Objetivo:</strong> Demostrar la funcionalidad core de solicitud de medicamentos y persistencia de datos usando el patrón MVC.</p>
                
                <div class="row">
                    <div class="col-md-6">
                        <h6>Funcionalidades Implementadas:</h6>
                        <ul>
                            <li>Catálogo de medicamentos con búsqueda</li>
                            <li>Verificación de disponibilidad en tiempo real</li>
                            <li>Creación de solicitudes de medicamentos</li>
                            <li>Actualización automática de stock</li>
                            <li>Historial de solicitudes</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6>Tecnologías Utilizadas:</h6>
                        <ul>
                            <li>Laravel 11 (Patrón MVC)</li>
                            <li>Eloquent ORM (Persistencia)</li>
                            <li>SQLite Database</li>
                            <li>Bootstrap 5 (UI)</li>
                            <li>AJAX (Interactividad)</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection