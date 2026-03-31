
<!-- ------------------------------------------------------------------------------------------------------------
     ----------------------------------------------- INICIO redes_sociales .PHP ---------------------------------
     ------------------------------------------------------------------------------------------------------------ -->

<!-- ------------------------
		 -- INICIO CONEXION BD --
		 ------------------------ -->
	 
		<?php
				// Establece la conexión a la base de datos
				$mysqli = new mysqli('localhost', 'user', 'contrasena', 'bd_name');
				// Establece el charset a utf8mb4
				$mysqli->set_charset("utf8mb4");
		?>
	
<!-- ---------------------
		 -- FIN CONEXION BD --
		 --------------------- -->

<!DOCTYPE html>
<html lang="es">

	<head>
		<meta charset="UTF-8"> <!-- Codificación UTF-8 -->
		<meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Responsive -->
		<title>redes_sociales</title> <!-- Título de la pestaña -->
		
		<!-- Archivo CSS para el diseño de los botones sociales -->
		<link rel="stylesheet" href="css/programa/redes_sociales/redes_sociales.css">
	</head>
	
	<body>
	
	<!-- TITULO REDES SOCIALES -->

		<section id="redes_s">

			<div class="botones_sociales">

				<?php
					// Función para normalizar URL (evita https://https://)
					if (!function_exists("normalizar_url")) {
						function normalizar_url($url) {
							$url = trim((string)$url);
							if ($url === "") return "";
	
							// si ya viene con un esquema válido, se deja tal cual
							if (preg_match('#^(https?://|mailto:|tel:|whatsapp://)#i', $url)) return $url;
							
							// si viene como //dominio.com
							if (strpos($url, "//") === 0) return "https:" . $url;
							
							// caso normal: agregar https://
							return "https://" . $url;
						}
					}
				?>
				
				<?php
					// se obtienen los datos de redes sociales desde la base de datos
					$sentencia = $mysqli->prepare("SELECT * FROM `redes_sociales` WHERE `activo` = TRUE");
					if($sentencia->execute()){
						$sentencia = $sentencia->get_result();

						// por cada red social obtenida...
						while($red_social = $sentencia->fetch_assoc()){

						    // se crea un boton
						    $url_raw = trim((string)$red_social["url_destino"]);
						    $has_url = $url_raw !== "";
						    $href = $has_url ? htmlspecialchars(normalizar_url($url_raw)) : "#";
						    $onclick = $has_url ? "" : " onclick=\"event.preventDefault(); return false;\"";

						    echo "<a class='boton_social' title=\"".
						                $red_social["texto_alternativo"]."\" href=\"".$href."\"".$onclick." target=\"_blank\" rel=\"noopener noreferrer\">\n".
						            "<img src=\"".$red_social["imagen_url"]."\">\n".
						        "</a>\n";
						}

					// se crea un comentario si no se pudieron obtener las redes sociales
					} else {
						echo "\n<!-- ERROR: no se pudieron cargar los datos de redes sociales -->\n";
					}
				?>
			
			</div>

		</section>

		<!-- JS para animaciones o funciones adicionales -->
		<script src="js/programa/redes_sociales/redes_sociales.js"></script>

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

<!-- -------------------------------------------------------------------------------------------------------------
     ------------------------------------------------ FIN redes_sociales .PHP ------------------------------------
     ------------------------------------------------------------------------------------------------------------- -->

