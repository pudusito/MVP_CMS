
//  -------------------------------------------------------------------------------------------------------------
//  ------------------------------------------------ INICIO inicio_sesion .JS -----------------------------------
//  ------------------------------------------------------------------------------------------------------------- 



// TITULO CONTENEDOR INICIO DE SESION

    // sin funcion


// TITULO MARCO FORMULARIO INICIO DE SESION

    // sin funcion


// TITULO LOGO INICIO SESION

    // sin funcion


// TITULO TITULO INICIO SESION

    // sin funcion


// TITULO INPUTS INICIO SESION

    // sin funcion


// TITULO BOTON INICIAR SESION

    // sin funcion


// TITULO BOTON VOLVER A INICIO

    // sin funcion


// TITULO MENSAJE SESION CERRADA

    // funcion para cerrar el mensaje de sesión cerrada y eliminar el parámetro de la URL
    document.addEventListener('DOMContentLoaded', function() {

        // obtener el id del botón de cerrar
        var btnCerrar = document.getElementById('cerrarModalExitoSesionCerrada');
        // obtener el modal del mensaje de sesión cerrada
        var modal = document.querySelector('.mensaje_sesion_cerrada_modal');

        // si el botón de cerrar y el modal existen
        if (btnCerrar && modal) {

            // agregar un evento de clic al botón de cerrar
            btnCerrar.onclick = function() {

                // ocultar el modal del mensaje de sesión cerrada
                modal.style.display = 'none';

                // si el navegador soporta la función replaceState, eliminar el parámetro 'sesion_cerrada' de la URL
                if (window.history.replaceState) {
                    // crear un objeto URL con la URL actual de la página
                    const url = new URL(window.location);
                    // eliminar el parámetro 'sesion_cerrada' de la URL
                    url.searchParams.delete('sesion_cerrada');
                    // reemplazar el estado actual de la historia del navegador con la nueva URL sin el parámetro
                    window.history.replaceState({}, document.title, url.pathname + url.search);
                }
            }
        }
    });


    
//  -------------------------------------------------------------------------------------------------------------
//  -------------------------------------------------- FIN inicio_sesion .JS ------------------------------------
//  ------------------------------------------------------------------------------------------------------------- 


