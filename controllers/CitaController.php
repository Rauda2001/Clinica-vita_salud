<?php
require_once __DIR__ . '/../models/Cita.php';

class CitaController {
    public function nuevaCita() {
        Security::checkRole(['Administrador', 'Enfermera']);

        $stmt = Database::getConnection()->prepare(
            "SELECT m.id, CONCAT('Dr(a). ', u.nombre, ' ', u.apellido) AS nombre,
                    e.nombre AS especialidad
             FROM medicos m
             INNER JOIN usuarios u ON u.id = m.usuario_id
             INNER JOIN especialidades e ON e.id = m.especialidad_id
             WHERE u.rol_id = 3 AND u.activo = 1
             ORDER BY u.nombre, u.apellido"
        );
        $stmt->execute();
        $medicos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        require __DIR__ . '/../views/enfermera/agendar_cita.php';
    }

    public function guardarCitaDirecta() {
        Security::checkRole(['Administrador', 'Enfermera']);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' ||
            !Security::validateCSRFToken($_POST['csrf_token'] ?? '')) {
            http_response_code(400);
            throw new RuntimeException('Solicitud no válida o token de seguridad vencido.');
        }

        $pacienteId = filter_var($_POST['paciente_id'] ?? null, FILTER_VALIDATE_INT);
        $medicoIdInput = $_POST['medico_id'] ?? '';
        $medicoId = null;
        $fecha = $_POST['fecha'] ?? '';
        $hora = $_POST['hora'] ?? '';
        $motivo = $_POST['motivo'] ?? '';

        if (!$pacienteId || $pacienteId < 1 || !is_string($medicoIdInput)) {
            throw new InvalidArgumentException('Seleccione un paciente y un médico válidos.');
        }
        if ($medicoIdInput !== '') {
            $medicoId = filter_var($medicoIdInput, FILTER_VALIDATE_INT);
            if (!$medicoId || $medicoId < 1) {
                throw new InvalidArgumentException('El médico seleccionado no es válido.');
            }
        }
        if (!is_string($fecha) || !preg_match('/^\d{4}-\d{2}-\d{2}$/D', $fecha)) {
            throw new InvalidArgumentException('La fecha de la cita no es válida.');
        }
        $fechaValidada = DateTime::createFromFormat('!Y-m-d', $fecha);
        if (!$fechaValidada || $fechaValidada->format('Y-m-d') !== $fecha ||
            $fecha < date('Y-m-d')) {
            throw new InvalidArgumentException('La fecha debe ser hoy o un día futuro válido.');
        }
        if (!is_string($hora) || !preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/D', $hora)) {
            throw new InvalidArgumentException('Indique una hora válida para la cita.');
        }
        if (!is_string($motivo) || strlen(trim($motivo)) > 255) {
            throw new InvalidArgumentException('La nota no debe superar 255 caracteres.');
        }

        $db = Database::getConnection();
        $stmt = $db->prepare('SELECT id FROM pacientes WHERE id = ?');
        $stmt->execute([$pacienteId]);
        if (!$stmt->fetchColumn()) {
            throw new InvalidArgumentException('El paciente seleccionado no existe.');
        }

        if ($medicoId !== null) {
            $stmt = $db->prepare(
                "SELECT m.id
                 FROM medicos m
                 INNER JOIN usuarios u ON u.id = m.usuario_id
                 WHERE m.id = ? AND u.rol_id = 3 AND u.activo = 1"
            );
            $stmt->execute([$medicoId]);
            if (!$stmt->fetchColumn()) {
                throw new InvalidArgumentException('El médico seleccionado no está disponible.');
            }
        }

        $stmt = $db->prepare(
            "INSERT INTO citas (paciente_id, medico_id, fecha, hora, estado, tipo_ingreso, motivo)
             VALUES (?, ?, ?, ?, 'Pendiente', 'Citado', ?)"
        );
        $stmt->execute([
            $pacienteId,
            $medicoId,
            $fecha,
            $hora . ':00',
            trim($motivo) !== '' ? trim($motivo) : null,
        ]);

        header('Location: index.php?action=nueva_cita&success=cita_agendada');
        exit();
    }

    public function dashboard() {
        Security::checkRole(['Administrador', 'Enfermera', 'Medico']);
        $citaModel = new Cita();

        // 1. Cargar la barra lateral y cabecera global (Sidebar + HTML inicial)
        require_once __DIR__ . '/../views/layouts/header.php';

        // 2. Cargar el dashboard según el rol del usuario
        if ($_SESSION['rol'] === 'Medico') {
            $agenda = $citaModel->getAgendaMedico($_SESSION['user_id']);
            require_once __DIR__ . '/../views/medico/dashboard.php';
        } else {
            $cola = $citaModel->getColaDeEspera();
            $medicos = $citaModel->getMedicosDisponibles();
            require_once __DIR__ . '/../views/enfermera/dashboard.php';
        }

        // 3. Cargar el pie de página global (cierre de etiquetas HTML)
        require_once __DIR__ . '/../views/layouts/footer.php';
    }

    public function procesarCola() {
        Security::checkRole(['Enfermera']);
        $citaModel = new Cita();
        
        $subAccion = $_POST['sub_accion'] ?? null;
        $cita_id = $_POST['cita_id'] ?? null;

        if ($subAccion === 'mover_a_cola' && $cita_id) {
            $citaModel->moverACola($cita_id);
        } elseif ($subAccion === 'insertar_cola') {
            $paciente_id = $_POST['paciente_id'] ?? null;
            $medico_id = $_POST['medico_id'] ?? null;
            $tipo = $_POST['tipo_ingreso'] ?? null;
            $citaModel->insertarCitaDirecta($paciente_id, $medico_id, $tipo);
        }

        header("Location: index.php?action=triaje_cola&success=cola_actualizada");
        exit();
    }

    public function guardarTriaje() {
        Security::checkRole(['Enfermera', 'Recepcion']);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' ||
            !Security::validateCSRFToken($_POST['csrf_token'] ?? '')) {
            http_response_code(400);
            throw new RuntimeException('Solicitud no válida o token de seguridad vencido.');
        }

        $citaIdInput = $_POST['cita_id'] ?? '';
        $citaId = null;
        if ($citaIdInput !== '') {
            $citaId = is_string($citaIdInput) || is_int($citaIdInput)
                ? filter_var($citaIdInput, FILTER_VALIDATE_INT)
                : false;
            if (!$citaId || $citaId < 1) {
                throw new InvalidArgumentException('La cita seleccionada no es válida.');
            }
        }

        $pacienteId = filter_var($_POST['paciente_id'] ?? null, FILTER_VALIDATE_INT);
        $medicoIdInput = $_POST['medico_id'] ?? '';
        $medicoId = null;
        if (!is_string($medicoIdInput)) {
            throw new InvalidArgumentException('El médico indicado no es válido.');
        }
        if ($medicoIdInput !== '') {
            $medicoId = filter_var($medicoIdInput, FILTER_VALIDATE_INT);
            if (!$medicoId || $medicoId < 1) {
                throw new InvalidArgumentException('El médico indicado no es válido.');
            }
        }
        if ($citaId === null && ($pacienteId === false || $pacienteId < 1 || $medicoId === null)) {
            throw new InvalidArgumentException('Debe seleccionar un paciente y un médico válidos.');
        }

        $readString = static function ($field) {
            $value = $_POST[$field] ?? '';
            if (!is_string($value)) {
                throw new InvalidArgumentException('Los datos enviados no son válidos.');
            }
            return trim($value);
        };

        $presion = $readString('presion_arterial');
        if (strlen($presion) > 15) {
            throw new InvalidArgumentException('La presión arterial no debe superar 15 caracteres.');
        }

        $decimalFields = [
            'temperatura' => ['max' => 999.9, 'decimals' => 1],
            'peso' => ['max' => 999.99, 'decimals' => 2],
        ];
        $decimals = [];
        foreach ($decimalFields as $field => $rules) {
            $value = $readString($field);
            if ($value === '') {
                $decimals[$field] = null;
                continue;
            }
            $pattern = '/^\d+(?:\.\d{1,' . $rules['decimals'] . '})?$/D';
            if (!preg_match($pattern, $value) || (float)$value > $rules['max']) {
                throw new InvalidArgumentException('El valor de ' . $field . ' no es válido.');
            }
            $decimals[$field] = $value;
        }

        $integerFields = [
            'frecuencia_cardiaca' => 'frecuencia cardíaca',
            'frecuencia_respiratoria' => 'frecuencia respiratoria',
            'talla' => 'estatura',
        ];
        $integers = [];
        foreach ($integerFields as $field => $label) {
            $value = $readString($field);
            if ($value === '') {
                $integers[$field] = null;
                continue;
            }
            if (!ctype_digit($value) || (float)$value > 2147483647) {
                throw new InvalidArgumentException('El valor de ' . $label . ' no es válido.');
            }
            $integers[$field] = (int)$value;
        }

        $db = Database::getConnection();
        if ($citaId === null) {
            $stmt = $db->prepare('SELECT id FROM pacientes WHERE id = ?');
            $stmt->execute([$pacienteId]);
            if (!$stmt->fetchColumn()) {
                throw new InvalidArgumentException('El paciente seleccionado no existe.');
            }
        }

        $db->beginTransaction();
        try {
            if ($citaId !== null) {
                $stmt = $db->prepare(
                    "SELECT paciente_id, medico_id
                     FROM citas
                     WHERE id = ? AND estado = 'Pendiente' AND tipo_ingreso = 'Citado'
                           AND TIMESTAMP(fecha, hora) <= NOW()
                     FOR UPDATE"
                );
                $stmt->execute([$citaId]);
                $cita = $stmt->fetch(PDO::FETCH_ASSOC);
                if (!$cita) {
                    throw new RuntimeException('La cita aún no ha llegado a su horario o ya no está pendiente.');
                }
                $pacienteId = (int)$cita['paciente_id'];
                if ($cita['medico_id'] !== null) {
                    $medicoId = (int)$cita['medico_id'];
                } elseif ($medicoId === null) {
                    throw new InvalidArgumentException('Seleccione el médico que atenderá al paciente.');
                }

                if ($cita['medico_id'] === null) {
                    $stmt = $db->prepare(
                        "SELECT m.id
                         FROM medicos m
                         INNER JOIN usuarios u ON u.id = m.usuario_id
                         WHERE m.id = ? AND u.rol_id = 3 AND u.activo = 1"
                    );
                    $stmt->execute([$medicoId]);
                    if (!$stmt->fetchColumn()) {
                        throw new InvalidArgumentException('El médico seleccionado no está disponible.');
                    }
                }

                $stmt = $db->prepare(
                    "UPDATE citas SET estado = 'En espera', medico_id = ?
                     WHERE id = ? AND estado = 'Pendiente' AND tipo_ingreso = 'Citado'"
                );
                $stmt->execute([$medicoId, $citaId]);
                if ($stmt->rowCount() !== 1) {
                    throw new RuntimeException('La cita ya fue procesada por otro usuario.');
                }
            } else {
                $stmt = $db->prepare(
                    "SELECT m.id
                     FROM medicos m
                     INNER JOIN usuarios u ON u.id = m.usuario_id
                     WHERE m.id = ? AND u.rol_id = 3 AND u.activo = 1"
                );
                $stmt->execute([$medicoId]);
                if (!$stmt->fetchColumn()) {
                    throw new InvalidArgumentException('El médico seleccionado no está disponible.');
                }

                $stmt = $db->prepare(
                    "INSERT INTO citas (paciente_id, medico_id, fecha, hora, estado, tipo_ingreso, motivo)
                     VALUES (?, ?, CURDATE(), CURTIME(), 'En espera', 'Orden de Llegada', 'Ingreso desde triaje')"
                );
                $stmt->execute([$pacienteId, $medicoId]);
                $citaId = (int)$db->lastInsertId();
            }

            $stmt = $db->prepare(
                'INSERT INTO signos_vitales
                    (cita_id, peso_kg, estatura_cm, temperatura_c, presion_arterial,
                     frecuencia_cardiaca, frecuencia_respiratoria)
                 VALUES (?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $citaId,
                $decimals['peso'],
                $integers['talla'],
                $decimals['temperatura'],
                $presion !== '' ? $presion : null,
                $integers['frecuencia_cardiaca'],
                $integers['frecuencia_respiratoria'],
            ]);
            $db->commit();
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }

        $redirect = 'index.php?action=triaje_cola';
        header('Location: ' . Security::addQueryParams($redirect, ['success' => 'triaje_guardado']));
        exit();
    }

    public function cancelarCita() {
        Security::checkRole(['Enfermera', 'Recepcion']);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' ||
            !Security::validateCSRFToken($_POST['csrf_token'] ?? '')) {
            http_response_code(400);
            throw new RuntimeException('Solicitud no válida o token de seguridad vencido.');
        }

        $citaId = filter_var($_POST['cita_id'] ?? null, FILTER_VALIDATE_INT);
        if (!$citaId || $citaId < 1) {
            throw new InvalidArgumentException('La cita seleccionada no es válida.');
        }

        $stmt = Database::getConnection()->prepare(
            "UPDATE citas SET estado = 'Cancelada'
             WHERE id = ? AND estado = 'Pendiente' AND tipo_ingreso = 'Citado'
                   AND TIMESTAMP(fecha, hora) <= NOW()"
        );
        $stmt->execute([$citaId]);
        if ($stmt->rowCount() !== 1) {
            throw new RuntimeException('La cita ya no está pendiente o no ha llegado su horario.');
        }

        $returnTo = Security::contextReturnTo('index.php?action=pendientes_enfermeria');
        header('Location: ' . Security::addQueryParams($returnTo, ['success' => 'cita_cancelada']));
        exit();
    }

    public function programarHora() {
        Security::checkRole(['Administrador', 'Enfermera', 'Recepcion']);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' ||
            !Security::validateCSRFToken($_POST['csrf_token'] ?? '')) {
            http_response_code(400);
            throw new RuntimeException('Solicitud no válida o token de seguridad vencido.');
        }

        $citaIdInput = $_POST['cita_id'] ?? null;
        $citaId = is_string($citaIdInput) || is_int($citaIdInput)
            ? filter_var($citaIdInput, FILTER_VALIDATE_INT)
            : false;
        $hora = $_POST['hora'] ?? null;
        if (!$citaId || !is_string($hora) ||
            !preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/D', $hora)) {
            throw new InvalidArgumentException('La cita o la hora indicada no son válidas.');
        }

        $db = Database::getConnection();
        $stmt = $db->prepare(
            "UPDATE citas SET hora = ?
             WHERE id = ? AND estado = 'Pendiente' AND fecha >= CURDATE()"
        );
        $horaCompleta = $hora . ':00';
        $stmt->execute([$horaCompleta, $citaId]);
        $actualizada = $stmt->rowCount() === 1;
        if (!$actualizada) {
            $stmt = $db->prepare(
                "SELECT id FROM citas
                 WHERE id = ? AND estado = 'Pendiente' AND fecha >= CURDATE() AND hora = ?"
            );
            $stmt->execute([$citaId, $horaCompleta]);
            $actualizada = (bool)$stmt->fetchColumn();
        }
        if (!$actualizada) {
            throw new RuntimeException('La cita ya no está pendiente o no se pudo actualizar su hora.');
        }

        $destino = ($_POST['return_to'] ?? '') === 'pendientes_enfermeria'
            ? 'pendientes_enfermeria'
            : 'dashboard';
        header('Location: index.php?action=' . $destino . '&success=hora_cita_guardada');
        exit();
    }
}