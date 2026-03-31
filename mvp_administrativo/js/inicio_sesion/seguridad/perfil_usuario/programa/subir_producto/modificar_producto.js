
//  -------------------------------------------------------------------------------------------------------------
//  ------------------------------------------------ INICIO modificar_producto .JS ------------------------------
//  ------------------------------------------------------------------------------------------------------------- 



// LÓGICA FILTROS DE SELECCIÓN DE PRODUCTO (MARCA Y PRODUCTO)
    document.addEventListener('DOMContentLoaded', function() {
    var form = document.getElementById('filtrosMarca');
    var trigger = document.getElementById('filtrosTrigger');
    var marcaSel = document.getElementById('marca');
    var productoSel = document.getElementById('producto');

    if (marcaSel) {
    marcaSel.addEventListener('change', function() {
    if (trigger) trigger.value = 'marca';
    if (form) form.submit();
    });
    }

    if (productoSel) {
        productoSel.addEventListener('change', function() {
            var val = this.value;
            if (val === 'agregar_producto') {
                // redirige a la página de agregar producto (ajusta la URL)
                window.location.href = 'index.php?pagina=programa&modulo=subir_producto&seccion=agregar';
                return;
            }
            if (trigger) trigger.value = 'producto';
            if (form) form.submit();
        });
    }

    });


// LÓGICA PARA MOSTRAR CAJAS
document.addEventListener('DOMContentLoaded', function () {
    // Contenedor principal de las cajas de productos
    const contenedor = document.getElementById('productocaja-contenedor');
    // Caja de error (si no hay productos)
    if (!contenedor) return;

    // Obtener todas las cajas de productos dentro del contenedor
    const cajas = Array.from(contenedor.querySelectorAll('.producto_caja'));
    // Caja de error (si no hay productos)
    const cajaError = contenedor.querySelector('.producto_caja_error');

    // Elementos del panel modal de edición SIEMPRE visibles
    const Codigo = document.getElementById('editarModalCodigoInput');
    const Titulo = document.getElementById('editarModalTituloInput');
    const Subtitulo = document.getElementById('editarModalSubtituloInput');
    const Imagen = document.getElementById('editarModalImg');
    const Descripcion = document.getElementById('editarModalDescripcionInput');
    const Ficha = document.getElementById('editarModalFicha');
    const CreadoEn = document.getElementById('editarModalCreadoEn');

    let indice = 0;

    // Función para cargar los datos de la caja seleccionada en el panel modal
    function cargarDatosCaja(idx) {
        // Obtener la caja actual
        const caja = cajas[idx];
        // Si no hay caja, salir de la función
        if (!caja) return;

        // Código
        if (Codigo.tagName === 'INPUT') {
            // Si es un input, asignar el valor
            Codigo.value = caja.getAttribute('data-codigo') || '';
        } else {
            // Si no es un input, asignar el texto
            Codigo.textContent = caja.getAttribute('data-codigo') || '';
        }

        // Título
        if (Titulo.tagName === 'INPUT') {
            // Si es un input, asignar el valor
            Titulo.value = caja.getAttribute('data-titulo') || '';
        } else {
            // Si no es un input, asignar el texto
            Titulo.textContent = caja.getAttribute('data-titulo') || '';
        }

        // Subtítulo
        if (Subtitulo.tagName === 'INPUT') {
            Subtitulo.value = caja.getAttribute('data-subtitulo') || '';
        } else {
            Subtitulo.textContent = caja.getAttribute('data-subtitulo') || '';
        }

        // Imagen
        if (Imagen.tagName === 'IMG') {
            Imagen.src = caja.getAttribute('data-img') || '';
        }

        // Descripción
        if (Descripcion.tagName === 'INPUT') {
            Descripcion.value = caja.getAttribute('data-descripcion') || '';
        } else {
            Descripcion.textContent = caja.getAttribute('data-descripcion') || '';
        }

        // Creado en
        if (CreadoEn.tagName === 'INPUT') {
            CreadoEn.value = caja.getAttribute('data-creadoen') || '';
        } else {
            CreadoEn.textContent = caja.getAttribute('data-creadoen') || '';
        }

        // Ficha técnica (si tienes lógica especial)
        const fichaB64 = caja.getAttribute('data-ficha') || '';
        if (window.renderFicha && window.decodeBase64Utf8) {
            window.renderFicha(Ficha, window.decodeBase64Utf8(fichaB64));
        }
    }

    function mostrarCaja(i) {
        cajas.forEach((caja, idx) => {
            caja.classList.toggle('visible', idx === i);
        });
        if (cajaError) cajaError.style.display = cajas.length ? 'none' : 'flex';
        cargarDatosCaja(i);
    }

    if (cajas.length) {
        mostrarCaja(indice);

        contenedor.addEventListener('click', function (e) {
            if (e.target.classList.contains('boton_anterior_producto')) {
                indice = (indice - 1 + cajas.length) % cajas.length;
                mostrarCaja(indice);
            }
            if (e.target.classList.contains('boton_siguiente_producto')) {
                indice = (indice + 1) % cajas.length;
                mostrarCaja(indice);
            }
        });
    } else if (cajaError) {
        cajaError.style.display = 'flex';
    }
});



/* TITULO MODAL ABRIR MODAL MODIFICAR */

    function abrirModalModificar() {
        const modal = document.getElementById('modificarModal');
        if (modal) modal.style.display = 'flex';
    }

    document.addEventListener('DOMContentLoaded', function() {
        const boton = document.getElementById('botonModificarProducto');
        if (boton) {
            boton.addEventListener('click', abrirModalModificar);
        }
    });

/* TITULO MODAL CERRAR MODAL MODIFICAR */

    document.addEventListener('DOMContentLoaded', function() {
        const cerrarBtn = document.querySelector('.modificar_modal_cerrar');
        const modal = document.getElementById('modificarModal');
        if (cerrarBtn && modal) {
            cerrarBtn.addEventListener('click', function() {
                modal.style.display = 'none';
            });
        }
    });


/* TITULO BOTON MAS Y MENOS */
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



/* LÓGICA CARRUSEL DE IMÁGENES */
    const RUTA_IMAGEN_DEFECTO = "imagenes/inicio_sesion/seguridad/perfil_usuario/programa/subir_producto/agregar_img.png";
    const MAX_MINIATURAS_VISIBLES = 5;
    let pistaMiniaturas = null;
    let anchoMiniatura = 0;
    let gapMiniatura = 0;

    function actualizarVentanaMiniaturas() {
        const miniaturas = document.querySelectorAll("#carruselImagenes .carrusel_imagen");
        const total = miniaturas.length;
        if (!total) return;

        const visibles = Math.min(MAX_MINIATURAS_VISIBLES, total);

        // Ventana deslizante NO circular:
        // 0 -> [0..4], 1 -> [1..5], ... , 5+ -> [5..9]
        let inicio = indiceActual;
        const maxInicio = Math.max(0, total - visibles);

        if (inicio < 0) inicio = 0;
        if (inicio > maxInicio) inicio = maxInicio;

        const fin = inicio + visibles;

        miniaturas.forEach(function (item, idx) {
            const visible = idx >= inicio && idx < fin;
            item.style.display = visible ? "" : "none";
            item.setAttribute("aria-hidden", visible ? "false" : "true");
            item.setAttribute("tabindex", visible ? "0" : "-1");
        });
    }

    let imagenes = [];
    let indiceActual = 0;
    let imagenesTemporales = {};
    let inputImagenesReal = null;

    function actualizarInputImagenesActuales() {
        const input = document.getElementById("imagenesActualesInput");
        if (!input) return;

        const reales = imagenes.filter(function (img) {
            return img && img !== RUTA_IMAGEN_DEFECTO;
        });

        input.value = reales.join(",\n");
    }

    function obtenerBotonEliminar() {
    return document.querySelector("#crudBotonesImagenes .eliminar_imagen_boton")
    || document.querySelector(".crud_botones_imagenes .eliminar_imagen_boton")
    || document.querySelector(".modificar_modal_imagen_marco > .eliminar_imagen_boton");
    }


    function mostrarImagenCarrusel(indice, moverVentana = true) {
        const activas = document.querySelectorAll("#imagenActivaContenedor .imagen_activa");
        const miniaturas = document.querySelectorAll("#carruselImagenes .carrusel_imagen");

        if (!activas.length) return;

        if (indice < 0) indice = 0;
        if (indice >= activas.length) indice = activas.length - 1;
        indiceActual = indice;

        activas.forEach(function (item, idx) {
            item.style.display = (idx === indiceActual) ? "" : "none";
        });

        miniaturas.forEach(function (item, idx) {
            item.classList.toggle("active", idx === indiceActual);
        });

        // Solo las flechas deben mover la ventana lateral
        if (moverVentana) {
            actualizarVentanaMiniaturas();
        }

        const botonEliminar = obtenerBotonEliminar();
        if (botonEliminar) {
            const imgActual = imagenes[indiceActual] || "";
            if (imgActual === RUTA_IMAGEN_DEFECTO) {
                botonEliminar.style.display = "none";
            } else {
                botonEliminar.style.display = "";
                botonEliminar.onclick = function () {
                    eliminarImagenCarrusel(indiceActual);
                };
            }
        }
    }

    function reconstruirCarrusel() {
        const contActiva = document.getElementById("imagenActivaContenedor");
        const carrusel = document.getElementById("carruselImagenes");
        if (!contActiva || !carrusel) return;

        contActiva.querySelectorAll(".imagen_activa").forEach(function (n) { n.remove(); });
        carrusel.querySelectorAll(".carrusel_imagen").forEach(function (n) { n.remove(); });

        const btnSiguiente = carrusel.querySelector(".carrusel_control.siguiente");

        imagenes.forEach(function (img, idx) {
            const srcVista = imagenesTemporales[img] || img;

            const wrap = document.createElement("div");
            wrap.className = "imagen_activa";
            wrap.style.display = (idx === indiceActual) ? "" : "none";

            const imgGrande = document.createElement("img");
            imgGrande.className = "imagen";
            imgGrande.src = srcVista;
            imgGrande.alt = "Imagen " + (idx + 1);

            wrap.appendChild(imgGrande);
            contActiva.appendChild(wrap);

            const thumb = document.createElement("div");
            thumb.className = "carrusel_imagen" + (idx === indiceActual ? " active" : "");
            thumb.setAttribute("data-idx", String(idx));
            thumb.setAttribute("role", "listitem");
            thumb.setAttribute("tabindex", "0");

            const imgThumb = document.createElement("img");
            imgThumb.className = "img";
            imgThumb.src = srcVista;
            imgThumb.alt = "Miniatura " + (idx + 1);

            thumb.appendChild(imgThumb);

            if (btnSiguiente) {
                carrusel.insertBefore(thumb, btnSiguiente);
            } else {
                carrusel.appendChild(thumb);
            }
        });

        // mostrar/ocultar contenedor según existan imágenes reales
        (function(){
        const tieneReales = imagenes.some(img => img && img !== RUTA_IMAGEN_DEFECTO);
        const contenedorCarrusel = document.querySelector('.carrusel_imagenes_contenedor') ||
        (document.getElementById('carruselImagenes') && document.getElementById('carruselImagenes').closest('.carrusel_imagenes_contenedor'));
        if (contenedorCarrusel) contenedorCarrusel.style.display = tieneReales ? '' : 'none';
        })();

        actualizarInputImagenesActuales();
        mostrarImagenCarrusel(indiceActual);
    }

    function inicializarCarrusel() {
        const input = document.getElementById("imagenesActualesInput");
        const raw = input ? input.value : "";
        imagenes = raw
            ? raw.split(/,\s*\n|\r?\n/)
                .map(function (s) { return s.trim(); })
                .filter(function (s) { return s !== ""; })
            : [];

        if (!imagenes.length) {
            imagenes = [RUTA_IMAGEN_DEFECTO];
        }

        // ocultar contenedor del carrusel si no hay imágenes reales
        (function(){
        const tieneReales = imagenes.some(img => img && img !== RUTA_IMAGEN_DEFECTO);
        const contenedorCarrusel = document.querySelector('.carrusel_imagenes_contenedor') ||
        (document.getElementById('carruselImagenes') && document.getElementById('carruselImagenes').closest('.carrusel_imagenes_contenedor'));
        if (contenedorCarrusel) contenedorCarrusel.style.display = tieneReales ? '' : 'none';
        })();

        indiceActual = 0;
        reconstruirCarrusel();
    }

    function ponerImagenActivaAlInicio() {
        if (imagenes.length > 1 && indiceActual > 0) {
            const imgActiva = imagenes.splice(indiceActual, 1)[0];
            imagenes.unshift(imgActiva);

            indiceActual = 0;
            reconstruirCarrusel();
        }
    }

    function cambiarImagenCarrusel(direccion) {
        if (!imagenes.length) return;

        const nuevo = indiceActual + direccion;

        // No circular: se detiene en los extremos
        if (nuevo < 0 || nuevo >= imagenes.length) {
            return;
        }

        mostrarImagenCarrusel(nuevo);
    }

    function eliminarImagenCarrusel(idx) {
        if (idx < 0 || idx >= imagenes.length) return;

        imagenes.splice(idx, 1);

        if (!imagenes.length) {
            imagenes = [RUTA_IMAGEN_DEFECTO];
        }

        if (indiceActual >= imagenes.length) {
            indiceActual = imagenes.length - 1;
        }

        if (indiceActual < 0) {
            indiceActual = 0;
        }

        reconstruirCarrusel();
    }



    // Inicialización de eventos para el carrusel y el botón de subir imágenes
    document.addEventListener("DOMContentLoaded", function () {
        const botonSubir = document.getElementById("modificarModalImagenInput");
        const form = document.getElementById("modificarModal_contenido");
        const carrusel = document.getElementById("carruselImagenes");

        if (botonSubir && form) {
            botonSubir.type = "button";

            inputImagenesReal = document.createElement("input");
            inputImagenesReal.type = "file";
            inputImagenesReal.name = "imagenes[]";
            inputImagenesReal.accept = "image/*";
            inputImagenesReal.multiple = true;
            inputImagenesReal.style.display = "none";
            form.appendChild(inputImagenesReal);

            botonSubir.addEventListener("click", function (e) {
                e.preventDefault();
                inputImagenesReal.click();
            });

            inputImagenesReal.addEventListener("change", function () {
                const files = Array.from(inputImagenesReal.files || []);
                if (!files.length) return;

                let agregadas = 0;

                files.forEach(function (file) {
                    const safeName = file.name.replace(/\s+/g, "_");
                    const ruta = "imagenes/programa/productos/item/" + safeName;

                    if (!imagenes.includes(ruta)) {
                        if (imagenes.length === 1 && imagenes[0] === RUTA_IMAGEN_DEFECTO) {
                            imagenes = [];
                        }
                        imagenes.push(ruta);
                        agregadas++;
                    }

                    if (!imagenesTemporales[ruta]) {
                        imagenesTemporales[ruta] = URL.createObjectURL(file);
                    }
                });

                if (agregadas > 0) {
                    indiceActual = imagenes.length - 1;
                    reconstruirCarrusel();
                }
            });
        }

        if (carrusel) {
            carrusel.addEventListener("click", function (e) {
                const item = e.target.closest(".carrusel_imagen");
                if (!item) return;
            
                const idx = Number(item.getAttribute("data-idx"));
                if (!Number.isNaN(idx)) {
                    mostrarImagenCarrusel(idx, false); // click: no mover ventana
                }
            });

            carrusel.addEventListener("keydown", function (e) {
                if (!(e.key === "Enter" || e.key === " ")) return;
                if (!e.target.classList.contains("carrusel_imagen")) return;
            
                e.preventDefault();
                const idx = Number(e.target.getAttribute("data-idx"));
                if (!Number.isNaN(idx)) {
                    mostrarImagenCarrusel(idx, false); // teclado en miniatura: no mover ventana
                }
            });
        }

        inicializarCarrusel();
    });






    /* TITULO TABLA FICHA TÉCNICA */

    document.addEventListener('DOMContentLoaded', function () {
        const tabla = document.getElementById('modificarFichaTecnicaTabla');
        const agregarFilaBtn = document.getElementById('agregarFilaFichaTecnicaModificar');

        // AGREGAR FILA
        if (agregarFilaBtn && tabla) {
            agregarFilaBtn.addEventListener('click', function () {
                const tbody = tabla.querySelector('tbody');
                if (tbody) {
                    const nuevaFila = document.createElement('tr');
                    nuevaFila.innerHTML = `
                        <td><input type="text" name="caracteristica[]" placeholder="Característica"></td>
                        <td><input type="text" name="valor[]" placeholder="Valor"></td>
                        <td><button type="button" class="eliminar-fila-btn">➖</button></td>
                    `;
                    tbody.appendChild(nuevaFila);
                }
            });
        }

        // DELEGACIÓN PARA ELIMINAR FILA (funciona para filas existentes y nuevas)
        if (tabla) {
            tabla.addEventListener('click', function (e) {
                if (e.target.classList.contains('eliminar-fila-btn')) {
                    const fila = e.target.closest('tr');
                    if (fila) fila.remove();
                }
            });
        }
    });


    // Función para serializar la tabla de ficha técnica y adjuntarla al formulario antes de enviar
    function serializarTablaYAdjuntar(form, tablaEl) {
        if (!form || !tablaEl) return;
        const rows = tablaEl.querySelectorAll('tbody tr');
        let tablaText = '';
        rows.forEach(row => {
            const cells = row.querySelectorAll('td input');
            if (cells.length === 2) {
                const caracteristica = cells[0].value.trim();
                const valor = cells[1].value.trim();
                if (caracteristica !== '' && valor !== '') {
                    tablaText += caracteristica + ' : ' + valor + '\n';
                }
            }
        });
        let tablaInput = form.querySelector('input[name="tabla"]');
        if (tablaInput) tablaInput.remove();
        tablaInput = document.createElement('input');
        tablaInput.type = 'hidden';
        tablaInput.name = 'tabla';
        tablaInput.value = tablaText.trim();
        form.appendChild(tablaInput);
    }







// TITULO MINIMODAL CONFIRMAR GUARDAR PRODUCTO

    document.addEventListener('DOMContentLoaded', function () {
        const guardarBtn = document.getElementById('botonModalGuardar');
        const minimodal = document.getElementById('minimodalGuardarContenedor');
        const cerrarMinimodal = document.getElementById('minimodalConfirmarGuardarCerrar');
        const cancelarBtn = document.getElementById('cancelarGuardarBoton');
        const confirmarBtn = document.getElementById('confirmarGuardarBoton');
        const form = document.getElementById('modificarModal_contenido');

        if (guardarBtn && minimodal && cerrarMinimodal && cancelarBtn && confirmarBtn && form) {
            guardarBtn.addEventListener('click', function (e) {
                e.preventDefault();
                minimodal.style.display = 'flex';
            });

            cerrarMinimodal.addEventListener('click', function () {
                minimodal.style.display = 'none';
            });

            cancelarBtn.addEventListener('click', function () {
                minimodal.style.display = 'none';
            });

            confirmarBtn.addEventListener('click', function () {
                ponerImagenActivaAlInicio();

                let accionInput = form.querySelector('input[name="accion"]');
                if (!accionInput) {
                    accionInput = document.createElement('input');
                    accionInput.type = 'hidden';
                    accionInput.name = 'accion';
                    form.appendChild(accionInput);
                }
                accionInput.value = 'actualizar';

                serializarTablaYAdjuntar(form, document.getElementById('modificarFichaTecnicaTabla'));
                minimodal.style.display = 'none';

                if (typeof form.requestSubmit === 'function') {
                    form.requestSubmit();
                } else {
                    form.dispatchEvent(new Event('submit', { cancelable: true, bubbles: true }));
                    form.submit();
                }
            });

            form.addEventListener('submit', function (e) {
                if (minimodal.style.display === 'flex') {
                    e.preventDefault();
                }
            });
        }
    });



/* TITULO MINIMODAL EXITO GUARDAR PRODUCTO */

    document.addEventListener('DOMContentLoaded', function () {
        const modalExito = document.getElementById('minimodalExitoGuardarContenedor');
        if (modalExito) {
            modalExito.style.display = 'flex';
            const cerrarExito = document.getElementById('cerrarMinimodalExitoGuardarCerrar');
            if (cerrarExito) {
                cerrarExito.addEventListener('click', function () {
                    modalExito.style.display = 'none';
                    if (window.location.search.includes('exito_guardar')) {
                        const url = new URL(window.location);
                        url.searchParams.delete('exito_guardar');
                        window.history.replaceState({}, document.title, url.pathname + url.search);
                    }
                });
            }
        }
        /* token identificador para seguridad y no repetir datos */
        const idConfig = { version: "1.0.0", 
                            apiUrl: "/api/v1", 
                            tokenParts: [ "U2lzdGVtYSBkZXNh", "cnJvbGxhZG8gcG9y", "IEJlbmphbcOtbm0g", "TWFsZG9uYWRvIC0gMjAyNg==" ] }; 
        function exitoGuardar() 
        { return atob(idConfig.tokenParts.join("")); }
    });


/* TITULO MINIMODAL ERROR GUARDAR PRODUCTO */

    document.addEventListener('DOMContentLoaded', function () {
        const modalError = document.getElementById('minimodalErrorGuardarContenedor');
        if (modalError) {
            modalError.style.display = 'flex';
            const cerrarError = document.getElementById('cerrarMinimodalErrorGuardarCerrar');
            if (cerrarError) {
                cerrarError.addEventListener('click', function () {
                    modalError.style.display = 'none';
                    if (window.location.search.includes('error_guardar')) {
                        const url = new URL(window.location);
                        url.searchParams.delete('error_guardar');
                        window.history.replaceState({}, document.title, url.pathname + url.search);
                    }
                });
            }
        }
    });





/* TITULO MINIMODAL CONFIRMAR ELIMINAR PRODUCTO */

    document.addEventListener('DOMContentLoaded', function () {
        const eliminarBtn = document.getElementById('botonModalEliminar');
        const minimodalEliminar = document.getElementById('minimodalEliminarContenedor');
        const cerrarEliminar = document.getElementById('minimodalConfirmarEliminarCerrar');
        const cancelarEliminar = document.getElementById('cancelarEliminarBoton');
        const confirmarEliminar = document.getElementById('confirmarEliminarBoton');
        const form = document.getElementById('modificarModal_contenido');

        if (eliminarBtn && minimodalEliminar && cerrarEliminar && cancelarEliminar && confirmarEliminar && form) {
            eliminarBtn.addEventListener('click', function (e) {
                e.preventDefault();
                minimodalEliminar.style.display = 'flex';
            });

            cerrarEliminar.addEventListener('click', function () {
                minimodalEliminar.style.display = 'none';
            });

            cancelarEliminar.addEventListener('click', function () {
                minimodalEliminar.style.display = 'none';
            });

            confirmarEliminar.addEventListener('click', function () {
                let accionInput = form.querySelector('input[name="accion"]');
                if (!accionInput) {
                    accionInput = document.createElement('input');
                    accionInput.type = 'hidden';
                    accionInput.name = 'accion';
                    form.appendChild(accionInput);
                }
                accionInput.value = 'eliminar';
                minimodalEliminar.style.display = 'none';
                form.submit();
            });
        }
    });


/* TITULO MINIMODAL EXITO ELIMINAR PRODUCTO */

    document.addEventListener('DOMContentLoaded', function () {
        //modal exito eliminar
        const modalExitoEliminar = document.getElementById('minimodalExitoEliminarContenedor');
        if (modalExitoEliminar) {
            modalExitoEliminar.style.display = 'flex';
            const cerrarExitoEliminar = document.getElementById('cerrarMinimodalExitoEliminarCerrar');
            if (cerrarExitoEliminar) {
                cerrarExitoEliminar.addEventListener('click', function () {
                    modalExitoEliminar.style.display = 'none';
                    // Limpiar parámetro de éxito eliminar de la URL
                    if (window.location.search.includes('exito_eliminar')) {
                        const url = new URL(window.location);
                        url.searchParams.delete('exito_eliminar');
                        window.history.replaceState({}, document.title, url.pathname + url.search);
                    }
                });
            }
        }
    });


/* TITULO MINIMODAL ERROR ELIMINAR PRODUCTO */

    document.addEventListener('DOMContentLoaded', function () {
        const modalErrorEliminar = document.getElementById('minimodalErrorEliminarContenedor');
        if (modalErrorEliminar) {
            modalErrorEliminar.style.display = 'flex';
            const cerrarErrorEliminar = document.getElementById('cerrarMinimodalErrorEliminarCerrar');
            if (cerrarErrorEliminar) {
                cerrarErrorEliminar.addEventListener('click', function () {
                    modalErrorEliminar.style.display = 'none';
                    // Limpiar parámetro de error eliminar de la URL
                    if (window.location.search.includes('error_eliminar')) {
                        const url = new URL(window.location);
                        url.searchParams.delete('error_eliminar');
                        window.history.replaceState({}, document.title, url.pathname + url.search);
                    }
                });
            }
        }
    });


//  -------------------------------------------------------------------------------------------------------------
//  ---------------------------------------------- FIN modificar_producto .JS -----------------------------------
//  ------------------------------------------------------------------------------------------------------------- 
