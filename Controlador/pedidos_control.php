<?php
// chispa/Controlador/pedidos_control.php
session_start();

// 1. Seguridad: Verificar sesión
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require_once("Modelo/pedido_bean.php");
$pedido_obj = new Pedido_bean();

$mensaje = "";
$tipo_mensaje = "";

// 2. Procesar actualización de estado (POST)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['accion']) && $_POST['accion'] == 'actualizar_estado') {
    $id_pedido = $_POST['id_pedido'];
    $nuevo_estado = $_POST['estado'];

    if ($pedido_obj->actualizar_estado($id_pedido, $nuevo_estado)) {
        $mensaje = "El estado del pedido #".str_pad($id_pedido, 4, '0', STR_PAD_LEFT)." ha sido actualizado a: <strong>".ucfirst($nuevo_estado)."</strong>.";
        $tipo_mensaje = "success";
    } else {
        $mensaje = "Hubo un error al actualizar el estado del pedido.";
        $tipo_mensaje = "danger";
    }
}

// 3. Consultar datos
$listaPedidos = $pedido_obj->get_todos_pedidos();

// 4. Invocar Vista
require_once("Vista/admin/pedidos_view.php");
?>