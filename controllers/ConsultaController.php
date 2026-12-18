<?php

class ConsultaController {
    private function db() {
        return Database::getConnection();
    }

    public function atender() {
        Security::checkRole(['Medico']);
        $citaId = filter_input(INPUT_GET, 'cita_id', FILTER_VALIDATE_INT);
        if (!$citaId) {
            throw new InvalidArgumentException('La cita indicada no es válida.');
        }

        $db = $this->db();
        $stmt = $db->prepare(
            "SELECT c.id AS cita_id, c.fecha, c.hora, c.estado,
                    p.*, sv.peso_kg, sv.estatura_cm, sv.temperatura_c,
                    sv.presion_arterial, sv.frecuencia_cardiaca,
                    sv.frecuencia_respiratoria, sv.observaciones AS observaciones_vitales,
                    sv.fecha_registro AS fecha_signos
             FROM citas c
             JOIN medicos m ON m.id = c.medico_id
             JOIN pacientes p ON p.id = c.paciente_id
             LEFT JOIN signos_vitales sv ON sv.cita_id = c.id
             WHERE c.id = ? AND m.usuario_id = ?"
        );
        $stmt->execute([$citaId, $_SESSION['usuario_id'] ?? $_SESSION['user_id']]);
        $paciente = $stmt->fetch();
        if (!$paciente || !in_array($paciente['estado'], ['En espera', 'En consulta'], true)) {
            http_response_code(404);
            throw new RuntimeException('La cita no existe, no está en su agenda o ya fue atendida.');
        }

        require __DIR__ . '/../views/medico/consulta.php';
    }

    public function editar() {
        Security::checkRole(['Medico']);
        $historialId = filter_input(INPUT_GET, 'historial_id', FILTER_VALIDATE_INT);
        $citaId = filter_input(INPUT_GET, 'cita_id', FILTER_VALIDATE_INT);
        $userId = (int)($_SESSION['usuario_id'] ?? $_SESSION['user_id'] ?? 0);
        if (!$historialId || !$citaId || !$userId) {
            throw new InvalidArgumentException('La consulta indicada no es válida.');
        }

        $db = $this->db();
        $stmt = $db->prepare(
            "SELECT hc.id AS historial_id, hc.paciente_id,
                    hc.cita_id, hc.diagnostico, hc.tratamiento, hc.observaciones,
                    hc.historia_enfermedad, hc.examen_fisico, hc.ordenes_laboratorio,
                    hc.fecha_consulta, hc.cita_seguimiento_id,
                    hc.tipo_cobro, hc.monto_regular, hc.descuento_monto,
                    hc.motivo_exoneracion, hc.total_cobrado, hc.metodo_pago,
                    hc.numero_comprobante,
                    c.fecha, c.hora, c.estado, m.id AS medico_cita_id,
                    p.*, sv.peso_kg, sv.estatura_cm, sv.temperatura_c,
                    sv.presion_arterial, sv.frecuencia_cardiaca,
                    sv.frecuencia_respiratoria, sv.observaciones AS observaciones_vitales,
                    sv.fecha_registro AS fecha_signos,
                    seguimiento.fecha AS fecha_seguimiento,
                    seguimiento.estado AS estado_seguimiento
             FROM historial_clinico hc
             JOIN citas c ON c.id = hc.cita_id AND c.paciente_id = hc.paciente_id
             JOIN medicos m ON m.id = c.medico_id
             JOIN pacientes p ON p.id = hc.paciente_id
             LEFT JOIN signos_vitales sv ON sv.cita_id = c.id
             LEFT JOIN citas seguimiento ON seguimiento.id = hc.cita_seguimiento_id
                   AND seguimiento.paciente_id = hc.paciente_id
                   AND seguimiento.medico_id = c.medico_id
                   AND seguimiento.motivo = 'Cita de seguimiento'
             WHERE hc.id = ? AND hc.cita_id = ?
                   AND hc.medico_id = ? AND m.usuario_id = ? AND c.estado = 'Atendida'"
        );
        $stmt->execute([$historialId, $citaId, $userId, $userId]);
        $paciente = $stmt->fetch();
        if (!$paciente) {
            http_response_code(404);
            throw new RuntimeException('La consulta no existe, no pertenece a este médico o no está finalizada.');
        }

        $motivoConsulta = $this->extraerMotivo($paciente['observaciones']);
        $stmt = $db->prepare(
            "SELECT oa.id, oa.inventario_id, oa.cantidad, oa.indicaciones, oa.estado,
                    i.nombre, i.categoria, i.unidad_medida, i.stock
             FROM ordenes_aplicacion oa
             JOIN inventario i ON i.id = oa.inventario_id
             WHERE oa.historial_id = ? ORDER BY oa.id"
        );
        $stmt->execute([$historialId]);
        $ordenesExistentes = $stmt->fetchAll();
        $productosIniciales = [];
        $ordenesAplicadas = [];
        foreach ($ordenesExistentes as $orden) {
            if (in_array($orden['estado'], ['Aplicada', 'Despachado'], true)) {
                $ordenesAplicadas[] = $orden;
                continue;
            }
            $productosIniciales[] = [
                'id' => (int)$orden['inventario_id'],
                'nombre' => $orden['nombre'],
                'categoria' => $orden['categoria'],
                'unidad_medida' => $orden['unidad_medida'],
                'stock' => (float)$orden['stock'],
                'cantidad' => (string)$orden['cantidad'],
                'indicaciones' => (string)($orden['indicaciones'] ?? ''),
                'existente' => true,
            ];
        }

        $stmt = $db->prepare("SELECT medicamento FROM recetas WHERE historial_id = ? ORDER BY id");
        $stmt->execute([$historialId]);
        $recetas = [];
        foreach ($stmt->fetchAll() as $receta) {
            if (!$this->esRecetaGeneradaParaAplicacion($receta['medicamento'], $ordenesExistentes)) {
                $recetas[] = $receta['medicamento'];
            }
        }
        $recetaTexto = implode("\n", $recetas);
        $proximaCita = $paciente['estado_seguimiento'] === 'Pendiente'
            ? ($paciente['fecha_seguimiento'] ?? '')
            : '';
        if ($proximaCita === '' && empty($paciente['cita_seguimiento_id'])) {
            $buscarSeguimiento = $db->prepare(
                "SELECT c.fecha
                 FROM citas c
                 WHERE c.paciente_id = ? AND c.medico_id = ? AND c.estado = 'Pendiente'
                       AND c.motivo = 'Cita de seguimiento' AND c.created_at >= ?
                       AND c.created_at <= DATE_ADD(?, INTERVAL 1 MINUTE)
                       AND NOT EXISTS (
                           SELECT 1 FROM historial_clinico hc2
                           WHERE hc2.cita_seguimiento_id = c.id
                       )
                 ORDER BY ABS(TIMESTAMPDIFF(SECOND, c.created_at, ?)), c.id
                 LIMIT 1"
            );
            $buscarSeguimiento->execute([
                $paciente['paciente_id'], $paciente['medico_cita_id'],
                $paciente['fecha_consulta'], $paciente['fecha_consulta'],
                $paciente['fecha_consulta']
            ]);
            $proximaCita = $buscarSeguimiento->fetchColumn() ?: '';
        }

        require __DIR__ . '/../views/medico/consulta.php';
    }

    public function buscarInventario() {
        Security::checkRole(['Medico']);
        header('Content-Type: application/json; charset=utf-8');

        $termino = $_GET['q'] ?? '';
        if (!is_string($termino)) {
            http_response_code(400);
            echo json_encode(['error' => 'La búsqueda no es válida.'], JSON_UNESCAPED_UNICODE);
            return;
        }

        $termino = trim($termino);
        if (strlen($termino) < 2) {
            echo json_encode([], JSON_UNESCAPED_UNICODE);
            return;
        }
        if (strlen($termino) > 100) {
            http_response_code(400);
            echo json_encode(['error' => 'La búsqueda no debe superar 100 caracteres.'], JSON_UNESCAPED_UNICODE);
            return;
        }

        try {
            $stmt = $this->db()->prepare(
                "SELECT id, nombre, categoria, unidad_medida, stock
                 FROM inventario
                 WHERE activo = 1
                       AND (nombre LIKE ? OR categoria LIKE ?)
                 ORDER BY CASE WHEN stock > 0 THEN 0 ELSE 1 END, nombre
                 LIMIT 20"
            );
            $patron = '%' . $termino . '%';
            $stmt->execute([$patron, $patron]);
            echo json_encode($stmt->fetchAll(), JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
        } catch (PDOException $e) {
            error_log('VitaSalud inventory search failure: ' . $e->getMessage());
            http_response_code(500);
            echo json_encode(['error' => 'No fue posible buscar productos. Intente de nuevo.'], JSON_UNESCAPED_UNICODE);
        }
    }

    public function guardar() {
        $this->guardarConsulta(false);
    }

    public function guardarEdicion() {
        $this->guardarConsulta(true);
    }

    private function guardarConsulta($modoEdicion) {
        Security::checkRole(['Medico']);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' ||
            !Security::validateCSRFToken($_POST['csrf_token'] ?? '')) {
            http_response_code(400);
            throw new RuntimeException('Solicitud no válida o token de seguridad vencido.');
        }

        $citaId = filter_var($_POST['cita_id'] ?? null, FILTER_VALIDATE_INT);
        $leerCampoClinico = static function ($nombre) {
            $valor = $_POST[$nombre] ?? '';
            if (!is_string($valor)) {
                throw new InvalidArgumentException('Los campos clínicos enviados no son válidos.');
            }
            $valor = trim($valor);
            $longitud = function_exists('mb_strlen')
                ? mb_strlen($valor, 'UTF-8')
                : preg_match_all('/./us', $valor);
            if ($longitud === false || $longitud > 4000) {
                throw new InvalidArgumentException('Los campos clínicos no deben superar 4000 caracteres.');
            }
            return $valor;
        };
        $motivo = trim($_POST['motivo_consulta'] ?? '');
        $historiaEnfermedad = $leerCampoClinico('historia_enfermedad');
        $examenFisico = $leerCampoClinico('examen_fisico');
        $alergiasAntecedentes = $leerCampoClinico('alergias_antecedentes');
        $diagnostico = trim($_POST['diagnostico'] ?? '');
        $ordenesLaboratorio = $leerCampoClinico('ordenes_laboratorio');
        $tratamiento = trim($_POST['tratamiento'] ?? '');
        $recetaTexto = trim($_POST['receta'] ?? '');
        $indicaciones = trim($_POST['indicaciones_med'] ?? '');
        $proximaCita = trim($_POST['proxima_cita'] ?? '');
        $tipoCobroPermitido = ['Pago normal', 'Descuento', 'Cortesía', 'Control sin costo', 'Convenio'];
        $metodosPermitidos = ['Efectivo', 'Transferencia', 'Tarjeta', 'No aplica'];
        $tipoCobro = trim($_POST['tipo_cobro'] ?? 'Pago normal');
        $metodoPago = trim($_POST['metodo_pago'] ?? 'Efectivo');
        $motivoExoneracion = trim($_POST['motivo_exoneracion'] ?? '');
        $numeroComprobante = trim($_POST['numero_comprobante'] ?? '');
        $montoRegular = filter_var($_POST['monto_regular'] ?? 0, FILTER_VALIDATE_FLOAT);
        $descuentoMonto = filter_var($_POST['descuento_monto'] ?? 0, FILTER_VALIDATE_FLOAT);
        $totalCobrado = filter_var($_POST['total_cobrado'] ?? 0, FILTER_VALIDATE_FLOAT);
        $userId = (int)($_SESSION['usuario_id'] ?? $_SESSION['user_id'] ?? 0);
        $historialId = $modoEdicion
            ? filter_var($_POST['historial_id'] ?? null, FILTER_VALIDATE_INT)
            : null;

        if (!$citaId || $motivo === '' || $diagnostico === '') {
            throw new InvalidArgumentException('La cita, el motivo y el diagnóstico son obligatorios.');
        }
        if (!in_array($tipoCobro, $tipoCobroPermitido, true)) {
            throw new InvalidArgumentException('El tipo de cobro seleccionado no es válido.');
        }
        if (!in_array($metodoPago, $metodosPermitidos, true)) {
            throw new InvalidArgumentException('El método de pago seleccionado no es válido.');
        }
        if ($montoRegular === false || $montoRegular < 0 ||
            $descuentoMonto === false || $descuentoMonto < 0 ||
            $totalCobrado === false || $totalCobrado < 0) {
            throw new InvalidArgumentException('Los montos de cobro no pueden ser negativos.');
        }
        if (in_array($tipoCobro, ['Cortesía', 'Control sin costo'], true)) {
            $montoRegular = (float)$montoRegular;
            $descuentoMonto = 0.0;
            $totalCobrado = 0.0;
            $metodoPago = 'No aplica';
            if ($motivoExoneracion === '') {
                throw new InvalidArgumentException('Debe indicar el motivo de la cortesía o exoneración.');
            }
        } elseif ($tipoCobro === 'Descuento') {
            $totalCobrado = max(0.0, (float)$montoRegular - (float)$descuentoMonto);
            if ($motivoExoneracion === '') {
                throw new InvalidArgumentException('Debe indicar el motivo del descuento.');
            }
        } elseif ($tipoCobro === 'Pago normal') {
            $descuentoMonto = 0.0;
            $totalCobrado = (float)$montoRegular;
        } elseif ($tipoCobro === 'Convenio') {
            $totalCobrado = (float)$montoRegular - (float)$descuentoMonto;
            if ($totalCobrado < 0) {
                $totalCobrado = 0.0;
            }
        }
        $longitudMotivo = function_exists('mb_strlen')
            ? mb_strlen($motivoExoneracion, 'UTF-8')
            : strlen($motivoExoneracion);
        $longitudComprobante = function_exists('mb_strlen')
            ? mb_strlen($numeroComprobante, 'UTF-8')
            : strlen($numeroComprobante);
        if ($longitudMotivo > 255) {
            throw new InvalidArgumentException('El motivo de exoneración no debe superar 255 caracteres.');
        }
        if ($longitudComprobante > 100) {
            throw new InvalidArgumentException('El número de comprobante no debe superar 100 caracteres.');
        }
        if ($modoEdicion && (!$historialId || $historialId < 1)) {
            throw new InvalidArgumentException('El registro de consulta indicado no es válido.');
        }
        if ($proximaCita !== '') {
            $fecha = DateTime::createFromFormat('Y-m-d', $proximaCita);
            if (!$fecha || $fecha->format('Y-m-d') !== $proximaCita ||
                (!$modoEdicion && $proximaCita < date('Y-m-d'))) {
                throw new InvalidArgumentException('La fecha de próxima cita debe ser válida y no anterior a hoy.');
            }
        }

        $cantidades = $_POST['cantidad'] ?? [];
        $productoIds = $_POST['producto_id'] ?? [];
        if (!is_array($cantidades) || !is_array($productoIds)) {
            throw new InvalidArgumentException('La selección de productos no es válida.');
        }
        $ordenes = [];
        foreach ($productoIds as $productoId) {
            $productoId = filter_var($productoId, FILTER_VALIDATE_INT);
            $cantidad = filter_var($cantidades[$productoId] ?? null, FILTER_VALIDATE_FLOAT);
            if ($productoId === false || $productoId < 0 || $cantidad === false || $cantidad <= 0) {
                throw new InvalidArgumentException('Cada producto seleccionado debe tener una cantidad mayor que cero.');
            }
            $ordenes[$productoId] = $cantidad;
        }

        $db = $this->db();
        $db->beginTransaction();
        try {
            if ($modoEdicion) {
                $this->actualizarConsultaExistente(
                    $db, $historialId, $citaId, $userId, $motivo, $diagnostico,
                    $historiaEnfermedad, $examenFisico, $alergiasAntecedentes,
                    $ordenesLaboratorio, $tratamiento, $recetaTexto, $indicaciones,
                    $proximaCita, $ordenes,
                    $tipoCobro, $montoRegular, $descuentoMonto, $motivoExoneracion,
                    $totalCobrado, $metodoPago, $numeroComprobante
                );
            } else {
                $this->crearConsulta(
                    $db, $citaId, $userId, $motivo, $diagnostico, $tratamiento,
                    $historiaEnfermedad, $examenFisico, $alergiasAntecedentes,
                    $ordenesLaboratorio, $recetaTexto, $indicaciones, $proximaCita, $ordenes,
                    $tipoCobro, $montoRegular, $descuentoMonto, $motivoExoneracion,
                    $totalCobrado, $metodoPago, $numeroComprobante
                );
            }

            $db->commit();
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }

        if ($modoEdicion) {
            $returnTo = Security::contextReturnTo('index.php?action=consultas_atendidas');
            header('Location: ' . Security::addQueryParams($returnTo, ['updated' => '1']));
        } else {
            header('Location: index.php?action=imprimir_consulta&cita_id=' . $citaId . '&saved=1');
        }
        exit();
    }

    private function crearConsulta($db, $citaId, $userId, $motivo, $diagnostico, $tratamiento, $historiaEnfermedad, $examenFisico, $alergiasAntecedentes, $ordenesLaboratorio, $recetaTexto, $indicaciones, $proximaCita, $ordenes, $tipoCobro, $montoRegular, $descuentoMonto, $motivoExoneracion, $totalCobrado, $metodoPago, $numeroComprobante) {
        $stmtCita = $db->prepare(
            "SELECT c.paciente_id, c.estado, m.usuario_id
             FROM citas c JOIN medicos m ON m.id = c.medico_id
             WHERE c.id = ? FOR UPDATE"
        );
        $stmtCita->execute([$citaId]);
        $cita = $stmtCita->fetch();
        if (!$cita || (int)$cita['usuario_id'] !== $userId ||
            !in_array($cita['estado'], ['En espera', 'En consulta'], true)) {
            throw new RuntimeException('La cita no está disponible para este médico.');
        }

        $historial = $db->prepare(
            "INSERT INTO historial_clinico
                (paciente_id, medico_id, cita_id, diagnostico, tratamiento, observaciones,
                 historia_enfermedad, examen_fisico, ordenes_laboratorio,
                 tipo_cobro, monto_regular, descuento_monto, motivo_exoneracion,
                 total_cobrado, metodo_pago, numero_comprobante)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $historial->execute([
            $cita['paciente_id'], $userId, $citaId, $diagnostico,
            $tratamiento, 'Motivo de consulta: ' . $motivo,
            $historiaEnfermedad !== '' ? $historiaEnfermedad : null,
            $examenFisico !== '' ? $examenFisico : null,
            $ordenesLaboratorio !== '' ? $ordenesLaboratorio : null,
            $tipoCobro, number_format((float)$montoRegular, 2, '.', ''),
            number_format((float)$descuentoMonto, 2, '.', ''),
            $motivoExoneracion !== '' ? $motivoExoneracion : null,
            number_format((float)$totalCobrado, 2, '.', ''),
            $metodoPago, $numeroComprobante !== '' ? $numeroComprobante : null,
        ]);
        $historialId = (int)$db->lastInsertId();

        $this->actualizarAlergiasPaciente($db, $cita['paciente_id'], $alergiasAntecedentes);
        $this->guardarRecetaExterna($db, $historialId, $recetaTexto);
        $this->registrarOrdenesNuevas($db, $historialId, $ordenes, $indicaciones);

        $cerrarCita = $db->prepare("UPDATE citas SET estado = 'Atendida' WHERE id = ?");
        $cerrarCita->execute([$citaId]);

        if ($proximaCita !== '') {
            $crearCita = $db->prepare(
                "INSERT INTO citas (paciente_id, medico_id, fecha, hora, estado, tipo_ingreso, motivo)
                 SELECT ?, id, ?, '00:00:00', 'Pendiente', 'Citado', 'Cita de seguimiento'
                 FROM medicos WHERE usuario_id = ?"
            );
            $crearCita->execute([$cita['paciente_id'], $proximaCita, $userId]);
            if ($crearCita->rowCount() !== 1) {
                throw new RuntimeException('No fue posible programar la próxima cita.');
            }
            $this->vincularCitaSeguimiento($db, $historialId, (int)$db->lastInsertId());
        }

        return $historialId;
    }

    private function actualizarConsultaExistente($db, $historialId, $citaId, $userId, $motivo, $diagnostico, $historiaEnfermedad, $examenFisico, $alergiasAntecedentes, $ordenesLaboratorio, $tratamiento, $recetaTexto, $indicaciones, $proximaCita, $ordenes, $tipoCobro, $montoRegular, $descuentoMonto, $motivoExoneracion, $totalCobrado, $metodoPago, $numeroComprobante) {
        $stmt = $db->prepare(
            "SELECT hc.id, hc.paciente_id, hc.medico_id, hc.cita_id, hc.fecha_consulta,
                    hc.cita_seguimiento_id, hc.observaciones, c.estado, m.id AS medico_cita_id,
                    m.usuario_id
             FROM historial_clinico hc
             JOIN citas c ON c.id = hc.cita_id AND c.paciente_id = hc.paciente_id
             JOIN medicos m ON m.id = c.medico_id
             WHERE hc.id = ? AND hc.cita_id = ? FOR UPDATE"
        );
        $stmt->execute([$historialId, $citaId]);
        $consulta = $stmt->fetch();
        if (!$consulta || (int)$consulta['medico_id'] !== $userId ||
            (int)$consulta['usuario_id'] !== $userId || $consulta['estado'] !== 'Atendida') {
            throw new RuntimeException('La consulta no está finalizada o no pertenece a este médico.');
        }

        $stmtOrdenes = $db->prepare(
            "SELECT oa.id, oa.inventario_id, oa.cantidad, oa.indicaciones, oa.estado,
                    i.nombre
             FROM ordenes_aplicacion oa
             JOIN inventario i ON i.id = oa.inventario_id
             WHERE oa.historial_id = ? FOR UPDATE"
        );
        $stmtOrdenes->execute([$historialId]);
        $ordenesAnteriores = $stmtOrdenes->fetchAll();
        $indicacionesIniciales = '';
        foreach ($ordenesAnteriores as $ordenAnterior) {
            if ($ordenAnterior['estado'] === 'Pendiente') {
                $indicacionesIniciales = (string)($ordenAnterior['indicaciones'] ?? '');
                break;
            }
        }
        $indicacionesModificadas = $indicaciones !== $indicacionesIniciales;

        $actualizarHistorial = $db->prepare(
            "UPDATE historial_clinico
             SET diagnostico = ?, tratamiento = ?, observaciones = ?,
                 historia_enfermedad = ?, examen_fisico = ?, ordenes_laboratorio = ?,
                 tipo_cobro = ?, monto_regular = ?, descuento_monto = ?,
                 motivo_exoneracion = ?, total_cobrado = ?, metodo_pago = ?,
                 numero_comprobante = ?,
                 fecha_edicion = NOW()
             WHERE id = ? AND medico_id = ?"
        );
        $actualizarHistorial->execute([
            $diagnostico, $tratamiento,
            'Motivo de consulta: ' . $motivo . $this->extraerComplemento($consulta['observaciones']),
            $historiaEnfermedad !== '' ? $historiaEnfermedad : null,
            $examenFisico !== '' ? $examenFisico : null,
            $ordenesLaboratorio !== '' ? $ordenesLaboratorio : null,
            $tipoCobro, number_format((float)$montoRegular, 2, '.', ''),
            number_format((float)$descuentoMonto, 2, '.', ''),
            $motivoExoneracion !== '' ? $motivoExoneracion : null,
            number_format((float)$totalCobrado, 2, '.', ''),
            $metodoPago, $numeroComprobante !== '' ? $numeroComprobante : null,
            $historialId, $userId
        ]);

        $this->actualizarAlergiasPaciente($db, $consulta['paciente_id'], $alergiasAntecedentes);
        $this->reemplazarRecetaExterna($db, $historialId, $recetaTexto);
        $this->actualizarOrdenesPendientes(
            $db, $historialId, $ordenesAnteriores, $ordenes, $indicaciones, $indicacionesModificadas
        );
        $this->actualizarCitaSeguimiento($db, $consulta, $proximaCita);

        return $historialId;
    }

    private function actualizarAlergiasPaciente($db, $pacienteId, $alergiasAntecedentes) {
        $stmt = $db->prepare("UPDATE pacientes SET alergias_antecedentes = ? WHERE id = ?");
        $stmt->execute([
            $alergiasAntecedentes !== '' ? $alergiasAntecedentes : null,
            $pacienteId,
        ]);
    }

    private function registrarOrdenesNuevas($db, $historialId, $ordenes, $indicaciones) {
        if (!$ordenes) {
            return;
        }

        $validarProducto = $db->prepare(
            "SELECT id, nombre, stock FROM inventario WHERE id = ? AND activo = 1 FOR UPDATE"
        );
        $pendienteProducto = $db->prepare(
            "SELECT COALESCE(SUM(cantidad), 0) FROM ordenes_aplicacion
             WHERE inventario_id = ? AND estado = 'Pendiente'"
        );
        $stmtOrden = $db->prepare(
            "INSERT INTO ordenes_aplicacion (historial_id, inventario_id, cantidad, indicaciones)
             VALUES (?, ?, ?, ?)"
        );
        foreach ($ordenes as $productoId => $cantidad) {
            $validarProducto->execute([$productoId]);
            $producto = $validarProducto->fetch();
            if (!$producto) {
                throw new RuntimeException('Uno de los productos seleccionados ya no está disponible.');
            }
            $pendienteProducto->execute([$productoId]);
            $reservado = (float)$pendienteProducto->fetchColumn();
            if ((float)$producto['stock'] - $reservado < (float)$cantidad) {
                throw new RuntimeException('No hay existencias disponibles suficientes para ' . $producto['nombre'] . '.');
            }
            $stmtOrden->execute([$historialId, $productoId, $cantidad, $indicaciones ?: null]);
        }
    }

    private function actualizarOrdenesPendientes($db, $historialId, $ordenesAnteriores, $ordenes, $indicaciones, $indicacionesModificadas) {
        $pendientesPorProducto = [];
        foreach ($ordenesAnteriores as $orden) {
            if ($orden['estado'] === 'Pendiente') {
                $pendientesPorProducto[$orden['inventario_id']][] = $orden;
            }
        }

        $obtenerProducto = $db->prepare("SELECT id, nombre, stock, activo FROM inventario WHERE id = ? FOR UPDATE");
        $reservasExternas = $db->prepare(
            "SELECT COALESCE(SUM(cantidad), 0) FROM ordenes_aplicacion
             WHERE inventario_id = ? AND estado = 'Pendiente' AND historial_id <> ?"
        );
        $insertarOrden = $db->prepare(
            "INSERT INTO ordenes_aplicacion (historial_id, inventario_id, cantidad, indicaciones)
             VALUES (?, ?, ?, ?)"
        );
        $actualizarOrden = $db->prepare(
            "UPDATE ordenes_aplicacion SET cantidad = ?, indicaciones = ?
             WHERE id = ? AND estado = 'Pendiente'"
        );
        $eliminarOrden = $db->prepare("DELETE FROM ordenes_aplicacion WHERE id = ? AND estado = 'Pendiente'");
        foreach ($ordenes as $productoId => $cantidad) {
            $obtenerProducto->execute([$productoId]);
            $producto = $obtenerProducto->fetch();
            if (!$producto) {
                throw new RuntimeException('Uno de los productos seleccionados ya no está disponible.');
            }

            $existentes = $pendientesPorProducto[$productoId] ?? [];
            $ordenExistente = $existentes ? array_shift($existentes) : null;
            if (!$producto['activo'] && !$ordenExistente) {
                throw new RuntimeException('No se puede agregar un producto inactivo a una nueva aplicación.');
            }

            if ($ordenExistente) {
                $cantidadAnterior = (float)$ordenExistente['cantidad'];
                $indicacionOrden = $indicacionesModificadas
                    ? ($indicaciones ?: null)
                    : ($ordenExistente['indicaciones'] ?? null);
                if (abs($cantidadAnterior - (float)$cantidad) > 0.00001) {
                    $reservasExternas->execute([$productoId, $historialId]);
                    $reservado = (float)$reservasExternas->fetchColumn();
                    if ((float)$producto['stock'] - $reservado < (float)$cantidad) {
                        throw new RuntimeException('No hay existencias disponibles suficientes para ' . $producto['nombre'] . '.');
                    }
                    $actualizarOrden->execute([$cantidad, $indicacionOrden, $ordenExistente['id']]);
                } elseif ($indicacionesModificadas) {
                    $actualizarOrden->execute([$cantidad, $indicacionOrden, $ordenExistente['id']]);
                }
                foreach ($existentes as $duplicada) {
                    $eliminarOrden->execute([$duplicada['id']]);
                }
            } else {
                $reservasExternas->execute([$productoId, $historialId]);
                $reservado = (float)$reservasExternas->fetchColumn();
                if ((float)$producto['stock'] - $reservado < (float)$cantidad) {
                    throw new RuntimeException('No hay existencias disponibles suficientes para ' . $producto['nombre'] . '.');
                }
                $insertarOrden->execute([$historialId, $productoId, $cantidad, $indicaciones ?: null]);
            }
        }

        foreach ($pendientesPorProducto as $productoId => $existentes) {
            if (isset($ordenes[$productoId])) {
                continue;
            }
            foreach ($existentes as $orden) {
                $eliminarOrden->execute([$orden['id']]);
            }
        }
    }

    private function guardarRecetaExterna($db, $historialId, $recetaTexto) {
        if ($recetaTexto !== '') {
            $stmt = $db->prepare("INSERT INTO recetas (historial_id, medicamento) VALUES (?, ?)");
            $stmt->execute([$historialId, $recetaTexto]);
        }
    }

    private function reemplazarRecetaExterna($db, $historialId, $recetaTexto) {
        $db->prepare("DELETE FROM recetas WHERE historial_id = ?")->execute([$historialId]);
        if ($recetaTexto !== '') {
            $stmt = $db->prepare("INSERT INTO recetas (historial_id, medicamento) VALUES (?, ?)");
            $stmt->execute([$historialId, $recetaTexto]);
        }
    }

    private function actualizarCitaSeguimiento($db, $consulta, $proximaCita) {
        $citaSeguimientoId = $consulta['cita_seguimiento_id'] ?? null;
        $citaSeguimiento = null;
        if (!$citaSeguimientoId) {
            $buscar = $db->prepare(
                "SELECT c.id
                 FROM citas c
                 WHERE c.paciente_id = ? AND c.medico_id = ? AND c.motivo = 'Cita de seguimiento'
                       AND c.created_at >= ? AND c.estado = 'Pendiente'
                       AND c.created_at <= DATE_ADD(?, INTERVAL 1 MINUTE)
                       AND NOT EXISTS (
                           SELECT 1 FROM historial_clinico hc2
                           WHERE hc2.cita_seguimiento_id = c.id
                       )
                 ORDER BY ABS(TIMESTAMPDIFF(SECOND, c.created_at, ?)), c.id
                 LIMIT 1 FOR UPDATE"
            );
            $buscar->execute([
                $consulta['paciente_id'], $consulta['medico_cita_id'],
                $consulta['fecha_consulta'], $consulta['fecha_consulta'],
                $consulta['fecha_consulta']
            ]);
            $citaSeguimientoId = $buscar->fetchColumn() ?: null;
        }

        if ($citaSeguimientoId) {
            $stmt = $db->prepare(
                "SELECT id, estado, fecha FROM citas
                 WHERE id = ? AND paciente_id = ? AND medico_id = ?
                       AND motivo = 'Cita de seguimiento' FOR UPDATE"
            );
            $stmt->execute([$citaSeguimientoId, $consulta['paciente_id'], $consulta['medico_cita_id']]);
            $citaSeguimiento = $stmt->fetch();
            if (!$citaSeguimiento) {
                $citaSeguimientoId = null;
            }
        }

        if ($proximaCita !== '' && $proximaCita < date('Y-m-d') &&
            (!$citaSeguimiento || $citaSeguimiento['estado'] !== 'Pendiente' ||
             $citaSeguimiento['fecha'] !== $proximaCita)) {
            throw new InvalidArgumentException('La nueva fecha de próxima cita no puede ser anterior a hoy.');
        }

        if ($proximaCita === '') {
            if ($citaSeguimiento && $citaSeguimiento['estado'] === 'Pendiente') {
                $db->prepare("UPDATE citas SET estado = 'Cancelada' WHERE id = ? AND estado = 'Pendiente'")
                    ->execute([$citaSeguimientoId]);
            }
            return;
        }

        if ($citaSeguimiento && $citaSeguimiento['estado'] === 'Pendiente') {
            $db->prepare("UPDATE citas SET fecha = ? WHERE id = ? AND estado = 'Pendiente'")
                ->execute([$proximaCita, $citaSeguimientoId]);
            $this->vincularCitaSeguimiento($db, $consulta['id'], $citaSeguimientoId);
            return;
        }

        $crearCita = $db->prepare(
            "INSERT INTO citas (paciente_id, medico_id, fecha, hora, estado, tipo_ingreso, motivo)
             VALUES (?, ?, ?, '00:00:00', 'Pendiente', 'Citado', 'Cita de seguimiento')"
        );
        $crearCita->execute([$consulta['paciente_id'], $consulta['medico_cita_id'], $proximaCita]);
        $this->vincularCitaSeguimiento($db, $consulta['id'], (int)$db->lastInsertId());
    }

    private function vincularCitaSeguimiento($db, $historialId, $citaSeguimientoId) {
        $stmt = $db->prepare("UPDATE historial_clinico SET cita_seguimiento_id = ? WHERE id = ?");
        $stmt->execute([$citaSeguimientoId, $historialId]);
    }

    private function extraerMotivo($observaciones) {
        $observaciones = (string)$observaciones;
        if (strpos($observaciones, 'Motivo de consulta: ') === 0) {
            return substr($observaciones, strlen('Motivo de consulta: '));
        }
        if (strpos($observaciones, 'Motivo: ') === 0) {
            return trim(explode(' | Sintomas:', substr($observaciones, strlen('Motivo: ')), 2)[0]);
        }
        return $observaciones;
    }

    private function extraerComplemento($observaciones) {
        $observaciones = (string)$observaciones;
        if (preg_match('/^Motivo:\s*.*?(\s+\|\s+Sintomas:.*)$/us', $observaciones, $coincidencia) ||
            preg_match('/^Motivo de consulta:\s*.*?(\s+\|\s+Sintomas:.*)$/us', $observaciones, $coincidencia)) {
            return $coincidencia[1];
        }
        return '';
    }

    public function historial() {
        Security::checkRole(['Medico', 'Administrador']);
        $patientId = filter_input(INPUT_GET, 'paciente_id', FILTER_VALIDATE_INT);
        if (!$patientId) {
            throw new InvalidArgumentException('El expediente indicado no es válido.');
        }

        $db = $this->db();
        $stmt = $db->prepare("SELECT * FROM pacientes WHERE id = ?");
        $stmt->execute([$patientId]);
        $paciente = $stmt->fetch();
        if (!$paciente) {
            http_response_code(404);
            throw new RuntimeException('No se encontró el expediente del paciente.');
        }

        $stmt = $db->prepare(
            "SELECT hc.id, hc.cita_id, hc.medico_id, hc.diagnostico, hc.tratamiento,
                    hc.historia_enfermedad, hc.examen_fisico, hc.ordenes_laboratorio,
                    hc.observaciones, hc.fecha_consulta, c.estado AS cita_estado,
                    CONCAT(u.nombre, ' ', u.apellido) AS medico,
                    sv.peso_kg, sv.estatura_cm, sv.temperatura_c,
                    sv.presion_arterial, sv.frecuencia_cardiaca,
                    sv.frecuencia_respiratoria, sv.fecha_registro AS fecha_signos
             FROM historial_clinico hc
             JOIN usuarios u ON u.id = hc.medico_id
             JOIN citas c ON c.id = hc.cita_id
             LEFT JOIN signos_vitales sv ON sv.cita_id = hc.cita_id
             WHERE hc.paciente_id = ?
             ORDER BY hc.fecha_consulta DESC, hc.id DESC"
        );
        $stmt->execute([$patientId]);
        $consultas = $stmt->fetchAll();
        $usuarioIdActual = (int)($_SESSION['usuario_id'] ?? $_SESSION['user_id'] ?? 0);
        $esMedicoActual = in_array('Medico', $this->rolesActuales(), true);

        $recetas = [];
        $ordenes = [];
        if ($consultas) {
            $ids = array_column($consultas, 'id');
            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            $stmt = $db->prepare(
                "SELECT oa.historial_id, i.nombre, oa.cantidad, i.unidad_medida,
                        oa.indicaciones, oa.estado
                 FROM ordenes_aplicacion oa
                 JOIN inventario i ON i.id = oa.inventario_id
                 WHERE oa.historial_id IN ($placeholders) ORDER BY oa.id"
            );
            $stmt->execute($ids);
            foreach ($stmt->fetchAll() as $orden) {
                $ordenes[$orden['historial_id']][] = $orden;
            }
            $stmt = $db->prepare("SELECT historial_id, medicamento FROM recetas WHERE historial_id IN ($placeholders) ORDER BY id");
            $stmt->execute($ids);
            foreach ($stmt->fetchAll() as $receta) {
                if (!$this->esRecetaGeneradaParaAplicacion($receta['medicamento'], $ordenes[$receta['historial_id']] ?? [])) {
                    $recetas[$receta['historial_id']][] = $receta['medicamento'];
                }
            }
        }

        require __DIR__ . '/../views/medico/historial.php';
    }

    public function consultasAtendidasHoy() {
        Security::checkRole(['Medico']);
        $userId = (int)($_SESSION['usuario_id'] ?? $_SESSION['user_id'] ?? 0);
        $stmt = $this->db()->prepare(
            "SELECT hc.id AS historial_id, c.id AS cita_id, p.expediente,
                    p.nombres, p.apellidos,
                    DATE_FORMAT(hc.fecha_consulta, '%H:%i') AS hora_atencion,
                    hc.diagnostico
             FROM historial_clinico hc
             JOIN citas c ON c.id = hc.cita_id AND c.paciente_id = hc.paciente_id
             JOIN pacientes p ON p.id = hc.paciente_id
             WHERE hc.medico_id = ? AND c.estado = 'Atendida'
                   AND hc.fecha_consulta >= CURDATE()
                   AND hc.fecha_consulta < DATE_ADD(CURDATE(), INTERVAL 1 DAY)
             ORDER BY hc.fecha_consulta DESC, hc.id DESC"
        );
        $stmt->execute([$userId]);
        $consultasAtendidasHoy = $stmt->fetchAll();

        require __DIR__ . '/../views/medico/consultas_atendidas.php';
    }

    public function imprimir() {
        Security::checkRole(['Medico', 'Administrador']);
        $citaId = filter_input(INPUT_GET, 'cita_id', FILTER_VALIDATE_INT);
        if (!$citaId) {
            throw new InvalidArgumentException('La consulta indicada no es válida.');
        }
        $db = $this->db();
        $stmt = $db->prepare(
            "            SELECT hc.*, c.fecha, c.hora,
                    CASE WHEN seguimiento.estado = 'Pendiente' THEN seguimiento.fecha ELSE NULL END AS proxima_cita,
                    p.id AS paciente_id, p.expediente,
                    p.nombres, p.apellidos, p.fecha_nacimiento, p.sexo,
                    p.alergias_antecedentes,
                    u.nombre AS medico_nombre, u.apellido AS medico_apellido
             FROM historial_clinico hc
             JOIN citas c ON c.id = hc.cita_id
             LEFT JOIN citas seguimiento ON seguimiento.id = hc.cita_seguimiento_id
                   AND seguimiento.paciente_id = hc.paciente_id
                   AND seguimiento.medico_id = c.medico_id
                   AND seguimiento.motivo = 'Cita de seguimiento'
             JOIN pacientes p ON p.id = hc.paciente_id
             JOIN usuarios u ON u.id = hc.medico_id
             WHERE hc.cita_id = ?"
        );
        $stmt->execute([$citaId]);
        $consulta = $stmt->fetch();
        if (!$consulta) {
            http_response_code(404);
            throw new RuntimeException('No se encontró el resumen de la consulta.');
        }
        $consultaEditada = ($_GET['updated'] ?? '') === '1';
        $volverA = ($_GET['return_to'] ?? '') === 'consultas_atendidas'
            ? 'index.php?action=consultas_atendidas'
            : 'index.php';
        if (in_array('Medico', $this->rolesActuales(), true)) {
            $stmt = $db->prepare("SELECT 1 FROM citas c JOIN medicos m ON m.id = c.medico_id WHERE c.id = ? AND m.usuario_id = ?");
            $stmt->execute([$citaId, $_SESSION['usuario_id'] ?? $_SESSION['user_id']]);
            if (!$stmt->fetch()) {
                http_response_code(403);
                throw new RuntimeException('No tiene permiso para imprimir esta consulta.');
            }
        }

        $stmt = $db->prepare("SELECT * FROM signos_vitales WHERE cita_id = ?");
        $stmt->execute([$citaId]);
        $signos = $stmt->fetch();
        $stmt = $db->prepare(
            "SELECT i.nombre, i.unidad_medida, oa.cantidad, oa.indicaciones, oa.estado
             FROM ordenes_aplicacion oa JOIN inventario i ON i.id = oa.inventario_id
             WHERE oa.historial_id = ? ORDER BY oa.id"
        );
        $stmt->execute([$consulta['id']]);
        $ordenes = $stmt->fetchAll();
        $stmt = $db->prepare("SELECT medicamento FROM recetas WHERE historial_id = ? ORDER BY id");
        $stmt->execute([$consulta['id']]);
        $recetas = array_values(array_filter(
            $stmt->fetchAll(),
            function ($receta) use ($ordenes) {
                return !$this->esRecetaGeneradaParaAplicacion($receta['medicamento'], $ordenes);
            }
        ));
        require __DIR__ . '/../views/admin/consulta_imprimible.php';
    }

    private function esRecetaGeneradaParaAplicacion($medicamento, $ordenes) {
        foreach ($ordenes as $orden) {
            $patron = '/^' . preg_quote($orden['nombre'], '/') .
                ' — ([0-9]+(?:\.[0-9]+)?) unidad\(es\)(?:\. Indicaciones: (.*))?$/us';
            if (!preg_match($patron, $medicamento, $coincidencia) ||
                (float)$coincidencia[1] !== (float)$orden['cantidad']) {
                continue;
            }

            $indicacionesGeneradas = $coincidencia[2] ?? null;
            $indicacionesOrden = $orden['indicaciones'] ?? null;
            if ($indicacionesGeneradas === $indicacionesOrden) {
                return true;
            }
        }

        return false;
    }

    private function rolesActuales() {
        $role = $_SESSION['rol'] ?? $_SESSION['usuario_rol'] ?? null;
        $roles = [1 => 'Administrador', 2 => 'Enfermera', 3 => 'Medico'];
        return [is_numeric($role) ? ($roles[(int)$role] ?? '') : str_replace('é', 'e', (string)$role)];
    }
}
