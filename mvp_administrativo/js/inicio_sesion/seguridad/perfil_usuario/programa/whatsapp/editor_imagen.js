
/* -------------------------------------------------------------------------------------------------------------
   ----------------------------------------------- INICIO editor_imagen .JS ------------------------------------
   ------------------------------------------------------------------------------------------------------------- */

// TITULO BODY

	// Sin código

// TITULO CONTENEDOR PRINCIPAL EDITOR DE IMAGEN

	// Sin código

// TITULO ENCABEZADO DEL EDITOR

	// Sin código

// TITULO SUBIDA LOGO BOTÓN FLOTANTE

	// Sin código

// TITULO SUBIDA LOGO CABECERA CHAT

	// Sin código

// TITULO ACCIONES (RESTAURAR / ORIGINALES)

	// Sin código

// TITULO CARGA DE JAVASCRIPT

	// función corta para seleccionar un elemento del DOM con querySelector
	const seleccionar_elemento_editor_imagen = (selector_css) => document.querySelector(selector_css);

	// objeto global para guardar archivos seleccionados en el iframe (stash)
	window.archivos_editor_imagen_whatsapp = window.archivos_editor_imagen_whatsapp || {

		// archivo seleccionado para el logo del botón flotante
		archivo_logo_boton_flotante: null,

		// archivo seleccionado para el logo de cabecera del chat
		archivo_logo_cabecera_chat: null,

		// archivo seleccionado para el fondo de la ventana del chat
		archivo_fondo_ventana_chat: null
	};

	// guarda qué destino de imagen está activo actualmente en el editor
	window.destino_imagen_activo_whatsapp = window.destino_imagen_activo_whatsapp || null;

	// recibe selección desde el padre para dejar registrado qué imagen se está editando
	window.addEventListener("message", (evento) => {

		// seguridad: solo aceptar mismo origen
		if (evento.origin !== window.location.origin) return;

		// obtener datos del mensaje
		const datos = evento.data || {};

		// validar tipo esperado
		if (datos.type !== "SELECCION_IMAGEN_WHATSAPP") return;

		// guardar destino activo
		window.destino_imagen_activo_whatsapp = String(datos.destino || "").trim() || null;
	});

	// función asignar_miniatura_imagen: asigna una imagen de fondo (preview) a un elemento
	function asignar_miniatura_imagen(elemento_destino, data_url_imagen){

		// si no existe el elemento, no hace nada
		if (!elemento_destino) return;

		// setea el background-image si hay dataUrl, si no, lo limpia
		elemento_destino.style.backgroundImage = data_url_imagen ? `url("${data_url_imagen}")` : "none";
	}

	// función enviar_mensaje_al_padre_editor_imagen: envía mensajes postMessage al documento padre (preview)
	function enviar_mensaje_al_padre_editor_imagen(datos_mensaje){
		try{

			// validar que exista parent y que no sea el mismo window
			if (window.parent && window.parent !== window){

				// enviar mensaje al padre con canal EDITOR_IMAGEN_WHATSAPP y el payload extra
				window.parent.postMessage(

					// canal identificable para que el padre sepa que es del editor de imagen, junto con los datos del mensaje
					{ canal: "EDITOR_IMAGEN_WHATSAPP", ...datos_mensaje },
					window.location.origin
				);
			}
		}catch(error_envio_mensaje){

			// si falla postMessage, no se ejecuta nada (silencioso)
		}
	}

	// función leer_archivo_como_data_url: convierte un archivo en DataURL para previsualización
	function leer_archivo_como_data_url(archivo_imagen){

		// retornar promesa para poder usar await
		return new Promise((resolve, reject) => {

			// crear lector de archivos
			const lector_archivo = new FileReader();

			// cuando cargue, retorna el result como string
			lector_archivo.onload = () => resolve(String(lector_archivo.result || ""));

			// si hay error, rechaza la promesa
			lector_archivo.onerror = reject;

			// leer el archivo como DataURL (base64)
			lector_archivo.readAsDataURL(archivo_imagen);
		});
	}

	// función procesar_archivo_seleccionado_imagen: maneja la selección de archivo para un target específico
	async function procesar_archivo_seleccionado_imagen(tipo_destino_imagen, input_archivo_imagen, elemento_miniatura_imagen){

		// obtener el primer archivo seleccionado del input
		const archivo_seleccionado = input_archivo_imagen?.files?.[0];

		// si no hay archivo, no hace nada
		if (!archivo_seleccionado) return;

		// guardar el archivo en el stash global según el target
		if (tipo_destino_imagen === "logo_boton_flotante") window.archivos_editor_imagen_whatsapp.archivo_logo_boton_flotante = archivo_seleccionado;

		// guardar el archivo de logo chat si corresponde
		if (tipo_destino_imagen === "logo_cabecera_chat")  window.archivos_editor_imagen_whatsapp.archivo_logo_cabecera_chat  = archivo_seleccionado;

		// guardar el archivo de fondo de ventana chat si corresponde
		if (tipo_destino_imagen === "fondo_ventana_chat") window.archivos_editor_imagen_whatsapp.archivo_fondo_ventana_chat = archivo_seleccionado;

		// validar que exista un mime type y que sea imagen
		if (!archivo_seleccionado.type || !archivo_seleccionado.type.startsWith("image/")){

			// avisar al usuario
			alert("Selecciona una imagen válida.");

			// limpiar el input file
			input_archivo_imagen.value = "";

			// terminar
			return;
		}

		// Previsualiza en miniatura del editor (si tienes miniatura)
		const data_url_imagen = await leer_archivo_como_data_url(archivo_seleccionado);

		// aplicar dataUrl como miniatura (si elemento_miniatura_imagen existe)
		asignar_miniatura_imagen(elemento_miniatura_imagen, data_url_imagen);

		// Envía al padre: el padre decide cómo aplicarlo (preview / guardar)
		enviar_mensaje_al_padre_editor_imagen({

			// acción identificable por el padre
			accion: "imagen_seleccionada",

			// "logo_boton_flotante" | "logo_cabecera_chat"
			destino: tipo_destino_imagen,

			// vista previa inmediata
			data_url: data_url_imagen
		});
	}

	// esperar a que el DOM del iframe cargue completamente
	document.addEventListener("DOMContentLoaded", () => {

		// guardar referencia al contenedor principal del editor imagen
		const contenedor_principal_editor_imagen = seleccionar_elemento_editor_imagen(".contenedor_principal_editor_imagen_whatsapp");

		// botón visible para elegir logo del botón flotante
		const boton_logo_boton_flotante = seleccionar_elemento_editor_imagen("#boton_elegir_logo_boton_flotante_whatsapp");

		// input file real (oculto o no) para logo del botón
		const input_archivo_logo_boton_flotante = seleccionar_elemento_editor_imagen("#archivo_logo_boton_flotante_whatsapp");

		// miniatura del logo botón (si luego agregas, aquí va el elemento)
		const miniatura_logo_boton_flotante = null;

		// botón visible para elegir fondo de la ventana del chat
		const boton_fondo_ventana_chat = seleccionar_elemento_editor_imagen("#boton_elegir_fondo_ventana_chat_whatsapp");

		// input file real para fondo de la ventana del chat
		const input_archivo_fondo_ventana_chat = seleccionar_elemento_editor_imagen("#archivo_fondo_ventana_chat_whatsapp");

		// miniatura del fondo de ventana chat (si luego agregas, aquí va el elemento)
		const miniatura_fondo_ventana_chat = null;

		// botón visible para elegir logo del chat
		const boton_logo_cabecera_chat = seleccionar_elemento_editor_imagen("#boton_elegir_logo_cabecera_chat_whatsapp");

		// input file real para logo del chat
		const input_archivo_logo_cabecera_chat = seleccionar_elemento_editor_imagen("#archivo_logo_cabecera_chat_whatsapp");

		// miniatura del logo chat (si luego agregas, aquí va el elemento)
		const miniatura_logo_cabecera_chat = null;

		// botón para restaurar a las imágenes actuales (guardadas en el padre)
		const boton_restaurar_imagenes_actuales = seleccionar_elemento_editor_imagen("#boton_restaurar_cambios_imagen_whatsapp");

		// botón para volver a originales (whatsapp por defecto en el padre)
		const boton_restaurar_iconos_originales = seleccionar_elemento_editor_imagen("#boton_iconos_originales_imagen_whatsapp");

		// toggle para habilitar/deshabilitar el editor (si existe)
		const interruptor_habilitado_editor_imagen = seleccionar_elemento_editor_imagen("#interruptor_habilitado_editor_imagen_whatsapp");

		// al hacer click en el botón, dispara click del input file real
		boton_logo_boton_flotante?.addEventListener("click", () => input_archivo_logo_boton_flotante?.click());

		// al hacer click en el botón, dispara click del input file real
		boton_logo_cabecera_chat?.addEventListener("click", () => input_archivo_logo_cabecera_chat?.click());

		// al hacer click en el botón, dispara click del input file real del fondo del chat
		boton_fondo_ventana_chat?.addEventListener("click", () => input_archivo_fondo_ventana_chat?.click());

		// al cambiar archivo del logo botón, procesa selección
		input_archivo_logo_boton_flotante?.addEventListener("change", () => {

			// ejecutar handler asíncrono para el target logo_boton_flotante
			procesar_archivo_seleccionado_imagen("logo_boton_flotante", input_archivo_logo_boton_flotante, miniatura_logo_boton_flotante);
		});

		// al cambiar archivo del logo chat, procesa selección
		input_archivo_logo_cabecera_chat?.addEventListener("change", () => {

			// ejecutar handler asíncrono para el target logo_cabecera_chat
			procesar_archivo_seleccionado_imagen("logo_cabecera_chat", input_archivo_logo_cabecera_chat, miniatura_logo_cabecera_chat);
		});

		// al cambiar archivo del fondo de la ventana chat, procesa selección
		input_archivo_fondo_ventana_chat?.addEventListener("change", () => {

			// ejecutar handler asíncrono para el target fondo_ventana_chat
			procesar_archivo_seleccionado_imagen("fondo_ventana_chat", input_archivo_fondo_ventana_chat, miniatura_fondo_ventana_chat);
		});

		// Restaurar cambios: vuelve solo al último estado guardado, sin borrar BD ni archivos
		boton_restaurar_imagenes_actuales?.addEventListener("click", () => {

			// limpiar miniaturas
			asignar_miniatura_imagen(miniatura_logo_boton_flotante, "");
			asignar_miniatura_imagen(miniatura_logo_cabecera_chat, "");
			asignar_miniatura_imagen(miniatura_fondo_ventana_chat, "");

			// limpiar inputs file
			if (input_archivo_logo_boton_flotante) input_archivo_logo_boton_flotante.value = "";
			if (input_archivo_logo_cabecera_chat) input_archivo_logo_cabecera_chat.value = "";
			if (input_archivo_fondo_ventana_chat) input_archivo_fondo_ventana_chat.value = "";

			// limpiar stash temporal
			window.archivos_editor_imagen_whatsapp.archivo_logo_boton_flotante = null;
			window.archivos_editor_imagen_whatsapp.archivo_logo_cabecera_chat = null;
			window.archivos_editor_imagen_whatsapp.archivo_fondo_ventana_chat = null;

			// pedir al padre volver al último estado guardado
			enviar_mensaje_al_padre_editor_imagen({ accion: "restaurar_imagenes" });
		});

		// Iconos originales: solo cambia el preview, no toca BD ni carpeta hasta guardar
		boton_restaurar_iconos_originales?.addEventListener("click", () => {

			// limpiar miniaturas
			asignar_miniatura_imagen(miniatura_logo_boton_flotante, "");
			asignar_miniatura_imagen(miniatura_logo_cabecera_chat, "");
			asignar_miniatura_imagen(miniatura_fondo_ventana_chat, "");

			// limpiar inputs
			if (input_archivo_logo_boton_flotante) input_archivo_logo_boton_flotante.value = "";
			if (input_archivo_logo_cabecera_chat) input_archivo_logo_cabecera_chat.value = "";
			if (input_archivo_fondo_ventana_chat) input_archivo_fondo_ventana_chat.value = "";

			// limpiar stash temporal
			window.archivos_editor_imagen_whatsapp.archivo_logo_boton_flotante = null;
			window.archivos_editor_imagen_whatsapp.archivo_logo_cabecera_chat = null;
			window.archivos_editor_imagen_whatsapp.archivo_fondo_ventana_chat = null;

			// avisar al padre que vuelva a originales solo visualmente
			enviar_mensaje_al_padre_editor_imagen({ accion: "restaurar_originales" });
		});



		// Toggle habilitar/deshabilitar (si existe)
		interruptor_habilitado_editor_imagen?.addEventListener("change", () => {

			// si no existe root, no se puede aplicar clase visual
			if (!contenedor_principal_editor_imagen) return;

			// si el toggle está encendido
			if (interruptor_habilitado_editor_imagen.checked){

				// quitar clase disabled (habilita UI)
				contenedor_principal_editor_imagen.classList.remove("editor_imagen_whatsapp_deshabilitado");
			}else{

				// agregar clase disabled (deshabilita UI)
				contenedor_principal_editor_imagen.classList.add("editor_imagen_whatsapp_deshabilitado");
			}

			// avisar al padre del estado habilitado/deshabilitado
			enviar_mensaje_al_padre_editor_imagen({
				// acción identificable
				accion: "toggle_editor_imagen",

				// booleano del estado actual
				habilitado: !!interruptor_habilitado_editor_imagen.checked
			});
		});
	});

/* -------------------------------------------------------------------------------------------------------------
   ------------------------------------------------ FIN editor_imagen .JS --------------------------------------
   ------------------------------------------------------------------------------------------------------------- */
