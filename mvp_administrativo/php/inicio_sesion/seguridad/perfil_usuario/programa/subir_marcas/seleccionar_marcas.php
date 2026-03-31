
<!-- ------------------------------------------------------------------------------------------------------------
     ----------------------------------------------- INICIO seleccionar_marcas .PHP -----------------------------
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
        <title>Tecsol - Seleccionar Marcas</title>
        <!-- Llama al archivo CSS --> 
        <link rel="stylesheet" href="css/inicio_sesion/seguridad/perfil_usuario/programa/subir_marcas/seleccionar_marcas.css">
    </head>


    <body>

        <!-- TITULO CONSULTAS PHP -->

            <!-- etiqueta php: -UPDATE- actualiza la marca seleccionada en la bd --> 
            <?php
                // Verifica si se ha enviado el formulario
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    
                    // Recorre los datos enviados por POST para encontrar el botón que se presionó
                    foreach ($_POST as $key => $value) {

                        // Verifica si el botón presionado es uno de los botones de aceptar
                        if (strpos($key, 'modalAceptar_') === 0) {

                            // Extrae el nombre de la marca del nombre del botón
                            $marcas = substr($key, strlen('modalAceptar_'));

                            // Obtiene el nombre de la marca ingresada en el campo de texto correspondiente
                            $marcaIngresada = trim($_POST['marca_' . $marcas]);

                            // Verifica si se ingresó un nombre de marca
                            if ($marcaIngresada !== '') {

                                // Prepara la consulta para buscar la marca por nombre
                                $stmt = $mysqli->prepare("
                                    SELECT id, nombre, imagen
                                    FROM marcas
                                    WHERE nombre LIKE ?
                                    LIMIT 1
                                ");

                                // Prepara el valor para la cláusula LIKE
                                $like = "%" . $marcaIngresada . "%";

                                // Vincula el parámetro a la consulta
                                $stmt->bind_param("s", $like);

                                // Ejecuta la consulta
                                $stmt->execute();

                                // Obtiene el resultado de la consulta
                                $result = $stmt->get_result();

                                // Verifica si se encontró una marca que coincida con el nombre ingresado
                                if ($row = $result->fetch_assoc()) {

                                    // Obtiene el ID, nombre e imagen de la marca encontrada
                                    $seleccion = $row['id'];
                                    $titulo = $row['nombre'];
                                    $img = $row['imagen'];

                                    // Prepara la consulta para insertar o actualizar la marca seleccionada
                                    $stmt2 = $mysqli->prepare("
                                        INSERT INTO marcas_seleccionadas (item, marca_id)
                                        VALUES (?, ?)
                                        ON DUPLICATE KEY UPDATE
                                        marca_id = VALUES(marca_id)
                                    ");

                                    // Vincula los parámetros a la consulta
                                    $stmt2->bind_param("si", $marcas, $seleccion);

                                    // Ejecuta la consulta
                                    $stmt2->execute();

                                    // cierra la coneccion
                                    $stmt2->close();

                                    // Guarda los cambios para mostrar en la interfaz
                                    $cambios[$marcas] = [
                                        'titulo' => $titulo,
                                        'img' => $img
                                    ];
                                }

                                // Cierra la coneccion
                                $stmt->close();
                            }
                        }
                    }
                }

            ?>

            <!-- etiqueta php: -READ- lee la marca seleccionada en la bd -->
            <?php
                /* defina la variable marcas como un array vacio */
                $marcas = [];
                /* define la variable cambios como un array vacio */
                $cambios = [];

                // leer marcas seleccionadas
                $stmt = $mysqli->prepare("
                    SELECT ms.item, m.nombre, m.imagen
                    FROM marcas_seleccionadas ms
                    JOIN marcas m ON ms.marca_id = m.id
                    ORDER BY CAST(SUBSTRING_INDEX(ms.item, '_', -1) AS UNSIGNED) ASC
                ");

                // Ejecuta la consulta
                $stmt->execute();

                // Obtiene el resultado de la consulta
                $result = $stmt->get_result();

                // Recorre los resultados
                while ($row = $result->fetch_assoc()) {

                    /* guarda los resultados de las marcas seleccionadas en un array */
                    $marcas[] = [
                        'item' => $row['item'],
                        'titulo' => $row['nombre'],
                        'img' => $row['imagen']
                    ];

                }

                // Cierra la coneccion
                $stmt->close();
            ?>

    <!-- TITULO CAJAS DE MARCAS -->

        <!-- contenedor principal de las cajas de marcas -->
        <section class="disposicion_contenedor" id="seleccionarMarcaCaja">

            <!-- contenedor marco de los elementos de disposicion -->
            <div class="disposicion_items_contenedor">

                <?php
                    $marcas_map = [];
                    foreach ($marcas as $m) {
                        $marcas_map[(string)$m['item']] = $m;
                    }

                    // Mostrar siempre 6 cajas (ajusta 6 si quieres otro número)
                    for ($i = 1; $i <= 6; $i++) {
                        $item = 'empresa_' . $i;

                        // valores por defecto si no hay marca en la BD
                        $titulo = 'Marca sin seleccionar';
                        $img = 'imagenes/inicio_sesion/seguridad/perfil_usuario/programa/subir_producto/agregar_img.png'; // ajusta la ruta a una imagen existente

                        // usar datos desde la BD cuando existan
                        if (isset($marcas_map[$item])) {
                            $titulo = $marcas_map[$item]['titulo'];
                            $img = $marcas_map[$item]['img'];
                        }

                        // si hubo un cambio reciente (POST) sobrescribe
                        if (isset($cambios[$item])) {
                            $titulo = $cambios[$item]['titulo'];
                            $img = $cambios[$item]['img'];
                        }

                        echo '<form method="POST" action="index.php?pagina=programa&modulo=subir_marcas&seccion=seleccionar" class="caja_contenedora" id="caja_' . htmlspecialchars($item) . '">
                                <div class="subtitulo" id="subtitulo_' . htmlspecialchars($item) . '">
                                    <h2>' . htmlspecialchars($titulo) . '</h2>
                                </div>
                                <div class="imagen" id="imagen_' . htmlspecialchars($item) . '">
                                    <img src="' . htmlspecialchars($img) . '" alt="' . htmlspecialchars($titulo) . '" class="logo" id="logo_' . htmlspecialchars($item) . '">
                                </div>
                                <div class="boton" id="boton_' . htmlspecialchars($item) . '">
                                    <input type="text" name="marca_' . htmlspecialchars($item) . '" id="input_' . htmlspecialchars($item) . '" placeholder="Ingresar Nombre Marca">
                                    <button type="submit" class="boton_buscar" data-item="' . htmlspecialchars($item) . '">Buscar</button>
                                    <button type="button" class="boton_guardar" id="botonGuardar_' . htmlspecialchars($item) . '">Guardar</button>
                                    <input type="hidden" name="modalAceptar_' . htmlspecialchars($item) . '" value="1">
                                </div>
                            </form>';
                        }
                ?>
                
            </div>
        
        <!-- TITULO MINIMODAL BOTON GUARDAR -->

            <!-- contenedor del minimodal para posicionar en el viewport -->
            <div class="minimodal_contenedor" id="miniModal">

                <!-- marco contenedor para posicionar los elementos interiores -->  
                <div class="minimodal_contenido">

                    <!-- mensaje de confirmacion -->
                    <p class="minimodal_mensaje">¿Desea confirmar el cambio de marca?</p>

                    <!-- boton aceptar -->
                    <button type="button" class="boton_aceptar" id="modalAceptar">Aceptar</button>

                    <!-- boton cancelar -->
                    <button type="button" class="boton_cancelar" id="modalCancelar">Cancelar</button>

                </div>

            </div>

        </section>


        

        <!-- Llama al archivo JS -->
        <script src="js/inicio_sesion/seguridad/perfil_usuario/programa/subir_marcas/seleccionar_marcas.js"></script>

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
    ------------------------------------------------ FIN seleccionar_marcas .PHP --------------------------------
    ------------------------------------------------------------------------------------------------------------- -->
