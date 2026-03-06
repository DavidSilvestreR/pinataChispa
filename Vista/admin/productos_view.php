<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Productos | Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Montserrat:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
     <link rel="stylesheet" href="./css/styles.css">
    <link rel="stylesheet" href="./css/modal.css">

     
</head>
<body class="admin-body">

    <?php include 'Vista/admin/includes/sidebar.php'; ?>

    <main class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="h3 mb-0 text-gray-800">Inventario de Piñatas</h2>
            <button onclick="abrirModal('crear')" class="btn btn-primary">
                <i class="fa-solid fa-plus"></i> Nuevo Producto
            </button>
        </div>

        <?php if(!empty($mensaje)): ?>
            <div class="alert <?php echo $tipo_mensaje == 'success' ? 'alert-success' : 'alert-danger'; ?> alert-dismissible fade show" role="alert">
                <?php echo $mensaje; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="card shadow mb-4">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Imagen</th>
                        <th>Nombre</th>
                        <th>Categoría</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($listaProductos as $p): ?>
                        <tr>
                            <td>#<?php echo $p['id_producto']; ?></td>
                            <td>
                                <?php $img = !empty($p['imagen_url']) ? $p['imagen_url'] : 'https://via.placeholder.com/40'; ?>
                                <img src="<?php echo $img; ?>" alt="img" class="rounded" style="width: 40px; height: 40px; object-fit: cover;">
                            </td>
                            <td><?php echo htmlspecialchars($p['nombre']); ?></td>
                            <td><span class="badge bg-info text-dark"><?php echo $p['nombre_categoria']; ?></span></td>
                            <td>$<?php echo number_format($p['precio_base'], 2); ?></td>
                            <td>
                                <span class="badge <?php echo $p['stock'] < 3 ? 'bg-danger' : 'bg-success'; ?>">
                                    <?php echo $p['stock']; ?> pzas
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-warning text-white me-1" onclick='abrirModal("editar", <?php echo json_encode($p); ?>)' title="Editar">
                                    <i class="fa-solid fa-pen"></i>
                                </button>
                                
                                <a href="productos.php?borrar=<?php echo $p['id_producto']; ?>" 
                                   class="btn btn-sm btn-danger" 
                                   onclick="return confirm('¿Seguro que quieres borrar la piñata: <?php echo $p['nombre']; ?>?');" title="Eliminar">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
            </div>
        </div>
    </main>

    <!-- Modal Bootstrap -->
    <div class="modal fade" id="modalProducto" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitulo">Agregar Nueva Piñata</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
            <form action="productos.php" method="POST" novalidate>
                <input type="hidden" name="accion" id="formAccion" value="crear">
                <input type="hidden" name="id_producto" id="formId">

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nombre:</label>
                                <input type="text" class="form-control" name="nombre" id="inputNombre">
                    </div>
                            <div class="col-md-6">
                                <label class="form-label">Categoría:</label>
                                <select class="form-select" name="categoria" id="inputCategoria">
                            <?php foreach($categorias as $cat): ?>
                                <option value="<?php echo $cat['id_categoria']; ?>">
                                    <?php echo $cat['nombre_categoria']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                            <div class="col-md-6">
                                <label class="form-label">Precio ($):</label>
                                <input type="number" class="form-control" step="0.01" name="precio" id="inputPrecio">
                    </div>
                            <div class="col-md-6">
                                <label class="form-label">Stock Inicial:</label>
                                <input type="number" class="form-control" name="stock" id="inputStock">
                    </div>
                            <div class="col-12">
                                <label class="form-label">URL de la Imagen:</label>
                                <input type="text" class="form-control" name="imagen_url" id="inputImagen" placeholder="Ej: http://misitio.com/img.jpg">
                    </div>
                            <div class="col-12">
                                <label class="form-label">Descripción:</label>
                                <textarea class="form-control" name="descripcion" id="inputDesc" rows="3"></textarea>
                    </div>
                </div>

                        <div class="mt-4 text-end">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn-primary">Guardar Piñata</button>
                </div>
            </form>
        </div>
    </div>
        </div>
    </div>

    <script>
        // Variable para guardar la instancia del modal de Bootstrap
        let modalBootstrap;

        // Inicializar cuando el DOM esté listo
        document.addEventListener('DOMContentLoaded', function() {
            modalBootstrap = new bootstrap.Modal(document.getElementById('modalProducto'));
        });
        
        function abrirModal(modo, producto = null) {
            if (modo === 'editar' && producto) {
                // MODO EDICIÓN: Llenar el formulario con los datos
                document.getElementById('modalTitulo').innerText = 'Editar Piñata';
                document.getElementById('formAccion').value = 'editar';
                document.getElementById('formId').value = producto.id_producto;
                
                document.getElementById('inputNombre').value = producto.nombre;
                document.getElementById('inputCategoria').value = producto.id_categoria;
                document.getElementById('inputPrecio').value = producto.precio_base;
                document.getElementById('inputStock').value = producto.stock;
                document.getElementById('inputImagen').value = producto.imagen_url;
                document.getElementById('inputDesc').value = producto.descripcion;
            } else {
                // MODO CREAR: Limpiar el formulario
                document.getElementById('modalTitulo').innerText = 'Agregar Nueva Piñata';
                document.getElementById('formAccion').value = 'crear';
                document.getElementById('formId').value = '';
                document.querySelector('form').reset();
            }

            // Mostrar el modal usando la API de Bootstrap
            modalBootstrap.show();
        }
    </script>
   <script src="./bootstrap/js/bootstrap.bundle.min.js"></script>
   <script src="./js/productos.js"></script>
</body>
</html>