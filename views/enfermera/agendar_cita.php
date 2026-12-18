<?php
require_once __DIR__ . '/../layouts/header.php';
$csrfToken = Security::generateCSRFToken();
?>

<div class="container-fluid py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="mb-1"><i class="bi bi-calendar-plus text-primary me-2"></i>Agendar cita</h2>
            <p class="text-muted mb-0">Programa una cita directa para un paciente.</p>
        </div>
        <a href="index.php?action=nueva_cita" class="btn btn-outline-secondary">Cancelar y volver</a>
    </div>

    <?php if (($_GET['success'] ?? '') === 'cita_agendada'): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            La cita se agendó correctamente.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-12 col-xl-8 col-xxl-7">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white fw-bold">Datos de la cita</div>
                <div class="card-body">
                    <form action="index.php?action=guardar_cita_directa" method="POST" id="formAgendarCita">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                        <input type="hidden" name="paciente_id" id="paciente_id">

                        <div class="mb-3">
                            <label for="buscar_paciente_cita" class="form-label fw-bold">Paciente *</label>
                            <div class="position-relative">
                                <input type="search" id="buscar_paciente_cita" class="form-control" placeholder="Nombre, expediente o DUI..." autocomplete="off" required>
                                <div id="resultados_pacientes_cita" class="list-group position-absolute w-100 shadow-lg mt-1" style="z-index: 1050; display: none; max-height: 280px; overflow-y: auto;"></div>
                            </div>
                            <small id="paciente_seleccionado" class="form-text text-muted">Busca y selecciona un paciente registrado.</small>
                            <a href="index.php?action=nuevo_expediente" class="small d-inline-block mt-1">¿No está registrado? Crear expediente</a>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-12">
                                <label for="medico_id" class="form-label fw-bold">Médico que atenderá (opcional / por asignar)</label>
                                <select name="medico_id" id="medico_id" class="form-select">
                                    <option value="" selected>Sin asignar (se asignará al tomar signos vitales)</option>
                                    <?php foreach ($medicos as $medico): ?>
                                        <option value="<?= (int)$medico['id'] ?>">
                                            <?= htmlspecialchars($medico['nombre'] . ' · ' . $medico['especialidad'], ENT_QUOTES, 'UTF-8') ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-12 col-md-6">
                                <label for="fecha" class="form-label fw-bold">Fecha de la cita *</label>
                                <input type="date" name="fecha" id="fecha" class="form-control" value="<?= htmlspecialchars(date('Y-m-d'), ENT_QUOTES, 'UTF-8') ?>" min="<?= htmlspecialchars(date('Y-m-d'), ENT_QUOTES, 'UTF-8') ?>" required>
                            </div>
                            <div class="col-12 col-md-6">
                                <label for="hora" class="form-label fw-bold">Hora de la cita *</label>
                                <input type="time" name="hora" id="hora" class="form-control" required>
                            </div>
                            <div class="col-12">
                                <label for="motivo" class="form-label fw-bold">Motivo / Nota de enfermería <span class="text-muted fw-normal">(opcional)</span></label>
                                <input type="text" name="motivo" id="motivo" class="form-control" maxlength="255" placeholder="Ej.: Consulta general, llega a las 3:00 p.m., control">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-success fw-bold">
                            <i class="bi bi-calendar-check me-1"></i>Guardar cita
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('formAgendarCita');
    const inputBuscar = document.getElementById('buscar_paciente_cita');
    const pacienteId = document.getElementById('paciente_id');
    const pacienteSeleccionado = document.getElementById('paciente_seleccionado');
    const resultados = document.getElementById('resultados_pacientes_cita');
    let temporizador;
    let solicitud;

    inputBuscar.addEventListener('input', function() {
        inputBuscar.setCustomValidity('');
        pacienteId.value = '';
        pacienteSeleccionado.textContent = 'Busca y selecciona un paciente registrado.';
        const query = this.value.trim();
        window.clearTimeout(temporizador);
        if (solicitud) solicitud.abort();
        if (query.length < 2) {
            resultados.replaceChildren();
            resultados.style.display = 'none';
            return;
        }

        temporizador = window.setTimeout(function() {
            solicitud = new AbortController();
            fetch('index.php?action=buscar_paciente_ajax&q=' + encodeURIComponent(query), {
                headers: { 'Accept': 'application/json' },
                signal: solicitud.signal
            })
            .then(function(response) {
                if (!response.ok) throw new Error('No fue posible completar la búsqueda.');
                return response.json();
            })
            .then(function(pacientes) {
                resultados.replaceChildren();
                if (!Array.isArray(pacientes) || pacientes.length === 0) {
                    const vacio = document.createElement('div');
                    vacio.className = 'list-group-item text-muted';
                    vacio.textContent = 'No se encontraron pacientes.';
                    resultados.appendChild(vacio);
                } else {
                    pacientes.forEach(function(paciente) {
                        const opcion = document.createElement('button');
                        opcion.type = 'button';
                        opcion.className = 'list-group-item list-group-item-action';
                        opcion.textContent = paciente.nombres + ' ' + paciente.apellidos + ' · ' + paciente.expediente +
                            (paciente.dui ? ' · DUI: ' + paciente.dui : '');
                        opcion.addEventListener('click', function() {
                            inputBuscar.setCustomValidity('');
                            pacienteId.value = paciente.id;
                            inputBuscar.value = paciente.nombres + ' ' + paciente.apellidos;
                            pacienteSeleccionado.textContent = 'Paciente seleccionado: ' + paciente.expediente;
                            resultados.style.display = 'none';
                        });
                        resultados.appendChild(opcion);
                    });
                }
                resultados.style.display = 'block';
            })
            .catch(function(error) {
                if (error.name !== 'AbortError') {
                    resultados.replaceChildren();
                    const fallo = document.createElement('div');
                    fallo.className = 'list-group-item text-danger';
                    fallo.textContent = 'Error al buscar pacientes. Intenta de nuevo.';
                    resultados.appendChild(fallo);
                    resultados.style.display = 'block';
                    console.error('Error al buscar pacientes:', error);
                }
            });
        }, 250);
    });

    document.addEventListener('click', function(event) {
        if (!inputBuscar.contains(event.target) && !resultados.contains(event.target)) {
            resultados.style.display = 'none';
        }
    });

    form.addEventListener('submit', function(event) {
        if (!pacienteId.value) {
            event.preventDefault();
            inputBuscar.setCustomValidity('Selecciona un paciente de los resultados de búsqueda.');
            inputBuscar.reportValidity();
            inputBuscar.addEventListener('input', function limpiarValidez() {
                inputBuscar.setCustomValidity('');
                inputBuscar.removeEventListener('input', limpiarValidez);
            });
        }
    });
});
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
