<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php $csrfToken = Security::generateCSRFToken(); ?>

<div class="container-fluid py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="mb-1"><i class="bi bi-capsule text-primary me-2"></i>Inventario y farmacia</h2>
            <p class="text-muted mb-0">Control de existencias y órdenes médicas pendientes.</p>
        </div>
        <a href="index.php?action=dashboard" class="btn btn-outline-secondary">Volver al panel</a>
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

    <div class="row g-4">
        <div class="col-xl-7">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <strong>Stock de medicamentos e insumos</strong>
                    <?php if ($esAdmin): ?>
                    <div class="d-flex flex-wrap gap-2">
                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#productoModal"
                                onclick="prepararProducto()"><i class="bi bi-plus-lg me-1"></i>Nuevo producto</button>
                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#entradaModal"
                                <?= !$productos ? 'disabled' : '' ?>>
                            <i class="bi bi-box-arrow-in-down me-1"></i>Registrar entrada
                        </button>
                    </div>
                    <?php endif; ?>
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
</div>

<?php if ($esAdmin): ?>
<div class="modal fade" id="entradaModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <form class="modal-content" id="formEntradaInventario" action="index.php?action=registrar_entrada_inventario" method="POST">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title mb-1"><i class="bi bi-box-arrow-in-down text-primary me-2"></i>Registrar entrada de suministros</h5>
                    <small class="text-muted">Registre la compra y actualice las existencias en un solo paso.</small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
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
                        <small class="text-muted">Si agrega el mismo producto más de una vez, las cantidades se sumarán.</small>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0">
                        <thead class="table-light"><tr><th>Buscar producto</th><th style="width: 200px;">Cantidad recibida</th><th style="width: 60px;"></th></tr></thead>
                        <tbody id="productosEntrada"></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer justify-content-between">
                <span class="small text-muted"><i class="bi bi-shield-check me-1"></i>El registro y el aumento de stock se guardan juntos.</span>
                <div>
                    <button class="btn btn-outline-secondary" type="button" data-bs-dismiss="modal">Cancelar</button>
                    <button class="btn btn-primary" type="submit"><i class="bi bi-check2-circle me-1"></i>Guardar entrada</button>
                </div>
            </div>
        </form>
    </div>
</div>
<template id="entradaProductoTemplate">
    <tr>
        <td>
            <input class="form-control buscarProductoEntrada" type="search"
                   placeholder="Escriba el nombre del producto" aria-label="Buscar producto por nombre"
                   autocomplete="off">
            <input type="hidden" name="producto_id[]" value="">
            <div class="list-group sugerenciasProductoEntrada mt-1" role="listbox" hidden></div>
        </td>
        <td><input class="form-control cantidadProductoEntrada" type="number" name="cantidad[]" min="0.01" max="99999999.99" step="0.01" placeholder="0.00"></td>
        <td class="text-center"><button class="btn btn-sm btn-outline-danger quitarProductoEntrada" type="button" aria-label="Quitar producto" disabled><i class="bi bi-trash"></i></button></td>
    </tr>
</template>
<div class="modal fade" id="productoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form class="modal-content" action="index.php?action=guardar_producto" method="POST">
            <div class="modal-header"><h5 class="modal-title">Producto de inventario</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                <label class="form-label">Nombre</label><input class="form-control mb-3" name="nombre" id="producto_nombre" maxlength="150" required>
                <label class="form-label">Descripción</label><textarea class="form-control mb-3" name="descripcion" id="producto_descripcion" rows="2"></textarea>
                <div class="row">
                    <div class="col-md-6 mb-3"><label class="form-label">Categoría</label>
                        <select class="form-select" name="categoria" id="producto_categoria" required>
                            <option>Medicamento</option><option>Suero</option><option>Insumo</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3"><label class="form-label">Unidad</label><input class="form-control" name="unidad_medida" id="producto_unidad" value="unidad" maxlength="40" required></div>
                </div>
                <div class="row">
                    <div class="col-6"><label class="form-label" for="producto_stock">Stock actual</label><input class="form-control bg-light" type="number" id="producto_stock" value="0" readonly aria-describedby="ayuda_stock_producto"></div>
                    <div class="col-6"><label class="form-label">Aviso de stock bajo</label><input class="form-control" type="number" name="stock_minimo" id="producto_stock_minimo" min="0" step="0.01" value="5" required></div>
                </div>
                <small class="text-muted d-block mt-2" id="ayuda_stock_producto">El producto se crea con stock en cero. Las existencias solo cambian al registrar entradas o despachos.</small>
            </div>
            <div class="modal-footer"><button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Cancelar</button><button class="btn btn-primary" type="submit">Guardar</button></div>
        </form>
    </div>
</div>
<script>
function prepararProducto(button) {
    const form = document.querySelector('#productoModal form');
    form.reset();
    document.getElementById('producto_unidad').value = 'unidad';
    document.getElementById('producto_stock').value = '0';
    document.getElementById('producto_stock_minimo').value = '5';
}

const productosEntrada = document.getElementById('productosEntrada');
const plantillaProductoEntrada = document.getElementById('entradaProductoTemplate');
let consecutivoSugerenciaProducto = 0;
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
function mostrarSugerenciasProducto(buscador) {
    const contenedor = buscador.closest('td').querySelector('.sugerenciasProductoEntrada');
    const busqueda = normalizarNombreProducto(buscador.value.trim());
    contenedor.replaceChildren();
    buscador.removeAttribute('aria-activedescendant');
    contenedor.dataset.activeIndex = '-1';

    if (!busqueda) {
        contenedor.hidden = true;
        return;
    }

    const coincidencias = catalogoProductosEntrada
        .filter(function (producto) {
            return normalizarNombreProducto(producto.nombre).includes(busqueda);
        })
        .slice(0, 8);

    if (coincidencias.length === 0) {
        const vacio = document.createElement('div');
        vacio.className = 'list-group-item small text-muted';
        vacio.textContent = 'No se encontraron productos con ese nombre.';
        contenedor.appendChild(vacio);
    } else {
        coincidencias.forEach(function (producto) {
            const opcion = document.createElement('button');
            opcion.type = 'button';
            opcion.className = 'list-group-item list-group-item-action d-flex justify-content-between align-items-center';
            opcion.setAttribute('role', 'option');
            opcion.setAttribute('aria-selected', 'false');
            opcion.id = 'producto-sugerencia-' + (++consecutivoSugerenciaProducto);
            opcion.dataset.productoId = producto.id;

            const nombre = document.createElement('span');
            nombre.textContent = producto.nombre;
            const unidad = document.createElement('small');
            unidad.className = 'text-muted ms-2 text-nowrap';
            unidad.textContent = 'Existencia: ' + producto.stock + ' ' + producto.unidad;

            opcion.append(nombre, unidad);
            contenedor.appendChild(opcion);
        });
    }

    contenedor.hidden = false;
}
function seleccionarProductoEntrada(opcionProducto) {
    const celda = opcionProducto.closest('td');
    const buscador = celda.querySelector('.buscarProductoEntrada');
    const fila = buscador.closest('tr');
    const idProducto = fila.querySelector('input[type="hidden"]');
    const cantidad = fila.querySelector('.cantidadProductoEntrada');
    const botonQuitar = fila.querySelector('.quitarProductoEntrada');
    const contenedor = celda.querySelector('.sugerenciasProductoEntrada');

    buscador.value = opcionProducto.querySelector('span').textContent;
    buscador.required = true;
    buscador.setCustomValidity('');
    buscador.removeAttribute('aria-activedescendant');
    idProducto.name = 'producto_id[]';
    idProducto.value = opcionProducto.dataset.productoId;
    cantidad.name = 'cantidad[]';
    cantidad.required = true;
    botonQuitar.disabled = false;
    contenedor.hidden = true;
    contenedor.replaceChildren();
    asegurarLineaVaciaEntrada();
}
function agregarProductoEntrada() {
    productosEntrada.appendChild(plantillaProductoEntrada.content.cloneNode(true));
}
function asegurarLineaVaciaEntrada() {
    const tieneLineaVacia = Array.from(productosEntrada.querySelectorAll('.buscarProductoEntrada'))
        .some(function (buscador) {
            return buscador.closest('tr').querySelector('input[type="hidden"]').value === '';
        });
    const productosSeleccionados = Array.from(productosEntrada.querySelectorAll('input[name="producto_id[]"]'))
        .filter(function (producto) { return producto.value !== ''; }).length;
    if (!tieneLineaVacia && productosSeleccionados < 50) agregarProductoEntrada();
}
productosEntrada.addEventListener('input', function (event) {
    const buscador = event.target.closest('.buscarProductoEntrada');
    if (!buscador) return;

    const fila = buscador.closest('tr');
    const idProducto = fila.querySelector('input[type="hidden"]');
    const cantidad = fila.querySelector('.cantidadProductoEntrada');
    const botonQuitar = fila.querySelector('.quitarProductoEntrada');
    idProducto.value = '';
    cantidad.value = '';
    cantidad.required = false;
    buscador.required = false;
    botonQuitar.disabled = true;
    mostrarSugerenciasProducto(buscador);
    buscador.setCustomValidity(buscador.value !== '' ? 'Seleccione un producto de las coincidencias.' : '');
});
productosEntrada.addEventListener('keydown', function (event) {
    const buscador = event.target.closest('.buscarProductoEntrada');
    if (!buscador) return;

    const contenedor = buscador.closest('td').querySelector('.sugerenciasProductoEntrada');
    const opciones = Array.from(contenedor.querySelectorAll('button[role="option"]'));
    if (event.key === 'Escape' && !contenedor.hidden) {
        event.preventDefault();
        contenedor.hidden = true;
        buscador.removeAttribute('aria-activedescendant');
        return;
    }
    if (contenedor.hidden || opciones.length === 0) return;

    if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
        event.preventDefault();
        const desplazamiento = event.key === 'ArrowDown' ? 1 : -1;
        const indiceActual = Number(contenedor.dataset.activeIndex || -1);
        const siguienteIndice = indiceActual < 0
            ? (desplazamiento > 0 ? 0 : opciones.length - 1)
            : (indiceActual + desplazamiento + opciones.length) % opciones.length;

        opciones.forEach(function (opcion, indice) {
            const activa = indice === siguienteIndice;
            opcion.classList.toggle('active', activa);
            opcion.setAttribute('aria-selected', activa ? 'true' : 'false');
        });
        contenedor.dataset.activeIndex = String(siguienteIndice);
        buscador.setAttribute('aria-activedescendant', opciones[siguienteIndice].id);
        opciones[siguienteIndice].scrollIntoView({ block: 'nearest' });
        return;
    }
    if (event.key === 'Enter') {
        const indiceActivo = Number(contenedor.dataset.activeIndex || -1);
        const opcion = opciones[indiceActivo >= 0 ? indiceActivo : 0];
        event.preventDefault();
        event.stopPropagation();
        seleccionarProductoEntrada(opcion);
    }
});
productosEntrada.addEventListener('click', function (event) {
    const opcionProducto = event.target.closest('.sugerenciasProductoEntrada button');
    if (opcionProducto) {
        seleccionarProductoEntrada(opcionProducto);
        return;
    }

    const botonQuitar = event.target.closest('.quitarProductoEntrada');
    if (botonQuitar && !botonQuitar.disabled) {
        botonQuitar.closest('tr').remove();
        asegurarLineaVaciaEntrada();
    }
});
document.getElementById('entradaModal').addEventListener('show.bs.modal', function () {
    if (productosEntrada.children.length === 0) agregarProductoEntrada();
});
document.getElementById('formEntradaInventario').addEventListener('submit', function () {
    Array.from(productosEntrada.querySelectorAll('.buscarProductoEntrada')).forEach(function (buscador) {
        const fila = buscador.closest('tr');
        if (fila.querySelector('input[type="hidden"]').value === '') fila.remove();
    });
});
</script>
<?php endif; ?>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
