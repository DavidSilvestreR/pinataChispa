<?php
// chispa/Controlador/cotizaciones_control.php

// 1. Detectar qué vista mostrar (Por defecto mostramos 'personalizada')
$tipo_cotizacion = isset($_GET['tipo']) ? $_GET['tipo'] : 'personalizada';

$mensaje = "";
$tipo_mensaje = "";

// 2. Procesar el formulario si se envió por POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Recibir datos básicos
    $nombre = $_POST['nombre'] ?? '';
    $email = $_POST['email'] ?? '';
    $telefono = $_POST['telefono'] ?? '';
    
    // Aquí podrías instanciar un Modelo (ej. Cotizacion_bean) para guardar en base de datos.
    // Por ahora, simulamos el éxito del envío:
    
    $mensaje = "¡Gracias, " . htmlspecialchars($nombre) . "! Hemos recibido tu solicitud de cotización. Nos pondremos en contacto contigo al correo " . htmlspecialchars($email) . " muy pronto.";
    $tipo_mensaje = "success";
}

// 3. Invocar la vista
require_once("Vista/cotizaciones_view.php");
?>