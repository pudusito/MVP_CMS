
<!-- ------------------------------------------------------------------------------------------------------------
     ----------------------------------------------- INICIO agregar_marcas .PHP ---------------------------------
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
        <title>Tecsol - Agregar Marcas</title>
        <!-- Llama al archivo CSS --> 
        <link rel="stylesheet" href="css/inicio_sesion/seguridad/perfil_usuario/programa/subir_marcas/agregar_marcas.css">
    </head>


    <body>

        <!-- TITULO SECCION AGREGAR CAJA -->

            <!-- contenedor principal de toda la seccion -->
            <section class="agregar_marcas_contenedor" id="agregarMarcasContenedor">


            <!-- TITULO CONSULTAS FORMULARIO AGREGAR MARCAS -->

                <!-- etiqueta php: CREATE- consulta para guardar marcas en el modulo agregar marcas -->
                <?php 
                    // Variable para almacenar mensajes de error al crear una marca 
                    $modalErrorCrear = '';
                    // Verifica si se ha enviado el formulario de agregar marca
                    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['agregar_marca'])) {
                        // obtiene el nombre de la marca del formulario, o asigna una cadena vacía si no se proporciona
                        $nombre = $_POST['nombre'] ?? '';
                        $descripcion = $_POST['descripcion'] ?? '';
                        // Verifica que se haya proporcionado un nombre y que se haya subido una imagen sin errores
                        if ($nombre && isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
                            // Obtiene la ruta temporal del archivo subido, el nombre original del archivo y define la ruta de destino para guardar la imagen
                            $tmp_name = $_FILES['imagen']['tmp_name'];
                            // Obtiene el nombre del archivo subido y define la ruta donde se guardará la imagen en el servidor
                            $filename = basename($_FILES['imagen']['name']);
                            // Define la ruta de destino para guardar la imagen en el servidor
                            $ruta = 'imagenes/inicio_sesion/seguridad/perfil_usuario/programa/subir_marcas/' . $filename;
                            // Intenta mover el archivo subido a la ruta de destino
                            if (move_uploaded_file($tmp_name, $ruta)) {
                                // Prepara una consulta SQL para insertar el nombre y la ruta de la imagen en la tabla "marcas"
                                $stmt = $mysqli->prepare("INSERT INTO marcas (nombre, imagen, descripcion) VALUES (?, ?, ?)");
                                // Vincula los parámetros de la consulta SQL con las variables $nombre y $ruta, indicando que ambos son cadenas de texto
                                $stmt->bind_param("sss", $nombre, $ruta, $descripcion);
                                // Ejecuta la consulta SQL para insertar la nueva marca en la base de datos
                                $stmt->execute();
                                // Cierra la declaración preparada para liberar recursos
                                $stmt->close();
                                // Redirige al usuario a la misma página con un parámetro de éxito en la URL para mostrar un mensaje de éxito
                                header("Location: index.php?pagina=programa&modulo=subir_marcas&seccion=agregar&exito_crear");
                                // Termina la ejecución del script después de redirigir para evitar que se ejecute código adicional
                                exit;
                            // Si ocurre un error al mover el archivo subido
                            } else {
                                // asigna un mensaje de error a la variable $modalErrorCrear para mostrarlo en la interfaz
                                $modalErrorCrear = "Error al subir una marca.";
                            }
                        // Si no se proporcionó un nombre válido para la marca
                        } elseif (!$nombre) {
                            // asigna un mensaje de error a la variable $modalErrorCrear para mostrarlo en la interfaz indicando que no se proporcionó un nombre válido
                            $modalErrorCrear = "Error: no se proporcionó un nombre válido.";
                        // Si no se proporcionó una imagen válida o hubo un error al subir la imagen
                        } elseif (!isset($_FILES['imagen']) || $_FILES['imagen']['error'] !== UPLOAD_ERR_OK) {
                            // asigna un mensaje de error a la variable $modalErrorCrear para mostrarlo en la interfaz indicando que no se proporcionó una imagen válida
                            $modalErrorCrear = "Error: No se proporcionó una imagen válida.";
                        }
                    }
                ?>


            <!-- TITULO MINOMODAL MENSAJE EXITO CREAR MARCA -->

                <!-- etiqueta php: mensaje de exito al crear marca -->
                <?php
                // Verifica si el parámetro de éxito "exito_crear" está presente en la URL para mostrar un mensaje de éxito al crear una marca
                if (isset($_GET['exito_crear'])): ?>
                
                    <!-- contenedor para posicionar el modal en el viewport -->
                    <div class="modal_exito_crear_contenedor" id="modalExitoCrearContenedor">
                        <!-- marco contenedor para posicionar los elementos interiores -->
                        <div class="modal_exito_crear_contenido">
                            <!-- botón de cerrar -->
                            <span class="modal_exito_crear_cerrar" id="cerrarModalExitoCrearCerrar">&times;</span>
                            <!-- mensaje de éxito al crear una marca -->
                            <p>Marca agregada correctamente.</p>
                        </div>
                    </div>
                <!-- fin de etiqueta php if -->
                <?php endif; ?>

                
            <!-- TITULO MINIMODAL MENSAJE ERROR CREAR MARCA -->
                
                <!-- etiqueta php: mensaje de error al crear marca -->
                <?php if ($modalErrorCrear): ?>
                    <!-- contenedor para posicionar el modal en el viewport -->
                    <div class="modal_error_crear_contenedor" id="modalErrorCrearContenedor">
                        <!-- marco contenedor para posicionar los elementos interiores -->
                        <div class="modal_error_crear_contenido">
                            <!-- boton de cerrar -->
                            <span class="modal_error_crear_cerrar" id="cerrarModalErrorCrearCerrar">&times;</span>
                            <!-- mensaje de error al crear una marca -->
                            <p><?php echo htmlspecialchars($modalErrorCrear); ?></p>
                        </div>
                    </div>
                <!-- fin de etiqueta php if -->
                <?php endif; ?>

            
                <!-- etiqueta php: READ - consulta para leer las marcas por nombre e id y mostrarlas en la caja -->
                <?php
                    // Array de marcas
                    $marcas = [];
                    // Consulta para obtener todas las marcas de la base de datos, incluyendo su id, nombre e imagen
                    $result = $mysqli->query("SELECT id, nombre, imagen FROM marcas");
                    // Si la consulta devuelve resultados
                    if ($result) {
                        // Recorre cada fila del resultado y
                        while ($row = $result->fetch_assoc()) {
                            // Almacena cada marca como un array asociativo con sus datos (id, nombre e imagen) en el array $marcas
                            $marcas[] = $row;
                        }
                        $result->free();
                    }
                    // Muestra la caja segun su id, si no se especifica muestra la primera caja
                    $id_marca = isset($_GET['id']) ? intval($_GET['id']) : $marcas[0]['id'];
                        // Variable para almacenar la marca encontrada, se inicializa con la primera marca del array para mostrarla por defecto en caso de que no se encuentre ninguna marca con el id especificado
                        $marca = $marcas[0];
                        // Recorre el array de marcas para encontrar la marca que coincide con el id especificado en la URL y asignarla a la variable $marca para mostrarla en la caja correspondiente
                        foreach ($marcas as $marca) {
                            // Verifica si el id de la marca coincide con el id especificado en la URL
                            if ($marca['id'] == $id_marca) {
                                // asigna esa marca a la variable $marca para mostrarla en la caja correspondiente
                                $marca = $marca;
                                // se rompe el ciclo para evitar seguir buscando
                                break;
                            }
                        }
                ?>

            
            <!-- TITULO FORMULARIO AGREGAR MARCAS -->

                <!-- clase contenedora para posicionar, ocultar/mostrar la seccion al presionar los botones -->
                <form method="POST" class="seccion_agregar_marca" id="seccionAgregarMarca" enctype="multipart/form-data">

                    <!-- etiqueta php: READ - consulta para buscar las marcas y mostrarlas en el input de busqueda -->
                    <?php
                        // Variable para almacenar la marca encontrada, se inicializa con valores vacíos para evitar errores si no se encuentra ninguna marca
                        $marca = ['nombre' => '', 'imagen' => ''];
                        // Verifica si se ha enviado un término de búsqueda para buscar una marca por nombre
                        if (isset($_GET['buscar_marca']) && $_GET['buscar_marca'] !== '') {
                            // obtiene la marca buscada del formulario, o asigna una cadena vacía si no se proporciona
                            $buscar = $_GET['buscar_marca'];
                            // Prepara una consulta SQL para buscar una marca por nombre utilizando un operador LIKE para permitir coincidencias parciales
                            $stmt = $mysqli->prepare("SELECT id, nombre, imagen FROM marcas WHERE nombre LIKE ? LIMIT 1");
                            // Vincula el parámetro de la consulta SQL con la variable $buscar, agregando comodines para permitir coincidencias parciales
                            $like = '%' . $buscar . '%';
                            // busca la marca en la base de datos
                            $stmt->bind_param("s", $like);
                            // ejecuta la consulta
                            $stmt->execute();
                            // obtiene el resultado
                            $result = $stmt->get_result();
                            // si la fila contiene resultados
                            if ($row = $result->fetch_assoc()) {
                                // almacenamos en la variable
                                $marca = $row;
                            // de caso contrario
                            } else {
                                // muestra un mensaje de error
                                $modalErrorCrear = "No se encontró ninguna marca con ese nombre.";
                            }
                            // cierra la coneccion
                            $stmt->close();
                        // Si no se ha enviado un término de búsqueda, muestra la primera marca por defecto
                        } else {
                            // consulta para obtener la primera marca de la base de datos para mostrarla en la caja por defecto
                            $result = $mysqli->query("SELECT id, nombre, imagen FROM marcas LIMIT 1");
                            // si la fila contiene resultados
                            if ($row = $result->fetch_assoc()) {
                                // almacenamos en la variable
                                $marca = $row;
                            }
                            // libera el resultado para liberar recursos
                            $result->free();
                        }
                    ?>

                    <!-- sirve para distinguir en el servidor que el formulario enviado es el de "agregar marca", sirve como identificador de seguridad para distinguir la tabla a consultar en el servidor -->
                    <input type="hidden" name="agregar_marca" value="1">


                <!-- TITULO AGREGAR CAJA -->

                    <!-- clase marco contenedor para la caja -->
                    <div class="agregar_marca_caja" id="agregarMarcaCaja">


                    <!-- TITULO AGREGAR NOMBRE CAJA -->

                        <!-- contenedor para posicionar el titulo -->
                        <div class="agregar_marca_nombre" id="marcaNombre">

                            <!-- input para ingresar un nombre de marca --> 
                            <input type="text" class="agregar_nombre" id="agregarNombre" name="nombre" placeholder="Ingresar Nombre" value="">
                        </div>


                    <!-- TITULO AGREGAR IMAGEN CAJA -->

                        <!-- contenedor para posicionar la imagen -->
                        <div class="agregar_marca_imagen">

                            <!-- imagen -->
                            <img class="agregar_imagen" id="marcaImagen" src="imagenes/inicio_sesion/seguridad/perfil_usuario/programa/subir_marcas/agregar_img.png">

                            <!-- input para agregar nueva imagen -->
                            <input type="file" class="agregar_imagen_input" id="agregarImagen" name="imagen" accept="image/*">
                        </div>


                    <!-- TITULO AGREGAR DESCRIPCION CAJA -->
                        <div class="agregar_marca_descripcion" id="marcaDescripcion">
                            <textarea class="agregar_descripcion" id="agregarDescripcion" name="descripcion" placeholder="Ingresar Descripción"></textarea>
                        </div>


                    <!-- TITULO AGREGAR BOTON GUARDAR CAJA -->

                        <!-- contenedora para posicionar el boton -->
                        <div class="agregar_marca_guardar" id="marcaGuardar">

                            <!-- boton tipo submit para guardar los datos -->
                            <button type="submit" class="agregar_guardar" id="agregarBoton">Guardar</button>
                        </div>

                    </div>

                </form>

            </section>


        <!-- Llama al archivo JS -->
        <script src="js/inicio_sesion/seguridad/perfil_usuario/programa/subir_marcas/agregar_marcas.js"></script>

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
    ------------------------------------------------ FIN agregar_marcas .PHP ------------------------------------
    ------------------------------------------------------------------------------------------------------------- -->
