<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Usuario</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>

<body>
    <div class="container">
        <div class="card">

            <div class="header">
                <div class="brand">Proyecto MVC</div>
                <div class="nav">
                    <a class="link" href="../index.php">Inicio</a>
                </div>
            </div>

            <h2>Login Usuario</h2>

            <form method="POST" action="../controladores/usuarioController.php">
                
                <label>Nombre:</label>
                <input type="text" name="nombre" required placeholder="Ingrese su usuario">

                <label>Contraseña:</label>
                <input type="password" name="password" required placeholder="Ingrese su contraseña">

                <button type="submit" name="usuario_login" class="btn">Ingresar</button>
            </form>


        </div>
    </div>
</body>
</html>

