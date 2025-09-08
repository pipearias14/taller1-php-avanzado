<?php
namespace Piparias\TallerPhpAvanzado\Controllers;

use Piparias\TallerPhpAvanzado\Models\Venta;
use PDO;

class VentaController
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function agregarVenta(Venta $venta): bool
    {
        $sql = "INSERT INTO ventas (cliente, producto, cantidad, precio_unitario, fecha) 
                VALUES (:cliente, :producto, :cantidad, :precio_unitario, :fecha)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':cliente' => $venta->cliente,
            ':producto' => $venta->producto,
            ':cantidad' => $venta->cantidad,
            ':precio_unitario' => $venta->precio_unitario,
            ':fecha' => $venta->fecha,
        ]);
    }

    // a) Calcular el total de ventas realizadas (cantidad de ventas).
    public function totalVentasRealizadas(): int
    {
        return (int) $this->db->query("SELECT COUNT(*) FROM ventas")->fetchColumn();
    }

    // b) Encontrar al cliente que ha gastado más dinero en la tienda.
    public function clienteConMasCompras(): ?array
    {
        $sql = "SELECT cliente, SUM(cantidad * precio_unitario) as total_gastado 
                FROM ventas 
                GROUP BY cliente 
                ORDER BY total_gastado DESC 
                LIMIT 1";
        $stmt = $this->db->query($sql);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ?: null;
    }

    // c) Determinar cuál es el producto más vendido.
    public function productoMasVendido(): ?array
    {
        $sql = "SELECT producto, SUM(cantidad) as total_vendido 
                FROM ventas 
                GROUP BY producto 
                ORDER BY total_vendido DESC 
                LIMIT 1";
        $stmt = $this->db->query($sql);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ?: null;
    }
}