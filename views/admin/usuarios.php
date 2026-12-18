<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="container-fluid py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2><i class="bi bi-people-gear text-primary me-2"></i>Usuarios y contraseñas</h2>
            <p class="text-muted mb-0">Administra las cuentas, sus nombres y credenciales de acceso.</p>
        </div>
        <a class="btn btn-outline-secondary" href="index.php?action=usuarios">Volver a usuarios</a>
    </div>
    <?php if (isset($_GET['user_created'])): ?>
        <div class="alert alert-success">El usuario se creó correctamente.</div>
    <?php endif; ?>
    <?php if (isset($_GET['name_updated'])): ?>
        <div class="alert alert-success">El nombre del usuario se actualizó correctamente.</div>
    <?php endif; ?>
    <?php if (isset($_GET['password_updated'])): ?>
        <div class="alert alert-success">La contraseña se actualizó correctamente.</div>
    <?php endif; ?>
    <?php if (isset($_GET['status_updated']) && in_array($_GET['status_updated'], ['0', '1'], true)): ?>
        <div class="alert alert-success"><?= $_GET['status_updated'] === '1' ? 'La cuenta se reactivó.' : 'La cuenta se desactivó y sus registros se conservaron.' ?></div>
    <?php endif; ?>
    <?php $mostrarActualizacion = isset($_GET['name_updated']) || isset($_GET['password_updated']) || isset($_GET['status_updated']) || ($_GET['tab'] ?? '') === 'actualizar'; ?>
    <ul class="nav nav-pills gap-2 mb-4" id="usuarios-tabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link <?= $mostrarActualizacion ? '' : 'active' ?>" id="crear-tab" data-bs-toggle="pill" data-bs-target="#crear-panel" type="button" role="tab" aria-controls="crear-panel" aria-selected="<?= $mostrarActualizacion ? 'false' : 'true' ?>">
                <i class="bi bi-person-plus me-1"></i>Crear usuarios
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link <?= $mostrarActualizacion ? 'active' : '' ?>" id="actualizar-tab" data-bs-toggle="pill" data-bs-target="#actualizar-panel" type="button" role="tab" aria-controls="actualizar-panel" aria-selected="<?= $mostrarActualizacion ? 'true' : 'false' ?>">
                <i class="bi bi-person-gear me-1"></i>Actualizar usuarios existentes
            </button>
        </li>
    </ul>
    <div class="tab-content">
        <div class="tab-pane fade <?= $mostrarActualizacion ? '' : 'show active' ?>" id="crear-panel" role="tabpanel" aria-labelledby="crear-tab" tabindex="0">
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3"><strong><i class="bi bi-person-plus text-primary me-2"></i>Crear usuario nuevo</strong></div>
        <div class="card-body">
            <form action="index.php?action=crear_usuario" method="POST" class="row g-3">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                <div class="col-12 col-md-4">
                    <label class="form-label" for="nuevo-username">Nombre de usuario</label>
                    <input class="form-control" id="nuevo-username" name="username" maxlength="50" pattern="[A-Za-z0-9._-]{3,50}" required>
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label" for="nuevo-nombre">Nombre</label>
                    <input class="form-control" id="nuevo-nombre" name="nombre" maxlength="100" required>
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label" for="nuevo-apellido">Apellido</label>
                    <input class="form-control" id="nuevo-apellido" name="apellido" maxlength="100" required>
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label" for="nuevo-password">Contraseña (mínimo 8 caracteres)</label>
                    <input class="form-control" id="nuevo-password" type="password" name="password" minlength="8" autocomplete="new-password" required>
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label" for="confirmar-password">Repetir contraseña</label>
                    <input class="form-control" id="confirmar-password" type="password" name="password_confirm" minlength="8" autocomplete="new-password" required>
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label" for="nuevo-rol">Rol</label>
                    <select class="form-select" id="nuevo-rol" name="rol_id" required>
                        <option value="">Seleccione un rol</option>
                        <?php foreach ($roles as $rol): ?>
                            <option value="<?= (int)$rol['id'] ?>"><?= htmlspecialchars($rol['nombre'], ENT_QUOTES, 'UTF-8') ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12 col-md-4 campos-medico d-none">
                    <label class="form-label" for="nueva-especialidad">Especialidad</label>
                    <select class="form-select campo-especialidad" id="nueva-especialidad" name="especialidad_id">
                        <option value="">Seleccione especialidad</option>
                        <?php foreach ($especialidades as $especialidad): ?>
                            <option value="<?= (int)$especialidad['id'] ?>"><?= htmlspecialchars($especialidad['nombre'], ENT_QUOTES, 'UTF-8') ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12 col-md-4 campos-medico d-none">
                    <label class="form-label" for="nuevo-jvpm">JVPM</label>
                    <input class="form-control campo-jvpm" id="nuevo-jvpm" name="jvpm" maxlength="20">
                </div>
                <div class="col-12 col-md-4 campos-medico d-none">
                    <label class="form-label" for="nuevo-telefono">Teléfono</label>
                    <input class="form-control" id="nuevo-telefono" name="telefono" maxlength="20">
                </div>
                <div class="col-12 pt-2"><button class="btn btn-primary px-4" type="submit"><i class="bi bi-person-plus me-1"></i>Crear usuario</button></div>
            </form>
        </div>
    </div>
        </div>
        <div class="tab-pane fade <?= $mostrarActualizacion ? 'show active' : '' ?>" id="actualizar-panel" role="tabpanel" aria-labelledby="actualizar-tab" tabindex="0">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <strong><i class="bi bi-person-lines-fill text-primary me-2"></i>Cuentas registradas</strong>
            <span class="badge text-bg-light"><?= count($usuarios) ?> usuarios</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light"><tr><th class="ps-3">Cuenta</th><th>Nombre y apellido</th><th>Rol</th><th>Estado</th><th>Nueva contraseña</th><th>Acciones</th></tr></thead>
                <tbody>
                <?php foreach ($usuarios as $usuario): ?>
                    <tr>
                        <td class="ps-3"><strong><?= htmlspecialchars($usuario['username'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                        <td>
                            <form action="index.php?action=actualizar_nombre_usuario" method="POST" class="d-flex flex-wrap align-items-center gap-1">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                <input type="hidden" name="usuario_id" value="<?= (int)$usuario['id'] ?>">
                                <input class="form-control form-control-sm" style="min-width: 120px; max-width: 180px;" name="nombre" value="<?= htmlspecialchars($usuario['nombre'], ENT_QUOTES, 'UTF-8') ?>" maxlength="100" aria-label="Nombre" required>
                                <input class="form-control form-control-sm" style="min-width: 120px; max-width: 180px;" name="apellido" value="<?= htmlspecialchars($usuario['apellido'], ENT_QUOTES, 'UTF-8') ?>" maxlength="100" aria-label="Apellido">
                                <button class="btn btn-sm btn-outline-primary" type="submit"><i class="bi bi-check2 me-1"></i>Guardar</button>
                            </form>
                        </td>
                        <td><?= htmlspecialchars($usuario['rol'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><span class="badge rounded-pill <?= $usuario['activo'] ? 'text-bg-success' : 'text-bg-secondary' ?>"><?= $usuario['activo'] ? 'Activo' : 'Inactivo' ?></span></td>
                        <td>
                            <form action="index.php?action=cambiar_password_usuario" method="POST" class="d-flex align-items-center gap-1">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                <input type="hidden" name="usuario_id" value="<?= (int)$usuario['id'] ?>">
                                <input class="form-control form-control-sm" style="min-width: 135px;" type="password" name="password" minlength="8" placeholder="Nueva (mín. 8)" autocomplete="new-password" aria-label="Nueva contraseña" required>
                                <input class="form-control form-control-sm" style="min-width: 135px;" type="password" name="password_confirm" minlength="8" placeholder="Repetir contraseña" autocomplete="new-password" aria-label="Repetir contraseña" required>
                                <button class="btn btn-sm btn-primary text-nowrap" type="submit">Actualizar</button>
                            </form>
                        </td>
                        <td>
                            <?php $esPropio = (int)$usuario['id'] === (int)($_SESSION['usuario_id'] ?? $_SESSION['user_id'] ?? 0); ?>
                            <?php if ($esPropio && $usuario['activo']): ?>
                                <button class="btn btn-sm btn-outline-secondary" type="button" disabled title="No puedes desactivar tu propia cuenta">
                                    <i class="bi bi-shield-lock me-1"></i>Tu cuenta
                                </button>
                            <?php else: ?>
                                <form action="index.php?action=cambiar_estado_usuario" method="POST"
                                      onsubmit="return confirm('<?= $usuario['activo'] ? '¿Desactivar esta cuenta? Se conservarán su historial y registros.' : '¿Reactivar esta cuenta?' ?>');">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="usuario_id" value="<?= (int)$usuario['id'] ?>">
                                    <input type="hidden" name="activo" value="<?= $usuario['activo'] ? 0 : 1 ?>">
                                    <button class="btn btn-sm <?= $usuario['activo'] ? 'btn-outline-danger' : 'btn-outline-success' ?> text-nowrap" type="submit">
                                        <i class="bi <?= $usuario['activo'] ? 'bi-person-x' : 'bi-person-check' ?> me-1"></i><?= $usuario['activo'] ? 'Desactivar' : 'Reactivar' ?>
                                    </button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$usuarios): ?><tr><td colspan="6" class="text-center text-muted py-4">No hay usuarios registrados.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
        </div>
    </div>
</div>
<script>
    const rolUsuarioNuevo = document.getElementById('nuevo-rol');
    const camposMedico = document.querySelectorAll('.campos-medico');
    const especialidadMedico = document.querySelector('.campo-especialidad');
    const jvpmMedico = document.querySelector('.campo-jvpm');
    const actualizarCamposMedico = () => {
        const esMedico = rolUsuarioNuevo.value === '3';
        camposMedico.forEach((campo) => campo.classList.toggle('d-none', !esMedico));
        especialidadMedico.required = esMedico;
        jvpmMedico.required = esMedico;
    };
    rolUsuarioNuevo.addEventListener('change', actualizarCamposMedico);
    actualizarCamposMedico();
</script>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
