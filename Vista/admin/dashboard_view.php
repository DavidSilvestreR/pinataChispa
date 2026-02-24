<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración | Chispa</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Montserrat:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body class="admin-body">

    <?php include 'Vista/admin/includes/sidebar.php'; ?>

    <main class="main-content">
        
        <header class="topbar">
            <h2>¡Hola, <?php echo htmlspecialchars($_SESSION['usuario']); ?>! 👋</h2>
            <div class="user-info">
                <span>Rol: <strong><?php echo ucfirst($_SESSION['rol']); ?></strong></span>
                <div class="avatar-circle">
                    <?php echo strtoupper(substr($_SESSION['usuario'], 0, 1)); ?>
                </div>
            </div>
        </header>

        <section class="kpi-grid">
            <div class="kpi-card blue">
                <div class="kpi-icon"><i class="fa-solid fa-boxes-stacked"></i></div>
                <div class="kpi-info">
                    <h3><?php echo $totalProductos; ?></h3>
                    <p>Productos en Catálogo</p>
                </div>
            </div>

            <div class="kpi-card orange">
                <div class="kpi-icon"><i class="fa-solid fa-clock"></i></div>
                <div class="kpi-info">
                    <h3><?php echo $pedidosPendientes; ?></h3>
                    <p>Pedidos Pendientes</p>
                </div>
            </div>

            <div class="kpi-card green">
                <div class="kpi-icon"><i class="fa-solid fa-users"></i></div>
                <div class="kpi-info">
                    <h3><?php echo $totalClientes; ?></h3>
                    <p>Clientes Totales</p>
                </div>
            </div>
        </section>

        <section class="recent-activity">
            <div class="section-header">
                <h3>Últimos Pedidos Recibidos</h3>
                <a href="pedidos.php" class="btn-primary" style="padding: 8px 15px; font-size: 0.9rem;">Ver Todos</a>
            </div>

            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th># Pedido</th>
                            <th>Cliente</th>
                            <th>Fecha</th>
                            <th>Estado</th>
                            <th>Total</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($ultimosPedidos)): ?>
                            <?php foreach($ultimosPedidos as $pedido): ?>
                                <tr>
                                    <td>#<?php echo str_pad($pedido['id_pedido'], 4, '0', STR_PAD_LEFT); ?></td>
                                    <td><?php echo htmlspecialchars($pedido['nombre']); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($pedido['fecha_pedido'])); ?></td>
                                    <td>
                                        <span class="status-badge <?php echo strtolower($pedido['estado']); ?>">
                                            <?php echo ucfirst($pedido['estado']); ?>
                                        </span>
                                    </td>
                                    <td><strong>$<?php echo number_format($pedido['total'], 2); ?></strong></td>
                                    <td>
                                        <a href="detalle_pedido.php?id=<?php echo $pedido['id_pedido']; ?>" class="action-btn" style="background-color: var(--primary-blue);" title="Ver Detalle"><i class="fa-solid fa-eye"></i></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="6" style="text-align:center;">No hay pedidos recientes.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

    </main>
</body>
</html>