<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salida de inventario #<?= (int)$salida['id'] ?></title>
    <link rel="icon" type="image/jpeg" href="imagen/logo.jpeg">
    <link rel="stylesheet" href="css/style.css?v=<?= is_file(__DIR__ . '/../../public/css/style.css') ? filemtime(__DIR__ . '/../../public/css/style.css') : '1' ?>">
    <style>
        @page { size: letter; margin: 13mm; }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            color: #23384d;
            background: #eaf0f6;
            font: 14px/1.5 "Segoe UI", Arial, sans-serif;
        }
        .toolbar {
            display: flex;
            width: min(940px, calc(100% - 32px));
            justify-content: space-between;
            gap: 12px;
            margin: 24px auto 16px;
        }
        .toolbar a, .toolbar button {
            display: inline-flex;
            min-height: 42px;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 9px 16px;
            border: 1px solid #c5d3e1;
            border-radius: 8px;
            background: #fff;
            color: #174a70;
            font: inherit;
            font-size: 13px;
            font-weight: 650;
            text-decoration: none;
            cursor: pointer;
        }
        .toolbar button {
            border-color: #0b5cab;
            background: #0b5cab;
            color: #fff;
        }
        .toolbar a:hover { background: #f5f9fc; }
        .toolbar button:hover { background: #094d91; }
        .receipt {
            width: min(940px, calc(100% - 32px));
            margin: 0 auto 36px;
            padding: 38px 46px 28px;
            border: 1px solid #d6e1eb;
            border-top: 6px solid #0b5cab;
            border-radius: 10px;
            background: #fff;
            box-shadow: 0 16px 42px #173b5518;
        }
        .brand {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 28px;
            padding-bottom: 24px;
            border-bottom: 1px solid #dce5ed;
        }
        .identity {
            display: flex;
            min-width: 0;
            align-items: center;
            gap: 18px;
        }
        .brand-logo {
            display: block;
            width: 210px;
            height: 140px;
            object-fit: contain;
        }
        .clinic-copy {
            padding-left: 18px;
            border-left: 1px solid #dce5ed;
        }
        .clinic-name {
            display: block;
            color: #0b3c5d;
            font-size: 14px;
            font-weight: 750;
            letter-spacing: .04em;
            text-transform: uppercase;
        }
        .clinic-service {
            display: block;
            margin-top: 4px;
            color: #6b7f91;
            font-size: 12px;
        }
        .folio {
            flex: 0 0 auto;
            min-width: 185px;
            padding: 13px 16px;
            border: 1px solid #cfe0ee;
            border-radius: 9px;
            background: #f5f9fc;
            text-align: right;
        }
        .folio-label, .folio-type {
            display: block;
            color: #587186;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .11em;
            text-transform: uppercase;
        }
        .folio-type {
            margin-top: 4px;
            color: #0b5cab;
            letter-spacing: .04em;
        }
        .folio-number {
            display: block;
            margin-top: 4px;
            color: #0b3c5d;
            font-size: 25px;
            font-weight: 750;
            line-height: 1.15;
        }
        .document-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin: 27px 0 19px;
        }
        .eyebrow {
            margin: 0 0 5px;
            color: #16847a;
            font-size: 10px;
            font-weight: 750;
            letter-spacing: .14em;
            text-transform: uppercase;
        }
        h1 {
            margin: 0;
            color: #0b3c5d;
            font-size: 27px;
            line-height: 1.2;
        }
        .subtitle {
            margin: 6px 0 0;
            color: #667b8e;
            font-size: 13px;
        }
        .status {
            display: inline-flex;
            flex: 0 0 auto;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            border: 1px solid #b9e2d4;
            border-radius: 999px;
            background: #effaf5;
            color: #16704f;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .04em;
            text-transform: uppercase;
        }
        .status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #199b6b;
        }
        .metadata {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
            margin: 0 0 16px;
        }
        .meta-item {
            min-height: 76px;
            padding: 15px 17px;
            border: 1px solid #dce6ee;
            border-radius: 9px;
            background: #f8fafc;
        }
        .meta-label {
            display: block;
            margin-bottom: 5px;
            color: #6b7f91;
            font-size: 10px;
            font-weight: 750;
            letter-spacing: .09em;
            text-transform: uppercase;
        }
        .meta-value {
            display: block;
            color: #183c58;
            font-size: 14px;
            font-weight: 650;
            overflow-wrap: anywhere;
        }
        .reason {
            margin: 0 0 27px;
            padding: 15px 18px;
            border: 1px solid #d4e2ed;
            border-left: 4px solid #16847a;
            border-radius: 8px;
            background: #f4f9fa;
        }
        .reason-label {
            display: block;
            margin-bottom: 5px;
            color: #527082;
            font-size: 10px;
            font-weight: 750;
            letter-spacing: .09em;
            text-transform: uppercase;
        }
        .reason-text {
            margin: 0;
            color: #183c58;
            font-size: 13px;
            font-weight: 550;
            overflow-wrap: anywhere;
        }
        .products-heading {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 11px;
        }
        h2 {
            margin: 0;
            color: #0b3c5d;
            font-size: 17px;
        }
        .products-caption {
            margin: 3px 0 0;
            color: #708396;
            font-size: 11px;
        }
        .products-count {
            flex: 0 0 auto;
            padding: 6px 10px;
            border: 1px solid #d3e3ef;
            border-radius: 999px;
            background: #f3f8fc;
            color: #174a70;
            font-size: 11px;
            font-weight: 700;
        }
        .table-wrap {
            overflow: hidden;
            border: 1px solid #d3dfe9;
            border-radius: 8px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        thead { display: table-header-group; }
        th {
            padding: 12px 14px;
            background: #0b3c5d;
            color: #fff;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .07em;
            text-align: left;
            text-transform: uppercase;
        }
        td {
            padding: 13px 14px;
            border-top: 1px solid #e3eaf0;
            color: #263d51;
            font-size: 13px;
        }
        tbody tr:nth-child(even) { background: #f8fafc; }
        td.row-number {
            width: 58px;
            color: #718497;
            font-size: 11px;
            text-align: center;
        }
        td.product-name { font-weight: 650; }
        th.quantity-heading, td.quantity { text-align: right; }
        td.quantity { width: 190px; white-space: nowrap; }
        .quantity-value {
            color: #0b3c5d;
            font-size: 14px;
            font-weight: 750;
        }
        .quantity-unit {
            margin-left: 4px;
            color: #60788d;
            font-size: 11px;
        }
        .signature {
            width: 290px;
            max-width: 100%;
            margin: 52px 0 31px auto;
            padding-top: 9px;
            border-top: 1px solid #8799a8;
            text-align: center;
        }
        .signature-name {
            display: block;
            color: #183c58;
            font-size: 12px;
            font-weight: 650;
        }
        .signature-label {
            display: block;
            margin-top: 2px;
            color: #708396;
            font-size: 10px;
            letter-spacing: .05em;
            text-transform: uppercase;
        }
        .footer {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding-top: 13px;
            border-top: 1px solid #dce5ed;
            color: #718497;
            font-size: 10px;
        }
        .footer strong { color: #49667d; font-weight: 650; }
        @media (max-width: 680px) {
            .receipt { padding: 24px 20px 22px; }
            .brand { align-items: flex-start; flex-direction: column; gap: 12px; }
            .identity { gap: 12px; }
            .brand-logo { width: 150px; height: 100px; }
            .clinic-copy { padding-left: 12px; }
            .folio { width: 100%; text-align: left; }
            .document-heading { align-items: flex-start; flex-direction: column; }
            .metadata { grid-template-columns: 1fr; gap: 9px; }
            .products-heading { align-items: flex-start; flex-direction: column; }
            th, td { padding: 10px 9px; }
            td.quantity { width: auto; }
            .footer { flex-direction: column; gap: 5px; }
        }
        @media print {
            body { background: #fff; }
            .toolbar { display: none !important; }
            .receipt {
                width: 100%;
                max-width: none;
                margin: 0;
                padding: 0;
                border: 0;
                border-top: 4px solid #0b5cab;
                border-radius: 0;
                box-shadow: none;
            }
            .brand, .document-heading, .metadata, .reason, .products-heading, tr, .signature, .footer {
                break-inside: avoid;
            }
            .table-wrap { overflow: visible; }
            th { print-color-adjust: exact; -webkit-print-color-adjust: exact; }
            tbody tr:nth-child(even), .meta-item, .reason, .folio, .products-count {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>
    <div class="toolbar no-print">
        <a href="index.php?action=inventario&amp;seccion=salida&amp;salida_id=<?= (int)$salida['id'] ?>">
            <span aria-hidden="true">&larr;</span> Volver a inventario
        </a>
        <button type="button" onclick="window.print()">Imprimir / Guardar PDF</button>
    </div>

    <article class="receipt">
        <header class="brand">
            <div class="identity">
                <img class="brand-logo" src="imagen/logo.jpeg" alt="Clínica Vita-Salud">
                <div class="clinic-copy">
                    <span class="clinic-name">Clínica Metalío</span>
                    <span class="clinic-service">Farmacia y control de inventario</span>
                </div>
            </div>
            <div class="folio" aria-label="Número de comprobante">
                <span class="folio-label">Comprobante</span>
                <span class="folio-type">Salida de inventario</span>
                <span class="folio-number">#<?= (int)$salida['id'] ?></span>
            </div>
        </header>

        <main>
            <section class="document-heading">
                <div>
                    <p class="eyebrow">Registro de egreso</p>
                    <h1>Salida de inventario</h1>
                    <p class="subtitle">Comprobante de productos e insumos descargados de farmacia.</p>
                </div>
                <span class="status"><span class="status-dot" aria-hidden="true"></span>Registrada</span>
            </section>

            <section class="metadata" aria-label="Datos de la salida">
                <div class="meta-item">
                    <span class="meta-label">Fecha y hora de registro</span>
                    <span class="meta-value"><?= htmlspecialchars(date('d/m/Y H:i', strtotime($salida['created_at'])), ENT_QUOTES, 'UTF-8') ?></span>
                </div>
                <div class="meta-item">
                    <span class="meta-label">Responsable</span>
                    <span class="meta-value"><?= htmlspecialchars($salida['registrado_por'] ?: 'Usuario no disponible', ENT_QUOTES, 'UTF-8') ?></span>
                </div>
            </section>

            <section class="reason" aria-label="Motivo de salida">
                <span class="reason-label">Motivo / referencia / observación</span>
                <p class="reason-text"><?= nl2br(htmlspecialchars($salida['motivo'], ENT_QUOTES, 'UTF-8')) ?></p>
            </section>

            <section aria-labelledby="productos-titulo">
                <div class="products-heading">
                    <div>
                        <h2 id="productos-titulo">Detalle de productos</h2>
                        <p class="products-caption">Artículos descargados del inventario en esta operación.</p>
                    </div>
                    <span class="products-count"><?= count($productosSalida) ?> <?= count($productosSalida) === 1 ? 'producto' : 'productos' ?></span>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr><th style="width: 58px;">N.º</th><th>Producto</th><th class="quantity-heading" style="width: 190px;">Cantidad descargada</th></tr>
                        </thead>
                        <tbody>
                        <?php foreach ($productosSalida as $indice => $productoSalida): ?>
                            <tr>
                                <td class="row-number"><?= str_pad((string)($indice + 1), 2, '0', STR_PAD_LEFT) ?></td>
                                <td class="product-name"><?= htmlspecialchars($productoSalida['producto_nombre'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td class="quantity">
                                    <span class="quantity-value"><?= htmlspecialchars($productoSalida['cantidad'], ENT_QUOTES, 'UTF-8') ?></span>
                                    <span class="quantity-unit"><?= htmlspecialchars($productoSalida['unidad_medida'], ENT_QUOTES, 'UTF-8') ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <div class="signature">
                <span class="signature-name"><?= htmlspecialchars($salida['registrado_por'] ?: 'Usuario no disponible', ENT_QUOTES, 'UTF-8') ?></span>
                <span class="signature-label">Responsable de salida · firma</span>
            </div>
        </main>

        <footer class="footer">
            <span><strong>Vita-Salud</strong> · Documento generado desde el sistema de inventario.</span>
            <span>Salida #<?= (int)$salida['id'] ?> · <?= htmlspecialchars(date('d/m/Y', strtotime($salida['created_at'])), ENT_QUOTES, 'UTF-8') ?></span>
        </footer>
    </article>
</body>
</html>
