
<!-- ------------------------------------------------------------------------------------------------------------
     ----------------------------------------------- INICIO empresa_6 .PHP --------------------------------------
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
        <title>Tecsol - Empresa 6</title>
        <!-- Llama al archivo CSS --> 
        <link rel="stylesheet" href="css/programa/productos/item/empresa_6.css">
    </head>


    <body>
        
        <!-- TITULO SECCION EMPRESA 6 -->

            <!-- contenedor seccion necesario para posicionar los elementos interiores -->
            <section class="empresa_6_contenedor">


                <!-- etiqueta php: -READ- consulta para obtener el marca_id desde marcas_seleccionadas usando el nombre de la marca en la url-->
                <?php
                    // asegura que marca id sea null por defecto para evitar errores en caso de que no se encuentre la marca o no se pase el parametro por url
                    $marca_id = null;
                    // variables para almacenar el nombre de la marca obtenida desde la tabla marcas
                    $nombre_marca = '';
                    // variable para almacenar la descripcion de la marca obtenida desde la tabla marcas
                    $descripcion_marca = '';

                    // verifica que se haya pasado el parametro item por url y que no esté vacío
                    if (isset($_GET['item']) && $_GET['item'] !== '') {
                        // obtiene el nombre de la marca desde el parametro item de la url y lo limpia para evitar problemas de seguridad
                        $nombre_marca_url = trim($_GET['item']);
                        // Buscar el marca_id en la tabla marcas usando el nombre
                        $stmt = $mysqli->prepare("SELECT id, nombre, descripcion FROM marcas WHERE LOWER(nombre) = LOWER(?) LIMIT 1");
                        // vincula el parametro del nombre de la marca a la consulta preparada
                        $stmt->bind_param("s", $nombre_marca_url);
                        // ejecuta la consulta
                        $stmt->execute();
                        // obtiene el resultado de la consulta
                        $result = $stmt->get_result();

                        // verifica si se encontró una marca con ese nombre
                        if ($row = $result->fetch_assoc()) {
                            // si se encontró, almacena el id de la marca en $marca_id 
                            $marca_id = $row['id'];
                            // almacena el nombre de la marca obtenido desde la tabla marcas
                            $nombre_marca = $row['nombre'];
                            // almacena la descripcion de la marca obtenido desde la tabla marcas 
                            $descripcion_marca = $row['descripcion'];
                        }
                        // cierra la consulta preparada para liberar recursos
                        $stmt->close();
                    }
                ?>

                <!-- etiqueta php: -READ- consulta para obtener el total de productos de la marca seleccionada(para paginacion)-->
                <?php
                    // variables para paginacion
                    $total_productos = 0;
                    // variable para calcular el total de paginas necesarias segun la cantidad de productos y el maximo de cajas por pagina
                    $total_paginas = 1;
                    // variable para definir el maximo de cajas por pagina
                    $max_cajas = 6;
                    // variable para calcular el offset de la consulta segun la pagina actual y el maximo de cajas por pagina
                    $page = isset($_GET['page']) ? intval($_GET['page']) : 1;
                    // calcula el offset para la consulta SQL segun la pagina actual y el maximo de cajas por pagina
                    $offset = ($page - 1) * $max_cajas;

                    // verifica que se haya encontrado el marca_id para evitar errores en caso de que no se encuentre la marca o no se pase el parametro por url
                    if ($marca_id !== null) {
                        // prepara la consulta para contar el total de productos de la marca seleccionada
                        $stmt_total = $mysqli->prepare("SELECT COUNT(*) as total FROM productos WHERE marca_id = ?");
                        // vincula el parametro del marca_id a la consulta preparada
                        $stmt_total->bind_param("i", $marca_id);
                        // ejecuta la consulta
                        $stmt_total->execute();
                        // obtiene el resultado de la consulta
                        $result_total = $stmt_total->get_result();
                        // almacena el total de productos obtenido desde la consulta
                        $row_total = $result_total->fetch_assoc();
                        // calcula el total de paginas necesarias segun la cantidad de productos y el maximo de cajas por pagina
                        $total_productos = $row_total['total'];
                        // calcula el total de paginas necesarias segun la cantidad de productos y el maximo de cajas por pagina, usando ceil para redondear hacia arriba en caso de que no sea un numero entero
                        $total_paginas = ceil($total_productos / $max_cajas);
                        // cierra la consulta preparada para liberar recursos
                        $stmt_total->close();
                    }
                ?>

                <!-- etiqueta php: -READ- consulta para obtener los productos ya paginados -->
                <?php
                    // variable para almacenar el resultado de la consulta de productos paginados
                    $resultado_productos = null;

                    // verifica que se haya encontrado el marca_id para evitar errores en caso de que no se encuentre la marca o no se pase el parametro por url
                    if ($marca_id !== null) {

                        // prepara la consulta para obtener los productos de la marca seleccionada ya paginados usando el maximo de cajas por pagina y el offset calculado segun la pagina actual
                        $stmt_prod = $mysqli->prepare("
                            SELECT id, codigo, titulo, subtitulo, descripcion, imagen, tabla, mostrar_tabla, creado_en
                            FROM productos
                            WHERE marca_id = ?
                            ORDER BY id ASC
                            LIMIT ? OFFSET ?
                        ");

                        // vincula los parametros del marca_id, maximo de cajas por pagina y offset a la consulta preparada
                        $stmt_prod->bind_param("iii", $marca_id, $max_cajas, $offset);
                        // ejecuta la consulta
                        $stmt_prod->execute();

                        // obtiene el resultado de la consulta y lo almacena 
                        $resultado_productos = $stmt_prod->get_result();
                    }
                ?>

            
            <!-- TITULO TEXTO DESCRIPTIVO EMPRESA 6 -->

                <!-- etiqueta php: si hay una descripcion para la marca en la base de datos, muestra la descripcion -->
                <?php if (!empty($descripcion_marca)): ?>
                    <!-- contenedor del parrafo descriptivo -->
                    <p class="empresa_6_texto">
                        <!-- parrafo descriptivo obtenido desde la bd -->
                        <?php echo htmlspecialchars($descripcion_marca); ?>
                    </p>

                <!-- etiqueta php: si no hay una descripcion para la marca en la base de datos, muestra un mensaje de error -->
                <?php else: ?>
                    <!-- contenedor del mensaje de error -->
                    <div class="error_descripcion">
                        <!-- mensaje de error -->
                        No hay descripción disponible para esta marca.
                    </div>

                <!-- finaliza la sentencia de control de flujo  -->
                <?php endif; ?>
   


            <!-- TITULO TITULO CAJAS EMPRESA 6 -->

                <!-- subtitulo de productos a disposición -->
                <h2 class="empresa_6_titulo"> PRODUCTOS A SU DISPOSICIÓN </h2>


                
            <!-- TITULO CAJAS EMPRESA 6 -->

                <!-- contenedor de productos para posicionar y separar las cajas -->
                <div class="empresa_6_items_contenedor">

                    <?php

                    // verifica si se obtuvieron productos para la marca seleccionada y si el resultado tiene filas
                    if ($resultado_productos && $resultado_productos->num_rows > 0) {

                        // recorre el resultado de productos paginados y genera el HTML para cada producto usando los datos obtenidos desde la consulta 
                        while ($producto = $resultado_productos->fetch_assoc()) {

                            // Extrae la primera imagen
                            $img = $producto['imagen'];
                            if (strpos($img, ',') !== false || strpos($img, "\n") !== false) {
                                $imagenes_array = preg_split("/,\s*\n|\n|\r\n?/", $img);
                                $img = trim($imagenes_array[0]);
                            }

                            echo '<div class="empresa_6_caja">

                                    <div class="empresa_6_cajatitulo">'
                                    .htmlspecialchars($producto['titulo']).
                                    '</div>

                                    <div class="empresa_6_imagen">
                                        <img src="'.htmlspecialchars($img).'" 
                                             alt="'.htmlspecialchars($producto['titulo']).'">
                                    </div>

                                    <div class="empresa_6_boton">

                                        <button class="empresa_6_ver_mas"

                                            data-titulo="'.htmlspecialchars($producto['titulo']).'"
                                            data-subtitulo="'.htmlspecialchars($producto['subtitulo']).'"
                                            data-img="'.htmlspecialchars($producto['imagen']).'"
                                            data-creado_en="'.htmlspecialchars($producto['creado_en']).'"
                                            data-codigo="'.htmlspecialchars($producto['codigo']).'"
                                            data-descripcion="'.htmlspecialchars($producto['descripcion']).'"
                                            data-ficha="'.htmlspecialchars(base64_encode($producto['tabla']), ENT_QUOTES, 'UTF-8').'"
                                            data-mostrar_tabla="'.htmlspecialchars($producto['mostrar_tabla']).'">

                                            Ver más

                                        </button>

                                    </div>

                                </div>';
                        }
                        // cierra la consulta preparada de productos(ya paginados) para liberar recursos
                        $stmt_prod->close();
                    /* si no hay productos muestra un mensaje de error */
                    } else {
                        echo "<div class='error_producto'>No hay productos para esta marca.</div>";
                    }

                    ?>

                </div>



            <!-- TITULO PAGINADOR -->
                <?php
                    // muestra el paginador solo si hay mas de una pagina de productos
                    if ($total_paginas > 1) {
                    echo '<div class="empresa_6_paginador">';
                        // muestra el enlace de pagina anterior solo si no estamos en la primera pagina
                        if ($page > 1) {
                        echo '<a href="index.php?pagina=productos&item='.urlencode($nombre_marca).'&page='.($page-1).'">&laquo; Anterior</a>';
                        }
                        // muestra los enlaces de las paginas numeradas
                        for ($i = 1; $i <= $total_paginas; $i++) {
                        // resalta la pagina activa con una clase CSS diferente
                        $active = ($i == $page) ? 'class="active"' : '';
                        echo '<a href="index.php?pagina=productos&item='.urlencode($nombre_marca).'&page='.$i.'" '.$active.'>'.$i.'</a>';
                        }
                        // muestra el enlace de pagina siguiente solo si no estamos en la ultima pagina
                        if ($page < $total_paginas) {
                        echo '<a href="index.php?pagina=productos&item='.urlencode($nombre_marca).'&page='.($page+1).'">Siguiente &raquo;</a>';
                        }
                    echo '</div>';
                    }
                ?>


            
            <!-- TITULO MODAL EMPRESA 6 -->

                <!-- clase Modal para mostrar y ocultar el modal -->
                <div class="empresa_6_modal" id="empresa_6Modal">


                <!-- TITULO MARCO MODAL EMPRESA 6 -->
                 
                    <!-- clase para posicionar y separar, y darle un marco a los elementos interiores -->
                        <div class="empresa_6_modal_contenido" id="empresa_6Modal_contenido">
                        

                        <!-- TITULO BOTON CERRAR MODAL -->

                            <!-- boton para cerrar el modal -->
                            <span class="empresa_6_modal_cerrar">&times;</span>


                        <!-- TITULO CODIGO MODAL -->

                            <!-- codigo del producto -->
                            <p class="empresa_6_modal_codigo">

                                <!-- texto label identificador del codigo del producto -->
                                <span class="codigo_label">codigo:</span>

                                <!-- codigo del producto -->
                                <span id="empresa_6ModalCodigo"></span>

                            </p>

                        
                        <!-- TITULO TITULO MODAL -->

                            <!-- titulo del modal -->
                            <h2 class="empresa_6_modal_titulo" id="empresa_6ModalTitulo"></h2>



                        <!-- TITULO SUBTITULO MODAL -->

                            <!-- subtitulo contenedor del modal -->
                            <div class="empresa_6_subtitulo_contenedor">

                                <!-- marco contenedor para evitar desbordamiento al expandir texto -->
                                <div class="empresa_6_subtitulo_marco">
                                
                                    <!-- texto parrafo del subtitulo del modal -->
                                    <p class="empresa_6_modal_subtitulo" id="empresa_6ModalSubtitulo"></p>

                                    <!-- boton para mostrar y ocultar el texto excedente de X lineas -->
                                    <span class="boton_mas_subtitulo" id="botonMasSubtitulo"></span>

                                </div>

                            </div>



                        <!-- TITULO IMAGEN MODAL -->

                            <!-- contenedor para la imagen del modal y su carrusel de miniaturas -->
                            <div class="empresa_6_modal_imagen_contenedor">

                                <!-- marco para la imagen del modal -->
                                <div class="empresa_6_modal_imagen_marco">

                                    <!-- contenedor de la imagen para evitar desborde -->
                                    <div class="empresa_6_img_contenedor">
           
                                        <!-- imagen del modal -->
                                        <img class="empresa_6_modal_imagen" id="empresa_6ModalImg" src="">

                                    </div>

                                </div>
                                
                                <!-- botones del carrusel -->
                                <div class="carrusel_contenedor">

                                        <!-- botón anterior imagen -->
                                        <button class="carrusel_anterior" id="boton_anterior" style="display:none;">&#10094;</button>

                                        <!-- contenedor de las imágenes del carrusel -->
                                        <div class="carrusel_imagenes" id="carruselImagenes">

                                            <!-- Las miniaturas se insertan dinámicamente con JS desde data-img -->

                                        </div>

                                        <!-- boton siguiente imagen -->
                                        <button class="carrusel_siguiente" id="boton_siguiente" style="display:none;">&#10095;</button>
                                </div>
                                
                            </div>
                        

                        <!-- TITULO DESCRIPCION MODAL -->

                            <!-- descripcion del modal -->
                            <div class="empresa_6_descripcion_contenedor">

                                <!-- clase contenedora para el texto descriptivo del modal y su boton más -->
                                <div class="empresa_6_descripcion_texto">

                                    <!-- texto desccriptivo parrafo del modal -->
                                    <p class="empresa_6_modal_descripcion" id="empresa_6ModalDescripcion"></p>

                                    <!-- boton para mostrar y ocultar el texto excedente de X lineas -->
                                    <span class="boton_mas_descripcion" id="botonMasDescripcion"></span>
                                
                                </div>

                            <!-- TITULO TABLA FICHA TECNICA -->

                                    <!-- tabla de ficha tecnica generada dinamicamente -->
                                    <div class="empresa_6_modal_ficha_tecnica" id="empresa_6ModalFicha" >
                                        <!-- La ficha técnica se inserta dinámicamente con JS desde data-ficha (abb_productos.tabla, Base64) -->
                                    </div>

                                
                            </div>


                        <!-- TITULO CREADO EN MODAL -->

                            <!-- fecha de creación del modal -->
                            <div class="empresa_6_modal_creado_en">

                                <!-- texto label para identificar la fecha de ingreso-->
                                <span class="codigo_label">creado en:</span>

                                <!-- fecha de ingreso  -->
                                <span class="codigo" id="empresa_6ModalCreadoEn"></span>
                            </div>
                            

                        </div>

                    </div>

                </div>

            </section>




        <!-- Llama al archivo JS -->
        <script src="js/programa/productos/item/empresa_6.js"></script>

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
    ------------------------------------------------ FIN empresa_6 .PHP -----------------------------------------
    ------------------------------------------------------------------------------------------------------------- -->
