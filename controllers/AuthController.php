<?php
// =========================================================================
// VITASALUD - CONTROLADOR DE AUTENTICACIÓN (controllers/AuthController.php)
// =========================================================================

class AuthController {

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

    public function login() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (isset($_SESSION['usuario_id'])) {
            header("Location: index.php?action=dashboard");
            exit();
        }

        // PROCESAR FORMULARIO POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!Security::validateCSRFToken($_POST['csrf_token'] ?? null)) {
                http_response_code(400);
                throw new RuntimeException('Solicitud no válida o token de seguridad vencido.');
            }
            // Se leen inputs capturando variaciones de nombres (username/usuario)
            $username = trim($_POST['username'] ?? $_POST['usuario'] ?? '');
            $password = $_POST['password'] ?? '';

            if (!empty($username) && !empty($password)) {
                try {
                    $db = $this->getDB();
                    
                    // Buscar usuario ignorando mayúsculas/minúsculas
                    $stmt = $db->prepare("SELECT * FROM usuarios WHERE LOWER(username) = LOWER(:username) AND activo = 1 LIMIT 1");
                    $stmt->execute([':username' => $username]);
                    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

                    if ($usuario && password_verify($password, $usuario['password'])) {
                        session_regenerate_id(true);
                        $_SESSION['usuario_id'] = (int)$usuario['id'];
                        $_SESSION['usuario_nombre'] = $usuario['nombre'] . ' ' . $usuario['apellido'];
                        $_SESSION['usuario_rol'] = (int)$usuario['rol_id'];
                        $_SESSION['username'] = $usuario['username'];
                        $_SESSION['last_activity'] = time();

                        header("Location: index.php?action=dashboard");
                        exit();
                    }
                } catch (PDOException $e) {
                    error_log("VitaSalud login database failure: " . $e->getMessage());
                    http_response_code(500);
                    echo "No fue posible verificar las credenciales. Revise la conexión a la base de datos.";
                    return;
                }
            }

            header("Location: index.php?action=login&error=1");
            exit();
        }

        $csrfToken = Security::generateCSRFToken();
        require_once __DIR__ . '/../views/auth/login.php';
    }

    public function registrarActividad() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' ||
            !Security::validateCSRFToken($_POST['csrf_token'] ?? '')) {
            http_response_code(400);
            throw new RuntimeException('Solicitud no válida o token de seguridad vencido.');
        }

        if (!isset($_SESSION['usuario_id'])) {
            http_response_code(401);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['error' => 'La sesión expiró por inactividad.']);
            return;
        }

        $_SESSION['last_activity'] = time();
        http_response_code(204);
    }

    public function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $_SESSION = array();

        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }

        session_destroy();
        $destino = ($_GET['expired'] ?? '') === '1'
            ? 'index.php?action=login&error=session_expired'
            : 'index.php?action=login';
        header('Location: ' . $destino);
        exit();
    }
}