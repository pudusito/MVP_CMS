
/* -------------------------------------------------------------------------------------------------------------
   ------------------------------------------------ INICIO editor_texto .JS ------------------------------------
   ------------------------------------------------------------------------------------------------------------- */

// TITULO BODY

	// Sin código

// TITULO CONTENEDOR PRINCIPAL EDITOR DE TEXTO

	// Sin código

// TITULO ENCABEZADO DEL EDITOR

	// Sin código

// TITULO HERRAMIENTAS DE TIPOGRAFÍA

	// esperar a que todo el contenido del html se cargue completamente
	document.addEventListener("DOMContentLoaded", function(){

		// seleccionar el selector de tipo de fuente por su id
		const selector_familia_fuente = document.getElementById("selector_familia_fuente_whatsapp");

		// verificar si el selector existe
		if (selector_familia_fuente){
			// detectar cuando se cambie la fuente
			selector_familia_fuente.addEventListener("change", () => {
				// enviar el cambio de fuente al padre (preview)
				enviar_al_padre("fontFamily", selector_familia_fuente.value);
			});
		}

		// seleccionar el input de tamaño de texto por su id
		const campo_tamano_fuente = document.getElementById("campo_tamano_fuente_whatsapp");

		// verificar si el input existe
		if (campo_tamano_fuente){

			// detectar cuando se cambie el número del tamaño
			campo_tamano_fuente.addEventListener("input", () => {

				// enviar el cambio de tamaño al padre (preview)
				enviar_al_padre("fontSize", campo_tamano_fuente.value);

				// actualizar etiqueta visual con el valor actual
				const etiqueta_tamano_fuente = document.getElementById("etiqueta_tamano_fuente_whatsapp");

				// si el campo de tamaño existe, actualizar su etiqueta al lado para mostrar el número actual (o 14 si está vacío)
				if (etiqueta_tamano_fuente) etiqueta_tamano_fuente.textContent = campo_tamano_fuente.value || "14";
			});
		}

		// seleccionar el selector de transformar texto por su id
		const selector_transformacion_texto = document.getElementById("selector_transformacion_texto_whatsapp");

		// verificar si el selector existe
		if (selector_transformacion_texto){

			// detectar cuando se cambie la opción (normal/mayus/minus/capitalize)
			selector_transformacion_texto.addEventListener("change", () => {
				
				// enviar el cambio de transformación al padre (preview)
				enviar_al_padre("textTransform", selector_transformacion_texto.value);
			});
		}

		// TITULO ACCIONES DE CONTENIDO

		// asignar evento al botón de hipervínculo para pedir una url y enviarla al padre
		asignar_evento_boton("boton_hipervinculo_whatsapp", () => {

			// abrir prompt para pedir url al usuario
			let direccion_hipervinculo = prompt("Ingrese la URL del hipervínculo:", "https://");

			// si el usuario canceló, termina
			if (direccion_hipervinculo === null) return;

			// limpiar url
			direccion_hipervinculo = (direccion_hipervinculo || "").trim();

			// si quedó vacía, termina
			if (!direccion_hipervinculo) return;

			// si no tiene http o https, se lo agrega por defecto
			if (!/^https?:\/\//i.test(direccion_hipervinculo)) direccion_hipervinculo = "https://" + direccion_hipervinculo;

			// enviar la url al padre (preview) para aplicar el hipervínculo
			enviar_al_padre("hyperlink", direccion_hipervinculo);
		});

		// asignar evento al botón negrita
		asignar_evento_boton("boton_negrita_whatsapp", () => enviar_al_padre("bold", true));
		// asignar evento al botón italic
		asignar_evento_boton("boton_cursiva_whatsapp", () => enviar_al_padre("italic", true));
		// asignar evento al botón subrayado
		asignar_evento_boton("boton_subrayado_whatsapp", () => enviar_al_padre("underline", true));

		// asignar evento al botón alinear izquierda
		asignar_evento_boton("boton_alinear_izquierda_whatsapp", () => enviar_al_padre("align","left"));
		// asignar evento al botón centrar
		asignar_evento_boton("boton_alinear_centro_whatsapp", () => enviar_al_padre("align","center"));
		// asignar evento al botón alinear derecha
		asignar_evento_boton("boton_alinear_derecha_whatsapp", () => enviar_al_padre("align","right"));
		// asignar evento al botón justificar
		asignar_evento_boton("boton_alinear_justificado_whatsapp", () => enviar_al_padre("align","justify"));

		// seleccionar el select de viñetas por su id
		const selector_tipo_vineta = document.getElementById("selector_tipo_vineta_whatsapp");

		// al presionar el botón de viñeta, se envía el tipo seleccionado
		asignar_evento_boton("boton_vinetas_whatsapp", () => {

			// obtener el tipo desde el select o none si no existe
			const tipo_vineta = selector_tipo_vineta ? selector_tipo_vineta.value : "none";

			// enviar el tipo de viñeta al padre (preview)
			enviar_al_padre("bulletType", tipo_vineta);
		});

		// asignar evento al botón eliminar texto
		asignar_evento_boton("boton_eliminar_texto_whatsapp", () => enviar_al_padre("deleteText", true));

		// TITULO CONTROL DE ESTADO DEL EDITOR

		// seleccionar el checkbox del toggle habilitar/deshabilitar
		const interruptor_habilitado_editor_texto = document.getElementById("interruptor_habilitado_editor_texto_whatsapp");

		// seleccionar el tooltip del toggle (texto habilitar/deshabilitar)
		const texto_ayuda_interruptor_editor_texto = document.querySelector(".tooltip_toggle_editor_texto_whatsapp");

		// si existe el toggle, se configura su estado inicial y su evento
		if (interruptor_habilitado_editor_texto){

			// dejar el toggle activo por defecto
			interruptor_habilitado_editor_texto.checked = true;

			// actualizar tooltip a "Deshabilitar" porque inicia ON
			if (texto_ayuda_interruptor_editor_texto) texto_ayuda_interruptor_editor_texto.textContent = "Deshabilitar";

			// avisar al padre que el editor está habilitado
			enviar_al_padre("toggleEditor", true);

			// detectar cuando cambie el toggle
			interruptor_habilitado_editor_texto.addEventListener("change", () => {

				// obtener estado booleano del toggle
				const editor_habilitado = !!interruptor_habilitado_editor_texto.checked;

				// cambiar texto del tooltip según estado
				if (texto_ayuda_interruptor_editor_texto) texto_ayuda_interruptor_editor_texto.textContent = editor_habilitado ? "Deshabilitar" : "Habilitar";

				// enviar comando al padre para habilitar/deshabilitar edición
				enviar_al_padre("toggleEditor", editor_habilitado);
			});
		}
	});

// TITULO CARGA DE JAVASCRIPT

	// función enviar_al_padre: envía comandos desde este iframe al preview del padre
	function enviar_al_padre(comando, valor){

		try{

			// enviar mensaje al parent con el tipo y el comando
			window.parent.postMessage(
				{ type: "COMANDO_EDITOR_TEXTO", cmd: comando, value: valor },
				window.location.origin
			);

			// log de depuración para verificar envío
			console.log("enviado:", comando, valor);

		}catch(error){

			// si falla el postMessage, avisar por consola
			console.warn(" error puente", error);
		}
	}

	// función helper para obtener un estilo computado de un elemento
	function obtener_estilo_computado(elemento, propiedad){

		// si no existe el elemento, retorna vacío
		if (!elemento) return "";

		// obtiene los estilos computados del elemento
		const estilos = window.getComputedStyle(elemento);

		// retorna el valor de la propiedad solicitada
		return (estilos?.[propiedad] || "").toString().trim();
	}

	// función helper para convertir font-size a número entero
	function obtener_tamano_fuente_numerico(elemento){

		// obtener el font-size computado
		const tamano = obtener_estilo_computado(elemento, "fontSize");

		// convertir a entero y usar 14 como respaldo
		return parseInt(tamano, 10) || 14;
	}

	// función helper para detectar la transformación del texto
	function obtener_transformacion_texto(elemento){

		// obtener text-transform computado
		const transformacion = obtener_estilo_computado(elemento, "textTransform").toLowerCase();

		// validar opciones permitidas del select
		if (["none", "uppercase", "lowercase", "capitalize"].includes(transformacion)) {
			return transformacion;
		}

		// valor por defecto
		return "none";
	}

	// función pública que el padre usa para sincronizar los controles del editor con el texto seleccionado
	window.actualizar_seleccion_texto = function(elemento){

		// seleccionar controles del editor
		const selector_familia_fuente = document.getElementById("selector_familia_fuente_whatsapp");
		const campo_tamano_fuente = document.getElementById("campo_tamano_fuente_whatsapp");
		const etiqueta_tamano_fuente = document.getElementById("etiqueta_tamano_fuente_whatsapp");
		const selector_transformacion_texto = document.getElementById("selector_transformacion_texto_whatsapp");

		// si no hay elemento activo, volver a valores por defecto visuales
		if (!elemento){

			// reset de familia tipográfica visual
			if (selector_familia_fuente) selector_familia_fuente.selectedIndex = 0;

			// reset del tamaño visible
			if (campo_tamano_fuente) campo_tamano_fuente.value = "14";
			if (etiqueta_tamano_fuente) etiqueta_tamano_fuente.textContent = "14";

			// reset de transformación
			if (selector_transformacion_texto) selector_transformacion_texto.value = "none";

			return;
		}

		// obtener estilos computados del elemento activo
		const familia_fuente = obtener_estilo_computado(elemento, "fontFamily");
		const tamano_fuente = obtener_tamano_fuente_numerico(elemento);
		const transformacion_texto = obtener_transformacion_texto(elemento);

		// sincronizar familia tipográfica si el select existe
		if (selector_familia_fuente && familia_fuente){

			// recorrer opciones para intentar dejar seleccionada la fuente actual
			let coincidencia_encontrada = false;

			// se normalizan los valores para mejorar la comparación (ignorar mayúsculas, comillas y espacios)
			Array.from(selector_familia_fuente.options).forEach((opcion) => {

				// normalizar ambos valores para comparar
				const valor_opcion = (opcion.value || "").toLowerCase().replace(/["']/g, "").trim();
				const valor_actual = familia_fuente.toLowerCase().replace(/["']/g, "").trim();

				// comparar por inclusión para soportar fuentes con fallback
				if (!coincidencia_encontrada && valor_actual.includes(valor_opcion)) {

					// si hay coincidencia, seleccionar esta opción
					selector_familia_fuente.value = opcion.value;

					// marca que se encontró una coincidencia para no cambiarla después
					coincidencia_encontrada = true;
				}
			});

			// si no hubo coincidencia, dejar la primera opción por defecto
			if (!coincidencia_encontrada) selector_familia_fuente.selectedIndex = 0;
		}

		// sincronizar tamaño de fuente
		if (campo_tamano_fuente) campo_tamano_fuente.value = String(tamano_fuente);
		if (etiqueta_tamano_fuente) etiqueta_tamano_fuente.textContent = String(tamano_fuente);

		// sincronizar transformación de texto
		if (selector_transformacion_texto) selector_transformacion_texto.value = transformacion_texto;
	};

	// función helper para asignar evento click a un botón por id (evita repetición de código)
	function asignar_evento_boton(identificador_boton, funcion_accion){

		// seleccionar el botón por su id
		const boton = document.getElementById(identificador_boton);

		// si no existe el botón, termina
		if (!boton) return;

		// asignar evento click
		boton.addEventListener("click", function(evento){

			// prevenir comportamiento por defecto del botón
			evento.preventDefault();

			// ejecutar la función asociada al botón
			funcion_accion();
		});
	}

/* -------------------------------------------------------------------------------------------------------------
   ------------------------------------------------ FIN editor_texto .JS ---------------------------------------
   ------------------------------------------------------------------------------------------------------------- */
