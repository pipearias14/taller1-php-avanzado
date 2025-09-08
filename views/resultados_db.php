<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte General - Taller PHP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>📊 Reporte General</h1>
            <div>
                <a href="index.php" class="btn btn-secondary">Ir a Inicio</a>
                <a href="index.php?accion=ver_formulario_empleado" class="btn btn-primary">Añadir Empleado</a>
                <a href="index.php?accion=ver_formulario_venta" class="btn btn-success">Añadir Venta</a>
            </div>
        </div>

        <div class="d-flex gap-2 mb-4">
            <a href="index.php?accion=generar_pdf" class="btn btn-danger">
                <i class="bi bi-file-earmark-pdf-fill"></i> Descargar PDF
            </a>
            <a href="index.php?accion=enviar_email" class="btn btn-warning">
                <i class="bi bi-envelope-fill"></i> Enviar por Email
            </a>
        </div>
        
        <?php if(isset($_GET['status']) && $_GET['status'] === 'email_sent'): ?>
            <div class="alert alert-success">¡El correo ha sido enviado con éxito! (Revisa tu bandeja de Mailtrap)</div>
        <?php endif; ?>

        <div class="card mb-4">
            <div class="card-header">
                <h3>Análisis de Empleados</h3>
            </div>
            <div class="card-body">
                <h5>Promedio de Salarios por Departamento</h5>
                <ul>
                    <?php foreach ($promedioSalarios as $depto => $promedio): ?>
                        <li><strong><?= htmlspecialchars($depto); ?>:</strong> $<?= number_format((float)$promedio, 2); ?></li>
                    <?php endforeach; ?>
                </ul>
                <hr>

                <h5>Departamento con Salario Promedio Más Alto</h5>
                <?php if ($deptoMasAlto): ?>
                    <p class="fs-5">
                        <strong><?= htmlspecialchars($deptoMasAlto['departamento']); ?></strong> con un promedio de $<?= number_format((float)$deptoMasAlto['promedio'], 2); ?>
                    </p>
                <?php else: ?>
                    <p>No hay datos suficientes para este cálculo.</p>
                <?php endif; ?>
                <hr>

                <h5>Empleados que Ganan por Encima del Promedio de su Departamento</h5>
                <?php if (!empty($empleadosSobrePromedio)): ?>
                    <ul>
                        <?php foreach ($empleadosSobrePromedio as $empleado): ?>
                            <li>
                                <?= htmlspecialchars($empleado->nombre); ?> 
                                (Salario: $<?= number_format($empleado->salario, 2); ?>)
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p>Ningún empleado gana por encima del promedio de su departamento.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h3>Listado de Empleados (desde la Base de Datos)</h3>
            </div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Salario Bruto</th>
                            <th>Salario Neto (Aprox.)</th>
                            <th>Departamento</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($empleados as $empleado): ?>
                            <tr>
                                <td><?= htmlspecialchars($empleado->id); ?></td>
                                <td><?= htmlspecialchars($empleado->nombre); ?></td>
                                <td>$<?= number_format($empleado->salario, 2); ?></td>
                                <td class="fw-bold">$<?= number_format($empleado->calcularSalarioNeto(), 2); ?></td>
                                <td><?= htmlspecialchars($empleado->departamento); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3>Análisis de Ventas</h3>
            </div>
            <div class="card-body">
                 <p><strong>Total de ventas realizadas:</strong> <?= $totalVentas ?? 0; ?></p>
                 <?php if ($clienteTop): ?>
                    <p><strong>Cliente que más ha gastado:</strong> <?= htmlspecialchars($clienteTop['cliente']); ?> ($<?= number_format((float)$clienteTop['total_gastado'], 2); ?>)</p>
                 <?php else: ?>
                    <p><strong>Cliente que más ha gastado:</strong> No hay datos.</p>
                 <?php endif; ?>
                 <?php if ($productoTop): ?>
                    <p><strong>Producto más vendido:</strong> <?= htmlspecialchars($productoTop['producto']); ?> (<?= $productoTop['total_vendido']; ?> unidades)</p>
                 <?php else: ?>
                    <p><strong>Producto más vendido:</strong> No hay datos.</p>
                 <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>