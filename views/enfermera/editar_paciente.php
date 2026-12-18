<?php
require_once __DIR__ . '/../layouts/header.php';
$csrfToken = Security::generateCSRFToken();
$returnTo = $returnTo ?? 'index.php?action=listar_pacientes';
?>

<div class="container-fluid py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="mb-1"><i class="bi bi-pencil-square text-primary me-2"></i>Editar expediente</h2>
            <p class="text-muted mb-0">Actualiza la información del paciente: <strong><?= htmlspecialchars($paciente['expediente'], ENT_QUOTES, 'UTF-8') ?></strong></p>
        </div>
        <a href="<?= htmlspecialchars($returnTo, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline-secondary">Cancelar y volver</a>
    </div>

    <div class="row">
        <div class="col-12 col-xl-8 col-xxl-7">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white fw-bold">Modificar datos del paciente</div>
                <div class="card-body">
                    <form action="index.php?action=actualizar_paciente" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                        <input type="hidden" name="id" value="<?= (int)$paciente['id'] ?>">
                        <input type="hidden" name="return_to" value="<?= htmlspecialchars($returnTo, ENT_QUOTES, 'UTF-8') ?>">
                        
                        <div class="row g-3 mb-3">
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-bold">Nombres *</label>
                                <input type="text" name="nombres" class="form-control" maxlength="100" pattern="[A-Za-zÁÉÍÓÚÜÑáéíóúüñ' .\-]+" value="<?= htmlspecialchars($paciente['nombres'], ENT_QUOTES, 'UTF-8') ?>" required>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-bold">Apellidos *</label>
                                <input type="text" name="apellidos" class="form-control" maxlength="100" pattern="[A-Za-zÁÉÍÓÚÜÑáéíóúüñ' .\-]+" value="<?= htmlspecialchars($paciente['apellidos'], ENT_QUOTES, 'UTF-8') ?>" required>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-bold">Fecha de nacimiento *</label>
                                <input type="date" name="fecha_nacimiento" class="form-control" value="<?= htmlspecialchars($paciente['fecha_nacimiento'], ENT_QUOTES, 'UTF-8') ?>" required>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-bold">Sexo *</label>
                                <select name="sexo" class="form-select" required>
                                    <option value="Masculino" <?= $paciente['sexo'] === 'Masculino' ? 'selected' : '' ?>>Masculino</option>
                                    <option value="Femenino" <?= $paciente['sexo'] === 'Femenino' ? 'selected' : '' ?>>Femenino</option>
                                    <option value="Otros" <?= $paciente['sexo'] === 'Otros' ? 'selected' : '' ?>>Otros</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-bold">DUI</label>
                                <input type="text" name="dui" class="form-control" maxlength="10" inputmode="numeric" pattern="[0-9]{8}-?[0-9]" value="<?= htmlspecialchars($paciente['dui'] ?: '', ENT_QUOTES, 'UTF-8') ?>">
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-bold">Teléfono (opcional)</label>
                                <input type="tel" name="telefono" class="form-control" maxlength="9" inputmode="numeric" pattern="[0-9]{4}-?[0-9]{4}" value="<?= htmlspecialchars($paciente['telefono'] ?: '', ENT_QUOTES, 'UTF-8') ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold">Dirección</label>
                                <textarea name="direccion" class="form-control" rows="2"><?= htmlspecialchars($paciente['direccion'] ?: '', ENT_QUOTES, 'UTF-8') ?></textarea>
                            </div>
                        </div>

                        <hr>
                        <h6 class="fw-bold text-secondary mb-3"><i class="bi bi-telephone-plus me-1"></i>Contacto de emergencia</h6>
                        <div class="row g-3 mb-4">
                            <div class="col-12 col-md-7">
                                <label class="form-label">Nombre del contacto</label>
                                <input type="text" name="contacto_emergencia_nombre" class="form-control" maxlength="150" pattern="[A-Za-zÁÉÍÓÚÜÑáéíóúüñ' .\-]*" value="<?= htmlspecialchars($paciente['contacto_emergencia_nombre'] ?: '', ENT_QUOTES, 'UTF-8') ?>">
                            </div>
                            <div class="col-12 col-md-5">
                                <label class="form-label">Teléfono del contacto</label>
                                <input type="tel" name="contacto_emergencia_telefono" class="form-control" maxlength="9" inputmode="numeric" pattern="[0-9]{4}-?[0-9]{4}" value="<?= htmlspecialchars($paciente['contacto_emergencia_telefono'] ?: '', ENT_QUOTES, 'UTF-8') ?>">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 fw-bold">Actualizar cambios</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
