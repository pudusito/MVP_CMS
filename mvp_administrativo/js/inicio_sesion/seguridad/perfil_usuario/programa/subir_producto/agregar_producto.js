
//  -------------------------------------------------------------------------------------------------------------
//  ------------------------------------------------ INICIO agregar_producto .JS --------------------------------
//  ------------------------------------------------------------------------------------------------------------- 



// TITULO CONSULTAS CRUD PHP

    document.addEventListener('DOMContentLoaded', function () {
        // Modal éxito
        const modalExito = document.getElementById('modalExitoCrearContenedor');
        if (modalExito) {
            modalExito.style.display = 'flex';
            const cerrarExito = document.getElementById('cerrarModalExitoCrearCerrar');
            if (cerrarExito) {
                cerrarExito.addEventListener('click', function () {
                    modalExito.style.display = 'none';
                });
            }
            // Limpiar parámetro de éxito de la URL
            if (window.location.search.includes('exito_crear')) {
                const url = new URL(window.location);
                url.searchParams.delete('exito_crear');
                window.history.replaceState({}, document.title, url.pathname + url.search);
            }
        }

        // Modal error
        const modalError = document.getElementById('modalErrorCrearContenedor');
        if (modalError) {
            modalError.style.display = 'flex';
            const cerrarError = document.getElementById('cerrarModalErrorCrearCerrar');
            if (cerrarError) {
                cerrarError.addEventListener('click', function () {
                    modalError.style.display = 'none';
                });
            }
            // Limpiar parámetro de error de la URL (si usas uno)
            if (window.location.search.includes('error_crear')) {
                const url = new URL(window.location);
                url.searchParams.delete('error_crear');
                window.history.replaceState({}, document.title, url.pathname + url.search);
            }
        }
    });


// TITULO SECCION AGREGAR PRODUCTO 

    // sin funcion


// TITULO CAJA ULTIMO PRODUCTO AGREGADO

    // sin funcion


// TITULO TITULO ULTIMO PRODUCTO AGREGADO

    // sin funcion


// TITULO MODAL AGREGAR PRODUCTO 

    function abrirModalAgregar() {
        const modal = document.getElementById('agregarModal');
        if (modal) modal.style.display = 'flex';
    }

    document.addEventListener('DOMContentLoaded', function() {
        const boton = document.getElementById('botonAgregarProducto');
        if (boton) {
            boton.addEventListener('click', abrirModalAgregar);
        }
    });

// TITULO BOTON CERRAR MODAL 

    document.addEventListener('DOMContentLoaded', function() {
        const cerrarBtn = document.querySelector('.agregar_modal_cerrar');
        const modal = document.getElementById('agregarModal');
        if (cerrarBtn && modal) {
            cerrarBtn.addEventListener('click', function() {
                modal.style.display = 'none';
            });
        }
    });


// TITULO MARCO FORMULARIO AGREGAR PRODUCTO

    // sin funcion


// TITULO SELECTOR MARCA 

    document.addEventListener('DOMContentLoaded', function () {
        const selectorMarca = document.getElementById('marca');
        if (selectorMarca) {
            selectorMarca.addEventListener('change', function () {
                if (selectorMarca.value === 'agregar_marca') {
                    window.location.href = 'index.php?pagina=programa&modulo=subir_marcas&seccion=agregar';
                }
            });
        }
    });


// TITULO LABEL SELECTOR

    // sin funcion


// TITULO SELECTOR DESPLEGABLE

    // sin funcion


// TITULO CODIGO MODAL

    // sin funcion


// TITULO LABEL DEL CODIGO

    // sin funcion


// TITULO INPUT DEL CODIGO

    // sin funcion


// TITULO TITULO MODAL

    // sin funcion


// TITULO LABEL DEL TITULO

    // sin funcion


// TITULO INPUT DEL TITULO

    // sin funcion


// TITULO SUBTITULO MODAL

    // sin funcion


// TITULO LABEL DEL SUBTITULO

    // sin funcion


// TITULO INPUT DEL SUBTITULO

    // sin funcion


// TITULO BOTON MAS Y MENOS SUBTITULO

    // sin funcion


// TITULO IMAGEN MODAL CONTENEDOR

    // sin funcion


// TITULO MODAL IMAGEN 
//  TITULO INPUT DE LA IMAGEN

    document.addEventListener('DOMContentLoaded', function () {
        const imagen = document.getElementById('agregarModalImg');
        const input = document.getElementById('agregarModalImagenInput');
        if (imagen && input) {
            imagen.addEventListener('click', function () {
                input.click();
            });

            input.addEventListener('change', function () {
                const file = input.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        imagen.src = e.target.result;
                    };
                    reader.readAsDataURL(file);
                }
            });
        }
    });

// TITULO SEPARADOR RESPONSIVIDAD

    // sin funcion


// TITULO MODAL DESCRIPCION

    // sin funcion


// TITULO INPUT DE LA DESCRIPCION

    // sin funcion


// TITULO BOTON MAS Y MENOS DESCRIPCION

    // funcion para mostrar mas o menos en el textarea de descripcion, expandiendo o contrayendo su altura
    function toggleInputSize(id, boton) {
        const input = document.getElementById(id);

        // Guardar altura original una sola vez
        if (!input.dataset.originalHeight) {
            input.dataset.originalHeight = input.offsetHeight + "px";
        }

        const original = parseInt(input.dataset.originalHeight);
        const alturaActual = input.offsetHeight;

        if (alturaActual <= original) {
            // Expandir
            input.style.height = (original * 2) + "px";
            boton.textContent = "Menos";
        } else {
            // Contraer
            input.style.height = original + "px";
            boton.textContent = "Más";
        }
    }


// TITULO MODAL FICHA TECNICA

    // sin funcion


// TITULO LABEL DE LA FICHA

    // sin funcion


// TITULO ACTIVAR/DESACTIVAR TABLA

    // sin funcion


// TITULO TABLA FICHA TECNICA

    // función para serializar la tabla de ficha técnica en un campo oculto al enviar el formulario, con formato "Caracteristica: Valor" por cada fila, separados por saltos de línea
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('agregarModal_contenido');
        if (form) {
            form.addEventListener('submit', function (e) {
                // Serializar la tabla
                const tabla = document.getElementById('agregarFichaTecnicaTabla');
                let tablaText = '';
                if (tabla) {
                    const rows = tabla.querySelectorAll('tbody tr');
                    rows.forEach(row => {
                        const cells = row.querySelectorAll('td input');
                        if (cells.length === 2) {
                            tablaText += cells[0].value + ': ' + cells[1].value + '\n';
                        }
                    });
                }
                // Elimina input tabla anterior si existe
                let tablaInput = form.querySelector('input[name="tabla"]');
                if (tablaInput) tablaInput.remove();
                // Crea input oculto con el texto serializado
                tablaInput = document.createElement('input');
                tablaInput.type = 'hidden';
                tablaInput.name = 'tabla';
                tablaInput.value = tablaText.trim();
                form.appendChild(tablaInput);
            });
        }
    });


// TITULO BOTON AGREGAR MAS TABLA

    // función para agregar una nueva fila a la tabla de ficha técnica al hacer clic en el botón "Agregar fila"
    document.addEventListener('DOMContentLoaded', function () {
        const agregarFilaBtn = document.getElementById('agregarFilaFichaTecnica');
        const tabla = document.getElementById('agregarFichaTecnicaTabla');
        if (agregarFilaBtn && tabla) {
            agregarFilaBtn.addEventListener('click', function () {
                const tbody = tabla.querySelector('tbody');
                if (tbody) {
                    // Crear nueva fila
                    const nuevaFila = document.createElement('tr');
                    // Primera columna (input)
                    const td1 = document.createElement('td');
                    const input1 = document.createElement('input');
                    input1.type = 'text';
                    input1.placeholder = 'Caracteristica';
                    td1.appendChild(input1);
                    // Segunda columna (input)
                    const td2 = document.createElement('td');
                    const input2 = document.createElement('input');
                    input2.type = 'text';
                    input2.placeholder = 'Valor';
                    td2.appendChild(input2);
                    // Agregar columnas a la fila
                    nuevaFila.appendChild(td1);
                    nuevaFila.appendChild(td2);
                    // Agregar fila al tbody
                    tbody.appendChild(nuevaFila);
                }
            });
        }
    });


// TITULO CREADO EN MODAL

    //funcion para añadir la fecha y hora actual al campo de fecha "creado_en" del modal al abrirlo, formateada como YYYY-MM-DD HH:mm:ss
    document.addEventListener('DOMContentLoaded', function() {
        // Añadir la fecha y hora actual al campo de fecha
        const fechaInput = document.getElementById('agregarModalCreadoEnInput');
        if (fechaInput) {
            const ahora = new Date();
            // Formato: YYYY-MM-DD HH:mm:ss
            const fechaFormateada = ahora.getFullYear() + '-' +
                String(ahora.getMonth() + 1).padStart(2, '0') + '-' +
                String(ahora.getDate()).padStart(2, '0') + ' ' +
                String(ahora.getHours()).padStart(2, '0') + ':' +
                String(ahora.getMinutes()).padStart(2, '0') + ':' +
                String(ahora.getSeconds()).padStart(2, '0');
                //descomentar si queremos mostrar fecha en el input, pero como se añade automaticamente al crear, mostraremos el placeholder y no el value.
            /* fechaInput.value = fechaFormateada; */
        }
    });


// TITULO LABEL CREADO EN

    // sin funcion


// TITULO INPUT DE CREADO EN

    // sin funcion


// TITULO BOTONES DEL MODAL

    // sin funcion


// TITULO BOTON GUARDAR

    // sin funcion


// TITULO BOTON LIMPIAR

    // sin funcion



//  -------------------------------------------------------------------------------------------------------------
//  -------------------------------------------------- FIN agregar_producto .JS ---------------------------------
//  ------------------------------------------------------------------------------------------------------------- 
