<?php

include "../config/db.php"; 

function usuario_login($nombre, $password){
    global $conn; 
    $sql = "SELECT * FROM usuarios WHERE nombre='$nombre' AND password='$password'";
    return mysqli_query($conn, $sql);
}
?>
