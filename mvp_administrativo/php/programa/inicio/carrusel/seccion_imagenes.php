
<!-- ------------------------------------------------------------------------------------------------------------
     ----------------------------------------------- INICIO seccion_imagenes .PHP -------------------------------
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
        <title>Tecsol - Seccion Imagenes</title>
        <!-- Llama al archivo CSS --> 
        <link rel="stylesheet" href="css/programa/inicio/carrusel/seccion_imagenes.css">
    </head>


    <body>

        <!-- TITULO IMAGENES CARRUSEL -->

            <!-- imagen -->
            <img class="carrusel_item active" src="imagenes/programa/inicio/carrusel/carrusel_1.png" alt="carrusel 1"> 
            
            <!-- imagen -->
            <img class="carrusel_item"src="imagenes/programa/inicio/carrusel/carrusel_2.png" alt="carrusel 2">
            
            <!-- imagen -->
            <img class="carrusel_item" src="imagenes/programa/inicio/carrusel/carrusel_3.png" alt="carrusel 3">



        <!-- Llama al archivo JS -->
        <script src="js/programa/inicio/carrusel/seccion_imagenes.js"></script>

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
    ------------------------------------------------ FIN seccion_imagenes .PHP ----------------------------------
    ------------------------------------------------------------------------------------------------------------- -->
