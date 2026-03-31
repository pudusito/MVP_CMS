
<!-- ------------------------------------------------------------------------------------------------------------
     ---------------------------------------------- INICIO  redes-sociales .PHP ---------------------------------
     ------------------------------------------------------------------------------------------------------------ -->


<!-- ------------------------
     -- INICIO CONEXION BD --
     ------------------------ -->

    <?php
        // Establece la conexión a la base de datos de editor_elemento
        $mysqli = new mysqli('localhost', 'user', 'contrasena', 'bd_name');
        
        // Establecer el charset a utf8mb4
        $mysqli->set_charset("utf8mb4");
    ?>

<!-- ---------------------
     -- FIN CONEXION BD --
     --------------------- -->


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   
    <!-- titulo de la pagina -->
    <title>redes_sociales</title>
 
    <!-- Llama al archivo CSS --> 
    <link rel="stylesheet" href="css/inicio_sesion/seguridad/perfil_usuario/programa/redes_sociales/redes_sociales.css">
</head>
<body>

<!-- TITULO PROCESAMIENTO DE DATOS -->

	<?php
		// si llega un POST live (AJAX), responde JSON y termina sin ejecutar el resto del POST normal
		if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && ($_POST['modo'] ?? '') === 'live') {

			// limpia cualquier salida previa (evita que se rompa el JSON)
			if (ob_get_level()) { @ob_clean(); }

			// respuesta json simple
			$responder_json = function($ok, $msg = "", $extra = []) {
				header('Content-Type: application/json; charset=utf-8');
				echo json_encode(array_merge(["ok"=>$ok,"msg"=>$msg], $extra));
				exit;
			};

			// datos recibidos
			$id    = isset($_POST["id"]) ? intval($_POST["id"]) : 0;
			$campo = $_POST["campo"] ?? "";+
			$valor = $_POST["valor"] ?? "";

			if ($id <= 0) {
				$responder_json(false, "ID inválido");
			}

			// campos permitidos
			$permitidos = ["url", "nombre", "activo"];
			if (!in_array($campo, $permitidos, true)) {
				$responder_json(false, "Campo no permitido");
			}

			// normaliza activo
			if ($campo === "activo") {
				$valor = ($valor === "1" || $valor === 1 || $valor === true || $valor === "true") ? 1 : 0;
			}

			// 1) actualizar tabla redes_sociales
			if ($campo === "url") {
				$stmt = $mysqli->prepare("UPDATE redes_sociales SET url_destino=? WHERE id=?");
				$stmt->bind_param("si", $valor, $id);
			} else if ($campo === "nombre") {
				$stmt = $mysqli->prepare("UPDATE redes_sociales SET texto_alternativo=? WHERE id=?");
				$stmt->bind_param("si", $valor, $id);
			} else { // activo
				$stmt = $mysqli->prepare("UPDATE redes_sociales SET activo=? WHERE id=?");
				$stmt->bind_param("ii", $valor, $id);
			}

			if (!$stmt->execute()) {
				$stmt->close();
				$responder_json(false, "Error al actualizar redes_sociales");
			}
			$af_redes = $stmt->affected_rows;
			$stmt->close();

			// 2) actualizar tabla pie_pagina_enlaces SOLO para redes (id_columna=5, posicion 1..6)
			// mapeo: id de redes_sociales = posicion (1..6) -> Facebook..TikTok (según tu tabla redes_sociales)
			$af_pie = 0;

			// sincronizamos solo los primeros 6 (Facebook..TikTok)
			if ($id >= 1 && $id <= 6) {

				if ($campo === "url") {
					$stmt2 = $mysqli->prepare("UPDATE pie_pagina_enlaces SET url_destino=? WHERE id_columna=5 AND posicion=?");
					$stmt2->bind_param("si", $valor, $id);
					if ($stmt2->execute()) { $af_pie = $stmt2->affected_rows; }
					$stmt2->close();
				}

				if ($campo === "nombre") {
					$stmt3 = $mysqli->prepare("UPDATE pie_pagina_enlaces SET nombre_enlace=? WHERE id_columna=5 AND posicion=?");
					$stmt3->bind_param("si", $valor, $id);
					if ($stmt3->execute()) { $af_pie = $stmt3->affected_rows; }
					$stmt3->close();
				}

				if ($campo === "activo") {
					$stmt4 = $mysqli->prepare("UPDATE pie_pagina_enlaces SET activo=? WHERE id_columna=5 AND posicion=?");
					$stmt4->bind_param("ii", $valor, $id);
					if ($stmt4->execute()) { $af_pie = $stmt4->affected_rows; }
					$stmt4->close();
				}
			}

			// responder ok
			$responder_json(true, "Actualizado en vivo ✅", [
				"id" => $id,
				"campo" => $campo,
				"valor" => $valor,
				"affected_redes" => $af_redes,
				"affected_pie" => $af_pie
			]);
		}

		// (desde aquí sigue tu POST normal tal cual lo tienes)
	?>

	<?php 
	
		// Si se recibieron datos por POST, se debe actualizar la base de datos
		if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			// se cuentan cuantos exitos y errores hubieron para cada accion para reportar mediante notificacion
			$exitos  = ["crear" => 0, "actualizar" => 0, "eliminar" => 0, "imagenes" => 0];
			$errores = ["crear" => 0, "actualizar" => 0, "eliminar" => 0, "imagenes" => 0];
			// se almacenan los datos recibidos en un arreglo;
			$recibido = array();
			// por cada dato recibido
			foreach($_POST as $llave => $valor){
				// se obtienen el campo que le corresponde y la id de la red social que afecta
				list($campo, $id) = explode("_",$llave);
				// se guarda el valor para ese campo
				$recibido[$id][$campo] = $valor;
				// guarda el archivo enviado dentro del arreglo recibido
				$recibido[$id]["archivo"] = $_FILES["imagen_".$id];
			}
			// por cada red social para la cual se recibieron datos
			foreach($recibido as $id_red_social => $red_social){
				 echo "<!-- ".$id_red_social." : ".json_encode($red_social)." -->";
				// se determina que accion se debe tomar con sus datos
				$hay_imagen=false;
				switch($red_social["accion"]){
					
					// si se debe crear un registro nuevo
					case "crear":
						// se determina si la red social debe quedar activa
						$activo = in_array("activo",array_keys($red_social)) == 1;
						// se crea la sentencia sql
						$sentencia = $mysqli->prepare("INSERT INTO `redes_sociales` (`texto_alternativo`,`url_destino`,`activo`) VALUES (?, ?, ?)");
						// asigna los datos de la nueva red social a la consulta
						$sentencia->bind_param("ssi",$red_social["nombre"],$red_social["url"],$activo);
						// se ejecuta y se registra si tuvo exito o no
						if($sentencia->execute()){
							// se fija la id de la red que se acaba de crear
							$id_red_social = $mysqli->insert_id;
							$exitos["crear"]++;
						} else {
							// si hubo un error, termina de procesar esta fila
							$errores["crear"]++;
							continue 2;
						}
						// se indica si hay una imagen, para cargarla luego
						$hay_imagen = intval($red_social["archivo"]["error"])==0;
						break;
						
					// si se debe actualizar un registro existente
					case "actualizar":
						// se determina si la red social debe quedar activa
						$activo = in_array("activo",array_keys($red_social)) == 1;
						// se crea la sentencia sql
						$sentencia = $mysqli->prepare("UPDATE `redes_sociales` SET `texto_alternativo` = ?, `url_destino` = ?, `activo` = ? WHERE `id` = ?");
						// asigna los datos de la red social a la consulta
						$sentencia->bind_param("ssii",$red_social["nombre"],$red_social["url"],$activo,$id_red_social);
						// se ejecuta y se registra si tuvo exito o no
						if($sentencia->execute()){
							$exitos["actualizar"]++;
						} else {
							$errores["actualizar"]++;
						}
						// se indica si hay una imagen, para cargarla luego
						$hay_imagen = intval($red_social["archivo"]["error"])==0;
						break;
						
					// si se debe eliminar un registro existente
					case "eliminar":
						// se crea la sentencia sql
						$sentencia = $mysqli->prepare("DELETE FROM `redes_sociales` WHERE `id` = ?");
						// asigna el id de la red social a la consulta
						$sentencia->bind_param("i",$id_red_social);
						// se ejecuta y se registra si tuvo exito o no
						if($sentencia->execute()){
							$exitos["eliminar"]++;
						} else {
							$errores["eliminar"]++;
						}
						break;
				}
				
				// si se subio una imagen para esta red social...
				if($hay_imagen){
					// Definir directorio de destino para guardar las imágenes
					$directorio_destino = $_SERVER['DOCUMENT_ROOT'].'/imagenes/inicio_sesion/seguridad/programa/redes_sociales/';
					// se obtiene el numero de imagen que la nueva imagen va a ser: se cuentan las imagenes
					// se resta 2 porque scandir() incluye "." y ".."
					$orden = count(scandir($directorio_destino))-1;
					// Verificar que el archivo se subió correctamente, tiene tamaño mayor a 0 y no está vacío
					if($red_social["archivo"]['error'] === UPLOAD_ERR_OK &&
							// Revisa que el archivo tenga contenido y no esté vacío 
							$red_social["archivo"]['size'] > 0 &&
							// Revisa que el archivo tenga nombre, es decir, que se haya seleccionado una imagen
							!empty($red_social["archivo"]['name'])) {
						// Obtener la ruta temporal del archivo subido
						$imagen_tmp = $red_social["archivo"]['tmp_name'];
						// Generar nombre único para la imagen según formato especificado
						$extension = pathinfo($red_social["archivo"]["name"],PATHINFO_EXTENSION);
						// crea el nombre del archivo de la imagen
						$imagen_nombre = "redes_sociales_img".$orden.".".$extension;
						// Construir ruta completa del archivo de destino
						$ruta_completa = $directorio_destino . $imagen_nombre;
						// Mover archivo del directorio temporal al directorio destino
						if (move_uploaded_file($imagen_tmp, $ruta_completa)) {
							// Construir ruta relativa para almacenar en la base de datos
							$url_imagen = 'imagenes/inicio_sesion/seguridad/perfil_usuario/programa/redes_sociales/' . $imagen_nombre;
							// Preparar consulta para insertar la nueva imagen
							$sentencia = $mysqli->prepare("UPDATE `redes_sociales` SET `imagen_url` = ? WHERE `id` = ?");
							// Vincular parámetros: url_imagen (string), id (int)
							$sentencia->bind_param('si', $url_imagen, $id_red_social);
							// Ejecutar la inserción de la imagen en la base de datos
							if ($sentencia->execute()) {
								$exitos["imagenes"]++;
							} 
							else {
								// Registrar error de inserción en la base de datos
								$errores["imagenes"]++;
							}
							// Cerrar la declaración de inserción de imágenes
							$sentencia->close();
						} 
						else {
							// Registrar error al mover el archivo
							$errores["imagenes"]++;
						}
					} 
					else {
						// Registrar error al mover el archivo
						$errores["imagenes"]++;
					}
				}
				// entra aquí cuando el archivo no está vacío y hubo un problema 
				else if(intval($red_social["archivo"]["error"])!=4){
					// suma un error en el contador de imágenes
					$errores["imagenes"]++;
				}
			}
			
			// se reportan los exitos y errores
			if($exitos["crear"] + $exitos["actualizar"] + $exitos["eliminar"] + $errores["crear"] + $errores["actualizar"] + $errores["eliminar"] == 0) {
				// se indica mediante notificacion que no se recibieron los datos
				crear_notificacion("No se tomaron acciones",
				    // mensaje que indica que llegaron datos pero no hubo cambios
					"Se recibieron datos de ".count($recibido)." redes sociales, pero no se realizó ningún cambio.","advertencia");
			} else {
				// se notifica de los exitos y errores de filas a actualizar
				if($exitos["actualizar"]>0){
					// muestra un aviso en pantalla
					crear_notificacion("Datos actualizados", "Se actualizaron ".$exitos["actualizar"]." redes sociales", "exito");}
				// revisa si hubo errores	
				if($errores["actualizar"]>0){
					// muestra un aviso cuando no se pudieron actualizar algunas redes sociales
					crear_notificacion("Hubo errores al actulizar", $errores["actualizar"]." redes sociales no se pudieron actualizar", "error");}
					
				// se notifica de los exitos y errores de filas a crear
				if($exitos["crear"]>0){
					// muestra un aviso cuando las redes sociales se crearon correctamente
					crear_notificacion("Datos creados", "Se crearon ".$exitos["crear"]." redes sociales", "exito");}
				// revisa si hubo errores al crear redes sociales	
				if($errores["crear"]>0){					
					// muestra un aviso cuando hubo problemas
					crear_notificacion("Hubo errores al crear", $errores["crear"]." redes sociales no se pudieron crear", "error");}
					
				// se notifica de los exitos y errores de filas a eliminar
				if($exitos["eliminar"]>0){
					// muestra un aviso cuando las redes sociales se eliminaron correctamente
					crear_notificacion("Datos eliminados", "Se crearon ".$exitos["eliminar"]." redes sociales", "exito");}
				// revisa si hubo errores al eliminar redes sociales	
				if($errores["eliminar"]>0){
					// muestra un aviso cuando hubo problemas
					crear_notificacion("Hubo errores al eliminar", $errores["eliminar"]." redes sociales no se pudieron eliminar", "error");}
					
				// se notifica de los exitos y errores de iconos a crear
				if($exitos["imagenes"]>0){
					// muestra un aviso cuando los íconos se cargaron correctamente
					crear_notificacion("Íconos cargados", "Se cargaron ".$exitos["imagenes"]." iconos nuevos", "exito");}
				// revisa si hubo errores al cargar íconos	
				if($errores["imagenes"]>0){
					// muestra un aviso cuando hubo problemas
					crear_notificacion("Hubo errores al añadir íconos", $errores["eliminar"]." íconos nuevos no se pudieron añadir", "error");}
			}
		}
		
    ?>
	
<!-- TITULO NOTIFICACION -->

	<?php
		// si se registraron datos para notificaciones, se preparan para mostrarlas
		if(isset($notificaciones)){
			// recorre cada aviso guardado
			foreach($notificaciones as $notificacion){
				// Crear elemento HTML oculto con los datos de la notificación
				echo '<div class="datos_notificacion" data-notificacion=\'' . json_encode($notificacion) . '\' style="display: none;"></div>';
			}
		}
		
		// crea una notificacion que se mostrara al cargar la pagina
		function crear_notificacion($titulo,$mensaje,$tipo){
			// crea un arreglo con los datos del aviso
			$notificacion = ["titulo" => $titulo, "mensaje" => $mensaje, "tipo" => $tipo];
			// envía los datos del aviso ocultos en la página
			echo '<div class="datos_notificacion" data-notificacion=\'' . json_encode($notificacion) . '\' style="display: none;"></div>';
		}
	?>

<!-- TITULO FORMULARIO -->

	<!-- Formulario principal para cargar productos, se envían los datos por POST a esta misma página -->
	<form class="formulario_redes_sociales_contenedor" id="formulario_redes_sociales" action="<?php echo $_SERVER['PHP_SELF']; ?>?pagina=programa&modulo=redes_sociales&edit=true" method="POST" enctype="multipart/form-data">
	
		<!-- Se buscan los datos actuales de las redes sociales para mostrarlos en el formulario -->
		<?php
			// Sentencia para buscar las redes sociales.
			$consulta="SELECT * FROM `redes_sociales`";
			// Preparar la declaración SQL para ejecución
			$consulta= $mysqli->prepare($consulta);
			// Si la consulta es exitosa
			if($consulta->execute()){
				// Se obtienen las redes sociales
				$consulta = $consulta->get_result();
				// Se almacenan en un arreglo
				while($red_social = $consulta->fetch_assoc()){
					// agrega esta red social a la lista
					$redes_sociales[] = $red_social;
				}
			}
		?>
		
		<!-- Tabla que muestra cada red social registrada -->
		<table class="contenedor_redes_sociales_marco" id="contenedor_redes_sociales">
			
			<tr>
				<!-- columna para mostrar el icono -->
				<th class="col-icono">Ícono</th>
				<!-- columna para el nombre -->
				<th class="col-nombre">Nombre</th>
				<!-- columna para el enlace -->
				<th class="col-url">Enlace URL</th>
				<!-- columna con la información -->
				<th class="col-datos">Datos</th>
				<!-- columna que indica si está activa -->
				<th class="col-activa">Activa</th>
				<!-- columna para los botones -->
				<th class="col-acciones"></th>
			</tr>
			
			<?php
			// recorre todas las redes sociales
			foreach ($redes_sociales as $red_social) {
				// abre una fila de la tabla con el id de la red social
				echo "<tr data-id=".$red_social["id"].">";
				// crea la columna del icono
				echo "<td class='col-icono'><div class='contenedor_icono'>";
				// muestra la imagen de la red social
				echo "<img src=\"".$red_social["imagen_url"]."\">";
				// campo oculto para subir una nueva imagen
				echo "<input class='oculto archivo' type='file' name='imagen_".$red_social["id"]."'>";
				// cierra la columna del icono
				echo "</div></td>";
				// columna con el nombre editable
				echo "<td class='col-nombre'><input class='nombre' placeholder='Ej: TikTok' name='nombre_".$red_social["id"]."' value=\"".$red_social["texto_alternativo"]."\"></td>";
				// columna con el enlace editable
				echo "<td class='col-url'><input class='url' placeholder='Ej: https://tiktok.com/@tuusuario' name='url_".$red_social["id"]."' value=\"".$red_social["url_destino"]."\"></td>";
				// columna que agrupa nombre y enlace
				echo "<td class='col-datos'>";
				// contenedor interno de los datos
				echo "	<div class='contenedor_datos'>";
				// campo para el nombre con texto de ayuda
				echo "		<input class='nombre' placeholder='Ej: TikTok' name='nombre_".$red_social["id"]."' value=\"".$red_social["texto_alternativo"]."\">";
				// campo para la url con texto de ayuda
				echo "		<input class='url' placeholder='Ej: https://tiktok.com/@tuusuario' name='url_".$red_social["id"]."' value=\"".$red_social["url_destino"]."\">";
				// cierra el contenedor de datos
				echo "	</div>";
				// cierra la columna de datos
				echo "</td>";
				// columna para activar o desactivar la red social
				echo "<td class='col-activa'><input class='activo' type='checkbox' ".($red_social["activo"]?"checked":"")." name='activo_".$red_social["id"]."'></td>";
				// columna de acciones
				echo "<td class='col-acciones'>";
				// botón para borrar la red social
				echo "	<button class='borrar_red_social'></button>";
				// campo oculto para indicar la acción
				echo "	<input class='accion' type='hidden' name='accion_".$red_social["id"]."' value=''>";
				// cierra la columna de acciones
				echo "</td>";
				// cierra la fila de la tabla
				echo "</tr>\n";
			}
			?>
			
		</table>
		<!-- Botón para guardar los datos ingresados -->
		<button class="nueva_red_social" id="nueva_red_social">Añadir Red Social</button>
		
		<!-- Botón para guardar los datos ingresados -->
		<input type="submit" class="guardar_redes_submit" value="Guardar Redes Sociales">
		
	</form>
  
	<!-- llama al archivo JS --> 
    <script src="js/inicio_sesion/seguridad/perfil_usuario/programa/redes_sociales/redes_sociales.js"></script>

</body>

</html>


<!-- -------------------------------
     -- INICIO CIERRE CONEXION BD --
     ------------------------------- -->
    <!-- <?php 
        // $mysqli->close();
    ?> -->
<!-- ----------------------------
     -- FIN CIERRE CONEXION BD --
     ---------------------------- -->	


<!-- ------------------------------------------------------------------------------------------------------------
    ----------------------------------------------- FIN  redes_sociales .PHP ------------------------------------
    ------------------------------------------------------------------------------------------------------------- -->
