<?php
require_once __DIR__ . '/../layouts/header.php';
$csrfToken = Security::generateCSRFToken();
$ordenesPorPaciente = [];
foreach ($ordenesPendientes as $orden) {
    $ordenesPorPaciente[$orden['paciente_id']][$orden['historial_id']][] = $orden;
}
$historialPorPaciente = [];
foreach ($aplicacionesRealizadas as $aplicacion) {
    $historialPorPaciente[$aplicacion['paciente_id']][$aplicacion['historial_id']][] = $aplicacion;
}
?>

<div class="container-fluid py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="mb-1"><i class="bi bi-calendar2-check text-primary me-2"></i>Citas y aplicaciones pendientes</h2>
            <p class="text-muted mb-0">Asigna hora a las citas de seguimiento y marca las aplicaciones indicadas por el médico. Esto no descuenta existencias; registra el consumo en Salida de inventario.</p>
        </div>
        <a href="index.php?action=pendientes_enfermeria" class="btn btn-outline-secondary">Volver a pendientes</a>
    </div>

    <?php if (($_GET['success'] ?? '') === 'hora_cita_guardada'): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Hora de la cita actualizada correctamente.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif (($_GET['success'] ?? '') === 'aplicacion_registrada' || ($_GET['success'] ?? '') === 'aplicaciones_registradas'): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= ($_GET['success'] ?? '') === 'aplicaciones_registradas' ? 'Aplicaciones marcadas como realizadas.' : 'Aplicación marcada como realizada.' ?>
            El descuento de existencias debe registrarse manualmente en Salida de inventario.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif (($_GET['success'] ?? '') === 'cita_triaje_guardado'): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Triaje registrado. La cita pasó a la cola prioritaria del médico asignado.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-info-subtle">
                    <strong><i class="bi bi-calendar2-week me-2"></i>Citas pendientes de atención (<?= count($citasPendientes) ?>)</strong>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr><th>Paciente</th><th>Fecha</th><th>Hora asignada</th><th>Atención</th></tr>
                        </thead>
                        <tbody>
                        <?php foreach ($citasPendientes as $cita): ?>
                            <?php
                            $horaCita = substr($cita['hora'], 0, 5);
                            $citaListaParaTriaje = $cita['tipo_ingreso'] === 'Citado' && (int)$cita['cita_vencida'] === 1;
                            ?>
                            <tr class="<?= $citaListaParaTriaje ? 'table-primary' : '' ?>"
                                data-cita-at="<?= htmlspecialchars($cita['fecha'] . 'T' . $horaCita . ':00-06:00', ENT_QUOTES, 'UTF-8') ?>"
                                data-tipo-ingreso="<?= htmlspecialchars($cita['tipo_ingreso'], ENT_QUOTES, 'UTF-8') ?>">
                                <td>
                                    <strong class="d-block"><?= htmlspecialchars($cita['paciente_nombre'], ENT_QUOTES, 'UTF-8') ?></strong>
                                    <small class="text-muted"><?= htmlspecialchars($cita['expediente'], ENT_QUOTES, 'UTF-8') ?> · <?= $cita['medico_id'] === null ? 'Médico por asignar' : 'Dr(a). ' . htmlspecialchars($cita['medico_nombre'], ENT_QUOTES, 'UTF-8') ?></small>
                                    <?php if ($cita['motivo']): ?><small class="d-block text-muted"><?= htmlspecialchars($cita['motivo'], ENT_QUOTES, 'UTF-8') ?></small><?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars(date('d/m/Y', strtotime($cita['fecha'])), ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <form action="index.php?action=programar_hora_cita" method="POST" class="d-flex gap-2">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                        <input type="hidden" name="cita_id" value="<?= (int)$cita['id'] ?>">
                                        <input type="hidden" name="return_to" value="pendientes_enfermeria">
                                        <input type="time" name="hora" class="form-control form-control-sm" value="<?= $horaCita !== '00:00' ? htmlspecialchars($horaCita, ENT_QUOTES, 'UTF-8') : '' ?>" required>
                                        <button type="submit" class="btn btn-sm btn-primary">Guardar</button>
                                    </form>
                                </td>
                                <td>
                                    <?php if ($citaListaParaTriaje && $esEnfermeria): ?>
                                        <a href="index.php?action=triaje_cola&amp;cita_id=<?= (int)$cita['id'] ?>" class="btn btn-sm btn-success text-nowrap" data-cita-lista>
                                            <i class="bi bi-activity me-1"></i>Tomar datos y priorizar
                                        </a>
                                    <?php elseif ($esEnfermeria): ?>
                                        <a href="index.php?action=triaje_cola&amp;cita_id=<?= (int)$cita['id'] ?>" class="btn btn-sm btn-success text-nowrap" data-cita-lista hidden>
                                            <i class="bi bi-activity me-1"></i>Tomar datos y priorizar
                                        </a>
                                        <span class="text-muted small" data-cita-espera>Cita programada</span>
                                    <?php elseif ($citaListaParaTriaje): ?>
                                        <span class="badge bg-success-subtle text-success-emphasis" data-cita-lista>Lista para triaje</span>
                                    <?php else: ?>
                                        <span class="badge bg-success-subtle text-success-emphasis" data-cita-lista hidden>Lista para triaje</span>
                                        <span class="text-muted small" data-cita-espera>Cita programada</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!$citasPendientes): ?>
                            <tr><td colspan="4" class="text-center text-muted py-4">No hay citas pendientes de atención.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card shadow-sm" id="medicamentos-por-aplicar">
                <div class="card-header bg-warning-subtle d-flex justify-content-between align-items-center">
                    <strong><i class="bi bi-clipboard2-pulse me-2"></i>Medicamentos e insumos por aplicar (<?= count($ordenesPendientes) ?>)</strong>
                    <?php if ($esEnfermera): ?>
                        <a href="index.php?action=inventario" class="btn btn-sm btn-outline-primary">Ver inventario</a>
                    <?php endif; ?>
                </div>
                <div class="accordion accordion-flush">
                    <?php foreach ($ordenesPorPaciente as $pacienteId => $ordenesPaciente): ?>
                        <?php
                        $primeraOrden = reset($ordenesPaciente)[0];
                        $totalOrdenesPaciente = array_sum(array_map('count', $ordenesPaciente));
                        $encabezadoId = 'paciente-aplicaciones-' . (int)$pacienteId;
                        $contenidoId = 'detalle-aplicaciones-' . (int)$pacienteId;
                        ?>
                        <div class="accordion-item">
                            <h3 class="accordion-header" id="<?= $encabezadoId ?>">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#<?= $contenidoId ?>" aria-expanded="false"
                                        aria-controls="<?= $contenidoId ?>">
                                    <span>
                                        <strong><?= htmlspecialchars($primeraOrden['nombres'] . ' ' . $primeraOrden['apellidos'], ENT_QUOTES, 'UTF-8') ?></strong>
                                        <small class="d-block text-muted">
                                            <?= htmlspecialchars($primeraOrden['expediente'], ENT_QUOTES, 'UTF-8') ?>
                                            · <?= $totalOrdenesPaciente ?> <?= $totalOrdenesPaciente === 1 ? 'aplicación pendiente' : 'aplicaciones pendientes' ?>
                                        </small>
                                    </span>
                                </button>
                            </h3>
                            <div id="<?= $contenidoId ?>" class="accordion-collapse collapse"
                                 aria-labelledby="<?= $encabezadoId ?>">
                                <div class="accordion-body p-0">
                                    <div class="list-group list-group-flush">
                                        <?php foreach ($ordenesPaciente as $historialId => $ordenesConsulta): ?>
                                            <?php $ordenConsulta = $ordenesConsulta[0]; ?>
                                            <div class="p-3 border-bottom">
                                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                                                    <strong>Consulta del <?= htmlspecialchars(date('d/m/Y H:i', strtotime($ordenConsulta['fecha_consulta'])), ENT_QUOTES, 'UTF-8') ?></strong>
                                                    <?php if ($esEnfermera): ?>
                                                        <a class="btn btn-sm btn-outline-primary"
                                                           href="index.php?action=imprimir_aplicaciones_pendientes&amp;paciente_id=<?= (int)$pacienteId ?>&amp;historial_id=<?= (int)$historialId ?>"
                                                           target="_blank" rel="noopener">
                                                            <i class="bi bi-printer me-1"></i>Imprimir ticket
                                                        </a>
                                                    <?php endif; ?>
                                                </div>
                                                <?php foreach ($ordenesConsulta as $orden): ?>
                                                    <div class="mb-2">
                                                        <strong><?= htmlspecialchars($orden['producto'], ENT_QUOTES, 'UTF-8') ?></strong>
                                                        <small class="d-block text-muted">Dr(a). <?= htmlspecialchars($orden['medico'], ENT_QUOTES, 'UTF-8') ?></small>
                                                        <div class="small">Cantidad: <?= htmlspecialchars($orden['cantidad'], ENT_QUOTES, 'UTF-8') ?> <?= htmlspecialchars($orden['unidad_medida'], ENT_QUOTES, 'UTF-8') ?></div>
                                                        <?php if ($orden['indicaciones']): ?><div class="small">Indicaciones: <?= htmlspecialchars($orden['indicaciones'], ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                    <?php if ($esEnfermera): ?>
                                    <div class="d-flex flex-wrap justify-content-end gap-2 p-3 border-top">
                                        <form action="index.php?action=registrar_aplicaciones_paciente" method="POST">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                            <input type="hidden" name="paciente_id" value="<?= (int)$pacienteId ?>">
                                            <button type="submit" class="btn btn-sm btn-success">
                                                <i class="bi bi-check2-circle me-1"></i>Marcar todas como aplicadas
                                            </button>
                                        </form>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <?php if (!$ordenesPendientes): ?>
                        <div class="p-4 text-center text-muted">No hay pacientes con medicamentos o insumos pendientes de aplicación.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-success-subtle">
                    <strong><i class="bi bi-clock-history me-2"></i>Historial de aplicaciones realizadas (<?= count($aplicacionesRealizadas) ?>)</strong>
                </div>
                <?php if ($historialPorPaciente): ?>
                    <div class="accordion accordion-flush">
                        <?php foreach ($historialPorPaciente as $pacienteId => $historialPaciente): ?>
                            <?php
                            $ultimaConsulta = reset($historialPaciente);
                            $ultimaAplicacion = $ultimaConsulta[0];
                            $historialHeaderId = 'historial-aplicaciones-' . (int)$pacienteId;
                            $historialContentId = 'historial-detalle-' . (int)$pacienteId;
                            ?>
                            <div class="accordion-item">
                                <h3 class="accordion-header" id="<?= $historialHeaderId ?>">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#<?= $historialContentId ?>" aria-expanded="false"
                                            aria-controls="<?= $historialContentId ?>">
                                        <span>
                                            <strong><?= htmlspecialchars($ultimaAplicacion['nombres'] . ' ' . $ultimaAplicacion['apellidos'], ENT_QUOTES, 'UTF-8') ?></strong>
                                            <small class="d-block text-muted">
                                                <?= htmlspecialchars($ultimaAplicacion['expediente'], ENT_QUOTES, 'UTF-8') ?>
                                                · <?= array_sum(array_map('count', $historialPaciente)) ?> aplicaciones registradas
                                            </small>
                                        </span>
                                    </button>
                                </h3>
                                <div id="<?= $historialContentId ?>" class="accordion-collapse collapse"
                                     aria-labelledby="<?= $historialHeaderId ?>">
                                    <div class="list-group list-group-flush">
                                        <?php foreach ($historialPaciente as $historialId => $aplicacionesConsulta): ?>
                                            <?php $primeraAplicacion = $aplicacionesConsulta[0]; ?>
                                            <div class="p-3 border-bottom">
                                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                                                    <strong>Consulta del <?= htmlspecialchars(date('d/m/Y H:i', strtotime($primeraAplicacion['fecha_consulta'])), ENT_QUOTES, 'UTF-8') ?></strong>
                                                    <?php if ($esEnfermera): ?>
                                                        <a class="btn btn-sm btn-outline-primary"
                                                           href="index.php?action=imprimir_aplicaciones_pendientes&amp;paciente_id=<?= (int)$pacienteId ?>&amp;historial_id=<?= (int)$historialId ?>"
                                                           target="_blank" rel="noopener">
                                                            <i class="bi bi-printer me-1"></i>Ver / imprimir solicitud
                                                        </a>
                                                    <?php endif; ?>
                                                </div>
                                                <?php foreach ($aplicacionesConsulta as $aplicacion): ?>
                                                    <div class="d-flex flex-wrap justify-content-between gap-2 mb-2">
                                                        <div>
                                                            <strong><?= htmlspecialchars($aplicacion['producto'], ENT_QUOTES, 'UTF-8') ?></strong>
                                                            <div class="small">
                                                                Cantidad: <?= htmlspecialchars($aplicacion['cantidad'], ENT_QUOTES, 'UTF-8') ?>
                                                                <?= htmlspecialchars($aplicacion['unidad_medida'], ENT_QUOTES, 'UTF-8') ?>
                                                            </div>
                                                            <?php if ($aplicacion['indicaciones']): ?>
                                                                <div class="small">Indicaciones: <?= htmlspecialchars($aplicacion['indicaciones'], ENT_QUOTES, 'UTF-8') ?></div>
                                                            <?php endif; ?>
                                                            <small class="text-muted">
                                                                Médico: <?= htmlspecialchars($aplicacion['medico'], ENT_QUOTES, 'UTF-8') ?>
                                                                · Registró: <?= htmlspecialchars($aplicacion['enfermeria'] ?: 'Usuario no disponible', ENT_QUOTES, 'UTF-8') ?>
                                                            </small>
                                                        </div>
                                                        <small class="text-muted">
                                                            <?= $aplicacion['despachado_en'] ? htmlspecialchars(date('d/m/Y H:i', strtotime($aplicacion['despachado_en'])), ENT_QUOTES, 'UTF-8') : 'Fecha no disponible' ?>
                                                        </small>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="p-4 text-center text-muted">Todavía no hay aplicaciones registradas.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
(() => {
    const filasCitas = document.querySelectorAll('[data-cita-at]');
    if (!filasCitas.length) return;

    const actualizarEstadoCitas = () => {
        const ahora = Date.now();
        filasCitas.forEach((fila) => {
            const listaParaTriaje = fila.dataset.tipoIngreso === 'Citado' &&
                Date.parse(fila.dataset.citaAt) <= ahora;
            fila.classList.toggle('table-primary', listaParaTriaje);
            fila.querySelectorAll('[data-cita-lista]').forEach((elemento) => {
                elemento.hidden = !listaParaTriaje;
            });
            fila.querySelectorAll('[data-cita-espera]').forEach((elemento) => {
                elemento.hidden = listaParaTriaje;
            });
        });
    };

    actualizarEstadoCitas();
    window.setInterval(actualizarEstadoCitas, 15000);
})();
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
