<?php

class InventarioController {
    private function db() {
        return Database::getConnection();
    }

    public function index() {
        Security::checkRole(['Administrador', 'Enfermera', 'Recepcion']);
        $db = $this->db();
        $seccionSolicitada = $_GET['seccion'] ?? 'menu';
        $vistaIngresos = is_string($seccionSolicitada) && $seccionSolicitada === 'entrada';
        $productos = $db->query(
            "SELECT id, nombre, descripcion, categoria, unidad_medida, stock, stock_minimo
             FROM inventario WHERE activo = 1 ORDER BY nombre"
        )->fetchAll();
        $pendientes = $db->query(
            "SELECT oa.id, oa.cantidad, oa.indicaciones, oa.creado_en,
                    i.nombre AS producto, i.unidad_medida, p.nombres, p.apellidos,
                    p.expediente, hc.cita_id, hc.fecha_consulta,
                    CONCAT(u.nombre, ' ', u.apellido) AS medico
             FROM ordenes_aplicacion oa
             JOIN inventario i ON i.id = oa.inventario_id
             JOIN historial_clinico hc ON hc.id = oa.historial_id
             JOIN pacientes p ON p.id = hc.paciente_id
             JOIN usuarios u ON u.id = hc.medico_id
             WHERE oa.estado = 'Pendiente'
             ORDER BY oa.creado_en, oa.id"
        )->fetchAll();
        $entradas = $db->query(
            "SELECT ei.id, ei.numero_factura, ei.proveedor, ei.comentario, ei.created_at,
                    CONCAT_WS(' ', u.nombre, u.apellido) AS registrado_por
             FROM entradas_inventario ei
             LEFT JOIN usuarios u ON u.id = ei.registrado_por
             ORDER BY ei.id DESC
             LIMIT 10"
        )->fetchAll();
        if ($entradas) {
            $indicesPorEntrada = [];
            foreach ($entradas as $indice => $entrada) {
                $entradas[$indice]['productos'] = [];
                $indicesPorEntrada[(int)$entrada['id']] = $indice;
            }
            $placeholders = implode(',', array_fill(0, count($indicesPorEntrada), '?'));
            $detalle = $db->prepare(
                "SELECT entrada_id, producto_nombre, unidad_medida, cantidad
                 FROM detalle_entradas_inventario
                 WHERE entrada_id IN ($placeholders)
                 ORDER BY id"
            );
            $detalle->execute(array_keys($indicesPorEntrada));
            foreach ($detalle->fetchAll() as $productoEntrada) {
                $indice = $indicesPorEntrada[(int)$productoEntrada['entrada_id']];
                $entradas[$indice]['productos'][] = $productoEntrada;
            }
        }

        $idsEntradas = [];
        $entradaSeleccionada = null;
        $productosEntradaSeleccionada = [];
        $indiceEntradaSeleccionada = null;
        $proximoNumeroIngreso = null;
        if ($vistaIngresos) {
            $idsEntradas = array_map(
                'intval',
                $db->query("SELECT id FROM entradas_inventario ORDER BY id")->fetchAll(PDO::FETCH_COLUMN)
            );
            $proximoNumeroIngreso = $db->query(
                "SELECT AUTO_INCREMENT
                 FROM information_schema.TABLES
                 WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'entradas_inventario'"
            )->fetchColumn();
            if ($proximoNumeroIngreso === false || $proximoNumeroIngreso === null) {
                throw new RuntimeException('No se pudo determinar el número del próximo ingreso.');
            }
            $entradaIdSolicitada = $_GET['entrada_id'] ?? null;
            if ($entradaIdSolicitada !== null) {
                $entradaId = is_string($entradaIdSolicitada) || is_int($entradaIdSolicitada)
                    ? filter_var($entradaIdSolicitada, FILTER_VALIDATE_INT)
                    : false;
                if ($entradaId === false || $entradaId < 1) {
                    throw new InvalidArgumentException('El ingreso indicado no es válido.');
                }
                $indiceEntradaSeleccionada = array_search((int)$entradaId, $idsEntradas, true);
                if ($indiceEntradaSeleccionada === false) {
                    http_response_code(404);
                    throw new RuntimeException('No se encontró el ingreso de productos solicitado.');
                }

                $entradaStmt = $db->prepare(
                    "SELECT ei.id, ei.numero_factura, ei.proveedor, ei.comentario, ei.created_at,
                            CONCAT_WS(' ', u.nombre, u.apellido) AS registrado_por
                     FROM entradas_inventario ei
                     LEFT JOIN usuarios u ON u.id = ei.registrado_por
                     WHERE ei.id = ?"
                );
                $entradaStmt->execute([$entradaId]);
                $entradaSeleccionada = $entradaStmt->fetch();
                $detalleStmt = $db->prepare(
                    "SELECT producto_nombre, unidad_medida, cantidad
                     FROM detalle_entradas_inventario
                     WHERE entrada_id = ?
                     ORDER BY id"
                );
                $detalleStmt->execute([$entradaId]);
                $productosEntradaSeleccionada = $detalleStmt->fetchAll();
            }
        }

        require __DIR__ . '/../views/enfermera/inventario.php';
    }

    public function imprimirAplicacionesPendientes() {
        Security::checkRole(['Administrador', 'Enfermera', 'Recepcion']);
        $pacienteIdInput = $_GET['paciente_id'] ?? null;
        $pacienteId = is_string($pacienteIdInput) || is_int($pacienteIdInput)
            ? filter_var($pacienteIdInput, FILTER_VALIDATE_INT)
            : false;
        if (!$pacienteId || $pacienteId < 1) {
            throw new InvalidArgumentException('El paciente indicado no es válido.');
        }
        $historialIdInput = $_GET['historial_id'] ?? null;
        $historialId = is_string($historialIdInput) || is_int($historialIdInput)
            ? filter_var($historialIdInput, FILTER_VALIDATE_INT)
            : false;
        if (!$historialId || $historialId < 1) {
            throw new InvalidArgumentException('La consulta indicada no es válida.');
        }

        $db = $this->db();
        $stmt = $db->prepare(
            "SELECT p.id, p.expediente, p.nombres, p.apellidos
             FROM pacientes p
             WHERE p.id = ?"
        );
        $stmt->execute([$pacienteId]);
        $paciente = $stmt->fetch();
        if (!$paciente) {
            http_response_code(404);
            throw new RuntimeException('No se encontró el expediente del paciente.');
        }

        $stmt = $db->prepare(
            "SELECT oa.id, oa.cantidad, oa.indicaciones, oa.estado, oa.despachado_en,
                    i.nombre AS producto, i.unidad_medida,
                    CONCAT(u.nombre, ' ', u.apellido) AS medico,
                    hc.fecha_consulta
             FROM ordenes_aplicacion oa
             INNER JOIN inventario i ON i.id = oa.inventario_id
             INNER JOIN historial_clinico hc ON hc.id = oa.historial_id
             INNER JOIN usuarios u ON u.id = hc.medico_id
             WHERE hc.paciente_id = ? AND hc.id = ?
             ORDER BY oa.creado_en, oa.id"
        );
        $stmt->execute([$pacienteId, $historialId]);
        $ordenes = $stmt->fetchAll();
        if (!$ordenes) {
            http_response_code(404);
            throw new RuntimeException('El paciente no tiene solicitudes de aplicación para imprimir.');
        }

        require __DIR__ . '/../views/enfermera/aplicaciones_imprimible.php';
    }

    public function imprimirEntrada() {
        Security::checkRole(['Administrador', 'Enfermera', 'Recepcion']);
        $entradaIdInput = $_GET['id'] ?? null;
        $entradaId = is_string($entradaIdInput) || is_int($entradaIdInput)
            ? filter_var($entradaIdInput, FILTER_VALIDATE_INT)
            : false;
        if (!$entradaId || $entradaId < 1) {
            throw new InvalidArgumentException('La entrada indicada no es válida.');
        }

        $db = $this->db();
        $stmt = $db->prepare(
            "SELECT ei.id, ei.numero_factura, ei.proveedor, ei.comentario, ei.created_at,
                    CONCAT_WS(' ', u.nombre, u.apellido) AS registrado_por
             FROM entradas_inventario ei
             LEFT JOIN usuarios u ON u.id = ei.registrado_por
             WHERE ei.id = ?"
        );
        $stmt->execute([$entradaId]);
        $entrada = $stmt->fetch();
        if (!$entrada) {
            http_response_code(404);
            throw new RuntimeException('No se encontró la entrada de suministros solicitada.');
        }

        $stmt = $db->prepare(
            "SELECT producto_nombre, unidad_medida, cantidad
             FROM detalle_entradas_inventario
             WHERE entrada_id = ?
             ORDER BY id"
        );
        $stmt->execute([$entradaId]);
        $productosEntrada = $stmt->fetchAll();
        if (!$productosEntrada) {
            http_response_code(404);
            throw new RuntimeException('La entrada no tiene productos registrados.');
        }

        require __DIR__ . '/../views/enfermera/entrada_imprimible.php';
    }

    public function imprimirInventarioBajo() {
        Security::checkRole(['Administrador', 'Enfermera', 'Recepcion']);
        $productosBajoStock = $this->db()->query(
            "SELECT nombre, descripcion, categoria, unidad_medida, stock, stock_minimo
             FROM inventario
             WHERE activo = 1 AND stock <= stock_minimo
             ORDER BY (stock_minimo - stock) DESC, nombre"
        )->fetchAll();

        require __DIR__ . '/../views/enfermera/inventario_bajo_imprimible.php';
    }

    public function guardarProducto() {
        Security::checkRole(['Administrador']);
        $this->validarPost();

        if (isset($_POST['id']) && $_POST['id'] !== '') {
            throw new InvalidArgumentException('La edición de productos no está disponible; cree un producto nuevo.');
        }
        $nombre = trim($_POST['nombre'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        $categoria = trim($_POST['categoria'] ?? 'Medicamento');
        $unidad = trim($_POST['unidad_medida'] ?? 'unidad');
        $stockMinimo = filter_var($_POST['stock_minimo'] ?? null, FILTER_VALIDATE_FLOAT);

        if ($nombre === '' || strlen($nombre) > 150 ||
            $stockMinimo === false || $stockMinimo < 0 ||
            !in_array($categoria, ['Medicamento', 'Suero', 'Insumo'], true) ||
            $unidad === '' || strlen($unidad) > 40) {
            throw new InvalidArgumentException('Revise nombre, categoría, unidad y mínimo de stock.');
        }

        $db = $this->db();
        $stmt = $db->prepare(
            "INSERT INTO inventario (nombre, descripcion, categoria, unidad_medida, stock, stock_minimo)
             VALUES (?, ?, ?, ?, 0, ?)"
        );
        $stmt->execute([$nombre, $descripcion ?: null, $categoria, $unidad, $stockMinimo]);

        header('Location: index.php?action=inventario&seccion=producto&success=producto_guardado');
        exit();
    }

    public function registrarEntrada() {
        Security::checkRole(['Administrador']);
        $this->validarPost();

        $numeroFacturaInput = $_POST['numero_factura'] ?? null;
        $proveedorInput = $_POST['proveedor'] ?? null;
        $comentarioInput = $_POST['comentario'] ?? '';
        if (!is_string($numeroFacturaInput) || !is_string($proveedorInput) || !is_string($comentarioInput)) {
            throw new InvalidArgumentException('Revise el número de factura, el proveedor y el comentario.');
        }
        $numeroFactura = trim($numeroFacturaInput);
        $proveedor = trim($proveedorInput);
        $comentario = trim($comentarioInput);
        if ($numeroFactura === '' || mb_strlen($numeroFactura, 'UTF-8') > 100 ||
            $proveedor === '' || mb_strlen($proveedor, 'UTF-8') > 150 ||
            mb_strlen($comentario, 'UTF-8') > 2000) {
            throw new InvalidArgumentException('Indique un número de factura y proveedor válidos; el comentario no debe superar 2000 caracteres.');
        }

        $lineasEntrada = [];
        $formatoAnterior = !array_key_exists('productos', $_POST);
        if (!$formatoAnterior) {
            $productosEntrada = $_POST['productos'];
            if (!is_array($productosEntrada) || count($productosEntrada) < 1 || count($productosEntrada) > 50) {
                throw new InvalidArgumentException('Agregue entre 1 y 50 productos con sus cantidades.');
            }
            foreach ($productosEntrada as $idClave => $linea) {
                if (!is_array($linea)) {
                    throw new InvalidArgumentException('Los datos de un producto recibido no son válidos.');
                }
                $idLinea = $linea['id'] ?? null;
                if (!is_string($idLinea) && !is_int($idLinea)) {
                    throw new InvalidArgumentException('Seleccione nuevamente cada producto antes de guardar.');
                }
                if ((string)$idClave !== (string)$idLinea) {
                    throw new InvalidArgumentException('El producto seleccionado no coincide con su cantidad. Elimínelo y agréguelo nuevamente.');
                }
                $lineasEntrada[] = [
                    'id' => $idLinea,
                    'nombre' => '',
                    'cantidad' => $linea['cantidad'] ?? null
                ];
            }
        } else {
            $idsProducto = $_POST['producto_id'] ?? null;
            $nombresProducto = $_POST['producto_nombre'] ?? [];
            $cantidades = $_POST['cantidad'] ?? null;
            if (!is_array($idsProducto) || !is_array($cantidades) ||
                !is_array($nombresProducto) ||
                count($idsProducto) !== count($cantidades) ||
                (count($nombresProducto) !== 0 && count($nombresProducto) !== count($idsProducto)) ||
                count($idsProducto) < 1 || count($idsProducto) > 51) {
                throw new InvalidArgumentException('Agregue entre 1 y 50 productos con sus cantidades.');
            }
            foreach ($idsProducto as $indice => $idProductoInput) {
                $lineasEntrada[] = [
                    'id' => $idProductoInput,
                    'nombre' => $nombresProducto[$indice] ?? '',
                    'cantidad' => $cantidades[$indice] ?? null
                ];
            }
        }

        $cantidadesPorProducto = [];
        $productosActivosPorNombre = [];
        if ($formatoAnterior) {
            $normalizarNombreProducto = static function ($nombre) {
                $nombre = trim($nombre);
                if (class_exists('Normalizer')) {
                    $normalizado = Normalizer::normalize($nombre, Normalizer::FORM_D);
                    if ($normalizado !== false) {
                        $nombre = $normalizado;
                    }
                }
                $nombre = preg_replace('/\p{Mn}+/u', '', $nombre) ?? $nombre;
                $nombre = preg_replace('/[\p{Z}\s]+/u', ' ', $nombre) ?? $nombre;
                return mb_strtolower(trim($nombre), 'UTF-8');
            };
            $catalogoActivo = $this->db()->query(
                "SELECT id, nombre FROM inventario WHERE activo = 1"
            )->fetchAll();
            foreach ($catalogoActivo as $productoActivo) {
                $nombreNormalizado = $normalizarNombreProducto($productoActivo['nombre']);
                $productosActivosPorNombre[$nombreNormalizado][] = (int)$productoActivo['id'];
            }
        }
        foreach ($lineasEntrada as $lineaEntrada) {
            $nombreProducto = $lineaEntrada['nombre'];
            $nombreProducto = is_string($nombreProducto) ? trim($nombreProducto) : '';
            $idProductoInput = $lineaEntrada['id'];
            $idProductoTexto = is_string($idProductoInput) || is_int($idProductoInput)
                ? trim((string)$idProductoInput)
                : '';
            if ($idProductoTexto === '' && $nombreProducto === '') {
                continue;
            }

            $idProducto = ctype_digit($idProductoTexto) ? (int)$idProductoTexto : 0;
            if ($formatoAnterior && $idProducto < 1 && $nombreProducto !== '') {
                $nombreNormalizado = $normalizarNombreProducto($nombreProducto);
                $coincidenciasNombre = $productosActivosPorNombre[$nombreNormalizado] ?? [];
                if (count($coincidenciasNombre) === 1) {
                    $idProducto = (int)$coincidenciasNombre[0];
                } elseif (count($coincidenciasNombre) > 1) {
                    throw new InvalidArgumentException('Hay varios productos activos con el nombre "' . $nombreProducto . '". Seleccione nuevamente la sugerencia.');
                }
            }
            if ($idProducto < 0) {
                throw new InvalidArgumentException(
                    $nombreProducto !== ''
                        ? 'No se encontró el producto "' . $nombreProducto . '". Selecciónelo nuevamente de las coincidencias.'
                        : 'El ID del producto no llegó correctamente. Actualice la página, agréguelo nuevamente y vuelva a guardar.'
                );
            }

            $cantidadInput = $lineaEntrada['cantidad'];
            if (!is_string($cantidadInput) && !is_int($cantidadInput) && !is_float($cantidadInput)) {
                throw new InvalidArgumentException('Indique una cantidad mayor que cero para cada producto seleccionado.');
            }
            $cantidadInput = str_replace(',', '.', trim((string)$cantidadInput));
            if (!preg_match('/\A\d+(?:\.\d{1,2})?\z/', $cantidadInput)) {
                throw new InvalidArgumentException('La cantidad debe ser un número mayor que cero con hasta dos decimales.');
            }

            $cantidad = (float)$cantidadInput;
            if (!is_finite($cantidad) || $cantidad <= 0 || $cantidad > 99999999.99) {
                throw new InvalidArgumentException('Cada cantidad debe ser mayor que cero y tener como máximo dos decimales.');
            }
            $cantidadesPorProducto[$idProducto] = round(($cantidadesPorProducto[$idProducto] ?? 0) + $cantidad, 2);
            if ($cantidadesPorProducto[$idProducto] > 99999999.99) {
                throw new InvalidArgumentException('La cantidad total por producto excede el límite permitido.');
            }
        }
        if (!$cantidadesPorProducto || count($cantidadesPorProducto) > 50) {
            throw new InvalidArgumentException('Seleccione al menos un producto e indique una cantidad mayor que cero.');
        }

        $usuarioId = filter_var($_SESSION['usuario_id'] ?? $_SESSION['user_id'] ?? null, FILTER_VALIDATE_INT);
        if (!$usuarioId || $usuarioId < 1) {
            throw new RuntimeException('No se pudo identificar al usuario que registra la entrada.');
        }

        $db = $this->db();
        $db->beginTransaction();
        try {
            $productoStmt = $db->prepare(
                "SELECT id, nombre, unidad_medida, stock
                 FROM inventario
                 WHERE id = ? AND activo = 1
                 FOR UPDATE"
            );
            $productos = [];
            $idsOrdenados = array_keys($cantidadesPorProducto);
            sort($idsOrdenados, SORT_NUMERIC);
            foreach ($idsOrdenados as $idProducto) {
                $productoStmt->execute([$idProducto]);
                $producto = $productoStmt->fetch();
                if (!$producto) {
                    throw new RuntimeException('Uno de los productos no existe o está inactivo. Revise el inventario e inténtelo de nuevo.');
                }
                $productos[$idProducto] = $producto;
            }

            $entradaStmt = $db->prepare(
                "INSERT INTO entradas_inventario (numero_factura, proveedor, comentario, registrado_por)
                 VALUES (?, ?, ?, ?)"
            );
            $entradaStmt->execute([
                $numeroFactura,
                $proveedor,
                $comentario !== '' ? $comentario : null,
                $usuarioId
            ]);
            $entradaId = (int)$db->lastInsertId();

            $detalleStmt = $db->prepare(
                "INSERT INTO detalle_entradas_inventario
                 (entrada_id, inventario_id, producto_nombre, unidad_medida, cantidad)
                 VALUES (?, ?, ?, ?, ?)"
            );
            $stockStmt = $db->prepare(
                "UPDATE inventario SET stock = stock + ? WHERE id = ? AND activo = 1"
            );
            foreach ($idsOrdenados as $idProducto) {
                $producto = $productos[$idProducto];
                $cantidad = $cantidadesPorProducto[$idProducto];
                if ((float)$producto['stock'] + $cantidad > 99999999.99) {
                    throw new RuntimeException('La entrada excede la capacidad de stock de ' . $producto['nombre'] . '.');
                }
                $detalleStmt->execute([
                    $entradaId,
                    $idProducto,
                    $producto['nombre'],
                    $producto['unidad_medida'],
                    $cantidad
                ]);
                $stockStmt->execute([$cantidad, $idProducto]);
                if ($stockStmt->rowCount() !== 1) {
                    throw new RuntimeException('No se pudo actualizar el stock de ' . $producto['nombre'] . '.');
                }
            }

            $db->commit();
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }

        header('Location: index.php?action=inventario&seccion=entrada&entrada_id=' . $entradaId . '&success=entrada_registrada');
        exit();
    }

    public function despachar() {
        Security::checkRole(['Administrador', 'Enfermera', 'Recepcion']);
        $this->validarPost();
        $ordenId = filter_input(INPUT_POST, 'orden_id', FILTER_VALIDATE_INT);
        if (!$ordenId) {
            throw new InvalidArgumentException('La orden de despacho no es válida.');
        }

        $db = $this->db();
        $db->beginTransaction();
        try {
            $stmt = $db->prepare(
                "SELECT oa.id, oa.inventario_id, oa.cantidad, oa.estado, i.stock, i.nombre
                 FROM ordenes_aplicacion oa
                 JOIN inventario i ON i.id = oa.inventario_id
                 WHERE oa.id = ? FOR UPDATE"
            );
            $stmt->execute([$ordenId]);
            $orden = $stmt->fetch();
            if (!$orden || $orden['estado'] !== 'Pendiente') {
                throw new RuntimeException('La orden no existe o ya fue despachada.');
            }
            if ((float)$orden['stock'] < (float)$orden['cantidad']) {
                throw new RuntimeException('Stock insuficiente para despachar ' . $orden['nombre'] . '.');
            }

            $descuento = $db->prepare(
                "UPDATE inventario SET stock = stock - ?
                 WHERE id = ? AND stock >= ?"
            );
            $descuento->execute([$orden['cantidad'], $orden['inventario_id'], $orden['cantidad']]);
            if ($descuento->rowCount() !== 1) {
                throw new RuntimeException('No se pudo actualizar el stock; vuelva a cargar la página.');
            }

            $actualizar = $db->prepare(
                "UPDATE ordenes_aplicacion
                 SET estado = 'Despachado', despachado_por = ?, despachado_en = NOW()
                 WHERE id = ? AND estado = 'Pendiente'"
            );
            $actualizar->execute([$_SESSION['usuario_id'] ?? $_SESSION['user_id'], $ordenId]);
            if ($actualizar->rowCount() !== 1) {
                throw new RuntimeException('La orden ya fue procesada por otro usuario.');
            }
            $db->commit();
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }

        $destinoPermitido = ['dashboard', 'pendientes_enfermeria', 'inventario'];
        $destino = in_array($_POST['return_to'] ?? '', $destinoPermitido, true)
            ? $_POST['return_to']
            : 'inventario';
        header('Location: index.php?action=' . $destino . '&success=despacho_realizado');
        exit();
    }

    public function registrarAplicacionesPaciente() {
        Security::checkRole(['Administrador', 'Enfermera', 'Recepcion']);
        $this->validarPost();

        $pacienteInput = $_POST['paciente_id'] ?? null;
        $pacienteId = is_string($pacienteInput) || is_int($pacienteInput)
            ? filter_var($pacienteInput, FILTER_VALIDATE_INT)
            : false;
        if (!$pacienteId || $pacienteId < 1) {
            throw new InvalidArgumentException('El paciente indicado no es válido.');
        }

        $usuarioId = filter_var($_SESSION['usuario_id'] ?? $_SESSION['user_id'] ?? null, FILTER_VALIDATE_INT);
        if (!$usuarioId) {
            throw new RuntimeException('No se pudo identificar al usuario que registra las aplicaciones.');
        }

        $db = $this->db();
        $db->beginTransaction();
        try {
            $stmt = $db->prepare(
                "SELECT oa.id, oa.inventario_id, oa.cantidad, i.stock, i.nombre
                 FROM ordenes_aplicacion oa
                 INNER JOIN historial_clinico hc ON hc.id = oa.historial_id
                 INNER JOIN inventario i ON i.id = oa.inventario_id
                 WHERE hc.paciente_id = ? AND oa.estado = 'Pendiente'
                 ORDER BY oa.inventario_id, oa.id
                 FOR UPDATE"
            );
            $stmt->execute([$pacienteId]);
            $ordenes = $stmt->fetchAll();
            if (!$ordenes) {
                throw new RuntimeException('El paciente ya no tiene aplicaciones pendientes.');
            }

            $cantidadesPorProducto = [];
            $productos = [];
            foreach ($ordenes as $orden) {
                $productoId = (int)$orden['inventario_id'];
                $cantidadesPorProducto[$productoId] = ($cantidadesPorProducto[$productoId] ?? 0) + (float)$orden['cantidad'];
                $productos[$productoId] = $orden;
            }

            $descontar = $db->prepare(
                "UPDATE inventario SET stock = stock - ?
                 WHERE id = ? AND stock >= ?"
            );
            foreach ($cantidadesPorProducto as $productoId => $cantidadTotal) {
                if ((float)$productos[$productoId]['stock'] < $cantidadTotal) {
                    throw new RuntimeException('Stock insuficiente para aplicar ' . $productos[$productoId]['nombre'] . '.');
                }
                $descontar->execute([$cantidadTotal, $productoId, $cantidadTotal]);
                if ($descontar->rowCount() !== 1) {
                    throw new RuntimeException('No se pudo actualizar el stock de ' . $productos[$productoId]['nombre'] . '.');
                }
            }

            $actualizar = $db->prepare(
                "UPDATE ordenes_aplicacion
                 SET estado = 'Despachado', despachado_por = ?, despachado_en = NOW()
                 WHERE id = ? AND estado = 'Pendiente'"
            );
            foreach ($ordenes as $orden) {
                $actualizar->execute([$usuarioId, $orden['id']]);
                if ($actualizar->rowCount() !== 1) {
                    throw new RuntimeException('Una de las aplicaciones ya fue registrada por otro usuario.');
                }
            }

            $db->commit();
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }

        header('Location: index.php?action=pendientes_enfermeria&success=aplicaciones_paciente_registradas');
        exit();
    }

    private function validarPost() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' ||
            !Security::validateCSRFToken($_POST['csrf_token'] ?? '')) {
            http_response_code(400);
            throw new RuntimeException('Solicitud no válida o token de seguridad vencido.');
        }
    }
}
