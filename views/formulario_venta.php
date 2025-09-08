<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Venta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="card">
            <div class="card-header">
                <h2>Registrar Nueva Venta</h2>
            </div>
            <div class="card-body">
                <form action="index.php?accion=agregar_venta" method="POST">
                    <div class="mb-3">
                        <label for="cliente" class="form-label">Nombre del Cliente</label>
                        <input type="text" class="form-control" id="cliente" name="cliente" required>
                    </div>
                    <div class="mb-3">
                        <label for="producto" class="form-label">Producto Vendido</label>
                        <input type="text" class="form-control" id="producto" name="producto" required>
                    </div>
                    <div class="mb-3">
                        <label for="cantidad" class="form-label">Cantidad</label>
                        <input type="number" class="form-control" id="cantidad" name="cantidad" required>
                    </div>
                    <div class="mb-3">
                        <label for="precio_unitario" class="form-label">Precio Unitario</label>
                        <input type="number" step="0.01" class="form-control" id="precio_unitario" name="precio_unitario" required>
                    </div>
                    <div class="mb-3">
                        <label for="fecha" class="form-label">Fecha de Venta</label>
                        <input type="date" class="form-control" id="fecha" name="fecha" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Guardar Venta</button>
                    <a href="index.php?accion=ver_reporte" class="btn btn-secondary">Ver Reporte General</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>