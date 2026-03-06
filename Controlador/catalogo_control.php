<?php
// chispa/Controlador/catalogo_control.php

require_once("Modelo/producto_bean.php");
$producto_obj = new Producto_bean();

// 1. Obtener todas las categorías y todos los productos
$listaCategorias = $producto_obj->get_categorias_activas();
$todosLosProductos = $producto_obj->get_todos_productos();
// Invocamos la Vista
require_once("Vista/catalogo_view.php");
?>