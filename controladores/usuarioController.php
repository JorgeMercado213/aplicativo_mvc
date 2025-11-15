<?php
include "../modelos/usuarioModel.php";

if (isset($_POST['usuario_login'])) {

    $nombre  = $_POST['nombre'];
    $password = $_POST['password'];

    $r = usuario_login($nombre, $password);

    if (mysqli_num_rows($r) > 0) {
        session_start();
        $_SESSION['usuario'] = mysqli_fetch_assoc($r)['id'];
        header("Location: ../vistas/usuario_panel.php");
    } else {
        echo "Datos incorrectos";
    }
}
?>
