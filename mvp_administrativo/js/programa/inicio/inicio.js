
//  -------------------------------------------------------------------------------------------------------------
//  ------------------------------------------------ INICIO inicio .JS ------------------------------------------
//  ------------------------------------------------------------------------------------------------------------- 



// TITULO CONTENIDO INICIO  

    // sin funcion  


    
// TITULO BOTONES SUBIR/BAJAR PAGINA
    
    // Funcionalidad para mostrar/ocultar botones al hacer scroll
    window.addEventListener('scroll', function() {
        // Obtener referencias al boton arriba
        var btnArriba = document.getElementById('botonArriba');
        // Obtener referencia al boton abajo
        var btnAbajo = document.getElementById('botonAbajo');

        // Mostrar el botón de subir si se ha hecho scroll hacia abajo, ocultarlo si está cerca del top
        btnArriba.style.display = (window.scrollY > 100) ? 'block' : 'none';

        // Calcular la posición del scroll desde el fondo de la página
        var scrollBottom = window.innerHeight + window.scrollY;
        // Obtener la altura total del documento
        var docHeight = document.body.scrollHeight;
        // Mostrar el botón de bajar si no se ha llegado al fondo, ocultarlo si está cerca del fondo
        btnAbajo.style.display = (scrollBottom < docHeight - 100) ? 'block' : 'none';
    });

    // Funcionalidad para ir arriba
    document.getElementById('botonArriba').addEventListener('click', function() {
        // Desplazamiento suave hacia arriba
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    // Funcionalidad para ir abajo
    document.getElementById('botonAbajo').addEventListener('click', function() {
        // Desplazamiento suave hacia abajo
        window.scrollTo({ top: document.body.scrollHeight, behavior: 'smooth' });
    });

        
//  -------------------------------------------------------------------------------------------------------------
//  -------------------------------------------------- FIN inicio .JS -------------------------------------------
//  ------------------------------------------------------------------------------------------------------------- 
