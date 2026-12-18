<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

class Security {
    public static function resolveReturnTo($candidate, $fallback) {
        $normalize = static function ($value) {
            if (!is_string($value)) {
                return null;
            }
            $value = trim($value);
            if ($value === '' || strpbrk($value, "\r\n") !== false) {
                return null;
            }
            if (preg_match('/^(?:https?:)?\/\//i', $value)) {
                $partes = parse_url($value);
                if (!$partes || ($partes['host'] ?? '') !== ($_SERVER['HTTP_HOST'] ?? '') ||
                    empty($partes['path']) || basename($partes['path']) !== 'index.php') {
                    return null;
                }
                $value = 'index.php' . (!empty($partes['query']) ? '?' . $partes['query'] : '');
            }
            if (!preg_match('/^index\.php(?:\?.*)?$/', $value)) {
                return null;
            }
            $query = [];
            parse_str(parse_url($value, PHP_URL_QUERY) ?: '', $query);
            $action = $query['action'] ?? null;
            if (!is_string($action) || !preg_match('/^[a-z0-9_]+$/i', $action)) {
                return null;
            }
            return $value;
        };

        $resuelto = $normalize($candidate);
        if ($resuelto !== null) {
            return $resuelto;
        }
        $fallbackResuelto = $normalize($fallback);
        if ($fallbackResuelto !== null) {
            return $fallbackResuelto;
        }
        return 'index.php?action=dashboard';
    }

    public static function contextReturnTo($fallback) {
        $referer = $_SERVER['HTTP_REFERER'] ?? null;
        $candidate = $_POST['return_to'] ?? $_POST['origen'] ?? $_GET['return_to'] ?? $_GET['origen'] ?? $referer;
        return self::resolveReturnTo($candidate, $fallback);
    }

    public static function addQueryParams($url, array $params) {
        $separator = strpos($url, '?') === false ? '?' : '&';
        $pairs = [];
        foreach ($params as $clave => $valor) {
            if ($valor !== null && $valor !== '') {
                $pairs[] = rawurlencode((string)$clave) . '=' . rawurlencode((string)$valor);
            }
        }
        return $url . ($pairs ? $separator . implode('&', $pairs) : '');
    }
    public static function generateCSRFToken() {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function validateCSRFToken($token) {
        return is_string($token) && isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }

    public static function sanitize($data) {
        return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
    }

    public static function checkRole($allowedRoles) {
        $role = $_SESSION['rol'] ?? $_SESSION['usuario_rol'] ?? null;
        $roleNames = [
            1 => 'Administrador',
            2 => 'Enfermera',
            3 => 'Medico',
        ];
        if (is_numeric($role)) {
            $role = $roleNames[(int)$role] ?? null;
        }
        if (is_string($role)) {
            $role = str_replace('é', 'e', strtolower($role));
            $allowedRoles = array_map(function ($allowedRole) {
                return str_replace('é', 'e', strtolower((string)$allowedRole));
            }, $allowedRoles);
        }
        if ($role === null || !in_array(str_replace('é', 'e', strtolower((string)$role)), $allowedRoles, true)) {
            header("Location: index.php?action=login&error=unauthorized");
            exit();
        }
    }

    public static function isLocalRequest() {
        $remoteAddress = $_SERVER['REMOTE_ADDR'] ?? '';
        return in_array($remoteAddress, ['127.0.0.1', '::1'], true);
    }
}