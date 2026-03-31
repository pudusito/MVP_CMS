
//  -------------------------------------------------------------------------------------------------------------
//  ------------------------------------------------ INICIO formulario .JS --------------------------------------
//  ------------------------------------------------------------------------------------------------------------- 


// TITULO CONSULTAS PHP

    // sin funcion

    
// TITULO MINIMODAL EXITO

    // sin funcion
    

// TITULO MINIMODAL ERROR

    // sin funcion
    

//TITULO FORMULARIO DE CONTACTO

    // funcion para validar el formulario de contacto y manejar el envío
    document.addEventListener('DOMContentLoaded', () => {

        // obtiene el formulario por su ID
        const form = document.getElementById('formularioContacto');
        // si el formulario no existe, no hace nada y evita errores posteriores
        if (!form) return;

        // obtiene el botón de enviar del formulario por su ID
        const botonEnviar = document.getElementById('botonEnviar');
        
        //si el formulario tiene el evento submit, se ejecuta la función para validar y enviar
        form.addEventListener('submit', (e) => {
            // ireviene el envío inmediato para validar primero
            e.preventDefault();
        
            // si el formulario no es valido
            if (!form.checkValidity()) {
                // si el formulario no es válido, muestra los mensajes de error nativos, usando la validación nativa (required, type="email", etc.)
                form.reportValidity();
                return;
            }
        
            //si el formulario es válido
            if (botonEnviar) {
                // deshabilita el botón para evitar múltiples envíos
                botonEnviar.disabled = true;
                // cambia el texto del botón para indicar que se está enviando si la carga es lenta
                botonEnviar.textContent = 'Enviando...';
            }
        
            // envia el formulario
            form.submit();
        });

    });

    

//  -------------------------------------------------------------------------------------------------------------
//  -------------------------------------------------- FIN formulario .JS ---------------------------------------
//  ------------------------------------------------------------------------------------------------------------- 
