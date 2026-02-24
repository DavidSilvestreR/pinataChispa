<?php
// chispa/Controlador/productos_control.php
session_start();

// 1. Seguridad: Verificar sesión
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// 2. Invocar el Modelo
require_once("Modelo/producto_bean.php");
$producto_obj = new Producto_bean();

$mensaje = "";
$tipo_mensaje = "";

// 3. Lógica para ELIMINAR (Viene por GET)
if (isset($_GET['borrar'])) {
    $id_borrar = $_GET['borrar'];
    if ($producto_obj->eliminar_producto($id_borrar)) {
        $mensaje = "¡Piñata eliminada correctamente!";
        $tipo_mensaje = "success";
    } else {
        $mensaje = "Error al eliminar el producto.";
        $tipo_mensaje = "error";
    }
}

// 4. Lógica para CREAR o EDITAR (Viene por POST desde el Modal)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $accion      = $_POST['accion']; // 'crear' o 'editar'
    $id_producto = $_POST['id_producto'] ?? null;
    $nombre      = $_POST['nombre'];
    $categoria   = $_POST['categoria'];
    $precio      = $_POST['precio'];
    $stock       = $_POST['stock'];
    $descripcion = $_POST['descripcion'];
    $imagen      = $_POST['imagen_url'];

    if ($accion == 'crear') {
        // Llamamos al método de insertar del Modelo
        if ($producto_obj->insertar_producto($nombre, $categoria, $precio, $stock, $descripcion, $imagen)) {
            $mensaje = "¡Nueva piñata agregada al catálogo!";
            $tipo_mensaje = "success";
        } else {
            $mensaje = "Error al guardar el producto.";
            $tipo_mensaje = "error";
        }
    } else if ($accion == 'editar') {
        // Llamamos al método de actualizar del Modelo
        if ($producto_obj->actualizar_producto($id_producto, $nombre, $categoria, $precio, $stock, $descripcion, $imagen)) {
            $mensaje = "¡Producto actualizado con éxito!";
            $tipo_mensaje = "success";
        } else {
            $mensaje = "Error al actualizar el producto.";
            $tipo_mensaje = "error";
        }
    }
}

// 5. Consultar los datos actualizados para mostrarlos en la tabla
$listaProductos = $producto_obj->get_todos_productos();
$categorias = $producto_obj->get_categorias();

// 6. Invocar la Vista
require_once("Vista/admin/productos_view.php");
?>