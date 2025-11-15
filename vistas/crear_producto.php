<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Crear Producto</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>

<body>
    <div class="container">
        <div class="card">

            <div class="header">
                <div class="brand">Usuario</div>
                <div class="nav">
                    <a class="link" href="usuario_panel.php">Panel</a>
                </div>
            </div>

            <h2>Crear Producto</h2>

            <form method="POST" action="../controladores/productoController.php">
                
                <div class="form-row">
                    <label class="small">Nombre del Producto</label>
                    <input name="nombre" type="text" required placeholder="Ingrese nombre del producto">
                </div>

                <div class="form-row">
                    <label class="small">Serial</label>
                    <input name="serial" type="text" required placeholder="Ingrese serial del producto">
                </div>

                <div class="form-row">
                    <button name="crear_producto" type="submit">Crear Producto</button>
                </div>
            </form>


        </div>
    </div>
</body>
</html>
