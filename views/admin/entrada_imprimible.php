<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entrada de suministros - <?= htmlspecialchars($entrada['numero_factura'], ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="icon" type="image/jpeg" href="imagen/logo.jpeg">
    <link rel="stylesheet" href="css/style.css?v=<?= is_file(__DIR__ . '/../../public/css/style.css') ? filemtime(__DIR__ . '/../../public/css/style.css') : '1' ?>">
    <style>
        @page { size: letter; margin: 15mm; }
        * { box-sizing: border-box; }
        body { margin: 24px auto; max-width: 900px; padding: 36px; color: #243746; background: #fff; font: 14px/1.5 Arial, sans-serif; box-shadow: 0 1px 12px #0002; }
        h1 { margin: 0; color: #0b3c5d; font-size: 25px; line-height: 1.2; }
        h2 { margin: 0; color: #0b3c5d; font-size: 17px; }
        p { margin: 6px 0; }
        .toolbar { display: flex; justify-content: space-between; gap: 12px; margin-bottom: 24px; }
        button, .back { border: 1px solid #9aafbf; border-radius: 7px; background: #fff; color: #174a70; padding: 10px 15px; font-size: 14px; font-weight: 600; text-decoration: none; cursor: pointer; }
        button { border-color: #0b5cab; background: #0b5cab; color: #fff; }
        .brand { display: flex; justify-content: space-between; align-items: center; gap: 20px; padding-bottom: 18px; border-bottom: 3px solid #0b5cab; }
        .brand-logo { display: block; width: 190px; max-width: 55%; height: 82px; object-fit: contain; object-position: left center; }
        .brand-subtitle { margin-top: 4px; color: #61798d; font-size: 12px; }
        .brand-type { color: #0b5cab; font-size: 11px; font-weight: 700; letter-spacing: .12em; text-align: right; text-transform: uppercase; }
        .brand-number { display: block; margin-top: 4px; color: #0b3c5d; font-size: 20px; letter-spacing: 0; }
        .report-title { margin: 24px 0 18px; }
        .report-title p { margin-top: 5px; color: #61798d; }
        .meta { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0 24px; margin-top: 18px; padding: 6px 18px; border: 1px solid #cfdeea; border-radius: 9px; background: #f7fafc; }
        .meta-item { padding: 12px 0; }
        .meta-item:nth-child(n+3) { border-top: 1px solid #dce7ef; }
        .meta-label { display: block; margin-bottom: 3px; color: #61798d; font-size: 10px; font-weight: bold; letter-spacing: .06em; text-transform: uppercase; }
        .meta-value { color: #173b55; overflow-wrap: anywhere; font-weight: 600; }
        .products-heading { display: flex; justify-content: space-between; align-items: end; gap: 12px; margin: 26px 0 10px; }
        .products-count { color: #61798d; font-size: 12px; white-space: nowrap; }
        table { width: 100%; border-collapse: collapse; }
        .table-responsive { overflow-x: auto; }
        th, td { padding: 11px 12px; border: 1px solid #d4e0e9; text-align: left; }
        th { background: #eaf2f8; color: #174a70; font-size: 10px; letter-spacing: .05em; text-transform: uppercase; }
        td { color: #243746; }
        tbody tr:nth-child(even) { background: #f8fafc; }
        td.row-number { width: 54px; color: #61798d; text-align: center; }
        td.quantity { width: 170px; color: #173b55; font-weight: 700; text-align: right; white-space: nowrap; }
        .comment { margin-top: 20px; padding: 13px 15px; border: 1px solid #cfdeea; border-left: 4px solid #0b5cab; border-radius: 6px; background: #f7fafc; white-space: pre-wrap; overflow-wrap: anywhere; }
        .comment-label { display: block; margin-bottom: 4px; color: #61798d; font-size: 10px; font-weight: bold; letter-spacing: .06em; text-transform: uppercase; }
        .footer { display: flex; justify-content: space-between; gap: 16px; margin-top: 32px; padding-top: 12px; border-top: 1px solid #d4e0e9; color: #61798d; font-size: 10px; }
        @media print {
            body { width: 100%; max-width: none; margin: 0; padding: 0; box-shadow: none; print-color-adjust: exact; -webkit-print-color-adjust: exact; }
            .no-print { display: none !important; }
            .brand, .meta, .products-heading, tr, .comment, .footer { break-inside: avoid; }
            .table-responsive { overflow: visible; }
        }
        @media (max-width: 600px) {
            body { margin: 0; padding: 18px; }
            .meta { grid-template-columns: 1fr; }
            .meta-item:nth-child(n+2) { border-top: 1px solid #dce7ef; }
            .brand-logo { width: 150px; height: 68px; }
            .brand-number { font-size: 17px; }
            th, td { padding: 9px 8px; }
            td.quantity { width: auto; }
        }
    </style>
</head>
<body>
    <div class="toolbar no-print">
        <a class="back" href="index.php?action=inventario">Volver a inventario</a>
        <button type="button" onclick="window.print()">Imprimir / Guardar PDF</button>
    </div>
    <header class="brand">
        <div>
            <img class="brand-logo" src="imagen/logo.jpeg" alt="Clínica Vita-Salud">
            <div class="brand-subtitle">Clínica Metalío </div>
        </div>
        <div class="brand-type">Comprobante de ingreso<span class="brand-number">#<?= (int)$entrada['id'] ?></span></div>
    </header>
    <main>
        <div class="report-title">
            <h1>Ingreso de suministros</h1>
            <p>Registro de productos recibidos en farmacia.</p>
        </div>

        <section class="meta" aria-label="Datos de la entrada">
            <div class="meta-item">
                <span class="meta-label">Número de factura</span>
                <span class="meta-value"><?= htmlspecialchars($entrada['numero_factura'], ENT_QUOTES, 'UTF-8') ?></span>
            </div>
            <div class="meta-item">
                <span class="meta-label">Proveedor</span>
                <span class="meta-value"><?= htmlspecialchars($entrada['proveedor'], ENT_QUOTES, 'UTF-8') ?></span>
            </div>
            <div class="meta-item">
                <span class="meta-label">Fecha de registro</span>
                <span class="meta-value"><?= htmlspecialchars(date('d/m/Y H:i', strtotime($entrada['created_at'])), ENT_QUOTES, 'UTF-8') ?></span>
            </div>
            <div class="meta-item">
                <span class="meta-label">Registrado por</span>
                <span class="meta-value"><?= htmlspecialchars($entrada['registrado_por'] ?: 'Usuario no disponible', ENT_QUOTES, 'UTF-8') ?></span>
            </div>
        </section>

        <div class="products-heading">
            <h2>Productos recibidos</h2>
            <span class="products-count"><?= count($productosEntrada) ?> <?= count($productosEntrada) === 1 ? 'producto' : 'productos' ?> en este ingreso</span>
        </div>
        <div class="table-responsive">
        <table>
            <thead>
                <tr><th>#</th><th>Producto</th><th class="quantity">Cantidad recibida</th></tr>
            </thead>
            <tbody>
            <?php foreach ($productosEntrada as $indice => $productoEntrada): ?>
                <tr>
                    <td class="row-number"><?= str_pad((string)($indice + 1), 2, '0', STR_PAD_LEFT) ?></td>
                    <td><?= htmlspecialchars($productoEntrada['producto_nombre'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td class="quantity"><?= htmlspecialchars($productoEntrada['cantidad'], ENT_QUOTES, 'UTF-8') ?> <?= htmlspecialchars($productoEntrada['unidad_medida'], ENT_QUOTES, 'UTF-8') ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>

        <?php if (trim((string)$entrada['comentario']) !== ''): ?>
            <div class="comment"><span class="comment-label">Observaciones</span><?= nl2br(htmlspecialchars($entrada['comentario'], ENT_QUOTES, 'UTF-8')) ?></div>
        <?php endif; ?>
    </main>
    <footer class="footer">
        <span>Documento generado desde el sistema Vita-Salud.</span>
        <span>Ingreso #<?= (int)$entrada['id'] ?> · <?= htmlspecialchars(date('d/m/Y', strtotime($entrada['created_at'])), ENT_QUOTES, 'UTF-8') ?></span>
    </footer>
</body>
</html>
