<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php $csrfToken = Security::generateCSRFToken(); ?>

<div class="container-fluid p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h2><i class="bi bi-stethoscope text-primary me-2"></i>Panel de Consulta Médica</h2>
        <span class="badge bg-primary fs-6">Dr(a). <?= htmlspecialchars($_SESSION['usuario_nombre'] ?? 'Médico') ?></span>
    </div>

    <?php if (($_GET['success'] ?? '') === 'paciente_retirado'): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Paciente retirado de la cola y cita marcada como cancelada.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-dark text-white fw-bold d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span><i class="bi bi-people-fill me-2"></i>Pacientes asignados en cola de espera</span>
            <small class="fw-normal" id="cola-medico-estado" aria-live="polite">Actualización automática activa</small>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Expediente</th>
                            <th>Paciente</th>
                            <th>Estado</th>
                            <th class="text-center">Acción</th>
                        </tr>
                    </thead>
                    <tbody id="cola-medico-pacientes"
                           data-refresh-url="index.php?action=cola_medico_ajax"
                           data-csrf-token="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                        <?php if (!empty($pacientesEnEspera)): ?>
                            <?php foreach ($pacientesEnEspera as $p): ?>
                                <tr>
                                    <td><span class="badge bg-secondary"><?= htmlspecialchars($p['expediente']) ?></span></td>
                                    <td>
                                        <div class="d-flex flex-wrap align-items-center gap-2">
                                            <strong><?= htmlspecialchars($p['nombres'] . ' ' . $p['apellidos']) ?></strong>
                                            <?php if (($p['tipo_ingreso'] ?? '') === 'Citado'): ?>
                                                <span class="badge bg-primary-subtle text-primary-emphasis">Cita · Prioridad</span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td><span class="badge bg-warning text-dark"><?= htmlspecialchars($p['estado']) ?></span></td>
                                    <td>
                                        <div class="d-flex justify-content-center align-items-center gap-2">
                                        <a href="index.php?action=atender&cita_id=<?= $p['id'] ?>&return_to=<?= urlencode('index.php?action=dashboard') ?>" class="btn btn-success btn-sm fw-bold">
                                            <i class="bi bi-box-arrow-in-right me-1"></i> Llamar / Atender Paciente
                                        </a>
                                        <form action="index.php?action=retirar_paciente_cola" method="POST" class="d-inline"
                                              data-retirar-paciente
                                              data-paciente-nombre="<?= htmlspecialchars($p['nombres'] . ' ' . $p['apellidos'], ENT_QUOTES, 'UTF-8') ?>">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                            <input type="hidden" name="cita_id" value="<?= (int)$p['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle p-0"
                                                    style="width: 26px; height: 26px;"
                                                    aria-label="Marcar que <?= htmlspecialchars($p['nombres'] . ' ' . $p['apellidos'], ENT_QUOTES, 'UTF-8') ?> se retiró antes de la consulta"
                                                    title="Marcar paciente como retirado">
                                                <i class="bi bi-x-lg" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    <i class="bi bi-check-circle fs-3 text-success d-block mb-2"></i>
                                    No tienes pacientes asignados pendientes en la cola de espera.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<div class="modal fade" id="modalConfirmarRetiro" tabindex="-1" aria-labelledby="modalConfirmarRetiroTitulo" aria-describedby="modalConfirmarRetiroMensaje" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-white text-dark">
            <div class="modal-header">
                <h5 class="modal-title" id="modalConfirmarRetiroTitulo">Confirmar cancelación de cita</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <p class="mb-0" id="modalConfirmarRetiroMensaje">
                    ¿Confirmas que <strong id="modalConfirmarRetiroPaciente"></strong> se retiró antes de la consulta y deseas quitarlo de la cola?
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">No, volver</button>
                <button type="button" class="btn btn-danger" id="btnConfirmarRetiro">Sí, cancelar cita</button>
            </div>
        </div>
    </div>
</div>

<script>
(() => {
    const tbody = document.getElementById('cola-medico-pacientes');
    const estado = document.getElementById('cola-medico-estado');
    const modalElemento = document.getElementById('modalConfirmarRetiro');
    const pacienteModal = document.getElementById('modalConfirmarRetiroPaciente');
    const botonConfirmarRetiro = document.getElementById('btnConfirmarRetiro');
    if (!tbody || !estado || !modalElemento || !pacienteModal || !botonConfirmarRetiro) return;

    let actualizando = false;
    let formularioPendiente = null;
    tbody.addEventListener('submit', function(event) {
        const formulario = event.target.closest('form[data-retirar-paciente]');
        if (!formulario) return;
        event.preventDefault();
        formularioPendiente = formulario;
        pacienteModal.textContent = formulario.dataset.pacienteNombre || 'este paciente';
        bootstrap.Modal.getOrCreateInstance(modalElemento).show();
    });

    botonConfirmarRetiro.addEventListener('click', function() {
        if (!formularioPendiente) return;
        const formulario = formularioPendiente;
        formularioPendiente = null;
        formulario.submit();
    });

    const actualizarCola = async () => {
        if (actualizando || document.visibilityState !== 'visible') return;
        actualizando = true;
        try {
            const respuesta = await fetch(tbody.dataset.refreshUrl, {
                cache: 'no-store',
                credentials: 'same-origin',
                headers: {
                    Accept: 'application/json',
                    'X-Background-Request': '1'
                }
            });
            if (!respuesta.ok) throw new Error('No fue posible consultar la cola.');
            const pacientes = await respuesta.json();
            if (!Array.isArray(pacientes)) throw new Error('La respuesta de la cola no es válida.');

            const filas = pacientes.map((paciente) => {
                const id = Number(paciente.id);
                if (!Number.isSafeInteger(id) || id < 1) {
                    throw new Error('La respuesta contiene un paciente no válido.');
                }

                const fila = document.createElement('tr');
                const expediente = document.createElement('td');
                const expedienteBadge = document.createElement('span');
                expedienteBadge.className = 'badge bg-secondary';
                expedienteBadge.textContent = paciente.expediente ?? '';
                expediente.append(expedienteBadge);

                const nombre = document.createElement('td');
                const nombreContenido = document.createElement('div');
                nombreContenido.className = 'd-flex flex-wrap align-items-center gap-2';
                const nombreTexto = document.createElement('strong');
                nombreTexto.textContent = `${paciente.nombres ?? ''} ${paciente.apellidos ?? ''}`.trim();
                nombreContenido.append(nombreTexto);
                if (paciente.tipo_ingreso === 'Citado') {
                    const prioridad = document.createElement('span');
                    prioridad.className = 'badge bg-primary-subtle text-primary-emphasis';
                    prioridad.textContent = 'Cita · Prioridad';
                    nombreContenido.append(prioridad);
                }
                nombre.append(nombreContenido);

                const estadoCelda = document.createElement('td');
                const estadoBadge = document.createElement('span');
                estadoBadge.className = 'badge bg-warning text-dark';
                estadoBadge.textContent = paciente.estado ?? '';
                estadoCelda.append(estadoBadge);

                const accion = document.createElement('td');
                const acciones = document.createElement('div');
                acciones.className = 'd-flex justify-content-center align-items-center gap-2';
                const enlace = document.createElement('a');
                enlace.href = `index.php?action=atender&cita_id=${encodeURIComponent(id)}&return_to=${encodeURIComponent('index.php?action=dashboard')}`;
                enlace.className = 'btn btn-success btn-sm fw-bold';
                const icono = document.createElement('i');
                icono.className = 'bi bi-box-arrow-in-right me-1';
                icono.setAttribute('aria-hidden', 'true');
                enlace.append(icono);
                enlace.append(document.createTextNode('Llamar / Atender Paciente'));
                const formularioRetiro = document.createElement('form');
                formularioRetiro.action = 'index.php?action=retirar_paciente_cola';
                formularioRetiro.method = 'POST';
                formularioRetiro.className = 'd-inline';
                formularioRetiro.dataset.retirarPaciente = '';
                formularioRetiro.dataset.pacienteNombre = `${paciente.nombres ?? ''} ${paciente.apellidos ?? ''}`.trim();
                const csrf = document.createElement('input');
                csrf.type = 'hidden';
                csrf.name = 'csrf_token';
                csrf.value = tbody.dataset.csrfToken;
                const citaId = document.createElement('input');
                citaId.type = 'hidden';
                citaId.name = 'cita_id';
                citaId.value = String(id);
                const retirar = document.createElement('button');
                retirar.type = 'submit';
                retirar.className = 'btn btn-sm btn-outline-danger rounded-circle p-0';
                retirar.style.width = '26px';
                retirar.style.height = '26px';
                retirar.setAttribute('aria-label', `Marcar que ${formularioRetiro.dataset.pacienteNombre} se retiró antes de la consulta`);
                retirar.title = 'Marcar paciente como retirado';
                const iconoRetiro = document.createElement('i');
                iconoRetiro.className = 'bi bi-x-lg';
                iconoRetiro.setAttribute('aria-hidden', 'true');
                retirar.append(iconoRetiro);
                formularioRetiro.append(csrf, citaId, retirar);
                acciones.append(enlace, formularioRetiro);
                accion.append(acciones);

                fila.append(expediente, nombre, estadoCelda, accion);
                return fila;
            });

            if (filas.length === 0) {
                const filaVacia = document.createElement('tr');
                const mensaje = document.createElement('td');
                mensaje.colSpan = 4;
                mensaje.className = 'text-center text-muted py-4';
                mensaje.textContent = 'No tienes pacientes asignados pendientes en la cola de espera.';
                filaVacia.append(mensaje);
                filas.push(filaVacia);
            }

            tbody.replaceChildren(...filas);
            estado.textContent = 'Actualización automática activa';
            estado.classList.remove('text-warning');
        } catch (error) {
            estado.textContent = 'No se pudo actualizar la cola; se volverá a intentar.';
            estado.classList.add('text-warning');
        } finally {
            actualizando = false;
        }
    };

    window.setInterval(actualizarCola, 5000);
})();
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>