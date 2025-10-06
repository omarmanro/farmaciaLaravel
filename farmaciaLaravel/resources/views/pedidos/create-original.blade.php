@extends('layouts.app')

@section('title', 'Solicitar Medicamentos')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4><i class="fas fa-plus-circle me-2"></i>Solicitar Medicamentos</h4>
            </div>
            <div class="card-body">
                <form id="pedido-form">
                    @csrf
                    
                    <!-- Buscador de medicamentos -->
                    <div class="mb-4">
                        <label for="buscar-medicamento" class="form-label">Buscar Medicamento</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                            <input type="text" class="form-control" id="buscar-medicamento" 
                                   placeholder="Buscar por nombre, código o laboratorio...">
                            <button type="button" class="btn btn-primary" onclick="buscarMedicamentos()">Buscar</button>
                        </div>
                    </div>

                    <!-- Resultados de búsqueda -->
                    <div id="resultados-busqueda" class="mb-4" style="display: none;">
                        <h6>Resultados de búsqueda:</h6>
                        <div id="medicamentos-encontrados"></div>
                    </div>

                    <!-- Medicamentos seleccionados -->
                    <div class="mb-4">
                        <h5>Medicamentos Seleccionados</h5>
                        <div id="medicamentos-seleccionados">
                           
                        </div>
                    </div>

                    <!-- Observaciones -->
                   

                    <!-- Botones de acción -->
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-success" onclick="verificarDisponibilidad()" id="btn-verificar">
                            <i class="fas fa-check-circle me-1"></i>Verificar Disponibilidad
                        </button>
                        <button type="button" class="btn btn-primary" onclick="crearPedido()" id="btn-crear" style="display: none;">
                            <i class="fas fa-paper-plane me-1"></i>Enviar Solicitud
                        </button>
                        <a href="{{ route('medicamentos.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Volver al Catálogo
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <!-- Resumen de la solicitud -->
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-calculator me-2"></i>Resumen de Solicitud</h5>
            </div>
            <div class="card-body">
                <div id="resumen-pedido">
                    <div class="text-center text-muted">
                        <i class="fas fa-clipboard-list fa-3x mb-3"></i>
                        <p>No has seleccionado medicamentos</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Medicamentos populares -->

    </div>
</div>

<!-- Modal de verificación -->
<div class="modal fade" id="verificacionModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-check-circle me-2"></i>Verificación de Disponibilidad</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="verificacion-content">
                <!-- El contenido de verificación se cargará aquí -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let medicamentosSeleccionados = [];

function buscarMedicamentos() {
    const termino = $('#buscar-medicamento').val().trim();
    if (termino.length < 2) {
        alert('Ingresa al menos 2 caracteres para buscar');
        return;
    }

    $.get('{{ route("medicamentos.buscar") }}', { termino: termino })
        .done(function(response) {
            if (response.success) {
                mostrarResultadosBusqueda(response.medicamentos);
            }
        })
        .fail(function() {
            alert('Error al buscar medicamentos');
        });
}

function mostrarResultadosBusqueda(medicamentos) {
    let html = '';
    
    if (medicamentos.length === 0) {
        html = '<div class="alert alert-warning">No se encontraron medicamentos</div>';
    } else {
        medicamentos.forEach(function(medicamento) {
            const disabled = medicamento.stock === 0 ? 'disabled' : '';
            const stockClass = medicamento.stock > 10 ? 'text-success' : (medicamento.stock > 0 ? 'text-warning' : 'text-danger');
            
            html += `
                <div class="card mb-2">
                    <div class="card-body py-2">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <h6 class="mb-1">${medicamento.nombre}</h6>
                                <small class="text-muted">${medicamento.laboratorio} - ${medicamento.codigo_medicamento}</small>
                            </div>
                            <div class="col-md-3 text-center">
                                <strong class="text-success">$${parseFloat(medicamento.precio).toFixed(2)}</strong><br>
                                <small class="${stockClass}">Stock: ${medicamento.stock}</small>
                            </div>
                            <div class="col-md-3">
                                <div class="input-group input-group-sm">
                                    <input type="number" class="form-control" value="1" min="1" max="${medicamento.stock}" 
                                           id="cantidad-busqueda-${medicamento.id}" ${disabled}>
                                    <button class="btn btn-success btn-sm" ${disabled}
                                            onclick="agregarMedicamento(${medicamento.id}, '${medicamento.nombre}', ${medicamento.precio}, ${medicamento.stock})">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        });
    }
    
    $('#medicamentos-encontrados').html(html);
    $('#resultados-busqueda').show();
}

function agregarMedicamento(id, nombre, precio, stockDisponible) {
    const cantidadInput = $(`#cantidad-busqueda-${id}`);
    const cantidad = parseInt(cantidadInput.val()) || 1;
    
    // Verificar si ya está en la lista
    const existente = medicamentosSeleccionados.find(m => m.medicamento_id === id);
    
    if (existente) {
        existente.cantidad += cantidad;
        if (existente.cantidad > stockDisponible) {
            existente.cantidad = stockDisponible;
            alert(`Cantidad ajustada al stock disponible (${stockDisponible})`);
        }
    } else {
        medicamentosSeleccionados.push({
            medicamento_id: id,
            nombre: nombre,
            precio: precio,
            cantidad: cantidad,
            stock_disponible: stockDisponible
        });
    }
    
    actualizarListaSeleccionados();
    cantidadInput.val(1);
}

function agregarMedicamentoRapido(id) {
    // Buscar el medicamento por ID
    $.get(`{{ url('/medicamentos') }}/${id}`)
        .done(function(medicamento) {
            agregarMedicamento(medicamento.id, medicamento.nombre, medicamento.precio, medicamento.stock);
        })
        .fail(function() {
            alert('Error al obtener información del medicamento');
        });
}

function removerMedicamento(id) {
    medicamentosSeleccionados = medicamentosSeleccionados.filter(m => m.medicamento_id !== id);
    actualizarListaSeleccionados();
}

function actualizarCantidad(id, nuevaCantidad) {
    const medicamento = medicamentosSeleccionados.find(m => m.medicamento_id === id);
    if (medicamento) {
        if (nuevaCantidad > medicamento.stock_disponible) {
            alert(`Cantidad máxima disponible: ${medicamento.stock_disponible}`);
            $(`#cantidad-seleccionado-${id}`).val(medicamento.stock_disponible);
            medicamento.cantidad = medicamento.stock_disponible;
        } else if (nuevaCantidad < 1) {
            $(`#cantidad-seleccionado-${id}`).val(1);
            medicamento.cantidad = 1;
        } else {
            medicamento.cantidad = nuevaCantidad;
        }
        actualizarResumen();
    }
}

function actualizarListaSeleccionados() {
    let html = '';
    
    if (medicamentosSeleccionados.length === 0) {
        html = `<div class="alert alert-info">
            <i class="fas fa-info-circle me-2"></i>
            No has seleccionado ningún medicamento aún. Usa el buscador para agregar medicamentos a tu pedido.
        </div>`;
    } else {
        html = '<div class="table-responsive"><table class="table table-sm">';
        html += '<thead><tr><th>Medicamento</th><th>Precio</th><th>Cantidad</th><th>Subtotal</th><th>Acciones</th></tr></thead><tbody>';
        
        medicamentosSeleccionados.forEach(function(medicamento) {
            const subtotal = medicamento.precio * medicamento.cantidad;
            html += `
                <tr>
                    <td>
                        <strong>${medicamento.nombre}</strong><br>
                        <small class="text-muted">Stock: ${medicamento.stock_disponible}</small>
                    </td>
                    <td>$${parseFloat(medicamento.precio).toFixed(2)}</td>
                    <td>
                        <input type="number" class="form-control form-control-sm" 
                               value="${medicamento.cantidad}" min="1" max="${medicamento.stock_disponible}"
                               id="cantidad-seleccionado-${medicamento.medicamento_id}"
                               onchange="actualizarCantidad(${medicamento.medicamento_id}, this.value)">
                    </td>
                    <td><strong>$${subtotal.toFixed(2)}</strong></td>
                    <td>
                        <button class="btn btn-danger btn-sm" onclick="removerMedicamento(${medicamento.medicamento_id})">
                            <i class="fas fa-times"></i>
                        </button>
                    </td>
                </tr>
            `;
        });
        
        html += '</tbody></table></div>';
    }
    
    $('#medicamentos-seleccionados').html(html);
    actualizarResumen();
}

function actualizarResumen() {
    if (medicamentosSeleccionados.length === 0) {
        $('#resumen-pedido').html(`
            <div class="text-center text-muted">
                <i class="fas fa-shopping-cart fa-3x mb-3"></i>
                <p>Tu carrito está vacío</p>
            </div>
        `);
        return;
    }
    
    let total = 0;
    let html = '<div class="list-group list-group-flush">';
    
    medicamentosSeleccionados.forEach(function(medicamento) {
        const subtotal = medicamento.precio * medicamento.cantidad;
        total += subtotal;
        
        html += `
            <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                <div>
                    <small class="fw-bold">${medicamento.nombre}</small><br>
                    <small class="text-muted">${medicamento.cantidad} x $${parseFloat(medicamento.precio).toFixed(2)}</small>
                </div>
                <span class="badge bg-primary">$${subtotal.toFixed(2)}</span>
            </div>
        `;
    });
    
    html += `
        </div>
        <hr>
        <div class="d-flex justify-content-between align-items-center">
            <h5>Total:</h5>
            <h4 class="text-success">$${total.toFixed(2)}</h4>
        </div>
    `;
    
    $('#resumen-pedido').html(html);
}

function verificarDisponibilidad() {
    if (medicamentosSeleccionados.length === 0) {
        alert('Debes seleccionar al menos un medicamento');
        return;
    }
    
    $.post('{{ route("medicamentos.verificar-disponibilidad") }}', {
        medicamentos: medicamentosSeleccionados
    })
    .done(function(response) {
        if (response.success) {
            mostrarVerificacion(response.disponibilidad);
        }
    })
    .fail(function() {
        alert('Error al verificar disponibilidad');
    });
}

function mostrarVerificacion(disponibilidad) {
    let html = '';
    
    // Medicamentos disponibles
    if (disponibilidad.disponibles.length > 0) {
        html += '<div class="alert alert-success"><h6><i class="fas fa-check-circle me-2"></i>Medicamentos Disponibles</h6>';
        html += '<ul class="mb-0">';
        disponibilidad.disponibles.forEach(function(med) {
            html += `<li>${med.nombre} - Cantidad: ${med.cantidad_solicitada} - $${parseFloat(med.precio_unitario).toFixed(2)} c/u</li>`;
        });
        html += '</ul></div>';
    }
    
    // Medicamentos no disponibles
    if (disponibilidad.no_disponibles.length > 0) {
        html += '<div class="alert alert-danger"><h6><i class="fas fa-times-circle me-2"></i>Medicamentos No Disponibles</h6>';
        html += '<ul class="mb-0">';
        disponibilidad.no_disponibles.forEach(function(med) {
            html += `<li>${med.nombre} - ${med.motivo}</li>`;
        });
        html += '</ul></div>';
    }
    
    // Stock insuficiente
    if (disponibilidad.stock_insuficiente.length > 0) {
        html += '<div class="alert alert-warning"><h6><i class="fas fa-exclamation-triangle me-2"></i>Stock Insuficiente</h6>';
        html += '<ul class="mb-0">';
        disponibilidad.stock_insuficiente.forEach(function(med) {
            html += `<li>${med.nombre} - Solicitado: ${med.cantidad_solicitada}, Disponible: ${med.stock_disponible}</li>`;
        });
        html += '</ul></div>';
    }
    
    $('#verificacion-content').html(html);
    $('#verificacionModal').modal('show');
    
    // Mostrar botones si todos están disponibles
    if (disponibilidad.no_disponibles.length === 0 && disponibilidad.stock_insuficiente.length === 0) {
        $('#btn-crear, #btn-rapido').show();
        $('#btn-verificar').hide();
    }
}

function crearPedido() {
    if (medicamentosSeleccionados.length === 0) {
        alert('Debes seleccionar al menos un medicamento');
        return;
    }
    
    $.post('{{ route("pedidos.store") }}', {
        medicamentos: medicamentosSeleccionados,
        observaciones: $('#observaciones').val()
    })
    .done(function(response) {
        if (response.success) {
            alert(response.message);
            window.location.href = '{{ route("pedidos.index") }}';
        } else {
            alert('Error: ' + response.message);
        }
    })
    .fail(function(xhr) {
        if (xhr.responseJSON && xhr.responseJSON.message) {
            alert('Error: ' + xhr.responseJSON.message);
        } else {
            alert('Error al crear el pedido');
        }
    });
}

function crearPedidoRapido() {
    if (medicamentosSeleccionados.length === 0) {
        alert('Debes seleccionar al menos un medicamento');
        return;
    }
    
    $.post('{{ route("api.pedidos.rapido") }}', {
        medicamentos: medicamentosSeleccionados,
        procesar_automaticamente: true
    })
    .done(function(response) {
        if (response.success) {
            alert(response.message);
            window.location.href = '{{ route("pedidos.index") }}';
        } else {
            alert('Error: ' + response.message);
        }
    })
    .fail(function(xhr) {
        if (xhr.responseJSON && xhr.responseJSON.message) {
            alert('Error: ' + xhr.responseJSON.message);
        } else {
            alert('Error al crear el pedido');
        }
    });
}

// Buscar al presionar Enter
$('#buscar-medicamento').keypress(function(e) {
    if (e.which == 13) {
        buscarMedicamentos();
    }
});
</script>
@endpush