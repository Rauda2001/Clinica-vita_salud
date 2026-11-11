<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php $csrfToken = Security::generateCSRFToken(); ?>

<div class="container my-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold text-primary mb-0"><i class="bi bi-file-earmark-medical me-2"></i>Consulta médica</h3>
        <a href="index.php?action=dashboard" class="btn btn-outline-secondary btn-sm">Regresar a la cola</a>
    </div>

    <div class="card border-info mb-4 shadow-sm">
        <div class="card-header bg-info text-white fw-bold d-flex justify-content-between align-items-center">
            <span><i class="bi bi-activity me-2"></i>Paciente y signos vitales</span>
            <a class="btn btn-sm btn-light" href="index.php?action=historial&paciente_id=<?= (int)$paciente['id'] ?>">
                <i class="bi bi-journal-medical me-1"></i>Historial completo
            </a>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6"><strong>Nombre:</strong> <?= htmlspecialchars($paciente['nombres'] . ' ' . $paciente['apellidos'], ENT_QUOTES, 'UTF-8') ?></div>
                <div class="col-md-6"><strong>Expediente:</strong> <?= htmlspecialchars($paciente['expediente'], ENT_QUOTES, 'UTF-8') ?></div>
            </div>
            <?php if (!$paciente['fecha_signos']): ?><div class="alert alert-warning py-2">Aún no se registran signos vitales para esta cita.</div><?php endif; ?>
            <div class="row text-center g-2">
                <div class="col"><small class="text-muted d-block">Presión</small><strong><?= htmlspecialchars($paciente['presion_arterial'] ?: 'N/D', ENT_QUOTES, 'UTF-8') ?></strong></div>
                <div class="col"><small class="text-muted d-block">Temperatura</small><strong><?= htmlspecialchars($paciente['temperatura_c'] ?: 'N/D', ENT_QUOTES, 'UTF-8') ?><?= $paciente['temperatura_c'] ? ' °C' : '' ?></strong></div>
                <div class="col"><small class="text-muted d-block">Peso</small><strong><?= htmlspecialchars($paciente['peso_kg'] ?: 'N/D', ENT_QUOTES, 'UTF-8') ?><?= $paciente['peso_kg'] ? ' kg' : '' ?></strong></div>
                <div class="col"><small class="text-muted d-block">Estatura</small><strong><?= htmlspecialchars($paciente['estatura_cm'] ?: 'N/D', ENT_QUOTES, 'UTF-8') ?><?= $paciente['estatura_cm'] ? ' cm' : '' ?></strong></div>
                <div class="col"><small class="text-muted d-block">FC</small><strong><?= htmlspecialchars($paciente['frecuencia_cardiaca'] ?: 'N/D', ENT_QUOTES, 'UTF-8') ?></strong></div>
                <div class="col"><small class="text-muted d-block">FR</small><strong><?= htmlspecialchars($paciente['frecuencia_respiratoria'] ?: 'N/D', ENT_QUOTES, 'UTF-8') ?></strong></div>
            </div>
            <?php if ($paciente['observaciones_vitales']): ?><div class="mt-3"><strong>Observaciones del triaje:</strong> <?= nl2br(htmlspecialchars($paciente['observaciones_vitales'], ENT_QUOTES, 'UTF-8')) ?></div><?php endif; ?>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form action="index.php?action=guardar_consulta" method="POST">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="cita_id" value="<?= (int)$paciente['cita_id'] ?>">
                <div class="mb-3">
                    <label class="form-label fw-bold">Motivo de consulta *</label>
                    <textarea name="motivo_consulta" class="form-control" rows="3" maxlength="4000" required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Diagnóstico *</label>
                    <textarea name="diagnostico" class="form-control" rows="3" maxlength="4000" required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Tratamiento y plan</label>
                    <textarea name="tratamiento" class="form-control" rows="3" maxlength="4000"></textarea>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-bold">Receta externa / indicaciones farmacológicas</label>
                    <textarea name="receta" class="form-control" rows="2" maxlength="4000" placeholder="Medicamentos indicados que no se despachan del inventario de la clínica"></textarea>
                </div>

                <div class="card bg-light mb-4">
                    <div class="card-header fw-bold">Medicamentos, sueros o insumos para aplicar en clínica</div>
                    <div class="card-body">
                        <label for="buscar_producto_clinica" class="form-label">Buscar medicamento o insumo</label>
                        <input type="search" id="buscar_producto_clinica" class="form-control mb-2"
                               placeholder="Escribe al menos 2 letras del nombre o categoría..." autocomplete="off">
                        <div id="resultados_productos_clinica" class="mb-3" aria-live="polite">
                            <small class="text-muted">Busca un producto para consultar sus existencias.</small>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <strong>Productos seleccionados</strong>
                            <span id="contador_productos_clinica" class="badge bg-primary">0</span>
                        </div>
                        <div id="seleccion_productos_clinica" class="list-group mb-3">
                            <small class="text-muted px-1">Todavía no se han agregado productos.</small>
                        </div>
                        <label class="form-label">Indicaciones de aplicación</label>
                        <input type="text" name="indicaciones_med" class="form-control" maxlength="500" placeholder="Ej.: aplicar por vía indicada y registrar respuesta">
                        <small class="text-muted">El stock se descuenta cuando enfermería registra el despacho o aplicación.</small>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-bold">Próxima cita (opcional)</label>
                    <input type="date" name="proxima_cita" class="form-control" min="<?= htmlspecialchars(date('Y-m-d'), ENT_QUOTES, 'UTF-8') ?>">
                    <small class="text-muted">Enfermería asignará la hora y aparecerá como pendiente en su panel.</small>
                </div>
                <button type="submit" class="btn btn-success btn-lg w-100 fw-bold">
                    <i class="bi bi-check-circle-fill me-2"></i>Finalizar consulta e imprimir resumen
                </button>
            </form>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const buscador = document.getElementById('buscar_producto_clinica');
    const resultados = document.getElementById('resultados_productos_clinica');
    const seleccion = document.getElementById('seleccion_productos_clinica');
    const contador = document.getElementById('contador_productos_clinica');
    const formulario = buscador ? buscador.closest('form') : null;
    if (!buscador || !resultados || !seleccion || !contador || !formulario) return;

    const productosSeleccionados = new Map();
    let temporizador;
    let solicitud;

    function crearMensaje(contenedor, mensaje, clase) {
        const elemento = document.createElement('small');
        elemento.className = 'd-block py-1 ' + (clase || 'text-muted');
        elemento.textContent = mensaje;
        contenedor.replaceChildren(elemento);
    }

    function renderizarSeleccion() {
        seleccion.replaceChildren();
        contador.textContent = String(productosSeleccionados.size);
        if (productosSeleccionados.size === 0) {
            crearMensaje(seleccion, 'Todavía no se han agregado productos.');
            return;
        }

        productosSeleccionados.forEach(function(producto) {
            const fila = document.createElement('div');
            fila.className = 'list-group-item d-flex flex-wrap justify-content-between align-items-center gap-3';

            const informacion = document.createElement('div');
            const nombre = document.createElement('strong');
            nombre.textContent = producto.nombre;
            const existencia = document.createElement('small');
            existencia.className = 'd-block text-muted';
            existencia.textContent = 'Disponible: ' + producto.stock + ' ' + producto.unidad_medida;
            informacion.append(nombre, existencia);

            const controles = document.createElement('div');
            controles.className = 'd-flex align-items-center gap-2';
            const cantidad = document.createElement('input');
            cantidad.type = 'number';
            cantidad.className = 'form-control form-control-sm';
            cantidad.style.maxWidth = '115px';
            cantidad.min = '0.01';
            cantidad.max = String(producto.stock);
            cantidad.step = '0.01';
            cantidad.value = producto.cantidad;
            cantidad.setAttribute('aria-label', 'Cantidad para ' + producto.nombre);
            cantidad.addEventListener('input', function() {
                producto.cantidad = this.value;
            });

            const ocultoProducto = document.createElement('input');
            ocultoProducto.type = 'hidden';
            ocultoProducto.name = 'producto_id[]';
            ocultoProducto.value = producto.id;
            const ocultoCantidad = document.createElement('input');
            ocultoCantidad.type = 'hidden';
            ocultoCantidad.name = 'cantidad[' + producto.id + ']';
            cantidad.addEventListener('input', function() {
                ocultoCantidad.value = this.value;
            });
            ocultoCantidad.value = producto.cantidad;

            const quitar = document.createElement('button');
            quitar.type = 'button';
            quitar.className = 'btn btn-sm btn-outline-danger';
            quitar.textContent = 'Quitar';
            quitar.setAttribute('aria-label', 'Quitar ' + producto.nombre);
            quitar.addEventListener('click', function() {
                productosSeleccionados.delete(String(producto.id));
                renderizarSeleccion();
                renderizarResultados(productosActuales);
            });

            controles.append(cantidad, quitar, ocultoProducto, ocultoCantidad);
            fila.append(informacion, controles);
            seleccion.appendChild(fila);
        });
    }

    let productosActuales = [];
    function renderizarResultados(productos) {
        productosActuales = productos;
        resultados.replaceChildren();
        if (productos.length === 0) {
            crearMensaje(resultados, 'No hay coincidencias con existencia disponible.');
            return;
        }

        productos.forEach(function(producto) {
            const id = String(producto.id);
            const fila = document.createElement('button');
            fila.type = 'button';
            fila.className = 'list-group-item list-group-item-action d-flex flex-wrap justify-content-between align-items-center gap-2 text-start rounded mb-2';
            fila.setAttribute('aria-pressed', productosSeleccionados.has(id) ? 'true' : 'false');
            if (productosSeleccionados.has(id)) fila.classList.add('active');

            const informacion = document.createElement('div');
            const nombre = document.createElement('strong');
            nombre.textContent = producto.nombre;
            const detalle = document.createElement('small');
            detalle.className = 'd-block text-muted';
            if (productosSeleccionados.has(id)) detalle.classList.add('text-white');
            detalle.textContent = producto.categoria + ' · Disponible: ' + producto.stock + ' ' + producto.unidad_medida;
            informacion.append(nombre, detalle);

            const estado = document.createElement('span');
            estado.className = 'small fw-semibold';
            estado.textContent = productosSeleccionados.has(id) ? '✓ Seleccionado' : 'Seleccionar';

            fila.addEventListener('click', function() {
                if (productosSeleccionados.has(id)) {
                    productosSeleccionados.delete(id);
                } else {
                    productosSeleccionados.set(id, {
                        id: producto.id,
                        nombre: producto.nombre,
                        categoria: producto.categoria,
                        unidad_medida: producto.unidad_medida,
                        stock: Number(producto.stock),
                        cantidad: '1'
                    });
                }
                renderizarSeleccion();
                renderizarResultados(productosActuales);
            });
            fila.append(informacion, estado);
            resultados.appendChild(fila);
        });
    }

    buscador.addEventListener('input', function() {
        const termino = this.value.trim();
        window.clearTimeout(temporizador);
        if (solicitud) solicitud.abort();
        if (termino.length < 2) {
            crearMensaje(resultados, 'Escribe al menos 2 letras para buscar productos.');
            return;
        }

        temporizador = window.setTimeout(function() {
            solicitud = new AbortController();
            fetch('index.php?action=buscar_inventario_consulta&q=' + encodeURIComponent(termino), {
                headers: { 'Accept': 'application/json' },
                signal: solicitud.signal
            })
            .then(function(response) {
                if (!response.ok) throw new Error('No fue posible buscar productos.');
                return response.json();
            })
            .then(function(productos) {
                if (!Array.isArray(productos)) throw new Error(productos.error || 'Respuesta no válida del servidor.');
                renderizarResultados(productos);
            })
            .catch(function(error) {
                if (error.name !== 'AbortError') {
                    crearMensaje(resultados, 'Ocurrió un error al buscar. Intenta de nuevo.', 'text-danger');
                    console.error('Error al buscar productos:', error);
                }
            });
        }, 250);
    });

    formulario.addEventListener('submit', function(event) {
        let seleccionInvalida = false;
        productosSeleccionados.forEach(function(producto) {
            const cantidad = Number(producto.cantidad);
            if (!Number.isFinite(cantidad) || cantidad <= 0 || cantidad > producto.stock) {
                seleccionInvalida = true;
            }
        });
        if (seleccionInvalida) {
            event.preventDefault();
            window.alert('Verifica que la cantidad de cada producto sea mayor que cero y no supere la existencia disponible.');
        }
    });
});
</script>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
