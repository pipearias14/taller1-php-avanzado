<?php
namespace Piparias\TallerPhpAvanzado\Controllers;

use Piparias\TallerPhpAvanzado\Models\Empleado;
use PDO;

class DepartamentoController
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function agregarEmpleado(Empleado $empleado): bool
    {
        $sql = "INSERT INTO empleados (nombre, salario, departamento) VALUES (:nombre, :salario, :departamento)";
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':nombre' => $empleado->nombre,
            ':salario' => $empleado->salario,
            ':departamento' => $empleado->departamento,
        ]);
    }

    public function obtenerDepartamentoConSalarioMasAlto(): ?array
    {
        $sql = "SELECT departamento, AVG(salario) as promedio 
                FROM empleados 
                GROUP BY departamento 
                ORDER BY promedio DESC 
                LIMIT 1";
        $stmt = $this->db->query($sql);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result ?: null; // Devuelve el resultado o null si no hay datos
    }

    public function obtenerTodosLosEmpleados(): array
    {
        $stmt = $this->db->query("SELECT * FROM empleados ORDER BY id DESC");
        $empleadosData = $stmt->fetchAll();

        // Convertir los datos de la BD en objetos Empleado
        return array_map(function($data) {
            $empleado = new Empleado($data['nombre'], (float)$data['salario'], $data['departamento']);
            $empleado->id = $data['id'];
            return $empleado;
        }, $empleadosData);
    }

    // Las demás funciones ahora usarán SQL para ser más eficientes
    public function calcularPromedioSalariosPorDepartamento(): array
    {
        $sql = "SELECT departamento, AVG(salario) as promedio FROM empleados GROUP BY departamento";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_KEY_PAIR); // Devuelve un array asociativo [departamento => promedio]
    }   

     public function listarEmpleadosSobrePromedio(): array
    {
        // Esta consulta usa una subconsulta para encontrar a los empleados
        // cuyo salario es mayor que el promedio de su propio departamento.
        $sql = "SELECT e.*
                FROM empleados e
                WHERE e.salario > (
                    SELECT AVG(sub.salario)
                    FROM empleados sub
                    WHERE sub.departamento = e.departamento
                )";

        $stmt = $this->db->query($sql);
        $empleadosData = $stmt->fetchAll();

        // Convertimos el resultado en objetos Empleado
        return array_map(function($data) {
            $empleado = new \Piparias\TallerPhpAvanzado\Models\Empleado(
                $data['nombre'],
                (float)$data['salario'],
                $data['departamento']
            );
            $empleado->id = $data['id'];
            return $empleado;
        }, $empleadosData);
    }

    // Puedes seguir el mismo patrón para las otras funciones de análisis...
}

//Nota clave: Usamos sentencias preparadas (prepare y execute). Esto es crucial para prevenir ataques de inyección SQL.