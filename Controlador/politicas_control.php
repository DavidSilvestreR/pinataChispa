<?php
// chispa/Controlador/politicas_control.php

// 1. Detectar qué vista mostrar (Por defecto mostramos 'faq')
$tipo_politica = isset($_GET['tipo']) ? $_GET['tipo'] : 'faq';

// 2. Simulación de datos para las vistas dinámicas

// Datos para las Preguntas Frecuentes
$faqs = [
    [
        "pregunta" => "¿Con cuánto tiempo de anticipación debo pedir mi piñata personalizada?", 
        "respuesta" => "Para diseños 100% personalizados o en 3D, requerimos al menos 10 a 15 días de anticipación. Para modelos de catálogo, 5 días hábiles suelen ser suficientes."
    ],
    [
        "pregunta" => "¿Realizan envíos a domicilio?", 
        "respuesta" => "Sí, hacemos entregas dentro de la zona metropolitana. El costo de envío depende de tu código postal y del tamaño de la piñata. También puedes recogerla en nuestro taller."
    ],
    [
        "pregunta" => "¿Las piñatas ya vienen rellenas de dulces?", 
        "respuesta" => "Por defecto, nuestras piñatas se entregan vacías. Sin embargo, en la sección de 'Cotizaciones' puedes solicitar nuestro paquete que incluye dulces y juguetes básicos."
    ],
    [
        "pregunta" => "¿De qué materiales están hechas?", 
        "respuesta" => "Trabajamos con métodos tradicionales: cartón reciclado de alta resistencia, engrudo, papel periódico, papel de china, crepé y acabados en foami o impresiones según el nivel de detalle requerido."
    ]
];

// Datos para la Guía de Medidas
$medidas = [
    ["tamaño" => "Pequeña (Mini)", "altura" => "40 cm - 50 cm", "capacidad" => "1 a 2 kg", "uso" => "Decoración de mesas, sesiones de fotos o piñatas personales."],
    ["tamaño" => "Mediana (Estándar)", "altura" => "70 cm - 80 cm", "capacidad" => "3 a 4 kg", "uso" => "Cumpleaños infantiles y fiestas familiares (15-20 niños)."],
    ["tamaño" => "Grande (Jumbo)", "altura" => "100 cm - 120+ cm", "capacidad" => "5 a 8 kg", "uso" => "Eventos masivos, posadas, escuelas y eventos corporativos."]
];

// 3. Invocar la vista
require_once("Vista/politicas_view.php");
?>