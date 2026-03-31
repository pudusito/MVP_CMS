
<!-- ------------------------------------------------------------------------------------------------------------
     ----------------------------------------------- INICIO telefono_pie .PHP -----------------------------------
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
        <title>Tecsol - Contacto Pie</title>
        <!-- Llama al archivo CSS --> 
        <link rel="stylesheet" href="css/programa/pie_pagina/pie_pagina_contenido/contacto_pie.css">
    </head>


    <body>
        
        <!-- TITULO PIE CONTACTO -->

            <!-- contenedor para separar los elementos interiores de contacto -->
            <div class="pie_contacto">


            <!-- TITULO TITULO PIE CONTACTO -->

                <!-- titulo contacto -->
                <h2 class="pie_titulo_contacto">CONTACTO</h2>


            <!-- TITULO ENLACE TELEFONO -->

                <!-- numero de contacto -->
                <p class="pie_numero_contacto">(+56 9) 2930 9693</p>


            <!-- TITULO ENLACE EMAIL -->

                <!-- email de contacto -->
                <p class="pie_email_contacto">administracion@tecsolspa.cl</p>

            </div>


        <!-- Llama al archivo JS -->
        <script src="js/programa/pie_pagina/pie_pagina_contenido/contacto_pie.js"></script>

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
    ------------------------------------------------ FIN telefono_pie .PHP --------------------------------------
    ------------------------------------------------------------------------------------------------------------- -->
