<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container-fluid p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h2><i class="bi bi-journal-check text-primary me-2"></i>Consultas atendidas hoy (Editable)</h2>
        <span class="badge bg-primary fs-6">Dr(a). <?= htmlspecialchars($_SESSION['usuario_nombre'] ?? 'Médico', ENT_QUOTES, 'UTF-8') ?></span>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-dark text-white fw-bold">
            <i class="bi bi-clipboard2-check me-2"></i>Consultas atendidas hoy
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Expediente</th>
                            <th>Paciente</th>
                            <th>Hora de atención</th>
                            <th>Diagnóstico resumido</th>
                            <th class="text-center">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($consultasAtendidasHoy)): ?>
                            <?php foreach ($consultasAtendidasHoy as $consultaAtendida): ?>
                                <tr>
                                    <td><span class="badge bg-secondary"><?= htmlspecialchars($consultaAtendida['expediente'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                    <td><?= htmlspecialchars($consultaAtendida['nombres'] . ' ' . $consultaAtendida['apellidos'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($consultaAtendida['hora_atencion'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td>
                                        <span class="d-inline-block text-truncate" style="max-width: 260px;"
                                              title="<?= htmlspecialchars($consultaAtendida['diagnostico'], ENT_QUOTES, 'UTF-8') ?>">
                                            <?= htmlspecialchars($consultaAtendida['diagnostico'], ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-wrap justify-content-center gap-2">
                                            <a class="btn btn-sm btn-outline-primary"
                                               href="index.php?action=editar_consulta&amp;historial_id=<?= (int)$consultaAtendida['historial_id'] ?>&amp;cita_id=<?= (int)$consultaAtendida['cita_id'] ?>&amp;return_to=<?= urlencode('index.php?action=consultas_atendidas') ?>">Editar consulta</a>
                                            <a class="btn btn-sm btn-outline-secondary"
                                               href="index.php?action=imprimir_consulta&amp;cita_id=<?= (int)$consultaAtendida['cita_id'] ?>&amp;return_to=consultas_atendidas"
                                               target="_blank" rel="noopener">Ver / Imprimir</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Todavía no hay consultas atendidas hoy.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
