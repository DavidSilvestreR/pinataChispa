<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo Interactivo | La Piñata de Chispa</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Montserrat:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css">

    <style>
        .catalog-header { background-color: var(--primary-blue, #154c91); color: white; text-align: center; }
        .catalog-header h1 { font-family: 'Montserrat', sans-serif; font-weight: 800; }
        .scroll-categorias::-webkit-scrollbar { display: none; }
        .scroll-categorias { -ms-overflow-style: none; scrollbar-width: none; }
        .card-hover { transition: transform 0.3s ease, box-shadow 0.3s ease; }
        .card-hover:hover { transform: translateY(-5px); box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important; }
        [v-cloak] { display: none; }
        
        /* Mejoras visuales para la paginación activa de Bootstrap */
        .pagination .page-item.active .page-link {
            background-color: var(--primary-blue, #154c91);
            border-color: var(--primary-blue, #154c91);
        }
        .pagination .page-link { color: var(--primary-blue, #154c91); cursor: pointer; }
    </style>
</head>
<body class="bg-light">

    <?php include 'Vista/includes/menu_publico.php'; ?>

    <div class="catalog-header py-5 shadow-sm mb-4 mb-lg-5">
        <div class="container">
            <h1 class="display-5 mb-2">Catálogo de Productos</h1>
            <p class="lead mb-0">Encuentra la piñata perfecta al instante.</p>
        </div>
    </div>

    <main id="app" class="container mb-5" v-cloak>
        <div class="row g-4">
            
            <aside class="col-lg-3">
                <div class="sticky-top" style="top: 100px; z-index: 10;">
                    <h4 class="fw-bold mb-3 d-none d-lg-block" style="color: var(--primary-blue, #154c91);">Categorías</h4>
                    
                    <div class="d-flex flex-nowrap flex-lg-column overflow-x-auto gap-2 pb-2 scroll-categorias" style="-webkit-overflow-scrolling: touch;">
                        
                        <button @click="seleccionarCategoria('todas')" 
                                :class="['btn text-start text-nowrap', categoriaActiva === 'todas' ? 'btn-primary shadow-sm' : 'btn-light border bg-white']"
                                :style="categoriaActiva === 'todas' ? 'background-color: var(--primary-blue); border-color: var(--primary-blue);' : ''">
                            <i class="fa-solid fa-layer-group me-2" :class="categoriaActiva === 'todas' ? '' : 'text-muted'"></i> Mostrar Todo
                        </button>
                        
                        <button v-for="cat in categorias" :key="cat.id_categoria" 
                                @click="seleccionarCategoria(cat.id_categoria)"
                                :class="['btn text-start text-nowrap', categoriaActiva === cat.id_categoria ? 'btn-primary shadow-sm' : 'btn-light border bg-white']"
                                :style="categoriaActiva === cat.id_categoria ? 'background-color: var(--primary-blue); border-color: var(--primary-blue);' : ''">
                            <i class="fa-solid fa-angle-right me-2 d-none d-lg-inline" :class="categoriaActiva === cat.id_categoria ? 'text-white' : 'text-muted'"></i> 
                            {{ cat.nombre_categoria }}
                        </button>

                    </div>
                </div>
            </aside>

            <section class="col-lg-9">
                
                <div class="mb-4">
                    <div class="input-group input-group-lg shadow-sm">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
                        <input type="text" class="form-control border-start-0" v-model="busqueda" placeholder="Buscar por nombre, temática, color...">
                        <button v-if="busqueda !== ''" @click="busqueda = ''" class="btn btn-outline-secondary border-start-0 bg-white border" type="button">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                </div>

                <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4">
                    <div class="col" v-for="prod in productosPaginados" :key="prod.id_producto">
                        <div class="card h-100 border-0 shadow-sm rounded-4 card-hover overflow-hidden">
                            <img :src="prod.imagen_url ? prod.imagen_url : 'https://via.placeholder.com/300x300?text=Sin+Imagen'" 
                                 class="card-img-top object-fit-cover" :alt="prod.nombre" style="height: 220px; background-color: #f8f9fa;">
                            
                            <div class="card-body d-flex flex-column p-4">
                                <div class="mb-2">
                                    <span class="badge bg-info bg-opacity-10 text-primary text-uppercase px-2 py-1" style="font-size: 0.7rem;">
                                        {{ prod.nombre_categoria }}
                                    </span>
                                </div>
                                <h5 class="card-title fw-bold text-dark mb-1">{{ prod.nombre }}</h5>
                                <p class="card-text fw-bold fs-4 mt-auto mb-3" style="color: var(--accent-red, #d32f2f);">
                                    ${{ formatPrecio(prod.precio_base) }}
                                </p>
                                <a :href="'detalle.php?id=' + prod.id_producto" class="btn btn-primary w-100 rounded-pill fw-semibold shadow-sm" style="background-color: var(--primary-blue); border: none;">
                                    <i class="fa-solid fa-eye me-1"></i> Ver Detalles
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <nav v-if="totalPaginas > 1" aria-label="Paginación de productos" class="mt-5">
                    <ul class="pagination justify-content-center">
                        <li class="page-item" :class="{ disabled: paginaActual === 1 }">
                            <a class="page-link shadow-sm rounded-start-pill px-3" @click="cambiarPagina(paginaActual - 1)">
                                <i class="fa-solid fa-chevron-left"></i> Anterior
                            </a>
                        </li>
                        
                        <li class="page-item" v-for="pagina in totalPaginas" :key="pagina" :class="{ active: paginaActual === pagina }">
                            <a class="page-link shadow-sm" @click="cambiarPagina(pagina)">{{ pagina }}</a>
                        </li>
                        
                        <li class="page-item" :class="{ disabled: paginaActual === totalPaginas }">
                            <a class="page-link shadow-sm rounded-end-pill px-3" @click="cambiarPagina(paginaActual + 1)">
                                Siguiente <i class="fa-solid fa-chevron-right"></i>
                            </a>
                        </li>
                    </ul>
                </nav>

                <div v-if="productosFiltrados.length === 0" class="text-center py-5">
                    <i class="fa-solid fa-ghost text-muted mb-3" style="font-size: 4rem;"></i>
                    <h4 class="text-muted fw-bold">No se encontraron piñatas</h4>
                    <p class="text-secondary">Intenta con otros términos de búsqueda o cambia de categoría.</p>
                    <button @click="limpiarFiltros" class="btn btn-outline-primary mt-3 rounded-pill px-4">Ver todo el catálogo</button>
                </div>

            </section>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
    <script src="js/catalog.js"></script>

    <script>
        // Importamos 'watch' para estar atentos a cambios en los filtros
        const { createApp, ref, computed, watch } = Vue;

        createApp({
            setup() {
                const productos = ref(<?php echo json_encode($todosLosProductos); ?>);
                const categorias = ref(<?php echo json_encode($listaCategorias); ?>);
                
                const categoriaActiva = ref('todas');
                const busqueda = ref('');

                // 1. NUEVAS VARIABLES PARA PAGINACIÓN
                const paginaActual = ref(1);
                const itemsPorPagina = 10; // Muestra 10 piñatas por página

                // 2. Filtro principal (igual que antes)
                const productosFiltrados = computed(() => {
                    let resultado = productos.value;

                    if (categoriaActiva.value !== 'todas') {
                        resultado = resultado.filter(p => p.id_categoria == categoriaActiva.value);
                    }

                    if (busqueda.value.trim() !== '') {
                        const termino = busqueda.value.toLowerCase();
                        resultado = resultado.filter(p => {
                            return p.nombre.toLowerCase().includes(termino) || 
                                   p.nombre_categoria.toLowerCase().includes(termino) ||
                                   (p.descripcion && p.descripcion.toLowerCase().includes(termino));
                        });
                    }

                    return resultado;
                });

                // 3. NUEVA LÓGICA: Calcular el total de páginas (ej. 25 productos = 3 páginas)
                const totalPaginas = computed(() => {
                    return Math.ceil(productosFiltrados.value.length / itemsPorPagina);
                });

                // 4. NUEVA LÓGICA: Cortar los productos para mostrar solo los 10 correspondientes a la página actual
                const productosPaginados = computed(() => {
                    const inicio = (paginaActual.value - 1) * itemsPorPagina;
                    const fin = inicio + itemsPorPagina;
                    return productosFiltrados.value.slice(inicio, fin); // Retorna solo el "pedazo" de arreglo
                });

                // 5. NUEVA LÓGICA: Si cambia la categoría o el usuario busca algo, resetear a la página 1
                watch([categoriaActiva, busqueda], () => {
                    paginaActual.value = 1;
                });

                // Métodos
                const cambiarPagina = (pagina) => {
                    if (pagina >= 1 && pagina <= totalPaginas.value) {
                        paginaActual.value = pagina;
                        // Opcional: Hacer scroll suave hacia arriba al cambiar de página
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    }
                };

                const seleccionarCategoria = (id) => {
                    categoriaActiva.value = id;
                };

                const limpiarFiltros = () => {
                    categoriaActiva.value = 'todas';
                    busqueda.value = '';
                };

                const formatPrecio = (precio) => {
                    return parseFloat(precio).toLocaleString('es-MX', { minimumFractionDigits: 2 });
                };

                return {
                    categorias,
                    categoriaActiva,
                    busqueda,
                    productosFiltrados,
                    productosPaginados, // Exponemos el arreglo paginado al HTML
                    paginaActual,
                    totalPaginas,
                    cambiarPagina,
                    seleccionarCategoria,
                    limpiarFiltros,
                    formatPrecio
                }
            }
        }).mount('#app');
    </script>
</body>
</html>