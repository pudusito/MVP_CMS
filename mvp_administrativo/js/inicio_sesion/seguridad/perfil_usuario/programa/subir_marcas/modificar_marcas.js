
//  -------------------------------------------------------------------------------------------------------------
//  ------------------------------------------------ INICIO modificar_marcas .JS --------------------------------
//  ------------------------------------------------------------------------------------------------------------- 



// TITULO SECCION MODIFICAR MARCAS

    // sin funcion


// TITULO BUSCADOR MARCA 

    // sin funcion


// TITULO MINIMODAL MENSAJE DE ERROR BUSCAR MARCA

    // espera a que el DOM esté completamente cargado antes de ejecutar el código
    document.addEventListener('DOMContentLoaded', function() {
        // obtiene el id de el modal de error buscar
        var modal = document.getElementById('modalErrorBuscarContenedor');
        // obtiene el id de el boton para cerrar el modal buscar error
        var cerrar = document.getElementById('cerrarModalErrorBuscarCerrar');
        // Si el modal y el botón de cerrar existen
        if (modal && cerrar) {
            /* asigna una funcion onclick al boton cerrar */
            cerrar.onclick = function() {
                /* cierra el minimodal */
                modal.style.display = 'none';
            };
        }
        /* si el modal existe */
        if(modal) {
            modal.style.display = 'flex'; /* muestra el minimodal de error buscar marca al cargar la página si es que se ha establecido el parámetro de error en la URL */
        }
    });


// TITULO MODIFICAR CAJA

    // espera que el DOM este cargado antes de ejecutar
    document.addEventListener('DOMContentLoaded', function () {
    // Lista de items para los que hay cajas
    const items = ['presion', 'siemens', 'abb', 'allen', 'schneider', 'eaton'];

    // itera sobre cada item para asignar eventos a los inputs correspondientes
    items.forEach(function(item) {
        // obtiene el input correspondiente al item
        const input = document.getElementById('input_' + item);
        // obtiene el titulo correspondiente al item
        const titulo = document.querySelector('#subtitulo_' + item + ' h2');
        // obtiene la imagen correspondiente al item
        const imagen = document.getElementById('logo_' + item);

        // si el input, el título y la imagen existen
        if (input && titulo && imagen) {
            // asigna un evento de input al campo de texto
            input.addEventListener('input', function() {
                // cambia el texto del título al valor del input, o vuelve al original si el input está vacío
                if (input.value.trim() !== '') {
                    // si el input no está vacío, cambia el título al valor del input
                    titulo.textContent = input.value;
                // si el input está vacío, vuelve al valor original almacenado en el atributo data-original o al texto actual del título
                } else {
                    // si el input no esta vacio, cambia el titulo al valor del input
                    titulo.textContent = titulo.getAttribute('data-original') || titulo.textContent;
                }

                // cambia la imagen si el usuario ingresa una URL de imagen con formato válido
                if (input.value.match(/\.(jpeg|jpg|gif|png|svg)$/i)) {
                    // si el input no está vacío y es una URL de imagen válida, cambia la imagen al valor del input
                    imagen.src = input.value;
                // de caso contrario, si el input está vacío o no es una URL de imagen válida
                } else {
                    //  vuelve a la imagen original almacenada en el atributo data-original o a la imagen actual
                    imagen.src = imagen.getAttribute('data-original') || imagen.src;
                }
            });

            // guarda el valor original para restaurar si el input queda vacío
            if (!titulo.getAttribute('data-original')) {
                // si el título no tiene un atributo data-original, lo establece con el texto actual del título para poder restaurarlo si el input queda vacío
                titulo.setAttribute('data-original', titulo.textContent);
            }
            // guarda la imagen original para restaurar si el input queda vacío o no es una URL de imagen válida
            if (!imagen.getAttribute('data-original')) {
                // si la imagen no tiene un atributo data-original, lo establece con el src actual de la imagen para poder restaurarlo si el input queda vacío o no es una URL de imagen válida
                imagen.setAttribute('data-original', imagen.src);
            }
        }
    });

    });


// TITULO NOMBRE CAJA MODIFICAR 

    // sin funcion


// TITULO IMAGEN CAJA MODIFICAR 

    // espera a que el DOM esté completamente cargado antes de ejecutar el código
    document.addEventListener('DOMContentLoaded', function () {
        // obtiene el id de la imagen
        const imagenModificar = document.getElementById('modificarMarcaImagen');
        // obtiene el id de el input de la imagen
        const inputModificar = document.getElementById('modificarImagenInput');
        // si la imagen y el input existen
        if (imagenModificar && inputModificar) {
            // asigna un evento de clic a la imagen para simular un clic en el input de archivo
            imagenModificar.addEventListener('click', function () {
                // simula un clic en el input de archivo cuando se hace clic en la imagen
                inputModificar.click();
            });
        
            // asigna un evento de cambio al input de archivo para actualizar la imagen cuando se selecciona un nuevo archivo
            inputModificar.addEventListener('change', function () {
                // obtiene el primer archivo seleccionado en el input de archivo
                const file = inputModificar.files[0];
                // si se ha seleccionado un archivo
                if (file) {
                    // crea un nuevo objeto FileReader para leer el contenido del archivo seleccionado
                    const reader = new FileReader();
                    // asigna una función al evento onload del FileReader para actualizar la imagen con el contenido del archivo leído
                    reader.onload = function (e) {
                        // actualiza el src de la imagen con el resultado de la lectura del archivo, que es una URL de datos que representa el contenido del archivo seleccionado
                        imagenModificar.src = e.target.result;
                    };
                    // inicia la lectura del archivo seleccionado como una URL de datos, lo que activará el evento onload cuando se complete la lectura y actualizará la imagen con el contenido del archivo seleccionado
                    reader.readAsDataURL(file);
                }
            });
        }
    });


// TITULO MODIFICAR DESCRIPCION CAJA

    // sin funcion


// TITULO BOTONES DE LA CAJA

    // sin funcion


// TITULO MODIFICAR BOTON GUARDAR MARCA

    // sin funcion


// TITULO MINIMODAL MENSAJE DE EXITO MODIFICAR MARCA

    // espera a que el DOM esté completamente cargado antes de ejecutar el código
    document.addEventListener('DOMContentLoaded', function() {
        // obtiene el id de el modal de éxito 
        var modal = document.getElementById('modalExitoModificarContenedor');
       // obtiene el id de el boton para cerrar el modal 
        var cerrar = document.getElementById('cerrarModalExitoModificarCerrar');
        // si el modal y el botón de cerrar existen, muestra el modal y asigna la función de cierre
        if (modal && cerrar) {
            // muestra el modal de éxito
            modal.style.display = 'flex';
            // asigna la función de cierre al botón de cerrar
            cerrar.onclick = function() {
                // oculta el modal de éxito
                modal.style.display = 'none';
                
                // elimina el parámetro exito_modificar de la URL sin recargar la página si es que utilizamos header
                var url = new URL(window.location.href);
                // elimina el parámetro exito_modificar de la URL sin recargar la página
                url.searchParams.delete('exito_modificar');
                // actualiza la URL sin recargar la página
                window.history.replaceState({}, document.title, url.pathname + '?' + url.searchParams.toString());
            };
        }
    });


// TITULO MINIMODAL MENSAJE DE ERROR MODIFICAR MARCA 

    // espera a que el DOM esté completamente cargado antes de ejecutar el código
    document.addEventListener('DOMContentLoaded', function() {
        // obtiene el id de el modal de error
        var modal = document.getElementById('modalErrorModificarContenedor');
        // obtiene el id de el boton para cerrar el modal
        var cerrar = document.getElementById('cerrarModalErrorModificarCerrar');
        // si el modal y el botón de cerrar existen, muestra el modal y asigna la función de cierre
        if (modal && cerrar) {
            // muestra el modal de error
            modal.style.display = 'flex';
            // asigna la función de cierre al botón de cerrar
            cerrar.onclick = function() {
                // oculta el modal de error
                modal.style.display = 'none';

                // quita el parámetro de error de la URL sin recargar si es que utilizamos header
                var url = new URL(window.location.href);
                // elimina el parámetro error_modificar de la URL sin recargar la página
                url.searchParams.delete('error_modificar');
                // actualiza la URL sin recargar la página
                window.history.replaceState({}, document.title, url.pathname + '?' + url.searchParams.toString());
            };
        }
    });



// TITULO MODIFICAR BOTON ELIMINAR MARCA

    // sin funcion

// TITULO MINIMODAL MENSAJE DE EXITO ELIMINAR MARCA

    // Espera a que el DOM esté completamente cargado antes de ejecutar el código
    document.addEventListener('DOMContentLoaded', function() {
        // obtiene el id de el modal de éxito eliminar
        var modal = document.getElementById('modalExitoEliminarContenedor');
        // obtiene el id de el boton para cerrar el modal eliminar
        var cerrar = document.getElementById('cerrarModalExitoEliminarCerrar');
        // si el modal y el botón de cerrar existen, muestra el modal y asigna la función de cierre
        if (modal && cerrar) {
            // muestra el modal de éxito eliminar
            modal.style.display = 'flex';
            // asigna la función de cierre al botón de cerrar
            cerrar.onclick = function() {
                // oculta el modal de éxito eliminar
                modal.style.display = 'none';

                // elimina el parámetro exito_eliminar de la URL sin recargar la página
                var url = new URL(window.location.href);
                // elimina el parámetro exito_eliminar de la URL sin recargar la página
                url.searchParams.delete('exito_eliminar');
                // actualiza la URL sin recargar la página
                let params = url.searchParams.toString();
                // construye la nueva URL sin el parámetro exito_eliminar
                let nuevaUrl = url.pathname + (params ? '?' + params : '');
                // actualiza la URL sin recargar la página
                window.history.replaceState({}, document.title, nuevaUrl);
            };
        }
    });


// TITULO MINIMODAL MENSAJE DE ERROR ELIMINAR MARCA

    // espera a que el DOM esté completamente cargado antes de ejecutar el código
    document.addEventListener('DOMContentLoaded', function() {
        // obtiene el id de el modal de error eliminar
        var modal = document.getElementById('modalErrorEliminarContenedor');
        // obtiene el id de el boton para cerrar el modal eliminar error
        var cerrar = document.getElementById('cerrarModalErrorEliminarCerrar');
        // si el modal y el botón de cerrar existen, muestra el modal y asigna la función de cierre
        if (modal && cerrar) {
            // muestra el modal de error eliminar
            modal.style.display = 'flex';
            // asigna la función de cierre al botón de cerrar
            cerrar.onclick = function() {
                // oculta el modal de error eliminar
                modal.style.display = 'none';

                // elimina el parámetro error_eliminar de la URL sin recargar la página
                var url = new URL(window.location.href);
                // elimina el parámetro error_eliminar de la URL sin recargar la página
                url.searchParams.delete('error_eliminar');
                // actualiza la URL sin recargar la página
                window.history.replaceState({}, document.title, url.pathname + '?' + url.searchParams.toString());
            }
        }
    });

// TITULO MINIMODAL DE CONFIRMACION ELIMINAR MARCA 

    // espera el el dom este cargado */
    document.addEventListener('DOMContentLoaded', function() {
        // obtiene el id de el boton eliminar
        const eliminarBoton = document.getElementById('eliminarBoton');
        // obtiene el id de el minimodal
        const modal = document.getElementById('modalConfirmarEliminarContenedor');
        // obtiene el id del boton confirmar del minimodal 
        const confirmar = document.getElementById('confirmarEliminarBtn');
        // obtiene el id de el boton cancelar del minimodal 
        const cancelar = document.getElementById('cancelarEliminarBtn');
        // obtiene el el de el boton cerrar del minimodal
        const cerrar = document.getElementById('cerrarModalConfirmarEliminar');
        // obtiene el id de el formulario para identificar
        const form = document.getElementById('modificarMarcaCaja');

        // si logramos obtener los id
        if (eliminarBoton && modal && confirmar && cancelar && cerrar && form) {
            // asignamos una funcion onclick al boton eliminar para mostrar el minimodal de confirmación antes de enviar el formulario
            eliminarBoton.addEventListener('click', function(e) {
                // evitamos que el formulario se envíe al hacer clic en el botón eliminar para mostrar el minimodal de confirmación antes de enviar el formulario
                e.preventDefault();
                // mostramos el minimodal de confirmación al hacer clic en el botón eliminar
                modal.style.display = 'flex';
            });

            // asignamos una función onclick al botón confirmar para enviar el formulario con la acción de confirmar
            confirmar.addEventListener('click', function() {
                // ocultamos el minimodal de confirmación al hacer clic en el botón confirmar
                modal.style.display = 'none';
                // asegúrate de que el form tenga el campo oculto correcto
                let accionInput = form.querySelector('input[name="accion"]');
                // si el campo oculto no existe
                if (!accionInput) {
                    // crea el campo
                    accionInput = document.createElement('input');
                    // oculta el input
                    accionInput.type = 'hidden';
                    // asigna el nombre del campo como 'accion' para que el backend pueda identificar la acción a realizar
                    accionInput.name = 'accion';
                    // agrega el campo oculto al formulario para que se envíe junto con los demás datos del formulario
                    form.appendChild(accionInput);
                }

                // asigna el valor 'eliminar' al campo oculto para indicar que se desea eliminar la marca al enviar el formulario
                accionInput.value = 'eliminar';
                // envía el formulario para eliminar la marca al hacer clic en el botón confirmar
                form.submit();
            });

            // asignamos una función onclick al botón cancelar para ocultar el minimodal de confirmación sin enviar el formulario
            cancelar.addEventListener('click', function() {
                // oculta el minimodal de confirmación al hacer clic en el botón cancelar sin enviar el formulario
                modal.style.display = 'none';
            });

            // asignamos una función onclick al botón cerrar para ocultar el minimodal de confirmación sin enviar el formulario
            cerrar.addEventListener('click', function() {
                // oculta el minimodal de confirmación al hacer clic en el botón cerrar sin enviar el formulario
                modal.style.display = 'none';
            });
        }
    });



//  -------------------------------------------------------------------------------------------------------------
//  -------------------------------------------------- FIN modificar_marcas .JS ---------------------------------
//  ------------------------------------------------------------------------------------------------------------- 
