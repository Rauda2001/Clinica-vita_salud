<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php $csrfToken = Security::generateCSRFToken(); ?>
<?php
$seccionesInventario = ['menu', 'producto', 'inventario', 'entrada', 'salida'];
$seccionInventario = $_GET['seccion'] ?? 'menu';
if (!is_string($seccionInventario) || !in_array($seccionInventario, $seccionesInventario, true)) {
    $seccionInventario = 'menu';
}
if (!$esEnfermera && in_array($seccionInventario, ['producto', 'entrada', 'salida'], true)) {
    $seccionInventario = 'menu';
}
$esSalida = $seccionInventario === 'salida';
$titulosInventario = [
    'menu' => 'Inventario y farmacia',
    'producto' => 'Crear nuevo producto',
    'inventario' => 'Revisar inventario',
    'entrada' => 'Registrar ingreso de productos',
    'salida' => 'Registrar salida de inventario'
];
?>

<div class="container-fluid py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="mb-1"><i class="bi bi-capsule text-primary me-2"></i><?= htmlspecialchars($titulosInventario[$seccionInventario], ENT_QUOTES, 'UTF-8') ?></h2>
            <p class="text-muted mb-0">
                <?= $seccionInventario === 'menu'
                    ? 'Seleccione el apartado que desea utilizar.'
                    : 'Control de existencias y órdenes médicas pendientes.' ?>
            </p>
        </div>
        <div class="d-flex gap-2">
            <?php if ($seccionInventario !== 'menu'): ?>
                <a href="index.php?action=inventario" class="btn btn-outline-primary"><i class="bi bi-grid me-1"></i>Menú de farmacia</a>
            <?php endif; ?>
            <a href="<?= $seccionInventario === 'menu' ? 'index.php?action=dashboard' : 'index.php?action=inventario' ?>" class="btn btn-outline-secondary">
                <?= $seccionInventario === 'menu' ? 'Volver al panel' : 'Volver a inventario' ?>
            </a>
        </div>
    </div>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">
            <?php
            $mensajesExito = [
                'aplicacion_registrada' => 'Aplicación marcada como realizada. Registre el descargo del producto en Salida de inventario.',
                'aplicaciones_registradas' => 'Aplicaciones marcadas como realizadas. Registre los descargos en Salida de inventario.',
                'entrada_registrada' => 'Entrada registrada; se actualizaron las existencias y quedó guardado su detalle.',
                'salida_registrada' => 'Salida registrada y existencias actualizadas.',
                'producto_guardado' => 'Producto guardado correctamente.'
            ];
            $codigoExito = is_string($_GET['success']) ? $_GET['success'] : '';
            echo htmlspecialchars($mensajesExito[$codigoExito] ?? 'Operación completada correctamente.', ENT_QUOTES, 'UTF-8');
            ?>
        </div>
    <?php endif; ?>
    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($_GET['error'], ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <?php if ($seccionInventario === 'menu'): ?>
        <div class="row g-4">
            <?php if ($esEnfermera): ?>
            <div class="col-12 col-md-6 col-xl-4">
                <a href="index.php?action=inventario&seccion=producto" class="card h-100 shadow-sm text-decoration-none text-dark">
                    <div class="card-body p-4">
                        <div class="rounded-circle bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center mb-3" style="width: 54px; height: 54px;">
                            <i class="bi bi-plus-lg fs-4"></i>
                        </div>
                        <h5 class="card-title">Crear nuevo producto</h5>
                        <p class="card-text text-muted mb-0">Registre un medicamento o insumo. Se creará con existencia inicial en cero.</p>
                    </div>
                    <div class="card-footer bg-white border-0 text-primary fw-semibold">Abrir apartado <i class="bi bi-arrow-right"></i></div>
                </a>
            </div>
            <?php endif; ?>
            <div class="col-12 col-md-6 col-xl-4">
                <a href="index.php?action=inventario&seccion=inventario" class="card h-100 shadow-sm text-decoration-none text-dark">
                    <div class="card-body p-4">
                        <div class="rounded-circle bg-success-subtle text-success d-inline-flex align-items-center justify-content-center mb-3" style="width: 54px; height: 54px;">
                            <i class="bi bi-clipboard2-data fs-4"></i>
                        </div>
                        <h5 class="card-title">Revisar inventario</h5>
                        <p class="card-text text-muted mb-0">Consulte las existencias, niveles mínimos y órdenes pendientes.</p>
                    </div>
                    <div class="card-footer bg-white border-0 text-success fw-semibold">Abrir apartado <i class="bi bi-arrow-right"></i></div>
                </a>
            </div>
            <?php if ($esEnfermera): ?>
            <div class="col-12 col-md-6 col-xl-4">
                <a href="index.php?action=inventario&seccion=entrada" class="card h-100 shadow-sm text-decoration-none text-dark <?= !$productos ? 'pe-none opacity-50' : '' ?>">
                    <div class="card-body p-4">
                        <div class="rounded-circle bg-info-subtle text-info d-inline-flex align-items-center justify-content-center mb-3" style="width: 54px; height: 54px;">
                            <i class="bi bi-box-arrow-in-down fs-4"></i>
                        </div>
                        <h5 class="card-title">Crear ingreso de productos</h5>
                        <p class="card-text text-muted mb-0">Registre factura, proveedor, comentario y productos recibidos en una sola operación.</p>
                    </div>
                    <div class="card-footer bg-white border-0 text-info fw-semibold">
                        <?= $productos ? 'Abrir apartado' : 'Primero debe crear un producto' ?> <i class="bi bi-arrow-right"></i>
                    </div>
                </a>
            </div>
            <?php endif; ?>
            <div class="col-12 col-md-6 col-xl-4">
                <a href="index.php?action=inventario&seccion=salida" class="card h-100 shadow-sm text-decoration-none text-dark <?= !$productos ? 'pe-none opacity-50' : '' ?>">
                    <div class="card-body p-4">
                        <div class="rounded-circle bg-danger-subtle text-danger d-inline-flex align-items-center justify-content-center mb-3" style="width: 54px; height: 54px;">
                            <i class="bi bi-box-arrow-up fs-4"></i>
                        </div>
                        <h5 class="card-title">Salida de inventario</h5>
                        <p class="card-text text-muted mb-0">Registre productos e insumos utilizados y descuente las cantidades disponibles.</p>
                    </div>
                    <div class="card-footer bg-white border-0 text-danger fw-semibold">
                        <?= $productos ? 'Abrir apartado' : 'No hay productos disponibles' ?> <i class="bi bi-arrow-right"></i>
                    </div>
                </a>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($seccionInventario === 'producto'): ?>
        <div class="card shadow-sm">
            <div class="card-header"><strong>Datos del producto</strong></div>
            <form action="index.php?action=guardar_producto" method="POST">
                <div class="card-body">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="producto_nombre">Nombre del producto</label>
                            <input class="form-control" name="nombre" id="producto_nombre" maxlength="150" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="producto_categoria">Categoría</label>
                            <select class="form-select" name="categoria" id="producto_categoria" required>
                                <option>Medicamento</option><option>Suero</option><option>Insumo</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="producto_descripcion">Descripción <span class="text-muted">(opcional)</span></label>
                            <textarea class="form-control" name="descripcion" id="producto_descripcion" rows="2"></textarea>
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label" for="producto_unidad">Unidad de medida</label>
                            <input class="form-control" name="unidad_medida" id="producto_unidad" value="unidad" maxlength="40" required>
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label" for="producto_stock">Existencia inicial</label>
                            <input class="form-control bg-light" type="number" id="producto_stock" value="0" readonly>
                            <small class="form-text">El producto se crea con stock en cero.</small>
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label" for="producto_stock_minimo">Aviso de stock bajo</label>
                            <input class="form-control" type="number" name="stock_minimo" id="producto_stock_minimo" min="0" step="0.01" value="5" required>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="index.php?action=inventario" class="btn btn-outline-secondary">Cancelar</a>
                    <button class="btn btn-primary" type="submit"><i class="bi bi-check2-circle me-1"></i>Guardar producto</button>
                </div>
            </form>
        </div>
    <?php endif; ?>

    <?php if ($seccionInventario === 'inventario'): ?>
    <div class="row g-4">
        <div class="col-12 col-xl-7">
            <div class="card shadow-sm">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <strong>Stock de medicamentos e insumos</strong>
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <span class="badge text-bg-light"><?= count($productos) ?> productos</span>
                        <a class="btn btn-sm btn-outline-danger" href="index.php?action=imprimir_inventario_bajo" target="_blank" rel="noopener">
                            <i class="bi bi-printer me-1"></i>Imprimir productos con bajo stock
                        </a>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr><th>Producto</th><th>Categoría</th><th>Existencia</th><th>Mínimo</th></tr>
                        </thead>
                        <tbody>
                        <?php foreach ($productos as $producto): ?>
                            <?php $bajo = (float)$producto['stock'] <= (float)$producto['stock_minimo']; ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($producto['nombre'], ENT_QUOTES, 'UTF-8') ?></strong>
                                    <?php if ($producto['descripcion']): ?><small class="d-block text-muted"><?= htmlspecialchars($producto['descripcion'], ENT_QUOTES, 'UTF-8') ?></small><?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($producto['categoria'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><span class="badge <?= $bajo ? 'bg-danger' : 'bg-success' ?>"><?= htmlspecialchars($producto['stock'], ENT_QUOTES, 'UTF-8') ?> <?= htmlspecialchars($producto['unidad_medida'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td><?= htmlspecialchars($producto['stock_minimo'], ENT_QUOTES, 'UTF-8') ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!$productos): ?><tr><td colspan="4" class="text-center text-muted py-4">Aún no hay productos en el inventario.</td></tr><?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

        <div class="col-12 col-xl-5">
            <div class="card shadow-sm">
                <div class="card-header bg-warning-subtle"><strong><i class="bi bi-clipboard2-pulse me-2"></i>Pendientes de aplicación (<?= count($pendientes) ?>)</strong></div>
                <div class="list-group list-group-flush">
                    <?php foreach ($pendientes as $orden): ?>
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between gap-2">
                                <div>
                                    <strong><?= htmlspecialchars($orden['producto'], ENT_QUOTES, 'UTF-8') ?></strong>
                                    <div><?= htmlspecialchars($orden['nombres'] . ' ' . $orden['apellidos'], ENT_QUOTES, 'UTF-8') ?></div>
                                    <small class="text-muted">
                                        <?= htmlspecialchars($orden['expediente'], ENT_QUOTES, 'UTF-8') ?> · <?= htmlspecialchars($orden['medico'], ENT_QUOTES, 'UTF-8') ?>
                                    </small>
                                    <div class="small mt-1">Cantidad: <?= htmlspecialchars($orden['cantidad'], ENT_QUOTES, 'UTF-8') ?> <?= htmlspecialchars($orden['unidad_medida'], ENT_QUOTES, 'UTF-8') ?></div>
                                    <?php if ($orden['indicaciones']): ?><div class="small"><?= htmlspecialchars($orden['indicaciones'], ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
                                </div>
                                <form action="index.php?action=despachar_producto" method="POST" class="align-self-center">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="orden_id" value="<?= (int)$orden['id'] ?>">
                                    <input type="hidden" name="return_to" value="inventario">
                                    <button class="btn btn-sm btn-success" type="submit">Marcar aplicada</button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <?php if (!$pendientes): ?><div class="p-4 text-center text-muted">No hay órdenes pendientes.</div><?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php if ($esEnfermera && in_array($seccionInventario, ['entrada', 'salida'], true)): ?>
<div class="container-fluid pb-4">
    <style>
        .entrada-formulario { overflow: hidden; border: 1px solid #d6e4f0; border-radius: 12px; }
        .entrada-formulario .card-header { padding: 18px 22px; background: linear-gradient(110deg, #0b3c5d, #176b9b); color: #fff; }
        .entrada-formulario .card-header small { color: rgba(255,255,255,.78); }
        .entrada-seccion { padding: 18px; border: 1px solid #e1eaf2; border-radius: 10px; background: #fff; }
        .entrada-seccion-titulo { display: flex; align-items: center; gap: 10px; margin-bottom: 16px; }
        .entrada-seccion-icono { display: inline-flex; width: 36px; height: 36px; align-items: center; justify-content: center; border-radius: 9px; background: #eaf3fb; color: #0b5cab; }
        .entrada-buscador { padding: 18px; border: 1px dashed #9abbd8; border-radius: 10px; background: #f5f9fd; }
        .entrada-buscador .form-control { min-height: 46px; }
        .productoEntradaCoincidencia { border-left: 3px solid transparent; }
        .productoEntradaCoincidencia:hover, .productoEntradaCoincidencia.active { border-left-color: #0d6efd; background: #eaf3ff; }
        .entrada-productos thead th { padding: 12px; border-bottom: 0; background: #edf4fa; color: #234761; font-size: .82rem; text-transform: uppercase; }
        .entrada-productos tbody td { padding: 12px; }
        .entrada-resumen { min-width: 180px; padding: 10px 14px; border: 1px solid #cfe0ee; border-radius: 9px; background: #f7fbff; color: #174a70; }
        .entrada-guardada { overflow: hidden; border: 1px solid #d6e4f0; border-radius: 12px; }
        .entrada-guardada-cabecera { padding: 20px 22px; background: linear-gradient(110deg, #0b3c5d, #176b9b); color: #fff; }
        .entrada-guardada-cabecera .text-white-75 { color: rgba(255,255,255,.78); }
        .entrada-guardada-cabecera .btn { border-color: rgba(255,255,255,.75); color: #fff; }
        .entrada-guardada-cabecera .btn:hover { background: #fff; color: #0b5cab; }
        .entrada-dato { height: 100%; padding: 14px 16px; border: 1px solid #e1eaf2; border-radius: 10px; background: #f8fbfe; }
        .entrada-dato-etiqueta { display: block; margin-bottom: 5px; color: #61798d; font-size: .75rem; font-weight: 700; letter-spacing: .04em; text-transform: uppercase; }
        .entrada-dato-valor { color: #173b55; font-weight: 600; overflow-wrap: anywhere; }
        .entrada-tabla-contenedor { overflow-x: auto; border: 1px solid #dce7f0; border-radius: 10px; }
        .entrada-guardada .entrada-productos tbody tr:last-child td { border-bottom: 0; }
        .entrada-cantidad { display: inline-block; padding: 6px 10px; border-radius: 7px; background: #eaf3fb; color: #174a70; font-weight: 700; white-space: nowrap; }
        @media (max-width: 576px) {
            .entrada-seccion { padding: 14px; }
            .entrada-formulario .card-header { padding: 16px; }
            .entrada-guardada-cabecera { padding: 16px; }
        }
    </style>
    <?php
    $idsMovimiento = $esSalida ? $idsSalidas : $idsEntradas;
    $registroSeleccionado = $esSalida ? $salidaSeleccionada : $entradaSeleccionada;
    $productosSeleccionados = $esSalida ? $productosSalidaSeleccionada : $productosEntradaSeleccionada;
    $indiceSeleccionado = $esSalida ? $indiceSalidaSeleccionada : $indiceEntradaSeleccionada;
    $proximoNumero = $esSalida ? $proximoNumeroSalida : $proximoNumeroIngreso;
    $cantidadMovimientos = count($idsMovimiento);
    $posicionMovimiento = $indiceSeleccionado === null ? $cantidadMovimientos : $indiceSeleccionado;
    $primerMovimiento = $cantidadMovimientos > 0 ? $idsMovimiento[0] : null;
    $ultimoMovimiento = $cantidadMovimientos > 0 ? $idsMovimiento[$cantidadMovimientos - 1] : null;
    $movimientoAnterior = $posicionMovimiento > 0 ? $idsMovimiento[$posicionMovimiento - 1] : null;
    $movimientoSiguiente = $posicionMovimiento < $cantidadMovimientos - 1 ? $idsMovimiento[$posicionMovimiento + 1] : null;
    $tipoMovimiento = $esSalida ? 'salida' : 'entrada';
    $nombreMovimiento = $esSalida ? 'Salida' : 'Ingreso';
    $urlMovimiento = function ($id) use ($tipoMovimiento) {
        return 'index.php?action=inventario&seccion=' . $tipoMovimiento . '&' . $tipoMovimiento . '_id=' . (int)$id;
    };
    ?>
    <div class="card border-primary shadow-sm mb-3">
        <div class="card-body d-flex flex-wrap align-items-center gap-2 py-2">
            <div class="btn-group" role="group" aria-label="Navegar entre <?= strtolower($nombreMovimiento) ?>s">
                <a class="btn btn-outline-primary <?= $primerMovimiento === null || $indiceSeleccionado === 0 ? 'disabled' : '' ?>"
                   href="<?= $primerMovimiento !== null && $indiceSeleccionado !== 0 ? htmlspecialchars($urlMovimiento($primerMovimiento), ENT_QUOTES, 'UTF-8') : '#' ?>"
                   aria-label="Primer registro" title="Primer registro">|&lt;</a>
                <a class="btn btn-outline-primary <?= $movimientoAnterior === null ? 'disabled' : '' ?>"
                   href="<?= $movimientoAnterior !== null ? htmlspecialchars($urlMovimiento($movimientoAnterior), ENT_QUOTES, 'UTF-8') : '#' ?>"
                   aria-label="Registro anterior" title="Registro anterior">&lt;</a>
                <a class="btn btn-outline-primary <?= $movimientoSiguiente === null ? 'disabled' : '' ?>"
                   href="<?= $movimientoSiguiente !== null ? htmlspecialchars($urlMovimiento($movimientoSiguiente), ENT_QUOTES, 'UTF-8') : '#' ?>"
                   aria-label="Registro siguiente" title="Registro siguiente">&gt;</a>
                <a class="btn btn-outline-primary <?= $ultimoMovimiento === null || $indiceSeleccionado === $cantidadMovimientos - 1 ? 'disabled' : '' ?>"
                   href="<?= $ultimoMovimiento !== null && $indiceSeleccionado !== $cantidadMovimientos - 1 ? htmlspecialchars($urlMovimiento($ultimoMovimiento), ENT_QUOTES, 'UTF-8') : '#' ?>"
                   aria-label="Último registro" title="Último registro">&gt;|</a>
            </div>
            <a class="btn btn-primary" href="index.php?action=inventario&amp;seccion=<?= $tipoMovimiento ?>">
                <i class="bi bi-plus-lg me-1"></i>Crear nueva <?= strtolower($nombreMovimiento) ?>
            </a>
            <span class="small text-muted ms-auto">
                <?php if ($indiceSeleccionado !== null): ?>
                    <?= $nombreMovimiento ?> #<?= (int)$registroSeleccionado['id'] ?>
                <?php else: ?>
                    Nueva <?= strtolower($nombreMovimiento) ?> #<?= (int)$proximoNumero ?>
                <?php endif; ?>
            </span>
        </div>
    </div>

    <?php if (isset($_GET['success']) && $_GET['success'] === ($esSalida ? 'salida_registrada' : 'entrada_registrada')): ?>
        <div class="alert alert-success">
            <i class="bi bi-check-circle me-1"></i><?= $esSalida ? 'Salida registrada correctamente; las existencias fueron actualizadas.' : 'Ingreso registrado correctamente; las existencias fueron actualizadas.' ?>
        </div>
    <?php endif; ?>
    <?php if ($registroSeleccionado): ?>
        <?php $comentarioMovimiento = trim((string)($esSalida ? ($registroSeleccionado['motivo'] ?? '') : ($registroSeleccionado['comentario'] ?? ''))); ?>
        <div class="card entrada-guardada shadow-sm">
            <div class="entrada-guardada-cabecera d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div class="d-flex align-items-center gap-3">
                    <span class="entrada-seccion-icono bg-white text-primary fs-5"><i class="bi bi-clipboard2-check"></i></span>
                    <div>
                        <span class="small text-white-75">Detalle de la <?= strtolower($nombreMovimiento) ?></span>
                        <h5 class="mb-1"><?= $nombreMovimiento ?> #<?= (int)$registroSeleccionado['id'] ?></h5>
                        <?php if (!$esSalida): ?><span class="small text-white-75">Factura <?= htmlspecialchars($registroSeleccionado['numero_factura'], ENT_QUOTES, 'UTF-8') ?></span><?php endif; ?>
                    </div>
                </div>
                <a class="btn btn-outline-light" href="index.php?action=imprimir_<?= $tipoMovimiento ?>_inventario&amp;id=<?= (int)$registroSeleccionado['id'] ?>" target="_blank" rel="noopener">
                    <i class="bi bi-file-earmark-pdf me-1"></i>Ver / PDF
                </a>
            </div>
            <div class="card-body p-3 p-lg-4">
                <div class="row g-3 mb-4">
                    <?php if (!$esSalida): ?>
                    <div class="col-12 col-md-6 col-xl-4">
                        <div class="entrada-dato">
                            <span class="entrada-dato-etiqueta"><i class="bi bi-building me-1"></i>Proveedor</span>
                            <span class="entrada-dato-valor"><?= htmlspecialchars($registroSeleccionado['proveedor'], ENT_QUOTES, 'UTF-8') ?></span>
                        </div>
                    </div>
                    <?php endif; ?>
                    <div class="col-12 col-md-6 col-xl-4">
                        <div class="entrada-dato">
                            <span class="entrada-dato-etiqueta"><i class="bi bi-calendar3 me-1"></i>Fecha de registro</span>
                            <span class="entrada-dato-valor"><?= htmlspecialchars(date('d/m/Y H:i', strtotime($registroSeleccionado['created_at'])), ENT_QUOTES, 'UTF-8') ?></span>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-xl-4">
                        <div class="entrada-dato">
                            <span class="entrada-dato-etiqueta"><i class="bi bi-person me-1"></i>Registrado por</span>
                            <span class="entrada-dato-valor"><?= htmlspecialchars($registroSeleccionado['registrado_por'] ?: 'Usuario no disponible', ENT_QUOTES, 'UTF-8') ?></span>
                        </div>
                    </div>
                    <?php if ($comentarioMovimiento !== ''): ?>
                        <div class="col-12">
                            <div class="entrada-dato">
                                <span class="entrada-dato-etiqueta"><i class="bi bi-chat-left-text me-1"></i><?= $esSalida ? 'Motivo / observación' : 'Comentario' ?></span>
                                <span class="entrada-dato-valor"><?= nl2br(htmlspecialchars($comentarioMovimiento, ENT_QUOTES, 'UTF-8')) ?></span>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <h6 class="mb-1 text-primary"><i class="bi bi-box-seam me-2"></i>Productos <?= $esSalida ? 'descargados' : 'recibidos' ?></h6>
                        <small class="text-muted">Detalle de los artículos incluidos en esta <?= strtolower($nombreMovimiento) ?>.</small>
                    </div>
                    <span class="entrada-resumen text-center"><?= count($productosSeleccionados) ?> <?= count($productosSeleccionados) === 1 ? 'producto' : 'productos' ?></span>
                </div>
                <?php if ($productosSeleccionados): ?>
                    <div class="entrada-tabla-contenedor table-responsive">
                        <table class="table entrada-productos align-middle mb-0">
                            <thead><tr><th style="width: 64px;">#</th><th>Producto</th><th style="width: 180px;">Cantidad <?= $esSalida ? 'descargada' : 'recibida' ?></th></tr></thead>
                            <tbody>
                            <?php foreach ($productosSeleccionados as $indice => $productoMovimiento): ?>
                                <tr>
                                    <td class="text-muted"><?= str_pad((string)($indice + 1), 2, '0', STR_PAD_LEFT) ?></td>
                                    <td class="fw-semibold"><?= htmlspecialchars($productoMovimiento['producto_nombre'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><span class="entrada-cantidad"><?= htmlspecialchars($productoMovimiento['cantidad'], ENT_QUOTES, 'UTF-8') ?> <?= htmlspecialchars($productoMovimiento['unidad_medida'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning mb-0">Este registro no tiene productos.</div>
                <?php endif; ?>
            </div>
        </div>
    <?php else: ?>
    <div class="card entrada-formulario shadow-sm">
        <form id="formEntradaInventario" action="index.php?action=registrar_<?= $tipoMovimiento ?>_inventario" method="POST">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div class="d-flex align-items-center gap-3">
                    <span class="entrada-seccion-icono bg-white text-primary fs-5"><i class="bi bi-box-arrow-<?= $esSalida ? 'up' : 'down' ?>"></i></span>
                    <div>
                        <h5 class="mb-1">Registrar <?= strtolower($nombreMovimiento) ?> de suministros</h5>
                        <small><?= $esSalida ? 'Indique el motivo y los productos utilizados para actualizar las existencias.' : 'Registre los datos de compra y los productos recibidos.' ?></small>
                    </div>
                </div>
                <span class="badge rounded-pill bg-white text-primary px-3 py-2"><?= $nombreMovimiento ?> #<?= (int)$proximoNumero ?></span>
            </div>
            <div class="card-body p-3 p-lg-4">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                <div class="entrada-seccion mb-4">
                    <div class="entrada-seccion-titulo">
                        <span class="entrada-seccion-icono"><i class="bi bi-<?= $esSalida ? 'chat-left-text' : 'receipt' ?>"></i></span>
                        <div>
                            <h6 class="mb-0"><?= $esSalida ? 'Motivo de la salida' : 'Información de la compra' ?></h6>
                            <small class="text-muted"><?= $esSalida ? 'Indique el motivo, paciente, sala u otra referencia.' : 'Datos de referencia de la factura y el proveedor.' ?></small>
                        </div>
                    </div>
                    <div class="row g-3">
                        <?php if ($esSalida): ?>
                        <div class="col-12">
                            <label class="form-label fw-semibold" for="salida_motivo">Motivo / observación</label>
                            <textarea class="form-control" id="salida_motivo" name="motivo" rows="2" maxlength="2000"
                                      placeholder="Ej. consumo diario, aplicación en sala o paciente" required></textarea>
                        </div>
                        <?php else: ?>
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold" for="entrada_factura">Número de factura</label>
                            <input class="form-control" id="entrada_factura" name="numero_factura" maxlength="100" placeholder="Ej. 000123" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold" for="entrada_proveedor">Proveedor</label>
                            <input class="form-control" id="entrada_proveedor" name="proveedor" maxlength="150" placeholder="Nombre del proveedor" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold" for="entrada_comentario">Comentario <span class="text-muted fw-normal">(opcional)</span></label>
                            <textarea class="form-control" id="entrada_comentario" name="comentario" rows="2" maxlength="2000"
                                      placeholder="Observaciones de la compra, lote o condiciones de entrega"></textarea>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="entrada-seccion">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                        <div class="entrada-seccion-titulo mb-0">
                            <span class="entrada-seccion-icono"><i class="bi bi-capsule"></i></span>
                            <div>
                                <h6 class="mb-0">Productos <?= $esSalida ? 'utilizados' : 'recibidos' ?></h6>
                                <small class="text-muted"><?= $esSalida ? 'Seleccione los productos y las cantidades que deben descargarse.' : 'Busque y agregue los artículos entregados por el proveedor.' ?></small>
                            </div>
                        </div>
                        <div class="entrada-resumen small">
                            <span class="fw-semibold"><span id="cantidadProductosEntrada">0</span></span> productos agregados
                        </div>
                    </div>
                    <div class="entrada-buscador mb-3">
                        <label class="form-label fw-semibold" for="buscarProductoEntrada"><i class="bi bi-search me-1 text-primary"></i>Buscar en inventario</label>
                        <input class="form-control" id="buscarProductoEntrada" type="search"
                               placeholder="Escriba el nombre del producto" autocomplete="off">
                        <small class="form-text">Seleccione un resultado para agregarlo; verá su existencia actual.</small>
                        <div class="list-group mt-2 overflow-auto" id="resultadosProductosEntrada"
                             role="listbox" style="max-height: 260px;" hidden></div>
                    </div>
                    <div class="table-responsive">
                        <table class="table entrada-productos table-hover align-middle mb-0">
                            <thead><tr><th>Producto</th><th style="width: 200px;">Cantidad <?= $esSalida ? 'a descargar' : 'recibida' ?></th><th style="width: 60px;"></th></tr></thead>
                            <tbody id="productosEntrada">
                                <tr id="productosEntradaVacia"><td colspan="3" class="text-center text-muted py-4">
                                    <i class="bi bi-inboxes fs-3 d-block mb-2"></i>Aún no ha agregado productos a la <?= strtolower($nombreMovimiento) ?>.
                                </td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 px-3 px-lg-4 py-3">
                <span class="small text-muted"><i class="bi bi-shield-check text-primary me-1"></i><?= $esSalida ? 'La salida y el descuento de existencias se guardan juntos.' : 'El ingreso y la actualización de existencias se guardan juntos.' ?></span>
                <div>
                    <a href="index.php?action=inventario" class="btn btn-outline-secondary">Cancelar</a>
                    <button class="btn btn-primary px-4" type="submit"><i class="bi bi-check2-circle me-1"></i>Guardar <?= strtolower($nombreMovimiento) ?></button>
                </div>
            </div>
        </form>
    </div>
    <?php endif; ?>
</div>
<?php endif; ?>

<?php if ($esEnfermera && in_array($seccionInventario, ['entrada', 'salida'], true) && !$registroSeleccionado): ?>
<script>
const productosEntrada = document.getElementById('productosEntrada');
const buscarProductoEntrada = document.getElementById('buscarProductoEntrada');
const resultadosProductosEntrada = document.getElementById('resultadosProductosEntrada');
const formEntradaInventario = document.getElementById('formEntradaInventario');
const cantidadProductosEntrada = document.getElementById('cantidadProductosEntrada');
const esSalidaInventario = <?= $esSalida ? 'true' : 'false' ?>;
const mensajeSinProductosDisponibles = 'No hay productos con existencia disponible para descargar.';
const catalogoProductosEntrada = <?= json_encode(array_map(function ($producto) {
    return [
        'id' => (int)$producto['id'],
        'nombre' => $producto['nombre'],
        'unidad' => $producto['unidad_medida'],
        'stock' => $producto['stock'],
        'stock_minimo' => $producto['stock_minimo']
    ];
}, array_values($productos)), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
function normalizarNombreProducto(nombre) {
    return nombre.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLocaleLowerCase();
}
function mostrarResultadosProductosEntrada() {
    const busqueda = normalizarNombreProducto(buscarProductoEntrada.value.trim());
    resultadosProductosEntrada.replaceChildren();
    resultadosProductosEntrada.dataset.activeIndex = '-1';
    if (!busqueda) {
        resultadosProductosEntrada.hidden = true;
        return;
    }

    const coincidencias = catalogoProductosEntrada.filter(function (producto) {
        return normalizarNombreProducto(producto.nombre).includes(busqueda);
    });
    if (coincidencias.length === 0) {
        const vacio = document.createElement('div');
        vacio.className = 'list-group-item small text-muted';
        vacio.textContent = 'No se encontraron coincidencias. Revise el nombre o registre el producto primero.';
        resultadosProductosEntrada.appendChild(vacio);
        resultadosProductosEntrada.hidden = false;
        return;
    }

    coincidencias.forEach(function (producto) {
        const opcion = document.createElement('div');
        opcion.className = 'list-group-item d-flex justify-content-between align-items-center gap-3 productoEntradaCoincidencia';
        opcion.setAttribute('role', 'option');
        opcion.dataset.productoId = String(producto.id);

        const detalle = document.createElement('span');
        detalle.className = 'me-auto';
        const nombre = document.createElement('strong');
        nombre.textContent = producto.nombre;
        
        const badgeColor = (Number(producto.stock) <= 0) ? 'bg-danger' : 
                          (Number(producto.stock) <= Number(producto.stock_minimo) ? 'bg-warning text-dark' : 'bg-success');
        
        const existencia = document.createElement('small');
        existencia.className = 'd-block mt-1';
        existencia.innerHTML = 'Existencia: <span class="badge ' + badgeColor + '">' + producto.stock + ' ' + producto.unidad + '</span>';
        detalle.append(nombre, existencia);

        const agregar = document.createElement('button');
        agregar.type = 'button';
        agregar.className = 'btn btn-sm btn-primary';
        agregar.innerHTML = '<i class="bi bi-plus-lg me-1"></i>Agregar';
        opcion.append(detalle, agregar);
        resultadosProductosEntrada.appendChild(opcion);
    });
    resultadosProductosEntrada.hidden = false;
}
function agregarProductoSeleccionado(productoId) {
    const producto = catalogoProductosEntrada.find(function (item) {
        return String(item.id) === String(productoId);
    });
    if (!producto) {
        throw new Error('El producto seleccionado no está disponible en el inventario cargado.');
    }
    const productoExistente = Array.from(productosEntrada.querySelectorAll('input[name$="[id]"]'))
        .find(function (input) { return input.value === String(producto.id); });
    if (productoExistente) {
        const cantidadExistente = productoExistente.closest('tr').querySelector('.cantidadProductoEntrada');
        cantidadExistente.focus();
        cantidadExistente.select();
        return;
    }
    if (productosEntrada.querySelectorAll('input[name$="[id]"]').length >= 50) {
        alert('Puede agregar hasta 50 productos por entrada.');
        return;
    }

    const filaVacia = document.getElementById('productosEntradaVacia');
    if (filaVacia) filaVacia.remove();
    const fila = document.createElement('tr');
    const celdaProducto = document.createElement('td');
    const nombreProducto = document.createElement('strong');
    nombreProducto.textContent = producto.nombre;
    
    const badgeColor = (Number(producto.stock) <= 0) ? 'bg-danger' : 
                      (Number(producto.stock) <= Number(producto.stock_minimo) ? 'bg-warning text-dark' : 'bg-success');
    
    const existenciaProducto = document.createElement('small');
    existenciaProducto.className = 'd-block mt-1';
    existenciaProducto.innerHTML = 'Existencia: <span class="badge ' + badgeColor + '">' + producto.stock + ' ' + producto.unidad + '</span>';
    const idProducto = document.createElement('input');
    idProducto.type = 'hidden';
    idProducto.name = 'productos[' + producto.id + '][id]';
    idProducto.value = String(producto.id);
    celdaProducto.append(nombreProducto, existenciaProducto, idProducto);

    const celdaCantidad = document.createElement('td');
    const cantidad = document.createElement('input');
    cantidad.className = 'form-control cantidadProductoEntrada';
    cantidad.type = 'number';
    cantidad.name = 'productos[' + producto.id + '][cantidad]';
    cantidad.min = '0.01';
    cantidad.max = '99999999.99';
    cantidad.step = '0.01';
    cantidad.placeholder = '0.00';
    cantidad.required = true;
    cantidad.setAttribute('aria-label', (esSalidaInventario ? 'Cantidad a descargar de ' : 'Cantidad recibida de ') + producto.nombre);
    celdaCantidad.appendChild(cantidad);

    const celdaAccion = document.createElement('td');
    celdaAccion.className = 'text-center';
    const quitar = document.createElement('button');
    quitar.type = 'button';
    quitar.className = 'btn btn-sm btn-outline-danger quitarProductoEntrada';
    quitar.setAttribute('aria-label', 'Quitar ' + producto.nombre);
    quitar.innerHTML = '<i class="bi bi-trash"></i>';
    celdaAccion.appendChild(quitar);
    fila.append(celdaProducto, celdaCantidad, celdaAccion);
    productosEntrada.appendChild(fila);
    actualizarResumenProductosEntrada();
    cantidad.focus();
    cantidad.select();
}
function actualizarResumenProductosEntrada() {
    cantidadProductosEntrada.textContent = String(productosEntrada.querySelectorAll('input[name$="[id]"]').length);
}
buscarProductoEntrada.addEventListener('input', mostrarResultadosProductosEntrada);
buscarProductoEntrada.addEventListener('keydown', function (event) {
    const opciones = Array.from(resultadosProductosEntrada.querySelectorAll('.productoEntradaCoincidencia'));
    if (resultadosProductosEntrada.hidden || opciones.length === 0) return;
    if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
        event.preventDefault();
        const paso = event.key === 'ArrowDown' ? 1 : -1;
        const actual = Number(resultadosProductosEntrada.dataset.activeIndex || -1);
        const siguiente = actual < 0
            ? (paso > 0 ? 0 : opciones.length - 1)
            : (actual + paso + opciones.length) % opciones.length;
        opciones.forEach(function (opcion, indice) {
            opcion.classList.toggle('active', indice === siguiente);
        });
        resultadosProductosEntrada.dataset.activeIndex = String(siguiente);
        opciones[siguiente].scrollIntoView({ block: 'nearest' });
    } else if (event.key === 'Enter') {
        event.preventDefault();
        const indice = Number(resultadosProductosEntrada.dataset.activeIndex || -1);
        const opcion = opciones[indice >= 0 ? indice : 0];
        agregarProductoSeleccionado(opcion.dataset.productoId);
    } else if (event.key === 'Escape') {
        resultadosProductosEntrada.hidden = true;
    }
});
resultadosProductosEntrada.addEventListener('click', function (event) {
    const opcion = event.target.closest('.productoEntradaCoincidencia');
    if (!opcion) return;
    agregarProductoSeleccionado(opcion.dataset.productoId);
});
productosEntrada.addEventListener('click', function (event) {
    const quitar = event.target.closest('.quitarProductoEntrada');
    if (!quitar) return;
    quitar.closest('tr').remove();
    if (productosEntrada.querySelectorAll('input[name$="[id]"]').length === 0) {
        const filaVacia = document.createElement('tr');
        filaVacia.id = 'productosEntradaVacia';
        filaVacia.innerHTML = '<td colspan="3" class="text-center text-muted py-3">Aún no ha agregado productos.</td>';
        productosEntrada.appendChild(filaVacia);
    }
    actualizarResumenProductosEntrada();
});
formEntradaInventario.addEventListener('submit', function (event) {
    if (productosEntrada.querySelectorAll('input[name$="[id]"]').length === 0) {
        event.preventDefault();
        alert('Busque y agregue al menos un producto antes de guardar la <?= $esSalida ? 'salida' : 'entrada' ?>.');
        buscarProductoEntrada.focus();
    }
});
</script>
<?php endif; ?>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
