<?php
// chispa/Controlador/inicio_control.php

// 1. Invoca al archivo modelo
require_once("Modelo/producto_bean.php");

// 2. Crea un objeto de la clase Producto_bean
$producto = new Producto_bean();

// 3. Obtiene los datos mediante el método y los guarda en una variable
$datosProductos = $producto->get_productos_destacados();

// 4. Invoca a la Vista y le pasa los datos implícitamente
require_once("Vista/inicio_view.php");

?>