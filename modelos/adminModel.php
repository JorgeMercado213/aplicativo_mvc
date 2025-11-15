<?php

include "../config/db.php";  


function admin_login($usuario, $password){
    global $conn;
    $sql = "SELECT * FROM admins WHERE usuario='$usuario' AND password='$password'";
    return mysqli_query($conn, $sql);
}


function crear_usuario($nombre, $cod, $password){
    global $conn;
    $sql = "INSERT INTO usuarios(nombre, cod, password) 
            VALUES('$nombre', '$cod', '$password')";
    return mysqli_query($conn, $sql);
}


function listar_usuarios(){
    global $conn;
    $sql = "SELECT * FROM usuarios";
    return mysqli_query($conn, $sql);
}

?>
