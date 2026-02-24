<?php
// chispa/Controlador/catalogo_control.php

require_once("Modelo/producto_bean.php");

$producto_obj = new Producto_bean();

// Obtenemos los datos desde el Modelo
$datosCatalogo = $producto_obj->get_todos_productos();
$listaCategorias = $producto_obj->get_categorias();

// Invocamos la Vista
require_once("Vista/catalogo_view.php");
?>