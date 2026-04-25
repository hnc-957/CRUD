<?php
require_once '../config/Conexion.php';

class Persona
{
    private $conn;
    private $table = 'persona';

    // ================= CONEXIÓN =================
    public function __construct()
    {
        $db = new Conexion();
        $this->conn = $db->conectar();
    }

    // ================= LISTAR =================
    public function listarPersona()
    {
        $sql = "SELECT * FROM {$this->table}";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ================= INSERTAR =================
    public function insertar($nombre, $edad, $telefono, $correo, $estado)
    {
        $sql = "INSERT INTO {$this->table} 
                (nombre, edad, telefono, correo, estado)
                VALUES (:nombre, :edad, :telefono, :correo, :estado)";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':nombre'   => $nombre,
            ':edad'     => $edad,
            ':telefono' => $telefono,
            ':correo'   => $correo,
            ':estado'   => $estado
        ]);
    }

    // ================= ACTUALIZAR =================
    public function actualizar($id, $nombre, $edad, $telefono, $correo, $estado)
    {
        $sql = "UPDATE {$this->table} 
                SET nombre = :nombre,
                    edad = :edad,
                    telefono = :telefono,
                    correo = :correo,
                    estado = :estado
                WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':id'       => $id,
            ':nombre'   => $nombre,
            ':edad'     => $edad,
            ':telefono' => $telefono,
            ':correo'   => $correo,
            ':estado'   => $estado
        ]);
    }

    // ================= ELIMINAR =================
    public function eliminar($id)
    {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':id' => $id
        ]);
    }

    // ================= OBTENER POR ID =================
    public function obtenerPorId($id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':id' => $id
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}