<?php
include "../modelos/productoModel.php";
if(isset($_POST['crear_producto'])){
 session_start();
 crear_producto($_POST['nombre'],$_POST['serial'],$_SESSION['usuario']);
 header("Location: ../vistas/listar_productos.php");
}
?>