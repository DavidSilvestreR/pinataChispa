<?php
// chispa/Controlador/detalle_control.php

require_once("Modelo/producto_bean.php");

// 1. Validar que recibimos un ID por la URL
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id_producto = $_GET['id'];
    
    // 2. Instanciar el modelo y buscar el producto
    $producto_obj = new Producto_bean();
    $producto = $producto_obj->get_producto_por_id($id_producto);

    // 3. Validar si el producto realmente existe en la BD
    if ($producto) {
        // Producto encontrado, cargamos la vista
        require_once("Vista/detalle_view.php");
    } else {
        // El ID no existe en la BD
        echo "<h2>Error: El producto no existe o fue eliminado.</h2>";
        echo "<a href='catalogo.php'>Volver al catálogo</a>";
    }
} else {
    // Si alguien entra a detalle.php sin un ID, lo regresamos al catálogo
    header("Location: catalogo.php");
    exit;
}
?>