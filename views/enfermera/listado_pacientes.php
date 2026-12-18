<?php
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/paginacion.php';
$resultadoImportacion = $_SESSION['import_result'] ?? null;
unset($_SESSION['import_result']);
?>

<div class="container-fluid py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="mb-1"><i class="bi bi-people text-primary me-2"></i>Listado de pacientes</h2>
            <p class="text-muted mb-0">Busca y gestiona la información de los pacientes registrados.</p>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalImportarPacientes">
                <i class="bi bi-upload me-1"></i>Importar CSV
            </button>
            <a href="index.php?action=nuevo_expediente" class="btn btn-primary"><i class="bi bi-person-plus me-1"></i>Nuevo expediente</a>
            <a href="index.php?action=dashboard" class="btn btn-outline-secondary">Volver al panel</a>
        </div>
    </div>

    <?php if (($_GET['success'] ?? '') === 'actualizado'): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Datos del paciente actualizados correctamente.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if ($resultadoImportacion !== null): ?>
        <div class="alert <?= empty($resultadoImportacion['errores']) ? 'alert-success' : 'alert-warning' ?> alert-dismissible fade show" role="alert">
            <strong><?= (int)$resultadoImportacion['importados'] ?></strong> expedientes importados correctamente.
            <?php if (!empty($resultadoImportacion['errores'])): ?>
                <div class="mt-2">
                    <strong><?= count($resultadoImportacion['errores']) ?> fila(s) con error:</strong>
                    <ul class="mb-0">
                        <?php foreach ($resultadoImportacion['errores'] as $errorFila): ?>
                            <li>Fila <?= (int)$errorFila['fila'] ?>: <?= htmlspecialchars($errorFila['error'], ENT_QUOTES, 'UTF-8') ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-header bg-white py-3 d-flex align-items-center gap-2">
            <form method="GET" class="d-flex gap-2 flex-grow-1">
                <input type="hidden" name="action" value="listar_pacientes">
                <input type="hidden" name="por_pagina" value="<?= (int)$porPagina ?>">
                <div style="max-width: 400px;" class="flex-grow-1">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input type="search" name="q" value="<?= htmlspecialchars($busqueda, ENT_QUOTES, 'UTF-8') ?>" class="form-control" placeholder="Nombre, expediente o DUI...">
                        <button class="btn btn-primary" type="submit">Buscar</button>
                    </div>
                </div>
                <?php if ($busqueda !== ''): ?>
                    <a href="index.php?action=listar_pacientes&por_pagina=<?= (int)$porPagina ?>" class="btn btn-sm btn-outline-secondary">Limpiar</a>
                <?php endif; ?>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Expediente</th>
                        <th>Nombre Completo</th>
                        <th>DUI</th>
                        <th>Teléfono</th>
                        <th>Sexo</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pacientes as $p): ?>
                    <tr>
                        <td class="fw-bold"><?= htmlspecialchars($p['expediente'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($p['nombres'] . ' ' . $p['apellidos'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($p['dui'] ?: '—', ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($p['telefono'] ?: '—', ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($p['sexo'] ?: '—', ENT_QUOTES, 'UTF-8') ?></td>
                        <td class="text-center">
                            <a href="index.php?action=editar_paciente&amp;id=<?= (int)$p['id'] ?>&amp;pagina=<?= (int)$pagina ?>&amp;por_pagina=<?= (int)$porPagina ?>&amp;q=<?= urlencode($busqueda) ?>" class="btn btn-sm btn-outline-primary" title="Editar información">
                                <i class="bi bi-pencil-square me-1"></i>Editar
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($pacientes)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-people fs-1 d-block mb-2"></i>
                            No se encontraron pacientes registrados.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php
        renderPaginacionVitaSalud([
            'pagina' => $pagina,
            'total_paginas' => $totalPaginas,
            'por_pagina' => $porPagina,
            'total_registros' => $totalPacientes,
            'accion' => 'listar_pacientes',
            'etiqueta' => 'pacientes',
        ]);
        ?>
    </div>
</div>

<div class="modal fade" id="modalImportarPacientes" tabindex="-1" aria-labelledby="modalImportarPacientesLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form action="index.php?action=importar_pacientes_csv" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken ?? Security::generateCSRFToken(), ENT_QUOTES, 'UTF-8') ?>">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalImportarPacientesLabel">
                        <i class="bi bi-upload text-primary me-2"></i>Importar pacientes desde CSV
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted mb-3">Use archivos UTF-8 separados por coma o punto y coma. Encabezados requeridos:</p>
                    <div class="small bg-light border rounded p-2 mb-3">
                        Nombres, Apellidos, Fecha de nacimiento, Sexo, DUI, Teléfono, Dirección, Nombre del contacto, Teléfono del contacto
                    </div>
                    <div class="mb-2">
                        <label for="archivo_csv" class="form-label fw-bold">Archivo CSV *</label>
                        <input type="file" class="form-control" id="archivo_csv" name="archivo_csv" accept=".csv,text/csv" required>
                    </div>
                    <div class="small text-muted">Fecha: dd/mm/aaaa. Los campos vacíos de DUI y teléfono se guardarán sin DUI o con teléfono vacío.</div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-cloud-upload me-1"></i>Importar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
