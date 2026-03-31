
/* -------------------------------------------------------------------------------------------------------------
   ----------------------------------------------- INICIO whatsapp .JS -----------------------------------------
   ------------------------------------------------------------------------------------------------------------- */


   
// TITULO BODY

	// Sin código

// TITULO CONFIGURACIÓN BASE

	// Sin código

// TITULO OBTENCIÓN DE DATOS

	// función corta para seleccionar un elemento del DOM con querySelector
	const seleccionar_elemento = (selector) => document.querySelector(selector);

	// función helper para agregar eventos solo si el elemento existe
	function agregar_evento_si_existe(elemento, evento, funcion) {

		// si no existe el elemento, no se ejecuta nada
		if (!elemento) return;

		// agrega el listener al elemento
		elemento.addEventListener(evento, funcion);
	}

	// obtiene el texto (textContent) de un elemento por id, con un valor por defecto
	function obtener_texto_por_identificador(identificador, valor_respaldo = "") {

		// busca el elemento por id
		const elemento = document.getElementById(identificador);

		// si no existe, retorna el fallback
		if (!elemento) return valor_respaldo;

		// retorna el contenido de texto como string
		return (elemento.textContent ?? "").toString();
	}

	// limpia texto simple
	function limpiar_texto_simple(valor){

		// convierte a string y elimina espacios al inicio/fin
		return (valor ?? "").toString().trim();
	}

	// limpia texto multilínea (quita \r, recorta cada línea, elimina líneas vacías y vuelve a unir)
	function limpiar_texto_multilinea(valor){

		// normaliza el texto a string y procesa líneas
		return (valor ?? "")
			// asegura tipo string
			.toString()

			// elimina saltos \r (Windows)
			.replace(/\r/g, "")

			// separa por saltos de línea
			.split("\n")

			// recorta espacios de cada línea
			.map(linea => linea.trim())

			// elimina líneas vacías
			.filter(linea => linea !== "")

			// vuelve a unir con \n
			.join("\n")

			// recorta inicio/fin final
			.trim();
	}

	// normaliza un teléfono para usarlo en wa.me (solo números)
	function normalizar_telefono_whatsapp(valor){

		// elimina todo lo que no sea dígito
		return (valor ?? "").toString().replace(/\D/g, "").trim();
	}

	// convierte "rgb(255, 0, 0)" o "rgba(...)" a HEX "#ff0000"
	function convertir_rgb_a_hexadecimal(color_rgb) {

		// si no viene valor, retorna negro por defecto
		if (!color_rgb) return "#000000";

		// extraer números
		const coincidencias = color_rgb.toString().match(/\d+/g);

		// si no matchea, retorna negro
		if (!coincidencias) return "#000000";

		// tomar r,g,b
		const rojo = parseInt(coincidencias[0], 10) || 0;
		const verde = parseInt(coincidencias[1], 10) || 0;
		const azul = parseInt(coincidencias[2], 10) || 0;

		// helper número -> hex
		const convertir_numero_a_hexadecimal = (numero) => {
			const hexadecimal = numero.toString(16);
			return hexadecimal.length === 1 ? ("0" + hexadecimal) : hexadecimal;
		};

		// armar hex final
		return "#" + convertir_numero_a_hexadecimal(rojo) + convertir_numero_a_hexadecimal(verde) + convertir_numero_a_hexadecimal(azul);
	}

	// obtiene color computado del texto del elemento
	function obtener_color_computado_texto(elemento){

		// si no hay elemento, retorna null
		if (!elemento) return null;

		// leer estilo computado
		const estilos_computados = getComputedStyle(elemento);

		// retornar color (ej rgb(...))
		return (estilos_computados.color || "").trim() || null;
	}

// TITULO LOGOS (FALLBACKS)

	// Sin código

// TITULO VALORES POR DEFECTO

	// lista de ids que se pueden seleccionar/editar en el preview
	const identificadores_editables = ["texto_boton_flotante", "titulo_chat", "mensaje_whatsapp", "abrir_chat"];

	// mapeo por id del elemento editable (preview) -> campo del editor_color y editor_tamano
	const mapa_seleccion_whatsapp = {

		// texto flotante del botón
		"texto_boton_flotante": {
			campo_color: "color_texto_flotante",
			campo_tamano: "tam_texto_flotante"
		},

		// título del chat
		"titulo_chat": {
			campo_color: "color_titulo_chat",
			campo_tamano: "tam_titulo_chat"
		},

		// mensaje dentro de la burbuja
		"mensaje_whatsapp": {
			campo_color: "color_texto_mensaje",
			campo_tamano: "tam_mensaje"
		},

		// texto del botón "Abrir Chat"
		"abrir_chat": {
			campo_color: "color_texto_boton",
		},

		// fondo verde del header
		"fondo_encabezado": {
			editor: "color",
			campo: "color",
			campo_tamano: "tam_header_padding"
		},

		// fondo del cuerpo del chat
		"cuerpo_chat": {
			editor: "color",
			campo: "color_fondo_ventana",
			campo_tamano: "tam_chat_ancho"
		},

		// fondo del botón cerrar (X)
		"boton_cerrar_encabezado": {
			editor: "color",
			campo: "color_cerrar_fondo",
			campo_tamano: "tam_cerrar"
		},

		// burbuja del mensaje
		"burbuja_mensaje_uno": {
			editor: "color",
			campo: "color_burbuja"
		},

		// botón abrir chat
		"contenedor_boton_chat": {
			editor: "color",
			campo: "color_boton_chat"
		},

		// logotipo del encabezado (WhatsApp por defecto)
		"logotipo_encabezado": {
			editor: "imagen",
			campo: null,
			campo_tamano: "tam_logo_chat"
		},

		// QR borde/flecha (si quieres)
		"ventana_codigo_qr": {
			editor: "color",
			campo: "color_qr"
		},

		// logotipo del chat (WhatsApp por defecto)
		"icono_flotante": {
			editor: "imagen",
			campo: null,
			campo_tamano: "tam_logo_boton"
		},

		// botón flotante
		"boton_flotante": {
			editor: "color",
			campo: "color",
			campo_tamano: "tam_boton"
		},

		// texto fondo flotante
		"fondo_texto_flotante": {
			editor: "texto",
			campo: null
		}
	};

	// abre una card del editor por nombre (texto/color/imagen/animacion/tamano)
	function abrir_tarjeta_editor_whatsapp(nombre_tarjeta){

		// cerrar todas
		document.querySelectorAll(".caja_tarjeta_editor_whatsapp").forEach(caja => caja.classList.remove("caja_tarjeta_editor_whatsapp_abierta"));

		// abrir la que corresponde
		const caja_tarjeta = document.querySelector(`.caja_tarjeta_editor_whatsapp[data_tarjeta_editor="${nombre_tarjeta}"]`);

		// si existe la card, agregar clase para abrir
		if (caja_tarjeta) caja_tarjeta.classList.add("caja_tarjeta_editor_whatsapp_abierta");
	}

	// función que notifica al iframe del editor de color qué bloque fue seleccionado
	function notificar_bloque_editor_color(campo){

		try{
			// obtiene el iframe del editor de color
			const iframe_editor_color = document.getElementById("iframe_editor_color");

			// valida que el iframe exista y tenga acceso a contentWindow
			if (!iframe_editor_color?.contentWindow) return;

			// envía un mensaje al iframe con el tipo de evento y el campo seleccionado
			iframe_editor_color.contentWindow.postMessage({
				type: "SELECCION_BLOQUE_WHATSAPP",
				campo: campo
			}, window.location.origin);

		}catch(_){
			// captura errores silenciosamente (evita romper la ejecución)
		}
	}

	// función que notifica al iframe del editor de tamaño qué control debe quedar seleccionado
	function notificar_bloque_editor_tamano(campo){

		try{
			// obtiene el iframe del editor de tamaño
			const iframe_editor_tamano = document.getElementById("iframe_editor_tamano");

			// valida que el iframe exista y tenga acceso a contentWindow
			if (!iframe_editor_tamano?.contentWindow) return;

			// envía un mensaje al iframe con el tipo de evento y el campo de tamaño seleccionado
			iframe_editor_tamano.contentWindow.postMessage({
				type: "SELECCION_TAMANO_WHATSAPP",
				campo: campo
			}, window.location.origin);

		}catch(_){
			// captura errores silenciosamente (evita romper la ejecución)
		}
	}

	// función que notifica al iframe del editor de imagen qué destino de imagen debe quedar activo
	function notificar_bloque_editor_imagen(destino_imagen){

		try{
			// obtiene el iframe del editor de imagen
			const iframe_editor_imagen = document.getElementById("iframe_editor_imagen");

			// valida que el iframe exista y tenga acceso a contentWindow
			if (!iframe_editor_imagen?.contentWindow) return;

			// envía un mensaje al iframe con el tipo de evento y el destino de imagen seleccionado
			iframe_editor_imagen.contentWindow.postMessage({
				type: "SELECCION_IMAGEN_WHATSAPP",
				destino: destino_imagen
			}, window.location.origin);

		}catch(_){
			// captura errores silenciosamente
		}
	}

	// guarda el elemento de texto actualmente activo/seleccionado
	let texto_activo_whatsapp = null;

	// toggle editor texto (si está OFF, no deja seleccionar/editar)
	let editor_texto_habilitado = true;

	// flag para evitar loops de selección entre editor tamaño y selección de bloque
	let sincronizando_desde_editor_tamano = false;

	// estado de arrastre del fondo de la ventana del chat
	let arrastrando_fondo_ventana_chat = false;

	// evita reenviar muchas veces la misma sincronización del zoom mientras se arrastra el fondo
	let ya_sincronizo_zoom_durante_arrastre_fondo_ventana_chat = false;

	// posición inicial del mouse al comenzar el arrastre
	let arrastre_fondo_inicio_mouse_x = 0;
	let arrastre_fondo_inicio_mouse_y = 0;

	// posición inicial del fondo al comenzar el arrastre
	let arrastre_fondo_inicio_posicion_x = 50;
	let arrastre_fondo_inicio_posicion_y = 50;

// TITULO VARIABLES CSS (CONFIG DESDE BD)

	// estado global de colores (sincroniza lo que llega desde editor_color)
	window.estado_color_whatsapp = window.estado_color_whatsapp || {

		// color principal
		color: null,

		// color fondo ventana
		color_fondo_ventana: null,

		// color burbuja mensaje
		color_burbuja: null,

		// color botón abrir chat
		color_boton_chat: null,

		// color QR
		color_qr: null,

		// color texto botón chat
		color_texto_boton: null,

		// color texto mensaje
		color_texto_mensaje: null,

		// color texto flotante
		color_texto_flotante: null,

		// color título chat
		color_titulo_chat: null,

		// color fondo botón cerrar (X)
		color_cerrar_fondo: null
	};

	// estado global de animación (sincroniza lo que llega desde editor_animacion)
	window.estado_animacion_whatsapp = window.estado_animacion_whatsapp || {

		// animación del botón flotante
		anim_boton: null
	};

	// respaldo temporal del último estado guardado antes de restaurar originales
	window.respaldo_restaurar_imagenes_whatsapp = window.respaldo_restaurar_imagenes_whatsapp || null;	
	window.respaldo_restaurar_imagenes_whatsapp = window.respaldo_restaurar_imagenes_whatsapp || null;
	window.modo_originales_visual_whatsapp = window.modo_originales_visual_whatsapp || false;

	// aplica un valor a la variable CSS correspondiente según el campo de BD
	function aplicar_variable_css_desde_campo(campo, valor){

		// mapeo campo BD -> CSS var
		const mapa_variables_css = {

			// color principal
			color: "--whatsapp_color_principal",

			// fondo ventana
			color_fondo_ventana: "--whatsapp_color_fondo_ventana",

			// burbuja
			color_burbuja: "--whatsapp_color_fondo_burbuja",

			// botón chat
			color_boton_chat: "--whatsapp_color_boton_chat",

			// qr
			color_qr: "--whatsapp_color_codigo_qr",

			// texto botón
			color_texto_boton: "--whatsapp_color_texto_boton_chat",

			// texto mensaje
			color_texto_mensaje: "--whatsapp_color_texto_mensaje",

			// texto flotante
			color_texto_flotante: "--whatsapp_color_texto_flotante",

			// título
			color_titulo_chat: "--whatsapp_color_titulo_chat",

			// fondo botón cerrar (X)
			color_cerrar_fondo: "--whatsapp_color_fondo_boton_cerrar"
		};

		// obtener nombre de variable css según campo
		const variable_css = mapa_variables_css[campo];

		// si existe mapeo, aplicar
		if (variable_css) document.documentElement.style.setProperty(variable_css, valor);
	}

// TITULO INTERFAZ DEL EDITOR (CARDS + PREVIEW)

	// preparar cards del editor (abrir/cerrar secciones)
	document.querySelectorAll(".caja_tarjeta_editor_whatsapp .cabecera_tarjeta_editor_whatsapp").forEach((boton) => {

		// al hacer click en la cabecera de una card
		boton.addEventListener("click", () => {

			// obtener el contenedor cardBox asociado
			const caja_tarjeta = boton.closest(".caja_tarjeta_editor_whatsapp");

			// si no existe contenedor, no hace nada
			if (!caja_tarjeta) return;

			// cerrar otras cards abiertas
			document.querySelectorAll(".caja_tarjeta_editor_whatsapp").forEach((caja) => {

				// si no es la actual, se cierra
				if (caja !== caja_tarjeta) caja.classList.remove("caja_tarjeta_editor_whatsapp_abierta");
			});

			// alternar la card actual (abrir/cerrar)
			caja_tarjeta.classList.toggle("caja_tarjeta_editor_whatsapp_abierta");
		});
	});

// TITULO BARRA SUPERIOR (EDITORES + GUARDADO)

	// guardar cambios por ajax al presionar el botón guardar
	agregar_evento_si_existe(seleccionar_elemento("#boton_guardar_cambios"), "click", async ()=>{

		// seleccionar el estado visual de guardado
		const estado_guardado = seleccionar_elemento("#estado_guardado_cambios");

		// mostrar estado guardando
		if (estado_guardado) estado_guardado.textContent = "Guardando...";

		// crear formdata para enviar al php
		const datos_formulario = new FormData();

		// indicar acción guardar
		datos_formulario.append("accion","guardar");

		// obtener teléfono normalizado desde config
		const telefono_normalizado = normalizar_telefono_whatsapp(window.configuracion_whatsapp?.telefono || "");

		// enviar teléfono
		datos_formulario.append("telefono", telefono_normalizado);

		// enviar texto del botón flotante (FULLBODY por defecto)
		datos_formulario.append("texto_boton", limpiar_texto_simple(obtener_texto_por_identificador("texto_boton_flotante", "FULLBODY")));

		// enviar título del chat (WhatsApp por defecto)
		datos_formulario.append("titulo_chat", limpiar_texto_simple(obtener_texto_por_identificador("titulo_chat", "WhatsApp")));

		// enviar mensaje del chat (Hola por defecto)
		datos_formulario.append("mensaje", limpiar_texto_multilinea(obtener_texto_por_identificador("mensaje_whatsapp", "Hola 👋")));

		// enviar texto del botón abrir chat (prioriza span interno si existe)
		const texto_interno_boton_chat = document.querySelector("#abrir_chat .texto_interno_boton_chat_whatsapp");
		datos_formulario.append("texto_boton_chat", limpiar_texto_simple(texto_interno_boton_chat ? texto_interno_boton_chat.textContent : obtener_texto_por_identificador("abrir_chat", "Abrir Chat")));

		// obtener referencias a los elementos para extraer estilos inline
		const elemento_texto_boton = document.getElementById("texto_boton_flotante");

		// obtener referencias a los elementos para extraer estilos inline
		const elemento_titulo_chat = document.getElementById("titulo_chat");

		// obtener referencias a los elementos para extraer estilos inline
		const elemento_mensaje = document.getElementById("mensaje_whatsapp");

		// obtener referencias a los elementos para extraer estilos inline
		const elemento_texto_boton_chat = document.getElementById("abrir_chat");

		// guardar estilos inline actuales (si existen)
		datos_formulario.append("style_texto_boton", (elemento_texto_boton?.getAttribute("style") || "").trim());
		datos_formulario.append("style_titulo_chat", (elemento_titulo_chat?.getAttribute("style") || "").trim());
		datos_formulario.append("style_mensaje", (elemento_mensaje?.getAttribute("style") || "").trim());
		datos_formulario.append("style_texto_boton_chat", (elemento_texto_boton_chat?.getAttribute("style") || "").trim());

		// obtener estilos computados de :root para leer variables css actuales
		const estilos_computados_raiz = getComputedStyle(document.documentElement);

		// helper para leer una variable css con fallback
		function obtener_variable_css(nombre_variable, valor_respaldo){

			// leer valor de la variable
			const valor_variable = (estilos_computados_raiz.getPropertyValue(nombre_variable) || "").trim();

			// retornar valor o fallback
			return valor_variable || valor_respaldo;
		}

		// enviar colores (prioriza estado global si fue editado desde iframe)
		datos_formulario.append("color", window.estado_color_whatsapp.color || obtener_variable_css("--whatsapp_color_principal", "#25D366"));
		datos_formulario.append("color_fondo_ventana", window.estado_color_whatsapp.color_fondo_ventana || obtener_variable_css("--whatsapp_color_fondo_ventana", "#f0f0f0"));
		datos_formulario.append("color_burbuja", window.estado_color_whatsapp.color_burbuja || obtener_variable_css("--whatsapp_color_fondo_burbuja", "#25D366"));
		datos_formulario.append("color_boton_chat", window.estado_color_whatsapp.color_boton_chat || obtener_variable_css("--whatsapp_color_boton_chat", "#25D366"));
		datos_formulario.append("color_qr", window.estado_color_whatsapp.color_qr || obtener_variable_css("--whatsapp_color_codigo_qr", "#000000"));
		datos_formulario.append("color_texto_boton", window.estado_color_whatsapp.color_texto_boton || obtener_variable_css("--whatsapp_color_texto_boton_chat", "#ffffff"));
		datos_formulario.append("color_texto_mensaje", window.estado_color_whatsapp.color_texto_mensaje || obtener_variable_css("--whatsapp_color_texto_mensaje", "#111111"));
		datos_formulario.append("color_texto_flotante", window.estado_color_whatsapp.color_texto_flotante || obtener_variable_css("--whatsapp_color_texto_flotante", "#1f1d1d"));
		datos_formulario.append("color_titulo_chat", window.estado_color_whatsapp.color_titulo_chat || obtener_variable_css("--whatsapp_color_titulo_chat", "#ffffff"));
		datos_formulario.append("color_cerrar_fondo", window.estado_color_whatsapp.color_cerrar_fondo || obtener_variable_css("--whatsapp_color_fondo_boton_cerrar", "#b3cce5"));

		// enviar tamaños (prioriza estado global si fue editado desde iframe)
		datos_formulario.append("tam_boton", window.estado_tamano_whatsapp.tam_boton ?? parseInt(obtener_variable_css("--whatsapp_tamano_boton","56px"),10));
		datos_formulario.append("tam_logo_boton", window.estado_tamano_whatsapp.tam_logo_boton ?? parseInt(obtener_variable_css("--whatsapp_tamano_logotipo_boton","58px"),10));
		datos_formulario.append("tam_logo_chat", window.estado_tamano_whatsapp.tam_logo_chat ?? parseInt(obtener_variable_css("--whatsapp_tamano_logotipo_chat","34px"),10));
		datos_formulario.append("tam_texto_flotante", window.estado_tamano_whatsapp.tam_texto_flotante ?? parseInt(obtener_variable_css("--whatsapp_tamano_texto_flotante","14px"),10));
		datos_formulario.append("tam_titulo_chat", window.estado_tamano_whatsapp.tam_titulo_chat ?? parseInt(obtener_variable_css("--whatsapp_tamano_titulo_chat","14px"),10));
		datos_formulario.append("tam_mensaje", window.estado_tamano_whatsapp.tam_mensaje ?? parseInt(obtener_variable_css("--whatsapp_tamano_mensaje","17px"),10));
		datos_formulario.append("tam_chat_ancho", window.estado_tamano_whatsapp.tam_chat_ancho ?? parseInt(obtener_variable_css("--whatsapp_tamano_ancho_chat","280px"),10));
		datos_formulario.append("tam_header_padding", window.estado_tamano_whatsapp.tam_header_padding ?? parseInt(obtener_variable_css("--whatsapp_tamano_relleno_encabezado","10px"),10));
		datos_formulario.append("tam_chat_alto", window.estado_tamano_whatsapp.tam_chat_alto ?? parseInt(obtener_variable_css("--whatsapp_tamano_alto_chat","360px"),10));

		// para el botón cerrar, se limita entre 16 y 30px para evitar que quede muy pequeño o muy grande
		let tamano_boton_cerrar = window.estado_tamano_whatsapp.tam_cerrar ?? parseInt(obtener_variable_css("--whatsapp_tamano_boton_cerrar","21px"),10);
		tamano_boton_cerrar = Math.max(16, Math.min(30, (parseInt(tamano_boton_cerrar,10) || 21)));
		datos_formulario.append("tam_cerrar", tamano_boton_cerrar);

		// enviar configuración del fondo de ventana chat
		datos_formulario.append(
			"fondo_ventana_chat_imagen_activa",
			document.getElementById("cuerpo_ventana_chat")?.classList.contains("cuerpo_ventana_chat_con_imagen") ? "1" : "0"
		);

		// enviar posición y zoom del fondo de ventana chat (con valores por defecto)
		datos_formulario.append(
			"fondo_ventana_chat_posicion_x",
			parseInt(window.configuracion_whatsapp?.fondo_ventana_chat_posicion_x ?? 50, 10)
		);

		// enviar posición y zoom del fondo de ventana chat (con valores por defecto)
		datos_formulario.append(
			"fondo_ventana_chat_posicion_y",
			parseInt(window.configuracion_whatsapp?.fondo_ventana_chat_posicion_y ?? 50, 10)
		);

		// enviar posición y zoom del fondo de ventana chat (con valores por defecto)
		datos_formulario.append(
			"fondo_ventana_chat_zoom",
			parseInt(window.configuracion_whatsapp?.fondo_ventana_chat_zoom ?? 100, 10)
		);

		// enviar ruta actual del fondo por si no se sube un archivo nuevo
		if (document.getElementById("ruta_actual_fondo_ventana_chat")){
			datos_formulario.append(
				"fondo_ventana_chat_imagen_actual",
				document.getElementById("ruta_actual_fondo_ventana_chat").value || ""
			);
		}

		// enviar animación seleccionada
		datos_formulario.append("anim_boton", window.estado_animacion_whatsapp.anim_boton || "ninguna");

		// enviar rutas actuales de imágenes (logotipo del chat y botón flotante), dependiendo si estamos en modo originales visual o no
		if (window.modo_originales_visual_whatsapp){

			// si estamos en modo originales visual, se envían las rutas originales (las que estaban al cargar la página) para que el PHP no borre esas imágenes si no se suben nuevas
			const ruta_logotipo_original = (document.getElementById("ruta_original_logotipo_chat")?.value || "").trim();
			const ruta_redonda_original = (document.getElementById("ruta_original_imagen_redonda")?.value || "").trim();

			// agregar rutas originales al FormData
			datos_formulario.append("logo_chat_actual", ruta_logotipo_original);
			datos_formulario.append("imagen_redonda_actual", ruta_redonda_original);
			datos_formulario.append("fondo_ventana_chat_imagen_actual", "");
			datos_formulario.set("fondo_ventana_chat_imagen_activa", "0");
			datos_formulario.set("fondo_ventana_chat_posicion_x", "50");
			datos_formulario.set("fondo_ventana_chat_posicion_y", "50");
			datos_formulario.set("fondo_ventana_chat_zoom", "100");

		}else{

			// si no estamos en modo originales visual, se envían las rutas actuales que estén en los inputs ocultos (que pueden ser las originales o las que se actualizaron al subir nuevas imágenes), para que el PHP no borre esas imágenes si no se suben nuevas
			if (seleccionar_elemento("#ruta_actual_logotipo_chat")) {
				datos_formulario.append("logo_chat_actual", seleccionar_elemento("#ruta_actual_logotipo_chat").value);
			}

			// para el fondo de ventana chat, si no se sube una nueva imagen, se envía una cadena vacía y se indica que la imagen no está activa, para que el PHP borre la configuración del fondo pero no borre ninguna imagen (ya que el fondo se desactiva al no subir nueva imagen)
			if (seleccionar_elemento("#ruta_actual_imagen_redonda")) {
				datos_formulario.append("imagen_redonda_actual", seleccionar_elemento("#ruta_actual_imagen_redonda").value);
			}
		}

		try {
			// obtener iframe de editor imagen
			const iframe_editor_imagen = document.getElementById("iframe_editor_imagen");

			// acceder al window del iframe
			const ventana_editor_imagen = iframe_editor_imagen?.contentWindow;

			// leer archivos guardados en el stash del iframe
			const archivo_logotipo_boton = ventana_editor_imagen?.archivos_editor_imagen_whatsapp?.archivo_logo_boton_flotante || null;
			const archivo_logotipo_chat  = ventana_editor_imagen?.archivos_editor_imagen_whatsapp?.archivo_logo_cabecera_chat  || null;
			const archivo_fondo_ventana_chat = ventana_editor_imagen?.archivos_editor_imagen_whatsapp?.archivo_fondo_ventana_chat || null;

			// adjuntar al FormData con los nombres que espera tu PHP
			if (archivo_logotipo_boton) datos_formulario.append("logo_chat_file", archivo_logotipo_boton);
			if (archivo_logotipo_chat)  datos_formulario.append("imagen_redonda_file", archivo_logotipo_chat);
			if (archivo_fondo_ventana_chat) datos_formulario.append("fondo_ventana_chat_file", archivo_fondo_ventana_chat);

		} catch (error) {
			// si no se puede leer el iframe (cross o error), solo se loguea
			console.log("No se pudo leer archivos del iframe_editor_imagen:", error);
		}

		// enviar datos al servidor con fetch (POST)
		try{

			// enviar petición al php guardador
			const respuesta = await fetch("/php/inicio_sesion/seguridad/perfil_usuario/programa/whatsapp/whatsapp.php", {

				// método POST
				method: "POST",

				// cuerpo con FormData
				body: datos_formulario,

				// evitar cache
				cache: "no-store"
			});

			// leer respuesta como texto simple
			const respuesta_cruda = await respuesta.text();

			// limpiar espacios al inicio y fin
			const mensaje_respuesta = respuesta_cruda.trim();

			// mostrar mensaje recibido desde PHP
			if (estado_guardado) estado_guardado.textContent = mensaje_respuesta || "Guardado correctamente";

		}catch(error){

			// si falla la red o fetch, avisar error de red
			if (estado_guardado) estado_guardado.textContent = "Error de red";
		}
	});

// TITULO VISTA PREVIA (WHATSAPP REAL)

	// bloques actualmente seleccionados (multi-selección)
	let bloques_activos_whatsapp = new Set();

	// bloque seleccionado en modo simple (click normal)
	let bloque_activo_simple = null;

	// contenedor chat_window actualmente marcado con borde grande
	let contenedor_chat_activo = null;	

	// indica si hubo movimiento real durante el arrastre del fondo
	let hubo_movimiento_arrastre_fondo_ventana_chat = false;

	// marco azul dinamico actual
	const obtener_marco_seleccion_whatsapp = () => document.getElementById("marco_seleccion_whatsapp");

	// observador de tamaño para mantener el marco azul siempre pegado al bloque seleccionado
	let observador_redimension_marco_whatsapp = null;

	// desconecta el observador actual
	function desconectar_observador_marco_whatsapp(){

		// si existe observador, desconectarlo
		if (observador_redimension_marco_whatsapp){
			observador_redimension_marco_whatsapp.disconnect();
			observador_redimension_marco_whatsapp = null;
		}
	}

	// obtiene el elemento visual real que debe rodear el marco azul
	function obtener_elemento_visual_marco_whatsapp(bloque){

		// validar bloque
		if (!bloque) return null;

		// detectar tipo de bloque
		const tipo_bloque = (bloque.getAttribute("data_bloque_whatsapp") || "").trim();

		// si es el contenedor del boton abrir chat, el marco debe rodear el boton real
		if (tipo_bloque === "contenedor_boton_chat"){
			return bloque.querySelector("#abrir_chat") || bloque;
		}

		// si es el icono flotante, rodear el botón real para que el azul siga el círculo visible
		if (tipo_bloque === "icono_flotante"){
			return document.getElementById("abrir_whatsapp") || document.getElementById("icono_boton_whatsapp") || bloque;
		}

		// si es el logotipo del encabezado, rodear la imagen real
		if (tipo_bloque === "logotipo_encabezado"){
			return document.getElementById("logotipo_chat") || bloque;
		}

		// si es cualquier otro bloque, usar el mismo
		return bloque;
	}

	// actualiza posicion y tamaño del marco azul
	function actualizar_marco_seleccion_whatsapp(){

		// obtener preview
		const vista_previa = document.querySelector(".vista_previa_whatsapp");

		// obtener marco
		const marco = obtener_marco_seleccion_whatsapp();

		// validar
		if (!vista_previa || !marco){
			return;
		}

		// si hay texto activo, NO mostrar marco azul
		if (texto_activo_whatsapp){

			// el texto se marca solo con su estilo negro propio
			ocultar_marco_seleccion_whatsapp();
			return;
		}

		// usar bloque simple activo
		const bloque = bloque_activo_simple;

		// si no hay bloque seleccionado, ocultar
		if (!bloque){
			ocultar_marco_seleccion_whatsapp();
			return;
		}

		// obtener elemento visual real
		const elemento_visual = obtener_elemento_visual_marco_whatsapp(bloque);

		// validar
		if (!elemento_visual){
			ocultar_marco_seleccion_whatsapp();
			return;
		}

		// obtener rectangulos
		const rect_preview = vista_previa.getBoundingClientRect();
		const rect_elemento = elemento_visual.getBoundingClientRect();

		// validar medidas
		if (!rect_elemento.width || !rect_elemento.height){
			ocultar_marco_seleccion_whatsapp();
			return;
		}

		// detectar tipo
		const tipo_bloque = (bloque.getAttribute("data_bloque_whatsapp") || "").trim();

		// margenes por defecto
		let margen_superior = 3;
		let margen_derecho = 3;
		let margen_inferior = 3;
		let margen_izquierdo = 3;

		// ajustes finos por bloque
		if (tipo_bloque === "ventana_chat"){
			margen_superior = 2;
			margen_derecho = 2;
			margen_inferior = 2;
			margen_izquierdo = 2;
		}

		// para el fondo del encabezado, se reduce margen inferior a 0 para que el marco quede pegado al borde inferior del header, y se reduce margen superior a 2 para que no quede tan separado del borde superior del header (especialmente cuando el header tiene poco relleno)
		if (tipo_bloque === "fondo_encabezado"){
			margen_superior = 2;
			margen_derecho = 2;
			margen_inferior = 0;
			margen_izquierdo = 2;
		}

		// para el cuerpo del chat, se eliminan todos los margenes para que el marco quede pegado a los bordes del cuerpo del chat, ya que ese bloque tiene un relleno interno bastante grande y si se suman margenes, el marco queda muy separado de los bordes del bloque
		if (tipo_bloque === "cuerpo_chat"){
			margen_superior = 0;
			margen_derecho = 2;
			margen_inferior = 2;
			margen_izquierdo = 2;
		}

		// para el contenedor del botón de chat, se aumentan los margenes para que el marco quede más separado del botón, ya que ese bloque no tiene relleno interno y si el marco queda muy pegado al botón, puede quedar un poco raro visualmente
		if (tipo_bloque === "contenedor_boton_chat"){
			margen_superior = 3;
			margen_derecho = 3;
			margen_inferior = 3;
			margen_izquierdo = 3;
		}

		// para el botón de cerrar del encabezado, se aumentan los margenes para que el marco quede más separado del botón, ya que ese bloque no tiene relleno interno y si el marco queda muy pegado al botón, puede quedar un poco raro visualmente, además de que al ser un bloque pequeño, cualquier margen extra ayuda a que el marco azul se note mejor
		if (tipo_bloque === "boton_cerrar_encabezado"){
			margen_superior = 4;
			margen_derecho = 2;
			margen_inferior = 1;
			margen_izquierdo = 4;
		}

		// para la burbuja de mensaje, se reducen los margenes para que el marco quede más pegado a la burbuja, ya que ese bloque tiene un relleno interno bastante grande y si se suman margenes, el marco queda muy separado de los bordes de la burbuja, lo que puede hacer que no se note que el marco corresponde a esa burbuja
		if (tipo_bloque === "burbuja_mensaje_uno"){
			margen_superior = 2;
			margen_derecho = 2;
			margen_inferior = 2;
			margen_izquierdo = 2;
		}

		// para el icono flotante, se ajustan los margenes para que el marco quede bien centrado rodeando el círculo del botón, ya que ese bloque no tiene relleno interno y el elemento visual real es un círculo, por lo que si el marco queda muy pegado al borde del círculo, puede quedar un poco raro visualmente, y si queda muy separado, puede quedar descentrado respecto al círculo
		if (tipo_bloque === "icono_flotante"){
			margen_superior = 5;
			margen_derecho = 1;
			margen_inferior = -3;
			margen_izquierdo = 4;
		}

		// para el logotipo del encabezado, se ajustan los margenes para que el marco quede bien centrado rodeando el círculo del logo, ya que ese bloque no tiene relleno interno y el elemento visual real es un círculo, por lo que si el marco queda muy pegado al borde del círculo, puede quedar un poco raro visualmente, y si queda muy separado, puede quedar descentrado respecto al círculo
		if (tipo_bloque === "logotipo_encabezado"){
			margen_superior = 3;
			margen_derecho = 1;
			margen_inferior = 0;
			margen_izquierdo = 4;
		}

		// calcular posicion relativa al preview
		const top = rect_elemento.top - rect_preview.top - margen_superior;
		const left = rect_elemento.left - rect_preview.left - margen_izquierdo;
		const width = rect_elemento.width + margen_izquierdo + margen_derecho;
		const height = rect_elemento.height + margen_superior + margen_inferior;

		// aplicar estilos
		marco.style.top = `${top}px`;
		marco.style.left = `${left}px`;
		marco.style.width = `${width}px`;
		marco.style.height = `${height}px`;
		marco.style.borderRadius = obtener_radio_marco_whatsapp(bloque);
		marco.style.opacity = "1";
	}

	// conecta el observador al elemento visual actualmente seleccionado
	function conectar_observador_marco_whatsapp(){

		// limpiar observador previo
		desconectar_observador_marco_whatsapp();

		// resolver elemento visual actual
		let elemento_objetivo = null;

		// si hay texto activo, observar ese texto
		if (texto_activo_whatsapp){
			elemento_objetivo = texto_activo_whatsapp;
		}

		// si no hay texto activo pero sí bloque activo, observar su elemento visual real
		else if (bloque_activo_simple){
			elemento_objetivo = obtener_elemento_visual_marco_whatsapp(bloque_activo_simple);
		}

		// si no hay nada seleccionado, no conectar nada
		if (!elemento_objetivo || typeof ResizeObserver === "undefined") return;

		// crear observador
		observador_redimension_marco_whatsapp = new ResizeObserver(() => {

			// recalcular marco cuando cambie el tamaño real del elemento
			requestAnimationFrame(() => {
				actualizar_marco_seleccion_whatsapp();
			});
		});

		// observar elemento seleccionado
		observador_redimension_marco_whatsapp.observe(elemento_objetivo);

		// si existe preview, también observarlo por si cambia su layout interno
		const vista_previa = document.querySelector(".vista_previa_whatsapp");
		if (vista_previa){
			observador_redimension_marco_whatsapp.observe(vista_previa);
		}
	}

	// obtiene el border-radius correcto para el marco segun el bloque
	function obtener_radio_marco_whatsapp(bloque){

		// validar
		if (!bloque) return "12px";

		// detectar tipo
		const tipo_bloque = (bloque.getAttribute("data_bloque_whatsapp") || "").trim();

		// radios especiales
		if (tipo_bloque === "ventana_chat") return "20px";
		if (tipo_bloque === "fondo_encabezado") return "20px 20px 0 0";
		if (tipo_bloque === "cuerpo_chat") return "0 0 20px 20px";
		if (tipo_bloque === "contenedor_boton_chat") return "999px";
		if (tipo_bloque === "boton_cerrar_encabezado") return "999px";

		// para los 2 iconos, calcular radio real segun su tamaño actual
		if (tipo_bloque === "icono_flotante" || tipo_bloque === "logotipo_encabezado"){
			try{
				// obtener elemento visual real
				const elemento_visual = obtener_elemento_visual_marco_whatsapp(bloque);

				// validar
				if (!elemento_visual) return "999px";

				// calcular mitad del lado mayor para obtener un radio que asegure que el marco rodee el círculo sin quedar muy separado (si el marco queda muy separado, puede quedar descentrado respecto al círculo, especialmente si el bloque tiene poco relleno interno)
				const ancho = elemento_visual.offsetWidth || 0;
				const alto = elemento_visual.offsetHeight || 0;
				const mitad = Math.ceil(Math.max(ancho, alto) / 2);

				// retornar valor en px
				return `${mitad}px`;
			}catch(_){

				// en caso de error, retornar un valor grande para asegurar que el marco rodee el círculo aunque no se pueda calcular el tamaño real
				return "999px";
			}
		}

		// intentar leer el radio real del elemento
		try{
			// obtener elemento visual real
			const elemento_visual = obtener_elemento_visual_marco_whatsapp(bloque);

			// validar
			if (!elemento_visual) return "12px";

			// obtener estilos computados para leer el border-radius real del elemento
			const estilos = getComputedStyle(elemento_visual);

			// retornar border-radius real o fallback
			return estilos.borderRadius || "12px";

		}catch(_){
			
			// en caso de error, retornar fallback
			return "12px";
		}
	}

	// oculta el marco azul
	function ocultar_marco_seleccion_whatsapp(){

		// obtener marco
		const marco = obtener_marco_seleccion_whatsapp();

		// validar
		if (!marco) return;

		// ocultar
		marco.style.opacity = "0";
		marco.style.width = "0px";
		marco.style.height = "0px";

		// desconectar observador al ocultar
		desconectar_observador_marco_whatsapp();
	}

	// marca el chat_window padre con una clase estable
	function marcar_contenedor_chat_desde_bloque(bloque){

		// quitar marca anterior
		if (contenedor_chat_activo){
			contenedor_chat_activo.classList.remove("contenedor_chat_whatsapp_seleccionado");
			contenedor_chat_activo = null;
		}

		// validar
		if (!bloque) return;

		// SOLO marcar wrap si el seleccionado ES ventana_chat
		const tipo_bloque = bloque.getAttribute ? bloque.getAttribute("data_bloque_whatsapp") : "";
		if (tipo_bloque !== "ventana_chat") return;

		// marcar
		contenedor_chat_activo = bloque;
		contenedor_chat_activo.classList.add("contenedor_chat_whatsapp_seleccionado");
	}

	// limpia borde grande
	function limpiar_contenedor_chat(){

		// si hay contenedor marcado, quitarle la clase de borde grande
		if (contenedor_chat_activo){

			// quitar clase de borde grande al chat_window activo
			contenedor_chat_activo.classList.remove("contenedor_chat_whatsapp_seleccionado");

			// limpiar referencia
			contenedor_chat_activo = null;
		}
	}

	// función que notifica al iframe del editor de color (multi)
	function notificar_bloques_color_multiple(campos){

		try{
			// obtiene el iframe del editor de color
			const iframe_editor_color = document.getElementById("iframe_editor_color");

			// valida que exista
			if (!iframe_editor_color?.contentWindow) return;

			// envía lista de campos a los que se debe aplicar color
			iframe_editor_color.contentWindow.postMessage({

				// tipo específico para que el editor de color sepa que el mensaje corresponde a una selección múltiple de bloques de WhatsApp
				type: "SELECCION_MULTIPLE_BLOQUES_WHATSAPP",

				// lista de campos a los que se les debe aplicar el color (puede estar vacía si no hay bloques con campo de color o si se quiere indicar que no se debe aplicar a ningún bloque)
				campos: Array.isArray(campos) ? campos : []

			}, window.location.origin);

		}catch(_){

			// captura errores silenciosamente

		}
	}

	// limpia selección visual de bloques (multi)
	function limpiar_seleccion_bloques(){

		// quitar clase visual a todo lo marcado
		document.querySelectorAll(".bloque_whatsapp_seleccionado").forEach(nodo => nodo.classList.remove("bloque_whatsapp_seleccionado"));

		// limpiar set
		bloques_activos_whatsapp.clear();

		// si había un bloque simple activo, quitarlo
		if (bloque_activo_simple){
			bloque_activo_simple.classList.remove("bloque_whatsapp_seleccionado");
			bloque_activo_simple = null;
		}

		// avisar al editor_color que ya no hay multi selección
		notificar_bloques_color_multiple([]);

		// quitar borde grande del chat
		limpiar_contenedor_chat();

		// ocultar marco azul dinamico
		ocultar_marco_seleccion_whatsapp();

		// refrescar cursor del fondo si existe helper global
		if (typeof window.actualizar_cursor_arrastre_fondo_whatsapp === "function"){
			window.actualizar_cursor_arrastre_fondo_whatsapp();
		}
	}

	// toma un bloque y devuelve el "campo" de color asociado (si existe)
	function obtener_campo_color_desde_bloque(elemento){

		// validar elemento
		if (!elemento) return null;

		// key del bloque desde data_bloque_whatsapp
		const clave_bloque = (elemento.getAttribute("data_bloque_whatsapp") || "").toString().trim();

		// usar el mapeo central
		const configuracion_bloque = mapa_seleccion_whatsapp[clave_bloque] || null;

		// si el map viene con editor color y campo válido, retornar campo
		if (configuracion_bloque && configuracion_bloque.editor === "color" && configuracion_bloque.campo) return configuracion_bloque.campo;

		// si no calza, null
		return null;
	}

	// toma un bloque y devuelve el "campo" de tamaño asociado (si existe)
	function obtener_campo_tamano_desde_bloque(elemento){

		// validar elemento
		if (!elemento) return null;

		// key del bloque desde data_bloque_whatsapp
		const clave_bloque = (elemento.getAttribute("data_bloque_whatsapp") || "").toString().trim();

		// usar el mapeo central
		const configuracion_bloque = mapa_seleccion_whatsapp[clave_bloque] || null;

		// si existe campo_tamano válido, retornarlo
		if (configuracion_bloque && configuracion_bloque.campo_tamano) return configuracion_bloque.campo_tamano;

		// si no calza, null
		return null;
	}

	// indica si el bloque simple actualmente seleccionado es el cuerpo del chat
	function bloque_activo_es_cuerpo_chat(){

		// si no hay bloque activo, retorna false
		if (!bloque_activo_simple) return false;

		// obtiene el tipo del bloque activo
		const tipo_bloque = (bloque_activo_simple.getAttribute("data_bloque_whatsapp") || "").trim();

		// retorna true solo si el bloque activo es el cuerpo del chat
		return tipo_bloque === "cuerpo_chat";
	}

	// obtiene el elemento de texto editable real desde el objetivo clickeado
	function obtener_texto_editable_desde_objetivo(objetivo){

		// validar
		if (!objetivo) return null;

		// si el click fue exactamente sobre el texto interno del botón de abrir chat, ese es el texto editable aunque esté dentro del contenedor del botón
		const texto_interno_abrir_chat = objetivo.closest
			// si el objetivo tiene closest, intentar encontrar el texto interno del botón de abrir chat
			? objetivo.closest("#abrir_chat .texto_interno_boton_chat_whatsapp")
			: null;

		// si se hizo click exactamente sobre el texto interno del botón, retornar el enlace editable
		if (texto_interno_abrir_chat){

			// validar que el enlace editable exista
			return document.getElementById("abrir_chat") || null;
		}

		// si el click fue dentro del contenedor del botón de abrir chat pero no sobre el texto interno, NO retornar el enlace editable para evitar confusiones, ya que el usuario probablemente quiso seleccionar el bloque del botón y no el texto específico, y el bloque del botón es lo que tiene la configuración de color y tamaño, mientras que el texto interno solo tiene la configuración de texto, por lo que si se selecciona el texto interno sin querer, puede generar confusión al cambiar color o tamaño pensando que se está editando el bloque del botón cuando en realidad se está editando solo el texto interno
		const dentro_de_abrir_chat = objetivo.closest
			// si el objetivo tiene closest, intentar encontrar el contenedor del botón de abrir chat
			? objetivo.closest("#abrir_chat")
			: null;

		// si el click fue dentro del contenedor del botón de abrir chat pero no sobre el texto interno, retornar null para no seleccionar ningún texto editable y permitir que se seleccione el bloque del botón en su lugar
		if (dentro_de_abrir_chat){
			return null;
		}

		// si el click fue dentro de alguno de los otros textos editables, obtener su id real
		const identificador_editable = obtener_identificador_editable_desde_elemento(objetivo);

		// si no corresponde a texto editable, retornar null
		if (!identificador_editable) return null;

		// obtener el elemento real por id
		const elemento_texto = document.getElementById(identificador_editable);

		// si no existe, null
		if (!elemento_texto) return null;

		// retornar texto encontrado
		return elemento_texto;
	}

	// limpia selección simple (pero NO toca multi si no quieres)
	function limpiar_seleccion_bloque_simple(){
		if (bloque_activo_simple){

			// quitar clase visual
			bloque_activo_simple.classList.remove("bloque_whatsapp_seleccionado");
			bloque_activo_simple = null;
		}

		// quitar borde grande del chat
		limpiar_contenedor_chat();

		// ocultar marco azul dinamico
		ocultar_marco_seleccion_whatsapp();

		// refrescar cursor del fondo si existe helper global
		if (typeof window.actualizar_cursor_arrastre_fondo_whatsapp === "function"){
			window.actualizar_cursor_arrastre_fondo_whatsapp();
		}
	}

	// función principal que resuelve el click simple inteligente dentro del preview, decidiendo si se selecciona texto editable, bloque simple o si se limpia selección al clicar fuera de todo
	function resolver_click_simple_whatsapp(evento){

		// validar evento
		if (!evento) return;

		// si el click viene inmediatamente después de arrastrar el fondo, no procesar selección
		if (hubo_movimiento_arrastre_fondo_ventana_chat){
			hubo_movimiento_arrastre_fondo_ventana_chat = false;
			return;
		}

		// PRIORIDAD TOTAL: texto editable
		const texto_editable = obtener_texto_editable_desde_objetivo(evento.target);

		if (texto_editable){

			// evitar que siga la selección de bloque
			evento.preventDefault();
			evento.stopPropagation();

			// limpiar selección de bloque previa
			limpiar_seleccion_bloques();
			limpiar_seleccion_bloque_simple();

			// marcar texto como activo
			marcar_texto_activo(texto_editable);
			return;
		}

		// si no fue texto, intentar resolver bloque/contenedor
		const bloque = obtener_bloque_desde_objetivo(evento.target);

		// si encontró bloque seleccionable
		if (bloque){

			// detectar tipo real del bloque
			const tipo_bloque = (bloque.getAttribute("data_bloque_whatsapp") || "").trim();

			// estos pueden conservar comportamiento normal
			const permitir_click_normal =
				tipo_bloque === "icono_flotante" ||
				tipo_bloque === "boton_flotante" ||
				tipo_bloque === "contenedor_flotante";

			// bloquear navegación/click nativo solo cuando corresponde
			if (!permitir_click_normal){
				evento.preventDefault();
				evento.stopPropagation();
			}

			// si había texto activo, apagarlo
			if (texto_activo_whatsapp){
				try{
					texto_activo_whatsapp.removeAttribute("contenteditable");
					texto_activo_whatsapp.blur();
				}catch(_){}
				texto_activo_whatsapp = null;
			}

			// limpiar selección de texto vieja
			document.querySelectorAll(".texto_whatsapp_activo").forEach(nodo => nodo.classList.remove("texto_whatsapp_activo"));
			document.querySelectorAll(".contenedor_whatsapp_activo").forEach(nodo => nodo.classList.remove("contenedor_whatsapp_activo"));
			document.querySelectorAll(".etiqueta_whatsapp_activa").forEach(nodo => nodo.classList.remove("etiqueta_whatsapp_activa"));

			// seleccionar bloque normal
			seleccionar_bloque_simple(bloque);
			return;
		}

		// si clickeó fuera de todo, limpiar ambas selecciones
		limpiar_seleccion_texto();
		limpiar_seleccion_bloques();
		limpiar_seleccion_bloque_simple();
	}

	// enganchar click simple inteligente SOLO dentro del preview
	(function habilitar_click_simple_en_vista_previa(){

		// contenedor preview
		const vista_previa = document.querySelector(".vista_previa_whatsapp");
		if (!vista_previa) return;

		// usar capture para resolver primero si fue texto o contenedor
		vista_previa.addEventListener("click", (evento) => {
			resolver_click_simple_whatsapp(evento);
		}, true);

	})();

	// obtiene el bloque del preview segun el campo de tamaño recibido desde editor_tamano
	function obtener_bloque_desde_campo_tamano(campo_tamano){

		// normalizar
		const campo = (campo_tamano || "").toString().trim();

		// mapa campo_tamano -> selector del bloque real en preview
		const mapa_campos_tamano_a_bloque = {

			// tamaño del botón flotante
			tam_boton: '[data_bloque_whatsapp="boton_flotante"]',

			// tamaño del icono del botón flotante
			tam_logo_boton: '[data_bloque_whatsapp="icono_flotante"]',

			// tamaño del logo del encabezado
			tam_logo_chat: '[data_bloque_whatsapp="logotipo_encabezado"]',

			// tamaño del texto FULLBODY
			tam_texto_flotante: '#texto_boton_flotante',

			// ancho del chat
			tam_chat_ancho: '[data_bloque_whatsapp="cuerpo_chat"]',

			// padding del encabezado
			tam_header_padding: '[data_bloque_whatsapp="fondo_encabezado"]',

			// alto del chat
			tam_chat_alto: '[data_bloque_whatsapp="ventana_chat"]',

			// zoom de la imagen de fondo del cuerpo del chat
			fondo_ventana_chat_zoom: '[data_bloque_whatsapp="cuerpo_chat"]',

			// tamaño del botón cerrar
			tam_cerrar: '[data_bloque_whatsapp="boton_cerrar_encabezado"]',

			// tamaño del título
			tam_titulo_chat: '#titulo_chat',

			// tamaño del mensaje
			tam_mensaje: '#mensaje_whatsapp'
		};

		// obtener selector
		const selector_bloque = mapa_campos_tamano_a_bloque[campo];

		// si no existe, retornar null
		if (!selector_bloque) return null;

		// devolver elemento encontrado
		return document.querySelector(selector_bloque) || null;
	}

	// selecciona automaticamente en el preview el bloque asociado al campo de tamaño
	function seleccionar_bloque_desde_editor_tamano(campo_tamano){

		// obtener elemento objetivo
		const elemento_objetivo = obtener_bloque_desde_campo_tamano(campo_tamano);

		// si no existe, no hacer nada
		if (!elemento_objetivo) return;

		// si corresponde a un texto editable, marcar como texto activo
		const identificador_editable = obtener_identificador_editable_desde_elemento(elemento_objetivo);

		// si es un texto editable, marcarlo como texto activo para que se abra el editor de texto y se sincronicen sus cambios desde el editor de tamaño
		if (identificador_editable){

			// marcar texto como activo
			marcar_texto_visual_desde_editor_tamano(elemento_objetivo);
			return;
		}

		// si es un bloque normal, seleccionarlo como bloque simple
		seleccionar_bloque_simple(elemento_objetivo);
	}

	// toma un bloque y devuelve el destino de imagen asociado (si existe)
	function obtener_destino_imagen_desde_bloque(elemento){

		// validar elemento
		if (!elemento) return null;

		// key del bloque desde data_bloque_whatsapp
		const clave_bloque = (elemento.getAttribute("data_bloque_whatsapp") || "").toString().trim();

		// usar el mapeo central
		const configuracion_bloque = mapa_seleccion_whatsapp[clave_bloque] || null;

		// si no existe configuración, retornar null
		if (!configuracion_bloque || configuracion_bloque.editor !== "imagen") return null;

		// mapear bloque preview -> destino que entiende editor_imagen.js
		const mapa_destinos_imagen = {
			
			// para el bloque del logotipo del encabezado, el destino es "logo_cabecera_chat"
			icono_flotante: "logo_boton_flotante",

			// para el bloque del logotipo del chat, el destino es "logo_cabecera_chat"
			logotipo_encabezado: "logo_cabecera_chat"
		};

		// retornar destino o null
		return mapa_destinos_imagen[clave_bloque] || null;
	}

	// selecciona un solo bloque (click normal) y sincroniza editor_color
	function seleccionar_bloque_simple(bloque){

		if (!bloque) return;

		// si había multi selección, la limpiamos para pasar a modo simple
		limpiar_seleccion_bloques();

		// limpiar simple anterior
		limpiar_seleccion_bloque_simple();

		// setear nuevo simple
		bloque_activo_simple = bloque;
		bloque_activo_simple.classList.add("bloque_whatsapp_seleccionado");

		// marcar borde grande en el contenedor chat_window
		marcar_contenedor_chat_desde_bloque(bloque);

		// obtener campo de color asociado y sincronizar editor_color
		const campo_color = obtener_campo_color_desde_bloque(bloque);

		// obtener campo de tamaño asociado y sincronizar editor_tamano
		const campo_tamano = obtener_campo_tamano_desde_bloque(bloque);

		// obtener destino de imagen asociado y sincronizar editor_imagen
		const destino_imagen = obtener_destino_imagen_desde_bloque(bloque);

		// si hay un campo de tamaño asociado a ese bloque, abrir card tamaño y notificar al iframe
		if (campo_tamano && !sincronizando_desde_editor_tamano){
			abrir_tarjeta_editor_whatsapp("tamano");
			notificar_bloque_editor_tamano(campo_tamano);
		}

		// si hay un campo de color asociado a ese bloque, abrir card color y notificar al iframe
		if (campo_color){
			abrir_tarjeta_editor_whatsapp("color");
			notificar_bloque_editor_color(campo_color);

			// por si el iframe quedó con multi-campos viejos
			notificar_bloques_color_multiple([]);
		}

		// si hay un destino de imagen asociado a ese bloque, abrir card imagen y notificar al iframe
		if (destino_imagen){
			abrir_tarjeta_editor_whatsapp("imagen");
			notificar_bloque_editor_imagen(destino_imagen);
		}

		// actualizar marco azul dinamico
		requestAnimationFrame(() => {
			actualizar_marco_seleccion_whatsapp();
			conectar_observador_marco_whatsapp();
		});

		// refrescar cursor del fondo si existe helper global
		if (typeof window.actualizar_cursor_arrastre_fondo_whatsapp === "function"){
			window.actualizar_cursor_arrastre_fondo_whatsapp();
		}
	}

	// obtiene el bloque más cercano desde el target (ignorando los no seleccionables)
	function obtener_bloque_desde_objetivo(objetivo){

		// validar target
		if (!objetivo) return null;

		// PRIORIDAD TOTAL: icono del botón flotante
		const imagen_icono_flotante = objetivo.closest ? objetivo.closest("#icono_boton_whatsapp") : null;
		if (imagen_icono_flotante){
			const bloque_icono = document.querySelector('[data_bloque_whatsapp="icono_flotante"]');
			if (bloque_icono && !es_bloque_no_seleccionable(bloque_icono)) return bloque_icono;
		}

		// PRIORIDAD: logotipo del encabezado
		const imagen_logotipo_chat = objetivo.closest ? objetivo.closest("#logotipo_chat") : null;
		if (imagen_logotipo_chat){
			const bloque_logo = document.querySelector('[data_bloque_whatsapp="logotipo_encabezado"]');
			if (bloque_logo && !es_bloque_no_seleccionable(bloque_logo)) return bloque_logo;
		}

		// si clickeas una imagen cualquiera, buscar el bloque whatsapp contenedor
		if (objetivo.tagName === "IMG"){
			const bloque_desde_imagen = objetivo.closest("[data_bloque_whatsapp]") || null;
			if (!bloque_desde_imagen) return null;
			if (es_bloque_no_seleccionable(bloque_desde_imagen)) return null;
			return bloque_desde_imagen;
		}

		// si clickeas cualquier otro nodo, buscar su bloque contenedor normal
		const bloque = objetivo.closest("[data_bloque_whatsapp]") || null;
		if (!bloque) return null;

		// si el bloque detectado es el botón flotante, intentar redirigir al icono_flotante
		const tipo_bloque = (bloque.getAttribute("data_bloque_whatsapp") || "").trim();

		// para mejorar la experiencia de selección, si el bloque detectado es el botón flotante, se intenta redirigir la selección al icono_flotante, ya que ese es el elemento visual real del botón y el bloque del botón es un contenedor que puede ser más difícil de seleccionar al tener relleno interno y no ser el elemento visual real, mientras que el icono_flotante es un círculo sin relleno que es el elemento visual real del botón, por lo que redirigir la selección al icono_flotante hace que sea más fácil y preciso seleccionar el botón flotante directamente desde su elemento visual real
		if (tipo_bloque === "boton_flotante"){

			// intentar obtener bloque del icono flotante
			const bloque_icono = document.querySelector('[data_bloque_whatsapp="icono_flotante"]');

			// si el bloque del icono flotante existe y no es bloque no seleccionable, retornar ese bloque para que se seleccione en su lugar, de lo contrario continuar con el bloque del botón flotante normal (aunque sea un poco más difícil de seleccionar, al menos no se rompe la selección)
			if (bloque_icono && !es_bloque_no_seleccionable(bloque_icono)) return bloque_icono;
		}

		// si es bloque no seleccionable, no lo devolvemos
		if (es_bloque_no_seleccionable(bloque)) return null;

		return bloque;
	}

	// estos data_bloque_whatsapp NO deben marcarse (no seleccionables)
	const bloques_no_seleccionables_whatsapp = new Set([

		"imagen_codigo_qr",    // <img id="imagen_codigo_qr_vista_previa">
		"contenedor_flotante", // el wrap del botón flotante
		"fondo_texto_flotante" // evita que el long-press marque en azul el bloque donde está "FULLBODY"
	]);

	// helper: devuelve true si el bloque está bloqueado para selección
	function es_bloque_no_seleccionable(bloque){

		// validar
		if (!bloque) return false;

		// obtener clave del bloque
		const clave_bloque = (bloque.getAttribute("data_bloque_whatsapp") || "").trim();

		// si la clave del bloque está en el set de bloques no seleccionables, retornar true para indicar que este bloque no debe ser seleccionable
		return bloques_no_seleccionables_whatsapp.has(clave_bloque);
	}

	// API pública para que el iframe (editor_texto) pueda consultar el elemento seleccionado
	window.obtener_elemento_editable_seleccionado = function () {

		// retorna el activo o null si no hay
		return texto_activo_whatsapp || null;
	};

	// API pública para que el iframe pueda setear manualmente el activo
	window.establecer_elemento_editable_seleccionado = function (elemento) {

		// asigna el elemento activo (o null)
		texto_activo_whatsapp = elemento || null;
	};

	// limpia selección y clases visuales (anti borde pegado)
	function limpiar_seleccion_texto(){

		// quitar clases del sistema de selección actual
		document.querySelectorAll(".texto_whatsapp_activo").forEach(nodo => nodo.classList.remove("texto_whatsapp_activo"));
		document.querySelectorAll(".contenedor_whatsapp_activo").forEach(nodo => nodo.classList.remove("contenedor_whatsapp_activo"));
		document.querySelectorAll(".etiqueta_whatsapp_activa").forEach(nodo => nodo.classList.remove("etiqueta_whatsapp_activa"));

		// quitar clases de selecciones antiguas (compatibilidad con editor viejo)
		document.querySelectorAll(".selected, .elemento_seleccionado, .texto_seleccionado, .draggable-text").forEach(nodo => {
			// remover clase "selected"
			nodo.classList.remove("selected");

			// remover clase "elemento_seleccionado"
			nodo.classList.remove("elemento_seleccionado");

			// remover clase "texto_seleccionado"
			nodo.classList.remove("texto_seleccionado");
		});

		// si el activo está dentro de un <a>, restaurar su href real si estaba en modo edición
		const enlace = (texto_activo_whatsapp?.tagName === "A")

			// si el activo es un enlace, usarlo directamente
			? texto_activo_whatsapp

			// si el activo no es un enlace pero está dentro de uno, usar el más cercano
			: (texto_activo_whatsapp?.closest ? texto_activo_whatsapp.closest("a") : null);

		// si encontramos un enlace, restauramos su estado normal (para que no quede con href="#" y target="_blank" pegados al texto después de editar)
		if (enlace && enlace.tagName === "A") {

			// si se guardó un href real temporal, se restaura
			if (enlace.dataset.hrefReal) {

				// restaurar href original
				enlace.setAttribute("href", enlace.dataset.hrefReal);

				// elimina el dataset usado para restauración
				delete enlace.dataset.hrefReal;
			}

			// volver a dejar que abra en otra pestaña
			enlace.setAttribute("target", "_blank");
		}

		// desactivar contenteditable del activo
		if (texto_activo_whatsapp) {

			// quitar atributo de edición
			texto_activo_whatsapp.removeAttribute("contenteditable");

			// intentar quitar foco sin romper
			try { texto_activo_whatsapp.blur(); } catch(_) {}
		}

		// notificar a iframes que ya no hay elemento seleccionado
		notificar_seleccion_a_iframes(null);

		// avisar al iframe editor_texto que ya no hay ningún elemento seleccionado
		try {

			// obtener referencia al iframe editor_texto
			const iframe_editor_texto = document.getElementById("iframe_editor_texto");

			// si el iframe y su contentWindow existen, y tiene la función actualizar_seleccion_texto, se llama con null para indicar que no hay selección
			if (iframe_editor_texto && iframe_editor_texto.contentWindow && typeof iframe_editor_texto.contentWindow.actualizar_seleccion_texto === "function") {

				// notificar al iframe editor_texto que no hay selección (null)
				iframe_editor_texto.contentWindow.actualizar_seleccion_texto(null);
			}
		} catch(_) {}

		// borrar referencia del activo
		texto_activo_whatsapp = null;

		// ocultar marco azul dinamico al limpiar texto
		ocultar_marco_seleccion_whatsapp();
	}

	// captura pointerdown dentro del preview para limpiar antes que otros scripts actúen
	document.addEventListener("pointerdown", (evento) => {

		// buscar el contenedor preview
		const vista_previa = document.querySelector(".vista_previa_whatsapp");

		// si no existe preview o no fue click dentro, no hace nada
		if (!vista_previa || !vista_previa.contains(evento.target)) return;

		// quitar clases de selección dentro del preview ANTES que otros scripts las pongan
		vista_previa.querySelectorAll(".selected, .elemento_seleccionado, .texto_seleccionado, .texto_whatsapp_activo, .contenedor_whatsapp_activo, .etiqueta_whatsapp_activa")

			// quita clases de selección visual a todo lo que las tenga (para evitar que queden bordes pegados al texto después de editar, o selecciones viejas)
			.forEach(nodo => {
				nodo.classList.remove("selected");
				nodo.classList.remove("elemento_seleccionado");
				nodo.classList.remove("texto_seleccionado");
				nodo.classList.remove("texto_whatsapp_activo");
				nodo.classList.remove("contenedor_whatsapp_activo");
				nodo.classList.remove("etiqueta_whatsapp_activa");
			});

		// si había activo, lo apaga sin romper el siguiente click
		if (texto_activo_whatsapp) {
			texto_activo_whatsapp.removeAttribute("contenteditable");
			try { texto_activo_whatsapp.blur(); } catch(_) {}
			texto_activo_whatsapp = null;
			ocultar_marco_seleccion_whatsapp();
		}

	}, true);

	// construir/actualizar el link de WhatsApp (wa.me) desde el preview
	function actualizar_enlace_whatsapp() {

		// obtener teléfono desde config (solo números)
		const telefono_configuracion = normalizar_telefono_whatsapp(window.configuracion_whatsapp?.telefono || "");

		// obtener mensaje del preview
		const mensaje_vista_previa = limpiar_texto_multilinea(
			obtener_texto_por_identificador("mensaje_whatsapp", window.configuracion_whatsapp?.mensaje || "Hola 👋")
		);

		// seleccionar el botón/enlace "abrir chat"
		const boton_abrir_chat = document.getElementById("abrir_chat");

		// si no existe el botón, no hace nada
		if (!boton_abrir_chat) return;

		// si el usuario puso un link manual, NO se sobreescribe
		if (boton_abrir_chat.dataset && boton_abrir_chat.dataset.hrefManual === "true") return;

		// si no hay teléfono, dejar href vacío/placeholder
		if (!telefono_configuracion) {
			boton_abrir_chat.setAttribute("href", "#");
			return;
		}

		// crear href final con teléfono y mensaje codificados
		const enlace_final = `https://wa.me/${encodeURIComponent(telefono_configuracion)}?text=${encodeURIComponent(mensaje_vista_previa)}`;

		// si NO está en edición, actualiza href normal
		const en_edicion = !!(texto_activo_whatsapp && (texto_activo_whatsapp === boton_abrir_chat || (texto_activo_whatsapp.closest && texto_activo_whatsapp.closest("#abrir_chat") === boton_abrir_chat)));

		// si está en edición, guarda el href real en dataset para restaurar después de editar (y evitar que el enlace se active mientras editas)
		if (!en_edicion) {

			// actualizar href directamente
			boton_abrir_chat.setAttribute("href", enlace_final);
		} else {

			// guardar href real en dataset para restaurar después de editar
			boton_abrir_chat.dataset.hrefReal = enlace_final;
		}
	}

	// ejecutar actualización inicial del href
	actualizar_enlace_whatsapp();

	// aplica animación al botón flotante según valor
	function aplicar_animacion_boton(valor_animacion){

		// botón flotante real del preview
		const boton = seleccionar_elemento("#abrir_whatsapp");

		// si no existe, no hace nada
		if (!boton) return;

		// normalizar valor
		const valor_normalizado = (valor_animacion || "ninguna").toString();

		// limpiar clases previas de animación
		boton.classList.remove("animacion_whatsapp_latido","animacion_whatsapp_rebote","animacion_whatsapp_sacudida");

		// aplicar clase según opción
		if(valor_normalizado === "latido") boton.classList.add("animacion_whatsapp_latido");
		if(valor_normalizado === "rebote") boton.classList.add("animacion_whatsapp_rebote");
		if(valor_normalizado === "shake")  boton.classList.add("animacion_whatsapp_sacudida");
	}

	// helper: obtiene el ID real editable aunque el click haya sido en un hijo
	function obtener_identificador_editable_desde_elemento(elemento){

		// validar
		if (!elemento) return null;

		// si el elemento tiene id y está en la lista editable, listo
		if (elemento.id && identificadores_editables.includes(elemento.id)) return elemento.id;

		// si no tiene id, buscar el ancestro más cercano cuyo id esté en la lista
		const padre_editable = elemento.closest ? elemento.closest(identificadores_editables.map(identificador => "#" + identificador).join(",")) : null;

		// retornar su id si existe
		return padre_editable?.id || null;
	}

	// notifica a los iframes según el elemento de texto seleccionado
	function notificar_seleccion_a_iframes(elemento){

		// calcular id “editable real”
		const identificador_real = obtener_identificador_editable_desde_elemento(elemento);

		// obtener mapeo usando el id real
		const configuracion = identificador_real ? (mapa_seleccion_whatsapp[identificador_real] || null) : null;

		// obtener campo de color y tamaño asociados
		const campo_color = configuracion?.campo_color || null;
		const campo_tamano = configuracion?.campo_tamano || null;

		// leer color computado del elemento real clickeado
		const color_rgb = elemento ? obtener_color_computado_texto(elemento) : null;
		const color_hexadecimal = color_rgb ? convertir_rgb_a_hexadecimal(color_rgb) : null;

		// payload para iframe de color
		const datos_envio = {

			// tipo de mensaje para que el iframe sepa cómo procesar
			type: "SINCRONIZAR_SELECCION_WHATSAPP",
			id: identificador_real,
			campo_color: campo_color,
			color_hexadecimal: color_hexadecimal
		};

		// enviar al iframe de color
		try {

			// obtener referencia al iframe editor_color
			const iframe_editor_color = document.getElementById("iframe_editor_color");

			// si el iframe y su contentWindow existen, se envía un mensaje con postMessage con los datos de selección
			if (iframe_editor_color?.contentWindow) {
				iframe_editor_color.contentWindow.postMessage(datos_envio, window.location.origin);
			}
		} catch (_) {}

		// enviar al iframe de tamaño
		try {

			// si hay un campo de tamaño asociado a ese bloque, abrir card tamaño y notificar al iframe
			if (campo_tamano && !sincronizando_desde_editor_tamano) {
				abrir_tarjeta_editor_whatsapp("tamano");
				notificar_bloque_editor_tamano(campo_tamano);
			}
		} catch (_) {}
	}

	// marcar un elemento como activo (click) y permitir edición
	function marcar_texto_activo(elemento){

		// si el editor está deshabilitado, no permite editar
		if (!editor_texto_habilitado) return;

		// limpiar selección anterior completa
		limpiar_seleccion_texto();

		// limpiar selección de bloques
		limpiar_seleccion_bloques();

		// asignar activo
		texto_activo_whatsapp = elemento;

		// si no hay activo, termina
		if (!texto_activo_whatsapp) return;

		// si el elemento seleccionado es el link "abrir_chat"
		let enlace_real = null;

		if (texto_activo_whatsapp && texto_activo_whatsapp.id === "abrir_chat") {

			// guardar el <a> real
			enlace_real = texto_activo_whatsapp;

			// buscar el span interno del texto
			const span_texto = texto_activo_whatsapp.querySelector(".texto_interno_boton_chat_whatsapp");

			// si existe, el activo real será el span
			if (span_texto){
				texto_activo_whatsapp = span_texto;
			}
		}

		// si no se capturó link real, intentar detectarlo por cercanía
		if (!enlace_real){
			enlace_real = (texto_activo_whatsapp && texto_activo_whatsapp.tagName === "A")
				? texto_activo_whatsapp
				: (texto_activo_whatsapp?.closest ? texto_activo_whatsapp.closest("a") : null);
		}

		// marcar clase visual de activo
		texto_activo_whatsapp.classList.add("texto_whatsapp_activo");

		// activar contenteditable para escribir directo
		texto_activo_whatsapp.setAttribute("contenteditable", "true");

		// avisar a los iframes color y tamaño para que seleccionen la opción correspondiente
		notificar_seleccion_a_iframes(texto_activo_whatsapp);

		// si existe link real, se controla su comportamiento para no navegar al editar
		if (enlace_real && enlace_real.tagName === "A") {

			// guardar el href real si aún no está guardado
			if (!enlace_real.dataset.hrefReal) {

				// guardar href original
				enlace_real.dataset.hrefReal = enlace_real.getAttribute("href") || "#";
			}

			// desactivar navegación del link mientras se edita
			enlace_real.setAttribute("href", "javascript:void(0)");

			// evitar abrir otra pestaña mientras edita
			enlace_real.setAttribute("target", "_self");

			// evitar duplicar listeners cada click
			if (!enlace_real.dataset.guardia_enlace_whatsapp) {

				// evitar que el mousedown dispare navegación/selecciones externas
				enlace_real.addEventListener("mousedown", (evento) => {
					evento.preventDefault();
					evento.stopPropagation();
					try { texto_activo_whatsapp.focus({ preventScroll: true }); } catch(_) {}
				}, { passive: false });

				// evitar salto de línea con Enter en un <a>
				enlace_real.addEventListener("keydown", (evento) => {
					if (evento.key === "Enter") evento.preventDefault();
				});

				// marcar que ya se asignaron listeners
				enlace_real.dataset.guardia_enlace_whatsapp = "true";
			}
		}

		// enfocar el activo sin mover la pantalla
		try { texto_activo_whatsapp.focus({ preventScroll: true }); } catch(_) {}

		// mover cursor al final del texto para escribir inmediatamente
		try{
			const rango = document.createRange();
			rango.selectNodeContents(texto_activo_whatsapp);
			rango.collapse(false);
			const seleccion = window.getSelection();
			seleccion.removeAllRanges();
			seleccion.addRange(rango);
		}catch(_){}

		// avisar al iframe editor_texto cuál es el elemento realmente activo en el preview
		try {
			const iframe_editor_texto = document.getElementById("iframe_editor_texto");
			if (iframe_editor_texto && iframe_editor_texto.contentWindow && typeof iframe_editor_texto.contentWindow.actualizar_seleccion_texto === "function") {
				iframe_editor_texto.contentWindow.actualizar_seleccion_texto(texto_activo_whatsapp);
			}
		} catch(_) {}

		// reconectar observador del marco azul al nuevo texto activo
		requestAnimationFrame(() => {
			actualizar_marco_seleccion_whatsapp();
			conectar_observador_marco_whatsapp();
		});
	}

	// aplica la imagen de fondo en la ventana del chat según la configuración cargada
	function aplicar_fondo_ventana_chat_desde_configuracion(){

		// obtener el cuerpo real del chat
		const cuerpo_ventana_chat = document.getElementById("cuerpo_ventana_chat");

		// validar existencia
		if (!cuerpo_ventana_chat) return;

		// leer configuración global
		const ruta_imagen_fondo = (window.configuracion_whatsapp?.fondo_ventana_chat_imagen || "").toString().trim();
		const imagen_activa = parseInt(window.configuracion_whatsapp?.fondo_ventana_chat_imagen_activa ?? 0, 10) === 1;
		const posicion_x = parseInt(window.configuracion_whatsapp?.fondo_ventana_chat_posicion_x ?? 50, 10);
		const posicion_y = parseInt(window.configuracion_whatsapp?.fondo_ventana_chat_posicion_y ?? 50, 10);
		const zoom = parseInt(window.configuracion_whatsapp?.fondo_ventana_chat_zoom ?? 100, 10);

		// si hay imagen activa y ruta válida, aplicarla
		if (imagen_activa && ruta_imagen_fondo !== ""){

			// aplicar imagen de fondo
			cuerpo_ventana_chat.style.backgroundImage = `url("${ruta_imagen_fondo}")`;

			// aplicar otras propiedades para que se comporte como queremos (no repetir, posición personalizada, zoom dinámico)
			cuerpo_ventana_chat.style.backgroundRepeat = "no-repeat";
			cuerpo_ventana_chat.style.backgroundPosition = `${posicion_x}% ${posicion_y}%`;
			cuerpo_ventana_chat.style.backgroundSize = `${zoom}% auto`;

			// aplicar zoom personalizado (con límites) aunque la configuración venga con valores fuera de rango, para evitar romper la vista
			cuerpo_ventana_chat.style.backgroundSize = `${parseInt(window.configuracion_whatsapp?.fondo_ventana_chat_zoom ?? 100, 10)}% auto`;

			// clase auxiliar para saber que el chat tiene fondo con imagen
			cuerpo_ventana_chat.classList.add("cuerpo_ventana_chat_con_imagen");

			return;
		}

		// si no hay imagen activa, limpiar estilos para que siga funcionando el color normal por CSS
		cuerpo_ventana_chat.style.backgroundImage = "none";
		cuerpo_ventana_chat.style.backgroundRepeat = "";
		cuerpo_ventana_chat.style.backgroundPosition = "";
		cuerpo_ventana_chat.style.backgroundSize = "";

		// quitar clase auxiliar
		cuerpo_ventana_chat.classList.remove("cuerpo_ventana_chat_con_imagen");
	}

	// limita un valor numérico entre mínimo y máximo
	function limitar_valor(numero, minimo, maximo){

		// normaliza a número decimal
		const valor = parseFloat(numero);

		// si no es válido, retorna el mínimo
		if (Number.isNaN(valor)) return minimo;

		// retorna el valor dentro del rango permitido
		return Math.max(minimo, Math.min(maximo, valor));
	}

	// aplica solo la posición actual del fondo de la ventana chat
	function aplicar_posicion_fondo_ventana_chat(){

		// obtener el cuerpo real del chat
		const cuerpo_ventana_chat = document.getElementById("cuerpo_ventana_chat");

		// si no existe, no hacer nada
		if (!cuerpo_ventana_chat) return;

		// si no hay imagen activa, no aplicar posición
		if (!cuerpo_ventana_chat.classList.contains("cuerpo_ventana_chat_con_imagen")) return;

		// leer posiciones actuales desde la configuración global
		const posicion_x = limitar_valor(window.configuracion_whatsapp?.fondo_ventana_chat_posicion_x ?? 50, -50, 150);
		const posicion_y = limitar_valor(window.configuracion_whatsapp?.fondo_ventana_chat_posicion_y ?? 50, -50, 150);

		// guardar por si venían fuera del rango
		window.configuracion_whatsapp.fondo_ventana_chat_posicion_x = posicion_x;
		window.configuracion_whatsapp.fondo_ventana_chat_posicion_y = posicion_y;

		// aplicar posición al fondo
		cuerpo_ventana_chat.style.backgroundPosition = `${posicion_x}% ${posicion_y}%`;
	}

	// aplica solo el zoom actual del fondo de la ventana chat
	function aplicar_zoom_fondo_ventana_chat(){

		// obtener el cuerpo real del chat
		const cuerpo_ventana_chat = document.getElementById("cuerpo_ventana_chat");

		// si no existe, no hacer nada
		if (!cuerpo_ventana_chat) return;

		// si no hay imagen activa, no aplicar zoom
		if (!cuerpo_ventana_chat.classList.contains("cuerpo_ventana_chat_con_imagen")) return;

		// leer zoom actual desde la configuración global
		const zoom = limitar_valor(window.configuracion_whatsapp?.fondo_ventana_chat_zoom ?? 100, 40, 220);

		// guardar por si venía fuera del rango permitido
		window.configuracion_whatsapp.fondo_ventana_chat_zoom = Math.round(zoom);

		// aplicar tamaño del fondo
		cuerpo_ventana_chat.style.backgroundSize = `${Math.round(zoom)}% auto`;
	}

	// habilita el arrastre del fondo de la ventana chat en la preview
	function habilitar_arrastre_fondo_ventana_chat(){

		// obtener el cuerpo real del chat
		const cuerpo_ventana_chat = document.getElementById("cuerpo_ventana_chat");

		// validar existencia
		if (!cuerpo_ventana_chat) return;

		// helper para actualizar el cursor según el estado actual
		function actualizar_cursor_arrastre_fondo(){

			// si se está arrastrando, mostrar grabbing
			if (arrastrando_fondo_ventana_chat){
				cuerpo_ventana_chat.style.cursor = "grabbing";
				return;
			}

			// si hay imagen activa y el bloque seleccionado es cuerpo_chat, mostrar grab
			if (
				cuerpo_ventana_chat.classList.contains("cuerpo_ventana_chat_con_imagen") &&
				bloque_activo_es_cuerpo_chat()
			){
				cuerpo_ventana_chat.style.cursor = "grab";
				return;
			}

			// en cualquier otro caso, limpiar cursor inline
			cuerpo_ventana_chat.style.cursor = "";
		}

		// al presionar mouse dentro del cuerpo del chat
		cuerpo_ventana_chat.addEventListener("mousedown", (evento) => {

			// solo botón izquierdo
			if (evento.button !== 0) return;

			// solo permitir si hay imagen activa
			if (!cuerpo_ventana_chat.classList.contains("cuerpo_ventana_chat_con_imagen")) return;

			// solo permitir si el bloque seleccionado es el cuerpo del chat
			if (!bloque_activo_es_cuerpo_chat()) return;

			// evitar arrastre si se está editando texto
			if (texto_activo_whatsapp) return;

			// activar modo arrastre
			arrastrando_fondo_ventana_chat = true;

			// reiniciar bandera de movimiento real
			hubo_movimiento_arrastre_fondo_ventana_chat = false;

			// reiniciar sincronización automática del selector de zoom para este nuevo arrastre
			ya_sincronizo_zoom_durante_arrastre_fondo_ventana_chat = false;

			// guardar posición inicial del mouse
			arrastre_fondo_inicio_mouse_x = evento.clientX;
			arrastre_fondo_inicio_mouse_y = evento.clientY;

			// actualizar cursor
			actualizar_cursor_arrastre_fondo();

			// evitar selección nativa
			evento.preventDefault();
			evento.stopPropagation();
		});

		// mover mientras arrastra
		document.addEventListener("mousemove", (evento) => {

			// si no se está arrastrando, salir
			if (!arrastrando_fondo_ventana_chat) return;

			// calcular desplazamiento del mouse
			const desplazamiento_x = evento.clientX - arrastre_fondo_inicio_mouse_x;
			const desplazamiento_y = evento.clientY - arrastre_fondo_inicio_mouse_y;

			// si hubo desplazamiento mínimo real, marcarlo
			if (Math.abs(desplazamiento_x) > 1 || Math.abs(desplazamiento_y) > 1){
				hubo_movimiento_arrastre_fondo_ventana_chat = true;

				// cuando el usuario realmente empieza a mover la imagen,
				// abrir automáticamente el editor de tamaño y dejar activo el control de zoom
				if (!ya_sincronizo_zoom_durante_arrastre_fondo_ventana_chat){
					abrir_tarjeta_editor_whatsapp("tamano");
					notificar_bloque_editor_tamano("fondo_ventana_chat_zoom");
					ya_sincronizo_zoom_durante_arrastre_fondo_ventana_chat = true;
				}
			}

			// factor de libertad del arrastre
			const factor_arrastre = 0.35;

			// nueva posición
			const nueva_posicion_x = limitar_valor(
				arrastre_fondo_inicio_posicion_x - (desplazamiento_x * factor_arrastre),
				-50,
				150
			);

			// para que el movimiento no sea tan directo y brusco, se aplica un factor de arrastre (menos de 1) al desplazamiento del mouse, lo que hace que la imagen se mueva más suavemente y con más libertad, evitando que pequeños movimientos del mouse resulten en cambios drásticos en la posición del fondo, mejorando así la experiencia de usuario al arrastrar el fondo de la ventana del chat
			const nueva_posicion_y = limitar_valor(
				arrastre_fondo_inicio_posicion_y - (desplazamiento_y * factor_arrastre),
				-50,
				150
			);

			// guardar en configuración global
			window.configuracion_whatsapp.fondo_ventana_chat_posicion_x = Math.round(nueva_posicion_x);
			window.configuracion_whatsapp.fondo_ventana_chat_posicion_y = Math.round(nueva_posicion_y);

			// aplicar visualmente en la preview
			aplicar_posicion_fondo_ventana_chat();

			// evitar selección accidental
			evento.preventDefault();
		});

		// al soltar mouse
		document.addEventListener("mouseup", () => {

			// si no estaba arrastrando, solo refrescar cursor
			if (!arrastrando_fondo_ventana_chat){
				actualizar_cursor_arrastre_fondo();
				return;
			}

			// terminar arrastre
			arrastrando_fondo_ventana_chat = false;

			// permitir que en un próximo arrastre se vuelva a sincronizar automáticamente
			ya_sincronizo_zoom_durante_arrastre_fondo_ventana_chat = false;

			// actualizar cursor
			actualizar_cursor_arrastre_fondo();
		});

		// bloquear el click final si viene de un drag real
		cuerpo_ventana_chat.addEventListener("click", (evento) => {

			// si hubo arrastre real, cancelar este click
			if (hubo_movimiento_arrastre_fondo_ventana_chat){
				evento.preventDefault();
				evento.stopPropagation();

				// limpiar la bandera en el siguiente tick
				setTimeout(() => {
					hubo_movimiento_arrastre_fondo_ventana_chat = false;
				}, 0);
			}
		}, true);

		// al entrar el mouse al cuerpo del chat, refrescar cursor
		cuerpo_ventana_chat.addEventListener("mouseenter", () => {
			actualizar_cursor_arrastre_fondo();
		});

		// al salir del cuerpo del chat, si no está arrastrando, limpiar cursor
		cuerpo_ventana_chat.addEventListener("mouseleave", () => {
			if (!arrastrando_fondo_ventana_chat){
				cuerpo_ventana_chat.style.cursor = "";
			}
		});

		// si la ventana pierde foco, cortar arrastre
		window.addEventListener("blur", () => {
			arrastrando_fondo_ventana_chat = false;
			actualizar_cursor_arrastre_fondo();
		});

		// exponer helper por si luego quieres refrescar cursor desde otras funciones
		window.actualizar_cursor_arrastre_fondo_whatsapp = actualizar_cursor_arrastre_fondo;
	}

	// activar selección en el preview para cada id editable
	function activar_seleccion_vista_previa(){

		// recorrer ids editables
		identificadores_editables.forEach((identificador) => {

			// obtener elemento por id
			const elemento = document.getElementById(identificador);

			// si no existe, sigue con el siguiente
			if (!elemento) return;

			// mostrar cursor de texto para indicar edición
			elemento.style.cursor = "text";

			// al hacer click en el elemento, se marca como activo y se edita
			elemento.addEventListener("click", (evento) => {
				evento.preventDefault();
				evento.stopPropagation();

				// si es el link "abrir_chat" y tiene span interno, editar el span
				if (identificador === "abrir_chat"){

					// buscar el span interno del texto
					const span_texto = elemento.querySelector(".texto_interno_boton_chat_whatsapp");
					if (span_texto){
						marcar_texto_activo(elemento);
						return;
					}
				}

				// marcar elemento como activo
				marcar_texto_activo(elemento);
			});

			// al editar texto, actualizar el link wa.me si corresponde
			elemento.addEventListener("input", () => {
				actualizar_enlace_whatsapp();
			});
		});

		// si existe span interno de "abrir_chat", enganchar input ahí también para actualizar link
		const span_abrir_chat = document.querySelector("#abrir_chat .texto_interno_boton_chat_whatsapp");
		if (span_abrir_chat){
			span_abrir_chat.addEventListener("input", () => {
				actualizar_enlace_whatsapp();
			});
		}

		// click afuera deselecciona
		document.addEventListener("click", (evento) => {

			// detectar iframe editor texto
			const iframe_editor_texto = document.getElementById("iframe_editor_texto");

			// si el click fue sobre el iframe, no se deselecciona
			if (iframe_editor_texto && (evento.target === iframe_editor_texto || iframe_editor_texto.contains(evento.target))) return;

			// verificar si el click fue dentro de algún editable
			const dentro = identificadores_editables.some((identificador) => {
				const elemento = document.getElementById(identificador);
				return elemento && (elemento === evento.target || elemento.contains(evento.target));
			});

			// si además fue dentro del span interno de abrir_chat
			const dentro_span_abrir_chat = !!(span_abrir_chat && (span_abrir_chat === evento.target || span_abrir_chat.contains(evento.target)));

			// si el click fue fuera, limpiar selección
			if (!dentro && !dentro_span_abrir_chat) limpiar_seleccion_texto();
		});
	}

	// cuando cargue el DOM, activar la selección del preview
	window.addEventListener("DOMContentLoaded", () => {

		// activa selección normal del preview
		activar_seleccion_vista_previa();

		// activa arrastre del fondo de la ventana chat
		habilitar_arrastre_fondo_ventana_chat();
	});

	// marca solo visualmente un texto desde editor_tamano, sin activar modo edición real
	function marcar_texto_visual_desde_editor_tamano(elemento){

		// validar
		if (!elemento) return;

		// limpiar selección de bloques
		limpiar_seleccion_bloques();
		limpiar_seleccion_bloque_simple();

		// quitar marcas visuales anteriores de texto
		document.querySelectorAll(".texto_whatsapp_activo").forEach(nodo => nodo.classList.remove("texto_whatsapp_activo"));
		document.querySelectorAll(".contenedor_whatsapp_activo").forEach(nodo => nodo.classList.remove("contenedor_whatsapp_activo"));
		document.querySelectorAll(".etiqueta_whatsapp_activa").forEach(nodo => nodo.classList.remove("etiqueta_whatsapp_activa"));

		// apagar edición real previa
		if (texto_activo_whatsapp){

			// quitar contenteditable y blur para salir de edición real, pero sin limpiar la referencia del activo porque la selección visual puede seguir ahí aunque no se pueda editar (y así al abrir el editor_tamano se ve qué bloque se está editando aunque no se pueda editar realmente desde ahí)
			try{
				texto_activo_whatsapp.removeAttribute("contenteditable");
				texto_activo_whatsapp.blur();
			}catch(_){}
		}

		// dejar este texto como activo solo visualmente
		texto_activo_whatsapp = elemento;
		texto_activo_whatsapp.classList.add("texto_whatsapp_activo");

		// asegurar que NO quede editable
		texto_activo_whatsapp.removeAttribute("contenteditable");

		// actualizar marco azul
		requestAnimationFrame(() => {
			requestAnimationFrame(() => {
				actualizar_marco_seleccion_whatsapp();
				conectar_observador_marco_whatsapp();
			});
		});
	}

	// aplica un comando que llega desde el iframe (editor_texto) hacia el preview
	function aplicar_comando_editor_texto(comando, valor){

		// toggleEditor debe poder correr incluso sin selección
		if (comando !== "toggleEditor" && !texto_activo_whatsapp) return;

		// switch por tipo de comando
		switch (comando) {

			// activar/desactivar editor de texto
			case "toggleEditor": {

				// el valor esperado es booleano (true para activar, false para desactivar)
				editor_texto_habilitado = !!valor;

				// mostrar aviso de editor deshabilitado
				const vista_previa = document.querySelector(".vista_previa_whatsapp");

				// si el editor se deshabilita, se limpia cualquier selección de texto activa y se quitan las clases visuales correspondientes
				if (vista_previa) vista_previa.classList.toggle("texto_whatsapp_desactivado", !editor_texto_habilitado);

				// si se deshabilita el editor, limpiar selección de texto activa
				if (!editor_texto_habilitado) limpiar_seleccion_texto();
				break;
			}

			// cambiar familia tipográfica
			case "fontFamily":
				texto_activo_whatsapp.style.fontFamily = valor;
				break;

			// cambiar tamaño de fuente
			case "fontSize": {

				// normalizar valor numérico
				const tamano_fuente = parseInt(valor, 10) || 14;

				// aplicar tamaño inline al elemento activo
				texto_activo_whatsapp.style.fontSize = `${tamano_fuente}px`;

				// detectar el id editable real del elemento activo
				const identificador_activo = obtener_identificador_editable_desde_elemento(texto_activo_whatsapp);

				// si el texto activo es FULLBODY, sincronizar también con el sistema de tamaño general
				if (identificador_activo === "texto_boton_flotante") {

					// sincronizar tamaño en estado general y variable CSS para que afecte a todo el texto del botón flotante
					window.estado_tamano_whatsapp.tam_texto_flotante = tamano_fuente;
					document.documentElement.style.setProperty("--whatsapp_tamano_texto_flotante", `${tamano_fuente}px`);
				}

				// si el texto activo es el título, sincronizar también con su tamaño general
				if (identificador_activo === "titulo_chat") {

					// sincronizar tamaño en estado general y variable CSS para que afecte a todo el texto del título del chat
					window.estado_tamano_whatsapp.tam_titulo_chat = tamano_fuente;
					document.documentElement.style.setProperty("--whatsapp_tamano_titulo_chat", `${tamano_fuente}px`);
				}

				// si el texto activo es el mensaje, sincronizar también con su tamaño general
				if (identificador_activo === "mensaje_whatsapp") {

					// sincronizar tamaño en estado general y variable CSS para que afecte a todo el texto del mensaje del chat
					window.estado_tamano_whatsapp.tam_mensaje = tamano_fuente;
					document.documentElement.style.setProperty("--whatsapp_tamano_mensaje", `${tamano_fuente}px`);
				}

				break;
			}

			// cambiar transformación de texto
			case "textTransform":
				// el valor esperado es algo como "none", "uppercase", "lowercase" o "capitalize", y se aplica directamente al estilo del texto activo para transformar su apariencia sin modificar el texto real, permitiendo así que el usuario vea el efecto de transformación en tiempo real mientras edita.
				texto_activo_whatsapp.style.textTransform = valor;
				break;

			// toggle negrita
			case "bold": {
				// para detectar si el texto ya tiene negrita, se revisa fontWeight y se normaliza a minúsculas para comparar. Si es "700" o "bold", se quita la negrita, y si no es "700" ni "bold", se agrega. Esto permite que el toggle funcione correctamente incluso si hay otros estilos aplicados al mismo tiempo.
				const valor_actual = (texto_activo_whatsapp.style.fontWeight || "").toLowerCase();
				texto_activo_whatsapp.style.fontWeight = (valor_actual === "700" || valor_actual === "bold") ? "400" : "700";
				break;
			}

			// toggle cursiva
			case "italic":

				// para detectar si el texto ya tiene cursiva, se revisa fontStyle y se normaliza a minúsculas para comparar. Si es "italic", se quita la cursiva, y si no es "italic", se agrega. Esto permite que el toggle funcione correctamente incluso si hay otros estilos aplicados al mismo tiempo.
				texto_activo_whatsapp.style.fontStyle = (texto_activo_whatsapp.style.fontStyle === "italic") ? "normal" : "italic";
				break;

			// toggle subrayado
			case "underline": {

				// para detectar si el texto ya tiene subrayado, se revisa tanto textDecorationLine como textDecoration (por compatibilidad con navegadores), y se normaliza a minúsculas para comparar. Si incluye "underline", se quita el subrayado, y si no lo incluye, se agrega. Esto permite que el toggle funcione correctamente incluso si hay otros estilos de text-decoration aplicados al mismo tiempo.
				const valor_actual = (texto_activo_whatsapp.style.textDecorationLine || texto_activo_whatsapp.style.textDecoration || "").toLowerCase();
				const tiene_subrayado = valor_actual.includes("underline");
				texto_activo_whatsapp.style.textDecoration = tiene_subrayado ? "none" : "underline";
				break;
			}

			// alineación
			case "align": {

				// para alinear el texto, se apunta al contenedor adecuado: si el elemento activo es un SPAN dentro de un bloque de texto, se alinea el bloque completo (el padre del SPAN), pero si el elemento activo es un bloque de texto completo (no un SPAN), se alinea ese bloque directamente. Esto permite que la alineación afecte a todo el bloque de texto aunque se haya seleccionado solo una parte de él.
				const destino = (texto_activo_whatsapp.tagName === "SPAN") ? (texto_activo_whatsapp.parentElement || texto_activo_whatsapp) : texto_activo_whatsapp;
				destino.style.textAlign = valor;
				break;
			}

			// borrar texto del elemento activo
			case "deleteText":
				texto_activo_whatsapp.textContent = "";
				break;

			// HIPERVINCULO
			case "hyperlink": {

				// normalizar valor a string
				const url = (valor || "").toString().trim();

				// si el valor no es una URL válida, no hace nada
				if (!url) break;

				// detectar si el elemento activo es el enlace "abrir_chat" o su texto interno, para actualizar el href del enlace completo en lugar de solo el span
				const enlace_abrir_chat = document.getElementById("abrir_chat");

				// determinar si el elemento activo es el enlace "abrir_chat" o su texto interno
				const es_enlace_abrir_chat = !!(enlace_abrir_chat && (texto_activo_whatsapp === enlace_abrir_chat || (texto_activo_whatsapp.closest && texto_activo_whatsapp.closest("#abrir_chat") === enlace_abrir_chat)));

				// si el elemento activo es el enlace "abrir_chat" o su texto interno, actualizar el href del enlace completo
				if (es_enlace_abrir_chat) {
					enlace_abrir_chat.dataset.hrefManual = "true";
					enlace_abrir_chat.dataset.hrefReal = url;
					enlace_abrir_chat.setAttribute("href", url);
					enlace_abrir_chat.setAttribute("target", "_blank");
					break;
				}

				// si el elemento activo es un enlace o está dentro de uno, actualizar ese enlace
				texto_activo_whatsapp.dataset.hrefCustom = url;

				// aplicar estilos de enlace
				texto_activo_whatsapp.style.cursor = "pointer";
				break;
			}

			// VIÑETAS
			case "bulletType": {

				// normalizar valor
				const tipo = (valor || "none").toString();

				// mapeo de tipos de viñeta a símbolos Unicode
				const simbolos = {
					none: "",
					disc: "●",
					circle: "○",
					square: "■",
					box: "▪",
					hollowBox: "□",
					dash: "-",
					hyphen: "-",
					arrow: "➤",
					arrow2: "→",
					check: "✓",
					star: "★",
					diamond: "❖",
					diamondAlt: "♦",
					triangle: "▶"
				};

				// obtener símbolo según tipo, o vacío si no se reconoce
				const simbolo = simbolos[tipo] || "";

				// obtener el texto actual del elemento activo, asegurando que sea una cadena
				const texto_actual = (texto_activo_whatsapp.textContent || "").toString();

				// expresión regular para detectar si una línea ya tiene una viñeta al inicio (cualquiera de los símbolos definidos seguido de espacio)
				const expresion_regular = /^[●○■▪□–‐➤→✓★❖▶♦]\s+/;

				// dividir el texto en líneas, eliminar viñetas existentes y espacios al inicio, y filtrar líneas vacías
				const lineas = texto_actual.replace(/\r/g, "").split("\n").map(linea => linea.trim()).filter(linea => linea !== "");

				// si no hay texto, no agrega viñetas
				if (tipo === "none") {
					// si se quitan las viñetas, eliminar cualquier símbolo existente al inicio de cada línea
					texto_activo_whatsapp.textContent = lineas.map(linea => linea.replace(expresion_regular, "")).join("\n");
				} else {
					// si ya tiene el mismo símbolo, no lo agrega de nuevo
					texto_activo_whatsapp.textContent = lineas.map(linea => (simbolo + " " + linea.replace(expresion_regular, ""))).join("\n");
				}
				break;
			}

			// TX (efectos por clase)
			case "textEffect": {

				// normalizar valor
				const efecto = (valor || "reset").toString();

				// limpiar clases previas de efecto (que empiecen con "efecto_")
				texto_activo_whatsapp.className = texto_activo_whatsapp.className.replace(/\befecto_\S+/g, "").trim();

				// aplicar clase según opción
				if (efecto === "glow") texto_activo_whatsapp.classList.add("efecto_brillo");
				if (efecto === "shadow") texto_activo_whatsapp.classList.add("efecto_sombra");
				if (efecto === "outline") texto_activo_whatsapp.classList.add("efecto_contorno");
				break;
			}

			// default por si llega un comando desconocido
			default:
				break;
		}

		// cada cambio puede afectar el link
		actualizar_enlace_whatsapp();

		// recalcular marco por si cambio el tamaño visual del texto
		requestAnimationFrame(() => {
			actualizar_marco_seleccion_whatsapp();
		});
	}

// TITULO SCRIPTS Y CONFIGURACION FRONTEND

	// estado global de tamaños (sincroniza lo que llega desde editor_tamano)
	window.estado_tamano_whatsapp = window.estado_tamano_whatsapp || {

		// tamaño botón flotante
		tam_boton: null,

		// tamaño logo botón
		tam_logo_boton: null,

		// tamaño logo chat
		tam_logo_chat: null,

		// tamaño texto flotante
		tam_texto_flotante: null,

		// ancho contenedor chat
		tam_chat_ancho: null,

		// padding vertical del header
		tam_header_padding: null,

		// alto del chat
		tam_chat_alto: null,

		// zoom de la imagen de fondo del cuerpo del chat
		fondo_ventana_chat_zoom: null,

		// tamaño botón cerrar
		tam_cerrar: null,

		// tamaño título chat
		tam_titulo_chat: null,

		// tamaño mensaje chat
		tam_mensaje: null
	};

	// aplica tamaño a variables CSS
	function aplicar_variable_tamano_desde_campo(campo, valor){

		// mapeo campo BD -> CSS var
		const mapa_tamanos_css = {

			// tamaño general del botón flotante de WhatsApp
			tam_boton: "--whatsapp_tamano_boton",

			// tamaño del logotipo/icono que va dentro del botón flotante
			tam_logo_boton: "--whatsapp_tamano_logotipo_boton",

			// tamaño del logotipo/imágen que aparece en la cabecera del chat
			tam_logo_chat: "--whatsapp_tamano_logotipo_chat",

			// tamaño del texto flotante, por ejemplo "FULLBODY"
			tam_texto_flotante: "--whatsapp_tamano_texto_flotante",

			// ancho general de la ventana o caja del chat
			tam_chat_ancho: "--whatsapp_tamano_ancho_chat",

			// relleno interno vertical del encabezado del chat
			tam_header_padding: "--whatsapp_tamano_relleno_encabezado",

			// alto total de la ventana del chat
			tam_chat_alto: "--whatsapp_tamano_alto_chat",

			// tamaño del botón de cerrar (X) del encabezado
			tam_cerrar: "--whatsapp_tamano_boton_cerrar",

			// tamaño del texto del título del chat
			tam_titulo_chat: "--whatsapp_tamano_titulo_chat",

			// tamaño del texto del mensaje dentro de la burbuja
			tam_mensaje: "--whatsapp_tamano_mensaje"
		};

		// obtener variable css
		const variable_css = mapa_tamanos_css[campo];

		// si no existe mapeo, termina
		if (!variable_css) return;

		// aplicar tamaño en px
		document.documentElement.style.setProperty(variable_css, parseInt(valor, 10) + "px");
	}

	// mensajes desde el iframe editor_imagen (preview y restauraciones)
	window.addEventListener("message", (evento) => {

		// seguridad: solo aceptar mismo origen
		if (evento.origin !== window.location.origin) return;

		// datos del postMessage
		const datos = evento.data || {};

		// filtrar canal correcto
		if (datos.canal !== "EDITOR_IMAGEN_WHATSAPP") return;

		// helpers: obtener rutas actuales desde hidden
		const obtener_ruta_actual_logotipo = () => (document.getElementById("ruta_actual_logotipo_chat")?.value || "").trim();
		const obtener_ruta_actual_redonda = () => (document.getElementById("ruta_actual_imagen_redonda")?.value || "").trim();

		// elementos del preview
		const imagen_boton = document.getElementById("icono_boton_whatsapp");

		// para el chat, el original es la imagen redonda, entonces aunque se haya personalizado con otra imagen, al restaurar vuelve a la última personalizada guardada en hidden para mantener consistencia visual, entonces al seleccionar una nueva imagen personalizada también actualiza el preview del chat con la nueva imagen personalizada
		const imagen_chat  = document.getElementById("logotipo_chat");

		// cuerpo real del chat para fondo con imagen
		const cuerpo_ventana_chat = document.getElementById("cuerpo_ventana_chat");

		// cuando selecciona imagen en el iframe
		if (datos.accion === "imagen_seleccionada") {

			// para el botón flotante, el original es el logotipo clásico de WhatsApp (sin fondo verde), entonces aunque se haya personalizado con otra imagen, al restaurar vuelve a ese logotipo clásico, entonces al seleccionar una nueva imagen personalizada también actualiza el preview del botón flotante con la nueva imagen personalizada
			if (datos.destino === "logo_boton_flotante" && imagen_boton && datos.data_url) imagen_boton.src = datos.data_url;

			// para el chat, aunque el original sea la imagen redonda, si el usuario personalizó con otra imagen, al restaurar vuelve a la última personalizada guardada en hidden para mantener consistencia visual, entonces al seleccionar una nueva imagen personalizada también actualiza el preview del chat con la nueva imagen personalizada
			if (datos.destino === "logo_cabecera_chat"  && imagen_chat  && datos.data_url) imagen_chat.src  = datos.data_url;

			// fondo de la ventana del chat
			if (datos.destino === "fondo_ventana_chat" && cuerpo_ventana_chat && datos.data_url){

				// aplicar imagen de fondo
				cuerpo_ventana_chat.style.backgroundImage = `url("${datos.data_url}")`;
				cuerpo_ventana_chat.style.backgroundRepeat = "no-repeat";

				cuerpo_ventana_chat.style.backgroundSize = `${parseInt(window.configuracion_whatsapp?.fondo_ventana_chat_zoom ?? 100, 10)}% auto`;

				cuerpo_ventana_chat.classList.add("cuerpo_ventana_chat_con_imagen");

				// marcar en configuración global que el fondo está activo
				window.configuracion_whatsapp.fondo_ventana_chat_imagen_activa = 1;

				// aplicar posición actual guardada
				aplicar_posicion_fondo_ventana_chat();
			}
		}

		// restaurar al último estado guardado
		if (datos.accion === "restaurar_imagenes") {

			// sufijo para evitar cache
			const sufijo_sin_cache = `?v=${Date.now()}`;

			// intentar usar respaldo temporal si venimos desde "Iconos originales"
			const respaldo_temporal = window.respaldo_restaurar_imagenes_whatsapp || null;

			// para el botón flotante, aunque el original sea el logotipo clásico de WhatsApp (sin fondo verde), si el usuario personalizó con otra imagen, al restaurar vuelve a ese logotipo clásico, entonces al seleccionar una nueva imagen personalizada también actualiza el preview del botón flotante con la nueva imagen personalizada
			const ruta_logotipo = respaldo_temporal
				? (respaldo_temporal.ruta_logotipo || "")
				: obtener_ruta_actual_logotipo();

			// para la imagen redonda del chat, aunque el original sea esa imagen redonda, si el usuario personalizó con otra imagen, al restaurar vuelve a la última personalizada guardada en hidden para mantener consistencia visual, entonces al seleccionar una nueva imagen personalizada también actualiza el preview del chat con la nueva imagen personalizada
			const ruta_redonda = respaldo_temporal
				? (respaldo_temporal.ruta_redonda || "")
				: obtener_ruta_actual_redonda();

			// para el fondo de la ventana del chat, aunque el original sea sin imagen, si el usuario personalizó con una imagen, al restaurar vuelve a la última personalizada guardada en hidden para mantener consistencia visual, entonces al seleccionar una nueva imagen personalizada también actualiza el preview del fondo de la ventana del chat con la nueva imagen personalizada
			const ruta_fondo_ventana_chat = respaldo_temporal
				? (respaldo_temporal.ruta_fondo || "")
				: ((document.getElementById("ruta_actual_fondo_ventana_chat")?.value || "").trim());

			// restaurar preview de logos guardados
			if (imagen_boton && ruta_logotipo) imagen_boton.src = ruta_logotipo + sufijo_sin_cache;
			if (imagen_chat && ruta_redonda) imagen_chat.src = ruta_redonda + sufijo_sin_cache;

			// si había respaldo, restaurar también los hidden
			if (respaldo_temporal){
				// actualizar los campos hidden con las rutas restauradas para mantener consistencia visual en futuras restauraciones, aunque el usuario cambie varias veces las imágenes antes de restaurar, así siempre se restaura a la última imagen personalizada guardada en hidden o al respaldo temporal si existe, manteniendo coherencia entre lo que se muestra en el preview y lo que se guarda como estado actual para futuras restauraciones.
				const campo_ruta_actual_logotipo = document.getElementById("ruta_actual_logotipo_chat");
				const campo_ruta_actual_redonda = document.getElementById("ruta_actual_imagen_redonda");
				const campo_ruta_actual_fondo_ventana_chat = document.getElementById("ruta_actual_fondo_ventana_chat");

				// actualizar campos hidden con las rutas restauradas para mantener consistencia visual en futuras restauraciones
				if (campo_ruta_actual_logotipo) campo_ruta_actual_logotipo.value = ruta_logotipo;
				if (campo_ruta_actual_redonda) campo_ruta_actual_redonda.value = ruta_redonda;
				if (campo_ruta_actual_fondo_ventana_chat) campo_ruta_actual_fondo_ventana_chat.value = ruta_fondo_ventana_chat;
			}

			// restaurar fondo guardado o volver al color normal si no hay imagen guardada
			if (datos.accion === "restaurar_imagenes") {

				// sufijo para evitar cache
				const sufijo_sin_cache = `?v=${Date.now()}`;

				// intentar usar respaldo temporal si venimos desde "Iconos originales"
				const respaldo_temporal = window.respaldo_restaurar_imagenes_whatsapp || null;

				// para el botón flotante, aunque el original sea el logotipo clásico de WhatsApp (sin fondo verde), si el usuario personalizó con otra imagen, al restaurar vuelve a ese logotipo clásico, entonces al seleccionar una nueva imagen personalizada también actualiza el preview del botón flotante con la nueva imagen personalizada
				const ruta_logotipo = respaldo_temporal
					? (respaldo_temporal.ruta_logotipo || "")
					: obtener_ruta_actual_logotipo();

				// para la imagen redonda del chat, aunque el original sea esa imagen redonda, si el usuario personalizó con otra imagen, al restaurar vuelve a la última personalizada guardada en hidden para mantener consistencia visual, entonces al seleccionar una nueva imagen personalizada también actualiza el preview del chat con la nueva imagen personalizada
				const ruta_redonda = respaldo_temporal
					? (respaldo_temporal.ruta_redonda || "")
					: obtener_ruta_actual_redonda();

				// para el fondo de la ventana del chat, aunque el original sea sin imagen, si el usuario personalizó con una imagen, al restaurar vuelve a la última personalizada guardada en hidden para mantener consistencia visual, entonces al seleccionar una nueva imagen personalizada también actualiza el preview del fondo de la ventana del chat con la nueva imagen personalizada
				const ruta_fondo_ventana_chat = respaldo_temporal
					? (respaldo_temporal.ruta_fondo || "")
					: ((document.getElementById("ruta_actual_fondo_ventana_chat")?.value || "").trim());

				// restaurar preview de logos guardados
				if (imagen_boton && ruta_logotipo) imagen_boton.src = ruta_logotipo + sufijo_sin_cache;
				if (imagen_chat && ruta_redonda) imagen_chat.src = ruta_redonda + sufijo_sin_cache;

				// restaurar fondo guardado o volver al color normal si no hay imagen guardada
				if (cuerpo_ventana_chat){

					// si hay ruta de fondo guardada, aplicarla, y si no hay ruta de fondo guardada, quitar la imagen de fondo y volver al fondo normal
					if (ruta_fondo_ventana_chat){

						// actualizar configuración global con la ruta del fondo, el estado activo del fondo, la posición y el zoom, usando el respaldo temporal si existe para mantener la consistencia visual aunque se haya cambiado la imagen varias veces antes de restaurar, o usando los valores actuales guardados si no hay respaldo temporal
						window.configuracion_whatsapp.fondo_ventana_chat_imagen = ruta_fondo_ventana_chat;
						window.configuracion_whatsapp.fondo_ventana_chat_imagen_activa = respaldo_temporal
							? parseInt(respaldo_temporal.fondo_activa ?? 1, 10)
							: 1;

						// para la posición y el zoom, si hay respaldo temporal se usan esos valores para mantener la consistencia visual aunque se haya cambiado la imagen varias veces antes de restaurar, y si no hay respaldo temporal se usan los valores actuales guardados en configuración_whatsapp, o los valores por defecto si no hay valores guardados
						window.configuracion_whatsapp.fondo_ventana_chat_posicion_x = respaldo_temporal
							? parseInt(respaldo_temporal.posicion_x ?? 50, 10)
							: parseInt(window.configuracion_whatsapp?.fondo_ventana_chat_posicion_x ?? 50, 10);

						// para la posición y el zoom, si hay respaldo temporal se usan esos valores para mantener la consistencia visual aunque se haya cambiado la imagen varias veces antes de restaurar, y si no hay respaldo temporal se usan los valores actuales guardados en configuración_whatsapp, o los valores por defecto si no hay valores guardados
						window.configuracion_whatsapp.fondo_ventana_chat_posicion_y = respaldo_temporal
							? parseInt(respaldo_temporal.posicion_y ?? 50, 10)
							: parseInt(window.configuracion_whatsapp?.fondo_ventana_chat_posicion_y ?? 50, 10);

						// para la posición y el zoom, si hay respaldo temporal se usan esos valores para mantener la consistencia visual aunque se haya cambiado la imagen varias veces antes de restaurar, y si no hay respaldo temporal se usan los valores actuales guardados en configuración_whatsapp, o los valores por defecto si no hay valores guardados
						window.configuracion_whatsapp.fondo_ventana_chat_zoom = respaldo_temporal
							? parseInt(respaldo_temporal.zoom ?? 100, 10)
							: parseInt(window.configuracion_whatsapp?.fondo_ventana_chat_zoom ?? 100, 10);

						// aplicar imagen de fondo con las opciones restauradas
						cuerpo_ventana_chat.style.backgroundImage = `url("${ruta_fondo_ventana_chat}${sufijo_sin_cache}")`;
						cuerpo_ventana_chat.style.backgroundRepeat = "no-repeat";

						// para el tamaño del fondo, se asegura que el zoom mínimo sea 140% para evitar que la imagen quede demasiado pequeña y se vea un fondo blanco grande alrededor, pero si el zoom guardado es mayor a 140%, se respeta ese zoom para mantener la consistencia visual con lo que el usuario había configurado antes de restaurar
						const zoom_fondo_horizontal = Math.max(parseInt(window.configuracion_whatsapp?.fondo_ventana_chat_zoom ?? 100, 10), 140);
						cuerpo_ventana_chat.style.backgroundSize = `${zoom_fondo_horizontal}% auto`;

						// agregar clase para indicar que el fondo con imagen está activo, lo que puede afectar estilos como el cursor para indicar que se puede arrastrar la imagen de fondo para cambiar su posición
						cuerpo_ventana_chat.classList.add("cuerpo_ventana_chat_con_imagen");
						aplicar_posicion_fondo_ventana_chat();
						cuerpo_ventana_chat.style.cursor = "";

					}else{

						// si no hay ruta de fondo guardada, quitar la imagen de fondo y volver al fondo normal, y actualizar configuración global para marcar que no hay imagen de fondo activa
						window.configuracion_whatsapp.fondo_ventana_chat_imagen = "";
						window.configuracion_whatsapp.fondo_ventana_chat_imagen_activa = 0;
						window.configuracion_whatsapp.fondo_ventana_chat_posicion_x = 50;
						window.configuracion_whatsapp.fondo_ventana_chat_posicion_y = 50;
						window.configuracion_whatsapp.fondo_ventana_chat_zoom = 100;

						// quitar imagen de fondo y volver al fondo normal
						cuerpo_ventana_chat.style.backgroundImage = "none";
						cuerpo_ventana_chat.style.backgroundRepeat = "";
						cuerpo_ventana_chat.style.backgroundPosition = "";
						cuerpo_ventana_chat.style.backgroundSize = "";
						cuerpo_ventana_chat.classList.remove("cuerpo_ventana_chat_con_imagen");
						cuerpo_ventana_chat.style.cursor = "";
					}
				}

				// mostrar mensaje de guardado solo si no venimos de restaurar desde "Iconos originales", para evitar mensajes confusos de guardado al restaurar los iconos originales que en realidad no es un guardado sino una restauración, y así el mensaje de guardado solo aparece cuando realmente se selecciona una imagen personalizada nueva o se restaura la última imagen personalizada guardada, pero no aparece al restaurar los iconos originales que es un caso especial que no es un guardado sino una restauración a un estado original predefinido
				if (estado_guardado) estado_guardado.textContent = mensaje_respuesta || "Guardado correctamente";
				window.respaldo_restaurar_imagenes_whatsapp = null;
				window.modo_originales_visual_whatsapp = false;
			}
		}

		// volver a iconos originales
		if (datos.accion === "restaurar_originales") {

			// sufijo para evitar cache
			const sufijo_sin_cache = `?v=${Date.now()}`;

			// rutas originales predefinidas (sin cache para asegurar que se vean los cambios al restaurar aunque el usuario haya personalizado varias veces antes de restaurar)
			const ruta_logotipo_original = (document.getElementById("ruta_original_logotipo_chat")?.value || "").trim();
			const ruta_redonda_original = (document.getElementById("ruta_original_imagen_redonda")?.value || "").trim();

			// guardar respaldo temporal del estado previo guardado
			window.respaldo_restaurar_imagenes_whatsapp = {
				ruta_logotipo: (document.getElementById("ruta_actual_logotipo_chat")?.value || "").trim(),
				ruta_redonda: (document.getElementById("ruta_actual_imagen_redonda")?.value || "").trim(),
				ruta_fondo: (document.getElementById("ruta_actual_fondo_ventana_chat")?.value || "").trim(),
				fondo_activa: parseInt(window.configuracion_whatsapp?.fondo_ventana_chat_imagen_activa ?? 0, 10),
				posicion_x: parseInt(window.configuracion_whatsapp?.fondo_ventana_chat_posicion_x ?? 50, 10),
				posicion_y: parseInt(window.configuracion_whatsapp?.fondo_ventana_chat_posicion_y ?? 50, 10),
				zoom: parseInt(window.configuracion_whatsapp?.fondo_ventana_chat_zoom ?? 100, 10)
			};

			// marcar que estamos viendo originales solo en preview
			window.modo_originales_visual_whatsapp = true;

			// preview originales
			if (imagen_boton && ruta_logotipo_original) imagen_boton.src = ruta_logotipo_original + sufijo_sin_cache;
			if (imagen_chat && ruta_redonda_original) imagen_chat.src = ruta_redonda_original + sufijo_sin_cache;

			// fondo blanco visual, sin tocar hidden guardados
			if (cuerpo_ventana_chat){
				// quitar imagen de fondo y volver al fondo normal
				cuerpo_ventana_chat.style.backgroundImage = "none";
				cuerpo_ventana_chat.style.backgroundRepeat = "";
				cuerpo_ventana_chat.style.backgroundPosition = "";
				cuerpo_ventana_chat.style.backgroundSize = "";
				cuerpo_ventana_chat.classList.remove("cuerpo_ventana_chat_con_imagen");
				cuerpo_ventana_chat.style.cursor = "";
			}

			// solo cambia config visual actual
			window.configuracion_whatsapp.fondo_ventana_chat_imagen = "";
			window.configuracion_whatsapp.fondo_ventana_chat_imagen_activa = 0;
			window.configuracion_whatsapp.fondo_ventana_chat_posicion_x = 50;
			window.configuracion_whatsapp.fondo_ventana_chat_posicion_y = 50;
			window.configuracion_whatsapp.fondo_ventana_chat_zoom = 100;
		}
	});

	// mensajes desde el iframe editor_color (actualiza variables css en vivo)
	window.addEventListener("message", (evento) => {

		// seguridad: solo aceptar mismo origen
		if (evento.origin !== window.location.origin) return;

		// datos del mensaje
		const datos = evento.data;

		// validar formato esperado
		if (!datos || datos.type !== "COLOR_TEMA_WHATSAPP") return;

		// campo y valor que llegan del editor
		const campo = (datos.campo || "").toString();

		// convertir valor a hexadecimal (si es rgb) o dejarlo como viene
		const valor = (datos.valor || "").toString();

		// si viene vacío, no hace nada
		if (!campo || !valor) return;

		// guardar en estado global
		window.estado_color_whatsapp[campo] = valor;

		// aplicar al preview mediante variables css
		aplicar_variable_css_desde_campo(campo, valor);

		// recalcular marco por si el bloque cambio visualmente
		requestAnimationFrame(() => {
			actualizar_marco_seleccion_whatsapp();
		});
	});

	// mensajes desde iframe editor_tamano (actualiza variables de tamaño en vivo)
	window.addEventListener("message", (evento) => {

		// seguridad: solo aceptar mismo origen
		if (evento.origin !== window.location.origin) return;

		// datos del mensaje
		const datos = evento.data || {};

		// validar tipo esperado
		if (datos.type !== "TAMANO_WHATSAPP") return;

		// campo y valor que llegan del editor
		const campo = (datos.campo || "").toString();

		// si el campo no es válido, no hace nada
		const origen = (datos.origen || "usuario").toString();

		// convertir valor a número entero, o usar 0 si no es un número válido
		let valor = parseInt(datos.valor, 10);

		// si el campo es el zoom del fondo, se procesa con lógica especial
		if (campo === "fondo_ventana_chat_zoom"){

			// limitar rango permitido
			valor = Math.max(40, Math.min(220, valor || 100));

			// guardar en la configuración global
			window.configuracion_whatsapp.fondo_ventana_chat_zoom = valor;

			// aplicar zoom real al fondo de la preview
			aplicar_zoom_fondo_ventana_chat();

			// si el cambio viene desde el usuario del editor tamaño, seleccionar visualmente el cuerpo del chat
			if (origen === "usuario"){
				sincronizando_desde_editor_tamano = true;
				seleccionar_bloque_desde_editor_tamano(campo);

				requestAnimationFrame(() => {
					sincronizando_desde_editor_tamano = false;
				});
			}

			// recalcular marco después del cambio visual
			requestAnimationFrame(() => {
				requestAnimationFrame(() => {
					actualizar_marco_seleccion_whatsapp();
				});
			});

			// como ya fue procesado, salir aquí
			return;
		}

		// clamp para tam_cerrar
		if (campo === "tam_cerrar"){

			// el tamaño del botón cerrar no puede ser menor a 16px ni mayor a 30px para evitar problemas de usabilidad
			valor = Math.max(16, Math.min(30, valor || 21));
		}

		// guardar y aplicar
		window.estado_tamano_whatsapp[campo] = valor;

		// aplicar al preview mediante variables css
		aplicar_variable_tamano_desde_campo(campo, valor);

		// si el cambio viene desde el usuario del editor tamaño, seleccionar visualmente el bloque correspondiente al campo que se está editando para mantener la sincronización entre el editor y el preview, y marcar que se está sincronizando para evitar loops de selección
		if (origen === "usuario"){
			// marcar que se está sincronizando desde el editor de tamaño para evitar loops de selección
			sincronizando_desde_editor_tamano = true;
			seleccionar_bloque_desde_editor_tamano(campo);

			// después de un frame, quitar la marca de sincronización para permitir que se puedan hacer otras selecciones normalmente
			requestAnimationFrame(() => {
				sincronizando_desde_editor_tamano = false;
			});
		}

		// recalcular marco despues del cambio de tamaño
		requestAnimationFrame(() => {
			// para asegurar que el marco se actualice después de que se hayan aplicado los cambios de tamaño y se hayan renderizado, se anida otro requestAnimationFrame dentro del primero, para dar tiempo a que el navegador procese los cambios visuales antes de calcular las nuevas posiciones y tamaños para el marco de selección.
			requestAnimationFrame(() => {
				actualizar_marco_seleccion_whatsapp();
			});
		});
	});

	// mensajes desde iframe (editor_texto) para ejecutar comandos sobre el elemento activo
	window.addEventListener("message", (evento) => {

		// seguridad: solo aceptar mismo origen
		if (evento.origin !== window.location.origin) return;

		// datos del mensaje
		const datos = evento.data;

		// validar formato esperado
		if (!datos || datos.type !== "COMANDO_EDITOR_TEXTO") return;

		// debug de recepción
		console.log("recibido del iframe:", datos.cmd, datos.value);

		// aplicar el comando al preview
		aplicar_comando_editor_texto(datos.cmd, datos.value);
	});

	// mensajes desde iframe editor_animacion (aplica animación en vivo)
	window.addEventListener("message", (evento) => {

		// seguridad: solo aceptar mismo origen
		if (evento.origin !== window.location.origin) return;

		// datos del mensaje
		const datos = evento.data;

		// validar tipo esperado
		if (!datos || datos.type !== "ANIMACION_BOTON_WHATSAPP") return;

		// tomar valor
		const animacion = (datos.valor || "ninguna").toString();

		// guardar en estado global
		window.estado_animacion_whatsapp.anim_boton = animacion;

		// aplicar animación al preview
		aplicar_animacion_boton(animacion);
	});

	// aplicar animación inicial desde config al cargar
	aplicar_animacion_boton(window.configuracion_whatsapp?.animacion_boton || "ninguna");

	// aplicar imagen de fondo inicial del chat desde la configuración cargada
	aplicar_fondo_ventana_chat_desde_configuracion();

	// guardar valor inicial en estado global
	window.estado_animacion_whatsapp.anim_boton = window.configuracion_whatsapp?.animacion_boton || "ninguna";

	// recalcular marco si cambia el tamaño de la ventana
	window.addEventListener("resize", () => {
		requestAnimationFrame(() => {
			actualizar_marco_seleccion_whatsapp();
		});
	});



/* -------------------------------------------------------------------------------------------------------------
   ------------------------------------------------ FIN whatsapp .JS -------------------------------------------
   ------------------------------------------------------------------------------------------------------------- */
