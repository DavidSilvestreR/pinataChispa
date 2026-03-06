<?php
// chispa/Controlador/usuarios_control.php
session_start();

// Seguridad: Solo el Administrador puede ver esta página
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] != 'admin') {
    header("Location: dashboard.php");
    exit;
}

require_once("Modelo/usuario_bean.php");
$usuario_obj = new Usuario_bean();

$mensaje = "";
$tipo_mensaje = "";

// ELIMINAR (GET)
if (isset($_GET['borrar'])) {
    $id_borrar = $_GET['borrar'];
    if ($id_borrar == $_SESSION['user_id']) {
        $mensaje = "No puedes eliminar tu propia cuenta mientras estás en sesión.";
        $tipo_mensaje = "danger";
    } else {
        if ($usuario_obj->eliminar_usuario($id_borrar)) {
            $mensaje = "Usuario eliminado del sistema.";
            $tipo_mensaje = "success";
        }
    }
}

// CREAR O EDITAR (POST)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $accion = $_POST['accion'];
    $id_usuario = $_POST['id_usuario'] ?? null;
    $nombre = trim($_POST['nombre']);
    $rol = $_POST['rol'];
    $password = $_POST['password'];

    if ($accion == 'crear') {
        $resultado = $usuario_obj->insertar_usuario($nombre, $password, $rol);
        if ($resultado == "ok") {
            $mensaje = "¡Usuario registrado exitosamente!";
            $tipo_mensaje = "success";
        } elseif ($resultado == "existe") {
            $mensaje = "Ese nombre de usuario ya está en uso. Elige otro.";
            $tipo_mensaje = "warning";
        }
    } else if ($accion == 'editar') {
        if ($usuario_obj->actualizar_usuario($id_usuario, $nombre, $password, $rol)) {
            $mensaje = "Datos del usuario actualizados.";
            $tipo_mensaje = "success";
        }
    }
}

// Consultar datos actualizados
$listaUsuarios = $usuario_obj->get_todos_usuarios();

// Invocar Vista
require_once("Vista/admin/usuarios_view.php");
?>