<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Entrada de suministros - <?= htmlspecialchars($entrada['numero_factura'], ENT_QUOTES, 'UTF-8') ?></title>
    <style>
        @page { size: letter; margin: 18mm; }
        * { box-sizing: border-box; }
        body { margin: 24px auto; max-width: 850px; padding: 32px; color: #1d2939; background: #fff; font: 14px Arial, sans-serif; box-shadow: 0 1px 12px #0002; }
        h1 { margin: 0; color: #0b3c5d; font-size: 24px; }
        h2 { margin: 28px 0 12px; color: #0b3c5d; font-size: 16px; }
        p { margin: 6px 0; }
        .toolbar { display: flex; justify-content: space-between; gap: 12px; margin-bottom: 24px; }
        button, .back { border: 1px solid #667085; border-radius: 5px; background: #fff; color: #1d2939; padding: 9px 13px; font-size: 14px; text-decoration: none; cursor: pointer; }
        .brand { padding-bottom: 18px; border-bottom: 3px solid #0b3c5d; }
        .brand-name { color: #0b3c5d; font-size: 14px; font-weight: bold; letter-spacing: 1px; }
        .brand-subtitle { margin-top: 5px; color: #667085; font-size: 12px; }
        .report-title { margin-top: 24px; }
        .meta { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px 24px; margin-top: 18px; padding: 18px; border: 1px solid #d0d5dd; border-radius: 6px; background: #f8fafc; }
        .meta-label { display: block; margin-bottom: 4px; color: #667085; font-size: 11px; font-weight: bold; text-transform: uppercase; }
        .meta-value { overflow-wrap: anywhere; font-weight: 600; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 11px 12px; border: 1px solid #d0d5dd; text-align: left; }
        th { background: #f2f4f7; color: #344054; font-size: 12px; text-transform: uppercase; }
        td.quantity { width: 150px; text-align: right; white-space: nowrap; }
        .comment { padding: 14px; border-left: 3px solid #0b3c5d; background: #f8fafc; white-space: pre-wrap; overflow-wrap: anywhere; }
        .footer { margin-top: 34px; padding-top: 12px; border-top: 1px solid #d0d5dd; color: #667085; font-size: 11px; }
        @media print {
            body { max-width: none; margin: 0; padding: 0; box-shadow: none; }
            .no-print { display: none !important; }
            tr { break-inside: avoid; }
        }
        @media (max-width: 600px) {
            body { margin: 0; padding: 18px; }
            .meta { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="toolbar no-print">
        <a class="back" href="index.php?action=inventario">Volver a inventario</a>
        <button type="button" onclick="window.print()">Imprimir / Guardar PDF</button>
    </div>
    <header class="brand">
        <div class="brand-name">VitaSalud</div>
        <div class="brand-subtitle">Clínica Metalío · Farmacia e inventario</div>
    </header>
    <main>
        <div class="report-title">
            <h1>Reporte de entrada de suministros</h1>
            <p>Comprobante de productos recibidos y registrados en farmacia.</p>
        </div>

        <section class="meta" aria-label="Datos de la entrada">
            <div>
                <span class="meta-label">Número de factura</span>
                <span class="meta-value"><?= htmlspecialchars($entrada['numero_factura'], ENT_QUOTES, 'UTF-8') ?></span>
            </div>
            <div>
                <span class="meta-label">Proveedor</span>
                <span class="meta-value"><?= htmlspecialchars($entrada['proveedor'], ENT_QUOTES, 'UTF-8') ?></span>
            </div>
            <div>
                <span class="meta-label">Fecha de registro</span>
                <span class="meta-value"><?= htmlspecialchars(date('d/m/Y H:i', strtotime($entrada['created_at'])), ENT_QUOTES, 'UTF-8') ?></span>
            </div>
            <div>
                <span class="meta-label">Registrado por</span>
                <span class="meta-value"><?= htmlspecialchars($entrada['registrado_por'] ?: 'Usuario no disponible', ENT_QUOTES, 'UTF-8') ?></span>
            </div>
        </section>

        <h2>Productos recibidos</h2>
        <table>
            <thead>
                <tr><th>#</th><th>Producto</th><th class="quantity">Cantidad recibida</th></tr>
            </thead>
            <tbody>
            <?php foreach ($productosEntrada as $indice => $productoEntrada): ?>
                <tr>
                    <td><?= $indice + 1 ?></td>
                    <td><?= htmlspecialchars($productoEntrada['producto_nombre'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td class="quantity"><?= htmlspecialchars($productoEntrada['cantidad'], ENT_QUOTES, 'UTF-8') ?> <?= htmlspecialchars($productoEntrada['unidad_medida'], ENT_QUOTES, 'UTF-8') ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

        <h2>Comentario adicional</h2>
        <div class="comment"><?= $entrada['comentario'] !== null && $entrada['comentario'] !== ''
            ? nl2br(htmlspecialchars($entrada['comentario'], ENT_QUOTES, 'UTF-8'))
            : 'Sin comentarios.' ?></div>
    </main>
    <footer class="footer">Reporte generado desde el sistema VitaSalud.</footer>
</body>
</html>
