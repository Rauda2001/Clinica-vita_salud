<?php
$nombrePaciente = $paciente['nombres'] . ' ' . $paciente['apellidos'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitud de aplicación - <?= htmlspecialchars($paciente['expediente'], ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="icon" type="image/jpeg" href="imagen/logo.jpeg">
    <link rel="stylesheet" href="css/style.css?v=<?= is_file(__DIR__ . '/../../public/css/style.css') ? filemtime(__DIR__ . '/../../public/css/style.css') : '1' ?>">
    <style>
        @page { size: 80mm 140mm; margin: 0; }
        * { box-sizing: border-box; }
        body { width: 80mm; min-height: 140mm; margin: 16px auto; padding: 4mm; color: #111; font: 12px Arial, sans-serif; background: #fff; box-shadow: 0 1px 8px #0002; }
        h1 { margin: 0 0 3mm; font-size: 15px; text-align: center; }
        h2 { margin: 4mm 0 2mm; font-size: 12px; text-transform: uppercase; }
        p { margin: 2mm 0; }
        .muted { color: #444; }
        .toolbar { display: flex; justify-content: space-between; gap: 8px; margin: 0 auto 16px; }
        button, .back { border: 1px solid #555; border-radius: 4px; background: #fff; color: #111; padding: 8px 10px; text-decoration: none; cursor: pointer; }
        .ticket { border: 1px dashed #777; padding: 3mm; }
        .brand { margin: 0 0 1mm; text-align: center; }
        .brand-logo { display: block; width: 70mm; max-width: 100%; max-height: 38mm; object-fit: contain; margin: 0 auto; }
        .ticket-meta { padding: 2mm 0; border-top: 1px dashed #777; border-bottom: 1px dashed #777; font-size: 10px; }
        .patient { margin: 2mm 0; }
        .order { display: grid; grid-template-columns: 6mm 1fr; gap: 2mm; padding: 2.5mm 0; border-bottom: 1px dashed #aaa; break-inside: avoid; }
        .check { width: 4mm; height: 4mm; border: 1px solid #111; margin-top: 0.5mm; }
        .product { font-weight: bold; overflow-wrap: anywhere; }
        .details { margin-top: 1mm; font-size: 10px; line-height: 1.35; }
        .signature { margin-top: 8mm; padding-top: 2mm; border-top: 1px solid #333; text-align: center; font-size: 10px; }
        .notice { margin-top: 3mm; font-size: 9px; line-height: 1.35; text-align: center; }
        @media print {
            body { width: 74mm; min-height: 0; margin: 0; padding: 3mm; font-size: 11px; box-shadow: none; }
            .no-print { display: none !important; }
            .ticket { border: 0; padding: 0; }
        }
    </style>
</head>
<body>
    <div class="toolbar no-print">
        <a class="back" href="index.php?action=pendientes_enfermeria">Volver a pendientes</a>
        <button type="button" onclick="window.print()">Imprimir / Guardar PDF</button>
    </div>
    <p class="notice no-print">En la vista de impresión, confirma papel de 80 mm y desactiva los encabezados y pies del navegador si aparecen.</p>

    <main class="ticket">
        <div class="brand"><img class="brand-logo" src="imagen/logo.jpeg" alt="Clínica Vita-Salud"></div>
        <h1>Solicitud de aplicación</h1>
        <div class="ticket-meta">Emitido: <?= htmlspecialchars(date('d/m/Y H:i'), ENT_QUOTES, 'UTF-8') ?></div>
        <div class="patient">
            <strong>Paciente:</strong> <?= htmlspecialchars($nombrePaciente, ENT_QUOTES, 'UTF-8') ?><br>
            <strong>Expediente:</strong> <?= htmlspecialchars($paciente['expediente'], ENT_QUOTES, 'UTF-8') ?><br>
            <strong>Consulta:</strong> <?= htmlspecialchars(date('d/m/Y H:i', strtotime($ordenes[0]['fecha_consulta'])), ENT_QUOTES, 'UTF-8') ?>
        </div>

        <h2>Medicamentos e insumos indicados</h2>
        <?php foreach ($ordenes as $orden): ?>
            <section class="order">
                <span class="check" aria-hidden="true"><?= in_array($orden['estado'], ['Aplicada', 'Despachado'], true) ? '✓' : '' ?></span>
                <div>
                    <strong class="product"><?= htmlspecialchars($orden['producto'], ENT_QUOTES, 'UTF-8') ?></strong>
                    <div class="details">
                        <strong>Cantidad:</strong> <?= htmlspecialchars($orden['cantidad'], ENT_QUOTES, 'UTF-8') ?> <?= htmlspecialchars($orden['unidad_medida'], ENT_QUOTES, 'UTF-8') ?><br>
                        <strong>Indicado por:</strong> <?= htmlspecialchars($orden['medico'], ENT_QUOTES, 'UTF-8') ?>
                    </div>
                    <?php if ($orden['indicaciones']): ?>
                        <div class="details"><strong>Indicaciones:</strong> <?= htmlspecialchars($orden['indicaciones'], ENT_QUOTES, 'UTF-8') ?></div>
                    <?php endif; ?>
                    <div class="details">
                        <strong>Estado:</strong> <?= in_array($orden['estado'], ['Aplicada', 'Despachado'], true) ? 'Aplicada' : 'Pendiente' ?>
                        <?php if ($orden['despachado_en']): ?>
                            · <?= htmlspecialchars(date('d/m/Y H:i', strtotime($orden['despachado_en'])), ENT_QUOTES, 'UTF-8') ?>
                        <?php endif; ?>
                    </div>
                </div>
            </section>
        <?php endforeach; ?>

        <div class="signature">Nombre y firma de enfermería</div>
        <div class="signature">Fecha y hora de aplicación</div>
        <p class="notice">Esta hoja conserva las solicitudes de aplicación y su estado de registro.</p>
    </main>
</body>
</html>
