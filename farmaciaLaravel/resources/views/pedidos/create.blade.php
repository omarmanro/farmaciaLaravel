@extends('layouts.app')

@section('title', 'Solicitar Medicamentos')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fas fa-search me-2"></i>Buscar Medicamentos</h5>
            </div>
            <div class="card-body">
                <div class="input-group">
                    <input type="text" 
                           id="buscar-medicamento" 
                           class="form-control form-control-lg" 
                           placeholder="Escriba el nombre, código o laboratorio del medicamento..."
                           autocomplete="off">
                    <button class="btn btn-success btn-lg" type="button" onclick="buscarMedicamentos()">
                        <i class="fas fa-search"></i> Buscar
                    </button>
                </div>
                
                {{-- RESULTADOS DE BÚSQUEDA --}}
                <div id="resultados-busqueda" class="mt-3" style="display: none;">
                    <div id="medicamentos-encontrados"></div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="fas fa-shopping-cart me-2"></i>Medicamentos Seleccionados</h5>
            </div>
            <div class="card-body">
                <div id="medicamentos-seleccionados">
                </div>
            </div>
        </div>

        {{-- RESUMEN Y CREAR PEDIDO --}}
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0"><i class="fas fa-clipboard-check me-2"></i>Finalizar Pedido</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                    </div>
                    <div class="col-md-4">
                        <div class="bg-light p-3 rounded">
                            <h6>Resumen del Pedido</h6>
                            <div id="resumen-pedido">
                                <p class="mb-1">Items: <span id="total-items" class="fw-bold">0</span></p>
                                <p class="mb-3">Total: <span id="total-precio" class="fw-bold fs-4 text-success">$0.00</span></p>
                            </div>
                            <div class="d-grid gap-2">
                                <button id="btn-verificar" 
                                        class="btn btn-outline-primary" 
                                        onclick="verificarDisponibilidad()" 
                                        disabled>
                                    <i class="fas fa-check-circle me-2"></i>Verificar Disponibilidad
                                </button>
                                <button id="btn-crear-pedido" 
                                        class="btn btn-success btn-lg" 
                                        onclick="crearPedido()" 
                                        disabled>
                                    <i class="fas fa-shopping-cart me-2"></i>CREAR PEDIDO
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

{{-- MODAL DE VERIFICACIÓN --}}
<div class="modal fade" id="verificacionModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-check-circle me-2"></i>Verificación de Disponibilidad</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="verificacion-contenido">
                <!-- Contenido dinámico -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" onclick="confirmarPedido()">
                    <i class="fas fa-check me-2"></i>Confirmar Pedido
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>

let medicamentosSeleccionados = [];
let ultimaVerificacion = null;

function buscarMedicamentos() {
    const termino = $('#buscar-medicamento').val().trim();
    if (termino.length < 2) {
        alert('Escribe al menos 2 caracteres para buscar');
        return;
    }

    $.get('{{ route("medicamentos.buscar") }}', { termino: termino })
        .done(function(medicamentos) {
            mostrarResultadosBusqueda(medicamentos);
        })
        .fail(function() {
            alert('Error al buscar medicamentos');
        });
}

// 🎯 FUNCIÓN CORE: Mostrar resultados de búsqueda
function mostrarResultadosBusqueda(medicamentos) {
    let html = '';
    
    if (medicamentos.length === 0) {
        html = '<div class="alert alert-warning">No se encontraron medicamentos</div>';
    } else {
        html = '<div class="table-responsive"><table class="table table-hover">';
        html += '<thead class="table-dark"><tr><th>Medicamento</th><th>Precio</th><th>Stock</th><th>Acción</th></tr></thead><tbody>';
        
        medicamentos.forEach(function(med) {
            html += `<tr>
                <td>
                    <strong>${med.nombre}</strong><br>
                    <small class="text-muted">${med.codigo_medicamento} - ${med.laboratorio}</small>
                </td>
                <td><span class="text-success fw-bold">$${parseFloat(med.precio).toFixed(2)}</span></td>
                <td><span class="badge bg-primary">${med.stock} unidades</span></td>
                <td>
                    <div class="input-group">
                        <input type="number" id="cantidad-${med.id}" class="form-control" value="1" min="1" max="${med.stock}">
                        <button class="btn btn-success" onclick="agregarMedicamento(${med.id}, '${med.nombre}', ${med.precio}, ${med.stock})">
                            <i class="fas fa-plus"></i> Agregar
                        </button>
                    </div>
                </td>
            </tr>`;
        });
        
        html += '</tbody></table></div>';
    }
    
    $('#medicamentos-encontrados').html(html);
    $('#resultados-busqueda').show();
}

// 🎯 FUNCIÓN CORE: Agregar medicamento al pedido
function agregarMedicamento(id, nombre, precio, stockDisponible) {
    const cantidadInput = $(`#cantidad-${id}`);
    const cantidad = parseInt(cantidadInput.val()) || 1;
    
    // Verificar si ya está en la lista
    const existente = medicamentosSeleccionados.findIndex(m => m.id === id);
    if (existente !== -1) {
        medicamentosSeleccionados[existente].cantidad += cantidad;
    } else {
        medicamentosSeleccionados.push({
            id: id,
            nombre: nombre,
            precio: precio,
            cantidad: cantidad,
            stockDisponible: stockDisponible
        });
    }
    
    actualizarListaSeleccionados();
    cantidadInput.val(1);
}

// 🎯 FUNCIÓN CORE: Actualizar lista de medicamentos seleccionados
function actualizarListaSeleccionados() {
    if (medicamentosSeleccionados.length === 0) {
        $('#medicamentos-seleccionados').html(`
            <div class="text-center text-muted py-4">
                <i class="fas fa-inbox fa-3x mb-3"></i>
                <p>No hay medicamentos seleccionados</p>
                <small>Usa el buscador para agregar medicamentos</small>
            </div>
        `);
        $('#btn-verificar, #btn-crear-pedido').prop('disabled', true);
    } else {
        let html = '<div class="table-responsive"><table class="table table-striped">';
        html += '<thead><tr><th>Medicamento</th><th>Precio Unit.</th><th>Cantidad</th><th>Subtotal</th><th>Acción</th></tr></thead><tbody>';
        
        let totalItems = 0;
        let totalPrecio = 0;
        
        medicamentosSeleccionados.forEach(function(med) {
            const subtotal = med.precio * med.cantidad;
            totalItems += med.cantidad;
            totalPrecio += subtotal;
            
            html += `<tr>
                <td><strong>${med.nombre}</strong></td>
                <td>$${parseFloat(med.precio).toFixed(2)}</td>
                <td>
                    <div class="input-group" style="width: 120px;">
                        <button class="btn btn-outline-secondary btn-sm" onclick="cambiarCantidad(${med.id}, -1)">-</button>
                        <input type="text" class="form-control text-center" value="${med.cantidad}" readonly>
                        <button class="btn btn-outline-secondary btn-sm" onclick="cambiarCantidad(${med.id}, 1)">+</button>
                    </div>
                </td>
                <td><strong>$${subtotal.toFixed(2)}</strong></td>
                <td>
                    <button class="btn btn-danger btn-sm" onclick="removerMedicamento(${med.id})">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>`;
        });
        
        html += '</tbody></table></div>';
        $('#medicamentos-seleccionados').html(html);
        
        // Actualizar resumen
        $('#total-items').text(totalItems);
        $('#total-precio').text('$' + totalPrecio.toFixed(2));
        $('#btn-verificar, #btn-crear-pedido').prop('disabled', false);
    }
}

// 🎯 FUNCIONES AUXILIARES
function cambiarCantidad(id, cambio) {
    const medicamento = medicamentosSeleccionados.find(m => m.id === id);
    if (medicamento) {
        medicamento.cantidad = Math.max(1, medicamento.cantidad + cambio);
        medicamento.cantidad = Math.min(medicamento.stockDisponible, medicamento.cantidad);
        actualizarListaSeleccionados();
    }
}

function removerMedicamento(id) {
    medicamentosSeleccionados = medicamentosSeleccionados.filter(m => m.id !== id);
    actualizarListaSeleccionados();
}

// 🎯 FUNCIÓN CORE: Verificar disponibilidad
function verificarDisponibilidad() {
    if (medicamentosSeleccionados.length === 0) return;
    
    const medicamentos = medicamentosSeleccionados.map(m => ({
        id: m.id,
        cantidad: m.cantidad
    }));

    $.post('{{ route("medicamentos.verificar-disponibilidad") }}', {
        medicamentos: medicamentos,
        _token: $('meta[name="csrf-token"]').attr('content')
    })
    .done(function(response) {
        ultimaVerificacion = response;
        mostrarVerificacion(response);
    })
    .fail(function() {
        alert('Error al verificar disponibilidad');
    });
}

// 🎯 FUNCIÓN CORE: Mostrar verificación
function mostrarVerificacion(response) {
    let html = '<div class="table-responsive"><table class="table">';
    html += '<thead><tr><th>Medicamento</th><th>Solicitado</th><th>Disponible</th><th>Estado</th><th>Subtotal</th></tr></thead><tbody>';
    
    response.disponibilidad.forEach(function(item) {
        const clase = item.disponible ? 'table-success' : 'table-danger';
        html += `<tr class="${clase}">
            <td><strong>${item.nombre}</strong></td>
            <td>${item.cantidad_solicitada}</td>
            <td>${item.stock_disponible}</td>
            <td>${item.mensaje}</td>
            <td>$${item.subtotal.toFixed(2)}</td>
        </tr>`;
    });
    
    html += '</tbody></table></div>';
    html += `<div class="mt-3 p-3 bg-light rounded">
        <h6>Resumen de Verificación:</h6>
        <p>✅ Items disponibles: ${response.resumen.items_disponibles}</p>
        <p>❌ Items no disponibles: ${response.resumen.items_no_disponibles}</p>
        <p><strong>Total a pagar: $${response.total.toFixed(2)}</strong></p>
    </div>`;
    
    $('#verificacion-contenido').html(html);
    $('#verificacionModal').modal('show');
}

// 🎯 FUNCIÓN CORE: Crear pedido
function crearPedido() {
    if (!ultimaVerificacion) {
        alert('Por favor verifica la disponibilidad primero');
        return;
    }
    
    confirmarPedido();
}

function confirmarPedido() {
    const medicamentos = medicamentosSeleccionados.map(m => ({
        id: m.id,
        cantidad: m.cantidad
    }));

    $.post('{{ route("pedidos.store") }}', {
        medicamentos: medicamentos,
        observaciones: $('#observaciones').val(),
        _token: $('meta[name="csrf-token"]').attr('content')
    })
    .done(function(response) {
        if (response.success) {
            alert('✅ PEDIDO CREADO EXITOSAMENTE!\n\nNúmero de pedido: ' + response.numero_pedido);
            // Limpiar formulario
            medicamentosSeleccionados = [];
            ultimaVerificacion = null;
            $('#observaciones').val('');
            $('#buscar-medicamento').val('');
            $('#resultados-busqueda').hide();
            actualizarListaSeleccionados();
            $('#verificacionModal').modal('hide');
        } else {
            alert('Error: ' + response.message);
        }
    })
    .fail(function(xhr) {
        const response = xhr.responseJSON;
        alert('Error al crear pedido: ' + (response ? response.message : 'Error desconocido'));
    });
}

// 🎯 EVENTO: Buscar al presionar Enter
$('#buscar-medicamento').keypress(function(e) {
    if (e.which == 13) {
        buscarMedicamentos();
    }
});
</script>
@endpush