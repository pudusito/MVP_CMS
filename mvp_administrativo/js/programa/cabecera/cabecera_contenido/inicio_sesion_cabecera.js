
//  -------------------------------------------------------------------------------------------------------------
//  ------------------------------------------------ INICIO inicio_sesion_cabecera .JS --------------------------
//  ------------------------------------------------------------------------------------------------------------- 



// TITULO INICIO SESION CABECERA

    // funcion para redirigir a la pagina de inicio de sesion al hacer click en el boton de inicio de sesion
    document.addEventListener('DOMContentLoaded', function() {
        /* obtiene y guarda en una variable el boton de inicio de sesion */
        var btn = document.getElementById('inicio_sesion');
        /* si el boton existe */
        if (btn) {
            /* agrega un evento de click al boton y*/
            btn.addEventListener('click', function() {
                /* redirige a la pagina de inicio de sesion */
                window.location.href = "?pagina=inicio_sesion";
            });
        }
    });

    
        
//  -------------------------------------------------------------------------------------------------------------
//  -------------------------------------------------- FIN inicio_sesion_cabecera .JS ---------------------------
//  ------------------------------------------------------------------------------------------------------------- 
