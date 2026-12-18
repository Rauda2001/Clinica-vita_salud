<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/security.php';

$rol = $_SESSION['rol'] ?? $_SESSION['usuario_rol'] ?? null;
$esAdministrador = (is_numeric($rol) && (int)$rol === 1)
    || (is_string($rol) && strtolower(str_replace('é', 'e', $rol)) === 'administrador');

if (!$esAdministrador) {
    http_response_code(403);
    ?>
    <!doctype html>
    <html lang="es">
    <head><meta charset="utf-8"><title>Acceso denegado</title></head>
    <body style="font-family:Segoe UI,sans-serif;padding:30px">
        <h2>Acceso denegado</h2>
        <p>Esta herramienta solo puede usarse con una sesión de Administrador.</p>
        <a href="../public/index.php?action=dashboard">Volver al panel</a>
    </body>
    </html>
    <?php
    exit();
}

$db = Database::getConnection();
$csrfToken = Security::generateCSRFToken();
$mensaje = null;
$esError = false;
$resumen = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Security::validateCSRFToken($_POST['csrf_token'] ?? '')) {
        $esError = true;
        $mensaje = 'La confirmación de seguridad no es válida.';
    } else {
        $accion = $_POST['accion'] ?? '';

        if ($accion === 'generar') {
            try {
                $db->beginTransaction();

                $demoExistente = $db->prepare(
                    "SELECT COUNT(*) FROM citas
                     WHERE motivo LIKE '[DEMO-VITASALUD]%'"
                );
                $demoExistente->execute();
                if ((int)$demoExistente->fetchColumn() > 0) {
                    throw new RuntimeException('Ya existen datos de demostración. Primero use "Limpiar datos de demostración".');
                }

                $pacientes = $db->query(
                    "SELECT id, sexo, fecha_nacimiento
                     FROM pacientes
                     WHERE expediente LIKE 'VS-2026-%'
                     ORDER BY id"
                )->fetchAll(PDO::FETCH_ASSOC);
                $medicos = $db->query(
                    "SELECT m.id AS medico_id, m.usuario_id, u.nombre, u.apellido
                     FROM medicos m
                     JOIN usuarios u ON u.id = m.usuario_id
                     WHERE u.activo = 1 AND u.rol_id = 3
                     ORDER BY m.id"
                )->fetchAll(PDO::FETCH_ASSOC);

                if (count($pacientes) < 1) {
                    throw new RuntimeException('No hay pacientes VS-2026 disponibles.');
                }
                if (count($medicos) < 1) {
                    throw new RuntimeException('No hay médicos activos registrados.');
                }

                $cantidad = random_int(250, 400);
                $hoy = new DateTimeImmutable('today');
                $inicio = $hoy->modify('-59 days');

                $fechasLaborables = [];
                for ($fecha = $inicio; $fecha <= $hoy; $fecha = $fecha->modify('+1 day')) {
                    if ((int)$fecha->format('N') !== 7) {
                        $fechasLaborables[] = $fecha;
                    }
                }

                $casos = [
                    [
                        'Faringoamigdalitis aguda',
                        'Dolor faríngeo, fiebre y disfagia de inicio reciente.',
                        'Examen de faringe con eritema y reacción ganglionar cervical.',
                        'Reposo, hidratación y tratamiento sintomático.',
                        'Hemograma o prueba rápida según evolución.',
                        'Acetaminofén 500 mg cada 8 horas por 3 días',
                    ],
                    [
                        'Hipertensión arterial esencial',
                        'Control de presión arterial y cefalea leve.',
                        'Presión elevada en reposo, sin hallazgos agudos.',
                        'Medidas higiénico-dietéticas y control de presión.',
                        'Glucosa sérica y perfil lipídico.',
                        'Control médico externo indicado',
                    ],
                    [
                        'Gastritis aguda',
                        'Dolor epigástrico y ardor posterior a ingesta.',
                        'Dolor a la palpación epigástrica sin defensa.',
                        'Dieta blanda, evitar irritantes y antiácido según indicación.',
                        'No requiere estudios urgentes.',
                        'Omeprazol 20 mg cada 24 horas por 7 días',
                    ],
                    [
                        'Infección de vías urinarias',
                        'Disuria, urgencia y polaquiuria.',
                        'Examen abdominal sin datos de irritación peritoneal.',
                        'Hidratación y tratamiento antibiótico indicado.',
                        'Examen general de orina.',
                        'Fosfomicina 3 g dosis única',
                    ],
                    [
                        'Lumbalgia mecánica',
                        'Dolor lumbar mecánico sin irradiación.',
                        'Dolor a la palpación paravertebral y movilidad limitada.',
                        'Analgesia, calor local y actividad progresiva.',
                        'No se solicitan imágenes si no hay signos de alarma.',
                        'Ibuprofeno 400 mg cada 8 horas por 3 días',
                    ],
                    [
                        'Control de niño sano',
                        'Control preventivo pediátrico y revisión de crecimiento.',
                        'Paciente activo, sin hallazgos patológicos.',
                        'Orientación a cuidadores y continuidad de controles.',
                        'Valoración pediátrica de crecimiento y desarrollo.',
                        'Completar esquema de vacunación según edad',
                    ],
                    [
                        'Diabetes mellitus tipo 2',
                        'Control metabólico y seguimiento de glucosa.',
                        'Sin datos agudos; revisión de peso y presión arterial.',
                        'Adherencia a dieta, actividad física y control periódico.',
                        'Glucosa en ayunas y hemoglobina glucosilada.',
                        'Mantener plan farmacológico indicado',
                    ],
                    [
                        'Rinofaringitis aguda',
                        'Congestión nasal, rinorrea y malestar general.',
                        'Mucosa nasal congestiva, sin compromiso de oído.',
                        'Medidas generales y manejo sintomático.',
                        'No se solicitan estudios de laboratorio.',
                        'Acetaminofén 500 mg cada 8 horas según necesidad',
                    ],
                ];

                $insertCita = $db->prepare(
                    "INSERT INTO citas
                        (paciente_id, medico_id, fecha, hora, estado, tipo_ingreso, motivo, created_at)
                     VALUES (?, ?, ?, ?, 'Atendida', 'Orden de Llegada', '[DEMO-VITASALUD] Consulta histórica', ?)"
                );
                $insertSignos = $db->prepare(
                    "INSERT INTO signos_vitales
                        (cita_id, peso_kg, estatura_cm, temperatura_c, presion_arterial,
                         frecuencia_cardiaca, frecuencia_respiratoria, observaciones, fecha_registro)
                     VALUES (?, ?, ?, ?, ?, ?, ?, '[DEMO-VITASALUD] Signos simulados', ?)"
                );
                $insertHistorial = $db->prepare(
                    "INSERT INTO historial_clinico
                        (paciente_id, medico_id, cita_id, diagnostico, tratamiento, observaciones,
                         fecha_consulta, historia_enfermedad, examen_fisico, ordenes_laboratorio)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
                );
                $insertConsulta = $db->prepare(
                    "INSERT INTO consultas
                        (id, cita_id, paciente_id, medico_id, motivo_consulta, diagnostico,
                         proxima_cita, estado, fecha_consulta)
                     VALUES (?, ?, ?, ?, ?, ?, NULL, 'finalizada', ?)"
                );
                $insertReceta = $db->prepare(
                    "INSERT INTO recetas (historial_id, medicamento) VALUES (?, ?)"
                );

                $proximoConsultaId = (int)$db->query(
                    "SELECT COALESCE(MAX(id), 0) + 1 FROM consultas"
                )->fetchColumn();

                $conteoCitas = 0;
                $conteoSignos = 0;
                $conteoHistorial = 0;
                $conteoConsultas = 0;
                $conteoRecetas = 0;

                for ($i = 0; $i < $cantidad; $i++) {
                    $paciente = $pacientes[array_rand($pacientes)];
                    $medico = $medicos[array_rand($medicos)];
                    $fecha = $fechasLaborables[array_rand($fechasLaborables)];

                    $minutosDesde480 = random_int(0, 510);
                    $horaMinutos = 480 + $minutosDesde480;
                    $hora = sprintf('%02d:%02d:00', intdiv($horaMinutos, 60), $horaMinutos % 60);
                    $minutoSegundo = random_int(0, 59);
                    $fechaHora = $fecha->format('Y-m-d') . ' ' . substr($hora, 0, 5) . ':' .
                        str_pad((string)$minutoSegundo, 2, '0', STR_PAD_LEFT);

                    $caso = $casos[array_rand($casos)];
                    $peso = $caso[0] === 'Control de niño sano'
                        ? mt_rand(180, 520) / 10
                        : mt_rand(520, 950) / 10;
                    $estatura = $caso[0] === 'Control de niño sano'
                        ? random_int(95, 150)
                        : random_int(150, 185);
                    $temperatura = mt_rand(360, 373) / 10;

                    if ($caso[0] === 'Hipertensión arterial esencial' || $caso[0] === 'Diabetes mellitus tipo 2') {
                        $sistolica = random_int(138, 165);
                        $diastolica = random_int(88, 102);
                    } else {
                        $sistolica = random_int(108, 128);
                        $diastolica = random_int(68, 82);
                    }
                    $presion = $sistolica . '/' . $diastolica;
                    $frecuenciaCardiaca = random_int(68, 98);
                    $frecuenciaRespiratoria = random_int(14, 20);

                    $createdAt = $fechaHora;
                    $insertCita->execute([
                        (int)$paciente['id'],
                        (int)$medico['medico_id'],
                        $fecha->format('Y-m-d'),
                        $hora,
                        $createdAt,
                    ]);
                    $citaId = (int)$db->lastInsertId();
                    $conteoCitas++;

                    $insertSignos->execute([
                        $citaId,
                        $peso,
                        $estatura,
                        $temperatura,
                        $presion,
                        $frecuenciaCardiaca,
                        $frecuenciaRespiratoria,
                        $createdAt,
                    ]);
                    $conteoSignos++;

                    $observaciones = '[DEMO-VITASALUD] Motivo de consulta: ' . $caso[1];
                    $insertHistorial->execute([
                        (int)$paciente['id'],
                        (int)$medico['usuario_id'],
                        $citaId,
                        $caso[0],
                        $caso[3],
                        $observaciones,
                        $fechaHora,
                        $caso[1],
                        $caso[2],
                        $caso[4],
                    ]);
                    $historialId = (int)$db->lastInsertId();
                    $conteoHistorial++;

                    $insertConsulta->execute([
                        $proximoConsultaId,
                        $citaId,
                        (int)$paciente['id'],
                        (int)$medico['usuario_id'],
                        $caso[1],
                        '[DEMO-VITASALUD] ' . $caso[0],
                        $fechaHora,
                    ]);
                    $proximoConsultaId++;
                    $conteoConsultas++;

                    if (random_int(1, 100) <= 70) {
                        $insertReceta->execute([
                            $historialId,
                            '[DEMO-VITASALUD] ' . $caso[5],
                        ]);
                        $conteoRecetas++;
                    }
                }

                $db->commit();
                $resumen = [
                    'consultas' => $cantidad,
                    'citas' => $conteoCitas,
                    'signos' => $conteoSignos,
                    'historial' => $conteoHistorial,
                    'consultas_tabla' => $conteoConsultas,
                    'recetas' => $conteoRecetas,
                ];
                $mensaje = 'Datos de demostración generados correctamente.';
            } catch (Throwable $e) {
                if ($db->inTransaction()) {
                    $db->rollBack();
                }
                $esError = true;
                $mensaje = $e->getMessage();
                error_log('VitaSalud demo seed failure: ' . $e->getMessage());
            }
        } elseif ($accion === 'limpiar') {
            try {
                $db->beginTransaction();

                $citaIds = $db->query(
                    "SELECT id FROM citas
                     WHERE motivo LIKE '[DEMO-VITASALUD]%'"
                )->fetchAll(PDO::FETCH_COLUMN);

                $historialIds = $db->query(
                    "SELECT id FROM historial_clinico
                     WHERE observaciones LIKE '[DEMO-VITASALUD]%'"
                )->fetchAll(PDO::FETCH_COLUMN);

                $conteoCitas = count($citaIds);
                $conteoHistorial = count($historialIds);

                if (!empty($citaIds)) {
                    $placeholders = implode(',', array_fill(0, count($citaIds), '?'));
                    $db->prepare("DELETE FROM consultas WHERE cita_id IN ($placeholders)")
                        ->execute($citaIds);
                    $db->prepare("DELETE FROM signos_vitales WHERE cita_id IN ($placeholders)")
                        ->execute($citaIds);
                }

                if (!empty($historialIds)) {
                    $placeholders = implode(',', array_fill(0, count($historialIds), '?'));
                    $db->prepare("DELETE FROM recetas WHERE historial_id IN ($placeholders)")
                        ->execute($historialIds);
                    $db->prepare("DELETE FROM ordenes_aplicacion WHERE historial_id IN ($placeholders)")
                        ->execute($historialIds);
                }

                $db->exec(
                    "DELETE FROM historial_clinico
                     WHERE observaciones LIKE '[DEMO-VITASALUD]%'"
                );
                $db->exec(
                    "DELETE FROM citas
                     WHERE motivo LIKE '[DEMO-VITASALUD]%'"
                );

                $db->commit();
                $resumen = [
                    'limpiadas_citas' => $conteoCitas,
                    'limpiadas_historial' => $conteoHistorial,
                ];
                $mensaje = 'Datos de demostración eliminados correctamente.';
            } catch (Throwable $e) {
                if ($db->inTransaction()) {
                    $db->rollBack();
                }
                $esError = true;
                $mensaje = $e->getMessage();
                error_log('VitaSalud demo cleanup failure: ' . $e->getMessage());
            }
        } else {
            $esError = true;
            $mensaje = 'Acción no reconocida.';
        }
    }
}

$demoCitas = (int)$db->query(
    "SELECT COUNT(*) FROM citas WHERE motivo LIKE '[DEMO-VITASALUD]%'"
)->fetchColumn();
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Datos de demostración - VitaSalud</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <strong><i class="bi bi-clipboard-data me-2"></i>Sembrador de consultas de demostración</strong>
                    <a class="btn btn-sm btn-light" href="../public/index.php?action=dashboard">Volver al panel</a>
                </div>
                <div class="card-body">
                    <?php if ($mensaje): ?>
                        <div class="alert <?= $esError ? 'alert-danger' : 'alert-success' ?>" role="alert">
                            <?= htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($resumen): ?>
                        <div class="alert alert-info">
                            <strong>Resumen de la operación:</strong>
                            <ul class="mb-0 mt-2">
                                <?php foreach ($resumen as $clave => $valor): ?>
                                    <li><?= htmlspecialchars(str_replace('_', ' ', ucfirst((string)$clave)), ENT_QUOTES, 'UTF-8') ?>:
                                        <strong><?= (int)$valor ?></strong></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <p class="text-muted">
                        El sembrador crea entre 250 y 400 consultas distribuidas en los últimos 60 días,
                        incluyendo citas, signos vitales e historial clínico. Todos quedan marcados como datos de demostración.
                    </p>
                    <p>
                        <strong>Datos demo existentes:</strong>
                        <span class="badge <?= $demoCitas > 0 ? 'bg-warning text-dark' : 'bg-success' ?>">
                            <?= (int)$demoCitas ?> citas
                        </span>
                    </p>

                    <form method="POST" class="d-flex flex-wrap gap-2"
                          onsubmit="return confirm('¿Confirmar esta operación de datos de demostración?');">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                        <button type="submit" name="accion" value="generar" class="btn btn-primary"
                                <?= $demoCitas > 0 ? 'disabled' : '' ?>>
                            <i class="bi bi-stars me-1"></i>Generar consultas de demostración (últimos 60 días)
                        </button>
                        <button type="submit" name="accion" value="limpiar" class="btn btn-outline-danger"
                                <?= $demoCitas === 0 ? 'disabled' : '' ?>>
                            <i class="bi bi-trash me-1"></i>Limpiar datos de demostración
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
