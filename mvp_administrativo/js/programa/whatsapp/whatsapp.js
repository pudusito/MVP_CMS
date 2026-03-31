
/* -------------------------------------------------------------------------------------------------------------
   ------------------------------------------------ INICIO whatsapp .JS ----------------------------------------
   ------------------------------------------------------------------------------------------------------------- */

// TITULO OBTENCIÓN DE DATOS

// esperar a que todo el contenido del html se cargue completamente
document.addEventListener("DOMContentLoaded", () => {

	// seleccionar el botón flotante que abre/cierra la ventana principal
	const btnWhatsapp = document.getElementById("abrir_whatsapp");

	// seleccionar la ventana principal del chat
	const ventana = document.getElementById("ventana_whatsapp");

	// seleccionar el botón para cerrar la ventana principal
	const cerrarBtn = document.getElementById("cerrar_whatsapp");

	// seleccionar el enlace que abrirá el chat real (href lo asigna el js)
	const abrirChat = document.getElementById("abrir_chat");

	// seleccionar el contenido del mensaje que se enviará (texto de la burbuja)
	const mensajeInput = document.getElementById("mensaje_whatsapp");

	// seleccionar la burbuja del mensaje (para alternar bot/usuario)
	const burbujaChat = document.getElementById("burbuja_chat");

	// seleccionar el contenedor del texto flotante (FULLBODY u otro)
	const textoBoton = document.getElementById("texto_boton_flotante");

	// seleccionar el cuerpo de la ventana del chat
	const cuerpoVentanaChat = document.getElementById("cuerpo_ventana_chat");

// TITULO LOGOS (FALLBACKS)

	// Sin código

// TITULO VALORES POR DEFECTO

	// definir color del QR por defecto (negro)
	let colorQrReal = "#000000";

	// intentar leer el color del QR desde CSS
	try {

		// lee el valor de la variable css y elimina espacios
		const cssQr = getComputedStyle(document.documentElement)
			.getPropertyValue("--color-qr")
			.trim();

		// si se encontró un valor en css, se usa
		if (cssQr) colorQrReal = cssQr;

	} catch (_) {

		// si falla por cualquier razón, se mantiene negro
		colorQrReal = "#000000";
	}

// TITULO VARIABLES CSS (CONFIG DESDE BD)

	// obtener configuración global enviada desde PHP (window.WHATSAPP_CONFIG)
	const config = window.WHATSAPP_CONFIG || {};

	// obtener teléfono y dejar solo números (normaliza: quita +, espacios, guiones, etc.)
	let telefono = (config.telefono || "").replace(/\D/g, "");

	// si hay mensaje inicial desde la BD/config, se carga en el mensaje visible
	if (config.mensaje && mensajeInput) {

		// asigna el mensaje inicial al contenido del elemento
		mensajeInput.textContent = config.mensaje;
	}

// TITULO INTERFAZ VISUAL WHATSAPP

	// función que aplica la animación inicial del botón según la configuración
	function aplicarAnimacionInicial() {

		// si no existe el botón, no hace nada
		if (!btnWhatsapp) return;

		// limpia clases de animación antes de aplicar una nueva
		btnWhatsapp.classList.remove("wa_anim_latido", "wa_anim_rebote", "wa_anim_shake");

		// obtiene el valor de animación desde config y lo deja como texto limpio
		const v = (config.anim_boton || "").toString().trim();

		// si la animación es "latido" se aplica su clase
		if (v === "latido") btnWhatsapp.classList.add("wa_anim_latido");

		// si la animación es "rebote" se aplica su clase
		if (v === "rebote") btnWhatsapp.classList.add("wa_anim_rebote");

		// si la animación es "shake" se aplica su clase
		if (v === "shake") btnWhatsapp.classList.add("wa_anim_shake");
	}

	// ejecutar la animación inicial apenas carga el módulo
	aplicarAnimacionInicial();

// TITULO VENTANA QR

	// seleccionar la ventana flotante del QR
	const ventanaQr = document.getElementById("ventana_codigo_qr");

	// seleccionar la imagen del QR (donde se carga la url del QR)
	const qrImg = document.getElementById("imagen_codigo_qr_vista_previa");

	// seleccionar el texto del QR si existe (si no existe, no pasa nada)
	const qrTxt = document.getElementById("qr_hover_texto");

	// variable para guardar el timeout de cierre del QR (evita parpadeos)
	let qrTimeout = null;

	// función que recalcula el enlace wa.me y regenera el QR
	function actualizar() {

		// si no hay teléfono o no existe el enlace, no se puede actualizar
		if (!telefono || !abrirChat) return;

		// obtener el mensaje desde el contenido del span (si no existe, queda vacío)
		const mensaje = mensajeInput?.textContent || "";

		// construir la url final de WhatsApp con mensaje codificado
		const url = `https://wa.me/${telefono}?text=${encodeURIComponent(mensaje)}`;

		// asignar la url al href del botón "Abrir chat"
		abrirChat.href = url;

		// si existe la imagen del QR, se genera la url del servicio externo
		if (qrImg) {

			// limpiar el color quitando el # para que lo acepte la api
			const colorQrLimpio = (colorQrReal || "#000000").replace("#", "");

			// armar la url del generador de QR con tamaño, color, fondo y data
			qrImg.src =
				`https://api.qrserver.com/v1/create-qr-code/` +
				`?size=260x260` +
				`&color=${colorQrLimpio}` +
				`&bgcolor=ffffff` +
				`&data=${encodeURIComponent(url)}`;
		}

		// si existe el texto del QR, se escribe una instrucción
		if (qrTxt) qrTxt.textContent = "Escanea para abrir el chat";
	}

	// al pasar el mouse por encima del botón "Abrir chat" se muestra el QR
	abrirChat?.addEventListener("mouseenter", () => {

		// cancelar cualquier cierre pendiente del QR
		clearTimeout(qrTimeout);

		// actualizar enlace y QR antes de mostrarlo
		actualizar();

		// mostrar la ventana QR
		ventanaQr?.classList.add("visible");
	});

	// al salir el mouse del botón "Abrir chat" se programa cierre del QR con pequeño delay
	abrirChat?.addEventListener("mouseleave", () => {

		// programar cierre para evitar parpadeos
		qrTimeout = setTimeout(() => ventanaQr?.classList.remove("visible"), 150);
	});

	// si el mouse entra al QR, se cancela el cierre para que no desaparezca
	ventanaQr?.addEventListener("mouseenter", () => clearTimeout(qrTimeout));

	// si el mouse sale del QR, se vuelve a programar el cierre
	ventanaQr?.addEventListener("mouseleave", () => {

		// programar cierre con delay
		qrTimeout = setTimeout(() => ventanaQr?.classList.remove("visible"), 150);
	});

// TITULO VENTANA PRINCIPAL DEL CHAT

	// función que aplica la imagen de fondo del cuerpo del chat según la configuración
	function aplicarFondoVentanaChat() {

		// si no existe el cuerpo del chat, no hace nada
		if (!cuerpoVentanaChat) return;

		// obtener ruta, estado activo, posición y zoom desde la configuración global
		const fondoImagen = (config.fondo_ventana_chat_imagen || "").toString().trim();
		const fondoActivo = parseInt(config.fondo_ventana_chat_imagen_activa ?? 0, 10) === 1;
		const posicionX = parseInt(config.fondo_ventana_chat_posicion_x ?? 50, 10);
		const posicionY = parseInt(config.fondo_ventana_chat_posicion_y ?? 50, 10);
		const zoom = parseInt(config.fondo_ventana_chat_zoom ?? 100, 10);

		// actualizar variables css para posición y zoom
		document.documentElement.style.setProperty("--whatsapp_fondo_ventana_chat_posicion_x", `${posicionX}%`);
		document.documentElement.style.setProperty("--whatsapp_fondo_ventana_chat_posicion_y", `${posicionY}%`);
		document.documentElement.style.setProperty("--whatsapp_fondo_ventana_chat_zoom", `${zoom}%`);

		// si hay imagen y está activa, aplicarla como fondo
		if (fondoActivo && fondoImagen !== "") {
			cuerpoVentanaChat.style.backgroundImage = `url("${fondoImagen}")`;
			cuerpoVentanaChat.style.backgroundRepeat = "no-repeat";
			cuerpoVentanaChat.style.backgroundPosition = `${posicionX}% ${posicionY}%`;
			cuerpoVentanaChat.style.backgroundSize = `${zoom}%`;
		}else{
			// si no hay imagen activa, limpiar fondo visual
			cuerpoVentanaChat.style.backgroundImage = "";
			cuerpoVentanaChat.style.backgroundRepeat = "";
			cuerpoVentanaChat.style.backgroundPosition = "";
			cuerpoVentanaChat.style.backgroundSize = "";
		}
	}

	// aplicar fondo de la ventana del chat al cargar el módulo
	aplicarFondoVentanaChat();

	// al hacer clic en el botón flotante, alterna la visibilidad de la ventana principal
	btnWhatsapp?.addEventListener("click", () => {

		// agrega o quita la clase visible
		ventana?.classList.toggle("visible");
	});

	// al hacer clic en cerrar, se cierra la ventana principal y también la del QR
	cerrarBtn?.addEventListener("click", () => {

		// ocultar ventana principal
		ventana?.classList.remove("visible");

		// ocultar ventana QR
		ventanaQr?.classList.remove("visible");
	});

	// al cambiar el contenido del mensaje, se vuelve a generar el link y el QR
	mensajeInput?.addEventListener("input", actualizar);

// TITULO CONFIGURACION PARA JAVASCRIPT

	// escuchar mensajes entrantes desde otro contexto (ej: editor/panel)
	window.addEventListener("message", (event) => {

		// si no viene data, no hace nada
		if (!event.data) return;

		// si es un mensaje para previsualizar whatsapp (telefono/mensaje/titulo/color)
		if (event.data.tipo === "preview_whatsapp") {

			// si viene teléfono, lo normaliza y reemplaza el actual
			if (event.data.telefono) {
				telefono = event.data.telefono.replace(/\D/g, "");
			}

			// si viene mensaje y existe el elemento, se reemplaza el texto visible
			if (event.data.mensaje && mensajeInput) {
				mensajeInput.textContent = event.data.mensaje;
			}

			// si existe burbuja, se alterna entre estilo de bot o usuario
			if (burbujaChat) {

				// eliminar clases actuales de rol
				burbujaChat.classList.remove("bot", "usuario");

				// aplicar rol según si es usuario o bot
				burbujaChat.classList.add(event.data.esUsuario ? "usuario" : "bot");
			}

			// si viene título, se cambia el texto del encabezado
			if (event.data.titulo) {

				// seleccionar el título del chat
				const tituloChat = document.getElementById("titulo_chat");

				// si existe, se asigna el texto
				if (tituloChat) tituloChat.textContent = event.data.titulo;
			}

			// si viene color principal, se actualiza la variable css del módulo
			if (event.data.color) {

				// setear variable css en :root
				document.documentElement.style.setProperty("--whatsapp-color", event.data.color);
			}

			// recalcular enlace y QR con los nuevos valores
			actualizar();
		}

		// si es un mensaje con extras (colores y assets)
		if (event.data.tipo === "extras_whatsapp") {

			// si viene color de fondo de ventana, se setea la variable css
			if (event.data.colorFondoVentana) {
				document.documentElement.style.setProperty("--fondo-ventana", event.data.colorFondoVentana);
			}

			// si viene color de burbuja, se setea la variable css
			if (event.data.colorBurbuja) {
				document.documentElement.style.setProperty("--fondo-burbuja", event.data.colorBurbuja);
			}

			// si viene color del botón, se setea la variable css
			if (event.data.colorBotonChat) {
				document.documentElement.style.setProperty("--color-boton-chat", event.data.colorBotonChat);
			}

			// si viene texto del botón flotante y existe el span, se cambia su texto
			if (event.data.textoBoton && textoBoton) {
				textoBoton.textContent = event.data.textoBoton;
			}

			// si viene logo, se reemplaza la imagen del encabezado (logo_chat)
			if (event.data.logo) {

				// seleccionar el logo del chat
				const logo = document.getElementById("logotipo_chat");

				// si existe, se cambia el src
				if (logo) logo.src = event.data.logo;
			}
		}
	});

// TITULO ARCHIVO JAVASCRIPT

	// ejecutar actualización inicial para dejar href y qr listos desde el inicio
	actualizar();
});

/* -------------------------------------------------------------------------------------------------------------
   -------------------------------------------------- FIN whatsapp .JS -----------------------------------------
   ------------------------------------------------------------------------------------------------------------- */
