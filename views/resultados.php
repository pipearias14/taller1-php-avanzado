<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Taller PHP Avanzado</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">📊 Reporte de Análisis - Taller PHP</h1>

        <div class="card mb-4">
            <div class="card-header">
                <h2>Análisis de Empleados</h2>
            </div>
            <div class="card-body">
                <h5>Promedio de Salarios por Departamento</h5>
                <ul>
                    <?php foreach ($promedioSalarios as $depto => $promedio): ?>
                        <li><strong><?= htmlspecialchars($depto); ?>:</strong> $<?= number_format($promedio, 2); ?></li>
                    <?php endforeach; ?>
                </ul>
                <hr>
                <h5>Departamento con Salario Promedio Más Alto</h5>
                <p class="fs-5"><strong><?= htmlspecialchars($deptoMasAlto['nombre']); ?></strong> con un promedio de $<?= number_format($deptoMasAlto['promedio'], 2); ?></p>
                <hr>
                <h5>Empleados que Ganan por Encima del Promedio de su Departamento</h5>
                <ul>
                    <?php foreach ($empleadosSobrePromedio as $empleado): ?>
                        <li>
                            <?= htmlspecialchars($empleado->nombre); ?>
                            (Salario Bruto: $<?= number_format($empleado->salario, 2); ?>,
                            Salario Neto Aprox: $<?= number_format($empleado->calcularSalarioNeto(), 2); ?>)
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2>Análisis de Ventas</h2>
            </div>
            <div class="card-body">
                <p><strong>Total de ventas realizadas:</strong> <?= $totalVentas; ?></p>
                <p><strong>Cliente que más ha gastado:</strong> <?= htmlspecialchars($clienteTop['nombre']); ?> ($<?= number_format($clienteTop['gasto'], 2); ?>)</p>
                <p><strong>Producto más vendido:</strong> <?= htmlspecialchars($productoTop['nombre']); ?> (<?= $productoTop['cantidad']; ?> unidades)</p>
            </div>
        </div>

        <a href="?action=pdf" class="btn btn-danger mt-4">Generar Reporte PDF</a>
    </div>
</body>
</html>