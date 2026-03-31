
//  -------------------------------------------------------------------------------------------------------------
//  ------------------------------------------------ INICIO menu_cabecera .JS -----------------------------------
//  ------------------------------------------------------------------------------------------------------------- 



// TITULO NAVEGACION MENU PC

    // Detecta el parámetro 'page' en la URL y marca el botón correspondiente como activo
    document.addEventListener('DOMContentLoaded', function() {

        // Obtiene los parámetros de la URL
        const params = new URLSearchParams(window.location.search);

        // Obtiene el valor de 'page', o 'inicio' si no está presente
        const page = params.get('pagina') || 'inicio';
    
    
        // Mapea el valor de 'page' al id del botón
        const pageToButton = {

        // TITULO BOTON INICIO PC
            
            // Si 'page' es 'inicio', se asigna el id 'boton_inicio'
            'inicio': 'boton_inicio',

        // TITULO BOTON PRODUCTOS PC

            // Si 'page' es 'productos', se asigna el id 'boton_productos'
            'productos': 'boton_productos',

                
        // TITULO BOTON EMPRESA PC

            // Si 'page' es 'empresa', se asigna el id 'boton_empresa'
            'empresa': 'boton_empresa',

        // TITULO BOTON CONTACTO PC

            // Si 'page' es 'contacto', se asigna el id 'boton_contacto'
            'contacto': 'boton_contacto'
        };
    
        // Marca el botón activo
        const botonId = pageToButton[page];
        if (botonId) {
            const boton = document.getElementById(botonId);
            if (boton) {
                boton.classList.add('active');
            }
        }
    });

// TITULO BOTON SUBPRODUCTOS PC       

    // Agrega un evento al botón de productos para mostrar/ocultar el submenú
    document.addEventListener('DOMContentLoaded', function() {
        const btn = document.getElementById('boton_productos');
        const navpc = document.querySelector('.productos_menu');
        if (btn && navpc) {
            btn.addEventListener('click', function() {
                navpc.classList.toggle('activo');
            });
        }
    });

// TITULO BOTONES PRODUCTOS SUBMENU PC

    // sin funcion

// TITULO ICONO AMBURGUESA

    // sin funcion

    
// TITULO NAVEGACION MENU MOVIL

    document.addEventListener('DOMContentLoaded', function() {
        const btn = document.getElementById('menu_amburguesa');
        const navpc = document.querySelector('.navegacion_amburguesa');
        if (btn && navpc) {
            btn.addEventListener('click', function() {
                navpc.classList.toggle('activo');
            });
        }
    });

/* TITULO BOTON INICIO MOVIL */

    // sin funcion

    
/* TITULO BOTON PRODUCTOS MOVIL */

    // función global para activar y desactivar submenu de productos
    function activarSubmenu(btn) {

        // Busca el contenedor padre .boton-contenedor
        const contenedor = btn.closest('.boton_productos');
        if (!contenedor) return;

/* TITULO BOTONES PRODUCTOS SUBMENU MOVIL */

        // Busca el submenu dentro del contenedor
        const submenu = contenedor.querySelector('.submenu');
        if (!submenu) return;
        submenu.classList.toggle('activo');
    }


// TITULO BOTON EMPRESA MOVIL

    // sin funcion


// TITULO BOTON CONTACTO MOVIL

    // sin funcion

//  -------------------------------------------------------------------------------------------------------------
//  -------------------------------------------------- FIN menu_cabecera .JS ------------------------------------
//  ------------------------------------------------------------------------------------------------------------- 
