
<!-- ------------------------------------------------------------------------------------------------------------
     ------------------------------------------- INICIO carga_masiva .PHP ---------------------------------------
     ------------------------------------------------------------------------------------------------------------ -->

<!-- ------------------------
     -- INICIO CONEXION BD --
     ------------------------ -->
    <?php
        // Establece la conexión a la base de datos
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
    <title>carga_masiva</title>
    <!-- Llama al archivo CSS --> 
    <link rel="stylesheet" href="css/inicio_sesion/seguridad/perfil_usuario/programa/carga_masiva/carga_masiva.css">
</head>
<body>

	<!-- TITULO PHP CONSULTA PRODUCTOS -->

		<!-- etiqueta php: subir productos mediante un archivo csv -->
		<?php
			// funcion para normalizar texto y evitar problemas por mayusculas, espacios o caracteres especiales
			function normalizar_texto($valor) {
				// elimina espacios al inicio y al final, convierte a minusculas y asegura que sea una cadena
			    return trim(strtolower((string)$valor));
			}

			// funcion para buscar el ID de una marca dado su nombre, usando normalización y el array de marcas cargado previamente
			function buscar_marca_id($valor, $marcas) {
				// normaliza el valor de búsqueda para compararlo con los nombres de las marcas
			    $buscado = normalizar_texto($valor);
				// recorre el array de marcas y compara el nombre normalizado de cada marca con el valor buscado
			    foreach ($marcas as $id => $marca) {
					// si encuentra una coincidencia
			        if (normalizar_texto($marca["nombre"]) === $buscado) {
						// retorna el ID de la marca
			            return (int)$id;
			        }
			    }
				// si no se encuentra la marca, retorna -1 para indicar que no existe
			    return -1;
			}

			// contadores para resumen de resultados de cuantos productos se insertaron
			$conteo_exitos = [
			    "producto" => 0
			];

			// contadores para resumen de resultados de cuantos productos se omitieron por marca no existente
			$omitidas_marca = 0;

			// contadores para resumen de resultados de cuantos productos se omitieron por filas invalidas
			$filas_invalidas = 0;

			// contadores para resumen de resultados de cuantos errores de insercion hubo
			$errores_insert = 0;


			// verifica si se ha enviado el formulario de carga de productos
			$accion = $_POST["accion"] ?? "";
			// si se ha enviado el formulario y la acción es "csv", procesa el archivo CSV
			if ($_SERVER["REQUEST_METHOD"] === "POST" && $accion === "csv") {

				// verifica que se ha subido un archivo y que no hubo errores en la subida
			    if (
			        !isset($_FILES["plantilla"]) ||
			        !is_uploaded_file($_FILES["plantilla"]["tmp_name"]) ||
			        $_FILES["plantilla"]["error"] !== UPLOAD_ERR_OK
			    ) {
					// mensaje de error si no se ha subido un archivo o hubo un error en la subida
			        echo "<p style='color:red'>Debes seleccionar un archivo CSV valido.</p>";


				// si el archivo se subió correctamente, procede a procesarlo
			    } else {
			        $campos = ["marca" => []];
			        $resultado = $mysqli->query("SELECT id, nombre FROM marcas");
					// Si la consulta se ejecutó correctamente
			        if ($resultado) {
						// recorre cada fila del resultado de la consulta y almacena
			            while ($filaMarca = $resultado->fetch_assoc()) {
							//  almacena el ID y el nombre de cada marca en el array $campos["marca"], utilizando el ID como clave para facilitar la busqueda posterior
			                $campos["marca"][$filaMarca["id"]] = $filaMarca;
			            }
						// libera el resultado para liberar memoria, ya que no se necesita más
			            $resultado->free();
			        }

					// abre el archivo CSV para lectura
			        $archivo = fopen($_FILES["plantilla"]["tmp_name"], "r");

					// si no se pudo abrir el archivo, muestra un mensaje de error
			        if ($archivo === false) {
			            echo "<p style='color:red'>No se pudo leer el archivo CSV.</p>";

					// si se pudo abrir el archivo, procede a leer la cabecera y validar las columnas requeridas
			        } else {
			            $cabecera = fgetcsv($archivo, 0, ";");
						
						// si la cabecera es false, significa que el archivo está vacío, por lo que muestra un mensaje de error y cierra el archivo
			            if ($cabecera === false) {
			                echo "<p style='color:red'>El archivo CSV esta vacio.</p>";
			                fclose($archivo);

						// si la cabecera se leyo correctamente, procede a normalizarla y validar que contenga las columnas requeridas para insertar productos
			            } else {
			                // normaliza cabeceras: trim, quita BOM y pasa a minusculas
			                $cabecera = array_map(function($h) {
			                    $h = trim((string)$h);
			                    $h = preg_replace('/^\xEF\xBB\xBF/', '', $h); // BOM UTF-8
								// retorna la cabecera normalizada en minusculas para evitar problemas de mayúsculas/minúsculas al combinar con los datos de cada fila
			                    return strtolower($h);
			                }, $cabecera);

			                // columnas requeridas para insertar producto
			                $columnas_requeridas = [
								"imagen 1", 
								"imagen 2", 
								"imagen 3", 
								"imagen 4", 
								"imagen 5",
								"imagen 6",
								"imagen 7",
								"imagen 8",
								"imagen 9",
								"imagen 10",
								"imagen 11",
								"imagen 12",
								"marca",
								"codigo",
								"titulo",
								"subtitulo",
								"descripcion",
								"tabla especificacion 1",
								"tabla especificacion 2",
								"tabla especificacion 3",
								"tabla especificacion 4",
								"tabla especificacion 5",
								"tabla especificacion 6",
								"tabla especificacion 7",
								"tabla especificacion 8",
								"tabla especificacion 9",
								"tabla especificacion 10",
								"tabla especificacion 11",
								"tabla especificacion 12"
								];
							// verifica si faltan columnas requeridas en la cabecera del CSV comparando el array de columnas requeridas con la cabecera leida del archivo
			                $faltantes = array_diff($columnas_requeridas, $cabecera);

							// si faltan columnas requeridas, muestra un mensaje de error indicando cuáles faltan y cierra el archivo
			                if (!empty($faltantes)) {
			                    echo "<p style='color:red'>Faltan columnas en el CSV: " . htmlspecialchars(implode(", ", $faltantes)) . "</p>";
			                    fclose($archivo);

							// si la cabecera es válida, procede a leer cada fila del archivo CSV, validarla y procesarla para insertar los productos en la base de datos
			                } else {
								// lee cada fila del archivo CSV hasta el final
			                    while (($fila = fgetcsv($archivo, 0, ";")) !== false) {

			                        // saltar filas completamente vacias
			                        $filaVacia = true;
									// recorre cada celda de la fila para verificar si hay al menos una celda con contenido
			                        foreach ($fila as $celda) {
										// si encuentra una celda que no esta vacia
			                            if (trim((string)$celda) !== "") {
											// marca la fila como no vacia, se procesa normalmente
			                                $filaVacia = false;
			                                break;
			                            }
			                        }
									// Si la fila está vacía, se omite
			                        if ($filaVacia) {
			                            continue;
			                        }

			                        // si la fila no esta vacia, procesa la fila para insertar el producto
			                        $fila = array_map(function($v) {
										// convierte a cadena y elimina espacios al inicio y al final de cada valor de la fila para evitar problemas de formato
			                            return trim((string)$v);
			                        }, $fila);

			                        // ajusta cantidad de columnas para evitar array_combine(false)
			                        $total = count($cabecera);

									// si hay más columnas de las esperadas
			                        if (count($fila) > $total) {
										// recorta la fila para que tenga solo el numero de columnas esperado
			                            $fila = array_slice($fila, 0, $total);
									// si hay menos columnas de las esperadas
			                        } elseif (count($fila) < $total) {
										// rellena la fila con valores vacios hasta que tenga el numero de columnas esperado
			                            $fila = array_pad($fila, $total, "");
			                        }

									// Combina la cabecera con la fila para obtener un array asociativo de datos del producto
			                        $data = array_combine($cabecera, $fila);

									// Si no se pudo combinar la cabecera con la fila, significa que la fila es inválida
			                        if ($data === false) {
										// Incrementa el contador de filas inválidas
			                            $filas_invalidas++;
										// continua / omite esta fila y pasa a la siguiente iteración del ciclo
			                            continue;
			                        }

			                        // si la fila se combinó correctamente, procede a validar y preparar los datos para insertar el producto en la base de datos
			                        $marca_nombre = $data["marca"] ?? "";
									// busca el ID de la marca en el array de marcas cargado previamente utilizando la función buscar_marca_id
			                        $id_marca = buscar_marca_id($marca_nombre, $campos["marca"]);

			                        // Si no existe la marca, no inserta producto
			                        if ($id_marca === -1) {
										// Incrementa el contador de productos omitidos por marca no existente
			                            $omitidas_marca++;
										// continua / omite esta fila y pasa a la siguiente iteración del ciclo
			                            continue;
			                        }
		
									// prepara los datos del codigo
			                        $codigo = $data["codigo"] ?? "";
									// prepara los datos del titulo
			                        $titulo = $data["titulo"] ?? "";
									// prepara los datos del subtitulo
			                        $subtitulo = $data["subtitulo"] ?? "";
									// prepara los datos de la descripcion
			                        $descripcion = $data["descripcion"] ?? "";
									// prepara la fecha de creación con el formato adecuado
			                        $creado_en = date("Y-m-d H:i:s");

									// prepara las imagenes del producto, recorriendo las columnas de imagenes y concatenando las que no estén vacias en una sola cadena separada por comas y saltos de línea para almacenar en el campo de imagen del producto en la base de datos
									$imagenes_lista = [];
									for ($n = 1; $n <= 12; $n++) {
									    $k = "imagen " . $n;
									    $v = trim((string)($data[$k] ?? ""));
									    if ($v !== "") {
									        $imagenes_lista[] = $v;
									    }
									}
									$imagen = implode(",\n", $imagenes_lista);

									// prepara las tablas de especificaciones del producto, recorriendo las columnas de tabla especificacion y concatenando las que no estén vacias en una sola cadena separada por comas y saltos de línea para almacenar en el campo de tabla del producto en la base de datos
									$tabla_lista = [];
									for ($n = 1; $n <= 12; $n++) {
									    $k = "tabla especificacion " . $n;
									    $v = trim((string)($data[$k] ?? ""));
									    if ($v !== "") {
									        $tabla_lista[] = $v;
									    }
									}
									$tabla = implode("\n", $tabla_lista);
									$mostrar_tabla = 1;

			                        // prepara la consulta para la insercion de productos
									$stmt = $mysqli->prepare("
									    INSERT INTO productos (marca_id, codigo, titulo, subtitulo, imagen, descripcion, tabla, mostrar_tabla, creado_en)
									    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
									");

									// si no se pudo preparar la consulta,
			                        if (!$stmt) {
										// Incrementa el contador de errores de inserción
			                            $errores_insert++;
										// continua / omite esta fila y pasa a la siguiente iteración del ciclo
			                            continue;
			                        }

									// vincula los parámetros de la consulta con los datos del producto utilizando bind_param, especificando los tipos de datos correspondientes
			                        $stmt->bind_param(
			                            "isssssss",
			                            $id_marca,
			                            $codigo,
			                            $titulo,
			                            $subtitulo,
			                            $imagen,
			                            $descripcion,
			                            $tabla,
			                            $mostrar_tabla,
			                            $creado_en
			                        );

									// ejecuta la consulta para insertar el producto en la base de datos
			                        if ($stmt->execute()) {
										// Incrementa el contador de productos insertados exitosamente
			                            $conteo_exitos["producto"]++;
									
									// si hubo un error al ejecutar la consulta
			                        } else {
										// Incrementa el contador de errores de inserción
			                            $errores_insert++;
										// muestra un mensaje de error indicando el código del producto que no se pudo insertar y el error específico devuelto por la base de datos
			                            echo "<p style='color:red'>Error INSERT (codigo: " . htmlspecialchars($codigo) . "): " . htmlspecialchars($stmt->error) . "</p>";
			                        }

									// cierra la consulta preparada para liberar recursos
			                        $stmt->close();
			                    }

								// cierra el archivo CSV después de procesar todas las filas para liberar recursos
			                    fclose($archivo);

			                    // muestra un resumen de los resultados del proceso de carga masiva
			                    echo "<p>Insertados: " . (int)$conteo_exitos["producto"] . "</p>";
			                    echo "<p>Omitidos por marca no existente: " . (int)$omitidas_marca . "</p>";
			                    echo "<p>Filas invalidas: " . (int)$filas_invalidas . "</p>";
			                    echo "<p>Errores de insercion: " . (int)$errores_insert . "</p>";
			                }
			            }
			        }
			    }
			}
		?>

	<!-- TITULO PHP CONSULTA IMAGENES -->

		<!-- etiqueta php: subir imagenes mediante una carpeta independiente su nombre, se ligan las imagenes por su nombre al producto -->
		<?php
			// toma el accion del formulario para distinguir que formulario se esta subiendo, en este caso el de imagenes
    		$accion = $_POST["accion"] ?? "";

			// si se ha enviado el formulario y la acción es "imagenes"
    		if ($_SERVER["REQUEST_METHOD"] === "POST" && $accion === "imagenes") {

				// contadores para resumen de resultados de cuantos imagenes se asociaron correctamente al producto
    		    $imagenes_asociadas = 0;
    		    $imagenes_sin_match = 0;
    		    $imagenes_ambiguas = 0;
    		    $imagenes_error = 0;

				// si no se ha subido un archivo o hubo un error en la subida, muestra un mensaje de error indicando que se debe seleccionar una carpeta de imagenes
    		    if (
    		        !isset($_FILES["imagenes"]) ||
    		        !isset($_FILES["imagenes"]["name"]) ||
    		        !is_array($_FILES["imagenes"]["name"])
    		    ) {
					// mensaje de error si no se ha subido un archivo o hubo un error en la subida
    		        echo "<p style='color:red'>Debes seleccionar una carpeta de imagenes.</p>";

				// si el archivo se subió correctamente, procede a procesarlo
    		    } else {
					// ruta real para guardar en la base de datos
    		        $dirRel = "imagenes/programa/productos/item/";
					// ruta fisica igual a la real donde se guardan las imagenes en local
    		        $dirFis = $dirRel;

					// si la ruta física no existe
    		        if (!is_dir($dirFis)) {
						// intenta crear la carpeta para guardar las imagenes, con permisos 0777 y recursiva para crear subcarpetas si es necesario
    		            @mkdir($dirFis, 0777, true);
    		        }

					// funcion para construir una ruta única para guardar la imagen, evitando sobrescribir archivos existentes, agregando un contador al nombre del archivo si ya existe, lo que garantiza que cada imagen subida tenga un nombre único en el servidor y no se pierdan imágenes por sobrescritura
    		        $construir_ruta_unica = function($dirFisica, $dirRelativa, $nombreArchivoSeguro) {
						// obtiene la extensión del archivo y el nombre base sin extensión para construir la ruta única
    		            $ext = pathinfo($nombreArchivoSeguro, PATHINFO_EXTENSION);
						// obtiene el nombre del archivo sin la extensión para usarlo como base al agregar un contador si ya existe un archivo con el mismo nombre, lo que permite mantener el nombre original del archivo en la ruta única generada
    		            $base = pathinfo($nombreArchivoSeguro, PATHINFO_FILENAME);

						// inicializa el candidato a ruta con el nombre del archivo seguro
    		            $candidato = $nombreArchivoSeguro;
						// contador para agregar al nombre del archivo si ya existe un archivo con el mismo nombre
    		            $contador = 1;

						// mientras exista un archivo con el nombre del candidato en la ruta física
    		            while (file_exists($dirFisica . $candidato)) {
							// construye un nuevo candidato agregando un guion bajo y el contador al nombre base, seguido de la extensión si existe, lo que permite generar nombres únicos de forma sistemática sin perder la relación con el nombre original del archivo
    		                $candidato = $base . "_" . $contador . ($ext !== "" ? "." . $ext : "");
							// incrementa el contador para el siguiente intento si es necesario
    		                $contador++;
    		            }

						// retorna un array con la ruta física completa para guardar el archivo en el servidor y la ruta relativa para almacenar en la base de datos
    		            return [
    		                "fisica" => $dirFisica . $candidato,
    		                "relativa" => $dirRelativa . $candidato
    		            ];
    		        };

    		        // consulta para obtener el ID, marca_id e imagen de todos los productos en la base de datos
    		        $resP = $mysqli->query("SELECT id, marca_id, imagen FROM productos");

					// si no se pudo ejecutar la consulta para obtener los productos
    		        if (!$resP) {
						// muestra un mensaje de error si no se pudo leer los productos para asociar las imagenes
    		            echo "<p style='color:red'>Error al leer productos para asociar imagenes.</p>";

					// si se pudo ejecutar la consulta, procede a procesar los productos para asociar las imagenes subidas
    		        } else {
						// lista de productos
    		            $productos = [];
						// indice global de alias de imagen a producto_id para asociar las imagenes subidas con los productos correspondientes
    		            $indiceAliasGlobal = []; // [alias_norm] => [producto_id...]

						// recorre cada producto obtenido de la base de datos para construir el array de productos y el indice global de alias de imagen a producto_id, lo que permite asociar las imagenes subidas con los productos correspondientes utilizando los nombres de las imagenes como referencia
    		            while ($p = $resP->fetch_assoc()) {
    		                $idProd = (int)$p["id"];
    		                $marcaIdProd = (int)$p["marca_id"];
    		                $imagenRaw = (string)$p["imagen"];

							// construye una lista de imagenes para el producto dividiendo el campo de imagen por comas y saltos de línea, y normalizando cada item para crear un indice de alias que permita asociar las imagenes subidas con los productos correspondientes incluso si el formato del campo de imagen en la base de datos no es consistente, lo que mejora la robustez del proceso de asociación de imagenes con productos
    		                $lista = [];
    		                if (trim($imagenRaw) !== "") {
    		                    $lista = preg_split("/,\s*\n|\n|\r\n?/", $imagenRaw);
    		                    $lista = array_values(array_filter(array_map("trim", $lista), function($x) {
    		                        return $x !== "";
    		                    }));
    		                }

							// almacena el producto en el array de productos utilizando el ID del producto como clave, lo que permite acceder rápidamente a los datos del producto al asociar las imagenes subidas
    		                $productos[$idProd] = [
    		                    "id" => $idProd,
    		                    "marca_id" => $marcaIdProd,
    		                    "lista" => $lista
    		                ];

							// recorre la lista de imagenes del producto para construir el indice global de alias de imagen a producto_id, utilizando tanto el nombre del archivo con extensión como sin extensión como alias para mejorar las posibilidades de asociar las imagenes subidas con los productos correspondientes incluso si el formato del campo de imagen en la base de datos no es consistente, lo que mejora la robustez del proceso de asociación de imagenes con productos
    		                foreach ($lista as $item) {
    		                    // Si el item ya viene con ruta, usar solo el nombre de archivo para indexar
    		                    $soloNombre = basename((string)$item);

    		                    // Alias con extension
    		                    $alias1 = normalizar_texto($soloNombre);
    		                    if ($alias1 !== "") {
    		                        if (!isset($indiceAliasGlobal[$alias1])) {
    		                            $indiceAliasGlobal[$alias1] = [];
    		                        }
    		                        $indiceAliasGlobal[$alias1][] = $idProd;
    		                    }

    		                    // Alias sin extension
    		                    $alias2 = normalizar_texto(pathinfo($soloNombre, PATHINFO_FILENAME));
    		                    if ($alias2 !== "") {
    		                        if (!isset($indiceAliasGlobal[$alias2])) {
    		                            $indiceAliasGlobal[$alias2] = [];
    		                        }
    		                        $indiceAliasGlobal[$alias2][] = $idProd;
    		                    }
    		                }
    		            }
						// libera el resultado de la consulta para liberar memoria
    		            $resP->free();

						// procesa cada imagen subida para asociarla con el producto correspondiente utilizando el indice global de alias de imagen a producto_id
    		            $total = count($_FILES["imagenes"]["name"]);

						// procesa cada imagen subida utilizando un ciclo for para recorrer el array de archivos subidos, lo que permite manejar múltiples imágenes subidas en un solo proceso de carga masiva
    		            for ($i = 0; $i < $total; $i++) {
    		                if ($_FILES["imagenes"]["error"][$i] !== UPLOAD_ERR_OK) {
    		                    $imagenes_error++;
    		                    continue;
    		                }

							// obtiene el nombre original del archivo subido y la ruta temporal donde se encuentra el archivo en el servidor
    		                $nombreOriginal = basename($_FILES["imagenes"]["name"][$i]);
							// ruta temporal del archivo subido en el servidor, que se utiliza para mover el archivo a la ubicación final después de procesarlo y asociarlo con el producto correspondiente
    		                $tmp = $_FILES["imagenes"]["tmp_name"][$i];
							// normaliza el nombre del archivo original tanto con extensión como sin extensión para buscar coincidencias en el indice global de alias de imagen a producto_id
    		                $nombreConExtNorm = normalizar_texto($nombreOriginal);
							// normaliza el nombre del archivo original sin la extensión para buscar coincidencias en el indice global de alias de imagen a producto_id
    		                $nombreSinExtNorm = normalizar_texto(pathinfo($nombreOriginal, PATHINFO_FILENAME));
							// inicializa un array de candidatos a producto_id para asociar la imagen subida, utilizando el indice global de alias de imagen a producto_id para buscar coincidencias tanto con el nombre del archivo con extensión como sin extensión
    		                $candidatos = [];

    		                // Prioridad: con extension exacta
    		                if (
    		                    $nombreConExtNorm !== "" &&
    		                    isset($indiceAliasGlobal[$nombreConExtNorm])
    		                ) {
    		                    $candidatos = $indiceAliasGlobal[$nombreConExtNorm];
							// se busca una coincidencia con el nombre del archivo sin extensión
    		                } elseif (
    		                    $nombreSinExtNorm !== "" &&
    		                    isset($indiceAliasGlobal[$nombreSinExtNorm])
    		                ) {
    		                    $candidatos = $indiceAliasGlobal[$nombreSinExtNorm];
    		                }

							// elimina duplicados en los candidatos y asegura que sean enteros para evitar problemas de formato
    		                $candidatos = array_values(array_unique(array_map("intval", $candidatos)));

							// si no se encontraron candidatos para asociar la imagen subida
    		                if (count($candidatos) === 0) {
								// Incrementa el contador de imagenes sin match
    		                    $imagenes_sin_match++;
								// continua con el siguiente ciclo
    		                    continue;
    		                }

							// si se encontraros cantidatos para asociar la imagen subida
    		                if (count($candidatos) > 1) {
								// incrementa el contador de imagenes con match ambiguo (más de un producto tiene el mismo alias de imagen)
    		                    $imagenes_ambiguas++;
								// continua con el siguiente ciclo para evitar asociar la imagen con un producto incorrecto
    		                    continue;
    		                }

							// si se encontró exactamente un candidato para asociar la imagen subida
    		                $idProducto = $candidatos[0];

							// crea un nombre de archivo seguro para la imagen subida reemplazando caracteres no permitidos por guiones bajos
    		                $nombreSeguro = preg_replace('/[^A-Za-z0-9._-]/', '_', $nombreOriginal);
							// construye una ruta única para guardar la imagen subida utilizando la función construir_ruta_unica, lo que garantiza que no se sobrescriban archivos existentes y que cada imagen tenga un nombre único en el servidor.
    		                $rutas = $construir_ruta_unica($dirFis, $dirRel, $nombreSeguro);
							// asocia la ruta fisica con la ruta ya construida para guardar la imagen en el servidor
    		                $rutaFis = $rutas["fisica"];
							// asocia la ruta relativa con la ruta ya construida para almacenar la imagen de manera local
    		                $rutaRel = $rutas["relativa"];

							// si no se pudo mover el archivo subido desde la ruta temporal a la ruta física final en el servidor
    		                if (!move_uploaded_file($tmp, $rutaFis)) {
								// Incrementa el contador de errores al subir la imagen al servidor
    		                    $imagenes_error++;
								// continua con el siguiente ciclo
    		                    continue;
    		                }

							// si se movió correctamente la imagen al servidor, procede a actualizar el campo de imagen del producto en la base de datos para asociar la nueva imagen con el producto correspondiente, manteniendo las imágenes anteriores y evitando duplicados, lo que permite que cada producto tenga una lista actualizada de imágenes asociadas sin perder las imágenes ya existentes
    		                $listaActual = $productos[$idProducto]["lista"];
							// nueva lista de imagenes para el producto que se va a construir, lo que permite mantener las imágenes ya asociadas al producto y agregar la nueva imagen sin perder las anteriores
    		                $nuevaLista = [];

							// recorre la lista actual de imagenes del producto para construir la nueva lista que se va a guardar en la base de datos, comparando cada item con el nombre de la imagen recién subida utilizando normalización para encontrar coincidencias incluso si el formato del campo de imagen en la base de datos no es consistente
    		                foreach ($listaActual as $item) {

								// obtiene el nombre del archivo del item actual en la lista de imagenes del producto para compararlo con el nombre de la imagen recién subida, utilizando basename para extraer solo el nombre del archivo sin la ruta
    		                    $itemNombre = basename((string)$item);
								// normaliza el nombre del item actual para compararlo con el nombre de la imagen recién subida
    		                    $itemNorm = normalizar_texto($itemNombre);
								// normaliza el nombre del item actual sin la extensión para compararlo con el nombre de la imagen recién subida
    		                    $itemBaseNorm = normalizar_texto(pathinfo($itemNombre, PATHINFO_FILENAME));

								// verifica si el item actual en la lista de imagenes del producto coincide con el nombre de la imagen recién subida, utilizando normalización para encontrar coincidencias incluso si el formato del campo de imagen en la base de datos no es consistente, lo que permite mantener las imágenes ya asociadas al producto sin perderlas al agregar la nueva imagen
    		                    $match =
    		                        ($itemNorm !== "" && $itemNorm === $nombreConExtNorm) ||
    		                        ($itemBaseNorm !== "" && $itemBaseNorm === $nombreSinExtNorm);

								// si hay una coincidencia, agrega la ruta relativa de la imagen recién subida a la nueva lista de imagenes del producto
    		                    if ($match) {
    		                        $nuevaLista[] = $rutaRel;
								// de caso contrario, si no hay una coincidencia, mantiene el item actual en la nueva lista para conservar las imágenes ya asociadas al producto
    		                    } else {
    		                        $nuevaLista[] = $item;
    		                    }
    		                }

							// Si la imagen recién subida no estaba ya en la lista, agregarla al final para asegurar que se asocie al producto, incluso si el nombre no coincidía exactamente con los items existentes, lo que permite que nuevas imágenes se agreguen sin perder las anteriores
    		                if (!in_array($rutaRel, $nuevaLista, true)) {
    		                    $nuevaLista[] = $rutaRel;
    		                }


							// array temporal para almacenar imagenes unicas
    		                $tmpUnicos = [];
							// variable para evitar imagenes duplicadas.
    		                $seen = [];

							// recorre la nueva lista de imagenes del producto y construye una nueva lista que solo incluye imagenes únicas, utilizando un array $seen para rastrear qué imagenes ya se han agregado y evitar duplicados, lo que garantiza que el campo de imagen del producto en la base de datos no tenga entradas repetidas
    		                foreach ($nuevaLista as $v) {
    		                    $k = (string)$v;
    		                    if (!isset($seen[$k])) {
    		                        $seen[$k] = true;
    		                        $tmpUnicos[] = $v;
    		                    }
    		                }

							// actualiza la lista de imagenes del producto con la nueva lista que incluye la imagen recién subida, asegurando que no haya duplicados y manteniendo el formato adecuado para almacenar en la base de datos
    		                $nuevaLista = $tmpUnicos;

							// convierte la lista de imagenes actualizada en una cadena separada por comas y saltos de línea para almacenar en el campo de imagen del producto en la base de datos
    		                $nuevoCampoImagen = implode(",\n", $nuevaLista);

							// prepara la consulta para actualizar el campo de imagen del producto con la nueva lista de imagenes, utilizando el ID del producto para identificar qué producto actualizar
    		                $stmtUp = $mysqli->prepare("UPDATE productos SET imagen = ? WHERE id = ?");

							// si no se pudo preparar la consulta de actualización,
    		                if (!$stmtUp) {
								// Incrementa el contador de errores al subir/actualizar la imagen en la base de datos
    		                    $imagenes_error++;
								// quita la imagen que se subió del servidor para evitar tener archivos huérfanos sin referencia en la base de datos
    		                    @unlink($rutaFis);
								// continua con el siguiente ciclo de iteracion
    		                    continue;
    		                }

							// vincula los parámetros de la consulta de actualización con el nuevo valor del campo imagen y el ID del producto utilizando bind_param, especificando los tipos de datos correspondientes
    		                $stmtUp->bind_param("si", $nuevoCampoImagen, $idProducto);

							// si la consulta se ejecuto correctamente
    		                if ($stmtUp->execute()) {
								// Incrementa el contador de imagenes asociadas exitosamente
    		                    $imagenes_asociadas++;
								// Actualiza la lista de imagenes del producto en el array $productos para reflejar el cambio, lo que permite que si hay más imágenes para este producto en el mismo proceso de carga masiva, se puedan asociar correctamente sin perder las imágenes ya asociadas
    		                    $productos[$idProducto]["lista"] = $nuevaLista;

							// de caso contrario si hubo un error al ejecutar la consulta de actualización
    		                } else {
								// Incrementa el contador de errores al subir/actualizar la imagen en la base de datos
    		                    $imagenes_error++;
								// quita la imagen que se subió del servidor para evitar tener archivos huérfanos sin referencia en la base de datos
    		                    @unlink($rutaFis);
    		                }

							// cierra la consulta preparada para liberar recursos
    		                $stmtUp->close();
    		            }

						// muestra un resumen de los resultados del proceso de carga masiva de imágenes
    		            echo "<p>Imagenes asociadas: " . (int)$imagenes_asociadas . "</p>";
    		            echo "<p>Imagenes sin match: " . (int)$imagenes_sin_match . "</p>";
    		            echo "<p>Imagenes ambiguas (nombre repetido en mas de un producto): " . (int)$imagenes_ambiguas . "</p>";
    		            echo "<p>Errores al subir/actualizar: " . (int)$imagenes_error . "</p>";
    		        }
    		    }
    		}
		?>


	<!-- TITULO CARGA MASIVA -->

		<!-- contenedor principal para la carga masiva -->
		<div class="contenedor_carga_masiva" id="contenedorCargaMasiva">

		<!-- TITULO INSTRUCCIONES PRODUCTOS -->

			<!-- contenedor para cargar productos -->
			<div class="contenedor_cargar_productos" id="contenedorCargarProductos">

				<!-- marco contenedor para instrucciones de la carga de productos -->
				<div class="contenedor_instrucciones_productos" id="contenedorInstruccionesProductos">

					<!-- titulo cargar productos -->
					<h2 class="titulo_instrucciones_productos" id="tituloInstruccionesProductos">
						Instrucciones subir Productos:
					</h2>

					<!-- lista de instrucciones para cargar productos -->
					<ol class="instrucciones_productos" id="instruccionesProductos">
						<li>Descarga la plantilla Excel y rellénala con los datos de tus productos. Asegúrate de seguir el formato especificado en la plantilla.</li>
						<li>Elimina los ejemplos que vienen con la plantilla (filas 2 a 4 filas) y rellena con tus propios datos.</li>
						<li>Sube la plantilla Excel utilizando el formulario a continuación.</li>
					</ol>
				</div>

				<!-- boton con enlace de referencia que permite descargar la plantilla csv -->
				<a class="onclick_plantilla_csv" href="/documentacion/carga_masiva/plantilla_carga_masiva.xlsx" download>
					Descargar Plantilla Excel Aquí 
				</a>

				<!-- formulario que permite subir el CSV de los productos -->
				<form  class="formulario_productos" id="formularioProductos" method="POST" enctype="multipart/form-data">

					<!-- input hidden para identificar el formulario de carga de productos -->
					<input type="hidden" name="accion" value="csv">

					<!-- etiqueta para seleccionar el archivo CSV -->
				    <label class="onclick_seleccionar_csv" for="csvInput">
						Seleccionar archivo CSV
					</label>

					<!-- input tipo file para seleccionar el archivo CSV -->
				    <input type="file" id="csvInput" name="plantilla" accept=".csv" style="display:none;">

					<!-- span para mostrar el nombre del archivo CSV seleccionado -->
				    <span id="csvFileName"></span>

					<!-- boton para subir el archivo CSV -->
				    <button class="onclick_subir_csv" type="submit">
						Subir
					</button>

				</form>

			</div>


		<!-- TITULO INSTRUCCIONES IMAGENES -->

			<!-- contenedor para cargar imágenes -->
			<div class="contenedor_cargar_imagenes" id="contenedorCargarImagenes">

				<!-- marco contenedor para instrucciones de la carga de imágenes -->
				<div class="contenedor_instrucciones_imagenes" id="contenedorInstruccionesImagenes">

					<!-- titulo instrucciones imágenes -->
					<h2 class="titulo_instrucciones_imagenes" id="tituloInstruccionesImagenes">
						Instrucciones subir Imagenes:
					</h2>

					<!-- lista de instrucciones para cargar imágenes -->
					<ol class="instrucciones_imagenes" id="instruccionesImagenes">
						<li>Prepara una carpeta con el nombre de la marca con el formato: marca_imagenes (ej: test_imagenes).</li>
						<li>Dentro de esa carpeta, sube las imágenes de los productos.</li>
						<li>Asegúrate de que el nombre de cada imagen sea igual al nombre agregado en la plantilla Excel para que se puedan asociar correctamente.</li>
					</ol>
				</div>

				<!-- formulario que permite subir las imágenes de los productos -->
				<form class="formulario_imagenes" method="POST" enctype="multipart/form-data">

					<!-- input hidden para identificar el formulario de carga de imagenes -->
					<input type="hidden" name="accion" value="imagenes">

					<!-- etiqueta para seleccionar la carpeta de imágenes -->
					<label class="onclick_seleccionar_imagenes" for="imagenesInput">
						Seleccionar carpeta de imágenes
					</label>

					<!-- input tipo file para seleccionar la carpeta de imágenes -->
					<input type="file" id="imagenesInput" name="imagenes[]" multiple webkitdirectory style="display:none;">

					<!-- span para mostrar el nombre de la carpeta de imágenes seleccionada -->
					<span id="imagenesFileName"></span>

					<!-- boton para subir la carpeta de imágenes -->
					<button class="onclick_subir_imagenes" type="submit">
						Subir
					</button>

				</form>

			</div>

		</div>



    <!-- Llama al archivo JS -->
    <script src="js/inicio_sesion/seguridad/perfil_usuario/programa/carga_masiva/carga_masiva.js"></script>

</body>


</html>
<!-- -------------------------------
     -- INICIO CIERRE CONEXION BD --
     ------------------------------- -->
    <!-- <?php 
        // $conexion->close();
    ?> -->
<!-- ----------------------------
     -- FIN CIERRE CONEXION BD --
     ---------------------------- -->	
	 
<!-- -------------------------------------------------------------------------------------------------------------
     -------------------------------------------- FIN carga_masiva .PHP ------------------------------------------
     ------------------------------------------------------------------------------------------------------------- -->
