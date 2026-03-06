<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cotizaciones | La Piñata de Chispa</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Montserrat:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/site/cotizaciones.css">
</head>
<body class="bg-light">

    <?php include 'Vista/includes/menu_publico.php'; ?>

    <header class="cotizacion-header shadow-sm mb-5">
        <div class="container">
            <?php if($tipo_cotizacion == 'personalizada'): ?>
                <h1>Diseñamos la Piñata de tus Sueños</h1>
                <p class="lead">Llena el formulario y cuéntanos tu idea para cotizar un diseño 100% único.</p>
            <?php else: ?>
                <h1>Paquetes de Decoración Básica</h1>
                <p class="lead">Dale color y alegría a tu evento con nuestros paquetes estandarizados.</p>
            <?php endif; ?>
        </div>
    </header>

    <main class="container mb-5">
        
        <?php if(!empty($mensaje)): ?>
            <div class="alert alert-<?php echo $tipo_mensaje; ?> alert-dismissible fade show shadow-sm" role="alert">
                <i class="fa-solid fa-check-circle me-2"></i> <?php echo $mensaje; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-body p-4 p-md-5">
                        
                        <?php if($tipo_cotizacion == 'personalizada'): ?>
                            <h3 class="fw-bold mb-4" style="color: var(--primary-blue, #154c91);">Formulario de Solicitud</h3>
                            <p class="text-muted small mb-4">Los campos marcados con * son obligatorios.</p>
                            
                            <form action="cotizaciones.php?tipo=personalizada" method="POST" novalidate>
                                <h5 class="fw-semibold mb-3 border-bottom pb-2">1. Datos de Contacto</h5>
                                <div class="row g-3 mb-4">
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Tu Nombre" required>
                                            <label for="nombre">Nombre Completo *</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="tel" class="form-control" id="telefono" name="telefono" placeholder="Teléfono" required>
                                            <label for="telefono">Teléfono / WhatsApp *</label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-floating">
                                            <input type="email" class="form-control" id="email" name="email" placeholder="correo@ejemplo.com" required>
                                            <label for="email">Correo Electrónico *</label>
                                        </div>
                                    </div>
                                </div>

                                <h5 class="fw-semibold mb-3 border-bottom pb-2">2. Detalles de la Piñata</h5>
                                <div class="row g-3 mb-4">
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="tematica" name="tematica" placeholder="Ej. Spiderman, Boda..." required>
                                            <label for="tematica">Temática o Personaje *</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="date" class="form-control" id="fecha" name="fecha" required>
                                            <label for="fecha">Fecha del Evento *</label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-semibold">Tipo de Acabado (Opcional)</label>
                                        <select class="form-select" name="acabado">
                                            <option value="tradicional">Tradicional (Papel de China)</option>
                                            <option value="3d">Escultura 3D (Relieve detallado)</option>
                                            <option value="impreso">Con detalles impresos de alta calidad</option>
                                            <option value="otro">Aún no lo sé, necesito asesoría</option>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-floating">
                                            <textarea class="form-control" id="detalles" name="detalles" placeholder="Describe tu idea" style="height: 120px" required></textarea>
                                            <label for="detalles">Describe tu idea, colores, tamaño aproximado... *</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="text-end mt-4">
                                    <button type="submit" class="btn btn-brand btn-lg px-5 rounded-pill shadow-sm">
                                        Enviar Solicitud <i class="fa-solid fa-paper-plane ms-2"></i>
                                    </button>
                                </div>
                            </form>

                        <?php else: ?>
                            <h3 class="fw-bold mb-4" style="color: var(--primary-blue, #154c91);">Nuestros Paquetes</h3>
                            <p class="text-muted mb-4">Selecciona el paquete que mejor se adapte a tu celebración.</p>

                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="card h-100 border-primary">
                                        <div class="card-header bg-primary text-white text-center fw-bold py-3">
                                            Paquete "Chispa"
                                        </div>
                                        <div class="card-body text-center">
                                            <h4 class="card-title fw-bold text-dark">$1,500 MXN</h4>
                                            <ul class="list-unstyled mt-3 mb-4 text-start">
                                                <li class="mb-2"><i class="fa-solid fa-check text-success me-2"></i> 1 Piñata Clásica</li>
                                                <li class="mb-2"><i class="fa-solid fa-check text-success me-2"></i> 20 Dulceros sencillos</li>
                                                <li class="mb-2"><i class="fa-solid fa-check text-success me-2"></i> 1 Letrero "Felicidades"</li>
                                            </ul>
                                            <button class="btn btn-outline-primary w-100 rounded-pill">Me interesa</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card h-100 border-danger">
                                        <div class="card-header bg-danger text-white text-center fw-bold py-3">
                                            Paquete "Fiesta Total"
                                        </div>
                                        <div class="card-body text-center">
                                            <h4 class="card-title fw-bold text-dark">$3,200 MXN</h4>
                                            <ul class="list-unstyled mt-3 mb-4 text-start">
                                                <li class="mb-2"><i class="fa-solid fa-check text-success me-2"></i> 1 Piñata Personalizada (3D)</li>
                                                <li class="mb-2"><i class="fa-solid fa-check text-success me-2"></i> 40 Dulceros premium</li>
                                                <li class="mb-2"><i class="fa-solid fa-check text-success me-2"></i> Decoración de mesa principal</li>
                                            </ul>
                                            <button class="btn btn-danger w-100 rounded-pill">Me interesa</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
    <script src="js/cotizaciones.js"></script>
</body>
</html>