
/* --------------------------------------------------------------------------------------------------------------
    ------------------------------------------------ INICIO editor_color .JS ------------------------------------
    ------------------------------------------------------------------------------------------------------------- */

// TITULO BODY

	// Sin código

// TITULO FONDO COLOR

	// Sin código

// TITULO EDITOR COLOR

	// Sin código

// TITULO BOTON MODAL

	// seleccionar el botón que abre el modal por su id
	const boton_abrir_modal_color = document.getElementById('boton_abrir_modal_color');

	// seleccionar el contenedor del modal por su id
	const modal_selector_color_whatsapp = document.getElementById('modal_selector_color_whatsapp');

	// seleccionar el contenido interno del modal (para animación vibrar)
	const contenido_modal_selector_color = document.querySelector('.modal-contenido');

	// seleccionar el botón de cerrar (x) del modal
	const boton_cerrar_modal_color = document.getElementById('boton_cerrar_modal_color');

	// seleccionar el botón cancelar del modal
	const boton_cancelar_color = document.getElementById('boton_cancelar_color');

	// al hacer clic en abrir modal, mostrar el modal
	boton_abrir_modal_color?.addEventListener('click', () => {

		// mostrar modal en modo flex
		if (modal_selector_color_whatsapp) modal_selector_color_whatsapp.style.display = 'flex';
	});

	// al hacer clic en la X, ocultar el modal
	boton_cerrar_modal_color?.addEventListener('click', () => {

		// ocultar modal
		if (modal_selector_color_whatsapp) modal_selector_color_whatsapp.style.display = 'none';
	});

	// al hacer clic en cancelar, ocultar el modal
	boton_cancelar_color?.addEventListener('click', () => {

		// ocultar modal
		if (modal_selector_color_whatsapp) modal_selector_color_whatsapp.style.display = 'none';
	});

	// al hacer clic fuera del contenido (en el fondo oscuro), vibrar como feedback visual
	modal_selector_color_whatsapp?.addEventListener('click', (evento) => {

		// si el clic fue en el fondo del modal y no en el contenido
		if (evento.target === modal_selector_color_whatsapp) {

			// agregar clase de vibración
			contenido_modal_selector_color?.classList.add('vibrar');

			// remover la clase después de 300ms
			setTimeout(() => contenido_modal_selector_color?.classList.remove('vibrar'), 300);
		}
	});

// TITULO SELECTOR MODO COLOR

	// lista de campos seleccionados desde el preview (padre)
	window.campos_multiples_color_whatsapp = window.campos_multiples_color_whatsapp || [];

// TITULO CONTENEDOR TABLA DE COLORES

	// función convertir_rgb_string_a_hexadecimal: convierte "rgb(r,g,b)" a "#RRGGBB"
	function convertir_rgb_string_a_hexadecimal(color_rgb) {

		// extraer r,g,b desde el string rgb(...)
		const coincidencia = (color_rgb || "").match(/rgba?\((\d+),\s*(\d+),\s*(\d+)/i);

		// si no calza el formato, retorna null
		if (!coincidencia) return null;

		// convertir valores a enteros
		const rojo = parseInt(coincidencia[1], 10);
		const verde = parseInt(coincidencia[2], 10);
		const azul = parseInt(coincidencia[3], 10);

		// convertir r,g,b a hexadecimal con padding y en mayúsculas
		return "#" + [rojo, verde, azul].map(numero => numero.toString(16).padStart(2,"0")).join("").toUpperCase();
	}

	// función normalizar_color_a_hexadecimal: asegura que el color quede en formato #RRGGBB si es posible
	function normalizar_color_a_hexadecimal(color) {

		// si ya viene como #RRGGBB, lo deja listo en mayúsculas
		if (/^#([A-Fa-f0-9]{6})$/.test(color)) return color.toUpperCase();

		// si viene como rgb(...), convertirlo a hex
		const hexadecimal = convertir_rgb_string_a_hexadecimal(color);

		// si se pudo convertir, devolver hex
		if (hexadecimal) return hexadecimal;

		// fallback por si llega algo raro
		return color;
	}

	// función enviar_color_al_padre: manda el color seleccionado al iframe padre (preview)
	function enviar_color_al_padre(campo, valor_hexadecimal) {

		try {

			// enviar postMessage al padre con el campo y el color en hex
			window.parent.postMessage({
				type: "COLOR_TEMA_WHATSAPP",
				campo: campo,
				valor: valor_hexadecimal
			}, window.location.origin);

		} catch (error) {

			// si falla el envío, avisar por consola
			console.warn("No se pudo enviar color al padre:", error);
		}
	}

	// función seleccionar_color_desde_celda: toma el color desde una celda y lo aplica
	function seleccionar_color_desde_celda(celda) {

		// obtener color desde data-color o desde backgroundColor del estilo
		let color = celda.getAttribute("data-color") || celda.style.backgroundColor;

		// si no hay color o es transparente, no hace nada
		if (!color || color === 'transparent') return;

		// normalizar el color a formato hex
		const hexadecimal = normalizar_color_a_hexadecimal(color);

		// pintar la casilla final de "color seleccionado"
		const casilla_color_seleccionado = document.querySelector(".color_seleccionado");

		// aplicar color a la casilla de color seleccionado
		if (casilla_color_seleccionado) casilla_color_seleccionado.style.backgroundColor = hexadecimal;

		// si hay multi selección desde el preview, aplicar a TODOS los campos seleccionados
		const campos_multiples = Array.isArray(window.campos_multiples_color_whatsapp) ? window.campos_multiples_color_whatsapp : [];

		// si hay campos múltiples, enviar el mismo color a cada uno
		if (campos_multiples.length > 0) {

			// mandar el mismo color a cada campo
			campos_multiples.forEach((campo) => {
				enviar_color_al_padre(campo, hexadecimal);
			});

			// guardar color seleccionado
			color_seleccionado_actual = hexadecimal.toUpperCase();

			return;
		}

		// si NO hay multi, usar el campo del selector de modo
		const campo = document.getElementById("selector_modo_color_whatsapp")?.value || "color";

		// enviar al padre para aplicar en el preview
		enviar_color_al_padre(campo, hexadecimal);

		// guardar color seleccionado
		color_seleccionado_actual = hexadecimal.toUpperCase();
	}

	// exponer la función en window porque tu HTML usa onclick
	window.seleccionar_color_desde_celda = seleccionar_color_desde_celda;

// TITULO AREA DE VISTA PREVIA

	// seleccionar elementos del canvas y controles del modal
	const canvas_selector_color_whatsapp = document.getElementById("canvas_selector_color_whatsapp");

	// obtener contexto 2D del canvas
	const contexto_canvas_selector_color = canvas_selector_color_whatsapp?.getContext("2d");

	// seleccionar elemento de preview del color
	const vista_previa_color_whatsapp = document.getElementById("vista_previa_color_whatsapp");

	// seleccionar slider de value (brillo)
	const slider_valor_color_whatsapp = document.getElementById("slider_valor_color_whatsapp");

	// seleccionar input HEX
	const campo_valor_hexadecimal_color = document.getElementById("campo_valor_hexadecimal_color");

	// variables internas del picker, matiz (0..360)
	let tono_color = 0,
	
		// saturación (0..100)
		saturacion_color = 100,

		// valor/brillo (0..100)
		valor_color = 100;

	// string del color elegido en hex
	let color_seleccionado_actual = "";

	// convierte hsv a rgb (0-360, 0-100, 0-100) -> [r,g,b]
	function convertir_hsv_a_rgb(tono, saturacion, valor) {

		// normalizar s y v a 0..1
		saturacion /= 100;
		valor /= 100;

		// calcular componente c
		let componente_c = valor * saturacion;

		// calcular componente x
		let componente_x = componente_c * (1 - Math.abs((tono / 60) % 2 - 1));

		// calcular componente m
		let componente_m = valor - componente_c;

		// determinar el tramo de h para calcular r,g,b
		let [rojo, verde, azul] =
			tono < 60  ? [componente_c, componente_x, 0] :
			tono < 120 ? [componente_x, componente_c, 0] :
			tono < 180 ? [0, componente_c, componente_x] :
			tono < 240 ? [0, componente_x, componente_c] :
			tono < 300 ? [componente_x, 0, componente_c] : [componente_c, 0, componente_x];

		// devolver rgb en 0..255
		return [
			Math.round((rojo + componente_m) * 255),
			Math.round((verde + componente_m) * 255),
			Math.round((azul + componente_m) * 255)
		];
	}

	// convierte rgb a hex #RRGGBB
	function convertir_rgb_a_hexadecimal(rojo, verde, azul) {

		// construir string hex en formato #RRGGBB y en mayúsculas
		return `#${((1 << 24) | (rojo << 16) | (verde << 8) | azul).toString(16).slice(1).toUpperCase()}`;
	}

	// convierte hex #RRGGBB a [r,g,b]
	function convertir_hexadecimal_a_rgb(hexadecimal) {
		// convertir #RRGGBB a entero
		let numero_entero = parseInt(hexadecimal.slice(1), 16);
		// extraer r,g,b mediante bit shifting
		return [(numero_entero >> 16) & 255, (numero_entero >> 8) & 255, numero_entero & 255];
	}

	// convierte rgb a hsv para sincronizar inputs
	function convertir_rgb_a_hsv(rojo, verde, azul) {

		// normalizar rgb a 0..1
		rojo /= 255;
		verde /= 255;
		azul /= 255;

		// obtener máximos y mínimos
		let maximo = Math.max(rojo, verde, azul),
			minimo = Math.min(rojo, verde, azul);

		// valor hsv
		let tono, saturacion, valor = maximo;

		// diferencia entre max y min
		let diferencia = maximo - minimo;

		// saturación
		saturacion = maximo === 0 ? 0 : diferencia / maximo;

		// matiz
		if (maximo === minimo) {
			// si todos son iguales, hue = 0
			tono = 0;
		} else {
			// calcular hue según cuál canal es el máximo
			tono = maximo === rojo ? (verde - azul) / diferencia + (verde < azul ? 6 : 0)
				: maximo === verde ? (azul - rojo) / diferencia + 2
				: (rojo - verde) / diferencia + 4;
			// convertir a grados
			tono *= 60;
		}

		// devolver h(0..360) s(0..100) v(0..100)
		return [tono, saturacion * 100, valor * 100];
	}

	// dibuja el espectro en el canvas (hue horizontal + saturación vertical)
	function dibujar_espectro_color() {

		// si no hay contexto o canvas, no dibujar
		if (!contexto_canvas_selector_color || !canvas_selector_color_whatsapp) return;

		// gradiente de hue horizontal
		let gradiente_tono = contexto_canvas_selector_color.createLinearGradient(0, 0, canvas_selector_color_whatsapp.width, 0);

		// recorrer los puntos clave de 0..360 cada 60 grados
		for (let indice = 0; indice <= 360; indice += 60) {

			// agregar cada color al gradiente
			gradiente_tono.addColorStop(indice / 360, `hsl(${indice}, 100%, 50%)`);
		}

		// aplicar gradiente al fill
		contexto_canvas_selector_color.fillStyle = gradiente_tono;

		// pintar rectángulo del canvas completo
		contexto_canvas_selector_color.fillRect(0, 0, canvas_selector_color_whatsapp.width, canvas_selector_color_whatsapp.height);

		// capa blanca vertical para simular saturación
		let gradiente_saturacion = contexto_canvas_selector_color.createLinearGradient(0, 0, 0, canvas_selector_color_whatsapp.height);

		// arriba transparente
		gradiente_saturacion.addColorStop(0, "rgba(255,255,255,0)");

		// abajo blanco
		gradiente_saturacion.addColorStop(1, "rgba(255,255,255,1)");

		// aplicar gradiente de saturación
		contexto_canvas_selector_color.fillStyle = gradiente_saturacion;

		// pintar capa encima
		contexto_canvas_selector_color.fillRect(0, 0, canvas_selector_color_whatsapp.width, canvas_selector_color_whatsapp.height);
	}

	// actualiza el color seleccionado y sincroniza preview + input hex
	function actualizar_color_seleccionado() {

		// tomar value desde el slider (0..100)
		valor_color = parseInt(slider_valor_color_whatsapp?.value || "100", 10);

		// convertir hsv actual a rgb
		let [rojo, verde, azul] = convertir_hsv_a_rgb(tono_color, saturacion_color, valor_color);

		// convertir rgb a hex
		let hexadecimal = convertir_rgb_a_hexadecimal(rojo, verde, azul);

		// guardar color actual
		color_seleccionado_actual = hexadecimal;

		// actualizar preview del color
		if (vista_previa_color_whatsapp) vista_previa_color_whatsapp.style.background = hexadecimal;

		// actualizar input hex
		if (campo_valor_hexadecimal_color) campo_valor_hexadecimal_color.value = hexadecimal;
	}

	// detecta coordenadas del click en canvas y toma el color REAL del píxel
	function tomar_color_desde_canvas(evento) {

		// si no existe canvas o contexto, termina
		if (!canvas_selector_color_whatsapp || !contexto_canvas_selector_color) return;

		// obtener tamaño visual real del canvas
		const rectangulo_canvas = canvas_selector_color_whatsapp.getBoundingClientRect();

		// coordenadas del click dentro del canvas visual
		let coordenada_x_visual = evento.clientX - rectangulo_canvas.left;
		let coordenada_y_visual = evento.clientY - rectangulo_canvas.top;

		// limitar coordenadas dentro del área visible
		coordenada_x_visual = Math.max(0, Math.min(coordenada_x_visual, rectangulo_canvas.width - 1));
		coordenada_y_visual = Math.max(0, Math.min(coordenada_y_visual, rectangulo_canvas.height - 1));

		// convertir coordenadas visuales a coordenadas internas reales del canvas
		const coordenada_x_real = Math.floor((coordenada_x_visual / rectangulo_canvas.width) * canvas_selector_color_whatsapp.width);
		const coordenada_y_real = Math.floor((coordenada_y_visual / rectangulo_canvas.height) * canvas_selector_color_whatsapp.height);

		// leer el color exacto del píxel clickeado
		const pixel = contexto_canvas_selector_color.getImageData(coordenada_x_real, coordenada_y_real, 1, 1).data;

		const rojo = pixel[0];
		const verde = pixel[1];
		const azul = pixel[2];

		// convertir ese color a hexadecimal
		const hexadecimal_canvas = convertir_rgb_a_hexadecimal(rojo, verde, azul);

		// convertir rgb a hsv para mantener sincronizado el sistema interno
		let [tono, saturacion, valor] = convertir_rgb_a_hsv(rojo, verde, azul);

		// guardar valores internos
		tono_color = tono;
		saturacion_color = saturacion;

		// mantener el slider sincronizado con el valor real leído
		valor_color = Math.round(valor);

		// actualizar slider visual
		if (slider_valor_color_whatsapp) {
			slider_valor_color_whatsapp.value = valor_color;
		}

		// guardar color actual
		color_seleccionado_actual = hexadecimal_canvas.toUpperCase();

		// actualizar preview
		if (vista_previa_color_whatsapp) {
			vista_previa_color_whatsapp.style.background = color_seleccionado_actual;
		}

		// actualizar input hex
		if (campo_valor_hexadecimal_color) {
			campo_valor_hexadecimal_color.value = color_seleccionado_actual;
		}
	}

	// al hacer click en el canvas, elegir color
	canvas_selector_color_whatsapp?.addEventListener("click", tomar_color_desde_canvas);

	// al mover slider value, actualizar color
	slider_valor_color_whatsapp?.addEventListener("input", actualizar_color_seleccionado);

	// cuando el usuario escribe en el input hex, sincronizar hsv
	campo_valor_hexadecimal_color?.addEventListener("input", () => {

		// leer valor hex escrito
		const hexadecimal = (campo_valor_hexadecimal_color.value || "").trim();

		// validar formato #RRGGBB
		if (!/^#([A-Fa-f0-9]{6})$/.test(hexadecimal)) return;

		// convertir a rgb
		let [rojo, verde, azul] = convertir_hexadecimal_a_rgb(hexadecimal);
		
		// convertir a hsv
		let [tono, saturacion, valor] = convertir_rgb_a_hsv(rojo, verde, azul);

		// actualizar variables internas
		tono_color = tono;
		saturacion_color = saturacion;
		valor_color = valor;

		// sincronizar slider
		if (slider_valor_color_whatsapp) slider_valor_color_whatsapp.value = Math.round(valor);

		// guardar color seleccionado en mayúsculas
		color_seleccionado_actual = hexadecimal.toUpperCase();

		// actualizar preview visual
		if (vista_previa_color_whatsapp) vista_previa_color_whatsapp.style.background = color_seleccionado_actual;
	});

	window.addEventListener("message", (evento) => {

		// seguridad: solo mismo origen
		if (evento.origin !== window.location.origin) return;

		// datos recibidos
		const datos = evento.data || {};

		// si el mensaje es para seleccionar un campo específico
		if (datos.type === "SELECCION_BLOQUE_WHATSAPP") {

			// SELECT real del editor_color
			const selector_modo = document.getElementById("selector_modo_color_whatsapp");

			// si viene un campo, lo seteamos
			if (selector_modo && datos.campo) {

				// setear select del modal al campo que viene del preview
				selector_modo.value = datos.campo;

				// disparar evento change para que el modal se actualice al campo correcto
				selector_modo.dispatchEvent(new Event("change", { bubbles: true }));
			}

			// al seleccionar 1 solo, limpiamos multi
			window.campos_multiples_color_whatsapp = [];

			return;
		}

		// si el mensaje es para seleccionar múltiples campos
		if (datos.type === "SELECCION_MULTIPLE_BLOQUES_WHATSAPP") {

			// normalizar lista
			const campos = Array.isArray(datos.campos) ? datos.campos.filter(Boolean) : [];

			// guardar multi-campos
			window.campos_multiples_color_whatsapp = campos;

			// obtener controles reales del editor
			const selector_modo = document.getElementById("selector_modo_color_whatsapp");
			const campo_hex = document.getElementById("campo_valor_hexadecimal_color");
			const vista_previa = document.getElementById("vista_previa_color_whatsapp");

			// si hay al menos 1, setear el select al primero
			if (selector_modo && campos.length > 0) {

				// setear select del modal al primer campo de la lista
				selector_modo.value = campos[0];

				// disparar evento change para que el modal se actualice al campo correcto
				selector_modo.dispatchEvent(new Event("change", { bubbles: true }));
			}

			// si ya no hay campos múltiples, limpiar solo el estado múltiple visual
			if (campos.length === 0) {

				// limpiar select del modal (opción vacía)
				if (campo_hex) campo_hex.value = "";

				// limpiar preview a transparente (o color por defecto)
				if (vista_previa) vista_previa.style.background = "transparent";

				// limpiar color seleccionado actual
				color_seleccionado_actual = "";
			}

			return;
		}

		// si el mensaje no es de sincronización de selección, ignorar
		if (datos.type !== "SINCRONIZAR_SELECCION_WHATSAPP") return;

		// al entrar a una selección simple sincronizada, limpiar multi-selección previa
		window.campos_multiples_color_whatsapp = [];

		// si no hay id seleccionado, no forzar nada
		if (!datos.id) return;

		// SELECT real del editor_color
		const selector_modo = document.getElementById("selector_modo_color_whatsapp");

		// INPUT real del hex
		const campo_hex = document.getElementById("campo_valor_hexadecimal_color");

		// PREVIEW real del color
		const vista_previa = document.getElementById("vista_previa_color_whatsapp");

		// si viene un campo a seleccionar, lo seteamos
		if (selector_modo && datos.campo_color) {

			// setear select del modal al campo que viene del preview
			selector_modo.value = datos.campo_color;
			selector_modo.dispatchEvent(new Event("change", { bubbles: true }));
		}

		// si viene un color hex, reflejarlo en el modal
		if (datos.color_hexadecimal) {

			// setear input hex del modal
			if (campo_hex) campo_hex.value = datos.color_hexadecimal;

			// setear preview del modal
			if (vista_previa) vista_previa.style.background = datos.color_hexadecimal;

			// guardar el color seleccionado para que al apretar "Aceptar" lo use
			color_seleccionado_actual = datos.color_hexadecimal.toUpperCase();
		}
	});

// TITULO CONTENEDOR MODAL

	// función agregar_color_personalizado: se ejecuta al presionar "Aceptar" del modal
	function agregar_color_personalizado() {

		// si no hay color seleccionado, avisar y terminar
		if (!color_seleccionado_actual) {
			alert("Por favor, selecciona un color primero.");
			return;
		}

		// normalizar a hex seguro
		const hexadecimal = normalizar_color_a_hexadecimal(color_seleccionado_actual);

		// si hay multi selección desde el preview, aplicar a TODOS
		const campos_multiples = Array.isArray(window.campos_multiples_color_whatsapp) ? window.campos_multiples_color_whatsapp : [];

		// si hay campos múltiples, enviar el mismo color a cada uno
		if (campos_multiples.length > 0) {

			// mandar el mismo color a cada campo
			campos_multiples.forEach((campo) => {
				enviar_color_al_padre(campo, hexadecimal);
			});

			// cerrar el modal
			if (modal_selector_color_whatsapp) modal_selector_color_whatsapp.style.display = "none";
			return;
		}

		// si NO hay multi, aplicar al campo elegido
		const campo = document.getElementById("selector_modo_color_whatsapp")?.value || "color";

		// enviar al padre para aplicar al preview
		enviar_color_al_padre(campo, hexadecimal);

		// cerrar el modal
		if (modal_selector_color_whatsapp) modal_selector_color_whatsapp.style.display = "none";
	}

	// exponer función en window porque el HTML usa onclick
	window.agregar_color_personalizado = agregar_color_personalizado;

// TITULO CARGA DE JAVASCRIPT

	// dibujar espectro al cargar
	dibujar_espectro_color();

	// setear color inicial al cargar
	actualizar_color_seleccionado();

/*  -------------------------------------------------------------------------------------------------------------
    ------------------------------------------------ FIN editor_color .JS ---------------------------------------
    ------------------------------------------------------------------------------------------------------------- */
