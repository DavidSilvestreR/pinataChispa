<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo Completo | La Piñata de Chispa</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Montserrat:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/site/catalogo.css">
</head>
<body>

    <?php include 'Vista/includes/menu_publico.php'; ?>

    <div class="catalog-header py-5 shadow-sm mb-4 mb-lg-5">
        <div class="container">
            <h1 class="display-5 mb-2">Catálogo de Productos</h1>
            <p class="lead mb-0">Explora nuestras creaciones y encuentra la piñata ideal para tu evento.</p>
        </div>
    </div>

    <main class="container mb-5">
        <div class="row g-4">
            
            <aside class="col-lg-3">
                <div class="sticky-top" style="top: 100px; z-index: 10;">
                    
                    <h4 class="fw-bold mb-3 d-none d-lg-block" style="color: var(--primary-blue, #154c91);">
                        Categorías
                    </h4>
                    
                    <ul class="nav nav-pills flex-nowrap flex-lg-column overflow-x-auto gap-2 pb-2 scroll-categorias" style="-webkit-overflow-scrolling: touch;">
                        
                        <li class="nav-item">
                            <a class="nav-link active fw-semibold text-nowrap" href="catalogo.php" style="background-color: var(--primary-blue, #154c91);">
                                <i class="fa-solid fa-layer-group me-2 d-none d-lg-inline"></i> Mostrar Todo
                            </a>
                        </li>
                        
                        <?php foreach($listaCategorias as $cat): ?>
                            <li class="nav-item">
                                <a class="nav-link text-dark fw-medium text-nowrap border bg-white shadow-sm" href="#">
                                    <i class="fa-solid fa-angle-right me-2 text-muted d-none d-lg-inline"></i> 
                                    <?php echo htmlspecialchars($cat['nombre_categoria']); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>

                    </ul>
                </div>
            </aside>

            <section class="col-lg-9">
                
                <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4">
                    
                    <?php if (!empty($datosCatalogo)): ?>
                        <?php foreach ($datosCatalogo as $prod): ?>
                            <?php 
                                $img = !empty($prod['imagen_url']) ? $prod['imagen_url'] : 'https://via.placeholder.com/300x300?text=Sin+Imagen';
                            ?>
                            <div class="col">
                                <div class="card h-100 border-0 shadow-sm rounded-4 card-hover overflow-hidden">
                                    
                                    <img src="<?php echo $img; ?>" class="card-img-top object-fit-cover" alt="<?php echo htmlspecialchars($prod['nombre']); ?>" style="height: 220px; background-color: #f8f9fa;">
                                    
                                    <div class="card-body d-flex flex-column p-4">
                                        <div class="mb-2">
                                            <span class="badge bg-info bg-opacity-10 text-primary text-uppercase px-2 py-1" style="font-size: 0.7rem; letter-spacing: 0.5px;">
                                                <?php echo htmlspecialchars($prod['nombre_categoria']); ?>
                                            </span>
                                        </div>
                                        
                                        <h5 class="card-title fw-bold text-dark mb-1">
                                            <?php echo htmlspecialchars($prod['nombre']); ?>
                                        </h5>
                                        
                                        <p class="card-text fw-bold fs-4 mt-auto mb-3" style="color: var(--accent-red, #d32f2f);">
                                            $<?php echo number_format($prod['precio_base'], 2); ?>
                                        </p>
                                        
                                        <a href="detalle.php?id=<?php echo $prod['id_producto']; ?>" class="btn btn-primary w-100 rounded-pill fw-semibold shadow-sm" style="background-color: var(--primary-blue, #154c91); border: none;">
                                            <i class="fa-solid fa-eye me-1"></i> Ver Detalles
                                        </a>
                                    </div>
                                    
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col-12 text-center py-5">
                            <i class="fa-solid fa-box-open text-muted mb-3" style="font-size: 4rem;"></i>
                            <h4 class="text-muted fw-bold">Próximamente más modelos</h4>
                            <p class="text-secondary">No se encontraron productos en esta categoría por el momento.</p>
                        </div>
                    <?php endif; ?>

                </div>
            </section>

        </div>
    </main>
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>