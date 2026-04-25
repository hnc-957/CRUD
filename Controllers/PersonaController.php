<?php
require_once '../Models/Persona.php';

header("Content-Type: application/json; charset=UTF-8");

$persona = new Persona();

$op = $_GET['op'] ?? '';

switch ($op) {

    // ================= LISTAR =================
    case 'listar':
        echo json_encode($persona->listarPersona());
        break;

    // ================= GUARDAR =================
    case 'guardar':

        $nombre   = $_POST['nombre'] ?? '';
        $edad     = $_POST['edad'] ?? '';
        $telefono = $_POST['telefono'] ?? '';
        $correo   = $_POST['correo'] ?? '';
        $estado   = $_POST['estado'] ?? 1;

        $result = $persona->insertar($nombre, $edad, $telefono, $correo, $estado);

        echo json_encode([
            "status" => $result,
            "message" => $result ? "Guardado correctamente" : "Error al guardar"
        ]);
        break;

    // ================= ACTUALIZAR =================
    case 'actualizar':

        $id       = $_POST['id'] ?? 0;
        $nombre   = $_POST['nombre'] ?? '';
        $edad     = $_POST['edad'] ?? '';
        $telefono = $_POST['telefono'] ?? '';
        $correo   = $_POST['correo'] ?? '';
        $estado   = $_POST['estado'] ?? 1;

        $result = $persona->actualizar($id, $nombre, $edad, $telefono, $correo, $estado);

        echo json_encode([
            "status" => $result,
            "message" => $result ? "Actualizado correctamente" : "Error al actualizar"
        ]);
        break;

    // ================= ELIMINAR =================
    case 'eliminar':

        $id = $_POST['id'] ?? 0;

        $result = $persona->eliminar($id);

        echo json_encode([
            "status" => $result,
            "message" => $result ? "Eliminado correctamente" : "Error al eliminar"
        ]);
        break;

    // ================= OBTENER POR ID =================
    case 'obtener':

        $id = $_GET['id'] ?? 0;

        echo json_encode($persona->obtenerPorId($id));
        break;

    default:
        echo json_encode(["error" => "Operación no válida"]);
        break;
}