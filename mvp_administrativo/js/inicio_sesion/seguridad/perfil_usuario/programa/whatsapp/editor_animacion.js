
/* --------------------------------------------------------------------------------------------------------------
   -------------------------------------------- INICIO editor_animacion .JS -------------------------------------
   -------------------------------------------------------------------------------------------------------------- */


   
// TITULO BODY

	// Sin código

// TITULO VALORES POR DEFECTO

	// Sin código

// TITULO OBTENCIÓN DE CONFIGURACIÓN (BD)

	// Sin código

// TITULO CONTENEDOR PRINCIPAL EDITOR ANIMACIÓN

	// Sin código

// TITULO ENCABEZADO DEL EDITOR

	// Sin código

// TITULO CONTROLES DE ANIMACIÓN

	// select de animación dentro del iframe
	const selector_animacion_boton_flotante = document.getElementById("selector_animacion_boton_flotante");

	// cuando el usuario cambia la animación, enviar al padre
	selector_animacion_boton_flotante?.addEventListener("change", () => {

		// obtener valor del select o "ninguna" si viene vacío
		const animacion_seleccionada = selector_animacion_boton_flotante.value || "ninguna";

		// enviar el valor al padre (whatsapp1.js) para aplicarlo en el preview
		enviar_animacion_al_padre(animacion_seleccionada);
	});

// TITULO VARIABLES PARA JAVASCRIPT

	// Sin código

// TITULO CARGA DE JAVASCRIPT

	// función segura para enviar mensajes al padre (whatsapp1.js)
	function enviar_animacion_al_padre(valor_animacion){

		try{
			// manda al padre el valor seleccionado
			window.parent.postMessage({

				// tipo de mensaje que escucha el padre
				type: "ANIMACION_BOTON_WHATSAPP",

				// animación seleccionada (latido/rebote/shake/ninguna)
				valor: valor_animacion
			}, window.location.origin);

		}catch(error){

			// si falla el envío, avisar por consola (debug)
			console.warn("No se pudo enviar animación al padre:", error);
		}
	}

	// al cargar, enviar el valor inicial al padre (para que el preview quede sincronizado)
	document.addEventListener("DOMContentLoaded", () => {

		// obtener animación inicial: prioridad a variable global, luego valor del select, si no "ninguna"
		const animacion_inicial = (window.animacion_inicial_boton_whatsapp || (selector_animacion_boton_flotante?.value) || "ninguna");

		// si existe el select, sincronizar visualmente su valor con la animación inicial
		if (selector_animacion_boton_flotante) {

			// sincronizar valor del select con la animación inicial
			selector_animacion_boton_flotante.value = animacion_inicial;
		}

		// enviar el valor inicial al padre
		enviar_animacion_al_padre(animacion_inicial);

	});



/* --------------------------------------------------------------------------------------------------------------
   --------------------------------------------- FIN editor_animacion .JS ---------------------------------------
   -------------------------------------------------------------------------------------------------------------- */
