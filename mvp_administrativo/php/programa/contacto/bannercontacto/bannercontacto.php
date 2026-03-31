
<!-- ------------------------------------------------------------------------------------------------------------
     ----------------------------------------- INICIO bannercontacto .PHP ---------------------------------------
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
        <title>Tecsol - Banner Contacto</title>
        <!-- Llama al archivo CSS --> 
        <link rel="stylesheet" href="css/programa/contacto/bannercontacto/bannercontacto.css">
    </head>


    <body>

        <!-- TITULO BANNER CONTACTO -->

            <!-- clase contenedora para banner contacto -->
            <div class="contacto_imagen">

                <!-- imagen banner contacto -->
                <img src="imagenes/programa/contacto/contacto_contenido/banner_contacto.jpg" alt="Banner Contacto" class="banner_contacto">
                
                <!-- imagen lineas decorativas -->
                <img src="imagenes/programa/contacto/contacto_contenido/lineas.svg" alt="Lineas decorativas" class="lineas">
            </div>

            <!-- titulo principal-->
            <h2 class="contacto_titulo">CONTACTO</h2>


        <!-- Llama al archivo JS -->
        <script src="js/programa/contacto/bannercontacto/bannercontacto.js"></script>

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
    ------------------------------------------ FIN bannercontacto .PHP ------------------------------------------
    ------------------------------------------------------------------------------------------------------------- -->
