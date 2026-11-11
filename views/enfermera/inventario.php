<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php $csrfToken = Security::generateCSRFToken(); ?>
<?php
$seccionesInventario = ['menu', 'producto', 'inventario', 'entrada'];
$seccionInventario = $_GET['seccion'] ?? 'menu';
if (!is_string($seccionInventario) || !in_array($seccionInventario, $seccionesInventario, true)) {
    $seccionInventario = 'menu';
}
if (!$esAdmin && in_array($seccionInventario, ['producto', 'entrada'], true)) {
    $seccionInventario = 'menu';
}
$titulosInventario = [
    'menu' => 'Inventario y farmacia',
    'producto' => 'Crear nuevo producto',
    'inventario' => 'Revisar inventario',
    'entrada' => 'Registrar ingreso de productos'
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
            <a href="index.php?action=dashboard" class="btn btn-outline-secondary">Volver al panel</a>
        </div>
    </div>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">
            <?php
            $mensajesExito = [
                'despacho_realizado' => 'Despacho registrado y stock actualizado.',
                'entrada_registrada' => 'Entrada registrada; se actualizaron las existencias y quedó guardado su detalle.',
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
            <?php if ($esAdmin): ?>
            <div class="col-md-6 col-xl-4">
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
            <div class="col-md-6 col-xl-4">
                <a href="index.php?action=inventario&seccion=inventario" class="card h-100 shadow-sm text-decoration-none text-dark">
                    <div class="card-body p-4">
                        <div class="rounded-circle bg-success-subtle text-success d-inline-flex align-items-center justify-content-center mb-3" style="width: 54px; height: 54px;">
                            <i class="bi bi-clipboard2-data fs-4"></i>
                        </div>
                        <h5 class="card-title">Revisar inventario</h5>
                        <p class="card-text text-muted mb-0">Consulte las existencias, niveles mínimos, ingresos recientes y órdenes pendientes.</p>
                    </div>
                    <div class="card-footer bg-white border-0 text-success fw-semibold">Abrir apartado <i class="bi bi-arrow-right"></i></div>
                </a>
            </div>
            <?php if ($esAdmin): ?>
            <div class="col-md-6 col-xl-4">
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
        </div>
    <?php endif; ?>

    <?php if ($seccionInventario === 'producto'): ?>
        <div class="card shadow-sm">
            <div class="card-header"><strong>Datos del producto</strong></div>
            <form action="index.php?action=guardar_producto" method="POST">
                <div class="card-body">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="producto_nombre">Nombre del producto</label>
                            <input class="form-control" name="nombre" id="producto_nombre" maxlength="150" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="producto_categoria">Categoría</label>
                            <select class="form-select" name="categoria" id="producto_categoria" required>
                                <option>Medicamento</option><option>Suero</option><option>Insumo</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="producto_descripcion">Descripción <span class="text-muted">(opcional)</span></label>
                            <textarea class="form-control" name="descripcion" id="producto_descripcion" rows="2"></textarea>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="producto_unidad">Unidad de medida</label>
                            <input class="form-control" name="unidad_medida" id="producto_unidad" value="unidad" maxlength="40" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="producto_stock">Existencia inicial</label>
                            <input class="form-control bg-light" type="number" id="producto_stock" value="0" readonly>
                            <small class="form-text">El producto se crea con stock en cero.</small>
                        </div>
                        <div class="col-md-4">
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
        <div class="col-xl-7">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <strong>Stock de medicamentos e insumos</strong>
                    <span class="badge text-bg-light"><?= count($productos) ?> productos</span>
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

            <div class="card shadow-sm mt-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <strong><i class="bi bi-receipt me-2"></i>Entradas recientes</strong>
                    <span class="badge text-bg-light"><?= count($entradas) ?> de 10</span>
                </div>
                <?php if ($entradas): ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr><th>Factura / proveedor</th><th>Productos recibidos</th><th>Registro</th><th></th></tr>
                            </thead>
                            <tbody>
                            <?php foreach ($entradas as $entrada): ?>
                                <tr>
                                    <td>
                                        <strong><?= htmlspecialchars($entrada['numero_factura'], ENT_QUOTES, 'UTF-8') ?></strong>
                                        <span class="d-block"><?= htmlspecialchars($entrada['proveedor'], ENT_QUOTES, 'UTF-8') ?></span>
                                        <?php if ($entrada['comentario']): ?>
                                            <small class="d-block text-muted"><?= nl2br(htmlspecialchars($entrada['comentario'], ENT_QUOTES, 'UTF-8')) ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php foreach ($entrada['productos'] as $productoEntrada): ?>
                                            <span class="d-block small">
                                                <?= htmlspecialchars($productoEntrada['producto_nombre'], ENT_QUOTES, 'UTF-8') ?>:
                                                <?= htmlspecialchars($productoEntrada['cantidad'], ENT_QUOTES, 'UTF-8') ?>
                                                <?= htmlspecialchars($productoEntrada['unidad_medida'], ENT_QUOTES, 'UTF-8') ?>
                                            </span>
                                        <?php endforeach; ?>
                                    </td>
                                    <td class="text-nowrap">
                                        <span class="d-block"><?= htmlspecialchars(date('d/m/Y H:i', strtotime($entrada['created_at'])), ENT_QUOTES, 'UTF-8') ?></span>
                                        <small class="text-muted"><?= htmlspecialchars($entrada['registrado_por'] ?: 'Usuario no disponible', ENT_QUOTES, 'UTF-8') ?></small>
                                    </td>
                                    <td class="text-end">
                                        <a class="btn btn-sm btn-outline-primary text-nowrap"
                                           href="index.php?action=imprimir_entrada_inventario&id=<?= (int)$entrada['id'] ?>"
                                           target="_blank" rel="noopener">
                                            <i class="bi bi-file-earmark-pdf me-1"></i>Ver / PDF
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="p-4 text-center text-muted">Todavía no se han registrado entradas de suministros.</div>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-xl-5">
            <div class="card shadow-sm">
                <div class="card-header bg-warning-subtle"><strong><i class="bi bi-clipboard2-pulse me-2"></i>Pendientes de despacho / aplicación (<?= count($pendientes) ?>)</strong></div>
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
                                    <button class="btn btn-sm btn-success" type="submit">Despachar / aplicar</button>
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

<?php if ($esAdmin && $seccionInventario === 'entrada'): ?>
<div class="container-fluid pb-4">
    <?php
    $cantidadIngresos = count($idsEntradas);
    $posicionIngreso = $indiceEntradaSeleccionada === null ? $cantidadIngresos : $indiceEntradaSeleccionada;
    $primerIngreso = $cantidadIngresos > 0 ? $idsEntradas[0] : null;
    $ultimoIngreso = $cantidadIngresos > 0 ? $idsEntradas[$cantidadIngresos - 1] : null;
    $ingresoAnterior = $posicionIngreso > 0 ? $idsEntradas[$posicionIngreso - 1] : null;
    $ingresoSiguiente = $posicionIngreso < $cantidadIngresos - 1 ? $idsEntradas[$posicionIngreso + 1] : null;
    $urlIngreso = function ($id) {
        return 'index.php?action=inventario&seccion=entrada&entrada_id=' . (int)$id;
    };
    ?>
    <div class="card border-primary shadow-sm mb-3">
        <div class="card-body d-flex flex-wrap align-items-center gap-2 py-2">
            <div class="btn-group" role="group" aria-label="Navegar entre ingresos">
                <a class="btn btn-outline-primary <?= $primerIngreso === null || $indiceEntradaSeleccionada === 0 ? 'disabled' : '' ?>"
                   href="<?= $primerIngreso !== null && $indiceEntradaSeleccionada !== 0 ? htmlspecialchars($urlIngreso($primerIngreso), ENT_QUOTES, 'UTF-8') : '#' ?>"
                   aria-label="Primer ingreso" title="Primer ingreso"><i class="bi bi-skip-backward-fill"></i></a>
                <a class="btn btn-outline-primary <?= $ingresoAnterior === null ? 'disabled' : '' ?>"
                   href="<?= $ingresoAnterior !== null ? htmlspecialchars($urlIngreso($ingresoAnterior), ENT_QUOTES, 'UTF-8') : '#' ?>"
                   aria-label="Ingreso anterior" title="Ingreso anterior"><i class="bi bi-caret-left-fill"></i></a>
                <a class="btn btn-outline-primary <?= $ingresoSiguiente === null ? 'disabled' : '' ?>"
                   href="<?= $ingresoSiguiente !== null ? htmlspecialchars($urlIngreso($ingresoSiguiente), ENT_QUOTES, 'UTF-8') : '#' ?>"
                   aria-label="Ingreso siguiente" title="Ingreso siguiente"><i class="bi bi-caret-right-fill"></i></a>
                <a class="btn btn-outline-primary <?= $ultimoIngreso === null || $indiceEntradaSeleccionada === $cantidadIngresos - 1 ? 'disabled' : '' ?>"
                   href="<?= $ultimoIngreso !== null && $indiceEntradaSeleccionada !== $cantidadIngresos - 1 ? htmlspecialchars($urlIngreso($ultimoIngreso), ENT_QUOTES, 'UTF-8') : '#' ?>"
                   aria-label="Último ingreso" title="Último ingreso"><i class="bi bi-skip-forward-fill"></i></a>
            </div>
            <a class="btn btn-primary" href="index.php?action=inventario&amp;seccion=entrada">
                <i class="bi bi-plus-lg me-1"></i>Crear nuevo ingreso
            </a>
            <span class="small text-muted ms-auto">
                <?php if ($indiceEntradaSeleccionada !== null): ?>
                    Ingreso #<?= (int)$entradaSeleccionada['id'] ?>
                <?php else: ?>
                    Nuevo ingreso #<?= (int)$proximoNumeroIngreso ?>
                <?php endif; ?>
            </span>
        </div>
    </div>

    <?php if (isset($_GET['success']) && $_GET['success'] === 'entrada_registrada'): ?>
        <div class="alert alert-success">
            <i class="bi bi-check-circle me-1"></i>Ingreso registrado correctamente; las existencias fueron actualizadas.
        </div>
    <?php endif; ?>
    <?php if ($entradaSeleccionada): ?>
        <div class="card shadow-sm">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h5 class="mb-1">Ingreso de productos #<?= (int)$entradaSeleccionada['id'] ?></h5>
                    <span class="text-muted">Factura <?= htmlspecialchars($entradaSeleccionada['numero_factura'], ENT_QUOTES, 'UTF-8') ?></span>
                </div>
                <a class="btn btn-outline-primary" href="index.php?action=imprimir_entrada_inventario&amp;id=<?= (int)$entradaSeleccionada['id'] ?>" target="_blank" rel="noopener">
                    <i class="bi bi-file-earmark-pdf me-1"></i>Ver / PDF
                </a>
            </div>
            <div class="card-body">
                <div class="row g-3 mb-4">
                    <div class="col-md-3"><strong class="d-block text-muted small">PROVEEDOR</strong><?= htmlspecialchars($entradaSeleccionada['proveedor'], ENT_QUOTES, 'UTF-8') ?></div>
                    <div class="col-md-3"><strong class="d-block text-muted small">FECHA</strong><?= htmlspecialchars(date('d/m/Y H:i', strtotime($entradaSeleccionada['created_at'])), ENT_QUOTES, 'UTF-8') ?></div>
                    <div class="col-md-3"><strong class="d-block text-muted small">REGISTRADO POR</strong><?= htmlspecialchars($entradaSeleccionada['registrado_por'] ?: 'Usuario no disponible', ENT_QUOTES, 'UTF-8') ?></div>
                    <div class="col-md-3"><strong class="d-block text-muted small">COMENTARIO</strong><?= htmlspecialchars($entradaSeleccionada['comentario'] ?: 'Sin comentarios', ENT_QUOTES, 'UTF-8') ?></div>
                </div>
                <?php if ($productosEntradaSeleccionada): ?>
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0">
                            <thead class="table-light"><tr><th>#</th><th>Producto recibido</th><th>Cantidad</th></tr></thead>
                            <tbody>
                            <?php foreach ($productosEntradaSeleccionada as $indice => $productoEntrada): ?>
                                <tr>
                                    <td><?= $indice + 1 ?></td>
                                    <td><?= htmlspecialchars($productoEntrada['producto_nombre'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($productoEntrada['cantidad'], ENT_QUOTES, 'UTF-8') ?> <?= htmlspecialchars($productoEntrada['unidad_medida'], ENT_QUOTES, 'UTF-8') ?></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning mb-0">Este ingreso no tiene productos registrados.</div>
                <?php endif; ?>
            </div>
        </div>
    <?php else: ?>
    <div class="card shadow-sm">
        <form id="formEntradaInventario" action="index.php?action=registrar_entrada_inventario" method="POST">
            <div class="card-header">
                <div>
                    <h5 class="mb-1"><i class="bi bi-box-arrow-in-down text-primary me-2"></i>Registrar entrada de suministros</h5>
                    <small class="text-muted">Registre la compra y actualice las existencias en un solo paso.</small>
                </div>
            </div>
            <div class="card-body">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label" for="entrada_factura">Número de factura</label>
                        <input class="form-control" id="entrada_factura" name="numero_factura" maxlength="100" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="entrada_proveedor">Proveedor</label>
                        <input class="form-control" id="entrada_proveedor" name="proveedor" maxlength="150" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="entrada_comentario">Comentario adicional <span class="text-muted">(opcional)</span></label>
                        <textarea class="form-control" id="entrada_comentario" name="comentario" rows="2" maxlength="2000"
                                  placeholder="Observaciones de la compra, lote o condiciones de entrega"></textarea>
                    </div>
                </div>
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                    <div>
                        <h6 class="mb-0">Productos recibidos</h6>
                        <small class="text-muted">Busque y agregue cada producto del inventario; luego indique la cantidad recibida.</small>
                    </div>
                </div>
                <div class="border rounded p-3 mb-3 bg-light">
                    <label class="form-label fw-semibold" for="buscarProductoEntrada">Buscar en inventario</label>
                    <input class="form-control" id="buscarProductoEntrada" type="search"
                           placeholder="Escriba parte del nombre del producto" autocomplete="off">
                    <small class="form-text">Seleccione un resultado para agregarlo. Se muestra su existencia actual.</small>
                    <div class="list-group mt-2 overflow-auto" id="resultadosProductosEntrada"
                         role="listbox" style="max-height: 260px;" hidden></div>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0">
                        <thead class="table-light"><tr><th>Producto</th><th style="width: 200px;">Cantidad recibida</th><th style="width: 60px;"></th></tr></thead>
                        <tbody id="productosEntrada">
                            <tr id="productosEntradaVacia"><td colspan="3" class="text-center text-muted py-3">Aún no ha agregado productos.</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer d-flex flex-wrap justify-content-between align-items-center gap-2">
                <span class="small text-muted"><i class="bi bi-shield-check me-1"></i>El registro y el aumento de stock se guardan juntos.</span>
                <div>
                    <a href="index.php?action=inventario" class="btn btn-outline-secondary">Cancelar</a>
                    <button class="btn btn-primary" type="submit"><i class="bi bi-check2-circle me-1"></i>Guardar entrada</button>
                </div>
            </div>
        </form>
    </div>
    <?php endif; ?>
</div>
<?php endif; ?>

<?php if ($esAdmin && $seccionInventario === 'entrada' && !$entradaSeleccionada): ?>
<script>
const productosEntrada = document.getElementById('productosEntrada');
const buscarProductoEntrada = document.getElementById('buscarProductoEntrada');
const resultadosProductosEntrada = document.getElementById('resultadosProductosEntrada');
const formEntradaInventario = document.getElementById('formEntradaInventario');
const catalogoProductosEntrada = <?= json_encode(array_map(function ($producto) {
    return [
        'id' => (int)$producto['id'],
        'nombre' => $producto['nombre'],
        'unidad' => $producto['unidad_medida'],
        'stock' => $producto['stock']
    ];
}, $productos), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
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
        const existencia = document.createElement('small');
        existencia.className = 'd-block text-muted';
        existencia.textContent = 'Existencia actual: ' + producto.stock + ' ' + producto.unidad;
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
    const existenciaProducto = document.createElement('small');
    existenciaProducto.className = 'd-block text-muted';
    existenciaProducto.textContent = 'Existencia actual: ' + producto.stock + ' ' + producto.unidad;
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
    cantidad.setAttribute('aria-label', 'Cantidad recibida de ' + producto.nombre);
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
    cantidad.focus();
    cantidad.select();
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
});
formEntradaInventario.addEventListener('submit', function (event) {
    if (productosEntrada.querySelectorAll('input[name$="[id]"]').length === 0) {
        event.preventDefault();
        alert('Busque y agregue al menos un producto antes de guardar la entrada.');
        buscarProductoEntrada.focus();
    }
});
</script>
<?php endif; ?>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
