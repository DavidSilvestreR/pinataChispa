<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios | Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Montserrat:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
     <link rel="stylesheet" href="./css/styles.css">
     <link rel="stylesheet" href="./css/modal.css">
    
</head>
<body class="bg-light">

    <?php include 'Vista/admin/includes/sidebar.php'; ?>

    <main class="p-4" style="margin-left: 250px;">
        
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
            <div>
                <h2 class="fw-bold text-dark mb-0">Equipo de Trabajo</h2>
                <p class="text-muted small mb-0">Gestiona los accesos al CMS (Administradores y Empleados).</p>
            </div>
            <button class="btn btn-primary shadow-sm px-4" onclick="abrirModal('crear')" data-bs-toggle="modal" data-bs-target="#modalUsuario">
                <i class="fa-solid fa-user-plus me-2"></i> Dar de Alta
            </button>
        </div>

        <?php if(!empty($mensaje)): ?>
            <div class="alert alert-<?php echo $tipo_mensaje; ?> alert-dismissible fade show shadow-sm" role="alert">
                <?php echo $mensaje; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="d-none d-md-block card shadow-sm border-0 rounded-4">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">ID</th>
                                <th>Usuario</th>
                                <th>Rol de Acceso</th>
                                <th>Fecha de Alta</th>
                                <th class="pe-4 text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($listaUsuarios as $u): ?>
                                <tr>
                                    <td class="ps-4 text-secondary fw-semibold">#<?php echo $u['id_usuario']; ?></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-3 fw-bold">
                                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <?php echo strtoupper(substr($u['nombre_usuario'], 0, 1)); ?>
                                            </div>
                                            <?php echo htmlspecialchars($u['nombre_usuario']); ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge <?php echo $u['rol'] == 'admin' ? 'bg-success' : 'bg-info text-dark'; ?> text-uppercase px-2 py-1">
                                            <?php echo $u['rol']; ?>
                                        </span>
                                    </td>
                                    <td class="text-muted">
                                        <i class="fa-regular fa-calendar me-1"></i> <?php echo date('d/m/Y', strtotime($u['fecha_creacion'] ?? 'now')); ?>
                                    </td>
                                    <td class="pe-4 text-center">
                                        <button class="btn btn-sm btn-light border text-warning me-1" onclick='abrirModal("editar", <?php echo json_encode($u); ?>)' data-bs-toggle="modal" data-bs-target="#modalUsuario">
                                            <i class="fa-solid fa-pen"></i>
                                        </button>
                                        
                                        <?php if($u['id_usuario'] != $_SESSION['user_id']): ?>
                                            <a href="usuarios.php?borrar=<?php echo $u['id_usuario']; ?>" class="btn btn-sm btn-light border text-danger" onclick="return confirm('¿Eliminar acceso a <?php echo htmlspecialchars($u['nombre_usuario']); ?>?');">
                                                <i class="fa-solid fa-trash"></i>
                                            </a>
                                        <?php else: ?>
                                            <button class="btn btn-sm btn-light border text-muted" disabled><i class="fa-solid fa-trash"></i></button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="d-block d-md-none">
            <?php foreach($listaUsuarios as $u): ?>
                <div class="card mb-3 border-0 shadow-sm rounded-4">
                    <div class="card-body d-flex justify-content-between align-items-center p-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold fs-5" style="width: 45px; height: 45px;">
                                <?php echo strtoupper(substr($u['nombre_usuario'], 0, 1)); ?>
                            </div>
                            <div>
                                <h6 class="mb-1 fw-bold text-dark"><?php echo htmlspecialchars($u['nombre_usuario']); ?></h6>
                                <span class="badge <?php echo $u['rol'] == 'admin' ? 'bg-success' : 'bg-info text-dark'; ?> text-uppercase" style="font-size: 0.65rem;">
                                    <?php echo $u['rol']; ?>
                                </span>
                            </div>
                        </div>
                        
                        <div class="d-flex flex-column gap-2">
                            <button class="btn btn-sm btn-warning text-white rounded-circle" style="width: 32px; height: 32px;" onclick='abrirModal("editar", <?php echo json_encode($u); ?>)' data-bs-toggle="modal" data-bs-target="#modalUsuario">
                                <i class="fa-solid fa-pen"></i>
                            </button>
                            <?php if($u['id_usuario'] != $_SESSION['user_id']): ?>
                                <a href="usuarios.php?borrar=<?php echo $u['id_usuario']; ?>" class="btn btn-sm btn-danger text-white rounded-circle d-flex justify-content-center align-items-center" style="width: 32px; height: 32px;" onclick="return confirm('¿Eliminar acceso a <?php echo htmlspecialchars($u['nombre_usuario']); ?>?');">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    </main>

    <div class="modal fade" id="modalUsuario" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered"> 
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header bg-primary text-white border-0 rounded-top-4">
                    <h5 class="modal-title fw-bold" id="modalTitulo"><i class="fa-solid fa-user-shield me-2"></i>Nuevo Usuario</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <form action="usuarios.php" method="POST" id="formUsuario" class="needs-validation" novalidate>
                    <div class="modal-body p-4">
                        <input type="hidden" name="accion" id="formAccion" value="crear">
                        <input type="hidden" name="id_usuario" id="formId">

                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" name="nombre" id="inputNombre" required placeholder="Ej. ventas_juan">
                            <label for="inputNombre">Nombre de Usuario (Login)</label>
                            <div class="invalid-feedback">
                                Por favor, ingresa un nombre de usuario.
                            </div>
                        </div>

                        <div class="form-floating mb-3">
                            <select class="form-select" name="rol" id="inputRol" required>
                                <option value="" selected disabled>Selecciona un nivel de acceso</option>
                                <option value="empleado">Empleado (Solo ver pedidos/catálogo)</option>
                                <option value="admin">Administrador (Control Total)</option>
                            </select>
                            <label for="inputRol">Nivel de Acceso</label>
                            <div class="invalid-feedback">
                                Por favor, selecciona un nivel de acceso.
                            </div>
                        </div>

                        <div class="form-floating mb-1">
                            <input type="password" class="form-control" name="password" id="inputPass" placeholder="••••••••">
                            <label for="inputPass">Contraseña</label>
                            <div class="invalid-feedback">
                                Por favor, ingresa una contraseña.
                            </div>
                        </div>
                        <div id="passHelp" class="form-text text-muted mb-3" style="display:none; font-size: 0.8rem;">
                            <i class="fa-solid fa-circle-info text-primary"></i> Deja en blanco para conservar la contraseña actual.
                        </div>
                    </div>
                    
                    <div class="modal-footer bg-light border-0 rounded-bottom-4">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary fw-bold px-4">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="./js/addUser.js"> </script>
</body>
</html>