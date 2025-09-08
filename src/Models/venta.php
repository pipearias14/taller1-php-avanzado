<?php
namespace Piparias\TallerPhpAvanzado\Models;

class Venta
{
    public ?int $id = null;
    public string $cliente;
    public string $producto;
    public int $cantidad;
    public float $precio_unitario;
    public string $fecha;

    public function __construct(string $cliente, string $producto, int $cantidad, float $precio_unitario, string $fecha)
    {
        $this->cliente = $cliente;
        $this->producto = $producto;
        $this->cantidad = $cantidad;
        $this->precio_unitario = $precio_unitario;
        $this->fecha = $fecha;
    }

    /**
     * Método con operación matemática: Calcula el total de la venta.
     */
    public function calcularTotalVenta(): float
    {
        return $this->cantidad * $this->precio_unitario;
    }
}