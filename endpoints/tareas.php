<?php

include("conexion.php"); 
$con = conexion();


header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $id = isset($_GET['id']) ? $_GET['id'] : null;

    if ($id != null) {
        $sql = "SELECT * FROM tareas WHERE id=$id"; 
    } else {
        $sql = "SELECT * FROM tareas"; 
    }

    $query = mysqli_query($con, $sql);

    if ($query) {
        $resultado = array();

        if ($id != null) {
            if (mysqli_num_rows($query) > 0) {
                $resultado = mysqli_fetch_assoc($query);
            } else {
                http_response_code(404);
                echo json_encode(array('mensaje' => 'Tarea no encontrada')); 
                exit;
            }
        } else {
            while ($fila = mysqli_fetch_assoc($query)) {
                $resultado[] = $fila;
            }
        }

        http_response_code(200);
        echo json_encode($resultado);

    } else {
        http_response_code(500);
        echo json_encode(array('mensaje' => 'Error al consultar las tareas')); 
    }

} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $imput = json_decode(file_get_contents('php://input'), true);
    
  
    if (!isset($imput['nombre']) || empty(trim($imput['nombre']))) {
        http_response_code(400); 
        echo json_encode(array('mensaje' => 'El nombre de la tarea es obligatorio y no puede contener solo espacios.'));
        exit; 
    }
  
    $nombre = trim($imput['nombre']);
    $descripcion = $imput['descripcion'];
    $estado = $imput['estado'];
    $fecha = $imput['fecha'];

    $sql = 'INSERT INTO tareas (nombre, descripcion, estado, fecha) 
            VALUES ("' . $nombre . '", "' . $descripcion . '", "' . $estado . '", "' . $fecha . '")';

    $query = mysqli_query($con, $sql);

    if ($query) {
        http_response_code(201);
        echo json_encode(array('mensaje' => 'Tarea creada correctamente'));
    } else {
        http_response_code(500);
        echo json_encode(array('mensaje' => 'Error al crear la tarea'));
    }

} elseif ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    $imput = json_decode(file_get_contents('php://input'), true);
    $id = $_GET['id'];
    
    if (!isset($imput['nombre']) || empty(trim($imput['nombre']))) {
        http_response_code(400); 
        echo json_encode(array('mensaje' => 'El nombre de la tarea es obligatorio y no puede contener solo espacios.'));
        exit;
    }
    
    $nombre = trim($imput['nombre']);
    $descripcion = $imput['descripcion'];
    $estado = $imput['estado'];
    $fecha = $imput['fecha'];

    $sql = "UPDATE tareas SET 
                    nombre='$nombre', 
                    descripcion='$descripcion', 
                    estado='$estado', 
                    fecha='$fecha' 
                WHERE id=$id";

    $query = mysqli_query($con, $sql);

    if ($query) {
        http_response_code(200);
        echo json_encode(array('mensaje' => 'Tarea actualizada correctamente'));
    } else {
        http_response_code(500);
        echo json_encode(array('mensaje' => 'Error al actualizar la tarea'));
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {

    $id = $_GET['id'];
    $sql = "DELETE FROM tareas WHERE id=$id"; 

    $query = mysqli_query($con, $sql);

    if ($query) {
        http_response_code(200);
        echo json_encode(array('mensaje' => 'Tarea eliminada correctamente'));
    } else {
        http_response_code(500);
        echo json_encode(array('mensaje' => 'Error al eliminar la tarea'));
    }
}
?>