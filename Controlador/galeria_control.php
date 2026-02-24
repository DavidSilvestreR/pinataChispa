<?php
// chispa/Controlador/galeria_control.php

// 1. Detectar qué vista mostrar (Por defecto mostramos 'proyectos')
$tipo_galeria = isset($_GET['tipo']) ? $_GET['tipo'] : 'proyectos';

// 2. Simulación de datos (En un escenario ideal, esto vendría de Modelo/galeria_bean.php)
$proyectos = [
    ["titulo" => "Spiderman 3D", "categoria" => "Superhéroes", "img" => "https://images.unsplash.com/photo-1608889175123-8ee362201f81?q=80&w=600&auto=format&fit=crop"],
    ["titulo" => "Castillo Congelado", "categoria" => "Princesas", "img" => "https://images.unsplash.com/photo-1518834107812-67b0b7c58434?q=80&w=600&auto=format&fit=crop"],
    ["titulo" => "Estrella Tradicional", "categoria" => "Clásicas", "img" => "https://images.unsplash.com/photo-1545042746-150241db1b69?q=80&w=600&auto=format&fit=crop"],
    ["titulo" => "Número 5 Neón", "categoria" => "Números", "img" => "https://images.unsplash.com/photo-1516962215378-7fa2e137ae93?q=80&w=600&auto=format&fit=crop"],
    ["titulo" => "Burrito Arcoíris", "categoria" => "Tradicionales", "img" => "https://images.unsplash.com/photo-1566450653303-2614cbb292ea?q=80&w=600&auto=format&fit=crop"],
    ["titulo" => "Dinosaurio T-Rex", "categoria" => "Animales", "img" => "https://images.unsplash.com/photo-1569982175971-d92b01cf8694?q=80&w=600&auto=format&fit=crop"]
];

$testimonios = [
    ["cliente" => "Claudia Ramírez", "comentario" => "La piñata de Spiderman quedó increíble, los niños no querían romperla de lo bonita que estaba. ¡Excelente servicio!", "estrellas" => 5],
    ["cliente" => "Roberto Gómez", "comentario" => "Pedimos el paquete de decoración básica y nos ahorró muchísimo tiempo. Todo combinaba perfecto.", "estrellas" => 5],
    ["cliente" => "Patricia Soto", "comentario" => "La estrella tradicional que pedimos para nuestra posada estuvo enorme y muy resistente. Súper recomendados.", "estrellas" => 4],
    ["cliente" => "Fernando Ruiz", "comentario" => "Gran atención al detalle. Pedí un diseño muy específico de un videojuego y lo replicaron a la perfección.", "estrellas" => 5]
];

// 3. Invocar la vista
require_once("Vista/galeria_view.php");
?>