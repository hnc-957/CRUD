<?php
require_once '../Models/Producto.php';

header("Content-Type: application/json");

$producto = new Producto();
$op = $_GET['op'] ?? '';

switch ($op){

case 'listar':
    echo json_encode($producto->listarProducto());
break;

case 'guardar':
    echo json_encode([
        "status"=>$producto->insertar(
            $_POST['nombre'],
            $_POST['descripcion'],
            $_POST['precio'],
            $_POST['categoria'],
            $_POST['stock'],
            $_POST['estado']
        )
    ]);
break;

case 'actualizar':
    echo json_encode([
        "status"=>$producto->actualizar(
            $_POST['id'],
            $_POST['nombre'],
            $_POST['descripcion'],
            $_POST['precio'],
            $_POST['categoria'],
            $_POST['stock'],
            $_POST['estado']
        )
    ]);
break;

case 'eliminar':
    echo json_encode([
        "status"=>$producto->eliminar($_POST['id'])
    ]);
break;

case 'obtener':
    echo json_encode($producto->obtenerPorId($_GET['id']));
break;
}