<?php

class ReporteController {
    public function pacientesEstadisticas() {
        Security::checkRole(['Administrador']);
        $db = Database::getConnection();

        $hoy = new DateTimeImmutable('today');
        $inicioMes = $hoy->modify('first day of this month');
        $inicioMesSiguiente = $inicioMes->modify('first day of next month');
        $inicioGraficaMeses = $inicioMes->modify('-11 months');

        $totalPacientes = (int)$db->query("SELECT COUNT(*) FROM pacientes")->fetchColumn();

        $stmt = $db->prepare(
            "SELECT COUNT(DISTINCT paciente_id)
             FROM citas
             WHERE estado = 'Atendida' AND fecha = ?"
        );
        $stmt->execute([$hoy->format('Y-m-d')]);
        $atendidosHoy = (int)$stmt->fetchColumn();

        $stmt = $db->prepare(
            "SELECT COUNT(DISTINCT paciente_id)
             FROM citas
             WHERE estado = 'Atendida' AND fecha >= ? AND fecha < ?"
        );
        $stmt->execute([$inicioMes->format('Y-m-d'), $inicioMesSiguiente->format('Y-m-d')]);
        $atendidosMes = (int)$stmt->fetchColumn();

        $stmt = $db->prepare(
            "SELECT p.id, p.expediente, p.nombres, p.apellidos, COUNT(c.id) AS visitas
             FROM citas c
             INNER JOIN pacientes p ON p.id = c.paciente_id
             WHERE c.estado = 'Atendida' AND c.fecha >= ? AND c.fecha < ?
             GROUP BY p.id, p.expediente, p.nombres, p.apellidos
             ORDER BY visitas DESC, p.apellidos, p.nombres
             LIMIT 1"
        );
        $stmt->execute([$inicioMes->format('Y-m-d'), $inicioMesSiguiente->format('Y-m-d')]);
        $pacienteMasFrecuente = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;

        $stmt = $db->prepare(
            "SELECT DAY(fecha) AS dia, COUNT(DISTINCT paciente_id) AS total
             FROM citas
             WHERE estado = 'Atendida' AND fecha >= ? AND fecha < ?
             GROUP BY DAY(fecha)"
        );
        $stmt->execute([$inicioMes->format('Y-m-d'), $inicioMesSiguiente->format('Y-m-d')]);
        $atencionesPorDia = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $fila) {
            $atencionesPorDia[(int)$fila['dia']] = (int)$fila['total'];
        }

        $diasMes = (int)$inicioMes->format('t');
        $etiquetasDias = range(1, $diasMes);
        $datosDias = [];
        foreach ($etiquetasDias as $dia) {
            $datosDias[] = $atencionesPorDia[$dia] ?? 0;
        }

        $stmt = $db->prepare(
            "SELECT YEAR(fecha) AS anio, MONTH(fecha) AS mes,
                    COUNT(DISTINCT paciente_id) AS total
             FROM citas
             WHERE estado = 'Atendida' AND fecha >= ? AND fecha < ?
             GROUP BY YEAR(fecha), MONTH(fecha)"
        );
        $stmt->execute([$inicioGraficaMeses->format('Y-m-d'), $inicioMesSiguiente->format('Y-m-d')]);
        $atencionesMensuales = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $fila) {
            $atencionesMensuales[$fila['anio'] . '-' . $fila['mes']] = (int)$fila['total'];
        }

        $etiquetasMeses = [];
        $datosMeses = [];
        for ($mes = $inicioGraficaMeses; $mes < $inicioMesSiguiente; $mes = $mes->modify('first day of next month')) {
            $clave = $mes->format('Y-n');
            $etiquetasMeses[] = $mes->format('m/Y');
            $datosMeses[] = $atencionesMensuales[$clave] ?? 0;
        }

        require __DIR__ . '/../views/pacientes/estadisticas.php';
    }

    public function verDashboardReportes() {
        Security::checkRole(['Administrador']);
        $db = Database::getConnection();

        $atendidosTotal = (int)$db->query(
            "SELECT COUNT(DISTINCT paciente_id) FROM citas
             WHERE estado = 'Atendida' AND fecha = CURDATE()"
        )->fetchColumn();
        $atendidosHoy = $db->query(
            "SELECT CONCAT('Dr(a). ', u.nombre, ' ', u.apellido) AS medico,
                    COUNT(c.id) AS total
             FROM medicos m
             JOIN usuarios u ON u.id = m.usuario_id
             LEFT JOIN citas c ON c.medico_id = m.id
                AND c.estado = 'Atendida' AND c.fecha = CURDATE()
             WHERE u.activo = 1
             GROUP BY m.id, u.nombre, u.apellido
             ORDER BY total DESC, medico"
        )->fetchAll();
        $productosBajos = $db->query(
            "SELECT id, nombre, categoria, stock, stock_minimo, unidad_medida
             FROM inventario
             WHERE activo = 1 AND stock <= stock_minimo
             ORDER BY stock ASC, nombre"
        )->fetchAll();
        $pacientesRecientes = $db->query(
            "SELECT id, expediente, nombres, apellidos
             FROM pacientes ORDER BY id DESC LIMIT 50"
        )->fetchAll();

        require __DIR__ . '/../views/admin/reportes.php';
    }

    public function reporteCobros() {
        Security::checkRole(['Administrador']);
        $db = Database::getConnection();

        $fechaInicio = trim($_GET['fecha_inicio'] ?? date('Y-m-01'));
        $fechaFin = trim($_GET['fecha_fin'] ?? date('Y-m-d'));
        $validarFecha = static function ($fecha) {
            $valor = DateTime::createFromFormat('Y-m-d', $fecha);
            return $valor && $valor->format('Y-m-d') === $fecha;
        };
        if (!$validarFecha($fechaInicio) || !$validarFecha($fechaFin) || $fechaInicio > $fechaFin) {
            throw new InvalidArgumentException('El rango de fechas no es válido.');
        }

        $stmt = $db->prepare(
            "SELECT hc.id, hc.tipo_cobro, hc.monto_regular, hc.descuento_monto,
                    hc.motivo_exoneracion, hc.total_cobrado, hc.metodo_pago,
                    hc.numero_comprobante, hc.fecha_consulta,
                    p.expediente, p.nombres, p.apellidos,
                    CONCAT(u.nombre, ' ', u.apellido) AS medico
             FROM historial_clinico hc
             JOIN pacientes p ON p.id = hc.paciente_id
             JOIN usuarios u ON u.id = hc.medico_id
             WHERE hc.fecha_consulta >= ? AND hc.fecha_consulta < DATE_ADD(?, INTERVAL 1 DAY)
             ORDER BY hc.fecha_consulta DESC, hc.id DESC"
        );
        $stmt->execute([$fechaInicio, $fechaFin]);
        $detalleCobros = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $totalConsultas = count($detalleCobros);
        $consultasNormal = 0;
        $subtotalNormal = 0.0;
        $consultasDescuento = 0;
        $totalDescontado = 0.0;
        $cortesiasControles = 0;
        $totalRealCaja = 0.0;
        foreach ($detalleCobros as $fila) {
            $tipo = $fila['tipo_cobro'] ?: 'Pago normal';
            $total = (float)$fila['total_cobrado'];
            $descuento = (float)$fila['descuento_monto'];
            $totalRealCaja += $total;
            if ($tipo === 'Pago normal') {
                $consultasNormal++;
                $subtotalNormal += $total;
            } elseif ($tipo === 'Descuento') {
                $consultasDescuento++;
                $totalDescontado += $descuento;
            } elseif (in_array($tipo, ['Cortesía', 'Control sin costo'], true)) {
                $cortesiasControles++;
            }
        }

        if (isset($_GET['export']) && $_GET['export'] === 'csv') {
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="reporte_cobros_' . $fechaInicio . '_a_' . $fechaFin . '.csv"');
            echo "\xEF\xBB\xBF";
            $salida = fopen('php://output', 'w');
            fputcsv($salida, [
                'Expediente', 'Paciente', 'Fecha', 'Médico', 'Tipo de cobro',
                'Monto regular', 'Descuento', 'Total cobrado', 'Motivo',
                'Método de pago', 'N° Comprobante/DTE'
            ]);
            foreach ($detalleCobros as $fila) {
                fputcsv($salida, [
                    $fila['expediente'],
                    trim($fila['nombres'] . ' ' . $fila['apellidos']),
                    date('Y-m-d H:i', strtotime($fila['fecha_consulta'])),
                    $fila['medico'],
                    $fila['tipo_cobro'] ?: 'Pago normal',
                    number_format((float)$fila['monto_regular'], 2, '.', ''),
                    number_format((float)$fila['descuento_monto'], 2, '.', ''),
                    number_format((float)$fila['total_cobrado'], 2, '.', ''),
                    $fila['motivo_exoneracion'] ?: '',
                    $fila['metodo_pago'] ?: '',
                    $fila['numero_comprobante'] ?: '',
                ]);
            }
            fclose($salida);
            exit();
        }

        $vistaImprimible = isset($_GET['imprimir']) && $_GET['imprimir'] === '1';
        require __DIR__ . '/../views/admin/reporte_cobros.php';
    }
}
