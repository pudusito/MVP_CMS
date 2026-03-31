
/* --------------------------------------------------------------------------------------------------------------
   ---------------------------------------------- INICIO editor_tamano .JS --------------------------------------
   -------------------------------------------------------------------------------------------------------------- */

// TITULO CARGA DE ESTILOS

	// sin codigo

// TITULO BODY

	// sin codigo

// TITULO VALORES POR DEFECTO

	// sin codigo

// TITULO OBTENCIÓN DE CONFIGURACIÓN (BD)

	// sin codigo

// TITULO CONTENEDOR PRINCIPAL EDITOR TAMAÑO

	// sin codigo

// TITULO ENCABEZADO DEL EDITOR

	// sin codigo

// TITULO CONTROLES DE TAMAÑO (SELECTOR + SLIDERS)

	// helper: limita un valor numérico según atributos min/max de un input (si existen)
	function limitar_por_atributos(elemento_input, valor){

		// si no existe el input, devuelve el valor tal cual
		if (!elemento_input) return valor;

		// leer min/max desde atributos (si no existen, quedan como NaN)
		const valor_minimo = parseInt(elemento_input.getAttribute("min"), 10);
		const valor_maximo = parseInt(elemento_input.getAttribute("max"), 10);

		// si min es número, aplicar mínimo
		if (!Number.isNaN(valor_minimo)) valor = Math.max(valor_minimo, valor);

		// si max es número, aplicar máximo
		if (!Number.isNaN(valor_maximo)) valor = Math.min(valor_maximo, valor);

		// devolver valor ya clamped
		return valor;
	}

	// helper: deja solo dígitos (para asegurar "solo pixeles")
	function dejar_solo_digitos(texto){
		
		// convierte a string seguro y elimina todo lo que no sea 0-9
		return String(texto || "").replace(/[^\d]/g, "");
	}

	// helper para bindear solo input number + envío al padre
	function enlazar_input_numerico(elemento_input, campo){

		// si no existe el input, terminar
		if (!elemento_input) return;

		// función que procesa el valor
		function procesar_valor(){

			// limpiar valor
			elemento_input.value = dejar_solo_digitos(elemento_input.value);

			// convertir a número entero
			let valor = parseInt(elemento_input.value, 10);

			// si es NaN, usar el valor mínimo del input o 1 como respaldo
			if (Number.isNaN(valor)) {
				const valor_minimo = parseInt(elemento_input.getAttribute("min"), 10);
				valor = Number.isNaN(valor_minimo) ? 1 : valor_minimo;
			}

			// aplicar min/max definidos en el input
			valor = limitar_por_atributos(elemento_input, valor);

			// reescribir valor limpio
			elemento_input.value = valor;

			// enviar al padre
			enviar_tamano_al_padre(campo, valor);
		}

		// cuando el usuario escribe
		elemento_input.addEventListener("input", procesar_valor);

		// cuando usa scroll del mouse
		elemento_input.addEventListener("change", procesar_valor);

		// cuando sale del input
		elemento_input.addEventListener("blur", procesar_valor);
	}

	// muestra solo el grupo del "campo" seleccionado, y oculta los demás
	function mostrar_solo_grupo_tamano(campo){

		// buscar todos los grupos de tamaño del editor
		const grupos = document.querySelectorAll(".grupo_selector_tamano");

		// recorrer todos los grupos y ocultar/mostrar según data-campo
		grupos.forEach((grupo) => {

			// lee el campo que representa este grupo
			const campo_grupo = grupo.getAttribute("data-campo") || "";

			// si coincide con el seleccionado, mostrar; si no, ocultar
			if (campo_grupo === campo){
				grupo.classList.remove("grupo_selector_tamano_oculto");
			}else{
				grupo.classList.add("grupo_selector_tamano_oculto");
			}
		});
	}

// TITULO SELECTOR DE OBJETO A EDITAR

	// sin codigo

// TITULO SLIDERS

	// sin codigo

// TITULO VARIABLES PARA JAVASCRIPT

	// obtiene el selector principal (qué tamaño editar)
	const selector_tamano_objetivo = document.getElementById("selector_tamano_objetivo");

	// obtiene input del tamaño del botón
	const numero_tamano_boton_iframe = document.getElementById("numero_tamano_boton_iframe");

	// obtiene input del tamaño del logo del botón
	const numero_tamano_logotipo_boton_iframe = document.getElementById("numero_tamano_logotipo_boton_iframe");

	// obtiene input del tamaño del logo del chat
	const numero_tamano_logotipo_chat_iframe = document.getElementById("numero_tamano_logotipo_chat_iframe");

	// obtiene input del ancho del contenedor del chat
	const numero_tamano_ancho_chat_iframe = document.getElementById("numero_tamano_ancho_chat_iframe");

	// obtiene input del padding del header
	const numero_tamano_relleno_encabezado_iframe = document.getElementById("numero_tamano_relleno_encabezado_iframe");

	// obtiene input del alto del contenedor del chat
	const numero_tamano_alto_chat_iframe = document.getElementById("numero_tamano_alto_chat_iframe");

	// obtiene input del tamaño del botón cerrar
	const numero_tamano_boton_cerrar_iframe = document.getElementById("numero_tamano_boton_cerrar_iframe");

	// obtiene input del zoom de la imagen de fondo del chat
	const numero_zoom_fondo_ventana_chat_iframe = document.getElementById("numero_zoom_fondo_ventana_chat_iframe");

	// muestra u oculta la opción de zoom del fondo según si existe imagen activa
	function actualizar_visibilidad_control_zoom_fondo_chat(){

		// selector principal
		const selector = document.getElementById("selector_tamano_objetivo");

		// opción zoom dentro del selector
		const opcion_zoom = selector ? selector.querySelector('option[value="fondo_ventana_chat_zoom"]') : null;

		// grupo visual del zoom
		const grupo_zoom = document.getElementById("grupo_zoom_fondo_ventana_chat");

		// leer config del padre si existe
		const configuracion_padre = window.parent?.configuracion_whatsapp || window.WHATSAPP_CONFIG || null;

		// validar si hay imagen de fondo activa
		const hay_fondo_activo = !!(
			configuracion_padre &&
			parseInt(configuracion_padre.fondo_ventana_chat_imagen_activa ?? 0, 10) === 1 &&
			String(configuracion_padre.fondo_ventana_chat_imagen || "").trim() !== ""
		);

		// mostrar u ocultar opción del selector
		if (opcion_zoom){
			opcion_zoom.hidden = !hay_fondo_activo;
		}

		// si no hay fondo activo y justo estaba seleccionado el zoom, volver a alto chat
		if (selector && !hay_fondo_activo && selector.value === "fondo_ventana_chat_zoom"){
			selector.value = "tam_chat_alto";
			mostrar_solo_grupo_tamano("tam_chat_alto");
		}

		// si sí hay fondo activo y justo está seleccionado zoom, mostrar su grupo
		if (selector && hay_fondo_activo && selector.value === "fondo_ventana_chat_zoom"){
			mostrar_solo_grupo_tamano("fondo_ventana_chat_zoom");
		}

		// ocultar grupo visual si no corresponde
		if (grupo_zoom && !hay_fondo_activo){
			grupo_zoom.classList.add("grupo_selector_tamano_oculto");
		}
	}

	// recibe selección desde el padre (whatsapp1.js) para cambiar automáticamente el selector y mostrar el control correcto
	window.addEventListener("message", (evento) => {

		// seguridad: solo aceptar mismo origen
		if (evento.origin !== window.location.origin) return;

		// datos del mensaje
		const datos = evento.data || {};

		// antes de cualquier cosa, refrescar la visibilidad del control de zoom
		actualizar_visibilidad_control_zoom_fondo_chat();

		// validar tipo esperado
		if (datos.type !== "SELECCION_TAMANO_WHATSAPP") return;

		// leer campo de tamaño a seleccionar
		const campo = String(datos.campo || "").trim();

		// si viene vacío, no hace nada
		if (!campo) return;

		// si no existe selector, no se puede sincronizar
		if (!selector_tamano_objetivo) return;

		// verificar si existe una opción real para ese campo en el selector
		const opcion_existe = Array.from(selector_tamano_objetivo.options).some((opcion) => opcion.value === campo && !opcion.hidden);

		// si existe la opción, sincronizar selector y grupo visible
		if (opcion_existe){
			selector_tamano_objetivo.value = campo;
			mostrar_solo_grupo_tamano(campo);
		}

		// enfocar el input numérico correspondiente para editar rápido
		const mapa_enfoque = {
			tam_boton: numero_tamano_boton_iframe,
			tam_logo_boton: numero_tamano_logotipo_boton_iframe,
			tam_logo_chat: numero_tamano_logotipo_chat_iframe,
			tam_chat_ancho: numero_tamano_ancho_chat_iframe,
			tam_header_padding: numero_tamano_relleno_encabezado_iframe,
			tam_chat_alto: numero_tamano_alto_chat_iframe,
			fondo_ventana_chat_zoom: numero_zoom_fondo_ventana_chat_iframe,
			tam_cerrar: numero_tamano_boton_cerrar_iframe
		};

		// si existe input asociado, enfocar sin hacer scroll
		const input_enfoque = mapa_enfoque[campo] || null;

		if (input_enfoque){
			try{ input_enfoque.focus({ preventScroll: true }); }catch(_){}
			try{ input_enfoque.select(); }catch(_){}
		}
	});

// TITULO CARGA DE JAVASCRIPT

	// envía un cambio de tamaño al padre (whatsapp1.php)
	function enviar_tamano_al_padre(campo, valor, origen = "usuario"){

		// convertir a int
		let valor_entero = parseInt(valor, 10);

		// si es NaN, usar default seguro
		if (Number.isNaN(valor_entero)) valor_entero = 21;

		// clamp especial para tam_cerrar
		if (campo === "tam_cerrar"){
			valor_entero = Math.max(16, Math.min(30, valor_entero));
		}

		// clamp especial para zoom del fondo
		if (campo === "fondo_ventana_chat_zoom"){
			valor_entero = Math.max(40, Math.min(220, valor_entero));
		}

		// enviar mensaje al padre con el nuevo tamaño
		try{
			window.parent.postMessage({
				type: "TAMANO_WHATSAPP",
				campo: campo,
				valor: valor_entero,
				origen: origen
			}, window.location.origin);
		}catch(error){
			console.warn("No se pudo enviar tamaño al padre:", error);
		}
	}

	// asigna listeners a cada input selector para enviar cambios al padre
	enlazar_input_numerico(numero_tamano_boton_iframe, "tam_boton");
	enlazar_input_numerico(numero_tamano_logotipo_boton_iframe, "tam_logo_boton");
	enlazar_input_numerico(numero_tamano_logotipo_chat_iframe, "tam_logo_chat");
	enlazar_input_numerico(numero_tamano_ancho_chat_iframe, "tam_chat_ancho");
	enlazar_input_numerico(numero_tamano_relleno_encabezado_iframe, "tam_header_padding");
	enlazar_input_numerico(numero_tamano_alto_chat_iframe, "tam_chat_alto");
	enlazar_input_numerico(numero_zoom_fondo_ventana_chat_iframe, "fondo_ventana_chat_zoom");
	enlazar_input_numerico(numero_tamano_boton_cerrar_iframe, "tam_cerrar");

	// cuando cargue el DOM, inicializa selector + visibilidad + valores iniciales
	document.addEventListener("DOMContentLoaded", () => {

		// al cargar, enviar todos los valores iniciales al padre
		const tamanos_iniciales = window.tamano_inicial_whatsapp || {};

		if (typeof tamanos_iniciales.tam_boton !== "undefined") enviar_tamano_al_padre("tam_boton", tamanos_iniciales.tam_boton, "inicial");
		if (typeof tamanos_iniciales.tam_logo_boton !== "undefined") enviar_tamano_al_padre("tam_logo_boton", tamanos_iniciales.tam_logo_boton, "inicial");
		if (typeof tamanos_iniciales.tam_logo_chat !== "undefined") enviar_tamano_al_padre("tam_logo_chat", tamanos_iniciales.tam_logo_chat, "inicial");
		if (typeof tamanos_iniciales.tam_chat_ancho !== "undefined") enviar_tamano_al_padre("tam_chat_ancho", tamanos_iniciales.tam_chat_ancho, "inicial");
		if (typeof tamanos_iniciales.tam_header_padding !== "undefined") enviar_tamano_al_padre("tam_header_padding", tamanos_iniciales.tam_header_padding, "inicial");
		if (typeof tamanos_iniciales.tam_chat_alto !== "undefined") enviar_tamano_al_padre("tam_chat_alto", tamanos_iniciales.tam_chat_alto, "inicial");
		if (typeof tamanos_iniciales.fondo_ventana_chat_zoom !== "undefined") enviar_tamano_al_padre("fondo_ventana_chat_zoom", tamanos_iniciales.fondo_ventana_chat_zoom, "inicial");
		if (typeof tamanos_iniciales.tam_cerrar !== "undefined") enviar_tamano_al_padre("tam_cerrar", tamanos_iniciales.tam_cerrar, "inicial");

		// sincronizar inputs con el valor inicial
		if (typeof tamanos_iniciales.tam_boton !== "undefined" && numero_tamano_boton_iframe) numero_tamano_boton_iframe.value = String(tamanos_iniciales.tam_boton);
		if (typeof tamanos_iniciales.tam_logo_boton !== "undefined" && numero_tamano_logotipo_boton_iframe) numero_tamano_logotipo_boton_iframe.value = String(tamanos_iniciales.tam_logo_boton);
		if (typeof tamanos_iniciales.tam_logo_chat !== "undefined" && numero_tamano_logotipo_chat_iframe) numero_tamano_logotipo_chat_iframe.value = String(tamanos_iniciales.tam_logo_chat);
		if (typeof tamanos_iniciales.tam_chat_ancho !== "undefined" && numero_tamano_ancho_chat_iframe) numero_tamano_ancho_chat_iframe.value = String(tamanos_iniciales.tam_chat_ancho);
		if (typeof tamanos_iniciales.tam_header_padding !== "undefined" && numero_tamano_relleno_encabezado_iframe) numero_tamano_relleno_encabezado_iframe.value = String(tamanos_iniciales.tam_header_padding);
		if (typeof tamanos_iniciales.tam_chat_alto !== "undefined" && numero_tamano_alto_chat_iframe) numero_tamano_alto_chat_iframe.value = String(tamanos_iniciales.tam_chat_alto);
		if (typeof tamanos_iniciales.fondo_ventana_chat_zoom !== "undefined" && numero_zoom_fondo_ventana_chat_iframe) numero_zoom_fondo_ventana_chat_iframe.value = String(tamanos_iniciales.fondo_ventana_chat_zoom);
		if (typeof tamanos_iniciales.tam_cerrar !== "undefined" && numero_tamano_boton_cerrar_iframe) numero_tamano_boton_cerrar_iframe.value = String(tamanos_iniciales.tam_cerrar);

		// refrescar visibilidad del control especial de zoom
		actualizar_visibilidad_control_zoom_fondo_chat();

		// si existe el selector, definir valor inicial
		if (selector_tamano_objetivo){

			// setea un valor inicial seguro
			selector_tamano_objetivo.value = selector_tamano_objetivo.value || "tam_boton";

			// mostrar el grupo correspondiente al valor inicial
			mostrar_solo_grupo_tamano(selector_tamano_objetivo.value);

			// cuando cambie el selector, mostrar el grupo correspondiente
			selector_tamano_objetivo.addEventListener("change", () => {

				// refrescar antes por si la opción zoom cambió de estado
				actualizar_visibilidad_control_zoom_fondo_chat();

				// mostrar el grupo del selector actual
				mostrar_solo_grupo_tamano(selector_tamano_objetivo.value);
			});
		}
	});

/* --------------------------------------------------------------------------------------------------------------
   ----------------------------------------------- FIN editor_tamano .JS ----------------------------------------
   -------------------------------------------------------------------------------------------------------------- */
