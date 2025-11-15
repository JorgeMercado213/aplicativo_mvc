<?php
include "../config/db.php"; 


function crear_producto($nombre, $serial, $usuario_id){
    global $conn;
    $sql = "INSERT INTO productos(nombre, serial, usuario_id) 
            VALUES('$nombre', '$serial', $usuario_id)";
    return mysqli_query($conn, $sql);
}


function listar_productos($usuario_id){
    global $conn;
    $sql = "SELECT * FROM productos WHERE usuario_id=$usuario_id";
    return mysqli_query($conn, $sql);
}
?>
