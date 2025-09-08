<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte General</title>
    <style>
        body { font-family: sans-serif; }
        h1, h3 { color: #333; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h1>Reporte General</h1>

    <h3>Análisis de Empleados</h3>
    <p><strong>Departamento con Salario Promedio Más Alto:</strong>
        <?php if ($deptoMasAlto): ?>
            <?= htmlspecialchars($deptoMasAlto['departamento']); ?> ($<?= number_format((float)$deptoMasAlto['promedio'], 2); ?>)
        <?php else: ?>
            N/A
        <?php endif; ?>
    </p>

    <h3>Listado de Empleados</h3>
    <table>
        <thead>
            <tr><th>ID</th><th>Nombre</th><th>Salario Bruto</th><th>Departamento</th></tr>
        </thead>
        <tbody>
            <?php foreach ($empleados as $empleado): ?>
                <tr>
                    <td><?= $empleado->id; ?></td>
                    <td><?= htmlspecialchars($empleado->nombre); ?></td>
                    <td>$<?= number_format($empleado->salario, 2); ?></td>
                    <td><?= htmlspecialchars($empleado->departamento); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h3>Análisis de Ventas</h3>
    <p><strong>Total de ventas realizadas:</strong> <?= $totalVentas ?? 0; ?></p>
    <p><strong>Cliente que más ha gastado:</strong>
        <?php if ($clienteTop): ?>
            <?= htmlspecialchars($clienteTop['cliente']); ?> ($<?= number_format((float)$clienteTop['total_gastado'], 2); ?>)
        <?php else: ?>
            N/A
        <?php endif; ?>
    </p>
</body>
</html>