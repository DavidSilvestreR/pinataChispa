<?php
// chispa/Modelo/conexion.php
class Conectar {
    // Método estático para conectar a la base de datos mediante PDO
    public static function conexion() {
        try {
            $conectar = new PDO("mysql:host=localhost;dbname=pinataChispa;charset=utf8", "root", "");
            $conectar->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $conectar;
        } catch (PDOException $e) {
            print "Error!: " . $e->getMessage() . "<br/>";
            die();
        }
    }
}
?>