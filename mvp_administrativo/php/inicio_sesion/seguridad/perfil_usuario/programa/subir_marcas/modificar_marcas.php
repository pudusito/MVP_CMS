
<!-- ------------------------------------------------------------------------------------------------------------
     ----------------------------------------------- INICIO modificar_marcas .PHP -------------------------------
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
        <title>Tecsol - Subir Marcas</title>
        <!-- Llama al archivo CSS --> 
        <link rel="stylesheet" href="css/inicio_sesion/seguridad/perfil_usuario/programa/subir_marcas/modificar_marcas.css">
    </head>


    <body>

        <!-- TITULO SECCION MODIFICAR MARCAS -->

            <!-- contenedor principal de la seccion -->
            <section class="modificar_marcas_contenedor" id="modificarMarcasContenedor">

                <!-- etiqueta php: -READ- consulta los datos de la tabla -->
                <?php
                
                    // Inicializa la variable de error de búsqueda
                    $modalErrorBuscar = '';

                    // Inicializa la variable $marca con valores vacíos para evitar errores si no se encuentra ninguna marca
                    $marca = ['id' => '', 'nombre' => '', 'imagen' => '', 'descripcion' => ''];

                    // Si se ha enviado un término de búsqueda para buscar una marca por nombre
                    if (isset($_GET['buscar_marca']) && $_GET['buscar_marca'] !== '') {
                        // obtiene marca
                        $buscar = $_GET['buscar_marca'];
                        // prepara la consulta 
                        $stmt = $mysqli->prepare("SELECT id, nombre, imagen, descripcion FROM marcas WHERE nombre LIKE ? LIMIT 1");
                        //  comodines para la consulta 
                        $like = '%' . $buscar . '%';
                        // vincula el parametro de búsqueda a la consulta preparada 
                        $stmt->bind_param("s", $like);
                        // ejecuta la consulta
                        $stmt->execute();
                        // obtiene el resultado de la consulta
                        $result = $stmt->get_result();
                        // si se encuentra una marca con el nombre buscado
                        if ($row = $result->fetch_assoc()) {
                            // almacena los datos de la marca encontrada en la variable $marca
                            $marca = $row;
                        // de caso contrario
                        } else {
                            //muestra un mensaje de error
                            $modalErrorBuscar = "No se encontró ninguna marca con ese nombre.";
                        }
                        //cierra la coneccion
                        $stmt->close();
                    // si no se a enviado un termino de busqueda
                    } else {
                        // Si no hay búsqueda, carga la primera marca de la base de datos
                        $result = $mysqli->query("SELECT id, nombre, imagen, descripcion FROM marcas LIMIT 1");
                        // Si se encuentra al menos una marca
                        if ($row = $result->fetch_assoc()) {
                            // almacena los datos de la primera marca encontrada en la variable $marca
                            $marca = $row;
                        }
                        // libera el resultado de la consulta para liberar recursos del servidor
                        $result->free();
                    }
                ?>

                <!-- etiqueta php: UPDATE - modifica la marca seleccionada -->
                <?php
                    /* variable para almacenar el mensaje de error al modificar una marca */
                    $modalErrorModificar = '';
                
                    /* si se ha enviado el formulario de modificación de marca */
                    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['modificar_marca'])) {
                
                        /* Obtiene los datos del formulario */
                        $id = intval($_POST['id'] ?? 0);
                        /* obtiene el nombre de la marca y si no encuentra deja un string vacio para evitar errores*/
                        $nuevoNombre = trim($_POST['nombre'] ?? '');
                        /* obtiene la descripcion de la marca y si no encuentra deja un string vacio para evitar errores*/
                        $nuevaDescripcion = trim($_POST['descripcion'] ?? '');
                        /* deja la nueva imagen como null hasta ingresar una nueva */
                        $nuevaImagen = null;
                
                        /* Si se subió una nueva imagen */
                        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
                
                            // 
                            $tmp_name = $_FILES['imagen']['tmp_name'];
                            $filename = basename($_FILES['imagen']['name']);
                
                            // define la ruta donde se guardará la imagen, asegurándose de que el nombre del archivo sea único para evitar sobrescribir archivos existentes
                            $ruta = 'imagenes/inicio_sesion/seguridad/perfil_usuario/programa/subir_marcas/' . $filename;
                
                            //  si el archivo y la ruta existen, añade la imagen a la carpeta y actualiza la variable $nuevaImagen con la ruta de la imagen subida
                            if (move_uploaded_file($tmp_name, $ruta)) {
                                // Si se sube correctamente, asigna la ruta a $nuevaImagen para actualizar la base de datos
                                $nuevaImagen = $ruta;
                            // si no se pudo subir la imagen
                            } else {
                                // muestra un mensaje de error
                                $modalErrorModificar = "Error al mover el archivo de imagen.";
                            }
                        }
                
                        /* verificar id válido */
                        if ($id > 0 && !$modalErrorModificar) {
                
                            $campos = [];
                            $tipos = "";
                            $valores = [];
                
                            /* si hay cambios en el nombre */
                            if ($nuevoNombre !== '' && $nuevoNombre !== $marca['nombre']) {
                                $campos[] = "nombre = ?";
                                $tipos .= "s";
                                $valores[] = $nuevoNombre;
                            }


                            /* si hay cambios en la imagen */
                            if ($nuevaImagen !== null && $nuevaImagen !== $marca['imagen']) {
                                $campos[] = "imagen = ?";
                                $tipos .= "s";
                                $valores[] = $nuevaImagen;
                            }
                

                            /* si  hay cambios en la descripcion */
                            if ($nuevaDescripcion !== '' && $nuevaDescripcion !== $marca['descripcion']) {
                                $campos[] = "descripcion = ?";
                                $tipos .= "s";
                                $valores[] = $nuevaDescripcion;
                            }


                            /* si no se modificó nada */
                            if (empty($campos)) {
                
                                // muestra un mensaje de error indicando que no se detectaron cambios para actualizar
                                $modalErrorModificar = "No se detectaron cambios para actualizar.";
                
                            /* de caso contrario, si se detectaron cambios en el formulario */
                            } else {
                
                                /* construir UPDATE dinámico */
                                $sql = "UPDATE marcas SET " . implode(", ", $campos) . " WHERE id = ?";
                                /* el tipo de dato para el ID es entero, por lo que se agrega "i" al final de la cadena de tipos */
                                $tipos .= "i";
                                /* el ID se agrega al final de los valores para el bind_param */
                                $valores[] = $id;
                
                                /* prepara la consulta SQL con los campos que se van a actualizar dinámicamente */
                                $stmt = $mysqli->prepare($sql);
                
                                /* bind dinámico */
                                $stmt->bind_param($tipos, ...$valores);

                                /* si se ejecuta la consulta */
                                if ($stmt->execute()) {
                                    /* cierra la consulta */
                                    $stmt->close();
                                    /* redirecciona a la misma url y añade &exito_modificar al final */
                                    header("Location: index.php?pagina=programa&modulo=subir_marcas&seccion=modificar&exito_modificar");
                                    /* finaliza el bucle para evitar errores */
                                    exit;
                
                                /* si no se ejecuta la consulta */
                                } else {

                                    /* mensaje de error */
                                    $modalErrorModificar = "Error al modificar la marca.";
                                }
                            }
                        }
                    }
                ?>

            <!-- TITULO BUSCADOR MARCA -->

                <!-- etiqueta php: - READ - consulta que trae array de marcas de la bd --> 
                <?php
                    // variable para almacenar los nombres obtenidos en una array
                    $marcas_nombres = [];
                    // variable para almacenar las imagenes obtenidas en una array
                    $marcas_imagenes = [];
                    // variable para almacenar las descripciones obtenidas en una array
                    $marcas_descripciones = [];
                    // consulta que trae los nombres e imagenes de las marcas de la base de datos, se ejecuta solo con el metodo get para evitar que se ejecute al modificar o eliminar una marca
                    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                        // consulta que trae los nombres e imagenes de las marcas de la base de datos
                        $result = $mysqli->query("SELECT nombre, imagen, descripcion FROM marcas");
                        // recorre los resultados de la consulta y almacena los nombres e imagenes en las arrays correspondientes
                        while ($row = $result->fetch_assoc()) {
                            // agrega el nombre de la marca a la array de nombres, escapando caracteres especiales para evitar problemas en JavaScript
                            $marcas_nombres[] = '"' . addslashes($row['nombre']) . '"';
                            // agrega la ruta de la imagen de la marca a la array de imagenes, escapando caracteres especiales para evitar problemas en JavaScript
                            $marcas_imagenes[] = '"' . addslashes($row['imagen']) . '"';
                            // agrega la descripcion de la marca a la array de descripciones, escapando caracteres especiales para evitar problemas en JavaScript
                            $marcas_descripciones[] = '"' . addslashes($row['descripcion']) . '"';
                        }
                    }
                ?>

            <!-- TITULO MINIMODAL MENSAJE DE ERROR BUSCAR MARCA -->

                <!-- etiqueta php: minimodal buscar error -->
                <?php if ($modalErrorBuscar): ?>

                    <!-- contenedor para posicionar en el viewport -->
                    <div class="modal_error_buscar_contenedor" id="modalErrorBuscarContenedor">

                        <!-- marco contenedor para posicionar elementos interiores -->
                        <div class="modal_error_buscar_contenido">

                            <!-- boton cerrar -->
                            <span class="modal_error_buscar_cerrar" id="cerrarModalErrorBuscarCerrar">&times;</span>
                            
                            <!-- mensaje de error -->
                            <p><?php echo htmlspecialchars($modalErrorBuscar); ?></p>

                        </div>
                    </div>
                    
                <?php endif; ?>

                <!-- formulario que permite usar el metodo get para recibir valores -->
                <form class="buscar_marca_caja" id="buscarMarca" method="GET">

                    <!-- campos ocultos:permite al servidor procesar correctamente la solicitud y mostrar los resultados de búsqueda en el contexto adecuado. Es esencial para la funcionalidad de búsqueda dentro de esta sección específica del programa. -->
                    
                    <!-- campo oculto se utiliza para indicar que se esta utilizando la seccion de programa --> 
                    <input type="hidden" name="pagina" value="programa"> 
                    <!-- campo oculto se utiliza para indicar que se está utilizando el módulo de subir marcas -->
                    <input type="hidden" name="modulo" value="subir_marcas">
                    <!--  campo oculto se utiliza para indicar que se está utilizando la sección de modificar marcas -->
                    <input type="hidden" name="seccion" value="modificar">

                    <!-- titulo identificador label de el buscador -->
                    <label for="buscarMarcaInput" class="buscar_marca_label">Buscar Marca:</label>
                    
                    <!-- input de texto para ingresar el nombre de la marca a buscar, el valor del input se mantiene después de enviar el formulario para mostrar la búsqueda realizada -->
                    <input type="text" class="buscar_marca_input" id="buscarMarcaInput" placeholder="Buscar Marca..." name="buscar_marca" value="<?php echo isset($_GET['buscar_marca']) ? htmlspecialchars($_GET['buscar_marca']) : ''; ?>">
                    <!-- boton que envia la consulta para buscar -->
                    <button type="submit" class="buscar_boton" id="buscarBoton">Buscar</button>

                </form>



            <!-- TITULO MODIFICAR CAJA -->

                 <!-- clase contenedora para posicionar, ocultar/mostrar la seccion al presionar los botones -->
                <div class="seccion_modificar_marca" id="seccionModificarMarca">

                    <!-- clase marco contenedora para posicionar los elementos interiores -->
                    <div class="modificar_caja_contenedor" id="modificarCajaContenedor">

                        <!-- formulario que nos permite hacer las consultas -->
                        <form class="modificar_marca_caja" id="modificarMarcaCaja" method="POST" enctype="multipart/form-data">

                            <!-- sirve para distinguir en el servidor que el formulario enviado es el de "modificar marca", 
                                    sirve como identificador de seguridad para distinguir la tabla a consultar en el servidor -->
                            <input type="hidden" name="modificar_marca" value="1">

                            <!-- Este campo oculto se utiliza para enviar el ID de la marca que se va a modificar, lo que permite al servidor identificar correctamente 
                                    qué registro actualizar en la base de datos. Es esencial para la funcionalidad de modificación, ya que sin este ID, 
                                    el servidor no sabría qué marca específica debe ser actualizada con los nuevos datos proporcionados en el formulario. -->
                            <input type="hidden" name="id" value="<?php echo htmlspecialchars($marca['id'] ?? ''); ?>">


                        <!-- TITULO NOMBRE CAJA MODIFICAR -->

                            <!-- contenedor para el nombre de la marca y su input -->
                            <div class="modificar_marca_nombre">

                                <!-- nombre de la marca -->
                                <h2 class="modificar_marca_nombre" id="marcaNombre"> 

                                    <!-- input para modificar el nombre de la marca -->
                                    <input type="text" class="modificar_nombre" id="modificarNombre" name="nombre" placeholder="Ingresar Nombre" value="<?php echo htmlspecialchars($marca['nombre']); ?>">
                                
                                </h2>

                            </div>

                            
                        <!-- TITULO IMAGEN CAJA MODIFICAR-->

                            <!-- contenedor para la imagen de la marca -->
                            <div class="modificar_marca_imagen">

                                <!-- imagen de la marca el src de la imagen se establece dinámicamente con PHP, mostrando una imagen por defecto en caso de error 
                                        o si no se encuentra la marca, y la imagen actual de la marca si está disponible y no hay errores. -->
                                <img class="modificar_imagen" id="modificarMarcaImagen"
                                    src="<?php
                                            $imagenPorDefecto = 'imagenes/inicio_sesion/seguridad/perfil_usuario/programa/subir_marcas/error_img.png';
                                            /* Si se ha intentado buscar una marca y hay un error */
                                            if (isset($_GET['buscar_marca']) && $_GET['buscar_marca'] !== '' && $modalError) {
                                                /* muestra la imagen por defecto */
                                                echo htmlspecialchars($imagenPorDefecto); 
                                            /* si la marca tiene una imagen establecida y no hay errores, muestra la imagen de la marca */
                                            } else {
                                                /* muestra la imagen de la marca */
                                                echo htmlspecialchars($marca['imagen']);
                                            }
                                        ?>"
                                >

                                <!-- input para subir una nueva imagen -->
                                <input type="file" class="modificar_imagen_input" id="modificarImagenInput" name="imagen" accept="image/*">

                            </div>


                        <!-- TITULO MODIFICAR DESCRIPCION CAJA -->

                            <!-- formulario para modificar la descripción de la marca -->
                            <div class="modificar_marca_descripcion" id="modificarMarcaDescripcion">
                            
                                <!-- texarea para modificar la descripcion de la marca, muestra la descripcion de la marca buscada -->
                                <textarea class="modificar_descripcion" id="modificarDescripcion" name="descripcion"><?php echo htmlspecialchars($marca['descripcion']); ?></textarea>

                            </div>



                        <!-- TITULO BOTONES DE LA CAJA -->

                            <!-- contenedor para posicionar los botones de la caja -->
                            <div class="modificar_marca_contenedor" id="marcaGuardar">

                            <!-- TITULO MODIFICAR BOTON GUARDAR MARCA -->

                                <!-- TITULO MINIMODAL MENSAJE DE EXITO MODIFICAR MARCA -->

                                    <!-- etiqueta php: mensaje de exito al modificar marca -->
                                    <?php 
                                        /* si la consulta fue exitosa ejecutamos*/
                                        if (isset($_GET['exito_modificar'])): ?>

                                            <!-- contenedor para posicionar el minimodal en el viewport -->
                                            <div class="modal_exito_modificar_contenedor" id="modalExitoModificarContenedor">

                                                <!-- marco contenedor para posicionar los elementos interiores -->
                                                <div class="modal_exito_modificar_contenido">

                                                    <!-- boton cerrar minimodal -->
                                                    <span class="modal_exito_modificar_cerrar" id="cerrarModalExitoModificarCerrar">&times;</span>

                                                    <!-- mensaje de exito -->
                                                    <p>Marca modificada correctamente.</p>
                                                </div>

                                            </div>

                                    <?php endif; ?>
                                    
                                <!-- TITULO MINIMODAL MENSAJE DE ERROR MODIFICAR MARCA -->
                                    
                                    <!-- etiqueta php: mensaje de error al modificar marca -->
                                    <?php 
                                        /* si la consulta fue exitosa ejecutamos */
                                        if ($modalErrorModificar): ?>

                                        <!-- contenedor par aposicionar el minimodal en el viewport -->
                                        <div class="modal_error_modificar_contenedor" id="modalErrorModificarContenedor">

                                            <!-- marco contenedor para posicionar los elementos interiores -->
                                            <div class="modal_error_modificar_contenido">

                                                <!-- boton cerrar minimodal -->
                                                <span class="modal_error_modificar_cerrar" id="cerrarModalErrorModificarCerrar">&times;</span>

                                                <!-- mensaje de error -->
                                                <p><?php echo htmlspecialchars($modalErrorModificar); ?></p>

                                            </div>

                                        </div>

                                    <?php endif; ?>

                                <!-- boton tipo submit que envia los nuevos cambios a la base de datos-->
                                <button type="submit" class="modificar_guardar" id="modificarBoton" name="accion" value="guardar">Guardar</button>


                            <!-- TITULO MODIFICAR BOTON ELIMINAR MARCA -->

                                <!-- etiqueta php: DELETE - elimina la marca seleccionada -->
                                <?php
                                    /*  variable para guardar el mensaje de error */
                                    $modalErrorEliminar = '';
                                    // Cambia la condición para usar el botón con name="accion" value="eliminar"
                                    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'eliminar') {
                                        /* Obtiene el ID de la marca a eliminar, asegurándose de que sea un entero válido */
                                        $id = intval($_POST['id'] ?? 0);
                                        /* si el id es valido */
                                        if ($id) {
                                            /* prepara la consulta para eliminar la marca */
                                            $stmt = $mysqli->prepare("DELETE FROM marcas WHERE id = ?");
                                            /* vincula el parametro id */
                                            $stmt->bind_param("i", $id);
                                            /* si ejecuta la consulta */
                                            if ($stmt->execute()) {
                                                /* cierra la coneccion */
                                                $stmt->close();
                                                /* redirecciona a la misma url y añade &exito_eliminar al final */
                                                header("Location: index.php?pagina=programa&modulo=subir_marcas&seccion=modificar&exito_eliminar");
                                                /* salimos para evitar errores */
                                                exit;
                                            /* si no se ejecuta la consulta */
                                            } else {
                                                /* mostramos un mensaje de error */
                                                $modalErrorEliminar = "Error al eliminar una marca.";
                                            }
                                        /* si no se proporcionó un ID válido */
                                        } else {
                                            /* mostramos un mensaje de error */
                                            $modalErrorEliminar = "Error: No se proporcionó un ID válido.";
                                        }
                                    }
                                ?>
    
                            <!-- TITULO MINIMODAL MENSAJE DE EXITO ELIMINAR MARCA -->

                                <!-- etiqueta php: mensaje de exito al eliminar marca -->
                                <?php 
                                    /* si la consulta fue exitosa ejecutamos */
                                    if (isset($_GET['exito_eliminar'])): ?>

                                        <!-- contenedor para posicionar en el viewport -->
                                        <div class="modal_exito_eliminar_contenedor" id="modalExitoEliminarContenedor">

                                            <!-- marco contenedor para posicionamiento interno del contenido -->
                                            <div class="modal_exito_eliminar_contenido">

                                                <!-- boton cerrar minimodal -->
                                                <span class="modal_exito_eliminar_cerrar" id="cerrarModalExitoEliminarCerrar">&times;</span>

                                                <!-- mensaje de exito -->
                                                <p>Marca eliminada correctamente.</p>
                                            </div>
                                        </div>
                                <?php endif; ?>
                                    
                                    
                            <!-- TITULO MINIMODAL MENSAJE DE ERROR ELIMINAR MARCA -->

                                <!-- etiqueta php: mensaje de error al eliminar marca -->
                                <?php 
                                    /* si la consulta fue exitosa ejecutamos */
                                    if ($modalErrorEliminar): ?>

                                    <!-- contenedor para posicionar en el viewport -->
                                    <div class="modal_error_eliminar_contenedor" id="modalErrorEliminarContenedor">
                                        
                                        <!-- marco contenedor para posicionamiento interno del contenido -->
                                        <div class="modal_error_eliminar_contenido">
                                            <!-- boton cerrar minimodal -->
                                            <span class="modal_error_eliminar_cerrar" id="cerrarModalErrorEliminarCerrar">&times;</span>
                                            <!-- mensaje de error -->
                                            <p><?php echo htmlspecialchars($modalErrorEliminar); ?></p>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <!-- boton eliminar que permite eliminar una marca -->
                                <button type="button" class="modificar_eliminar" id="eliminarBoton">Eliminar</button>

                            </div>

                        </form>

                    </div>

                </div>



            <!-- TITULO MINIMODAL DE CONFIRMACION ELIMINAR MARCA -->

                <!-- contenedor para minimodal de confirmación para eliminar marca -->
                <div class="modal_confirmar_eliminar_contenedor" id="modalConfirmarEliminarContenedor">

                    <!-- marco contenedor para posicionamiento interno del contenido -->
                    <div class="modal_confirmar_eliminar_contenido">

                        <!-- boton cerrar minimodal -->
                        <span class="modal_confirmar_eliminar_cerrar" id="cerrarModalConfirmarEliminar">&times;</span>
                        <!-- mensaje de confirmacion -->
                        <p>¿Estás seguro que deseas eliminar esta marca?</p>
                        <!-- boton aceptar eliminar -->
                        <button class="modificar_eliminar" id="confirmarEliminarBtn">Eliminar</button>
                        <!-- boton cancelar eliminar-->
                        <button class="modificar_guardar" id="cancelarEliminarBtn">Cancelar</button>

                    </div>

                </div>

            </section>


            <!-- Etiqueta script que define las variables JavaScript con los datos de marcas obtenidos de la base de datos, es necesario aqui ya que obtenemos los datos desde la consulta
                 y permite su uso en el archivo JS para funcionalidades como búsqueda y visualización dinámica de marcas. -->
            <script>
                var MARCAS_NOMBRES = [<?php echo implode(',', $marcas_nombres); ?>];
                var MARCAS_IMAGENES = [<?php echo implode(',', $marcas_imagenes); ?>];
                var MARCAS_DESCRIPCIONES = [<?php echo implode(',', $marcas_descripciones); ?>];
            </script>

        <!-- Llama al archivo JS -->
        <script src="js/inicio_sesion/seguridad/perfil_usuario/programa/subir_marcas/modificar_marcas.js"></script>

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
    ------------------------------------------------ FIN modificar_marcas .PHP ----------------------------------
    ------------------------------------------------------------------------------------------------------------- -->
