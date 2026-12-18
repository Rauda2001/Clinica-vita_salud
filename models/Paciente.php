<?php
// =========================================================================
// VITASALUD - MODELO DE PACIENTE (models/Paciente.php)
// =========================================================================

require_once __DIR__ . '/../config/database.php';

class Paciente {
    private $db;

    public function __construct() {
        // Adaptación automática a cualquier estructura de Database.php
        if (class_exists('Database')) {
            if (method_exists('Database', 'getInstance')) {
                $this->db = Database::getInstance()->getConnection();
            } elseif (method_exists('Database', 'getConnection')) {
                $this->db = Database::getConnection();
            } else {
                $dbObj = new Database();
                $this->db = method_exists($dbObj, 'getConnection') ? $dbObj->getConnection() : $dbObj->connect();
            }
        } elseif (isset($pdo)) {
            global $pdo;
            $this->db = $pdo;
        } elseif (isset($conn)) {
            global $conn;
            $this->db = $conn;
        }
    }

    /**
     * Búsqueda en tiempo real por Nombre, Apellido, DUI o Expediente
     */
    public function buscar($query) {
        $term = "%" . trim($query) . "%";

        $sql = "SELECT id, expediente, nombres, apellidos, dui, telefono 
                FROM pacientes 
                WHERE nombres LIKE :term1 
                   OR apellidos LIKE :term2 
                   OR CONCAT(nombres, ' ', apellidos) LIKE :term3
                   OR expediente LIKE :term4 
                   OR dui LIKE :term5 
                ORDER BY nombres ASC 
                LIMIT 10";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':term1' => $term,
            ':term2' => $term,
            ':term3' => $term,
            ':term4' => $term,
            ':term5' => $term
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Genera un número de expediente autoincrementable por año (VS-AAAA-0001)
     */
    public function generarExpediente() {
        $anioActual = date('Y');
        $prefix = "VS-" . $anioActual . "-";

        $sql = "SELECT expediente FROM pacientes WHERE expediente LIKE :prefix";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':prefix' => $prefix . '%']);
        $ultimoNumero = 0;
        foreach ($stmt->fetchAll(PDO::FETCH_COLUMN) as $expedienteExistente) {
            if (preg_match('/^VS-' . preg_quote($anioActual, '/') . '-([0-9]+)$/', (string)$expedienteExistente, $coincidencia)) {
                $ultimoNumero = max($ultimoNumero, (int)$coincidencia[1]);
            }
        }

        return $prefix . str_pad((string)($ultimoNumero + 1), 4, '0', STR_PAD_LEFT);
    }

    /**
     * Inserta un paciente usando el mismo generador de expedientes que el alta manual.
     */
    public function crearConExpediente(array $datos) {
        $expediente = $this->generarExpediente();
        $stmt = $this->db->prepare(
            'INSERT INTO pacientes
                (expediente, nombres, apellidos, fecha_nacimiento, sexo, dui, telefono, direccion,
                 contacto_emergencia_nombre, contacto_emergencia_telefono)
             VALUES
                (:expediente, :nombres, :apellidos, :fecha_nacimiento, :sexo, :dui, :telefono, :direccion,
                 :contacto_nombre, :contacto_telefono)'
        );
        $stmt->execute([
            ':expediente' => $expediente,
            ':nombres' => $datos['nombres'],
            ':apellidos' => $datos['apellidos'],
            ':fecha_nacimiento' => $datos['fecha_nacimiento'],
            ':sexo' => $datos['sexo'],
            ':dui' => $datos['dui'] !== '' ? $datos['dui'] : null,
            ':telefono' => $datos['telefono'] !== '' ? $datos['telefono'] : '',
            ':direccion' => $datos['direccion'] !== '' ? $datos['direccion'] : null,
            ':contacto_nombre' => $datos['contacto_nombre'] !== '' ? $datos['contacto_nombre'] : null,
            ':contacto_telefono' => $datos['contacto_telefono'] !== '' ? $datos['contacto_telefono'] : null,
        ]);
        return $expediente;
    }

        /**
     * Obtiene un paciente por su ID
     */
    public function obtenerPorId($id) {
        $stmt = $this->db->prepare("SELECT * FROM pacientes WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Actualiza los datos de un paciente
     */
    public function actualizar($id, $datos) {
        $sql = "UPDATE pacientes SET 
                nombres = :nombres, 
                apellidos = :apellidos, 
                fecha_nacimiento = :fecha_nacimiento, 
                sexo = :sexo, 
                dui = :dui, 
                direccion = :direccion, 
                telefono = :telefono, 
                contacto_emergencia_nombre = :contacto_nombre, 
                contacto_emergencia_telefono = :contacto_telefono
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id' => $id,
            ':nombres' => $datos['nombres'],
            ':apellidos' => $datos['apellidos'],
            ':fecha_nacimiento' => $datos['fecha_nacimiento'],
            ':sexo' => $datos['sexo'],
            ':dui' => $datos['dui'] ?: null,
            ':direccion' => $datos['direccion'] ?: null,
            ':telefono' => $datos['telefono'],
            ':contacto_nombre' => $datos['contacto_nombre'] ?: null,
            ':contacto_telefono' => $datos['contacto_telefono'] ?: null
        ]);
    }
}