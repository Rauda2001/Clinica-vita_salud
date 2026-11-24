<?php

class InventarioController {
    private function db() {
        return Database::getConnection();
    }

    public function index() {
        Security::checkRole(['Enfermera']);
        $db = $this->db();
        $seccionSolicitada = $_GET['seccion'] ?? 'menu';
        $vistaIngresos = is_string($seccionSolicitada) && $seccionSolicitada === 'entrada';
        $vistaSalidas = is_string($seccionSolicitada) && $seccionSolicitada === 'salida';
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
        $idsEntradas = [];
        $entradaSeleccionada = null;
        $productosEntradaSeleccionada = [];
        $indiceEntradaSeleccionada = null;
        $proximoNumeroIngreso = null;
        $idsSalidas = [];
        $salidaSeleccionada = null;
        $productosSalidaSeleccionada = [];
        $indiceSalidaSeleccionada = null;
        $proximoNumeroSalida = null;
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
        if ($vistaSalidas) {
            $idsSalidas = array_map(
                'intval',
                $db->query("SELECT id FROM salidas_inventario ORDER BY id")->fetchAll(PDO::FETCH_COLUMN)
            );
            $proximoNumeroSalida = $db->query(
                "SELECT AUTO_INCREMENT
                 FROM information_schema.TABLES
                 WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'salidas_inventario'"
            )->fetchColumn();
            if ($proximoNumeroSalida === false || $proximoNumeroSalida === null) {
                throw new RuntimeException('No se pudo determinar el número de la próxima salida.');
            }
            $salidaIdSolicitada = $_GET['salida_id'] ?? null;
            if ($salidaIdSolicitada !== null) {
                $salidaId = is_string($salidaIdSolicitada) || is_int($salidaIdSolicitada)
                    ? filter_var($salidaIdSolicitada, FILTER_VALIDATE_INT)
                    : false;
                if ($salidaId === false || $salidaId < 1) {
                    throw new InvalidArgumentException('La salida indicada no es válida.');
                }
                $indiceSalidaSeleccionada = array_search((int)$salidaId, $idsSalidas, true);
                if ($indiceSalidaSeleccionada === false) {
                    http_response_code(404);
                    throw new RuntimeException('No se encontró la salida de inventario solicitada.');
                }

                $salidaStmt = $db->prepare(
                    "SELECT si.id, si.motivo, si.created_at,
                            CONCAT_WS(' ', u.nombre, u.apellido) AS registrado_por
                     FROM salidas_inventario si
                     LEFT JOIN usuarios u ON u.id = si.registrado_por
                     WHERE si.id = ?"
                );
                $salidaStmt->execute([$salidaId]);
                $salidaSeleccionada = $salidaStmt->fetch();
                $detalleStmt = $db->prepare(
                    "SELECT producto_nombre, unidad_medida, cantidad
                     FROM detalle_salidas_inventario
                     WHERE salida_id = ?
                     ORDER BY id"
                );
                $detalleStmt->execute([$salidaId]);
                $productosSalidaSeleccionada = $detalleStmt->fetchAll();
            }
        }

        require __DIR__ . '/../views/enfermera/inventario.php';
    }

    public function imprimirAplicacionesPendientes() {
        Security::checkRole(['Enfermera']);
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
        Security::checkRole(['Enfermera']);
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

        require __DIR__ . '/../views/admin/entrada_imprimible.php';
    }

    public function imprimirSalida() {
        Security::checkRole(['Enfermera']);
        $salidaIdInput = $_GET['id'] ?? null;
        $salidaId = is_string($salidaIdInput) || is_int($salidaIdInput)
            ? filter_var($salidaIdInput, FILTER_VALIDATE_INT)
            : false;
        if (!$salidaId || $salidaId < 1) {
            throw new InvalidArgumentException('La salida indicada no es válida.');
        }

        $db = $this->db();
        $stmt = $db->prepare(
            "SELECT si.id, si.motivo, si.created_at,
                    CONCAT_WS(' ', u.nombre, u.apellido) AS registrado_por
             FROM salidas_inventario si
             LEFT JOIN usuarios u ON u.id = si.registrado_por
             WHERE si.id = ?"
        );
        $stmt->execute([$salidaId]);
        $salida = $stmt->fetch();
        if (!$salida) {
            http_response_code(404);
            throw new RuntimeException('No se encontró la salida de inventario solicitada.');
        }

        $stmt = $db->prepare(
            "SELECT producto_nombre, unidad_medida, cantidad
             FROM detalle_salidas_inventario
             WHERE salida_id = ?
             ORDER BY id"
        );
        $stmt->execute([$salidaId]);
        $productosSalida = $stmt->fetchAll();
        if (!$productosSalida) {
            http_response_code(404);
            throw new RuntimeException('La salida no tiene productos registrados.');
        }

        require __DIR__ . '/../views/enfermera/salida_imprimible.php';
    }

    public function imprimirInventarioBajo() {
        Security::checkRole(['Enfermera']);
        $productosBajoStock = $this->db()->query(
            "SELECT nombre, descripcion, categoria, unidad_medida, stock, stock_minimo
             FROM inventario
             WHERE activo = 1 AND stock <= stock_minimo
             ORDER BY (stock_minimo - stock) DESC, nombre"
        )->fetchAll();

        require __DIR__ . '/../views/admin/inventario_bajo_imprimible.php';
    }

    public function guardarProducto() {
        Security::checkRole(['Enfermera']);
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
        Security::checkRole(['Enfermera']);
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

    public function registrarSalida() {
        Security::checkRole(['Enfermera']);
        $this->validarPost();

        $motivoInput = $_POST['motivo'] ?? null;
        $productosInput = $_POST['productos'] ?? null;
        if (!is_string($motivoInput) || !is_array($productosInput) ||
            count($productosInput) < 1 || count($productosInput) > 50) {
            throw new InvalidArgumentException('Indique el motivo y agregue entre 1 y 50 productos para la salida.');
        }
        $motivo = trim($motivoInput);
        if ($motivo === '' || mb_strlen($motivo, 'UTF-8') > 2000) {
            throw new InvalidArgumentException('El motivo es obligatorio y no debe superar 2000 caracteres.');
        }

        $cantidadesPorProducto = [];
        foreach ($productosInput as $idClave => $linea) {
            if (!is_array($linea)) {
                throw new InvalidArgumentException('Los datos de un producto de la salida no son válidos.');
            }
            $idInput = $linea['id'] ?? null;
            $idTexto = is_string($idInput) || is_int($idInput) ? trim((string)$idInput) : '';
            if (!ctype_digit($idTexto) || (string)$idClave !== $idTexto || (int)$idTexto < 1) {
                throw new InvalidArgumentException('Seleccione nuevamente cada producto antes de guardar.');
            }

            $cantidadInput = $linea['cantidad'] ?? null;
            if (!is_string($cantidadInput) && !is_int($cantidadInput) && !is_float($cantidadInput)) {
                throw new InvalidArgumentException('Indique una cantidad mayor que cero para cada producto.');
            }
            $cantidadTexto = str_replace(',', '.', trim((string)$cantidadInput));
            if (!preg_match('/\A\d+(?:\.\d{1,2})?\z/', $cantidadTexto)) {
                throw new InvalidArgumentException('La cantidad debe ser un número mayor que cero con hasta dos decimales.');
            }
            $cantidad = (float)$cantidadTexto;
            if (!is_finite($cantidad) || $cantidad <= 0 || $cantidad > 99999999.99) {
                throw new InvalidArgumentException('Cada cantidad debe ser mayor que cero y tener como máximo dos decimales.');
            }
            $cantidadesPorProducto[(int)$idTexto] = round(
                ($cantidadesPorProducto[(int)$idTexto] ?? 0) + $cantidad,
                2
            );
            if ($cantidadesPorProducto[(int)$idTexto] > 99999999.99) {
                throw new InvalidArgumentException('La cantidad total por producto excede el límite permitido.');
            }
        }

        $usuarioId = filter_var($_SESSION['usuario_id'] ?? $_SESSION['user_id'] ?? null, FILTER_VALIDATE_INT);
        if (!$usuarioId || $usuarioId < 1) {
            throw new RuntimeException('No se pudo identificar al usuario que registra la salida.');
        }

        $db = $this->db();
        $db->beginTransaction();
        try {
            $idsOrdenados = array_keys($cantidadesPorProducto);
            sort($idsOrdenados, SORT_NUMERIC);
            $productoStmt = $db->prepare(
                "SELECT id, nombre, unidad_medida, stock
                 FROM inventario
                 WHERE id = ? AND activo = 1
                 FOR UPDATE"
            );
            $productos = [];
            foreach ($idsOrdenados as $idProducto) {
                $productoStmt->execute([$idProducto]);
                $producto = $productoStmt->fetch();
                if (!$producto) {
                    throw new RuntimeException('Uno de los productos no existe o está inactivo. Revise el inventario e inténtelo de nuevo.');
                }
                if ((float)$producto['stock'] < $cantidadesPorProducto[$idProducto]) {
                    throw new RuntimeException('Stock insuficiente para registrar la salida de ' . $producto['nombre'] . '.');
                }
                $productos[$idProducto] = $producto;
            }

            $salidaStmt = $db->prepare(
                "INSERT INTO salidas_inventario (motivo, registrado_por) VALUES (?, ?)"
            );
            $salidaStmt->execute([$motivo, $usuarioId]);
            $salidaId = (int)$db->lastInsertId();

            $detalleStmt = $db->prepare(
                "INSERT INTO detalle_salidas_inventario
                 (salida_id, inventario_id, producto_nombre, unidad_medida, cantidad)
                 VALUES (?, ?, ?, ?, ?)"
            );
            $stockStmt = $db->prepare(
                "UPDATE inventario SET stock = stock - ?
                 WHERE id = ? AND activo = 1 AND stock >= ?"
            );
            foreach ($idsOrdenados as $idProducto) {
                $producto = $productos[$idProducto];
                $cantidad = $cantidadesPorProducto[$idProducto];
                $detalleStmt->execute([
                    $salidaId,
                    $idProducto,
                    $producto['nombre'],
                    $producto['unidad_medida'],
                    $cantidad
                ]);
                $stockStmt->execute([$cantidad, $idProducto, $cantidad]);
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

        header('Location: index.php?action=inventario&seccion=salida&salida_id=' . $salidaId . '&success=salida_registrada');
        exit();
    }

    public function despachar() {
        Security::checkRole(['Enfermera']);
        $this->validarPost();
        $ordenId = filter_input(INPUT_POST, 'orden_id', FILTER_VALIDATE_INT);
        if (!$ordenId) {
            throw new InvalidArgumentException('La orden de despacho no es válida.');
        }

        $usuarioId = filter_var($_SESSION['usuario_id'] ?? $_SESSION['user_id'] ?? null, FILTER_VALIDATE_INT);
        if (!$usuarioId || $usuarioId < 1) {
            throw new RuntimeException('No se pudo identificar al usuario que registra la aplicación.');
        }

        $db = $this->db();
        $db->beginTransaction();
        try {
            $stmt = $db->prepare(
                "SELECT oa.id, oa.estado
                 FROM ordenes_aplicacion oa
                 WHERE oa.id = ? FOR UPDATE"
            );
            $stmt->execute([$ordenId]);
            $orden = $stmt->fetch();
            if (!$orden || $orden['estado'] !== 'Pendiente') {
                throw new RuntimeException('La orden no existe o ya fue aplicada.');
            }

            $actualizar = $db->prepare(
                "UPDATE ordenes_aplicacion
                 SET estado = 'Aplicada', despachado_por = ?, despachado_en = NOW()
                 WHERE id = ? AND estado = 'Pendiente'"
            );
            $actualizar->execute([$usuarioId, $ordenId]);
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
        header('Location: index.php?action=' . $destino . '&success=aplicacion_registrada');
        exit();
    }

    public function registrarAplicacionesPaciente() {
        Security::checkRole(['Enfermera']);
        $this->validarPost();

        $pacienteInput = $_POST['paciente_id'] ?? null;
        $pacienteId = is_string($pacienteInput) || is_int($pacienteInput)
            ? filter_var($pacienteInput, FILTER_VALIDATE_INT)
            : false;
        if (!$pacienteId || $pacienteId < 1) {
            throw new InvalidArgumentException('El paciente indicado no es válido.');
        }

        $usuarioId = filter_var($_SESSION['usuario_id'] ?? $_SESSION['user_id'] ?? null, FILTER_VALIDATE_INT);
        if (!$usuarioId || $usuarioId < 1) {
            throw new RuntimeException('No se pudo identificar al usuario que registra las aplicaciones.');
        }

        $db = $this->db();
        $db->beginTransaction();
        try {
            $stmt = $db->prepare(
                "SELECT oa.id
                 FROM ordenes_aplicacion oa
                 INNER JOIN historial_clinico hc ON hc.id = oa.historial_id
                 WHERE hc.paciente_id = ? AND oa.estado = 'Pendiente'
                 ORDER BY oa.id
                 FOR UPDATE"
            );
            $stmt->execute([$pacienteId]);
            $ordenes = $stmt->fetchAll();
            if (!$ordenes) {
                throw new RuntimeException('El paciente ya no tiene aplicaciones pendientes.');
            }

            $actualizar = $db->prepare(
                "UPDATE ordenes_aplicacion
                 SET estado = 'Aplicada', despachado_por = ?, despachado_en = NOW()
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

        header('Location: index.php?action=pendientes_enfermeria&success=aplicaciones_registradas');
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
