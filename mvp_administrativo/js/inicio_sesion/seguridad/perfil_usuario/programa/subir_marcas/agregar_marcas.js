
//  -------------------------------------------------------------------------------------------------------------
//  ------------------------------------------------ INICIO agregar_marcas .JS ----------------------------------
//  ------------------------------------------------------------------------------------------------------------- 



/* TITULO SECCION AGREGAR CAJA */

    // sin funcion


/* TITULO CONSULTAS FORMULARIO AGREGAR MARCAS */

    // sin funcion


/* TITULO MENSAJE DE EXITO CREAR */

    // Permite mostrar un mensaje de éxito al crear una marca y eliminar el parámetro exito_crear de la URL al cerrar el modal.
    document.addEventListener('DOMContentLoaded', function() {
        // Obtiene el id del modal
        var modal = document.getElementById('modalExitoCrearContenedor');
        // obtiene el id del boton para cerrar el modal
        var cerrar = document.getElementById('cerrarModalExitoCrearCerrar');
        // Verifica que ambos elementos existan antes de agregar el event listener
        if (modal && cerrar) {
            // Muestra el modal de éxito al cargar la página
            modal.style.display = 'flex';
            // Agrega un event listener al botón de cerrar para ocultar el modal y eliminar el parámetro exito_crear de la URL sin recargar la página
            cerrar.onclick = function() {
                // Oculta el modal de éxito al hacer clic en el botón de cerrar
                modal.style.display = 'none';

                // Elimina el parámetro exito_crear de la URL sin recargar la página
                var url = new URL(window.location.href);
                // Elimina el parámetro exito_crear de la URL
                url.searchParams.delete('exito_crear');
                // Actualiza la URL en el navegador sin recargar la página
                window.history.replaceState({}, document.title, 'index.php?pagina=programa&modulo=subir_marcas&seccion=agregar');
            };
        }
    });


/* TITULO MENSAJE DE ERROR */

    // Permite mostrar un mensaje de error al crear una marca y eliminar el parámetro exito_crear de la URL al cerrar el modal.
    document.addEventListener('DOMContentLoaded', function() {
        // Obtiene el id del modal
        var modal = document.getElementById('modalErrorCrearContenedor');
        // obtiene el id del boton para cerrar el modal
        var cerrar = document.getElementById('cerrarModalErrorCrearCerrar');
        // Verifica que ambos elementos existan antes de agregar el event listener
        if (modal && cerrar) {
            // Muestra el modal de error al cargar la página
            modal.style.display = 'flex';
            // Agrega un event listener al botón de cerrar para ocultar el modal y eliminar el parámetro exito_crear de la URL sin recargar la página
            cerrar.onclick = function() {
                // Oculta el modal de error al hacer clic en el botón de cerrar
                modal.style.display = 'none';

                // Elimina el parámetro exito_crear de la URL sin recargar la página
                var url = new URL(window.location.href);
                // Elimina el parámetro exito_crear de la URL
                url.searchParams.delete('exito_crear');
                // Actualiza la URL en el navegador sin recargar la página
                window.history.replaceState({}, document.title, 'index.php?pagina=programa&modulo=subir_marcas&seccion=agregar');
            };
        }
    });


/* TITULO FORMULARIO AGREGAR MARCAS */

    // sin funcion


/* TITULO AGREGAR CAJA */

    // sin funcion


/* TITULO AGREGAR NOMBRE CAJA */

    // sin funcion


/* TITULO AGREGAR IMAGEN CAJA */

    // Permite hacer clic en la imagen para abrir el selector de archivos y mostrar la imagen seleccionada en la caja de imagen.
    document.addEventListener('DOMContentLoaded', function () {
        // Obtiene el id de la imagen
        const imagen = document.getElementById('marcaImagen');
        // obtiene el id del input tipo file para agregar la imagen
        const input = document.getElementById('agregarImagen');
        // Verifica que ambos elementos existan antes de agregar los event listeners
        if (imagen && input) {
            // Agrega un event listener a la imagen para abrir el selector de archivos al hacer clic
            imagen.addEventListener('click', function () {
                // Simula un clic en el input tipo file para abrir el selector de archivos
                input.click();
            });

            // Agrega un event listener al input tipo file para mostrar la imagen seleccionada en la caja de imagen
            input.addEventListener('change', function () {
                // Obtiene el archivo seleccionado por el usuario
                const file = input.files[0];
                // Verifica que se haya seleccionado un archivo antes de intentar mostrarlo
                if (file) {
                    // Crea un objeto FileReader para leer el archivo seleccionado
                    const reader = new FileReader();
                    // Agrega un event listener al FileReader para mostrar la imagen una vez que se haya leído el archivoq
                    reader.onload = function (e) {
                        // Establece la fuente de la imagen en el resultado del FileReader, que es una URL de datos que representa el archivo seleccionado
                        imagen.src = e.target.result;
                    };
                    // Lee el archivo seleccionado como una URL de datos para que pueda ser mostrado en la caja de imagen
                    reader.readAsDataURL(file);
                }
            });
        }
    });


/* TITULO AGREGAR BOTON GUARDAR CAJA */

    // sin funcion


    
//  -------------------------------------------------------------------------------------------------------------
//  -------------------------------------------------- FIN agregar_marcas .JS -----------------------------------
//  ------------------------------------------------------------------------------------------------------------- 
