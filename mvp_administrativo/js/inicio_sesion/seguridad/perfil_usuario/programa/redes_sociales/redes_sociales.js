
//  -------------------------------------------------------------------------------------------------------------
//  ------------------------------------------------ INICIO redes_sociales .JS ----------------------------------
//  ------------------------------------------------------------------------------------------------------------- 



// TITULO REDES SOCIALES

	// funcion que espera a que cargue la pagina para asignar las funciones a los botones y entradas
	window.addEventListener("load",()=>{

		// se asigna la funcion a los botones para borrar redes sociales

		document.querySelectorAll("button.borrar_red_social").forEach(boton=>{

			// detecta cuando se hace clic en el botón

			boton.addEventListener("click",(evento)=>{

				// previene enviar el formulario

				evento.preventDefault();

				// elimina la red social usando ese botón

				borrar_red_social(boton);

			})

		})

		// se asigna la funcion a cada contenedor de icono para cambiar el icono
		document.querySelectorAll("div.contenedor_icono").forEach(boton=>{

			boton.addEventListener("click",(evento)=>{

				// previene enviar el formulario
				evento.preventDefault();

				// cambia la imagen de la red social usando ese botón
				cambiar_imagen_red_social(boton);

			})

		})

		// se asigna la funcion al boton para añadir una nueva red social
		document.querySelector("button#nueva_red_social").addEventListener("click",(evento)=>{

			// previene enviar el formulario
			evento.preventDefault();

			//añade una nueva entrada a la tabla de redes sociales;
			nueva_red_social();

		})

		// se asigna la funcion a las entradas de cada fila
		document.querySelectorAll("td input").forEach(entrada=>{

			// al cambiar el valor de la entrada
			entrada.addEventListener("input",()=>{

				// indica que la fila a la que pertenece fue editada y debe ser actualizada
				indicar_actualizar(entrada);

			})

		})

		// se asigna la funcion a la entrada de archivo
		document.querySelectorAll("input[type=file]").forEach(entrada=>{

			// al subir un archivo
			entrada.addEventListener("input",()=>{

				// se cambia el icono que se muestra en la fila
				cambiar_icono(entrada);

			})

		});


		// debounce por fila y campo (para no spamear la BD en cada tecla)
		const timersLive = new Map();



		// obtiene url actual del mismo PHP (respeta tu action con querystring)
		function getUrlLive() {

			// usamos la url actual para postear al mismo archivo
			return window.location.href;

		}


		// sincroniza inputs duplicados en la misma fila (tú tienes 2 inputs nombre y 2 url)
		function sincronizarDuplicados(fila, clase, valor) {

			fila.querySelectorAll("input."+clase).forEach(inp => {

				if (inp.value !== valor) inp.value = valor;

			});

		}


		// manda update live al backend (mismo redes-sociales.php)
		function liveUpdate(id, campo, valor) {

			const fd = new FormData();

			fd.append("modo", "live");

			fd.append("id", id);

			fd.append("campo", campo);

			fd.append("valor", valor);

			return fetch(getUrlLive(), {

				method: "POST",

				body: fd,

				headers: {

					"X-Requested-With": "XMLHttpRequest"

				}

			}).then(r => r.json());
		}

		// programa un guardado live con debounce
		function programarLive(fila, campo, valor) {

			const id = parseInt(fila.dataset.id || "0", 10);

			if (!id) return;

			const key = id + "::" + campo;

			// limpia timer anterior del mismo campo
			if (timersLive.has(key)) {

				clearTimeout(timersLive.get(key));
			}

			// espera un poco antes de guardar (para que el usuario termine de escribir)
			const t = setTimeout(() => {

				liveUpdate(id, campo, valor)

					.then(json => {

						// si falló, no rompemos nada, solo dejamos el dato escrito
						if (!json || json.ok !== true) return;



						// al guardar nombre/url, sincronizamos inputs duplicados en la fila
						if (campo === "nombre") sincronizarDuplicados(fila, "nombre", valor);

						if (campo === "url") sincronizarDuplicados(fila, "url", valor);



						// marcamos la fila como "actualizar" para que el submit también sea coherente
						const accion = fila.querySelector(".accion");

						if (accion && accion.value !== "crear" && accion.value !== "eliminar") {

							accion.value = "actualizar";

						}

					})

					.catch(() => {

						// sin acciones: si hay error de red, el usuario no pierde lo escrito

					});

			}, 400);



			timersLive.set(key, t);
		}

		// escucha cambios live en nombre/url/activo SOLO para filas existentes (no pseudo-id)
		document.querySelectorAll("#contenedor_redes_sociales tr[data-id]").forEach(fila => {

			// nombre (cualquiera de los inputs duplicados)
			fila.querySelectorAll("input.nombre").forEach(inp => {

				inp.addEventListener("input", () => {

					// sincroniza visualmente altiro (misma fila) aunque el backend guarde con debounce
					sincronizarDuplicados(fila, "nombre", inp.value);

					programarLive(fila, "nombre", inp.value);

				});

			});


			// url (cualquiera de los inputs duplicados)
			fila.querySelectorAll("input.url").forEach(inp => {

				inp.addEventListener("input", () => {

					sincronizarDuplicados(fila, "url", inp.value);

					programarLive(fila, "url", inp.value);

				});

			});



			// activo (checkbox)
			const chk = fila.querySelector("input.activo");

			if (chk) {

				chk.addEventListener("change", () => {

					programarLive(fila, "activo", chk.checked ? "1" : "0");

				});

			}

		});

	})

	

	// prepara la red social asociada al boton para ser eliminada al actualizar
	function borrar_red_social(boton){

		// se obtiene la fila que contiene este boton
		let fila = boton.closest("tr");

		// se obtiene la entrada que indica la accion a tomar con esta red social
		let accion = fila.querySelector(".accion");

		//segun el la accion que se iba a tomar
		switch(accion.value){

			// si se iba a crear, se quita del formulario
			case "crear":

				fila.remove();

				break;

			// si se iba a eliminar, se cambia para no eliminarla
			case "eliminar":

				accion.value="actualizar";

				break;

			// se indica que se debe eliminar
			default:

				// se indica que se debe eliminar
				accion.value="eliminar";

				break;
		}
	}

	

	// pide al usuario una nueva imagen y la prepara para ser cambiada al actualizar
	function cambiar_imagen_red_social(boton){

		let fila = boton.closest("tr");

		let selector_archivo = fila.querySelector(".archivo");

		selector_archivo.showPicker();
	}

	

    // Función que cambia el ícono cuando el usuario selecciona un archivo
    function cambiar_icono(selector_archivo){

        // Obtiene el primer archivo seleccionado
        let archivo = selector_archivo.files[0];

        // Si no hay archivo seleccionado, no hace nada
        if(!archivo) return;


        // Busca el contenedor del ícono dentro de la misma fila (tr)
        let contenedor = selector_archivo.closest("tr").querySelector(".contenedor_icono");

        // Busca la etiqueta <img> dentro del contenedor
        let imagen = contenedor.querySelector("img");

        // Busca el símbolo "+" dentro del contenedor
        let plus = contenedor.querySelector(".icono_mas");

        // Crea un nuevo lector de archivos
        let lector = new FileReader();


        // Define lo que ocurre cuando el archivo termina de cargarse
        lector.onload = () => {

            // Asigna la imagen cargada al atributo src del <img>
            imagen.src = lector.result;

            // Oculta el símbolo "+" cuando ya se eligió una imagen
            if(plus) plus.classList.add("oculto");
        };


        // Lee el archivo como DataURL (base64)
        lector.readAsDataURL(archivo);
    }

		

	// crea una nueva entrada a la tabla de redes sociales
	function nueva_red_social(){

		// inventa un id temporal para la nueva red. todos los campos de la fila usan la misma id
		let pseudo_id = (Date.now()+parseInt(Math.random()*9999));

		// crea la nueva fila
		let nueva_fila = document.createElement("tr");

		// asigna la pseudo-id generada a al fila
		nueva_fila.dataset.id = pseudo_id;

		

        // Agrega la celda del ícono (imagen + botón + input file oculto)
        nueva_fila.innerHTML +=

            "<td class='col-icono'><div class='contenedor_icono'>"+

                "<img>"+

                "<span class='icono_mas' aria-hidden='true'>+</span>"+

                "<input class='oculto archivo' type='file' name='imagen_"+pseudo_id+"'>"+

            "</div></td>";



        // Agrega la celda del nombre con su input
        nueva_fila.innerHTML +=

            "<td class='col-nombre'><input class='nombre' name='nombre_"+pseudo_id+"' value='' placeholder='Ej: TikTok'></td>";



        // Agrega la celda de la URL con su input
        nueva_fila.innerHTML +=

            "<td class='col-url'><input class='url' name='url_"+pseudo_id+"' value='' placeholder='Ej: https://tiktok.com/@tuusuario'></td>";



        // Agrega la celda del checkbox activo (por defecto marcado)
        nueva_fila.innerHTML +=

            "<td><input class='activo' type='checkbox' checked name='activo_"+pseudo_id+"'></td>";



        // Agrega la celda de acciones (botón borrar + input hidden con la acción)
        nueva_fila.innerHTML +=

            "<td>"+

                // Botón para borrar la red social de esta fila
                "<button class='borrar_red_social'></button>"+

                // Guarda la acción de esta fila como "crear"
                "<input class='accion' type='hidden' name='accion_"+pseudo_id+"' value='crear'>"+

            "</td>";

		

		// se obtiene la tabla que contiene las filas para añadir la nueva
		let tabla = document.querySelector("#contenedor_redes_sociales");

		// si la tabla tiene un elemento tbody, la fila se añade al tbody
		if(tabla.querySelector("tbody")) tabla = tabla.querySelector("tbody");

		// se añade la fila
		tabla.appendChild(nueva_fila);

		// asigna la funcion al boton para borrar la red social
		let boton_borrar_red_social = nueva_fila.querySelector("button.borrar_red_social");

		// detecta cuando se hace clic en el botón de borrar
		boton_borrar_red_social.addEventListener("click",(evento)=>{

			// previene que se envie el formulario
			evento.preventDefault();

			// elimina la red social al presionar el botón
			borrar_red_social(boton_borrar_red_social);
		})

		// asigna la funcion al boton para cambiar el icono
		let boton_cambiar_imagen_red_social = nueva_fila.querySelector("div.contenedor_icono");

		// detecta cuando se hace clic en el botón
		boton_cambiar_imagen_red_social.addEventListener("click",(evento)=>{

			// previene que se envie el formulario
			evento.preventDefault();

			// cambia la imagen de la red social al presionar el botón
			cambiar_imagen_red_social(boton_cambiar_imagen_red_social);
		})

		// se asigna la funcion a las entradas de la fila
		nueva_fila.querySelectorAll("input").forEach(entrada=>{

			// al cambiar el valor de la entrada
			entrada.addEventListener("input",()=>{

				// indica que la fila a la que pertenece fue editada y debe ser actualizada
				indicar_actualizar(entrada);

			})
		})

		// se asigna la funcion a la entrada de archivo
		let selector_archivo = nueva_fila.querySelector("input[type=file]");

		// detecta cuando se elige un archivo
		selector_archivo.addEventListener("input", () => {

		// cambia el icono según el archivo	  
		cambiar_icono(selector_archivo);               		

		})

	}


	// indica que la fila a la que pertenece este elemento debe ser actualizada en la base de datos
	function indicar_actualizar(elemento){

		// se obtiene la fila que contiene este elemento
		let fila = elemento.closest("tr");

		// se determina la accion que se iba a realizar
		let accion = fila.querySelector(".accion");

		// si se iba a crear la fila, no se cambia
		if(accion.value!="crear")

			accion.value="actualizar";
	}



//  -------------------------------------------------------------------------------------------------------------
//  -------------------------------------------------- FIN redes_sociales .JS -----------------------------------
//  ------------------------------------------------------------------------------------------------------------- 


