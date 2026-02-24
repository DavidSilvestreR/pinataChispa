<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galería | La Piñata de Chispa</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Montserrat:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="css/styles.css">
    
    <style>
        .galeria-header {
            background-color: var(--primary-blue, #154c91);
            color: white;
            padding: 60px 20px;
            text-align: center;
        }
        .galeria-header h1 { font-family: 'Montserrat', sans-serif; font-weight: 800; }
        
        /* Efecto hover para las imágenes de proyectos */
        .proyecto-card { transition: transform 0.3s ease, box-shadow 0.3s ease; cursor: pointer; }
        .proyecto-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.15) !important; }
        
        .star-rating { color: #f1c40f; } /* Amarillo para las estrellas */
    </style>
</head>
<body class="bg-light">

    <?php include 'Vista/includes/menu_publico.php'; ?>

    <header class="galeria-header shadow-sm mb-5">
        <div class="container">
            <?php if($tipo_galeria == 'proyectos'): ?>
                <h1>Galería Completa de Proyectos</h1>
                <p class="lead">Un vistazo a las sonrisas que hemos construido con papel y colores.</p>
            <?php else: ?>
                <h1>Casos de Éxito</h1>
                <p class="lead">Lo que nuestros clientes opinan sobre el trabajo de La Piñata de Chispa.</p>
            <?php endif; ?>
        </div>
    </header>

    <main class="container mb-5">
        
        <?php if($tipo_galeria == 'proyectos'): ?>
            <div class="row g-4">
                <?php foreach($proyectos as $item): ?>
                    <div class="col-sm-6 col-md-4 col-lg-4">
                        <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden proyecto-card">
                            <img src="<?php echo $item['img']; ?>" class="card-img-top object-fit-cover" alt="<?php echo $item['titulo']; ?>" style="height: 250px;">
                            <div class="card-body text-center">
                                <span class="badge bg-primary bg-opacity-10 text-primary mb-2"><?php echo $item['categoria']; ?></span>
                                <h5 class="card-title fw-bold text-dark mb-0"><?php echo $item['titulo']; ?></h5>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

        <?php else: ?>
            <div class="row g-4 justify-content-center">
                <?php foreach($testimonios as $testimonio): ?>
                    <div class="col-md-6 col-lg-5">
                        <div class="card h-100 border-0 shadow-sm rounded-4">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="bg-primary text-white rounded-circle d-flex justify-content-center align-items-center fw-bold fs-5 me-3" style="width: 50px; height: 50px;">
                                        <?php echo strtoupper(substr($testimonio['cliente'], 0, 1)); ?>
                                    </div>
                                    <div>
                                        <h5 class="fw-bold mb-0 text-dark"><?php echo $testimonio['cliente']; ?></h5>
                                        <div class="star-rating small">
                                            <?php 
                                            // Imprimir estrellas según la calificación
                                            for($i=1; $i<=5; $i++) {
                                                if($i <= $testimonio['estrellas']) echo '<i class="fa-solid fa-star"></i>';
                                                else echo '<i class="fa-regular fa-star"></i>';
                                            }
                                            ?>
                                        </div>
                                    </div>
                                </div>
                                <p class="card-text text-muted fst-italic">"<?php echo $testimonio['comentario']; ?>"</p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="text-center mt-5">
                <h4 class="fw-bold mb-3" style="color: var(--primary-blue, #154c91);">¿Listo para ser nuestro próximo caso de éxito?</h4>
                <a href="cotizaciones.php?tipo=personalizada" class="btn btn-primary btn-lg rounded-pill px-4 shadow-sm">Cotizar mi Piñata</a>
            </div>
        <?php endif; ?>
        
    </main>

    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>