
//  -------------------------------------------------------------------------------------------------------------
//  ------------------------------------------------ INICIO seleccionar_marcas .JS ------------------------------
//  ------------------------------------------------------------------------------------------------------------- 



// TITULO CONSULTAS PHP

    // sin funcion


// TITULO CAJAS DE MARCAS

    // cambia titulo e imagen de la caja localmente
    document.addEventListener('DOMContentLoaded', function () {
        // busca el contenido de el input buscar y asigna recorrer el array de marcas al boton
        document.querySelectorAll('.boton_buscar').forEach(function(btn) {
            // agrega un evento click a cada botón de búsqueda
            btn.addEventListener('click', function() {
                // obtiene el valor del input asociado al botón
                var item = btn.getAttribute('data-item');
                // busca el input asociado al item
                var input = document.getElementById('input_' + item);
                // busca el titulo asociado al item
                var titulo = document.querySelector('#subtitulo_' + item + ' h2');
                // busca la imagen asociada al item
                var imagen = document.getElementById('logo_' + item);

                // si el input tiene un valor
                if (input && input.value.trim() !== '') {
                    // convierte el valor a minúsculas para comparar con el array de marcas
                    var valor = input.value.trim().toLowerCase();
                    // inicializa el índice de la marca encontrada como -1 (no encontrada)
                    var index = -1;
                    // recorre el array de marcas para encontrar una coincidencia
                    for (var i = 0; i < MARCAS_NOMBRES.length; i++) {
                        // busca una coincidencia parcial en el nombre de la marca
                        if (MARCAS_NOMBRES[i].toLowerCase().indexOf(valor) !== -1) {
                            // si se encuentra una coincidencia, guarda el índice
                            index = i;
                            // sale del bucle una vez que se encuentra la primera coincidencia
                            break;
                        }
                    }

                    // si el índice es diferente de -1, significa que se encontró la marca
                    if (index !== -1) {
                        // Si se encuentra la marca, actualizar el título y la imagen localmente
                        titulo.textContent = MARCAS_NOMBRES[index];
                        // Actualizar la imagen localmente
                        imagen.src = MARCAS_IMAGENES[index];
                    // si no se encuentra la marca
                    } else {
                        // mensaje de error
                        alert('Marca no encontrada');
                    }
                }
            });
        });
    });


    // espera que el dom esté cargado para agregar el evento de error de busqueda
    document.addEventListener('DOMContentLoaded', function () {
        // Buscar marca y actualizar localmente
        document.querySelectorAll('input[id^="input_"]').forEach(function(input) {
            // Agregar un evento keydown a cada input para detectar cuando se presiona la tecla Enter
            input.addEventListener('keydown', function(e) {
                // Verificar si la tecla presionada es Enter
                if (e.key === 'Enter') {
                    // Evitar el comportamiento predeterminado del formulario al presionar Enter
                    e.preventDefault();
                    // Obtener el item del input
                    var item = input.id.replace('input_', '');
                    // Obtener el título asociado al item
                    var titulo = document.querySelector('#subtitulo_' + item + ' h2');
                    // Obtener la imagen asociada al item
                    var imagen = document.getElementById('logo_' + item);
                    // Obtener el valor del input, eliminar espacios y convertir a minúsculas para comparar con el array de marcas
                    var valor = input.value.trim().toLowerCase();

                    // Inicializar el índice de la marca encontrada como -1 (no encontrada)
                    var index = -1;

                    // Recorrer el array de marcas para encontrar una coincidencia parcial
                    for (var i = 0; i < MARCAS_NOMBRES.length; i++) {
                        // Buscar una coincidencia parcial en el nombre de la marca
                        if (MARCAS_NOMBRES[i].toLowerCase().indexOf(valor) !== -1) {
                            // Si se encuentra una coincidencia, guardar el índice
                            index = i;
                            // salir del bucle una vez que se encuentra la primera coincidencia
                            break;
                        }
                    }

                    // si el index es diferente de -1, significa que se encontró la marca
                    if (index !== -1) {
                        // Si se encuentra la marca, actualizar el título y la imagen localmente
                        titulo.textContent = MARCAS_NOMBRES[index];
                        // Actualizar la imagen localmente
                        imagen.src = MARCAS_IMAGENES[index];

                    // Si no se encuentra la marca
                    } else {
                        // mostrar un mensaje de error
                        alert('Marca no encontrada');
                    }
                }
            });
        });
    });

    // agregar un evento keydown al buscar
    document.addEventListener('DOMContentLoaded', function () {
      document.querySelectorAll('input[id^="input_"]').forEach(function(input) {
        input.addEventListener('keydown', function(e) {
          if (e.key === 'Enter') {
            e.preventDefault();
            var item = input.id.replace('input_', '');
            var buscarBtn = document.querySelector('.boton_buscar[data-item="' + item + '"]');
            if (buscarBtn) buscarBtn.click();
          }
        });
      });
    });


// TITULO MINIMODAL DE BOTON GUARDAR

    // Manejar el modal de confirmación para guardar marca
    document.addEventListener('DOMContentLoaded', function () {

        // obtiene el id del mini modal
        var miniModal = document.getElementById('miniModal');
        // obtiene el id del botón "Aceptar" del modal
        var modalAceptar = document.getElementById('modalAceptar');
        // obtiene el id del botón "Cancelar" del modal
        var modalCancelar = document.getElementById('modalCancelar');
        // Variable para almacenar el formulario que se va a enviar
        var formToSubmit = null;

        // Agregar un evento click a cada botón de guardar
        document.querySelectorAll('.boton_guardar').forEach(function(btn) {
            // Agregar un evento click a cada botón de guardar
            btn.addEventListener('click', function(e) {
                // Evitar el envío inmediato del formulario
                e.preventDefault();
                // Almacenar el formulario asociado al botón que se hizo clic
                formToSubmit = btn.closest('form');
                // Mostrar el modal
                miniModal.style.display = 'flex';
            });
        });

        // Manejar el clic en el botón "Aceptar" del modal
        modalAceptar.addEventListener('click', function() {
            // Cerrar el modal
            miniModal.style.display = 'none';
            // Verificar que la variable formToSubmit no sea null antes de intentar enviar el formulario
            if (formToSubmit) {
                // Enviar el formulario
                formToSubmit.submit();
                // Reiniciar la variable para evitar envíos accidentales
                formToSubmit = null;
            }
        });

        // Manejar el clic en el botón "Cancelar" del modal
        modalCancelar.addEventListener('click', function() {
            // Cerrar el modal 
            miniModal.style.display = 'none';
            // Reiniciar la variable para evitar envíos accidentales
            formToSubmit = null;
        });
    });



//  -------------------------------------------------------------------------------------------------------------
//  -------------------------------------------------- FIN seleccionar_marcas .JS -------------------------------
//  ------------------------------------------------------------------------------------------------------------- 
