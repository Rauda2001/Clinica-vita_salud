<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php $csrfToken = Security::generateCSRFToken(); ?>
<?php $modoEdicion = !empty($paciente['historial_id']); ?>
<?php $indicacionesConsulta = $modoEdicion && !empty($productosIniciales) ? (string)($productosIniciales[0]['indicaciones'] ?? '') : ''; ?>
<?php $returnTo = Security::contextReturnTo($modoEdicion ? 'index.php?action=consultas_atendidas' : 'index.php?action=dashboard'); ?>
<?php
$tipoCobroConsulta = $modoEdicion ? (string)($paciente['tipo_cobro'] ?? 'Pago normal') : 'Pago normal';
$montoRegularConsulta = $modoEdicion ? (float)($paciente['monto_regular'] ?? 0) : 0;
$descuentoConsulta = $modoEdicion ? (float)($paciente['descuento_monto'] ?? 0) : 0;
$totalCobradoConsulta = $modoEdicion ? (float)($paciente['total_cobrado'] ?? 0) : 0;
$metodoPagoConsulta = $modoEdicion ? (string)($paciente['metodo_pago'] ?? 'Efectivo') : 'Efectivo';
$motivoExoneracionConsulta = $modoEdicion ? (string)($paciente['motivo_exoneracion'] ?? '') : '';
$comprobanteConsulta = $modoEdicion ? (string)($paciente['numero_comprobante'] ?? '') : '';
?>

<div class="container my-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h3 class="fw-bold text-primary mb-0"><i class="bi bi-file-earmark-medical me-2"></i><?= $modoEdicion ? 'Editar consulta médica' : 'Consulta médica' ?></h3>
        <a href="<?= htmlspecialchars($returnTo, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline-secondary btn-sm"><?= $modoEdicion ? 'Cancelar / Volver a consultas' : 'Regresar a la cola' ?></a>
    </div>

    <?php if ($modoEdicion && !empty($ordenesAplicadas)): ?>
        <div class="alert alert-info" role="status">
            Enfermería ya ejecutó una o más aplicaciones de esta consulta. Esas órdenes no se modificarán; puede editar los datos clínicos y agregar nuevas aplicaciones pendientes.
            <ul class="mb-0 mt-2">
                <?php foreach ($ordenesAplicadas as $ordenAplicada): ?>
                    <li><?= htmlspecialchars($ordenAplicada['nombre'] . ' — ' . $ordenAplicada['cantidad'] . ' ' . $ordenAplicada['unidad_medida'], ENT_QUOTES, 'UTF-8') ?> (Aplicada)</li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="card border-info mb-4 shadow-sm">
        <div class="card-header bg-info text-white fw-bold d-flex justify-content-between align-items-center">
            <span><i class="bi bi-activity me-2"></i>Paciente y signos vitales</span>
            <a class="btn btn-sm btn-light" href="index.php?action=historial&paciente_id=<?= (int)$paciente['id'] ?>">
                <i class="bi bi-journal-medical me-1"></i>Historial completo
            </a>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-12 col-md-6"><strong>Nombre:</strong> <?= htmlspecialchars($paciente['nombres'] . ' ' . $paciente['apellidos'], ENT_QUOTES, 'UTF-8') ?></div>
                <div class="col-12 col-md-6"><strong>Expediente:</strong> <?= htmlspecialchars($paciente['expediente'], ENT_QUOTES, 'UTF-8') ?></div>
            </div>
            <?php if (!$paciente['fecha_signos']): ?><div class="alert alert-warning py-2">Aún no se registran signos vitales para esta cita.</div><?php endif; ?>
            <div class="row row-cols-2 row-cols-sm-3 row-cols-lg-6 text-center g-2">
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
            <form action="index.php?action=<?= $modoEdicion ? 'guardar_edicion_consulta' : 'guardar_consulta' ?>" method="POST">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="return_to" value="<?= htmlspecialchars($returnTo, ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="cita_id" value="<?= (int)$paciente['cita_id'] ?>">
                <?php if ($modoEdicion): ?>
                    <input type="hidden" name="historial_id" value="<?= (int)$paciente['historial_id'] ?>">
                <?php endif; ?>
                <div class="mb-3">
                    <label class="form-label fw-bold">Motivo de consulta *</label>
                    <textarea name="motivo_consulta" class="form-control" rows="3" maxlength="4000" placeholder="Ej.: Dolor de cabeza y fiebre desde hace 2 días..." required><?= htmlspecialchars($modoEdicion ? $motivoConsulta : '', ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Historia de la enfermedad actual</label>
                    <textarea name="historia_enfermedad" class="form-control" rows="3" maxlength="4000" placeholder="Detalle de síntomas, tiempo de evolución y tratamientos previos..."><?= htmlspecialchars($modoEdicion ? ($paciente['historia_enfermedad'] ?? '') : '', ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Examen físico / Hallazgos clínicos</label>
                    <textarea name="examen_fisico" class="form-control" rows="3" maxlength="4000" placeholder="Hallazgos relevantes durante la exploración física..."><?= htmlspecialchars($modoEdicion ? ($paciente['examen_fisico'] ?? '') : '', ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Alergias y antecedentes importantes</label>
                    <textarea name="alergias_antecedentes" class="form-control" rows="3" maxlength="4000" placeholder="Ej.: Alérgico a penicilina, hipertenso, diabético... (Se guarda en el expediente del paciente)"><?= htmlspecialchars($paciente['alergias_antecedentes'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Diagnóstico *</label>
                    <textarea name="diagnostico" class="form-control" rows="3" maxlength="4000" placeholder="Ej.: Infección respiratoria aguda..." required><?= htmlspecialchars($modoEdicion ? $paciente['diagnostico'] : '', ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Órdenes de laboratorio / Exámenes</label>
                    <textarea name="ordenes_laboratorio" class="form-control" rows="3" maxlength="4000" placeholder="Ej.: Hemograma completo, EGO, glucosa en ayunas, ultrasonografía..."><?= htmlspecialchars($modoEdicion ? ($paciente['ordenes_laboratorio'] ?? '') : '', ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Tratamiento y plan</label>
                    <textarea name="tratamiento" class="form-control" rows="3" maxlength="4000" placeholder="Ej.: Reposo, hidratación y control en 5 días..."><?= htmlspecialchars($modoEdicion ? $paciente['tratamiento'] : '', ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-bold">Receta externa / indicaciones farmacológicas</label>
                    <textarea name="receta" class="form-control" rows="2" maxlength="4000" placeholder="Ej.: Paracetamol 500 mg, 1 tableta cada 8 horas por 3 días. Solo medicamentos externos."><?= htmlspecialchars($modoEdicion ? $recetaTexto : '', ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>

                <div class="card border-warning mb-4">
                    <div class="card-header bg-warning-subtle fw-bold d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-cash-coin me-2"></i>Control de Cobro / Facturación</span>
                        <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#controlCobro" aria-expanded="true" aria-controls="controlCobro">
                            Mostrar / ocultar
                        </button>
                    </div>
                    <div id="controlCobro" class="collapse show">
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-12 col-md-6">
                                    <label for="tipo_cobro" class="form-label fw-bold">Tipo de cobro</label>
                                    <select id="tipo_cobro" name="tipo_cobro" class="form-select">
                                        <?php foreach (['Pago normal', 'Descuento', 'Cortesía', 'Control sin costo', 'Convenio'] as $tipo): ?>
                                            <option value="<?= htmlspecialchars($tipo, ENT_QUOTES, 'UTF-8') ?>" <?= $tipoCobroConsulta === $tipo ? 'selected' : '' ?>><?= htmlspecialchars($tipo, ENT_QUOTES, 'UTF-8') ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label for="metodo_pago" class="form-label fw-bold">Método de pago</label>
                                    <select id="metodo_pago" name="metodo_pago" class="form-select">
                                        <?php foreach (['Efectivo', 'Transferencia', 'Tarjeta', 'No aplica'] as $metodo): ?>
                                            <option value="<?= htmlspecialchars($metodo, ENT_QUOTES, 'UTF-8') ?>" <?= $metodoPagoConsulta === $metodo ? 'selected' : '' ?>><?= htmlspecialchars($metodo, ENT_QUOTES, 'UTF-8') ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-12 col-md-4">
                                    <label for="monto_regular" class="form-label">Monto regular</label>
                                    <input id="monto_regular" name="monto_regular" type="number" class="form-control" min="0" step="0.01" value="<?= number_format($montoRegularConsulta, 2, '.', '') ?>">
                                </div>
                                <div class="col-12 col-md-4">
                                    <label for="descuento_monto" class="form-label">Descuento</label>
                                    <input id="descuento_monto" name="descuento_monto" type="number" class="form-control" min="0" step="0.01" value="<?= number_format($descuentoConsulta, 2, '.', '') ?>">
                                </div>
                                <div class="col-12 col-md-4">
                                    <label for="total_cobrado" class="form-label fw-bold">Total cobrado</label>
                                    <input id="total_cobrado" name="total_cobrado" type="number" class="form-control" min="0" step="0.01" value="<?= number_format($totalCobradoConsulta, 2, '.', '') ?>" readonly>
                                </div>
                                <div class="col-12">
                                    <label for="motivo_exoneracion" class="form-label">Motivo de exoneración / descuento</label>
                                    <input id="motivo_exoneracion" name="motivo_exoneracion" type="text" class="form-control" maxlength="255" value="<?= htmlspecialchars($motivoExoneracionConsulta, ENT_QUOTES, 'UTF-8') ?>" placeholder="Justificación requerida para descuentos y exoneraciones">
                                    <div class="invalid-feedback">Debe escribir el motivo para este tipo de cobro.</div>
                                </div>
                                <div class="col-12">
                                    <label for="numero_comprobante" class="form-label">N° de factura / DTE (opcional)</label>
                                    <input id="numero_comprobante" name="numero_comprobante" type="text" class="form-control" maxlength="100" value="<?= htmlspecialchars($comprobanteConsulta, ENT_QUOTES, 'UTF-8') ?>" placeholder="Ej.: FACT-000123 o DTE-456789">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card bg-light mb-4">
                    <div class="card-header fw-bold">Medicamentos, sueros o insumos para aplicar en clínica</div>
                    <div class="card-body">
                        <?php if ($modoEdicion && !empty($ordenesAplicadas)): ?>
                            <p class="small text-muted">Las aplicaciones ya ejecutadas se muestran arriba y se conservarán sin cambios.</p>
                        <?php endif; ?>
                        <label for="buscar_producto_clinica" class="form-label">Buscar medicamento o insumo</label>
                        <input type="search" id="buscar_producto_clinica" class="form-control mb-2"
                               placeholder="Escribe al menos 2 letras del nombre o categoría..." autocomplete="off">
                        <div id="resultados_productos_clinica" class="mb-1" aria-live="polite">
                            <small class="text-muted">Busca un producto para consultar sus existencias.</small>
                        </div>
                        <small class="text-muted d-block mb-3">Los productos sin existencias se muestran como referencia y no pueden agregarse a la aplicación.</small>

                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <strong>Productos seleccionados</strong>
                            <span id="contador_productos_clinica" class="badge bg-primary">0</span>
                        </div>
                        <div id="seleccion_productos_clinica" class="list-group mb-3">
                            <small class="text-muted px-1">Todavía no se han agregado productos.</small>
                        </div>
                        <label class="form-label">Indicaciones de aplicación</label>
                        <input type="text" name="indicaciones_med" class="form-control" maxlength="500" placeholder="Ej.: aplicar por vía indicada y registrar respuesta" value="<?= htmlspecialchars($indicacionesConsulta, ENT_QUOTES, 'UTF-8') ?>">
                        <small class="text-muted">Las existencias se descuentan manualmente desde Salida de inventario.</small>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-bold">Próxima cita (opcional)</label>
                    <input type="date" name="proxima_cita" class="form-control" <?= $modoEdicion ? '' : 'min="' . htmlspecialchars(date('Y-m-d'), ENT_QUOTES, 'UTF-8') . '"' ?> value="<?= htmlspecialchars($modoEdicion ? ($proximaCita ?? '') : '', ENT_QUOTES, 'UTF-8') ?>">
                    <small class="text-muted">Enfermería asignará la hora y aparecerá como pendiente en su panel.</small>
                </div>
                <button type="submit" class="btn btn-success btn-lg w-100 fw-bold">
                    <i class="bi bi-check-circle-fill me-2"></i><?= $modoEdicion ? 'Guardar cambios e imprimir resumen' : 'Finalizar consulta e imprimir resumen' ?>
                </button>
            </form>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const tipoCobro = document.getElementById('tipo_cobro');
    const montoRegular = document.getElementById('monto_regular');
    const descuentoMonto = document.getElementById('descuento_monto');
    const totalCobrado = document.getElementById('total_cobrado');
    const metodoPago = document.getElementById('metodo_pago');
    const motivoExoneracion = document.getElementById('motivo_exoneracion');

    function actualizarControlCobro() {
        if (!tipoCobro || !montoRegular || !descuentoMonto || !totalCobrado || !metodoPago || !motivoExoneracion) return;
        const tipo = tipoCobro.value;
        const regular = Number(montoRegular.value) || 0;
        const descuento = Number(descuentoMonto.value) || 0;
        const requiereMotivo = tipo === 'Descuento' || tipo === 'Cortesía' || tipo === 'Control sin costo';

        if (tipo === 'Cortesía' || tipo === 'Control sin costo') {
            totalCobrado.value = '0.00';
            metodoPago.value = 'No aplica';
            descuentoMonto.value = '0.00';
        } else if (tipo === 'Descuento') {
            totalCobrado.value = Math.max(0, regular - descuento).toFixed(2);
        } else if (tipo === 'Pago normal') {
            descuentoMonto.value = '0.00';
            totalCobrado.value = regular.toFixed(2);
        } else if (tipo === 'Convenio') {
            totalCobrado.value = Math.max(0, regular - descuento).toFixed(2);
        }

        motivoExoneracion.required = requiereMotivo;
        motivoExoneracion.classList.toggle('is-invalid', requiereMotivo && motivoExoneracion.value.trim() === '');
        descuentoMonto.disabled = tipo === 'Pago normal' || tipo === 'Cortesía' || tipo === 'Control sin costo';
    }

    if (tipoCobro) {
        ['tipo_cobro', 'monto_regular', 'descuento_monto'].forEach(function(id) {
            const elemento = document.getElementById(id);
            if (elemento) elemento.addEventListener('change', actualizarControlCobro);
        });
        montoRegular.addEventListener('input', actualizarControlCobro);
        descuentoMonto.addEventListener('input', actualizarControlCobro);
        motivoExoneracion.addEventListener('input', function() {
            motivoExoneracion.classList.toggle('is-invalid', motivoExoneracion.required && motivoExoneracion.value.trim() === '');
        });
        actualizarControlCobro();
    }

    const buscador = document.getElementById('buscar_producto_clinica');
    const resultados = document.getElementById('resultados_productos_clinica');
    const seleccion = document.getElementById('seleccion_productos_clinica');
    const contador = document.getElementById('contador_productos_clinica');
    const formulario = buscador ? buscador.closest('form') : null;
    if (!buscador || !resultados || !seleccion || !contador || !formulario) return;

    const productosSeleccionados = new Map();
    const productosIniciales = <?= json_encode($productosIniciales ?? [], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?: '[]' ?>;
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
            cantidad.max = String(producto.stock + (producto.existente ? producto.cantidadInicial : 0));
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

    productosIniciales.forEach(function(producto) {
        const id = String(producto.id);
        const cantidad = String(producto.cantidad);
        productosSeleccionados.set(id, {
            id: Number(producto.id),
            nombre: producto.nombre,
            categoria: producto.categoria,
            unidad_medida: producto.unidad_medida,
            stock: Number(producto.stock),
            cantidad: cantidad,
            cantidadInicial: Number(cantidad),
            existente: true
        });
    });

    let productosActuales = [];
    renderizarSeleccion();
    function renderizarResultados(productos) {
        productosActuales = productos;
        resultados.replaceChildren();
        if (productos.length === 0) {
            crearMensaje(resultados, 'No se encontraron productos con ese nombre o categoría.');
            return;
        }

        productos.forEach(function(producto) {
            const id = String(producto.id);
            const sinExistencia = Number(producto.stock) <= 0;
            const fila = document.createElement('button');
            fila.type = 'button';
            fila.className = 'list-group-item list-group-item-action d-flex flex-wrap justify-content-between align-items-center gap-2 text-start rounded mb-2';
            fila.setAttribute('aria-pressed', productosSeleccionados.has(id) ? 'true' : 'false');
            if (sinExistencia) {
                fila.disabled = true;
                fila.classList.add('text-muted', 'bg-light');
                fila.setAttribute('aria-label', producto.nombre + ', sin existencias disponibles');
            }
            if (productosSeleccionados.has(id)) fila.classList.add('active');

            const informacion = document.createElement('div');
            const nombre = document.createElement('strong');
            nombre.textContent = producto.nombre;
            const detalle = document.createElement('small');
            detalle.className = 'd-block ' + (productosSeleccionados.has(id) ? 'text-white' : 'text-muted');
            detalle.textContent = producto.categoria + ' · Existencia: ' + producto.stock + ' ' + producto.unidad_medida;
            informacion.append(nombre, detalle);

            const estado = document.createElement('span');
            estado.className = 'small fw-semibold ' + (sinExistencia ? 'text-danger' : '');
            estado.textContent = sinExistencia
                ? 'Sin existencias'
                : (productosSeleccionados.has(id) ? '✓ Seleccionado' : 'Seleccionar');

            fila.addEventListener('click', function() {
                if (productosSeleccionados.has(id)) {
                    productosSeleccionados.delete(id);
                    renderizarSeleccion();
                    renderizarResultados(productosActuales);
                } else {
                    productosSeleccionados.set(id, {
                        id: producto.id,
                        nombre: producto.nombre,
                        categoria: producto.categoria,
                        unidad_medida: producto.unidad_medida,
                        stock: Number(producto.stock),
                        cantidad: '1',
                        cantidadInicial: 0,
                        existente: false
                    });
                    window.clearTimeout(temporizador);
                    if (solicitud) solicitud.abort();
                    buscador.value = '';
                    productosActuales = [];
                    crearMensaje(resultados, 'Busca otro producto para consultar sus existencias.');
                    renderizarSeleccion();
                }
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
            const maximo = producto.stock + (producto.existente ? producto.cantidadInicial : 0);
            if (!Number.isFinite(cantidad) || cantidad <= 0 || cantidad > maximo) {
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
