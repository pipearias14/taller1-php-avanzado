<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Empleado</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="card">
            <div class="card-header">
                <h2>Registrar Nuevo Empleado</h2>
            </div>
            <div class="card-body">
                <form action="index.php?accion=agregar_empleado" method="POST">
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre del Empleado</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" required>
                    </div>
                    <div class="mb-3">
                        <label for="salario" class="form-label">Salario</label>
                        <input type="number" class="form-control" id="salario" name="salario" required>
                    </div>
                    <div class="mb-3">
                        <label for="departamento" class="form-label">Departamento</label>
                        <input type="text" class="form-control" id="departamento" name="departamento" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Guardar Empleado</button>
                    <a href="index.php?accion=ver_reporte" class="btn btn-secondary">Ver Reporte General</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>