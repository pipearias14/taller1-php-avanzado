<?php
namespace Piparias\TallerPhpAvanzado\Models;

class Empleado
{
    public ?int $id = null; // Añadimos el ID, puede ser nulo si aún no está en la BD
    public string $nombre;
    public float $salario;
    public string $departamento;

    public function __construct(string $nombre, float $salario, string $departamento)
    {
        $this->nombre = $nombre;
        $this->salario = $salario;
        $this->departamento = $departamento;
    }

    public function calcularSalarioNeto(): float
    {
        return $this->salario * 0.92; // Asumiendo deducciones del 8%
    }
}