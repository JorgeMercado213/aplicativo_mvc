<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Crear Usuario</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>

<body>
<div class="container">

    <div class="card">

        <div class="header">
            <div class="brand">Administrador</div>
            <div class="nav">
                <a class="link" href="admin_panel.php">Panel</a>
            </div>
        </div>

        <h2>Crear Usuario</h2>

        <form method="POST" action="../controladores/adminController.php">
            <div class="form-row">
                <label class="small">Nombre</label>
                <input type="text" name="nombre" required placeholder="Ingrese nombre del usuario">
            </div>

            <div class="form-row">
                <label class="small">Código</label>
                <input type="text" name="cod" required placeholder="Ingrese código del usuario">
            </div>

            <div class="form-row">
                <label class="small">Contraseña</label>
                <input type="password" name="password" required placeholder="Ingrese contraseña">
            </div>

            <div class="form-row">
                <button type="submit" name="crear_usuario">Crear Usuario</button>
            </div>
        </form>


    </div> 

</div> 
</body>
</html>
