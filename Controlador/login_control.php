<?php
// chispa/Controlador/login_control.php
session_start();

// Si ya hay una sesión activa, lo mandamos directo al dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

require_once("Modelo/usuario_bean.php");

$error = '';

// Verificamos si se envió el formulario
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario_input = trim($_POST['usuario']);
    $password_input = $_POST['password'];

    if (empty($usuario_input) || empty($password_input)) {
        $error = "Por favor ingresa usuario y contraseña.";
    } else {
        // Instanciamos el modelo (POO)
        $usuario_obj = new Usuario_bean();
        
        // Llamamos al método de validación
        $usuario_valido = $usuario_obj->validar_acceso($usuario_input, $password_input);

        if ($usuario_valido) {
            // LOGIN EXITOSO: Guardamos datos en sesión
            $_SESSION['user_id'] = $usuario_valido['id_usuario'];
            $_SESSION['usuario'] = $usuario_valido['nombre_usuario'];
            $_SESSION['rol']     = $usuario_valido['rol'];

            // Redirigimos al controlador del dashboard (que haremos después)
            header("Location: dashboard.php");
            exit;
        } else {
            // FALLA EL LOGIN
            $error = "Usuario o contraseña incorrectos.";
        }
    }
}

require_once("Vista/admin/login_view.php");
?>