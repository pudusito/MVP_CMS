
<!-- ------------------------------------------------------------------------------------------------------------
     ----------------------------------------------- INICIO contacto .PHP ---------------------------------------
     ------------------------------------------------------------------------------------------------------------ -->

<!-- -----------------------
 --- INICIO CONEXION BD ----
 ------------------------ -->
    <?php
        // Establece la conexión a la base de datos de editor_elemento
       $mysqli = new mysqli('localhost', 'user', 'contrasena', 'bd_name');

        // Establecer el charset a utf8mb4
        $mysqli->set_charset("utf8mb4");
    ?>
<!-- ----------------------
     -- FIN CONEXION BD ---
    -------------------- -->

    <!DOCTYPE html>
    <html lang="es">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <!-- titulo de la pagina -->
        <title>Tecsol - Contacto</title>
        <!-- Llama al archivo CSS --> 
        <link rel="stylesheet" href="css/programa/contacto/contacto.css">
    </head>


    <body>

        <!-- TITULO LLAMADOS PHP -->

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
                /* Llama al archivo cabecera.php*/
                include 'php/programa/cabecera/cabecera.php';
            ?>

            <!-- banner contacto : etiqueta php -->
            <?php
                /* Llama al archivo bannercontacto.php */
                include "bannercontacto/bannercontacto.php";
            ?>

            <!-- datos contacto : etiqueta php -->
            <?php
                /* Llama al archivo datos.php */
                include "contacto_contenido/datos.php";
            ?>

            <!-- formulario contacto : etiqueta php -->
            <?php 
                /* Llama al archivo formulario.php */
                include "contacto_contenido/formulario.php";
            ?>

            <!-- pie de pagina : etiqueta php -->
            <?php
                /* Llama al archivo pie_pagina.php*/
                include 'php/programa/pie_pagina/pie_pagina.php';
            ?>


        <!-- TITULO BOTONES SUBIR/BAJAR PAGINA -->

            <!-- Botón ir arriba -->
            <button class="boton_arriba" id="botonArriba">↑</button>

            <!-- Botón ir abajo -->
            <button class="boton_abajo" id="botonAbajo">↓</button>



        <!-- Llama al archivo JS -->
        <script src="js/programa/contacto/contacto.js"></script>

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
    ---------------------------------------------- FIN contacto .PHP --------------------------------------------
    ------------------------------------------------------------------------------------------------------------- -->

