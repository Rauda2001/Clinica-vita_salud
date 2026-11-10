<?php

class UsuarioController {
    public function index() {
        Security::checkRole(['Administrador']);
        $db = Database::getConnection();
        $usuarios = $db->query(
            "SELECT u.id, u.username, u.nombre, u.apellido, u.activo,
                    r.nombre AS rol
             FROM usuarios u
             JOIN roles r ON r.id = u.rol_id
             ORDER BY r.id, u.nombre, u.apellido"
        )->fetchAll();
        $roles = $db->query("SELECT id, nombre FROM roles ORDER BY id")->fetchAll();
        $especialidades = $db->query("SELECT id, nombre FROM black_especialidades ORDER BY nombre")->fetchAll();
        $csrfToken = Security::generateCSRFToken();
        require __DIR__ . '/../views/admin/usuarios.php';
    }

    public function crear() {
        Security::checkRole(['Administrador']);
        $this->validarPost();

        $username = trim($_POST['username'] ?? '');
        $nombre = trim($_POST['nombre'] ?? '');
        $apellido = trim($_POST['apellido'] ?? '');
        $rolId = filter_var($_POST['rol_id'] ?? null, FILTER_VALIDATE_INT);
        $password = $_POST['password'] ?? '';
        $passwordConfirm = $_POST['password_confirm'] ?? '';
        $especialidadId = filter_var($_POST['especialidad_id'] ?? null, FILTER_VALIDATE_INT);
        $jvpm = trim($_POST['jvpm'] ?? '');
        $telefono = trim($_POST['telefono'] ?? '');

        if (!preg_match('/^[a-zA-Z0-9._-]{3,50}$/', $username)) {
            throw new InvalidArgumentException('El usuario debe tener entre 3 y 50 caracteres: letras, números, punto, guion o guion bajo.');
        }
        if ($nombre === '' || strlen($nombre) > 100 || $apellido === '' || strlen($apellido) > 100) {
            throw new InvalidArgumentException('Nombre y apellido son obligatorios y no deben superar 100 caracteres.');
        }
        if (strlen($password) < 8 || $password !== $passwordConfirm) {
            throw new InvalidArgumentException('La contraseña debe tener al menos 8 caracteres y ambas entradas deben coincidir.');
        }

        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT id FROM roles WHERE id = ?");
        $stmt->execute([$rolId]);
        if (!$rolId || !$stmt->fetch()) {
            throw new InvalidArgumentException('Seleccione un rol válido.');
        }
        if ($rolId === 3) {
            if (!$especialidadId || $jvpm === '' || strlen($jvpm) > 20 || strlen($telefono) > 20) {
                throw new InvalidArgumentException('Para crear un médico, indique especialidad, JVPM y un teléfono válido.');
            }
            $stmt = $db->prepare("SELECT id FROM black_especialidades WHERE id = ?");
            $stmt->execute([$especialidadId]);
            if (!$stmt->fetch()) {
                throw new InvalidArgumentException('Seleccione una especialidad válida.');
            }
        }

        $stmt = $db->prepare("SELECT id FROM usuarios WHERE LOWER(username) = LOWER(?)");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            throw new InvalidArgumentException('Ese nombre de usuario ya está registrado.');
        }

        $db->beginTransaction();
        try {
            $stmt = $db->prepare(
                "INSERT INTO usuarios (username, password, nombre, apellido, rol_id, activo)
                 VALUES (?, ?, ?, ?, ?, 1)"
            );
            $stmt->execute([
                $username,
                password_hash($password, PASSWORD_DEFAULT),
                $nombre,
                $apellido,
                $rolId,
            ]);
            $usuarioId = (int)$db->lastInsertId();

            if ($rolId === 3) {
                $stmt = $db->prepare(
                    "INSERT INTO medicos (usuario_id, especialidad_id, jvpm, telefono)
                     VALUES (?, ?, ?, ?)"
                );
                $stmt->execute([$usuarioId, $especialidadId, $jvpm, $telefono !== '' ? $telefono : null]);
            }
            $db->commit();
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }

        header('Location: index.php?action=usuarios&user_created=1');
        exit();
    }

    public function actualizarNombre() {
        Security::checkRole(['Administrador']);
        $this->validarPost();

        $usuarioId = filter_var($_POST['usuario_id'] ?? null, FILTER_VALIDATE_INT);
        $nombre = trim($_POST['nombre'] ?? '');
        $apellido = trim($_POST['apellido'] ?? '');
        if (!$usuarioId || $nombre === '' || strlen($nombre) > 100 || strlen($apellido) > 100) {
            throw new InvalidArgumentException('Indique un usuario válido, un nombre y un apellido de hasta 100 caracteres.');
        }

        $db = Database::getConnection();
        $stmt = $db->prepare("UPDATE usuarios SET nombre = ?, apellido = ? WHERE id = ?");
        $stmt->execute([$nombre, $apellido, $usuarioId]);
        if ($stmt->rowCount() !== 1) {
            $stmt = $db->prepare("SELECT id, nombre, apellido FROM usuarios WHERE id = ?");
            $stmt->execute([$usuarioId]);
            $usuario = $stmt->fetch();
            if (!$usuario) {
                throw new RuntimeException('No se encontró el usuario que se desea actualizar.');
            }
        }

        $sesionUsuarioId = (int)($_SESSION['usuario_id'] ?? $_SESSION['user_id'] ?? 0);
        if ($sesionUsuarioId === $usuarioId) {
            $_SESSION['usuario_nombre'] = $nombre . ' ' . $apellido;
        }

        header('Location: index.php?action=usuarios&name_updated=1');
        exit();
    }

    public function cambiarPassword() {
        Security::checkRole(['Administrador']);
        $this->validarPost();

        $usuarioId = filter_var($_POST['usuario_id'] ?? null, FILTER_VALIDATE_INT);
        $password = $_POST['password'] ?? '';
        $passwordConfirm = $_POST['password_confirm'] ?? '';
        if (!$usuarioId) {
            throw new InvalidArgumentException('El usuario seleccionado no es válido.');
        }
        if (strlen($password) < 8 || $password !== $passwordConfirm) {
            throw new InvalidArgumentException('La contraseña debe tener al menos 8 caracteres y ambas entradas deben coincidir.');
        }

        $db = Database::getConnection();
        $stmt = $db->prepare("UPDATE usuarios SET password = ? WHERE id = ?");
        $stmt->execute([password_hash($password, PASSWORD_DEFAULT), $usuarioId]);
        if ($stmt->rowCount() !== 1) {
            $stmt = $db->prepare("SELECT id FROM usuarios WHERE id = ?");
            $stmt->execute([$usuarioId]);
            if (!$stmt->fetch()) {
                throw new RuntimeException('No se encontró el usuario que se desea actualizar.');
            }
        }

        header('Location: index.php?action=usuarios&password_updated=1');
        exit();
    }

    public function cambiarEstado() {
        Security::checkRole(['Administrador']);
        $this->validarPost();

        $usuarioId = filter_var($_POST['usuario_id'] ?? null, FILTER_VALIDATE_INT);
        $estado = filter_var($_POST['activo'] ?? null, FILTER_VALIDATE_INT);
        if (!$usuarioId || !in_array($estado, [0, 1], true)) {
            throw new InvalidArgumentException('El usuario o el estado indicado no es válido.');
        }

        $sesionUsuarioId = (int)($_SESSION['usuario_id'] ?? $_SESSION['user_id'] ?? 0);
        if ($estado === 0 && $sesionUsuarioId === $usuarioId) {
            throw new InvalidArgumentException('No puedes desactivar tu propia cuenta.');
        }

        $db = Database::getConnection();
        $db->beginTransaction();
        try {
            $adminsStmt = $db->query(
                "SELECT id FROM usuarios
                 WHERE rol_id = 1 AND activo = 1
                 ORDER BY id FOR UPDATE"
            );
            $administradoresActivos = $adminsStmt->fetchAll(PDO::FETCH_COLUMN);

            $stmt = $db->prepare("SELECT id, rol_id FROM usuarios WHERE id = ? FOR UPDATE");
            $stmt->execute([$usuarioId]);
            $usuario = $stmt->fetch();
            if (!$usuario) {
                throw new RuntimeException('No se encontró el usuario que se desea actualizar.');
            }

            if ($estado === 0 && (int)$usuario['rol_id'] === 1 && count($administradoresActivos) <= 1) {
                throw new InvalidArgumentException('No se puede desactivar al único administrador activo.');
            }

            $stmt = $db->prepare("UPDATE usuarios SET activo = ? WHERE id = ?");
            $stmt->execute([$estado, $usuarioId]);
            $db->commit();
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }

        header('Location: index.php?action=usuarios&status_updated=' . $estado);
        exit();
    }

    private function validarPost() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' ||
            !Security::validateCSRFToken($_POST['csrf_token'] ?? null)) {
            http_response_code(400);
            throw new RuntimeException('Solicitud no válida o token de seguridad vencido.');
        }
    }
}
