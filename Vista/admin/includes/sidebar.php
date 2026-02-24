<?php
$pagina_actual = basename($_SERVER['PHP_SELF']);
?>
<aside class="sidebar">
    <div class="sidebar-header">
        <i class="fa-solid fa-horse-head"></i>
        <span>ADMIN CHISPA</span>
    </div>
    
    <nav class="sidebar-nav">
        <ul>
            <li><a href="dashboard.php" class="<?php echo ($pagina_actual == 'dashboard.php') ? 'active' : ''; ?>"><i class="fa-solid fa-gauge"></i> Dashboard</a></li>
            <li><a href="productos.php" class="<?php echo ($pagina_actual == 'productos.php') ? 'active' : ''; ?>"><i class="fa-solid fa-box-open"></i> Productos</a></li>
            <li><a href="pedidos.php" class="<?php echo ($pagina_actual == 'pedidos.php') ? 'active' : ''; ?>"><i class="fa-solid fa-clipboard-list"></i> Pedidos</a></li>
            <li><a href="clientes.php" class="<?php echo ($pagina_actual == 'clientes.php') ? 'active' : ''; ?>"><i class="fa-solid fa-users"></i> Clientes</a></li>
            
            <?php if(isset($_SESSION['rol']) && $_SESSION['rol'] == 'admin'): ?>
                <li><a href="usuarios.php" class="<?php echo ($pagina_actual == 'usuarios.php') ? 'active' : ''; ?>"><i class="fa-solid fa-user-shield"></i> Usuarios (CMS)</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <div class="sidebar-footer">
        <a href="logout.php" class="btn-logout"><i class="fa-solid fa-right-from-bracket"></i> Cerrar Sesión</a>
    </div>
</aside>