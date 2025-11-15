<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Usuarios</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>

<body>

<?php
session_start();
include "../modelos/adminModel.php";

// Listar todos los usuarios
$result = listar_usuarios();
$lista = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $lista[] = $row;
    }
} else {
    echo "<p>Error en la consulta SQL: " . mysqli_error($conn) . "</p>";
}
?>

<div class="container">
    <div class="card">

        <div class="header">
            <div class="brand">Administrador</div>
            <div class="nav">
                <a class="link" href="admin_panel.php">Panel</a>
            </div>
        </div>

        <h2>Usuarios creados</h2>

        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Código</th>
                    <th>Creado</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($lista as $u): ?>
                    <tr>
                        <td><?= $u['id'] ?></td>
                        <td><?= htmlspecialchars($u['nombre']) ?></td>
                        <td><?= htmlspecialchars($u['cod']) ?></td>
                        <td><?= $u['created_at'] ?? '' ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>


    </div>
</div>

</body>
</html>
