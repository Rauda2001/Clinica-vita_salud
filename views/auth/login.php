<!DOCTYPE html>
<html lang="es" class="notranslate" translate="no">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso al Sistema - Vita-Salud Metalío</title>
    <link rel="icon" type="image/jpeg" href="imagen/logo.jpeg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/style.css?v=<?= is_file(__DIR__ . '/../../public/css/style.css') ? filemtime(__DIR__ . '/../../public/css/style.css') : '1' ?>">
    <style>
        body {
            background: linear-gradient(135deg, #0b3c5d 0%, #1d2731 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
        }
        .login-card {
            width: 100%;
            max-width: 420px;
            border: none;
            border-radius: 16px;
            background: #ffffff;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.25);
            overflow: hidden;
        }
        .brand-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid #e9ecef;
            padding: 30px 20px 20px;
        }
        .brand-logo {
            display: block;
            width: min(100%, 320px);
            max-height: 180px;
            object-fit: contain;
            margin: 0 auto 12px;
        }
        .form-control:focus {
            border-color: #0b3c5d;
            box-shadow: 0 0 0 0.25rem rgba(11, 60, 93, 0.15);
        }
        .btn-primary-custom {
            background-color: #0b3c5d;
            border-color: #0b3c5d;
            color: #ffffff;
            transition: all 0.3s ease;
        }
        .btn-primary-custom:hover {
            background-color: #072a42;
            border-color: #072a42;
        }
    </style>
</head>
<body class="notranslate" translate="no">
<div class="login-card">
    <div class="brand-header text-center">
        <img class="brand-logo" src="imagen/logo.jpeg" alt="Clínica Vita-Salud">
        <p class="text-muted small mb-0">Sistema de Gestión Médica - Metalío</p>
    </div>
    <div class="p-4">
        <?php if (($_GET['error'] ?? '') === 'session_expired'): ?>
            <div class="alert alert-warning d-flex align-items-center py-2 px-3 small rounded-3 mb-3" role="alert">
                <i class="bi bi-clock-history me-2 fs-6"></i>
                <div>La sesión se cerró automáticamente después de 10 minutos de inactividad.</div>
            </div>
        <?php elseif (isset($_GET['error'])): ?>
            <div class="alert alert-danger d-flex align-items-center py-2 px-3 small rounded-3 mb-3" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2 fs-6"></i>
                <div>Usuario o contraseña incorrectos.</div>
            </div>
        <?php endif; ?>
        <form action="index.php?action=login" method="POST" autocomplete="off">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
            <div class="mb-3">
                <label for="username" class="form-label fw-semibold small text-secondary">Nombre de Usuario</label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-secondary border-end-0"><i class="bi bi-person-fill"></i></span>
                    <input type="text" name="username" id="username" class="form-control border-start-0 bg-light" required autofocus>
                </div>
            </div>
            <div class="mb-4">
                <label for="password" class="form-label fw-semibold small text-secondary">Contraseña</label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-secondary border-end-0"><i class="bi bi-lock-fill"></i></span>
                    <input type="password" name="password" id="password" class="form-control border-start-0 bg-light" required>
                    <button type="button" class="btn btn-outline-secondary" id="togglePassword"
                            aria-label="Mostrar contraseña" aria-pressed="false">
                        <i class="bi bi-eye" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
            <button type="submit" class="btn btn-primary-custom w-100 fw-bold py-2 rounded-3 shadow-sm">
                <i class="bi bi-box-arrow-in-right me-1"></i> Iniciar Sesión
            </button>
        </form>
    </div>
    <div class="bg-light py-2 text-center border-top">
        <small class="text-muted" style="font-size: 0.75rem;">&copy; <?= date('Y') ?> Clínica Vita-Salud - Todos los derechos reservados</small>
    </div>
</div>
<script>
(() => {
    localStorage.removeItem('vitasalud:last-user-activity');

    const boton = document.getElementById('togglePassword');
    const contrasena = document.getElementById('password');
    const icono = boton.querySelector('i');

    boton.addEventListener('click', () => {
        const mostrar = contrasena.type === 'password';
        contrasena.type = mostrar ? 'text' : 'password';
        boton.setAttribute('aria-label', mostrar ? 'Ocultar contraseña' : 'Mostrar contraseña');
        boton.setAttribute('aria-pressed', String(mostrar));
        icono.classList.toggle('bi-eye', !mostrar);
        icono.classList.toggle('bi-eye-slash', mostrar);
    });
})();
</script>
</body>
</html>
