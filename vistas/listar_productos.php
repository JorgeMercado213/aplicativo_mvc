<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Productos</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>

<body>
    <div class="container">

        <div class="card">

            <div class="header">
                <div class="brand">Proyecto MVC</div>
                <div class="nav">
                    <a class="link" href="usuario_panel.php">Panel</a>
                </div>
            </div>

            <?php
                session_start();
                include "../modelos/productoModel.php";

                // Aquí filtramos productos según el usuario actual
                if (!isset($_SESSION['usuario'])) {
                    header("Location: ../index.php");
                    exit;
                }

                $lista = listar_productos($_SESSION['usuario']);
            ?>

            <h2>Mis Productos</h2>

            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Serial</th>
                        <th>Creado</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($lista as $p): ?>
                        <tr>
                            <td><?= $p['id'] ?></td>
                            <td><?= htmlspecialchars($p['nombre']) ?></td>
                            <td><?= htmlspecialchars($p['serial']) ?></td>
                            <td><?= $p['created_at'] ?? '' ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        </div> 

    </div>
</body>
</html>

