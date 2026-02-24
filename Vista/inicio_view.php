<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>La Piñata de Chispa | Inicio</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Montserrat:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>

    <?php include 'Vista/includes/menu_publico.php'; ?>

    <!-- 1. Carousel (Slider) de Bootstrap -->
    <div id="carouselInicio" class="carousel slide mb-5" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselInicio" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#carouselInicio" data-bs-slide-to="1"></button>
        </div>
        <div class="carousel-inner">
            <!-- Slide 1 -->
            <div class="carousel-item active" style="height: 60vh; background-color: #555;">
                <img src="https://images.unsplash.com/photo-1513151233558-d860c5398176?q=80" class="d-block w-100 h-100" style="object-fit: cover;" alt="Fiesta">
                <div class="carousel-caption d-block bg-dark bg-opacity-50 rounded">
                    <h1 class="display-4 fw-bold">¡LA PIÑATA DE CHISPA!</h1>
                    <p class="fs-4">Alegría en cada detalle para tus mejores momentos.</p>
                    <a href="catalogo.php" class="btn btn-primary mt-3">Ver Catálogo Completo</a>
                </div>
            </div>
            <!-- Slide 2 -->
            <div class="carousel-item" style="height: 60vh; background-color: #555;">
                <img src="https://images.unsplash.com/photo-1513151233558-d860c5398176?q=80" class="d-block w-100 h-100" style="object-fit: cover;" alt="Celebración">
                <div class="carousel-caption d-block bg-dark bg-opacity-50 rounded">
                    <h1 class="display-4 fw-bold">Diseños Personalizados</h1>
                    <p class="fs-4">Hacemos realidad tus ideas para esa ocasión especial.</p>
                    <a href="catalogo.php" class="btn btn-primary mt-3">Explorar Diseños</a>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselInicio" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Anterior</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselInicio" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Siguiente</span>
        </button>
    </div>

    <!-- 2. Grid System de Bootstrap para Productos -->
    <section class="featured-products container">
        <h2 class="section-title text-center mb-5">¡Piñatas Populares!</h2>
        
        <div class="row">
            <?php if (!empty($datosProductos)): ?>
                <?php foreach ($datosProductos as $prod): ?>
                    <?php 
                        // Validar imagen
                        $img = !empty($prod['imagen_url']) ? $prod['imagen_url'] : 'https://via.placeholder.com/300x300?text=Sin+Imagen';
                    ?>
                    <!-- Columna Bootstrap: 12 en móvil, 6 en tablet, 3 en escritorio -->
                    <div class="col-12 col-md-6 col-lg-3 mb-4">
                        <article class="product-card h-100">
                            <div class="card-image">
                                <img src="<?php echo $img; ?>" alt="<?php echo $prod['nombre']; ?>">
                            </div>
                            <div class="card-info d-flex flex-column">
                                <span class="category"><?php echo $prod['nombre_categoria']; ?></span>
                                <h3><?php echo $prod['nombre']; ?></h3>
                                <p class="price">$<?php echo number_format($prod['precio_base'], 2); ?></p>
                                
                                <!-- Botón ajustado con clases Bootstrap -->
                                <button class="btn btn-primary mt-auto w-100" onclick="verCarrito()">
                                    <i class="fa-solid fa-cart-plus"></i> Lo quiero
                                </button>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <p class="text-center">No hay productos destacados por el momento.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Banner ajustado a contenedor -->
    <div class="container mb-5">
        <section class="promo-banner mx-0 w-100">
            <h2>¡Piñatas de Posadas! Diseños especiales</h2>
        </section>
    </div>

    
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>