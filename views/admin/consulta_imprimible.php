<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Resumen clínico - <?= htmlspecialchars($consulta['expediente'], ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="icon" type="image/png" href="../imagen/logo.png">
    <style>
        @page { size: 80mm 200mm; margin: 0; }
        * { box-sizing: border-box; }
        body { width: 80mm; min-height: 200mm; margin: 16px auto; padding: 4mm; color: #111; background: #fff; font: 11px Arial, sans-serif; box-shadow: 0 1px 8px #0002; }
        h1 { margin: 0 0 2mm; font-size: 15px; text-align: center; }
        h2 { margin: 3mm 0 1mm; font-size: 12px; }
        h3 { margin: 2mm 0 1mm; font-size: 11px; }
        p { margin: 1mm 0 2mm; }
        ul { margin: 1mm 0 2mm; padding-left: 5mm; }
        li { margin-bottom: 1mm; overflow-wrap: anywhere; }
        .toolbar { display: flex; justify-content: space-between; gap: 8px; margin: 0 auto 16px; }
        button, .back { border: 1px solid #555; border-radius: 4px; background: #fff; color: #111; padding: 8px 10px; text-decoration: none; cursor: pointer; }
        .ticket { border: 1px dashed #777; padding: 3mm; }
        .brand { margin: 0 0 1mm; text-align: center; }
        .brand-logo { display: block; width: 70mm; max-width: 100%; max-height: 38mm; object-fit: contain; margin: 0 auto; }
        .meta { padding: 2mm 0; border-top: 1px dashed #777; border-bottom: 1px dashed #777; font-size: 10px; line-height: 1.5; overflow-wrap: anywhere; }
        .section { padding: 0 0 1mm; border-bottom: 1px dashed #aaa; overflow-wrap: anywhere; }
        .vitals { width: 100%; border-collapse: collapse; font-size: 9px; }
        .vitals th, .vitals td { padding: 1mm; border: 1px solid #aaa; text-align: left; overflow-wrap: anywhere; }
        footer { margin-top: 2mm; padding-top: 2mm; border-top: 1px dashed #777; font-size: 9px; }
        @media print {
            body { width: 74mm; min-height: 0; margin: 0; padding: 3mm; font-size: 10px; box-shadow: none; }
            .no-print { display: none !important; }
            .ticket { border: 0; padding: 0; }
            .section, li { break-inside: avoid; }
        }
    </style>
</head>
<body>
<div class="toolbar no-print">
    <a class="back" href="index.php?action=dashboard">Volver a cola</a>
    <button type="button" onclick="window.print()">Imprimir / Guardar PDF</button>
</div>
<p class="no-print">En la impresión, confirma papel de 80 mm y desactiva los encabezados y pies del navegador si aparecen.</p>
<main class="ticket">
    <div class="brand"><img class="brand-logo" src="../imagen/logo.png" alt="Clínica El Doctor Feliz"></div>
    <h1>Resumen de consulta</h1>
    <div class="meta">
        <strong>Fecha:</strong> <?= htmlspecialchars(date('d/m/Y', strtotime($consulta['fecha'])), ENT_QUOTES, 'UTF-8') ?> <?= htmlspecialchars(substr($consulta['hora'], 0, 5), ENT_QUOTES, 'UTF-8') ?><br>
        <strong>Expediente:</strong> <?= htmlspecialchars($consulta['expediente'], ENT_QUOTES, 'UTF-8') ?><br>
        <strong>Paciente:</strong> <?= htmlspecialchars($consulta['nombres'] . ' ' . $consulta['apellidos'], ENT_QUOTES, 'UTF-8') ?><br>
        <strong>Médico:</strong> <?= htmlspecialchars($consulta['medico_nombre'] . ' ' . $consulta['medico_apellido'], ENT_QUOTES, 'UTF-8') ?>
    </div>
    <section class="section">
        <h2>Motivo y observaciones</h2>
        <p><?= nl2br(htmlspecialchars($consulta['observaciones'] ?: 'No registrado', ENT_QUOTES, 'UTF-8')) ?></p>
        <h2>Diagnóstico</h2>
        <p><?= nl2br(htmlspecialchars($consulta['diagnostico'], ENT_QUOTES, 'UTF-8')) ?></p>
        <h2>Tratamiento</h2>
        <p><?= nl2br(htmlspecialchars($consulta['tratamiento'] ?: 'No registrado', ENT_QUOTES, 'UTF-8')) ?></p>
    </section>
    <section class="section">
        <h2>Signos vitales</h2>
        <table class="vitals">
            <tbody>
            <tr><th>Presión</th><td><?= htmlspecialchars($signos['presion_arterial'] ?? 'N/D', ENT_QUOTES, 'UTF-8') ?></td><th>Temp.</th><td><?= htmlspecialchars($signos['temperatura_c'] ?? 'N/D', ENT_QUOTES, 'UTF-8') ?><?= isset($signos['temperatura_c']) ? ' °C' : '' ?></td></tr>
            <tr><th>Peso</th><td><?= htmlspecialchars($signos['peso_kg'] ?? 'N/D', ENT_QUOTES, 'UTF-8') ?><?= isset($signos['peso_kg']) ? ' kg' : '' ?></td><th>Estatura</th><td><?= htmlspecialchars($signos['estatura_cm'] ?? 'N/D', ENT_QUOTES, 'UTF-8') ?><?= isset($signos['estatura_cm']) ? ' cm' : '' ?></td></tr>
            <tr><th>FC</th><td><?= htmlspecialchars($signos['frecuencia_cardiaca'] ?? 'N/D', ENT_QUOTES, 'UTF-8') ?></td><th>FR</th><td><?= htmlspecialchars($signos['frecuencia_respiratoria'] ?? 'N/D', ENT_QUOTES, 'UTF-8') ?></td></tr>
            </tbody>
        </table>
    </section>
    <section class="section">
        <h2>Receta para comprar fuera de la clínica</h2>
        <?php if ($recetas): ?>
            <ul><?php foreach ($recetas as $receta): ?><li><?= nl2br(htmlspecialchars($receta['medicamento'], ENT_QUOTES, 'UTF-8')) ?></li><?php endforeach; ?></ul>
        <?php else: ?>
            <p>No hay medicamentos indicados.</p>
        <?php endif; ?>
    </section>
    <?php if ($ordenes): ?>
        <section class="section">
            <h2>Aplicaciones en clínica</h2>
            <ul><?php foreach ($ordenes as $orden): ?>
                <li><?= htmlspecialchars($orden['nombre'] . ' — ' . $orden['cantidad'] . ' ' . $orden['unidad_medida'] . ' — ' . $orden['estado'], ENT_QUOTES, 'UTF-8') ?><?= $orden['indicaciones'] ? ' · ' . htmlspecialchars($orden['indicaciones'], ENT_QUOTES, 'UTF-8') : '' ?></li>
            <?php endforeach; ?></ul>
        </section>
    <?php endif; ?>
    <footer>Documento generado desde VitaSalud. Firma y validación clínica: médico tratante.</footer>
</main>
</body>
</html>
