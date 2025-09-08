<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Principal - Taller PHP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="text-center">
            <h1 class="mb-4">Bienvenido al Taller de PHP</h1>
            <p class="lead">Por favor, elige una acción para continuar.</p>
        </div>

        <div class="row mt-5">
            <div class="col-md-6 mb-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h5 class="card-title">Gestionar Empleados</h5>
                        <p class="card-text">Añade un nuevo empleado al sistema.</p>
                        <a href="index.php?accion=ver_formulario_empleado" class="btn btn-primary btn-lg">Registrar Empleado</a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h5 class="card-title">Gestionar Ventas</h5>
                        <p class="card-text">Añade una nueva venta al sistema.</p>
                        <a href="index.php?accion=ver_formulario_venta" class="btn btn-success btn-lg">Registrar Venta</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-4">
            <a href="index.php?accion=ver_reporte" class="btn btn-info">Ver Reporte General</a>
        </div>
    </div>
</body>
</html>