<?php
require_once __DIR__ . '/../vendor/autoload.php';

//clases y librerías necesarias
use Piparias\TallerPhpAvanzado\Database;
use Piparias\TallerPhpAvanzado\Models\Empleado;
use Piparias\TallerPhpAvanzado\Controllers\DepartamentoController;
use Piparias\TallerPhpAvanzado\Models\Venta;
use Piparias\TallerPhpAvanzado\Controllers\VentaController;
use Dompdf\Dompdf;
use Symfony\Component\Mailer\Transport;
use Symfony\Component\Mailer\Mailer;
use Symfony\Component\Mime\Email;

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

$dbConnection = Database::getInstance();
$departamentoController = new DepartamentoController($dbConnection);
$ventaController = new VentaController($dbConnection);
$accion = $_GET['accion'] ?? 'inicio';

// Esta función evita duplicar el código para obtener los datos del reporte
function obtener_datos_reporte($deptoCtrl, $ventaCtrl) {
    return [
        'empleados' => $deptoCtrl->obtenerTodosLosEmpleados(),
        'promedioSalarios' => $deptoCtrl->calcularPromedioSalariosPorDepartamento(),
        'deptoMasAlto' => $deptoCtrl->obtenerDepartamentoConSalarioMasAlto(),
        'empleadosSobrePromedio' => $deptoCtrl->listarEmpleadosSobrePromedio(),
        'totalVentas' => $ventaCtrl->totalVentasRealizadas(),
        'clienteTop' => $ventaCtrl->clienteConMasCompras(),
        'productoTop' => $ventaCtrl->productoMasVendido(),
    ];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Lógica POST sin cambios
    header('Location: index.php?accion=ver_reporte');
    exit();
} else {
    switch ($accion) {
        case 'generar_pdf':
            $data = obtener_datos_reporte($departamentoController, $ventaController);
            extract($data); // Convierte las claves del array en variables

            ob_start();
            require __DIR__ . '/../views/reporte_pdf.php';
            $html = ob_get_clean();

            $dompdf = new Dompdf();
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();
            $dompdf->stream("reporte-general.pdf", ["Attachment" => 1]); // 1 para descargar, 0 para ver
            exit();

        case 'enviar_email':
            $data = obtener_datos_reporte($departamentoController, $ventaController);
            extract($data);

            ob_start();
            require __DIR__ . '/../views/reporte_pdf.php';
            $htmlContent = ob_get_clean();

            // Generamos el PDF en memoria
            $dompdf = new Dompdf();
            $dompdf->loadHtml($htmlContent);
            $dompdf->render();
            $pdfOutput = $dompdf->output();

            // Configuramos y enviamos el correo
            $transport = Transport::fromDsn($_ENV['MAILER_DSN']);
            $mailer = new Mailer($transport);
            $email = (new Email())
                ->from('no-reply@tallerphp.com')
                ->to($_ENV['RECIPIENT_EMAIL'])
                ->subject('Reporte General del Taller de PHP')
                ->html('<p>Adjunto encontrarás el reporte general generado.</p>')
                ->attach($pdfOutput, 'reporte.pdf', 'application/pdf');

            $mailer->send($email);

            header('Location: index.php?accion=ver_reporte&status=email_sent');
            exit();

        case 'ver_reporte':
            $data = obtener_datos_reporte($departamentoController, $ventaController);
            extract($data);
            require_once __DIR__ . '/../views/resultados_db.php';
            break;

        default:
            require_once __DIR__ . '/../views/inicio.php';
            break;
    }
}