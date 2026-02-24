<?php
// chispa/Modelo/usuario_bean.php
require_once("conexion.php");

class Usuario_bean {
    private $db;

    public function __construct() {
        // Al instanciar, obtenemos la conexión PDO
        $this->db = Conectar::conexion();
    }

    // Método para validar las credenciales de acceso
    public function validar_acceso($nombre_usuario, $password) {
        // 1. Buscamos al usuario en la BD
        $sql = "SELECT id_usuario, nombre_usuario, password_hash, rol 
                FROM usuarios 
                WHERE nombre_usuario = :usu LIMIT 1";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':usu' => $nombre_usuario]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // 2. Verificamos la contraseña contra el hash almacenado
        if ($user && password_verify($password, $user['password_hash'])) {
            // Retornamos los datos del usuario si todo es correcto
            return $user;
        }
        
        // Retornamos falso si falla
        return false;
    }
}
?>