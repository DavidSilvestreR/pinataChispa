/* ==========================================================================
   SCRIPTS PRINCIPALES - LA PIÑATA DE CHISPA
   ========================================================================== */

document.addEventListener('DOMContentLoaded', () => {
    initCardHoverEffects();
    initScrollReveal();
    initStickyNavbar();
    initSmoothScroll();
    initMobileMenu();
});

/**
 * 1. EFECTO HOVER EN TARJETAS (Catálogo Público)
 * Añade una clase cuando el mouse entra y sale para manejar sombras y elevación.
 */
function initCardHoverEffects() {
    const cards = document.querySelectorAll('.product-card');

    cards.forEach(card => {
        card.addEventListener('mouseenter', () => {
            // Levantamos la tarjeta y aumentamos sombra
            card.style.transform = "translateY(-10px) scale(1.02)";
            card.style.boxShadow = "0 15px 30px rgba(0,0,0,0.15)";
            
            // Animamos la imagen interna
            const img = card.querySelector('.card-image img');
            if(img) {
                img.style.transform = "scale(1.1)";
            }
        });

        card.addEventListener('mouseleave', () => {
            // Regresamos al estado original
            card.style.transform = "translateY(0) scale(1)";
            card.style.boxShadow = "0 2px 15px rgba(0,0,0,0.05)";
            
            const img = card.querySelector('.card-image img');
            if(img) {
                img.style.transform = "scale(1)";
            }
        });
    });
}

/**
 * 2. SCROLL REVEAL (Aparición suave)
 * Hace que los elementos aparezcan flotando cuando el usuario hace scroll hacia abajo.
 */
function initScrollReveal() {
    const elementsToReveal = document.querySelectorAll('.reveal-hidden');

    // Si no hay elementos con esta clase, salimos de la función
    if (elementsToReveal.length === 0) return;

    const observerOptions = {
        threshold: 0.15, // Se activa cuando el 15% del elemento es visible en pantalla
        rootMargin: "0px 0px -50px 0px"
    };

    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('reveal-active');
                observer.unobserve(entry.target); // Dejar de observar una vez que ya apareció
            }
        });
    }, observerOptions);

    elementsToReveal.forEach(el => {
        observer.observe(el);
    });
}

/**
 * 3. NAVBAR PEGAJOSO (Sticky Header)
 * Cambia el estilo del menú cuando haces scroll hacia abajo.
 */
function initStickyNavbar() {
    const navbar = document.querySelector('.navbar');
    
    // Si estamos en el admin, puede que no haya navbar pública
    if (!navbar) return; 

    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });
}

/**
 * 4. SMOOTH SCROLL (Navegación suave)
 * Para que al dar click en enlaces internos (ej. "Ver Catálogo") baje suavemente.
 */
function initSmoothScroll() {
    // Selecciona todos los enlaces que empiezan con "#"
    const links = document.querySelectorAll('a[href^="#"]');
    
    links.forEach(link => {
        link.addEventListener('click', function(e) {
            const targetId = this.getAttribute('href');
            
            // Ignorar si es solo href="#"
            if (targetId === '#') return; 

            const targetElement = document.querySelector(targetId);
            
            if (targetElement) {
                e.preventDefault();
                window.scrollTo({
                    top: targetElement.offsetTop - 80, // -80px compensa el menú fijo superior
                    behavior: 'smooth'
                });
            }
        });
    });
}

/**
 * 6. MENÚ RESPONSIVO (Móvil)
 */
function initMobileMenu() {
    const menuToggle = document.querySelector('#mobile-menu');
    const nav = document.querySelector('.main-nav');

    if (menuToggle && nav) {
        menuToggle.addEventListener('click', () => {
            menuToggle.classList.toggle('is-active');
            nav.classList.toggle('active');
        });

        // Manejo de submenús (Dropdowns) en móvil
        const dropdownLinks = nav.querySelectorAll('.dropdown-parent > a');
        
        dropdownLinks.forEach(link => {
            link.addEventListener('click', (e) => {
                // Solo aplicamos esta lógica en pantallas pequeñas
                if (window.innerWidth <= 768) {
                    // Prevenir navegación para abrir el menú primero
                    e.preventDefault();
                    
                    const dropdown = link.nextElementSibling; // El elemento ul.dropdown
                    if (dropdown) {
                        dropdown.classList.toggle('active');
                        link.classList.toggle('open'); // Para rotar la flecha
                    }
                }
            });
        });

        // Cerrar menú al hacer click en enlaces internos (que no sean desplegables)
        const navLinks = nav.querySelectorAll('a');
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth <= 768 && !link.parentElement.classList.contains('dropdown-parent')) {
                    menuToggle.classList.remove('is-active');
                    nav.classList.remove('active');
                }
            });
        });
    }
}

/**
 * 5. FUNCIONES AUXILIARES
 */
function verCarrito() {
    alert("¡Tu carrito de 'La Piñata de Chispa' está listo para llenarse!");
}