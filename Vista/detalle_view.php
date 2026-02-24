<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $producto['nombre']; ?> | La Piñata de Chispa</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Montserrat:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>

    <?php include 'Vista/includes/menu_publico.php'; ?>

    <main class="container my-5">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Inicio</a></li>
                <li class="breadcrumb-item"><a href="catalogo.php" class="text-decoration-none">Catálogo</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?php echo $producto['nombre_categoria']; ?></li>
            </ol>
        </nav>

        <div class="row gx-5">
            <div class="col-md-6 mb-4 mb-md-0">
                <?php 
                    $img = !empty($producto['imagen_url']) ? $producto['imagen_url'] : 'https://via.placeholder.com/600x600?text=Sin+Imagen';
                ?>
                <img src="<?php echo $img; ?>" alt="<?php echo $producto['nombre']; ?>" class="img-fluid rounded shadow-sm w-100">
            </div>

            <div class="col-md-6">
                <span class="badge bg-info text-dark mb-2"><?php echo $producto['nombre_categoria']; ?></span>
                
                <h1 class="display-5 fw-bold mb-3"><?php echo $producto['nombre']; ?></h1>
                
                <p class="h2 text-danger fw-bold mb-4">$<?php echo number_format($producto['precio_base'], 2); ?> MXN</p>
                
                <div class="mb-4">
                    <h3 class="h5 text-muted border-bottom pb-2">Descripción de la Piñata</h3>
                    <p class="lead fs-6"><?php echo !empty($producto['descripcion']) ? $producto['descripcion'] : 'Una hermosa piñata elaborada a mano con materiales tradicionales. Ideal para llenar de alegría tu evento.'; ?></p>
                </div>

                <div class="bg-light p-3 rounded mb-4">
                    <p class="mb-2"><i class="fa-solid fa-box"></i> <strong>Stock disponible:</strong> 
                        <span class="<?php echo $producto['stock'] > 0 ? 'text-success fw-bold' : 'text-danger fw-bold'; ?>">
                            <?php echo $producto['stock'] > 0 ? $producto['stock'] . ' unidades' : 'Agotado'; ?>
                        </span>
                    </p>
                    <p class="mb-0"><i class="fa-solid fa-wand-magic-sparkles"></i> <strong>Personalizable:</strong> 
                        <?php echo isset($producto['es_personalizado']) && $producto['es_personalizado'] ? 'Sí, requiere cotización previa.' : 'No, diseño estándar.'; ?>
                    </p>
                </div>

                <?php if($producto['stock'] > 0): ?>
                    <div class="d-flex align-items-center gap-3 flex-wrap">
                        <div class="d-flex align-items-center">
                            <label for="cantidad" class="me-2 fw-bold">Cantidad:</label>
                            <input type="number" id="cantidad" name="cantidad" value="1" min="1" max="<?php echo $producto['stock']; ?>" class="form-control" style="width: 80px;">
                        </div>
                        <button class="btn btn-primary btn-lg flex-grow-1" onclick="verCarrito()">
                            <i class="fa-solid fa-cart-plus"></i> Añadir al Carrito
                        </button>
                    </div>
                <?php else: ?>
                    <div class="d-grid gap-2">
                        <button class="btn btn-secondary btn-lg" disabled>
                            Producto Agotado
                        </button>
                        <a href="cotizaciones.php" class="btn btn-outline-primary">Solicitar sobre pedido</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <script src="js/main.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>