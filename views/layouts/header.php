<?php
// =========================================================================
// VITASALUD - LAYOUT HEADER (views/layouts/header.php)
// =========================================================================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$sessionCsrfToken = Security::generateCSRFToken();
$logoPath = rtrim($_SERVER['DOCUMENT_ROOT'] ?? '', '/\\') .
    DIRECTORY_SEPARATOR . 'imagen' . DIRECTORY_SEPARATOR . 'logo.jpeg';
$logoVersion = is_file($logoPath) ? filemtime($logoPath) : null;
$logoUrl = 'imagen/logo.jpeg' .
    ($logoVersion !== false && $logoVersion !== null ? '?v=' . $logoVersion : '');
?>
<!DOCTYPE html>
<html lang="es" class="notranslate" translate="no">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google" content="notranslate">
    <title>Vita-Salud Metalío</title>
    <link rel="icon" type="image/png" href="<?= htmlspecialchars($logoUrl, ENT_QUOTES, 'UTF-8') ?>">
    
    <!-- Bootstrap 5 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/style.css?v=<?= is_file(__DIR__ . '/../../public/css/style.css') ? filemtime(__DIR__ . '/../../public/css/style.css') : '1' ?>">
    
    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
        }
        .sidebar {
            --bs-offcanvas-width: 240px;
            height: 100vh;
            background-color: #15577a;
            color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .sidebar-brand-logo {
            display: block;
            width: 100%;
            max-height: 100px;
            object-fit: contain;
            background: #ffffff;
            border-radius: 6px;
        }
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            border-radius: 6px;
            margin-bottom: 2px;
            font-weight: 500;
            padding: 8px 12px;
        }
        .sidebar .nav-link-consultas-atendidas {
            font-size: 0.9rem;
            white-space: nowrap;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.15);
        }
        .main-content {
            flex: 1;
            min-width: 0;
            overflow-y: auto;
        }
        @media (min-width: 768px) {
            .sidebar {
                width: 240px !important;
                height: 100vh !important;
                position: sticky;
                top: 0;
                background-color: #15577a !important;
            }
        }
        @media (max-width: 767.98px) {
            .sidebar {
                height: 100dvh;
                justify-content: flex-start;
                overflow-y: auto;
            }
            .sidebar > .pt-2.border-top {
                margin-top: 1.5rem;
                padding-bottom: env(safe-area-inset-bottom, 0px);
            }
            .main-content {
                width: 100%;
            }
            .main-content .container-fluid > .d-flex.justify-content-between {
                flex-wrap: wrap;
            }
            .main-content .card-header.d-flex {
                flex-wrap: wrap;
                gap: .5rem;
            }
            .main-content .card-header.d-flex > * {
                min-width: 0;
            }
        }
        .pagination-footer {
            overflow-x: hidden;
        }
        .pagination-footer nav {
            max-width: 100%;
            overflow-x: auto;
            scrollbar-width: thin;
        }
        .pagination-footer .pagination {
            min-width: max-content;
        }
        .pagination-footer .page-link {
            white-space: nowrap;
            padding-inline: 0.55rem;
        }
        .pagination-size-select {
            width: 68px;
        }
        .pagination-size-form {
            flex-shrink: 0;
        }
        @media (max-width: 575.98px) {
            .pagination-footer nav {
                width: 100%;
            }
            .pagination-footer .pagination {
                margin-inline: auto;
            }
            .pagination-summary {
                display: block;
                width: 100%;
            }
        }
    </style>
</head>
<body class="notranslate" translate="no" data-session-csrf="<?= htmlspecialchars($sessionCsrfToken, ENT_QUOTES, 'UTF-8') ?>">

<div class="d-flex">
    <!-- BARRA LATERAL / SIDEBAR -->
    <div class="sidebar offcanvas-md offcanvas-start p-3 flex-shrink-0" id="appSidebar" tabindex="-1" aria-labelledby="appSidebarLabel">
        <div class="offcanvas-header d-md-none px-0 pt-0">
            <h5 class="offcanvas-title text-white" id="appSidebarLabel">Menú principal</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Cerrar menú"></button>
        </div>
        <div>
            <a href="index.php?action=dashboard" class="d-block mb-2 text-white text-decoration-none">
                <img class="sidebar-brand-logo" src="<?= htmlspecialchars($logoUrl, ENT_QUOTES, 'UTF-8') ?>" alt="Clínica Vita-Salud">
            </a>
            
            <hr class="text-secondary my-2">
            
            <?php
            $rolActual = $_SESSION['usuario_rol'] ?? $_SESSION['rol'] ?? null;
            $esAdmin = (string)$rolActual === '1' || strtolower((string)$rolActual) === 'administrador';
            $esEnfermeria = (string)$rolActual === '2' || in_array(strtolower((string)$rolActual), ['enfermera', 'recepcion'], true);
            $esEnfermera = (string)$rolActual === '2' || strtolower((string)$rolActual) === 'enfermera';
            $esMedico = (string)$rolActual === '3' || in_array(strtolower((string)$rolActual), ['medico', 'médico'], true);
            $etiquetasRol = [1 => 'Administrador', 2 => 'Enfermería', 3 => 'Médico'];
            $rolEtiqueta = is_numeric($rolActual) ? ($etiquetasRol[(int)$rolActual] ?? 'Usuario') : ($rolActual ?? 'Usuario');
            ?>
            <small class="text-uppercase text-white-50 fw-bold mb-1 d-block" style="font-size: 0.65rem;">Módulos</small>
            <ul class="nav nav-pills flex-column mb-auto">
                <li class="nav-item">
                    <a href="index.php?action=dashboard" class="nav-link <?= in_array($_GET['action'] ?? 'dashboard', ['dashboard', 'reportes'], true) ? 'active' : '' ?>">
                        <i class="bi bi-speedometer2 me-2"></i> Panel Principal
                    </a>
                </li>
                <?php if ($esMedico): ?>
                <li><a href="index.php?action=consultas_atendidas" class="nav-link nav-link-consultas-atendidas <?= in_array($_GET['action'] ?? '', ['consultas_atendidas', 'editar_consulta'], true) ? 'active' : '' ?>"><i class="bi bi-journal-check me-2"></i> Consultas atendidas hoy</a></li>
                <?php endif; ?>
                                <?php if ($esEnfermera): ?>
                <li><a href="index.php?action=inventario" class="nav-link <?= ($_GET['action'] ?? '') === 'inventario' ? 'active' : '' ?>"><i class="bi bi-capsule me-2"></i> Inventario y farmacia</a></li>
                <li><a href="index.php?action=listar_pacientes" class="nav-link <?= in_array($_GET['action'] ?? '', ['listar_pacientes', 'editar_paciente'], true) ? 'active' : '' ?>"><i class="bi bi-person-lines-fill me-2"></i> Listado de pacientes</a></li>
                <?php endif; ?>
                <?php if ($esAdmin): ?>
                <li><a href="index.php?action=pacientes_estadisticas" class="nav-link <?= ($_GET['action'] ?? '') === 'pacientes_estadisticas' ? 'active' : '' ?>"><i class="bi bi-people me-2"></i> Pacientes y estadísticas</a></li>
                <li><a href="index.php?action=reporte_cobros" class="nav-link <?= ($_GET['action'] ?? '') === 'reporte_cobros' ? 'active' : '' ?>"><i class="bi bi-cash-stack me-2"></i> Control de cobros</a></li>
                <li><a href="index.php?action=listar_pacientes" class="nav-link <?= in_array($_GET['action'] ?? '', ['listar_pacientes', 'editar_paciente'], true) ? 'active' : '' ?>"><i class="bi bi-person-lines-fill me-2"></i> Listado de pacientes</a></li>
                <li><a href="index.php?action=usuarios" class="nav-link <?= ($_GET['action'] ?? '') === 'usuarios' ? 'active' : '' ?>"><i class="bi bi-people-gear me-2"></i> Usuarios y contraseñas</a></li>
                <?php endif; ?>
            </ul>
        </div>
        
        <!-- PERFIL Y BOTÓN CERRAR SESIÓN -->
        <div class="pt-2 border-top border-secondary">
            <div class="d-flex align-items-center mb-2">
                <i class="bi bi-person-circle fs-4 me-2 text-info"></i>
                <div class="overflow-hidden">
                    <strong class="d-block text-truncate small">
                        <?= htmlspecialchars($_SESSION['usuario_nombre'] ?? 'Soraya Gómez') ?>
                    </strong>
                    <span class="badge bg-secondary" style="font-size: 0.65rem;">
                        <?= htmlspecialchars($rolEtiqueta, ENT_QUOTES, 'UTF-8') ?>
                    </span>
                </div>
            </div>
            
            <!-- Redirección directa por JS para evitar cualquier bloqueo -->
            <button type="button" 
                    onclick="window.location.href='index.php?action=logout';" 
                    class="btn btn-danger w-100 fw-bold btn-sm shadow-sm">
                <i class="bi bi-box-arrow-right me-1"></i> Cerrar Sesión
            </button>
        </div>
    </div>

    <!-- CONTENIDO PRINCIPAL -->
    <div class="main-content">
        <div class="d-md-none p-2 bg-white border-bottom">
            <button class="btn btn-outline-primary" type="button" data-bs-toggle="offcanvas" data-bs-target="#appSidebar" aria-controls="appSidebar">
                <i class="bi bi-list me-1"></i>Menú
            </button>
        </div>