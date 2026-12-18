<?php
date_default_timezone_set('America/El_Salvador');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/security.php';
require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../controllers/PacienteController.php';
require_once __DIR__ . '/../controllers/CitaController.php';
require_once __DIR__ . '/../controllers/ConsultaController.php';
require_once __DIR__ . '/../controllers/InventarioController.php';
require_once __DIR__ . '/../controllers/ReporteController.php';
require_once __DIR__ . '/../controllers/UsuarioController.php';

$action = $_GET['action'] ?? 'dashboard';
$esSolicitudAjax = ($_SERVER['HTTP_X_BACKGROUND_REQUEST'] ?? '') === '1';
$esRecargaAutomatica = ($_GET['background_refresh'] ?? '') === '1';
$esSolicitudEnSegundoPlano = $esSolicitudAjax || $esRecargaAutomatica;

if (isset($_SESSION['usuario_id'])) {
    $ultimaActividad = (int)($_SESSION['last_activity'] ?? time());
    if (time() - $ultimaActividad >= 600) {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $parametrosCookie = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $parametrosCookie['path'],
                $parametrosCookie['domain'],
                $parametrosCookie['secure'],
                $parametrosCookie['httponly']
            );
        }
        session_destroy();

        if ($esSolicitudAjax) {
            http_response_code(401);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['error' => 'La sesión expiró por inactividad.']);
        } else {
            header('Location: index.php?action=login&error=session_expired');
        }
        exit();
    }

    if (!$esSolicitudEnSegundoPlano) {
        $_SESSION['last_activity'] = time();
    }
}

try {
    switch ($action) {
        case 'login':
            (new AuthController())->login();
            break;
        case 'logout':
            (new AuthController())->logout();
            break;
        case 'actividad_sesion':
            (new AuthController())->registrarActividad();
            break;
        case 'dashboard':
            $role = $_SESSION['usuario_rol'] ?? $_SESSION['rol'] ?? null;
            if ((string)$role === '1' || strtolower((string)$role) === 'administrador') {
                (new ReporteController())->verDashboardReportes();
            } else {
                (new PacienteController())->index();
            }
            break;
        case 'cola_medico_ajax':
            (new PacienteController())->colaMedicoAjax();
            break;
        case 'retirar_paciente_cola':
            (new PacienteController())->retirarPacienteCola();
            break;
        case 'nuevo_expediente':
            (new PacienteController())->nuevoExpediente();
            break;
        case 'triaje_cola':
            (new PacienteController())->triajeCola();
            break;
        case 'pendientes_enfermeria':
            (new PacienteController())->pendientesEnfermeria();
            break;
        case 'nueva_cita':
            (new CitaController())->nuevaCita();
            break;
        case 'guardar_cita_directa':
            (new CitaController())->guardarCitaDirecta();
            break;
        case 'guardar_paciente':
                case 'registrar_paciente':
            (new PacienteController())->guardar();
            break;
        case 'listar_pacientes':
            (new PacienteController())->listar();
            break;
        case 'importar_pacientes_csv':
            (new PacienteController())->importarPacientesCSV();
            break;
        case 'editar_paciente':
            (new PacienteController())->editar();
            break;
        case 'actualizar_paciente':
            (new PacienteController())->actualizar();
            break;
        case 'buscar_paciente_ajax':
            (new PacienteController())->buscarAjax();
            break;
        case 'asignar_medico':
            (new PacienteController())->asignarMedico();
            break;
        case 'guardar_triaje':
            (new CitaController())->guardarTriaje();
            break;
        case 'cancelar_cita':
            (new CitaController())->cancelarCita();
            break;
        case 'programar_hora_cita':
            (new CitaController())->programarHora();
            break;
        case 'atender':
            (new ConsultaController())->atender();
            break;
        case 'editar_consulta':
            (new ConsultaController())->editar();
            break;
        case 'consultas_atendidas':
            (new ConsultaController())->consultasAtendidasHoy();
            break;
        case 'buscar_inventario_consulta':
            (new ConsultaController())->buscarInventario();
            break;
        case 'guardar_consulta':
            (new ConsultaController())->guardar();
            break;
        case 'guardar_edicion_consulta':
            (new ConsultaController())->guardarEdicion();
            break;
        case 'historial':
            (new ConsultaController())->historial();
            break;
        case 'imprimir_consulta':
            (new ConsultaController())->imprimir();
            break;
        case 'inventario':
            (new InventarioController())->index();
            break;
        case 'imprimir_aplicaciones_pendientes':
            (new InventarioController())->imprimirAplicacionesPendientes();
            break;
        case 'imprimir_entrada_inventario':
            (new InventarioController())->imprimirEntrada();
            break;
        case 'imprimir_salida_inventario':
            (new InventarioController())->imprimirSalida();
            break;
        case 'imprimir_inventario_bajo':
            (new InventarioController())->imprimirInventarioBajo();
            break;
        case 'guardar_producto':
            (new InventarioController())->guardarProducto();
            break;
        case 'registrar_entrada_inventario':
            (new InventarioController())->registrarEntrada();
            break;
        case 'registrar_salida_inventario':
            (new InventarioController())->registrarSalida();
            break;
        case 'despachar_producto':
            (new InventarioController())->despachar();
            break;
        case 'registrar_aplicaciones_paciente':
            (new InventarioController())->registrarAplicacionesPaciente();
            break;
        case 'reportes':
            (new ReporteController())->verDashboardReportes();
            break;
        case 'pacientes_estadisticas':
            (new ReporteController())->pacientesEstadisticas();
            break;
        case 'reporte_cobros':
            (new ReporteController())->reporteCobros();
            break;
        case 'usuarios':
            (new UsuarioController())->index();
            break;
        case 'crear_usuario':
            (new UsuarioController())->crear();
            break;
        case 'actualizar_nombre_usuario':
            (new UsuarioController())->actualizarNombre();
            break;
        case 'cambiar_password_usuario':
            (new UsuarioController())->cambiarPassword();
            break;
        case 'cambiar_estado_usuario':
            (new UsuarioController())->cambiarEstado();
            break;
        default:
            http_response_code(404);
            echo 'La acción solicitada no existe.';
    }
} catch (InvalidArgumentException $e) {
    http_response_code(400);
    echo htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
} catch (RuntimeException $e) {
    http_response_code(http_response_code() >= 400 ? http_response_code() : 400);
    echo htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
} catch (Throwable $e) {
    error_log('VitaSalud request failure: ' . $e->getMessage());
    http_response_code(500);
    echo 'Ocurrió un error al procesar la solicitud. Revise el registro del servidor.';
}
