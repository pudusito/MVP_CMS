
<!-- ------------------------------------------------------------------------------------------------------------
     ------------------------------------------------ INICIO carrusel .PHP --------------------------------------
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
        <title>Tecsol - Carrusel</title>
        <!-- Llama al archivo CSS --> 
        <link rel="stylesheet" href="css/programa/inicio/carrusel/carrusel.css">
    </head>

    <body>
    
        <!-- TITULO CARRUSEL -->

            <!-- contenedor para posicionar los elementos interiores -->
            <div class="carrusel">

                <!-- etiqueta php para include de imagenes -->
                <?php 
                    /* Llama al archivo seccion_imagenes.php  */
                    include 'seccion_imagenes.php';
                ?>

            <!-- TITULO BOTONES -->

                <!-- clase contenedora para estilo de botones -->
                <div class="botones">

                    <!-- boton imagen previa -->
                    <button class="carrusel_prev">&#10094;</button>
                    <!-- boton imagen siguiente -->
                    <button class="carrusel_next">&#10095;</button>
                </div>

            <!-- TITULO PAGINADOR -->

                <!-- contenedor de imagen para redimencionar -->
                <div class="carrusel_paginador">

                    <!-- paginador icono activo -->
                    <span class="paginador_dot active"></span>
                    <!-- paginador icono-->
                    <span class="paginador_dot"></span>
                    <!-- paginador icono -->
                    <span class="paginador_dot"></span>
                    <!-- paginador icono-->
                    <span class="paginador_dot"></span>
                </div>

            </div>


        <!-- Llama al archivo JS -->
        <script src="js/programa/inicio/carrusel/carrusel.js"></script>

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
    ------------------------------------------------ FIN carrusel .PHP ------------------------------------------
    ------------------------------------------------------------------------------------------------------------- -->
