<?php
require_once '../config/Conexion.php';

class Producto {

    private $conn;
    private $table = "producto";

    public function __construct(){
        $db = new Conexion();
        $this->conn = $db->conectar();
    }

    public function listarProducto(){
        $sql = "SELECT * FROM producto";
        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function insertar($nombre,$descripcion,$precio,$categoria,$stock,$estado){
        $sql = "INSERT INTO producto(nombre,descripcion,precio,categoria,stock,estado)
                VALUES (?,?,?,?,?,?)";
        return $this->conn->prepare($sql)
            ->execute([$nombre,$descripcion,$precio,$categoria,$stock,$estado]);
    }

    public function actualizar($id,$nombre,$descripcion,$precio,$categoria,$stock,$estado){
        $sql = "UPDATE producto SET
                nombre=?,descripcion=?,precio=?,categoria=?,stock=?,estado=?
                WHERE id=?";
        return $this->conn->prepare($sql)
            ->execute([$nombre,$descripcion,$precio,$categoria,$stock,$estado,$id]);
    }

    public function eliminar($id){
        return $this->conn->prepare("DELETE FROM producto WHERE id=?")
            ->execute([$id]);
    }

    public function obtenerPorId($id){
        return $this->conn->query("SELECT * FROM producto WHERE id=$id")
            ->fetch(PDO::FETCH_ASSOC);
    }
}