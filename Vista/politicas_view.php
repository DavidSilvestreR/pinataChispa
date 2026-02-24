<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Información y Políticas | La Piñata de Chispa</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Montserrat:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/styles.css">
     <link rel="stylesheet" href="css/site/politicas.css">
    
</head>
<body class="bg-light">

    <?php include 'Vista/includes/menu_publico.php'; ?>

    <header class="politicas-header py-5 shadow-sm mb-4 mb-lg-5">
        <div class="container px-3">
            <?php if($tipo_politica == 'faq'): ?>
                <h1 class="display-6 fw-bold mb-2">Preguntas Frecuentes (FAQ)</h1>
                <p class="lead mb-0">Resolvemos tus dudas más comunes de forma rápida.</p>
            <?php elseif($tipo_politica == 'guia'): ?>
                <h1 class="display-6 fw-bold mb-2">Guía de Medidas y Materiales</h1>
                <p class="lead mb-0">Conoce los tamaños de nuestras creaciones y elige la ideal para tu evento.</p>
            <?php else: ?>
                <h1 class="display-6 fw-bold mb-2">Políticas de Privacidad y Venta</h1>
                <p class="lead mb-0">Transparencia y seguridad en cada una de tus compras.</p>
            <?php endif; ?>
        </div>
    </header>

    <main class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4 p-md-5">

                        <?php if($tipo_politica == 'faq'): ?>
                            <h3 class="fw-bold mb-4" style="color: var(--primary-blue, #154c91);">¿Tienes dudas?</h3>
                            
                            <div class="accordion" id="accordionFAQ">
                                <?php foreach($faqs as $index => $faq): ?>
                                    <div class="accordion-item mb-3 border rounded">
                                        <h2 class="accordion-header" id="heading<?php echo $index; ?>">
                                            <button class="accordion-button <?php echo $index === 0 ? '' : 'collapsed'; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo $index; ?>" aria-expanded="<?php echo $index === 0 ? 'true' : 'false'; ?>" aria-controls="collapse<?php echo $index; ?>">
                                                <i class="fa-solid fa-circle-question me-2 text-primary"></i> <?php echo $faq['pregunta']; ?>
                                            </button>
                                        </h2>
                                        <div id="collapse<?php echo $index; ?>" class="accordion-collapse collapse <?php echo $index === 0 ? 'show' : ''; ?>" aria-labelledby="heading<?php echo $index; ?>" data-bs-parent="#accordionFAQ">
                                            <div class="accordion-body text-muted lh-base">
                                                <?php echo $faq['respuesta']; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                        <?php elseif($tipo_politica == 'guia'): ?>
                            <h3 class="fw-bold mb-4" style="color: var(--primary-blue, #154c91);">Tamaños Estándar</h3>
                            <p class="text-muted mb-4">Revisa nuestra tabla de referencias. Ten en cuenta que al ser un producto artesanal, las medidas pueden variar ligeramente.</p>

                            <div class="d-none d-md-block table-responsive">
                                <table class="table table-hover table-bordered align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Tamaño</th>
                                            <th>Altura Aprox.</th>
                                            <th>Capacidad de Dulces</th>
                                            <th>Uso Recomendado</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($medidas as $medida): ?>
                                            <tr>
                                                <td class="fw-bold text-primary"><?php echo $medida['tamaño']; ?></td>
                                                <td><?php echo $medida['altura']; ?></td>
                                                <td><span class="badge bg-secondary"><?php echo $medida['capacidad']; ?></span></td>
                                                <td class="text-muted"><?php echo $medida['uso']; ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-block d-md-none">
                                <?php foreach($medidas as $medida): ?>
                                    <div class="card mb-3 border-light shadow-sm bg-light">
                                        <div class="card-body">
                                            <h5 class="card-title fw-bold text-primary border-bottom pb-2 mb-3">
                                                <i class="fa-solid fa-box-open me-2"></i><?php echo $medida['tamaño']; ?>
                                            </h5>
                                            <p class="mb-2">
                                                <strong><i class="fa-solid fa-ruler-vertical text-muted me-2"></i>Altura:</strong> 
                                                <?php echo $medida['altura']; ?>
                                            </p>
                                            <p class="mb-3">
                                                <strong><i class="fa-solid fa-candy-cane text-muted me-2"></i>Capacidad:</strong> 
                                                <span class="badge bg-secondary"><?php echo $medida['capacidad']; ?></span>
                                            </p>
                                            <div class="p-3 bg-white rounded border">
                                                <p class="mb-0 text-muted small">
                                                    <strong><i class="fa-solid fa-circle-info me-1"></i> Uso:</strong> <?php echo $medida['uso']; ?>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                        <?php else: ?>
                            <h3 class="fw-bold mb-4" style="color: var(--primary-blue, #154c91);">Términos y Condiciones</h3>
                            
                            <div class="text-muted" style="line-height: 1.8;">
                                <h5 class="text-dark fw-bold mt-4"><i class="fa-solid fa-shield-halved me-2 text-primary"></i> 1. Políticas de Anticipos</h5>
                                <p>Para iniciar cualquier proyecto personalizado o pedido mayor a $500 MXN, se requiere un anticipo del 50% del valor total. El resto deberá liquidarse al momento de la entrega o envío.</p>

                                <h5 class="text-dark fw-bold mt-4"><i class="fa-solid fa-truck-fast me-2 text-primary"></i> 2. Entregas y Envíos</h5>
                                <p>Las entregas en nuestro taller no tienen costo extra. Si requieres envío a domicilio, este se cotiza mediante plataformas de paquetería local (como Uber Flash o DiDi Entrega) y el costo es asumido por el cliente.</p>

                                <h5 class="text-dark fw-bold mt-4"><i class="fa-solid fa-rotate-left me-2 text-primary"></i> 3. Cancelaciones y Reembolsos</h5>
                                <p>Al tratarse de productos artesanales y, en su mayoría, personalizados, <strong class="text-danger">no hay devoluciones del anticipo</strong> si el pedido es cancelado por el cliente con menos de 72 horas antes de la fecha de entrega acordada.</p>

                                <h5 class="text-dark fw-bold mt-4"><i class="fa-solid fa-user-lock me-2 text-primary"></i> 4. Aviso de Privacidad</h5>
                                <p>Tus datos personales, de contacto y de envío recopilados en nuestros formularios son utilizados única y exclusivamente para gestionar tu pedido y garantizar la entrega. No compartimos tu información con terceros.</p>
                            </div>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>