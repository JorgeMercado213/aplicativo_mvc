<?php
include "../modelos/adminModel.php";


if (isset($_POST['admin_login'])) {

    $usuario   = $_POST['usuario'];
    $password  = $_POST['password'];

    $r = admin_login($usuario, $password);

    if (mysqli_num_rows($r) > 0) {
        session_start();
        $_SESSION['admin'] = mysqli_fetch_assoc($r)['id'];
        header("Location: ../vistas/admin_panel.php");
    } else {
        echo "Datos incorrectos";
    }
}

session_start();

if (isset($_POST['crear_usuario'])) {
    // Asegúrate de que el admin está logueado
    if (!isset($_SESSION['admin'])) {
        die("No estás logueado");
    }

    $nombre = $_POST['nombre'];
    $cod    = $_POST['cod'];
    $password = $_POST['password'];
    $admin_id = $_SESSION['admin'];

    $r = crear_usuario($nombre, $cod, $password, $admin_id);

    if ($r) {
        header("Location: ../vistas/listar_usuarios.php");
        exit;
    } else {
        echo "Error al crear usuario: " . mysqli_error($conn);
    }
}
?>

