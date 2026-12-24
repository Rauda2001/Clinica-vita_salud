<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario con stock bajo - Vita-Salud</title>
    <link rel="icon" type="image/jpeg" href="imagen/logo.jpeg">
    <link rel="stylesheet" href="css/style.css?v=<?= is_file(__DIR__ . '/../../public/css/style.css') ? filemtime(__DIR__ . '/../../public/css/style.css') : '1' ?>">
    <style>
        @page { size: letter; margin: 18mm; }
        * { box-sizing: border-box; }
        body { margin: 24px auto; max-width: 900px; padding: 32px; color: #1d2939; background: #fff; font: 14px Arial, sans-serif; box-shadow: 0 1px 12px #0002; }
        h1 { margin: 0; color: #0b3c5d; font-size: 24px; }
        p { margin: 6px 0; }
        .toolbar { display: flex; justify-content: space-between; gap: 12px; margin-bottom: 24px; }
        button, .back { border: 1px solid #667085; border-radius: 5px; background: #fff; color: #1d2939; padding: 9px 13px; font-size: 14px; text-decoration: none; cursor: pointer; }
        .brand { padding-bottom: 18px; border-bottom: 3px solid #0b3c5d; }
        .brand-logo { display: block; width: 210px; max-width: 100%; max-height: 140px; object-fit: contain; object-position: left center; }
        .brand-subtitle { margin-top: 5px; color: #667085; font-size: 12px; }
        .report-title { margin: 24px 0 18px; }
        .summary { margin: 18px 0; padding: 14px 16px; border: 1px solid #fecdca; border-radius: 6px; background: #fef3f2; color: #912018; }
        table { width: 100%; border-collapse: collapse; }
        .table-responsive { overflow-x: auto; }
        th, td { padding: 10px 12px; border: 1px solid #d0d5dd; text-align: left; }
        th { background: #f2f4f7; color: #344054; font-size: 12px; text-transform: uppercase; }
        td.quantity { white-space: nowrap; text-align: right; }
        .empty { padding: 22px; border: 1px solid #d0d5dd; color: #475467; text-align: center; }
        .footer { margin-top: 34px; padding-top: 12px; border-top: 1px solid #d0d5dd; color: #667085; font-size: 11px; }
        @media print {
            body { max-width: none; margin: 0; padding: 0; box-shadow: none; }
            .no-print { display: none !important; }
            tr { break-inside: avoid; }
            .table-responsive { overflow: visible; }
        }
        @media (max-width: 600px) {
            body { margin: 0; padding: 18px; }
        }
    </style>
</head>
<body>
    <div class="toolbar no-print">
        <a class="back" href="index.php?action=inventario&amp;seccion=inventario">Volver a inventario</a>
        <button type="button" onclick="window.print()">Imprimir / Guardar PDF</button>
    </div>
    <header class="brand">
        <img class="brand-logo" src="imagen/logo.jpeg" alt="Clínica Vita-Salud">
        <div class="brand-subtitle">Clínica Metalío · Farmacia e inventario</div>
    </header>
    <main>
        <div class="report-title">
            <h1>Inventario con stock bajo</h1>
            <p>Productos activos cuya existencia actual es igual o menor que el mínimo configurado.</p>
        </div>
        <div class="summary">
            <strong>Fecha de impresión:</strong> <?= htmlspecialchars(date('d/m/Y H:i'), ENT_QUOTES, 'UTF-8') ?>
            &nbsp;·&nbsp;
            <strong>Productos con stock bajo:</strong> <?= count($productosBajoStock) ?>
        </div>
        <?php if ($productosBajoStock): ?>
            <div class="table-responsive">
            <table>
                <thead>
                    <tr><th>#</th><th>Producto</th><th>Categoría</th><th>Existencia actual</th><th>Stock mínimo</th></tr>
                </thead>
                <tbody>
                <?php foreach ($productosBajoStock as $indice => $producto): ?>
                    <tr>
                        <td><?= $indice + 1 ?></td>
                        <td>
                            <strong><?= htmlspecialchars($producto['nombre'], ENT_QUOTES, 'UTF-8') ?></strong>
                            <?php if ($producto['descripcion']): ?>
                                <span style="display:block; margin-top:4px; color:#667085;"><?= htmlspecialchars($producto['descripcion'], ENT_QUOTES, 'UTF-8') ?></span>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($producto['categoria'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td class="quantity"><?= htmlspecialchars($producto['stock'], ENT_QUOTES, 'UTF-8') ?> <?= htmlspecialchars($producto['unidad_medida'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td class="quantity"><?= htmlspecialchars($producto['stock_minimo'], ENT_QUOTES, 'UTF-8') ?> <?= htmlspecialchars($producto['unidad_medida'], ENT_QUOTES, 'UTF-8') ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            </div>
        <?php else: ?>
            <div class="empty">No hay productos activos con stock bajo.</div>
        <?php endif; ?>
    </main>
    <footer class="footer">Reporte generado desde el sistema Vita-Salud.</footer>
</body>
</html>
