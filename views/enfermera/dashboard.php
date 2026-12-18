<?php
require_once __DIR__ . '/../layouts/header.php';
$csrfToken = Security::generateCSRFToken();
?>

<div class="container-fluid py-4">
    <div class="mb-4">
        <h2 class="mb-1">Panel de enfermería</h2>
        <p class="text-muted mb-0">Selecciona la tarea que deseas realizar.</p>
    </div>

    <?php if (($_GET['success'] ?? '') === 'cita_cancelada'): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Cita cancelada y retirada de la cola de atención.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (!empty($aplicacionesPendientesDashboard)): ?>
        <?php $totalAplicacionesPendientes = array_sum(array_map('intval', array_column($aplicacionesPendientesDashboard, 'cantidad_aplicaciones'))); ?>
        <section class="card border-danger shadow-sm mb-4" aria-labelledby="aplicaciones-por-atender">
            <div class="card-header bg-danger-subtle d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h5 class="mb-1 text-danger-emphasis" id="aplicaciones-por-atender">
                        <i class="bi bi-bell-fill me-2"></i>Medicamentos pendientes de aplicar
                    </h5>
                    <small class="text-dark">
                        Hay <?= $totalAplicacionesPendientes ?> <?= $totalAplicacionesPendientes === 1 ? 'aplicación' : 'aplicaciones' ?>
                        pendientes para <?= count($aplicacionesPendientesDashboard) ?>
                        <?= count($aplicacionesPendientesDashboard) === 1 ? 'paciente' : 'pacientes' ?>.
                    </small>
                </div>
                <a href="index.php?action=pendientes_enfermeria#medicamentos-por-aplicar" class="btn btn-danger btn-sm">
                    <i class="bi bi-clipboard2-pulse me-1"></i>Revisar y registrar aplicaciones
                </a>
            </div>
            <div class="list-group list-group-flush">
                <?php foreach ($aplicacionesPendientesDashboard as $aplicacionPendiente): ?>
                    <div class="list-group-item">
                        <strong class="d-block"><?= htmlspecialchars($aplicacionPendiente['paciente_nombre'], ENT_QUOTES, 'UTF-8') ?></strong>
                        <small class="text-muted">
                            <?= htmlspecialchars($aplicacionPendiente['expediente'], ENT_QUOTES, 'UTF-8') ?>
                            · <?= (int)$aplicacionPendiente['cantidad_aplicaciones'] ?>
                            <?= (int)$aplicacionPendiente['cantidad_aplicaciones'] === 1 ? 'aplicación' : 'aplicaciones' ?>:
                            <?= htmlspecialchars($aplicacionPendiente['productos_pendientes'], ENT_QUOTES, 'UTF-8') ?>
                        </small>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if (!empty($citasListasParaTriaje)): ?>
        <section class="card border-warning shadow-sm mb-4" aria-labelledby="citas-por-atender">
            <div class="card-header bg-warning-subtle d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h5 class="mb-1 text-dark" id="citas-por-atender">
                        <i class="bi bi-bell-fill text-warning-emphasis me-2"></i>Citas que requieren atención
                    </h5>
                    <small class="text-muted">
                        <?= count($citasListasParaTriaje) ?>
                        <?= count($citasListasParaTriaje) === 1 ? 'paciente ya llegó a su hora de cita' : 'pacientes ya llegaron a su hora de cita' ?>.
                        Registre sus signos vitales para pasarlos a la cola prioritaria.
                    </small>
                </div>
                <a href="index.php?action=pendientes_enfermeria" class="btn btn-sm btn-outline-primary">Ver todas las citas</a>
            </div>
            <div class="list-group list-group-flush">
                <?php foreach ($citasListasParaTriaje as $citaLista): ?>
                    <div class="list-group-item d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div>
                            <strong class="d-block"><?= htmlspecialchars($citaLista['paciente_nombre'], ENT_QUOTES, 'UTF-8') ?></strong>
                            <small class="text-muted">
                                <?= htmlspecialchars($citaLista['expediente'], ENT_QUOTES, 'UTF-8') ?>
                                · Cita <?= htmlspecialchars(date('d/m/Y', strtotime($citaLista['fecha'])), ENT_QUOTES, 'UTF-8') ?>
                                a las <?= htmlspecialchars(substr($citaLista['hora'], 0, 5), ENT_QUOTES, 'UTF-8') ?>
                                · <?= $citaLista['medico_id'] === null ? 'Médico por asignar' : 'Dr(a). ' . htmlspecialchars($citaLista['medico_nombre'], ENT_QUOTES, 'UTF-8') ?>
                            </small>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="index.php?action=triaje_cola&amp;cita_id=<?= (int)$citaLista['id'] ?>" class="btn btn-success text-nowrap">
                                <i class="bi bi-activity me-1"></i>Tomar signos vitales
                            </a>
                            <form action="index.php?action=cancelar_cita" method="POST" data-confirmar-cancelacion>
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                <input type="hidden" name="cita_id" value="<?= (int)$citaLista['id'] ?>">
                                <button type="submit" class="btn btn-outline-danger text-nowrap">
                                    <i class="bi bi-calendar-x me-1"></i>Quitar cita
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-12 col-md-6 col-xl-4">
            <a href="index.php?action=nuevo_expediente" class="card h-100 shadow-sm text-decoration-none">
                <div class="card-body">
                    <i class="bi bi-person-plus fs-2 text-primary"></i>
                    <h5 class="mt-3 text-dark">Crear expediente</h5>
                    <p class="text-muted mb-0">Registrar a un paciente nuevo en la clínica.</p>
                </div>
            </a>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <a href="index.php?action=triaje_cola" class="card h-100 shadow-sm text-decoration-none">
                <div class="card-body">
                    <i class="bi bi-activity fs-2 text-success"></i>
                    <h5 class="mt-3 text-dark">Triaje y cola de espera</h5>
                    <p class="text-muted mb-0">Buscar un paciente, registrar sus signos vitales y asignarlo a un médico.</p>
                </div>
            </a>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <a href="index.php?action=nueva_cita" class="card h-100 shadow-sm text-decoration-none">
                <div class="card-body">
                    <i class="bi bi-calendar-plus fs-2 text-primary"></i>
                    <h5 class="mt-3 text-dark">Agendar cita</h5>
                    <p class="text-muted mb-0">Programar cita directa para un paciente en un día u hora específica.</p>
                </div>
            </a>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <a href="index.php?action=pendientes_enfermeria" class="card h-100 shadow-sm text-decoration-none">
                <div class="card-body">
                    <i class="bi bi-calendar2-check fs-2 text-warning"></i>
                    <h5 class="mt-3 text-dark">Órdenes médicas y seguimientos</h5>
                    <p class="text-muted mb-0">Asignar hora a controles indicados por el médico y aplicar tratamientos pendientes.</p>
                </div>
            </a>
        </div>
    </div>
</div>

<div class="modal fade" id="modalConfirmarCancelacionCita" tabindex="-1" aria-labelledby="modalConfirmarCancelacionCitaTitulo" aria-describedby="modalConfirmarCancelacionCitaMensaje" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-white text-dark">
            <div class="modal-header">
                <h5 class="modal-title" id="modalConfirmarCancelacionCitaTitulo">Confirmar cancelación de cita</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body" id="modalConfirmarCancelacionCitaMensaje">
                ¿Confirmas que el paciente no llegó y deseas cancelar esta cita?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">No, volver</button>
                <button type="button" class="btn btn-danger" id="btnConfirmarCancelacionCita">Sí, cancelar cita</button>
            </div>
        </div>
    </div>
</div>

<script>
(() => {
    const panel = document.getElementById('modalConfirmarCancelacionCita');
    const botonConfirmar = document.getElementById('btnConfirmarCancelacionCita');
    const formularioCitas = document.querySelectorAll('form[data-confirmar-cancelacion]');
    if (!panel || !botonConfirmar || formularioCitas.length === 0) return;

    let formularioPendiente = null;
    document.addEventListener('submit', (event) => {
        const formulario = event.target.closest('form[data-confirmar-cancelacion]');
        if (!formulario) return;
        event.preventDefault();
        formularioPendiente = formulario;
        bootstrap.Modal.getOrCreateInstance(panel).show();
    });

    botonConfirmar.addEventListener('click', () => {
        if (!formularioPendiente) return;
        const formulario = formularioPendiente;
        formularioPendiente = null;
        formulario.submit();
    });
})();
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
