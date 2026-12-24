<?php
if (!empty($vistaImprimible)) {
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de cobros</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css?v=<?= is_file(__DIR__ . '/../../public/css/style.css') ? filemtime(__DIR__ . '/../../public/css/style.css') : '1' ?>">
    <style>
        @media print { .no-print { display: none !important; } body { background: #fff; } }
        body { font-size: 12px; }
        table { font-size: 11px; }
    </style>
</head>
<body>
<div class="container-fluid p-4">
<?php } else { ?>
<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="container-fluid py-4">
<?php } ?>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h2 class="fw-bold mb-1"><i class="bi bi-cash-stack text-primary me-2"></i>Reporte de ingresos y exoneraciones</h2>
            <div class="text-muted">Rango: <?= htmlspecialchars($fechaInicio, ENT_QUOTES, 'UTF-8') ?> al <?= htmlspecialchars($fechaFin, ENT_QUOTES, 'UTF-8') ?></div>
        </div>
        <?php if (empty($vistaImprimible)): ?>
        <div class="d-flex gap-2 no-print">
            <a class="btn btn-outline-secondary" href="index.php?action=reporte_cobros&amp;fecha_inicio=<?= urlencode($fechaInicio) ?>&amp;fecha_fin=<?= urlencode($fechaFin) ?>&amp;imprimir=1" target="_blank">
                <i class="bi bi-printer me-1"></i>Imprimir reporte
            </a>
            <a class="btn btn-success" href="index.php?action=reporte_cobros&amp;fecha_inicio=<?= urlencode($fechaInicio) ?>&amp;fecha_fin=<?= urlencode($fechaFin) ?>&amp;export=csv">
                <i class="bi bi-file-earmark-excel me-1"></i>Exportar a CSV
            </a>
        </div>
        <?php else: ?>
        <button type="button" class="btn btn-primary no-print" onclick="window.print()">Imprimir / Guardar PDF</button>
        <?php endif; ?>
    </div>

    <?php if (empty($vistaImprimible)): ?>
    <form class="card card-body shadow-sm mb-4 no-print" method="GET">
        <input type="hidden" name="action" value="reporte_cobros">
        <div class="row g-3 align-items-end">
            <div class="col-12 col-md-4">
                <label for="fecha_inicio" class="form-label">Fecha inicial</label>
                <input id="fecha_inicio" name="fecha_inicio" type="date" class="form-control" value="<?= htmlspecialchars($fechaInicio, ENT_QUOTES, 'UTF-8') ?>" required>
            </div>
            <div class="col-12 col-md-4">
                <label for="fecha_fin" class="form-label">Fecha final</label>
                <input id="fecha_fin" name="fecha_fin" type="date" class="form-control" value="<?= htmlspecialchars($fechaFin, ENT_QUOTES, 'UTF-8') ?>" required>
            </div>
            <div class="col-12 col-md-4">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search me-1"></i>Consultar</button>
            </div>
        </div>
    </form>
    <?php endif; ?>

    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-2">
            <div class="card shadow-sm h-100"><div class="card-body"><div class="text-muted small">Consultas atendidas</div><div class="fs-3 fw-bold"><?= (int)$totalConsultas ?></div></div></div>
        </div>
        <div class="col-6 col-xl-2">
            <div class="card shadow-sm h-100"><div class="card-body"><div class="text-muted small">Pago normal</div><div class="fs-4 fw-bold"><?= (int)$consultasNormal ?></div><div class="text-success">$<?= number_format($subtotalNormal, 2) ?></div></div></div>
        </div>
        <div class="col-6 col-xl-2">
            <div class="card shadow-sm h-100"><div class="card-body"><div class="text-muted small">Con descuento</div><div class="fs-4 fw-bold"><?= (int)$consultasDescuento ?></div><div class="text-warning">-$<?= number_format($totalDescontado, 2) ?></div></div></div>
        </div>
        <div class="col-6 col-xl-2">
            <div class="card shadow-sm h-100"><div class="card-body"><div class="text-muted small">Cortesías / sin costo</div><div class="fs-4 fw-bold"><?= (int)$cortesiasControles ?></div><div>$0.00</div></div></div>
        </div>
        <div class="col-12 col-xl-4">
            <div class="card shadow-sm h-100 border-success"><div class="card-body"><div class="text-muted small">Total real en caja</div><div class="fs-2 fw-bold text-success">$<?= number_format($totalRealCaja, 2) ?></div></div></div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-striped table-bordered align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Expediente</th><th>Paciente</th><th>Fecha</th><th>Médico</th>
                        <th>Tipo de cobro</th><th class="text-end">Monto regular</th><th class="text-end">Descuento</th>
                        <th class="text-end">Total cobrado</th><th>Motivo</th><th>Método de pago</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($detalleCobros as $fila): ?>
                    <tr>
                        <td><?= htmlspecialchars($fila['expediente'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars(trim($fila['nombres'] . ' ' . $fila['apellidos']), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars(date('d/m/Y H:i', strtotime($fila['fecha_consulta'])), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($fila['medico'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($fila['tipo_cobro'] ?: 'Pago normal', ENT_QUOTES, 'UTF-8') ?></td>
                        <td class="text-end">$<?= number_format((float)$fila['monto_regular'], 2) ?></td>
                        <td class="text-end">$<?= number_format((float)$fila['descuento_monto'], 2) ?></td>
                        <td class="text-end fw-bold">$<?= number_format((float)$fila['total_cobrado'], 2) ?></td>
                        <td><?= htmlspecialchars($fila['motivo_exoneracion'] ?: '-', ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($fila['metodo_pago'] ?: '-', ENT_QUOTES, 'UTF-8') ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$detalleCobros): ?>
                    <tr><td colspan="10" class="text-center text-muted py-4">No hay consultas registradas en este rango.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php if (empty($vistaImprimible)): ?>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
<?php else: ?>
<script>window.onload = function() { /* La impresión queda a elección del usuario. */ };</script>
</body>
</html>
<?php endif; ?>
