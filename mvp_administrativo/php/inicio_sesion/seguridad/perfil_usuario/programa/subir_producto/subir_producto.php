
<!-- ------------------------------------------------------------------------------------------------------------
     ----------------------------------------------- INICIO subir_producto .PHP ---------------------------------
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
        <title>Tecsol - Subir Producto </title>
    
        <!-- Llama al archivo CSS --> 
        <link rel="stylesheet" href="css/inicio_sesion/seguridad/perfil_usuario/programa/subir_producto/subir_producto.css">
    </head>
    
    
    <body>
            <!-- etiqueta php: obtiene la seccion activa -->
            <?php
                $seccion = $_GET['seccion'] ?? null; 
            ?>

        <!-- TITULO SECCION DE BOTONES -->

            <div class="botones_seccion_contenedor" id="botonesSeccionContenedor">

                <!-- TITULO BOTON SECCION AGREGAR PRODUCTO -->

                    <!-- boton con referencia a la seccion y verifica si la seccion esta activa -->
                    <a href="?seccion=agregar" class="agregar_producto <?php echo ($seccion === 'agregar') ? 'activo' : ''; ?>" id="agregarProducto"
                        >Agregar Producto 
                        <!-- salto de linea para posicionar imagen bajo el texto-->
                        </br>
                        <!-- imagen para el boton -->
                        <img src="imagenes/inicio_sesion/seguridad/perfil_usuario/programa/subir_producto/agregar.png">
                    </a>


                <!-- TITULO BOTON SECCION MODIFICAR PRODUCTO -->

                    <!-- boton con referencia a la seccion y verifica si la seccion esta activa -->
                    <a href="?seccion=modificar" class="modificar_producto <?php echo ($seccion === 'modificar') ? 'activo' : ''; ?>" id="modificarProducto"
                        >Modificar Productos 
                        <!-- salto de linea para posicionar imagen bajo el texto-->
                        </br>
                        <!-- imagen para el boton -->
                        <img src="imagenes/inicio_sesion/seguridad/perfil_usuario/programa/subir_producto/modificar.png">
                    </a>

            </div>




        <!-- TITULO TITULO SECCION AGREGAR PRODUCTO -->

            <!-- etiqueta php:  verifica la seccion activa para mostrar el titulo correspondiente -->
            <?php if ($seccion === 'agregar'): ?>

                <!-- titulo de la seccion -->
                <h1 class="titulo_agregar_producto" id="tituloAgregarProducto">Agregar Producto</h1>
            
        <!-- TITULO TITULO SECCION MODIFICAR PRODUCTO -->

                <!-- etiqueta php:  verifica la seccion activa para mostrar el titulo correspondiente -->
                <?php elseif ($seccion === 'modificar'): ?>

                <!-- titulo de la seccion -->
                <h1 class="titulo_modificar_producto" id="tituloModificarProducto">Modificar Producto</h1>

            <!-- Fin de etiqueta if, Si no es ninguna de las secciones anteriores, no muestra ningún titulo -->
            <?php endif; ?>



            <!-- etiqueta php: incluye el contenido segun seccion activa -->
            <?php
                if(isset($_GET['seccion'])) {
                    /* si la seccion es agregar */
                    if ($seccion === 'agregar') {
                    
                        /* incluye el archivo agregar_producto.php */
                        include 'agregar_producto.php';
                    
                    /* si la seccion es modificar */
                    } elseif ($seccion === 'modificar') {
                    
                        /* incluye el archivo modificar_producto.php */
                        include 'modificar_producto.php';
                    } 
                } 
            ?>

            

        <!-- Llama al archivo JS -->
        <script src="js/inicio_sesion/seguridad/perfil_usuario/programa/subir_producto/subir_producto.js"></script>
          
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
    ------------------------------------------------ FIN subir_producto .PHP ------------------------------------
    ------------------------------------------------------------------------------------------------------------- -->
