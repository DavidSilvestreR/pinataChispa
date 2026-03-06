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
    public function get_todos_usuarios() {
        $consulta = $this->db->query("SELECT id_usuario, nombre_usuario, rol, fecha_creacion FROM usuarios ORDER BY id_usuario ASC");
        $usuarios = array();
        while ($fila = $consulta->fetch(PDO::FETCH_ASSOC)) {
            $usuarios[] = $fila;
        }
        return $usuarios;
    }

    public function insertar_usuario($nombre, $password, $rol) {
        try {
            $check = $this->db->prepare("SELECT id_usuario FROM usuarios WHERE nombre_usuario = :nom");
            $check->execute([':nom' => $nombre]);
            if ($check->rowCount() > 0) return "existe";

            $hash = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO usuarios (nombre_usuario, password_hash, rol) VALUES (:nom, :pass, :rol)";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([':nom' => $nombre, ':pass' => $hash, ':rol' => $rol]) ? "ok" : "error";
        } catch (PDOException $e) {
            return "error";
        }
    }

    public function actualizar_usuario($id, $nombre, $password, $rol) {
        try {
            if (!empty($password)) {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $sql = "UPDATE usuarios SET nombre_usuario=:nom, rol=:rol, password_hash=:pass WHERE id_usuario=:id";
                $stmt = $this->db->prepare($sql);
                return $stmt->execute([':nom' => $nombre, ':rol' => $rol, ':pass' => $hash, ':id' => $id]);
            } else {
                $sql = "UPDATE usuarios SET nombre_usuario=:nom, rol=:rol WHERE id_usuario=:id";
                $stmt = $this->db->prepare($sql);
                return $stmt->execute([':nom' => $nombre, ':rol' => $rol, ':id' => $id]);
            }
        } catch (PDOException $e) {
            return false;
        }
    }

    public function eliminar_usuario($id) {
        try {
            $sql = "DELETE FROM usuarios WHERE id_usuario = :id";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([':id' => $id]);
        } catch (PDOException $e) {
            return false;
        }
    }
}
?>