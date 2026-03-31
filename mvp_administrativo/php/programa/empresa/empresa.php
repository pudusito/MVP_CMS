
<!-- ------------------------------------------------------------------------------------------------------------
     ------------------------------------- INICIO empresa .PHP -----------------------------------------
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
        <title>Tecsol - Empresa</title>
        <!-- Llama al archivo CSS --> 
        <link rel="stylesheet" href="css/programa/empresa/empresa.css">
    </head>


    <body>

        <!-- TITULO LLAMADOS A LOS PHP -->

            <!-- etiqueta php: redes sociales -->
            <?php
                /* llama al archivo redes sociales, este incluye whatsapp. */
                include 'php/programa/redes_sociales/redes_sociales.php';
            ?>

            <!-- etiqueta php: Botón de WhatsApp -->
			<?php 
                include "php/programa/whatsapp/whatsapp.php"; 
            ?>

            <!-- cabecera : etiqueta php -->
            <?php
                /* Llama al archivo cabecera.php  */
                include  'php/programa/cabecera/cabecera.php';
            ?>

            <!-- etiqueta php para incluir .php -->
            <?php 
                /* Llama al archivo bannerempresa.php  */
                include "bannerempresa/bannerempresa.php";
            ?>

            <!-- etiqueta php para incluir .php -->
            <?php
                /* Llama al archivo sobre.php  */
                include "empresa_contenido/sobre.php";
            ?>

            <!-- pie de pagina : etiqueta php -->
            <?php
                /* Llama al archivo pie_pagina.php con DIR necesario para que reciba el path base */
                include 'php/programa/pie_pagina/pie_pagina.php';
            ?>


        <!-- TITULO BOTONES SUBIR/BAJAR PAGINA -->

            <!-- Botón ir arriba -->
            <button class="boton_arriba" id="botonArriba">↑</button>
            
            <!-- Botón ir abajo -->
            <button class="boton_abajo" id="botonAbajo">↓</button>




        <!-- Llama al archivo JS -->
        <script src="js/programa/empresa/empresa.js"></script>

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
    ----------------------------------------------- FIN empresa .PHP --------------------------------------------
    ------------------------------------------------------------------------------------------------------------- -->
