<?php
// chispa/Controlador/dashboard_control.php
session_start();

// 1. Seguridad: Verificar si el usuario inició sesión
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// 2. Invocar al modelo
require_once("Modelo/dashboard_bean.php");

// 3. Crear objeto y obtener datos
$dash_obj = new Dashboard_bean();

$totalProductos = $dash_obj->get_total_productos();
$pedidosPendientes = $dash_obj->get_pedidos_pendientes();
$totalClientes = $dash_obj->get_total_clientes();
$ultimosPedidos = $dash_obj->get_pedidos_recientes();

// 4. Invocar a la vista (pasando los datos implícitamente)
require_once("Vista/admin/dashboard_view.php");
?>