<?php
// =========================================================================
// VITASALUD - CONTROLADOR DE PACIENTES Y ROLES (controllers/PacienteController.php)
// =========================================================================

require_once __DIR__ . '/../models/Paciente.php';

class PacienteController {

    private function getDB() {
        if (method_exists('Database', 'conectar')) {
            return Database::conectar();
        } elseif (method_exists('Database', 'getConnection')) {
            return Database::getConnection();
        } elseif (method_exists('Database', 'getConexion')) {
            return Database::getConexion();
        } else {
            $db = new Database();
            return method_exists($db, 'conectar') ? $db->conectar() : $db->getConnection();
        }
    }

    private function verificarSesion() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['usuario_id'])) {
            header("Location: index.php?action=login");
            exit();
        }
    }

    private function obtenerPacientesEnEspera($db, $usuarioId) {
        $query = "SELECT c.id, c.estado, c.tipo_ingreso,
                         p.nombres, p.apellidos, p.expediente
                  FROM citas c
                  INNER JOIN medicos m ON m.id = c.medico_id
                  INNER JOIN pacientes p ON c.paciente_id = p.id
                  WHERE m.usuario_id = :medico_id AND c.estado = 'En espera'
                  ORDER BY CASE WHEN c.tipo_ingreso = 'Citado' THEN 0 ELSE 1 END,
                           c.hora ASC, c.created_at ASC, c.id ASC";
        $stmt = $db->prepare($query);
        $stmt->execute([':medico_id' => $usuarioId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ---------------------------------------------------------------------
    // VISTA PRINCIPAL (DASHBOARD SEGÚN ROL)
    // ---------------------------------------------------------------------
    public function index() {
        $this->verificarSesion();
        $db = $this->getDB();

        $rol = $_SESSION['usuario_rol'] ?? $_SESSION['rol'] ?? 2;
        $usuario_id = $_SESSION['usuario_id'] ?? $_SESSION['user_id'] ?? 0;

        // ROL 3: MÉDICO (Ver solo sus pacientes asignados)
        if ($rol == 3 || strtolower((string)$rol) === 'medico' || strtolower((string)$rol) === 'médico') {
            $pacientesEnEspera = $this->obtenerPacientesEnEspera($db, $usuario_id);

            require_once __DIR__ . '/../views/medico/dashboard.php';
            exit();
        }

        $stmtCitasListasParaTriaje = $db->prepare(
            "SELECT c.id, c.medico_id, c.fecha, c.hora, c.motivo,
                    p.expediente, CONCAT(p.nombres, ' ', p.apellidos) AS paciente_nombre,
                    COALESCE(CONCAT(u.nombre, ' ', u.apellido), 'Médico por asignar') AS medico_nombre
             FROM citas c
             INNER JOIN pacientes p ON p.id = c.paciente_id
             LEFT JOIN medicos m ON m.id = c.medico_id
             LEFT JOIN usuarios u ON u.id = m.usuario_id
             WHERE c.estado = 'Pendiente' AND c.tipo_ingreso = 'Citado'
                   AND TIMESTAMP(c.fecha, c.hora) <= :ahora_sv
             ORDER BY c.fecha, c.hora, c.id"
        );
        $stmtCitasListasParaTriaje->execute([
            ':ahora_sv' => date('Y-m-d H:i:s'),
        ]);
        $citasListasParaTriaje = $stmtCitasListasParaTriaje->fetchAll(PDO::FETCH_ASSOC);

        $aplicacionesPendientesDashboard = $db->query(
            "SELECT p.id AS paciente_id, p.expediente,
                    CONCAT(p.nombres, ' ', p.apellidos) AS paciente_nombre,
                    COUNT(oa.id) AS cantidad_aplicaciones,
                    GROUP_CONCAT(
                        CONCAT(i.nombre, ' (', oa.cantidad, ' ', i.unidad_medida, ')')
                        ORDER BY oa.creado_en, oa.id SEPARATOR ', '
                    ) AS productos_pendientes
             FROM ordenes_aplicacion oa
             INNER JOIN inventario i ON i.id = oa.inventario_id
             INNER JOIN historial_clinico hc ON hc.id = oa.historial_id
             INNER JOIN pacientes p ON p.id = hc.paciente_id
             WHERE oa.estado = 'Pendiente'
             GROUP BY p.id, p.expediente, p.nombres, p.apellidos
             ORDER BY MIN(oa.creado_en), p.apellidos, p.nombres"
        )->fetchAll(PDO::FETCH_ASSOC);

                require __DIR__ . '/../views/enfermera/dashboard.php';
    }

        public function listar() {
        Security::checkRole(['Enfermera', 'Recepcion', 'Administrador']);
        $db = $this->getDB();
        
        $busqueda = trim($_GET['q'] ?? '');
        $pagina = filter_var($_GET['pagina'] ?? 1, FILTER_VALIDATE_INT) ?: 1;
        $porPaginaSolicitado = filter_var($_GET['por_pagina'] ?? 100, FILTER_VALIDATE_INT);
        $porPagina = in_array($porPaginaSolicitado, [25, 50, 100, 200], true) ? $porPaginaSolicitado : 100;
        $pagina = max(1, $pagina);
        $offset = ($pagina - 1) * $porPagina;

        $where = "";
        $params = [];
        if ($busqueda !== '') {
            $where = " WHERE nombres LIKE :q1 OR apellidos LIKE :q2 OR CONCAT(nombres, ' ', apellidos) LIKE :q3 OR expediente LIKE :q4 OR dui LIKE :q5";
            $term = "%$busqueda%";
            $params[':q1'] = $term;
            $params[':q2'] = $term;
            $params[':q3'] = $term;
            $params[':q4'] = $term;
            $params[':q5'] = $term;
        }

        $total = $db->prepare("SELECT COUNT(*) FROM pacientes" . $where);
        $total->execute($params);
        $totalPacientes = (int)$total->fetchColumn();
        $totalPaginas = max(1, (int)ceil($totalPacientes / $porPagina));
        $pagina = min($pagina, $totalPaginas);
        $offset = ($pagina - 1) * $porPagina;

        $sql = "SELECT * FROM pacientes" . $where . " ORDER BY expediente DESC, id DESC LIMIT $porPagina OFFSET $offset";
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $pacientes = $stmt->fetchAll(PDO::FETCH_ASSOC);

        require __DIR__ . '/../views/enfermera/listado_pacientes.php';
    }

    public function editar() {
        Security::checkRole(['Enfermera', 'Recepcion', 'Administrador']);
        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
        if (!$id) {
            header("Location: index.php?action=listar_pacientes");
            exit();
        }

        $paciente = (new Paciente())->obtenerPorId($id);
        if (!$paciente) {
            header("Location: index.php?action=listar_pacientes");
            exit();
        }
        $fallback = 'index.php?action=listar_pacientes&pagina=' .
            rawurlencode((string)(filter_var($_GET['pagina'] ?? 1, FILTER_VALIDATE_INT) ?: 1)) .
            '&por_pagina=' . rawurlencode((string)(filter_var($_GET['por_pagina'] ?? 100, FILTER_VALIDATE_INT) ?: 100));
        if (isset($_GET['q']) && trim((string)$_GET['q']) !== '') {
            $fallback .= '&q=' . rawurlencode(trim((string)$_GET['q']));
        }
        $returnTo = Security::contextReturnTo($fallback);

        require __DIR__ . '/../views/enfermera/editar_paciente.php';
    }

    public function actualizar() {
        Security::checkRole(['Enfermera', 'Recepcion', 'Administrador']);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Security::validateCSRFToken($_POST['csrf_token'] ?? '')) {
            throw new RuntimeException('Solicitud no válida.');
        }

        $id = filter_var($_POST['id'], FILTER_VALIDATE_INT);
        $datos = [
            'nombres' => trim($_POST['nombres']),
            'apellidos' => trim($_POST['apellidos']),
            'fecha_nacimiento' => $_POST['fecha_nacimiento'],
            'sexo' => $_POST['sexo'],
            'dui' => trim($_POST['dui']),
            'telefono' => trim($_POST['telefono']),
            'direccion' => trim($_POST['direccion']),
            'contacto_nombre' => trim($_POST['contacto_emergencia_nombre']),
            'contacto_telefono' => trim($_POST['contacto_emergencia_telefono'])
        ];

        (new Paciente())->actualizar($id, $datos);
        $returnTo = Security::contextReturnTo('index.php?action=listar_pacientes');
        header('Location: ' . Security::addQueryParams($returnTo, ['success' => 'actualizado']));
        exit();
    }

    public function colaMedicoAjax() {
        Security::checkRole(['Medico']);
        $usuarioId = $_SESSION['usuario_id'] ?? $_SESSION['user_id'] ?? 0;
        $pacientesEnEspera = $this->obtenerPacientesEnEspera($this->getDB(), $usuarioId);

        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store, private');
        echo json_encode($pacientesEnEspera, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    }

    public function retirarPacienteCola() {
        Security::checkRole(['Medico']);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' ||
            !Security::validateCSRFToken($_POST['csrf_token'] ?? '')) {
            http_response_code(400);
            throw new RuntimeException('Solicitud no válida o token de seguridad vencido.');
        }

        $citaId = filter_var($_POST['cita_id'] ?? null, FILTER_VALIDATE_INT);
        $usuarioId = filter_var($_SESSION['usuario_id'] ?? $_SESSION['user_id'] ?? null, FILTER_VALIDATE_INT);
        if (!$citaId || $citaId < 1 || !$usuarioId || $usuarioId < 1) {
            throw new InvalidArgumentException('La cita o el usuario indicado no son válidos.');
        }

        $stmt = $this->getDB()->prepare(
            "UPDATE citas
             SET estado = 'Cancelada'
             WHERE id = ? AND estado = 'En espera'
                   AND EXISTS (
                       SELECT 1 FROM medicos m
                       WHERE m.id = citas.medico_id AND m.usuario_id = ?
                   )"
        );
        $stmt->execute([$citaId, $usuarioId]);
        if ($stmt->rowCount() !== 1) {
            throw new RuntimeException('El paciente ya no está en su cola de espera o la cita ya fue atendida.');
        }

        header('Location: index.php?action=dashboard&success=paciente_retirado');
        exit();
    }

    public function nuevoExpediente() {
        Security::checkRole(['Enfermera', 'Recepcion', 'Administrador']);
        require __DIR__ . '/../views/enfermera/nuevo_expediente.php';
    }

    public function triajeCola() {
        Security::checkRole(['Enfermera', 'Recepcion']);
        $db = $this->getDB();
        $citaProgramada = null;
        $triajeGuardado = ($_GET['success'] ?? '') === 'triaje_guardado';

        $citaIdInput = $_GET['cita_id'] ?? null;
        if ($citaIdInput !== null && !$triajeGuardado) {
            $citaId = is_string($citaIdInput) || is_int($citaIdInput)
                ? filter_var($citaIdInput, FILTER_VALIDATE_INT)
                : false;
            if (!$citaId || $citaId < 1) {
                throw new InvalidArgumentException('La cita seleccionada no es válida.');
            }

            $stmtCita = $db->prepare(
                "SELECT c.id, c.paciente_id, c.medico_id, c.fecha, c.hora,
                        c.estado, c.tipo_ingreso,
                        p.expediente, CONCAT(p.nombres, ' ', p.apellidos) AS paciente_nombre,
                        CONCAT(u.nombre, ' ', u.apellido) AS medico_nombre,
                        e.nombre AS especialidad
                 FROM citas c
                 INNER JOIN pacientes p ON p.id = c.paciente_id
                 LEFT JOIN medicos m ON m.id = c.medico_id
                 LEFT JOIN usuarios u ON u.id = m.usuario_id
                 LEFT JOIN especialidades e ON e.id = m.especialidad_id
                 WHERE c.id = ?"
            );
            $stmtCita->execute([$citaId]);
            $citaSeleccionada = $stmtCita->fetch(PDO::FETCH_ASSOC);
            if (!$citaSeleccionada) {
                throw new RuntimeException('La cita aún no ha llegado a su horario o ya no está pendiente.');
            }

            if ($citaSeleccionada['tipo_ingreso'] === 'Citado' &&
                $citaSeleccionada['estado'] === 'En espera') {
                $citaProgramada = null;
            } elseif ($citaSeleccionada['tipo_ingreso'] === 'Citado' &&
                $citaSeleccionada['estado'] === 'Pendiente' &&
                strtotime($citaSeleccionada['fecha'] . ' ' . $citaSeleccionada['hora']) <= time()) {
                $citaProgramada = $citaSeleccionada;
            } else {
                throw new RuntimeException('La cita aún no ha llegado a su horario o ya no está pendiente.');
            }
        }

        $queryCitas = "SELECT c.id, p.expediente,
                              CONCAT(p.nombres, ' ', p.apellidos) AS paciente_nombre,
                              CONCAT(u.nombre, ' ', u.apellido) AS medico_nombre,
                              c.hora AS hora_entrada, c.estado, c.tipo_ingreso
                       FROM citas c
                       INNER JOIN pacientes p ON c.paciente_id = p.id
                       INNER JOIN medicos m ON m.id = c.medico_id
                       INNER JOIN usuarios u ON u.id = m.usuario_id
                       WHERE c.fecha = CURDATE() AND c.estado IN ('En espera', 'En consulta')
                       ORDER BY CASE WHEN c.estado = 'En consulta' THEN 0 ELSE 1 END,
                                CASE WHEN c.tipo_ingreso = 'Citado' THEN 0 ELSE 1 END,
                                c.hora ASC, c.created_at ASC, c.id ASC";

        $stmtC = $db->prepare($queryCitas);
        $stmtC->execute();
        $colaEspera = $stmtC->fetchAll(PDO::FETCH_ASSOC);

        $queryMedicos = "SELECT m.id AS medico_id,
                                CONCAT(u.nombre, ' ', u.apellido) AS nombre_completo,
                                e.nombre AS especialidad
                         FROM medicos m
                         INNER JOIN usuarios u ON u.id = m.usuario_id
                         INNER JOIN especialidades e ON e.id = m.especialidad_id
                         WHERE u.rol_id = 3 AND u.activo = 1
                         ORDER BY u.nombre, u.apellido";
        $stmtM = $db->prepare($queryMedicos);
        $stmtM->execute();
        $medicos = $stmtM->fetchAll(PDO::FETCH_ASSOC);

        require __DIR__ . '/../views/enfermera/triaje.php';
    }

    public function pendientesEnfermeria() {
        Security::checkRole(['Administrador', 'Enfermera', 'Recepcion']);
        $db = $this->getDB();

        $citasPendientes = $db->query(
            "SELECT c.id, c.medico_id, c.fecha, c.hora, c.motivo, c.tipo_ingreso,
                    CASE WHEN TIMESTAMP(c.fecha, c.hora) <= NOW() THEN 1 ELSE 0 END AS cita_vencida,
                    p.expediente,
                    CONCAT(p.nombres, ' ', p.apellidos) AS paciente_nombre,
                    COALESCE(CONCAT(u.nombre, ' ', u.apellido), 'Médico por asignar') AS medico_nombre
             FROM citas c
             INNER JOIN pacientes p ON p.id = c.paciente_id
             LEFT JOIN medicos m ON m.id = c.medico_id
             LEFT JOIN usuarios u ON u.id = m.usuario_id
             WHERE c.estado = 'Pendiente' AND c.fecha >= CURDATE()
             ORDER BY c.fecha, c.hora, c.id"
        )->fetchAll(PDO::FETCH_ASSOC);

        $ordenesPendientes = $db->query(
            "SELECT oa.id, oa.cantidad, oa.indicaciones, oa.creado_en,
                    i.nombre AS producto, i.unidad_medida,
                    p.id AS paciente_id, p.nombres, p.apellidos, p.expediente,
                    hc.id AS historial_id, hc.fecha_consulta,
                    CONCAT(u.nombre, ' ', u.apellido) AS medico
             FROM ordenes_aplicacion oa
             INNER JOIN inventario i ON i.id = oa.inventario_id
             INNER JOIN historial_clinico hc ON hc.id = oa.historial_id
             INNER JOIN pacientes p ON p.id = hc.paciente_id
             INNER JOIN usuarios u ON u.id = hc.medico_id
             WHERE oa.estado = 'Pendiente'
             ORDER BY oa.creado_en, oa.id"
        )->fetchAll(PDO::FETCH_ASSOC);

        $aplicacionesRealizadas = $db->query(
            "SELECT oa.id, oa.cantidad, oa.indicaciones, oa.despachado_en,
                    i.nombre AS producto, i.unidad_medida,
                    p.id AS paciente_id, p.nombres, p.apellidos, p.expediente,
                    hc.id AS historial_id, hc.fecha_consulta,
                    CONCAT(um.nombre, ' ', um.apellido) AS medico,
                    CONCAT(ue.nombre, ' ', ue.apellido) AS enfermeria
             FROM ordenes_aplicacion oa
             INNER JOIN inventario i ON i.id = oa.inventario_id
             INNER JOIN historial_clinico hc ON hc.id = oa.historial_id
             INNER JOIN pacientes p ON p.id = hc.paciente_id
             INNER JOIN usuarios um ON um.id = hc.medico_id
             LEFT JOIN usuarios ue ON ue.id = oa.despachado_por
             WHERE oa.estado IN ('Aplicada', 'Despachado')
             ORDER BY oa.despachado_en DESC, oa.id DESC"
        )->fetchAll(PDO::FETCH_ASSOC);

        require __DIR__ . '/../views/enfermera/pendientes.php';
    }

    public function buscarAjax() {
        Security::checkRole(['Enfermera', 'Recepcion', 'Administrador']);
        header('Content-Type: application/json; charset=utf-8');

        $query = trim($_GET['q'] ?? '');
        if (strlen($query) < 2) {
            echo json_encode([], JSON_UNESCAPED_UNICODE);
            return;
        }
        if (strlen($query) > 100) {
            http_response_code(400);
            echo json_encode(['error' => 'La búsqueda no debe superar 100 caracteres.'], JSON_UNESCAPED_UNICODE);
            return;
        }

        try {
            $pacientes = (new Paciente())->buscar($query);
            echo json_encode($pacientes, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
        } catch (PDOException $e) {
            error_log('VitaSalud patient search failure: ' . $e->getMessage());
            http_response_code(500);
            echo json_encode(['error' => 'No fue posible buscar pacientes. Intente de nuevo.'], JSON_UNESCAPED_UNICODE);
        }
    }

    // ---------------------------------------------------------------------
    // CREAR NUEVO EXPEDIENTE
    // ---------------------------------------------------------------------
    public function importarPacientesCSV() {
        Security::checkRole(['Enfermera', 'Recepcion', 'Administrador']);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' ||
            !Security::validateCSRFToken($_POST['csrf_token'] ?? '')) {
            throw new RuntimeException('Solicitud no válida o token de seguridad vencido.');
        }
        if (!isset($_FILES['archivo_csv']) || !is_uploaded_file($_FILES['archivo_csv']['tmp_name'])) {
            throw new InvalidArgumentException('Seleccione un archivo CSV válido.');
        }
        $archivo = $_FILES['archivo_csv'];
        if (($archivo['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            throw new RuntimeException('No fue posible cargar el archivo CSV.');
        }
        $extension = strtolower(pathinfo($archivo['name'] ?? '', PATHINFO_EXTENSION));
        if ($extension !== 'csv') {
            throw new InvalidArgumentException('El archivo debe tener extensión .csv.');
        }

        $handle = fopen($archivo['tmp_name'], 'rb');
        if ($handle === false) {
            throw new RuntimeException('No fue posible abrir el archivo CSV.');
        }

        $primeraLinea = fgets($handle);
        if ($primeraLinea === false) {
            fclose($handle);
            throw new InvalidArgumentException('El archivo CSV está vacío.');
        }
        $primeraLinea = ltrim($primeraLinea, "\xEF\xBB\xBF");
        $delimitador = substr_count($primeraLinea, ';') > substr_count($primeraLinea, ',') ? ';' : ',';
        rewind($handle);

        $encabezadosEsperados = [
            'Nombres', 'Apellidos', 'Fecha de nacimiento', 'Sexo', 'DUI',
            'Teléfono', 'Dirección', 'Nombre del contacto', 'Teléfono del contacto'
        ];
        $filaNumero = 0;
        $importados = 0;
        $errores = [];
        $duisProcesados = [];
        $db = $this->getDB();
        $pacienteModel = new Paciente();

        $lockName = 'vitasalud:expediente';
        $lock = $db->prepare('SELECT GET_LOCK(?, 10)');
        $lock->execute([$lockName]);
        if ((int)$lock->fetchColumn() !== 1) {
            fclose($handle);
            throw new RuntimeException('No se pudo reservar el correlativo de expedientes.');
        }

        try {
            $db->beginTransaction();
            while (($fila = fgetcsv($handle, 0, $delimitador, '"', '\\')) !== false) {
                $filaNumero++;
                if ($filaNumero === 1) {
                    $encabezados = array_map(
                        static fn($valor) => trim((string)$valor),
                        $fila
                    );
                    $encabezados[0] = ltrim((string)$encabezados[0], "\xEF\xBB\xBF");
                    if ($encabezados !== $encabezadosEsperados) {
                        throw new InvalidArgumentException(
                            'Los encabezados CSV no coinciden con la estructura requerida de 9 columnas.'
                        );
                    }
                    continue;
                }
                if (count($fila) === 1 && trim((string)$fila[0]) === '') {
                    continue;
                }
                if (count($fila) !== 9) {
                    $errores[] = ['fila' => $filaNumero, 'error' => 'La fila debe tener exactamente 9 columnas.'];
                    continue;
                }

                $fila = array_map(static fn($valor) => trim((string)$valor), $fila);
                [$nombres, $apellidos, $fechaTexto, $sexoTexto, $duiTexto, $telefonoTexto,
                 $direccion, $contactoNombre, $contactoTelefonoTexto] = $fila;

                $erroresFila = [];
                $longitudTexto = static function ($valor) {
                    return function_exists('mb_strlen') ? mb_strlen($valor, 'UTF-8') : strlen($valor);
                };
                if ($nombres === '' || $longitudTexto($nombres) > 100) {
                    $erroresFila[] = 'Nombres es obligatorio y tiene máximo 100 caracteres';
                }
                if ($apellidos === '' || $longitudTexto($apellidos) > 100) {
                    $erroresFila[] = 'Apellidos es obligatorio y tiene máximo 100 caracteres';
                }

                $fecha = DateTime::createFromFormat('!d/m/Y', $fechaTexto);
                $fechaInvalida = !$fecha || $fecha->format('d/m/Y') !== $fechaTexto;
                $fechaMySQL = $fechaInvalida ? '' : $fecha->format('Y-m-d');
                if ($fechaInvalida) {
                    $erroresFila[] = 'Fecha de nacimiento debe tener formato dd/mm/aaaa';
                } elseif ($fecha > new DateTime('today')) {
                    $erroresFila[] = 'Fecha de nacimiento no puede ser futura';
                }

                $sexoClave = function_exists('mb_strtolower')
                    ? mb_strtolower(trim($sexoTexto), 'UTF-8')
                    : strtolower(trim($sexoTexto));
                $sexoClave = str_replace(['á', 'é', 'í', 'ó', 'ú'], ['a', 'e', 'i', 'o', 'u'], $sexoClave);
                $sexos = ['masculino' => 'Masculino', 'femenino' => 'Femenino', 'otros' => 'Otros'];
                $sexo = $sexos[$sexoClave] ?? null;
                if ($sexo === null) {
                    $erroresFila[] = 'Sexo debe ser Masculino, Femenino u Otros';
                }

                $duiDigitos = preg_replace('/[^0-9]/', '', $duiTexto);
                $dui = '';
                if ($duiTexto !== '') {
                    if (!preg_match('/^[0-9]{8}-?[0-9]$/', $duiTexto) || $duiDigitos === null) {
                        $erroresFila[] = 'DUI debe tener formato 00000000-0';
                    } else {
                        $dui = substr($duiDigitos, 0, 8) . '-' . substr($duiDigitos, 8, 1);
                    }
                }

                $telefonoDigitos = preg_replace('/[^0-9]/', '', $telefonoTexto);
                $telefono = '';
                if ($telefonoTexto !== '') {
                    if (!preg_match('/^[0-9]{4}-?[0-9]{4}$/', $telefonoTexto) || $telefonoDigitos === null) {
                        $erroresFila[] = 'Teléfono debe tener formato 0000-0000';
                    } else {
                        $telefono = substr($telefonoDigitos, 0, 4) . '-' . substr($telefonoDigitos, 4, 4);
                    }
                }

                $contactoTelefonoDigitos = preg_replace('/[^0-9]/', '', $contactoTelefonoTexto);
                $contactoTelefono = null;
                if ($contactoTelefonoTexto !== '') {
                    if (!preg_match('/^[0-9]{4}-?[0-9]{4}$/', $contactoTelefonoTexto) || $contactoTelefonoDigitos === null) {
                        $erroresFila[] = 'Teléfono del contacto debe tener formato 0000-0000';
                    } else {
                        $contactoTelefono = substr($contactoTelefonoDigitos, 0, 4) . '-' . substr($contactoTelefonoDigitos, 4, 4);
                    }
                }
                if ($longitudTexto($direccion) > 65535) {
                    $erroresFila[] = 'Dirección excede el máximo permitido';
                }
                if ($longitudTexto($contactoNombre) > 150) {
                    $erroresFila[] = 'Nombre del contacto excede 150 caracteres';
                }

                if ($dui !== '' && isset($duisProcesados[$dui])) {
                    $erroresFila[] = 'DUI duplicado dentro del archivo';
                } elseif ($dui !== '') {
                    $duiExistente = $db->prepare('SELECT 1 FROM pacientes WHERE dui = ? LIMIT 1');
                    $duiExistente->execute([$dui]);
                    if ($duiExistente->fetchColumn()) {
                        $erroresFila[] = 'DUI ya existe en el sistema';
                    }
                }

                if (!empty($erroresFila)) {
                    $errores[] = ['fila' => $filaNumero, 'error' => implode('; ', $erroresFila)];
                    continue;
                }

                $savepoint = 'import_row_' . $filaNumero;
                $db->exec('SAVEPOINT ' . $savepoint);
                try {
                    $expediente = $pacienteModel->crearConExpediente([
                        'nombres' => $nombres,
                        'apellidos' => $apellidos,
                        'fecha_nacimiento' => $fechaMySQL,
                        'sexo' => $sexo,
                        'dui' => $dui,
                        'telefono' => $telefono,
                        'direccion' => $direccion,
                        'contacto_nombre' => $contactoNombre,
                        'contacto_telefono' => $contactoTelefono,
                    ]);
                    $db->exec('RELEASE SAVEPOINT ' . $savepoint);
                    $importados++;
                    if ($dui !== '') {
                        $duisProcesados[$dui] = true;
                    }
                } catch (PDOException $e) {
                    $db->exec('ROLLBACK TO SAVEPOINT ' . $savepoint);
                    $db->exec('RELEASE SAVEPOINT ' . $savepoint);
                    $errorTexto = (int)$e->getCode() === 23000
                        ? 'DUI o expediente duplicado'
                        : 'Error de base de datos al insertar';
                    $errores[] = ['fila' => $filaNumero, 'error' => $errorTexto];
                }
            }
            $db->commit();
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            fclose($handle);
            throw $e;
        } finally {
            fclose($handle);
            $releaseLock = $db->prepare('SELECT RELEASE_LOCK(?)');
            $releaseLock->execute([$lockName]);
        }

        $_SESSION['import_result'] = [
            'importados' => $importados,
            'errores' => $errores,
        ];
        header('Location: index.php?action=listar_pacientes&importado=1');
        exit();
    }

    public function guardar() {
        Security::checkRole(['Enfermera', 'Recepcion', 'Administrador']);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' ||
            !Security::validateCSRFToken($_POST['csrf_token'] ?? '')) {
            http_response_code(400);
            throw new RuntimeException('Solicitud no válida o token de seguridad vencido.');
        }

        $readString = static function ($field) {
            $value = $_POST[$field] ?? '';
            if (!is_string($value)) {
                throw new InvalidArgumentException('Los datos del expediente no son válidos.');
            }
            return trim($value);
        };

        $nombres = $readString('nombres');
        $apellidos = $readString('apellidos');
        $fechaNac = $readString('fecha_nacimiento');
        $sexo = $readString('sexo');
        $dui = $readString('dui');
        $telefono = $readString('telefono');
        $direccion = $readString('direccion');
        $contactoNombre = $readString('contacto_emergencia_nombre');
        $contactoTelefono = $readString('contacto_emergencia_telefono');
        $fechaValida = DateTime::createFromFormat('Y-m-d', $fechaNac);

        $soloLetras = static function ($valor) {
            return $valor !== ''
                && preg_match('/\p{L}/u', $valor)
                && preg_match('/^[\p{L}\p{M}\s\' .-]+$/u', $valor);
        };
        $normalizarIdentificador = static function ($valor) {
            return preg_replace('/[^0-9]/', '', $valor);
        };
        $longitudTexto = static function ($valor) {
            return function_exists('mb_strlen') ? mb_strlen($valor, 'UTF-8') : strlen($valor);
        };

        $duiDigitos = $normalizarIdentificador($dui);
        $telefonoDigitos = $normalizarIdentificador($telefono);
        $contactoTelefonoDigitos = $normalizarIdentificador($contactoTelefono);

        $duiValido = $dui === '' || preg_match('/^[0-9]{8}-?[0-9]$/', $dui);
        $telefonoValido = $telefono === '' || preg_match('/^[0-9]{4}-?[0-9]{4}$/', $telefono);
        $contactoTelefonoValido = $contactoTelefono === ''
            || preg_match('/^[0-9]{4}-?[0-9]{4}$/', $contactoTelefono);

        if ($nombres === '' || $longitudTexto($nombres) > 100 || !$soloLetras($nombres) ||
            $apellidos === '' || $longitudTexto($apellidos) > 100 || !$soloLetras($apellidos) ||
            !$fechaValida || $fechaValida->format('Y-m-d') !== $fechaNac ||
            !in_array($sexo, ['Masculino', 'Femenino', 'Otros'], true) ||
            !$telefonoValido ||
            !$duiValido || $longitudTexto($contactoNombre) > 150 ||
            !$contactoTelefonoValido ||
            ($contactoNombre !== '' && !$soloLetras($contactoNombre))) {
            throw new InvalidArgumentException('Revise los campos obligatorios y sus formatos.');
        }

        $dui = $duiDigitos !== '' ? substr($duiDigitos, 0, 8) . '-' . substr($duiDigitos, 8, 1) : null;
        $telefono = $telefonoDigitos !== '' ? substr($telefonoDigitos, 0, 4) . '-' . substr($telefonoDigitos, 4, 4) : '';
        $contactoTelefono = $contactoTelefonoDigitos !== ''
            ? substr($contactoTelefonoDigitos, 0, 4) . '-' . substr($contactoTelefonoDigitos, 4, 4)
            : null;

        $db = $this->getDB();
        $lockName = 'vitasalud:expediente';
        $lock = $db->prepare('SELECT GET_LOCK(?, 10)');
        $lock->execute([$lockName]);
        if ((int)$lock->fetchColumn() !== 1) {
            throw new RuntimeException('No se pudo reservar el siguiente número de expediente. Intente de nuevo.');
        }

        try {
            $db->beginTransaction();
            (new Paciente())->crearConExpediente([
                'nombres' => $nombres,
                'apellidos' => $apellidos,
                'fecha_nacimiento' => $fechaNac,
                'sexo' => $sexo,
                'dui' => $dui,
                'telefono' => $telefono,
                'direccion' => $direccion,
                'contacto_nombre' => $contactoNombre,
                'contacto_telefono' => $contactoTelefono,
            ]);
            $db->commit();
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        } finally {
            $releaseLock = $db->prepare('SELECT RELEASE_LOCK(?)');
            $releaseLock->execute([$lockName]);
        }

        $returnTo = Security::contextReturnTo('index.php?action=nuevo_expediente');
        header('Location: ' . Security::addQueryParams($returnTo, ['success' => 'paciente_registrado']));
        exit();
    }

    // ---------------------------------------------------------------------
    // ASIGNAR PACIENTE A MÉDICO
    // ---------------------------------------------------------------------
    public function asignarMedico() {
        $this->verificarSesion();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $db = $this->getDB();
            $paciente_id = $_POST['paciente_id'] ?? null;
            $medico_id = $_POST['medico_id'] ?? null;

            if ($paciente_id && $medico_id) {
                $stmt = $db->prepare("INSERT INTO citas (paciente_id, medico_id, estado)
                                      VALUES (:paciente_id, :medico_id, 'En espera')");
                $stmt->execute([
                    ':paciente_id' => $paciente_id,
                    ':medico_id' => $medico_id
                ]);
            }

            header("Location: index.php?action=triaje_cola&success=cola_actualizada");
            exit();
        }
    }
}