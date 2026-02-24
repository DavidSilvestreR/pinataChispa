<?php
// chispa/Modelo/dashboard_bean.php
require_once("conexion.php");

class Dashboard_bean {
    private $db;

    public function __construct() {
        $this->db = Conectar::conexion();
    }

    // Método para contar el total de productos
    public function get_total_productos() {
        $stmt = $this->db->query("SELECT COUNT(*) FROM productos");
        return $stmt->fetchColumn();
    }

    // Método para contar los pedidos en estado "pendiente"
    public function get_pedidos_pendientes() {
        $stmt = $this->db->query("SELECT COUNT(*) FROM pedidos WHERE estado = 'pendiente'");
        return $stmt->fetchColumn();
    }

    // Método para contar el total de clientes registrados
    public function get_total_clientes() {
        $stmt = $this->db->query("SELECT COUNT(*) FROM clientes");
        return $stmt->fetchColumn();
    }

    // Método para obtener los últimos 5 pedidos con datos del cliente
    public function get_pedidos_recientes() {
        $sql = "SELECT p.id_pedido, c.nombre, p.fecha_pedido, p.total, p.estado 
                FROM pedidos p 
                JOIN clientes c ON p.id_cliente = c.id_cliente 
                ORDER BY p.fecha_pedido DESC LIMIT 5";
        
        $consulta = $this->db->query($sql);
        $pedidos = array();
        
        while ($fila = $consulta->fetch(PDO::FETCH_ASSOC)) {
            $pedidos[] = $fila;
        }
        
        return $pedidos;
    }
}
?>