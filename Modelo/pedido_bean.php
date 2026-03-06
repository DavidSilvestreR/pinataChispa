<?php
// chispa/Modelo/pedido_bean.php
require_once("conexion.php");

class Pedido_bean {
    private $db;

    public function __construct() {
        $this->db = Conectar::conexion();
    }

    // Obtener todos los pedidos con el nombre del cliente
    public function get_todos_pedidos() {
        $sql = "SELECT p.id_pedido, c.nombre AS cliente, p.fecha_pedido, p.total, p.estado 
                FROM pedidos p 
                JOIN clientes c ON p.id_cliente = c.id_cliente 
                ORDER BY p.fecha_pedido DESC";
        $consulta = $this->db->query($sql);
        
        $pedidos = array();
        while ($fila = $consulta->fetch(PDO::FETCH_ASSOC)) {
            $pedidos[] = $fila;
        }
        return $pedidos;
    }

    // Actualizar el estado de un pedido (ej. de 'pendiente' a 'entregado')
    public function actualizar_estado($id_pedido, $nuevo_estado) {
        try {
            $sql = "UPDATE pedidos SET estado = :estado WHERE id_pedido = :id";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([':estado' => $nuevo_estado, ':id' => $id_pedido]);
        } catch (PDOException $e) {
            return false;
        }
    }
}
?>