<header class="navbar">
    <div class="logo">
        <a href="index.php" style="text-decoration:none; color:inherit;">
            <i class="fa-solid fa-horse-head"></i> LA PIÑATA<br>DE CHISPA
        </a>
    </div>
    
    <nav class="main-nav">
        <ul class="nav-links">
            <li><a href="index.php">Inicio</a></li>
            
            <li class="dropdown-parent">
                <a href="catalogo.php" class="active">Catálogo <i class="fa-solid fa-chevron-down nav-arrow"></i></a>
                <ul class="dropdown">
                    <li><a href="catalogo.php?cat=clasicas">Piñatas Clásicas</a></li>
                    <li><a href="catalogo.php?cat=tematicas">Piñatas Temáticas/Personalizadas</a></li>
                    <li><a href="catalogo.php?cat=3d">Piñatas 3D/Esculturas</a></li>
                    <li><a href="catalogo.php?cat=kits">Kits y Complementos</a></li>
                    <li><a href="catalogo.php?cat=bases">Bases y Dulceros</a></li>
                </ul>
            </li>

            <li class="dropdown-parent">
                <a href="#">Cotizaciones <i class="fa-solid fa-chevron-down nav-arrow"></i></a>
                <ul class="dropdown">
                    <li><a href="cotizaciones.php?tipo=personalizada">Formulario de Piñatas Personalizadas</a></li>
                    <li><a href="cotizaciones.php?tipo=basica">Decoración Básica</a></li>
                </ul>
            </li>

            <li class="dropdown-parent">
                <a href="#">Galería <i class="fa-solid fa-chevron-down nav-arrow"></i></a>
                <ul class="dropdown">
                    <li><a href="galeria.php?tipo=proyectos">Galería Completa de Proyectos</a></li>
                    <li><a href="galeria.php?tipo=testimonios">Casos de Éxito (Testimonios)</a></li>
                </ul>
            </li>

            <li class="dropdown-parent">
            <a href="#">Políticas <i class="fa-solid fa-chevron-down nav-arrow"></i></a>
            <ul class="dropdown">
                <li><a href="politicas.php?tipo=faq">Preguntas Frecuentes (FAQ)</a></li>
                <li><a href="politicas.php?tipo=guia">Guía de Medidas y Materiales</a></li>
                <li><a href="politicas.php?tipo=privacidad">Políticas de Privacidad y Venta</a></li>
            </ul>
        </li>
        </ul>
    </nav>

    <div class="nav-actions">
        <a href="login.php" class="icon-btn" title="Acceso CMS"><i class="fa-regular fa-user"></i></a>
        <div class="cart-icon" onclick="verCarrito()">
            <i class="fa-solid fa-cart-shopping"></i>
            <span id="cart-count">0</span>
        </div>
    </div>

    <!-- Botón Hamburguesa para Móvil -->
    <div class="menu-toggle" id="mobile-menu">
        <span class="bar"></span>
        <span class="bar"></span>
        <span class="bar"></span>
    </div>
</header>