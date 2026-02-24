<?php
// chispa/Modelo/producto_bean.php
require_once("conexion.php");

class Producto_bean {
    private $db;
    private $productos;

    public function __construct() {
        // Se invoca la conexión al instanciar la clase
        $this->db = Conectar::conexion();
        $this->productos = array();
    }

    // Método para obtener los productos destacados para el Home
    public function get_productos_destacados() {
        $sql = "SELECT p.*, c.nombre_categoria 
                FROM productos p 
                JOIN categorias c ON p.id_categoria = c.id_categoria 
                LIMIT 4";
        
        $consulta = $this->db->query($sql);
        
        // Se recorre el arreglo y se guarda en la propiedad
        while ($filas = $consulta->fetch(PDO::FETCH_ASSOC)) {
            $this->productos[] = $filas;
        }
        
        return $this->productos;
    }

    // NUEVO MÉTODO: Traer el catálogo completo
    public function get_todos_productos() {
        $sql = "SELECT p.*, c.nombre_categoria 
                FROM productos p 
                JOIN categorias c ON p.id_categoria = c.id_categoria 
                ORDER BY p.id_producto DESC";
        $consulta = $this->db->query($sql);
        
        $productos = array();
        while ($filas = $consulta->fetch(PDO::FETCH_ASSOC)) {
            $productos[] = $filas;
        }
        return $productos;
    }

    // NUEVO MÉTODO: Traer lista de categorías para el Sidebar
    public function get_categorias() {
        $consulta = $this->db->query("SELECT * FROM categorias ORDER BY nombre_categoria ASC");
        $categorias = array();
        while ($filas = $consulta->fetch(PDO::FETCH_ASSOC)) {
            $categorias[] = $filas;
        }
        return $categorias;
    }
    public function get_producto_por_id($id) {
        $sql = "SELECT p.*, c.nombre_categoria 
                FROM productos p 
                JOIN categorias c ON p.id_categoria = c.id_categoria 
                WHERE p.id_producto = :id LIMIT 1";
                
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        
        // Retornamos un solo registro, no un arreglo de registros
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    // --- NUEVOS MÉTODOS CRUD (POO) ---

    // Método para INSERTAR un nuevo producto
    public function insertar_producto($nombre, $categoria, $precio, $stock, $descripcion, $imagen) {
        try {
            $sql = "INSERT INTO productos (nombre, id_categoria, precio_base, stock, descripcion, imagen_url) 
                    VALUES (:nom, :cat, :pre, :stk, :desc, :img)";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':nom' => $nombre, ':cat' => $categoria, ':pre' => $precio, 
                ':stk' => $stock, ':desc' => $descripcion, ':img' => $imagen
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    // Método para ACTUALIZAR un producto existente
    public function actualizar_producto($id, $nombre, $categoria, $precio, $stock, $descripcion, $imagen) {
        try {
            $sql = "UPDATE productos SET nombre=:nom, id_categoria=:cat, precio_base=:pre, 
                    stock=:stk, descripcion=:desc, imagen_url=:img WHERE id_producto=:id";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':nom' => $nombre, ':cat' => $categoria, ':pre' => $precio, 
                ':stk' => $stock, ':desc' => $descripcion, ':img' => $imagen, ':id' => $id
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    // Método para ELIMINAR un producto
    public function eliminar_producto($id) {
        try {
            $sql = "DELETE FROM productos WHERE id_producto = :id";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([':id' => $id]);
        } catch (PDOException $e) {
            return false;
        }
    }

    
}
?>