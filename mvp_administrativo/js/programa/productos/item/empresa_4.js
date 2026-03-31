
//  -------------------------------------------------------------------------------------------------------------
//  ------------------------------------------------ INICIO empresa_4 .JS ---------------------------------------
//  ------------------------------------------------------------------------------------------------------------- 



// TITULO SECCION EMPRESA 4

    // sin funcion


// TITULO TEXTO DESCRIPTIVO EMPRESA 4

    // sin funcion

  
// TITULO TITULO CAJAS EMPRESA 4

    // sin funcion

 
// TITULO CAJAS EMPRESA 4

    // sin funcion


// TITULO PAGINADOR

    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.empresa_4_paginador a').forEach(function(link) {
            link.addEventListener('click', function(e) {
                localStorage.setItem('scrollY', window.scrollY);
                // Deja que el enlace navegue normalmente
            });
        });

        var scrollY = localStorage.getItem('scrollY');
        if (scrollY !== null) {
            window.scrollTo(0, parseInt(scrollY));
            localStorage.removeItem('scrollY');
        }
    });




// TITULO MODAL EMPRESA 4
// TITULO MARCO MODAL EMPRESA 4
// TITULO BOTON CERRAR EMPRESA 4
// TITULO CODIGO MODAL
// TITULO TITULO MODAL
// TITULO SUBTITULO MODAL
// TITULO IMAGEN MODAL
// TITULO DESCRIPCION MODAL
// TITULO TABLA FICHA TECNICA
// TITULO CREADO EN MODAL

    document.addEventListener('DOMContentLoaded', function() {

        // recibe el elemento del modal por su ID, para mostrarlo u ocultarlo según las interacciones del usuario
        const modal = document.getElementById('empresa_4Modal'); 
        
        // recibe el elemento del título del modal por su ID, para actualizar su contenido dinámicamente según el producto seleccionado
        const modalTitulo = document.getElementById('empresa_4ModalTitulo');
        
        // recibe el elemento del subtítulo del modal por su ID, para actualizar su contenido dinámicamente según el producto seleccionado
        const modalSubtitulo = document.getElementById('empresa_4ModalSubtitulo');
        
        // recibe el elemento de la imagen del modal por su ID, para actualizar su fuente dinámicamente según el producto seleccionado
        const modalImg = document.getElementById('empresa_4ModalImg'); 
        
        // recibe el elemento de la fecha de creación del modal por su ID, para actualizar su contenido dinámicamente según el producto seleccionado
        const modalCreadoEn = document.getElementById('empresa_4ModalCreadoEn');
        
        // recibe el elemento del código del modal por su ID, para actualizar su contenido dinámicamente según el producto seleccionado
        const modalCodigo = document.getElementById('empresa_4ModalCodigo'); 
        
        // recibe el elemento de la descripción del modal por su ID, para actualizar su contenido dinámicamente según el producto seleccionado
        const modalDescripcion = document.getElementById('empresa_4ModalDescripcion'); 
        
        // recibe el elemento de la ficha técnica del modal por su ID, para actualizar su contenido dinámicamente según el producto seleccionado
        const modalFicha = document.getElementById('empresa_4ModalFicha');
        
        // recibe el elemento del botón de cerrar del modal por su clase, para agregarle un evento que cierre el modal cuando se haga clic en él
        const cerrar = document.querySelector('.empresa_4_modal_cerrar');
        
        // recibe todos los elementos de los botones "ver más" por su clase, para agregarles eventos que abran el modal con la información correspondiente al producto seleccionado
        const botones = document.querySelectorAll('.empresa_4_ver_mas');  


        // Función para manejar el texto del subtítulo del modal con límite de líneas y botón "ver más"
        function setSubtituloModal(texto) {
            modalSubtitulo.innerHTML = '';

            const textoNode = document.createTextNode(texto || '');
            const spanBoton = document.createElement('span');
            spanBoton.className = 'boton_mas_subtitulo';
            spanBoton.id = 'botonMasSubtitulo';
            spanBoton.textContent = 'Más';

            modalSubtitulo.appendChild(textoNode);
            modalSubtitulo.appendChild(spanBoton);

            modalSubtitulo.classList.remove('is-expanded');

            requestAnimationFrame(() => {
                const hayTexto = !!texto;
                const hayOverflow = modalSubtitulo.scrollHeight > modalSubtitulo.clientHeight + 1;
                // Cambia 'block' por 'inline'
                spanBoton.style.display = (hayTexto && hayOverflow) ? 'inline' : 'none';
            });

            spanBoton.onclick = function() {
                const expanded = modalSubtitulo.classList.toggle('is-expanded');
                spanBoton.textContent = expanded ? 'Menos' : 'Más';
            };
        }


        // Función para manejar el texto de la descripción del modal con límite de líneas y botón "ver más"
        function setDescripcionModal(texto) {
            modalDescripcion.innerHTML = '';

            const textoNode = document.createTextNode(texto || '');
            const spanBoton = document.createElement('span');
            spanBoton.className = 'boton_mas_descripcion';
            spanBoton.id = 'botonMasDescripcion';
            spanBoton.textContent = 'Más';

            modalDescripcion.appendChild(textoNode);
            modalDescripcion.appendChild(spanBoton);

            modalDescripcion.classList.remove('is-expanded');

            requestAnimationFrame(() => {
                const hayTexto = !!texto;
                const hayOverflow = modalDescripcion.scrollHeight > modalDescripcion.clientHeight + 1;
                spanBoton.style.display = (hayTexto && hayOverflow) ? 'inline' : 'none';
            });

            spanBoton.onclick = function() {
                const expanded = modalDescripcion.classList.toggle('is-expanded');
                spanBoton.textContent = expanded ? 'Menos' : 'Más';
            };
        }


        
        let imagenesCarrusel = [];
        let indiceCarrusel = 0;

        // Índice de la primera miniatura visible en el carrusel
        let miniaturaOffSet = 0; 
        // Cantidad máxima de miniaturas visibles en el carrusel al mismo tiempo
        const miniaturasVisibles = 5;

        function ensureThumbVisible() {
            if (indiceCarrusel < miniaturaOffSet) {
                miniaturaOffSet = indiceCarrusel;
            } else if (indiceCarrusel >= miniaturaOffSet + miniaturasVisibles) {
                miniaturaOffSet = indiceCarrusel - miniaturasVisibles + 1;
            }
            if (miniaturaOffSet < 0) miniaturaOffSet = 0;
        }

        function miniaturas() {
            const thumbs = document.getElementById('carruselImagenes');
            if (!thumbs) return;
            thumbs.innerHTML = '';
            const end = Math.min(miniaturaOffSet + miniaturasVisibles, imagenesCarrusel.length);
            for (let i = miniaturaOffSet; i < end; i++) {
                const t = document.createElement('img');
                t.src = imagenesCarrusel[i];
                t.className = 'carrusel_miniatura';
                t.dataset.index = i;
                t.style.cursor = 'pointer';
                if (i === indiceCarrusel) t.classList.add('active');
                t.addEventListener('click', () => {
                    indiceCarrusel = i;
                    mostrarImagenCarrusel(indiceCarrusel);
                });
                thumbs.appendChild(t);
            }
        }

        function cambiarImagenPrincipal() {
            if (!imagenesCarrusel.length) return;
            modalImg.src = imagenesCarrusel[indiceCarrusel];
            document.getElementById('boton_anterior').style.display = imagenesCarrusel.length > 1 ? '' : 'none';
            document.getElementById('boton_siguiente').style.display = imagenesCarrusel.length > 1 ? '' : 'none';
            ensureThumbVisible();
            miniaturas();
        }

        function mostrarImagenCarrusel(idx) {
            if (!imagenesCarrusel.length) return;
            indiceCarrusel = idx;
            cambiarImagenPrincipal();
        }

        function cambiarImagenCarrusel(dir) {
            if (!imagenesCarrusel.length) return;
            indiceCarrusel = (indiceCarrusel + dir + imagenesCarrusel.length) % imagenesCarrusel.length;
            cambiarImagenPrincipal();
        }
        
        // Asigna eventos a los botones del carrusel
        document.getElementById('boton_anterior').onclick = () => cambiarImagenCarrusel(-1);
        document.getElementById('boton_siguiente').onclick = () => cambiarImagenCarrusel(1);


        // Agrega un evento de clic a cada botón "ver más" para abrir el modal con la información correspondiente al producto seleccionado
        // Recorre cada botón "ver más" y agrega un evento de clic que abra el modal con la información correspondiente al producto seleccionado
        botones.forEach((btn) => { 

            // Agrega un evento de clic a cada botón "ver más" para abrir el modal con la información correspondiente al producto seleccionado
            btn.addEventListener('click', function() {

                // Obtiene el código del producto desde el atributo "data-codigo" del botón, para mostrarlo en el código del modal
                const codigo = btn.getAttribute('data-codigo');
                
                // Obtiene el título del producto desde el atributo "data-titulo" del botón, para mostrarlo en el título del modal
                const titulo = btn.getAttribute('data-titulo'); 

                // Obtiene el subtítulo del producto desde el atributo "data-subtitulo" del botón, para mostrarlo en el título del modal
                const subtitulo = btn.getAttribute('data-subtitulo');
                
                // Obtiene la fuente de la imagen del producto desde el atributo "data-img" del botón, para mostrarla en la imagen del modal
                const imgSrc = btn.getAttribute('data-img');

                 // Obtiene la descripción del producto desde el atributo "data-descripcion" del botón, para mostrarla en la descripción del modal
                const descripcion = btn.getAttribute('data-descripcion');
                
                // Obtiene la fecha de creación del producto desde el atributo "data-creado_en" del botón, para mostrarla en la fecha de creación del modal
                const creadoEn = btn.getAttribute('data-creado_en'); 

                // Obtiene el valor de mostrar_tabla del producto desde el atributo "data-mostrar_tabla" del botón, para determinar si se debe mostrar la ficha técnica en el modal
                const mostrarTabla = btn.getAttribute('data-mostrar_tabla');
  
                // Obtiene la ficha técnica del producto desde el atributo "data-ficha" del botón (Base64)
                const fichaB64 = btn.getAttribute('data-ficha') || '';

                // Decodifica la ficha técnica de Base64 a UTF-8
                const fichaRaw = decodeBase64Utf8(fichaB64);

                // Renderiza ficha técnica desde TEXTO PLANO (NO JSON)
                renderFichaFromText(fichaRaw);

                
                // Mostrar u ocultar la ficha técnica según mostrarTabla
                if (mostrarTabla == "1") {
                    modalFicha.style.display = "block";
                    renderFichaFromText(fichaRaw);
                } else {
                    modalFicha.style.display = "none";
                    modalFicha.innerHTML = ""; // Limpia el contenido si está oculto
                }
            

                // Actualiza el contenido del título del modal con el título del producto obtenido del botón
                modalTitulo.textContent = titulo; 

                // Llama a la función para manejar el subtítulo con límite de 3 líneas y botón "ver más"
                setSubtituloModal(subtitulo);

                // Actualiza la fuente de la imagen del modal con la fuente obtenida del botón, para mostrar la imagen correspondiente al producto seleccionado
                // --- Carrusel: separa todas las imágenes y muestra la primera ---
                imagenesCarrusel = (imgSrc || '').split(/,\s*\n|\n|\r\n?/).map(s => s.trim()).filter(Boolean);
                indiceCarrusel = 0;
                miniaturas();
                mostrarImagenCarrusel(indiceCarrusel);

                // Actualiza el contenido de la fecha de creación del modal con la fecha de creación del producto obtenida del botón
                modalCreadoEn.textContent = creadoEn;

                // Actualiza el contenido del código del modal con el código del producto obtenido del botón
                modalCodigo.textContent = codigo;

                // Actualiza el contenido de la descripción del modal con la descripción del producto obtenida del botón
                setDescripcionModal(descripcion);

                // Muestra el modal estableciendo su estilo de visualización a "flex", para que se muestre como un contenedor flexible y se centre en la pantalla
                modal.style.display = 'flex'; 
            });
        });

        // Función para decodificar una cadena de texto codificada en Base64 a UTF-8, que se utiliza para decodificar la ficha técnica del producto antes de procesarla y mostrarla en el modal
        function decodeBase64Utf8(b64 = '') {

            // Si la cadena Base64 está vacía o es nula
            try {

                // Decodifica la cadena de texto codificada en Base64 a una cadena de texto en formato UTF-8, utilizando el método "atob" para decodificar la cadena Base64 a binario, luego convierte el binario a un array de bytes, y finalmente utiliza "TextDecoder" para convertir el array de bytes a una cadena de texto UTF-8 legible
                const binary = atob(b64);

                // Convierte el binario a un array de bytes utilizando "Uint8Array.from", donde cada carácter del binario se convierte a su código de carácter (charCodeAt) para formar el array de bytes, y luego utiliza "TextDecoder" para decodificar el array de bytes a una cadena de texto UTF-8 legible
                const bytes = Uint8Array.from(binary, c => c.charCodeAt(0));

                // Devuelve la cadena de texto decodificada en UTF-8, que representa la ficha técnica del producto, o una cadena vacía si ocurre algún error durante el proceso de decodificación (por ejemplo, si la cadena Base64 no es válida)
                return new TextDecoder('utf-8').decode(bytes);

            // Si ocurre un error durante la decodificación (por ejemplo, si la cadena Base64 no es válida), se captura el error y se devuelve una cadena vacía para indicar que no se pudo decodificar la ficha técnica
            } catch {

                // Si ocurre un error durante la decodificación (por ejemplo, si la cadena Base64 no es válida), se captura el error y se devuelve una cadena vacía para indicar que no se pudo decodificar la ficha técnica
                return '';
            }
        }

        // Escape básico para evitar inyectar HTML/script al imprimir valores como texto
        function escapeHtml(str = '') {
            // Convierte el valor a una cadena de texto (en caso de que no lo sea) y luego reemplaza los caracteres especiales que podrían ser interpretados como HTML por sus equivalentes de entidad HTML, para evitar la inyección de código malicioso al mostrar valores como texto en el modal
            return String(str)
                .replaceAll('&', '&amp;')
                .replaceAll('<', '&lt;')
                .replaceAll('>', '&gt;')
                .replaceAll('"', '&quot;')
                .replaceAll("'", '&#039;');
        }


        // Función para renderizar la ficha técnica a partir de un texto plano con formato de líneas "clave: valor" o "clave=valor" o "clave|valor", que se utiliza para mostrar la ficha técnica del producto en el modal de manera estructurada y legible
        function renderFichaFromText(raw) {

            // Elimina espacios en blanco al inicio y al final del texto, para limpiar el texto de la ficha técnica antes de procesarlo
            const text = (raw || '').trim();

            // Si el texto está vacío después de eliminar los espacios en blanco
            if (!text) {

                // Si el texto está vacío después de eliminar los espacios en blanco, muestra un mensaje de error en la sección de la ficha técnica del modal indicando que la ficha técnica no está disponible, y luego sale de la función para evitar intentar procesar un texto vacío
                modalFicha.innerHTML = '<p class="ficha_error">Ficha técnica no disponible.</p>';

                // retorna para salir de la funcion y evitar procesar un texto vacío
                return;
            }

            // Divide por líneas (soporta \r\n y \n)
            const lines = text.split(/\r?\n/).map(l => l.trim()).filter(Boolean);

            // Procesa cada línea para extraer pares clave-valor utilizando los posibles separadores (":", "=", "|"), y almacena los pares en un array para luego renderizarlos en una tabla dentro del modal. Si una línea no contiene un separador válido, se ignora. Si después de procesar todas las líneas no se encuentran pares clave-valor válidos, se muestra un mensaje de error indicando que la ficha técnica está vacía o tiene un formato inválido.
            const pairs = [];
            // Recorre cada línea del texto de la ficha técnica para extraer los pares clave-valor utilizando los posibles separadores (":", "=", "|")
            for (const line of lines) {

                // Detecta los caracteres especiales
                let sep = null;
                if (line.includes(':')) sep = ':';
                else if (line.includes('=')) sep = '=';
                else if (line.includes('|')) sep = '|';
                else if (line.includes(' - ')) sep = ' - ';
                else if (line.includes(',')) sep = ',';

                // Si no se encuentra ningún separador válido en la línea, se ignora esa línea y se continúa con la siguiente iteración del bucle, para procesar solo las líneas que contienen un formato válido de clave-valor.
                if (!sep) continue;

                // Divide la línea en clave y valor utilizando el separador detectado, y elimina los espacios en blanco al inicio y al final de ambos, para obtener la clave y el valor limpios que se mostrarán en la tabla de la ficha técnica del modal
                const idx = line.indexOf(sep);
                // Extrae la clave de la línea tomando la parte antes del separador y eliminando los espacios en blanco al inicio y al final, para obtener la clave limpia que se mostrará en la tabla de la ficha técnica del modal
                const key = line.slice(0, idx).trim();
                // Extrae el valor de la línea tomando la parte después del separador y eliminando los espacios en blanco al inicio y al final, para obtener el valor limpio que se mostrará en la tabla de la ficha técnica del modal
                const val = line.slice(idx + 1).trim();
                
                // Si tanto la clave como el valor están vacíos después de eliminar los espacios en blanco, se ignora esa línea y se continúa con la siguiente iteración del bucle, para procesar solo las líneas que contienen información válida de clave-valor.
                if (!key && !val) continue;
                // Agrega el par clave-valor al array de pares para luego renderizarlos en una tabla dentro del modal, utilizando la función "escapeHtml" para evitar la inyección de código malicioso al mostrar los valores como texto en la tabla de la ficha técnica del modal
                pairs.push([key, val]);
            }
            
            // Si después de procesar todas las líneas no se encuentran pares clave-valor válidos, muestra un mensaje de error en la sección de la ficha técnica del modal indicando que la ficha técnica está vacía o tiene un formato inválido, y luego sale de la función para evitar intentar renderizar una tabla sin datos válidos.
            if (pairs.length === 0) {
                // mensaje de error en la sección de la ficha técnica del modal indicando que la ficha técnica está vacía o tiene un formato inválido, para informar al usuario que no se pudo mostrar la ficha técnica debido a que el texto proporcionado no contiene información válida de clave-valor.
                modalFicha.innerHTML = '<p class="ficha_error">Ficha técnica vacía o con formato inválido.</p>';
                // retorna para salir de la funcion y evitar intentar renderizar una tabla sin datos válidos
                return;
            }
            
            // Renderiza la tabla de la ficha técnica dentro del modal utilizando los pares clave-valor extraídos del texto, creando una fila para cada par y utilizando la función "escapeHtml" para evitar la inyección de código malicioso al mostrar los valores como texto en la tabla de la ficha técnica del modal. La tabla se muestra con un encabezado que indica "Característica" y "Valor", y luego se agregan las filas correspondientes a cada par clave-valor.
            const rows = pairs
                // Crea una fila de tabla para cada par clave-valor utilizando la función "escapeHtml" para evitar la inyección de código malicioso al mostrar los valores como texto en la tabla de la ficha técnica del modal, y luego une todas las filas en una sola cadena de texto que se insertará dentro de la tabla en el modal.
                .map(([k, v]) => `<tr><td>${escapeHtml(k)}</td><td>${escapeHtml(v)}</td></tr>`)
                // Une todas las filas en una sola cadena de texto que se insertará dentro de la tabla en el modal, para mostrar la ficha técnica del producto de manera estructurada y legible.
                .join('');

            // Inserta la tabla de la ficha técnica en el modal utilizando el contenido generado a partir de los pares clave-valor extraídos del texto, para mostrar la ficha técnica del producto de manera estructurada y legible dentro del modal.
            modalFicha.innerHTML = `
                <table class="empresa_4_ficha_tecnica_tabla">
                    <tr><th>Característica</th><th>Valor</th></tr>
                    ${rows}
                </table>
            `;
        }

        // Agrega un evento de clic al botón de cerrar del modal para ocultar el modal cuando se haga clic en él
        cerrar.onclick = function() {

            // Oculta el modal estableciendo su estilo de visualización a "none", para que deje de mostrarse en la pantalla
            modal.style.display = 'none'; 
            
        };   


       // Agrega un evento de clic a cualquier área fuera del contenido del modal para ocultar el modal cuando se haga clic en esa área
        window.onclick = function(event) {

            // Verifica si el área clickeada es el modal (es decir, fuera del contenido del modal), para cerrar el modal si se hace clic en esa área
            if (event.target == modal) { 

                // Oculta el modal estableciendo su estilo de visualización a "none", para que deje de mostrarse en la pantalla si se hace clic fuera del contenido del modal
               modal.style.display = 'none'; 

            }
        };

    });



//  -------------------------------------------------------------------------------------------------------------
//  -------------------------------------------------- FIN empresa_4 .JS ----------------------------------------
//  ------------------------------------------------------------------------------------------------------------- 
