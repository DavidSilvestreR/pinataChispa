<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Pedidos | Admin</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Montserrat:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
     <link rel="stylesheet" href="./css/styles.css">
    <link rel="stylesheet" href="./css/modal.css">

</head>
<body class="bg-light">

    <?php include 'Vista/admin/includes/sidebar.php'; ?>

    <main class="p-4" style="margin-left: 250px;">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold text-dark">Control de Pedidos</h2>
            <button class="btn btn-outline-secondary shadow-sm">
                <i class="fa-solid fa-download me-2"></i> Exportar
            </button>
        </div>

        <?php if(!empty($mensaje)): ?>
            <div class="alert alert-<?php echo $tipo_mensaje; ?> alert-dismissible fade show shadow-sm" role="alert">
                <?php echo $mensaje; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4"># Pedido</th>
                                <th>Cliente</th>
                                <th>Fecha</th>
                                <th>Total</th>
                                <th>Estado</th>
                                <th class="pe-4 text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($listaPedidos)): ?>
                                <?php foreach($listaPedidos as $p): ?>
                                    <tr>
                                        <td class="ps-4 fw-bold text-secondary">
                                            #<?php echo str_pad($p['id_pedido'], 4, '0', STR_PAD_LEFT); ?>
                                        </td>
                                        <td class="fw-medium text-dark">
                                            <i class="fa-regular fa-user text-muted me-2"></i><?php echo htmlspecialchars($p['cliente']); ?>
                                        </td>
                                        <td><?php echo date('d/m/Y h:i A', strtotime($p['fecha_pedido'])); ?></td>
                                        <td class="fw-bold text-success">$<?php echo number_format($p['total'], 2); ?></td>
                                        <td>
                                            <?php 
                                                // Lógica para el color del Badge
                                                $estado = strtolower($p['estado']);
                                                $badgeClass = 'bg-secondary';
                                                
                                                if($estado == 'pendiente') $badgeClass = 'bg-warning text-dark';
                                                if($estado == 'en proceso') $badgeClass = 'bg-primary';
                                                if($estado == 'entregado') $badgeClass = 'bg-success';
                                                if($estado == 'cancelado') $badgeClass = 'bg-danger';
                                            ?>
                                            <span class="badge <?php echo $badgeClass; ?> rounded-pill px-3 py-2">
                                                <?php echo ucfirst($estado); ?>
                                            </span>
                                        </td>
                                        <td class="pe-4 text-center">
                                            <a href="detalle_pedido.php?id=<?php echo $p['id_pedido']; ?>" class="btn btn-sm btn-light border text-primary me-1" title="Ver Detalles del Pedido">
                                                <i class="fa-solid fa-eye"></i>
                                            </a>
                                            <button class="btn btn-sm btn-light border text-warning" title="Cambiar Estado" 
                                                    onclick="abrirModalEstado(<?php echo $p['id_pedido']; ?>, '<?php echo $estado; ?>')" 
                                                    data-bs-toggle="modal" data-bs-target="#modalEstado">
                                                <i class="fa-solid fa-rotate"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        <i class="fa-solid fa-inbox fs-2 mb-3 d-block"></i>
                                        No hay pedidos registrados en el sistema.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <div class="modal fade" id="modalEstado" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered"> 
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-light">
                    <h5 class="modal-title fw-bold text-dark">
                        <i class="fa-solid fa-truck-fast text-primary me-2"></i>Actualizar Estado
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <form action="pedidos.php" method="POST">
                    <div class="modal-body p-4">
                        <input type="hidden" name="accion" value="actualizar_estado">
                        <input type="hidden" name="id_pedido" id="inputPedidoId">

                        <p class="mb-3">Selecciona el nuevo estado para el pedido <strong id="textoPedidoId" class="text-primary"></strong>:</p>

                        <select class="form-select form-select-lg" name="estado" id="inputEstado" required>
                            <option value="pendiente">Pendiente (Nuevo)</option>
                            <option value="en proceso">En Proceso (Fabricando/Preparando)</option>
                            <option value="entregado">Entregado / Finalizado</option>
                            <option value="cancelado">Cancelado</option>
                        </select>
                    </div>
                    
                    <div class="modal-footer bg-light border-0">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary fw-bold">Guardar Cambios</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Función para pasar los datos de la fila al Modal
        function abrirModalEstado(id, estadoActual) {
            document.getElementById('inputPedidoId').value = id;
            // Mostramos el ID formateado a 4 ceros en el texto
            document.getElementById('textoPedidoId').innerText = '#' + String(id).padStart(4, '0');
            document.getElementById('inputEstado').value = estadoActual;
        }
    </script>
</body>
</html>